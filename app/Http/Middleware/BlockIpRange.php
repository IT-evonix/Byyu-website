<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class BlockIpRange
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        $ip = $request->ip();

        // List of blocked IP ranges or prefixes
        $blockedPrefixes = [
            '47.79.',   // Blocks any IP starting with 47.79.
            // Add more prefixes if needed, e.g. '103.54.', '192.168.'
        ];

        foreach ($blockedPrefixes as $prefix) {
            if (str_starts_with($ip, $prefix)) {
                return response()->json([
                    'status' => false,
                    'message' => 'Access denied for your IP address.'
                ], 403);
            }
        }

        return $next($request);
    }
}
