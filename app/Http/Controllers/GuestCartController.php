<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;

/**
 * Guest Cart Controller - Handles all guest cart operations
 * Completely separate from logged-in user cart logic
 */
class GuestCartController extends Controller
{
    /**
     * Add product to guest cart
     */
    public function addToGuestCart(Request $request)
    {
        // Get existing guest cart from session
        $guestCart = $request->session()->get('guest_cart', []);
        
        // Prepare cart item
        $cartItem = [
            "qty"                  => $request->quantity ?? 1,
            "varient_id"           => $request->product_id,
            "product_name"         => $request->product_name ?? '',
            "product_price"        => floatval($request->product_price ?? 0),
            "product_image"        => $request->product_image ?? '',
            "device_id"            => $this->getGuestIdentifier($request),
            "delivery_type_new"        => $request->delivery ?? 'standard',
            "delivery_date"        => $request->delivery_date ?? '',
            "delivery_time"        => $request->delivery_time ?? '',
            "personalized_text"    => $this->preparePersonalizedText($request),
            "personalized_image"   => $this->preparePersonalizedImages($request),
            "egg_eggless"          => $request->egg_eggless ?? '',
            "flavour"              => $request->flavour ?? '',
        ];
        
        // Check if product already exists in cart
        $existingIndex = null;
        foreach ($guestCart as $index => $item) {
            if ($item['varient_id'] == $cartItem['varient_id']) {
                $existingIndex = $index;
                break;
            }
        }
        
        // Update quantity or add new
        if ($existingIndex !== null) {
            $guestCart[$existingIndex]['qty'] += $cartItem['qty'];
            $guestCart[$existingIndex]["personalized_text"]=$this->preparePersonalizedText($request);
            $message = 'Cart updated successfully';
        } else {
            $guestCart[] = $cartItem;
            $message = 'Product added to cart';
        }
        
        // Save to session
        $request->session()->put('guest_cart', $guestCart);
        
        // Calculate totals
        $cartSummary = $this->calculateGuestCartTotals($guestCart);
        
        // Return JSON for popup
        return response()->json([
            'status' => 1,
            'message' => $message,
            'is_guest' => true,
            'show_popup' => true,
            'popup_data' => [
                'product_name' => $cartItem['product_name'],
                'product_image' => $cartItem['product_image'],
                'product_price' => $cartItem['product_price'],
                'quantity' => $cartItem['qty'],
                'item_total' => $cartItem['product_price'] * $cartItem['qty'],
                'cart_count' => count($guestCart),
                'cart_subtotal' => $cartSummary['subtotal'],
                'cart_total' => $cartSummary['total'],
            ],
            'cart_url' => route('checkout.unified'), // Use unified checkout route
            'continue_shopping_url' => $request->current_page ?? url()->previous(),
            'cart_count' => count($guestCart),
        ]);
    }
    
    /**
     * Show guest cart summary
     */
    public function showGuestCart(Request $request)
    {
        // Redirect to unified checkout page
        return redirect()->route('checkout.unified');
    }
    
    /**
     * Get guest cart data as JSON (for frontend cart popup)
     */
    public function getGuestCart(Request $request)
    {
        $guestCart = $request->session()->get('guest_cart', []);
        
        // Normalize cart data for frontend
        $normalizedCart = [];
        foreach ($guestCart as $item) {
            $normalizedCart[] = [
                'product_id' => $item['varient_id'] ?? '',
                'varient_id' => $item['varient_id'] ?? '',
                'product_name' => $item['product_name'] ?? '',
                'product_price' => floatval($item['product_price'] ?? 0),
                'price' => floatval($item['product_price'] ?? 0),
                'product_image' => $item['product_image'] ?? '',
                'qty' => intval($item['qty'] ?? 1),
                'quantity' => intval($item['qty'] ?? 1)
            ];
        }
        
        return response()->json([
            'status' => 1,
            'cart' => $normalizedCart,
            'cart_count' => count($guestCart)
        ]);
    }
    
    /**
     * Update guest cart item quantity
     */
    public function updateGuestCartItem(Request $request)
    {
        $guestCart = $request->session()->get('guest_cart', []);
        $productId = $request->product_id;
        $action = $request->action;
        
        foreach ($guestCart as $index => $item) {
            if ($item['varient_id'] == $productId) {
                if ($action === 'increase') {
                    $guestCart[$index]['qty'] += 1;
                } elseif ($action === 'decrease') {
                    $guestCart[$index]['qty'] -= 1;
                    
                    // Remove if quantity is 0 or less
                    if ($guestCart[$index]['qty'] <= 0) {
                        unset($guestCart[$index]);
                        $guestCart = array_values($guestCart);
                    }
                }
                break;
            }
        }
        
        // Save updated cart
        $request->session()->put('guest_cart', $guestCart);
        
        // Calculate new totals
        $cartSummary = $this->calculateGuestCartTotals($guestCart);
        
        return response()->json([
            'status' => 1,
            'message' => 'Cart updated',
            'cart_count' => count($guestCart),
            'subtotal' => $cartSummary['subtotal'],
            'total' => $cartSummary['total']
        ]);
    }
    
