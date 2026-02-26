<?php
namespace App\Services;

class FuzzySearchService
{
    /**
     * Full pipeline: preprocess, correct misspellings, apply synonym, singularize.
     */
    public function prepareKeyword(string $text): string
    {
        if (empty(trim($text))) return '';
        $text = $this->preprocess($text);
        $text = $this->correctMisspelling($text);
        return $this->toSingular($text);
    }

    /**
     * Preprocess: trim, lowercase, collapse spaces, remove punctuation, collapse repeated chars.
     */
    public function preprocess(string $s): string
    {
        $s = str_replace('-', ' ', $s);
        $s = preg_replace('/[^\p{L}\p{N}\s\']/u', ' ', $s);
        $s = preg_replace('/\s+/', ' ', trim($s));
        $s = $this->collapseRepeatedChars($s);
        return strtolower($s);
    }

    /**
     * Collapse repeated characters: chocolatte -> chocolate.
     */
    public function collapseRepeatedChars(string $s): string
    {
        return preg_replace('/(.)\1{2,}/u', '$1$1', $s);
    }

    /**
     * Correct known misspellings.
     */
    public function correctMisspelling(string $text): string
    {
        $map = config('search_vocabulary.misspellings', []);
        $norm = $this->normalize($text);
        foreach ($map as $wrong => $right) {
            if ($this->normalize($wrong) === $norm) {
                return $right;
            }
        }
        return $text;
    }

    /**
     * Convert plural to singular. Handles irregular plurals, -ves, -ies, -es, -s.
     */
    public function toSingular(string $text): string
    {
        $words = preg_split('/\s+/', trim($text), -1, PREG_SPLIT_NO_EMPTY);
        $irregular = config('search_vocabulary.irregular_plurals', []);
        $invariant = config('search_vocabulary.invariant', []);

        $result = [];
        foreach ($words as $word) {
            $lower = strtolower($word);
            $len = strlen($lower);

            if (in_array($lower, $invariant) || $len <= 2) {
                $result[] = $word;
                continue;
            }

            if (isset($irregular[$lower])) {
                $result[] = $irregular[$lower];
                continue;
            }

            if (substr($lower, -3) === 'ies' && $len > 4) {
                $result[] = substr($word, 0, -3) . 'y';
            } elseif (substr($lower, -2) === 'es') {
                $c = substr($lower, -3, 1);
                if (in_array($c, ['s', 'x', 'z']) || ($len >= 4 && in_array(substr($lower, -4, 2), ['ch', 'sh']))) {
                    $result[] = substr($word, 0, -2);
                } else {
                    $result[] = substr($word, 0, -1);
                }
            } elseif (substr($lower, -1) === 's' && substr($lower, -2, 1) !== 's' && $len > 1) {
                $result[] = substr($word, 0, -1);
            } else {
                $result[] = $word;
            }
        }
        return implode(' ', $result);
    }

    /**
     * Get synonym terms to try (for multi-strategy retry).
     */
    public function getSynonyms(string $text): array
    {
        $map = config('search_vocabulary.synonyms', []);
        $norm = $this->normalize($text);
        foreach ($map as $term => $alternates) {
            if ($this->normalize($term) === $norm) {
                return is_array($alternates) ? $alternates : [$alternates];
            }
        }
        return [];
    }

    /**
     * Find closest vocabulary term using Levenshtein + similar_text hybrid.
     * Uses minimum similarity and score thresholds to avoid wrong suggestions (e.g. baloons -> bamboo).
     */
    public function findClosest(string $query, array $vocabulary = null): ?string
    {
        $query = $this->preprocess($query);
        if (strlen($query) < 2) return null;

        $terms = $vocabulary ?? config('search_vocabulary.terms', []);
        $bestScore = -1;
        $closest = null;
        $maxDist = max(2, (int) floor(strlen($query) * 0.45) + 1);
        $minSimilarity = config('search_vocabulary.tuning.min_similarity_pct', 70);
        $minScore = config('search_vocabulary.tuning.min_final_score', 50);

        foreach ($terms as $term) {
            $termNorm = $this->normalize($term);
            $dist = levenshtein($query, $termNorm);
            if ($dist > $maxDist) continue;

            similar_text($query, $termNorm, $pct);
            if ($pct < $minSimilarity) continue;

            $score = $this->computeMatchScore($query, $termNorm, $pct, $dist);
            if ($score > $bestScore && $score >= $minScore) {
                $bestScore = $score;
                $closest = $term;
            }
        }
        return $closest;
    }

    /**
     * Composite scoring: similarity, length penalty, prefix bonus, phonetic check.
     */
    private function computeMatchScore(string $query, string $termNorm, float $pct, int $dist): float
    {
        $score = $pct - ($dist * 2);
        $lenDiff = abs(strlen($query) - strlen($termNorm));
        $score -= $lenDiff * 3;

        $prefixLen = 0;
        while (isset($query[$prefixLen]) && isset($termNorm[$prefixLen]) && $query[$prefixLen] === $termNorm[$prefixLen]) {
            $prefixLen++;
        }
        $score += $prefixLen * 5;

        if (function_exists('metaphone')) {
            $qPh = metaphone($query);
            $tPh = metaphone($termNorm);
            if ($qPh === $tPh) {
                $score += 20;
            } elseif ($qPh !== $tPh && strlen($query) > 4) {
                $score -= 15;
            }
        }
        return $score;
    }

    /**
     * Find alternate to retry when initial search returns nothing.
     * Strategies: fuzzy match, then synonyms. Returns [keywordForApi, didYouMean] or null.
     */
    public function findRetrySuggestion(string $query, string $alreadyTried): ?array
    {
        $alreadyNorm = $this->normalize($alreadyTried);

        $closest = $this->findClosest($query);
        if ($closest !== null) {
            $suggestion = $this->toSingular($closest);
            if ($this->normalize($suggestion) !== $alreadyNorm) {
                return [$suggestion, $suggestion];
            }
        }

        $synonyms = $this->getSynonyms($query);
        foreach ($synonyms as $syn) {
            $suggestion = $this->toSingular($syn);
            if ($this->normalize($suggestion) !== $alreadyNorm) {
                return [$suggestion, $suggestion];
            }
        }

        $synonymsOfTried = $this->getSynonyms($alreadyTried);
        foreach ($synonymsOfTried as $syn) {
            $suggestion = $this->toSingular($syn);
            if ($this->normalize($suggestion) !== $alreadyNorm) {
                return [$suggestion, $suggestion];
            }
        }

        return null;
    }

    private function normalize(string $s): string
    {
        return strtolower(trim(preg_replace('/\s+/', ' ', str_replace('-', ' ', $s))));
    }
}