    /**
     * Remove item from guest cart
     */
    public function removeGuestCartItem(Request $request)
    {
        $guestCart = $request->session()->get('guest_cart', []);
        $productId = $request->product_id;
        
        foreach ($guestCart as $index => $item) {
            if ($item['varient_id'] == $productId) {
                unset($guestCart[$index]);
                $guestCart = array_values($guestCart);
                break;
            }
        }
        
        $request->session()->put('guest_cart', $guestCart);
        
        return response()->json([
            'status' => 1,
            'message' => 'Item removed from cart',
            'cart_count' => count($guestCart)
        ]);
    }
    
    /**
     * Get guest cart count
     */
    public function getGuestCartCount(Request $request)
    {
        $guestCart = $request->session()->get('guest_cart', []);
        
        return response()->json([
            'status' => 1,
            'cart_count' => count($guestCart)
        ]);
    }
    
    /**
     * Show guest address/checkout form
     */
    public function showGuestCheckout(Request $request)
    {
        // Redirect to unified checkout page
        return redirect()->route('checkout.unified');
        
        // Redirect to cart if no items
        if (empty($guestCart)) {
            Log::warning('Guest checkout - empty cart, redirecting to cart page');
            return redirect()->route('cart')->with('error', 'Your cart is empty');
        }
        
        // Normalize cart for display
        $normalizedCart = $this->normalizeGuestCart($guestCart);
        
        // Calculate totals
        $totals = $this->calculateGuestCartTotals($guestCart);
        
        // Prepare cart detail
        $cartDetail = [
            'data' => $normalizedCart,
            'total_price' => $totals['total_numeric'],
            'subtotal' => $totals['subtotal_numeric'],
            'delivery_charge' => $totals['delivery_charge_numeric'],
            'total_items' => count($normalizedCart)
        ];
        
        // SEO data
        $data_arr = [
            'title' => 'Guest Checkout - byyu',
            'keywords' => '',
            'description' => 'Complete your order',
            'canonical' => url()->current(),
            'image' => ''
        ];
        
        // Summary counts
        $summary = [
            'cart_count' => count($guestCart),
            'wishlist_count' => 0
        ];
        
        $isGuest = true;
        
        Log::info('Rendering address view for guest', [
            'cart_items' => count($normalizedCart),
            'total' => $totals['total_numeric']
        ]);
        
        // Use same view as logged-in users
        $user_id = null; // No user_id for guests
        $userAddresses = []; // Empty addresses for guests
        
        try {
            return view('address.address', compact('cartDetail', 'user_id', 'userAddresses', 'summary', 'isGuest', 'data_arr'));
        } catch (\Exception $e) {
            Log::error('Error rendering address view for guest: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());
            return redirect()->route('cart')->with('error', 'Unable to load checkout page');
        }
    }
    
    /**
     * Show guest payment page
     */
    public function showGuestPayment(Request $request)
    {
        // Redirect to unified checkout page
        return redirect()->route('checkout.unified');
        if (empty($guestCart) || empty($guestInfo)) {
            return redirect()->route('cart')->with('error', 'Session expired. Please try again.');
        }
        
        // Calculate totals
        $totals = $this->calculateGuestCartTotals($guestCart);
        
        // Normalize cart
        $normalizedCart = $this->normalizeGuestCart($guestCart);
        
        $cartDetail = [
            'data' => $normalizedCart,
            'total_price' => $totals['total_numeric'],
            'subtotal' => $totals['subtotal_numeric'],
            'delivery_charge' => $totals['delivery_charge_numeric'],
            'total_items' => count($normalizedCart)
        ];
        
        $data_arr = [
            'title' => 'Payment - byyu',
            'keywords' => '',
            'description' => 'Complete your payment',
            'canonical' => url()->current(),
            'image' => ''
        ];
        
        $summary = [
            'cart_count' => count($guestCart),
            'wishlist_count' => 0
        ];
        
        $isGuest = true;
        
        // For now, show simple message (full payment integration is Phase 2)
        return view('guest-payment', compact('cartDetail', 'guestInfo', 'summary', 'isGuest', 'data_arr'));
    }
    
    /**
     * Clear guest cart
     */
    public function clearGuestCart(Request $request)
    {
        $request->session()->forget('guest_cart');
        
        return response()->json([
            'status' => 1,
            'message' => 'Cart cleared'
        ]);
    }
    
    // ========== HELPER METHODS (Public for reuse) ==========
    
    /**
     * Normalize guest cart for view display
     */
    public function normalizeGuestCart($guestCart)
    {
        $normalizedCart = [];
        
        foreach ($guestCart as $item) {
            $imageUrl = $item['product_image'] ?? '';
            
            // Remove CDN URL if present
            if (!empty($imageUrl)) {
                $imageUrl = str_replace([env('BUNNY_NET_URL'), 'https://byyu.b-cdn.net/', 'https://byyu.b-cdn.net'], '', $imageUrl);
                $imageUrl = ltrim($imageUrl, '/');
            }
            
            $normalizedCart[] = [
                'product_id' => $item['varient_id'] ?? '',
                'varient_id' => $item['varient_id'] ?? '',
                'product_name' => $item['product_name'] ?? 'Product',
                'product_image' => $imageUrl,
                'price' => $item['product_price'] ?? 0,
                'mrp' => $item['product_price'] ?? 0,
                'qty' => $item['qty'] ?? 1,
                'cart_qty' => $item['qty'] ?? 1,
                'delivery_type' => $item['delivery_type'] ?? 'standard',
                'delivery_date' => $item['delivery_date'] ?? '',
                'delivery_time' => $item['delivery_time'] ?? '',
                'personalized_text' => !empty($item['personalized_text']) ? json_encode($item['personalized_text']) : '',
                'personalized_image' => !empty($item['personalized_image']) ? json_encode($item['personalized_image']) : '',
                'egg_eggless' => $item['egg_eggless'] ?? '',
                'flavour' => $item['flavour'] ?? '',
                'is_time_valid' => 0,
            ];
        }
        
        return $normalizedCart;
    }
    
    /**
     * Calculate guest cart totals
     */
    public function calculateGuestCartTotals($guestCart)
    {
        $subtotal = 0;
        
        foreach ($guestCart as $item) {
            $price = floatval($item['product_price'] ?? 0);
            $qty = intval($item['qty'] ?? 1);
            $subtotal += $price * $qty;
        }
        
        // Delivery charge: AED 25 if subtotal < 100
        $delivery_charge = ($subtotal > 0 && $subtotal < 100) ? 25 : 0;
        $total = $subtotal + $delivery_charge;
        
        return [
            'subtotal' => number_format($subtotal, 2, '.', ''),
            'subtotal_numeric' => $subtotal,
            'delivery_charge' => number_format($delivery_charge, 2, '.', ''),
            'delivery_charge_numeric' => $delivery_charge,
            'total' => number_format($total, 2, '.', ''),
            'total_numeric' => $total,
        ];
    }
    
    /**
     * Get guest identifier (unique per session)
     */
    private function getGuestIdentifier(Request $request)
    {
        if ($request->session()->has('guest_identifier')) {
            return $request->session()->get('guest_identifier');
        }
        
        $identifier = Str::random(32);
        $request->session()->put('guest_identifier', $identifier);
        
        return $identifier;
    }
    
    /**
     * Prepare personalized text
     */
    private function preparePersonalizedText(Request $request)
    {
        $personalized_text = [];
        
        if (!empty($request->message)) {
            foreach ($request->message as $i => $msg) {
                $personalized_text[] = [
                    "name"  => $request->textname[$i] ?? "Text",
                    "value" => $msg,
                ];
            }
        }
        
        return $personalized_text;
    }
    
    /**
     * Prepare personalized images
     */
    private function preparePersonalizedImages(Request $request)
    {
        $personalized_image = [];
        
        if ($request->hasFile('image')) {
            $date = date('d-m-Y');
            $uploadPath = public_path("images/personalized/{$date}/");
            
            if (!file_exists($uploadPath)) {
                mkdir($uploadPath, 0777, true);
            }
            
            foreach ($request->file('image') as $index => $file) {
                if ($file instanceof \Illuminate\Http\UploadedFile) {
                    $fileName = time() . '_' . str_replace(" ", "-", $file->getClientOriginalName());
                    $file->move($uploadPath, $fileName);
                    
                    $filePath = "/images/personalized/{$date}/{$fileName}";
                    $personalized_image[] = [
                        "name"  => $request->imagename[$index] ?? "Image",
                        "value" => $filePath,
                    ];
                }
            }
        }
        
        return $personalized_image;
    }
}

