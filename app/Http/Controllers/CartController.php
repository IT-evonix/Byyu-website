<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Http;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;
use Carbon\carbon;
use Auth;
use Hash;
use Mail;
use DB;
use Session;
use App\Traits\ProfileTrait;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;


class CartController extends Controller
{

protected $nodeappUrl;
protected $nodeappNewUrl;
protected $loggedInUser;
use ProfileTrait;

public function __construct()
{
$this->nodeappUrl = env('NODE_APP_URL', 'https://byyu.com/admin/api/');
$this->nodeappNewUrl = env('NODE_APP_NEW_URL', 'https://node.byyu.com/api/');
// Log::info('Node.js API URLs configured', [
//     'old_url' => $this->nodeappUrl,
//     'new_url' => $this->nodeappNewUrl
// ]);
} 

    /**
     * Show unified checkout page
     */
//     public function showUnifiedCheckout(Request $request)
//     {
//         $this->loggedInUser = $request->session()->get('userdata') ?? [];
//         $isGuest = empty($this->loggedInUser);
// 		$user_id = $this->loggedInUser['id'] ?? null;
//         $coupon = session()->get('coupon');
        
// 		$apply_coupon = [];
// 		$client = new Client(['timeout' => 10]);

//         if ($isGuest) {
//             // Get guest cart from session
//             $cartItems = $request->session()->get('guest_cart', []);
//             $guestInfo = $request->session()->get('guest_checkout_info', []);
//             $savedAddresses = []; // No saved addresses for guests
            
//             Log::info('Guest checkout - cart items', ['cart_count' => count($cartItems)]);
//         } else {
//             // Get logged-in user cart from API
//             // Log::info('Logged-in user checkout - fetching cart from API', [
//             //     'user_id' => $this->loggedInUser['id'] ?? 'not_set'
//             // ]);
            
//             $cartItems = $this->getUserCartFromAPI();
            
//             $guestInfo = [];
//             $savedAddresses = $this->getUserAddressesFromAPI(); // Fetch saved addresses
            
//             // Log::info('Logged-in user checkout - cart fetched and updated', [
//             //     'cart_count' => count($cartItems),
//             //     'cart_items' => $cartItems
//             // ]);
//         }
		
// 		// Apply coupon if exists
//         if ($coupon) {
//             $response = $client->post($this->nodeappUrl . 'apply_coupon', [
//                 'json' => [
//                     'store_id' => 1,
//                     'coupon_code' =>$coupon,
//                     'user_id' => $user_id,
//                     'total_delivery' => 1
//                 ]
//             ]);
//             if ($response->getStatusCode() === 200) {
//                 $apply_coupon = json_decode($response->getBody()->getContents(), true);
//             }
//         }

//          // Get app info
//         $response = $client->post($this->nodeappUrl . 'app_info', [
//             'json' => [
//                 'app_name' => 'customer',
//                 'platform' => 'android',
//                 'actual_device_id' => '',
//                 'user_id' => $user_id
//             ]
//         ]);
//         if ($response->getStatusCode() === 200) {
//             $app_info = json_decode($response->getBody()->getContents(), true);
//         }
//     //     echo "<pre>";
//     //    print_r($app_info);die();
//         // Calculate totals
//         $subtotal = 0;
//         foreach ($cartItems as $item) {
//             $price = floatval($item['product_price'] ?? $item['price'] ?? 0);
//             $qty = intval($item['qty'] ?? $item['cart_qty'] ?? 1);
//             $subtotal += $price * $qty;
//         }
        
//         // Add delivery charges logic
//         $delivery_charge = 0;
//         if ($subtotal > 0 && $subtotal < 100) {
//             $delivery_charge = 0; // AED 25 if subtotal is less than 100
//         }
//         //Coupon code 
//         $save_amount=0;
//         if($coupon){    
//         if($apply_coupon['status'] == 1)
//         {    
//         $save_amount =$apply_coupon['data']['save_amount'];
//         }
//     }
//     // print_r($apply_coupon);
        
//         $total = (($subtotal + $delivery_charge)- $save_amount);
        
//         // Create local variable for view
//         $loggedInUser = $this->loggedInUser;
        
//         // Get summary counts for header (cart and wishlist counts)
//         $summary = $this->getSummaryCount();
//         return view('checkout-unified', compact('cartItems', 'subtotal', 'total', 'delivery_charge', 'isGuest', 'guestInfo', 'savedAddresses', 'loggedInUser', 'summary','coupon','save_amount','app_info','apply_coupon'));
//     }
  public function showUnifiedCheckout(Request $request)
    {
	  	//session()->forget('coupon');
        $this->loggedInUser = $request->session()->get('userdata') ?? [];
        $isGuest = empty($this->loggedInUser);
		$user_id = $this->loggedInUser['id'] ?? 0;
        $coupon = session()->get('coupon');
        
		$apply_coupon = [];
		$client = new Client(['timeout' => 10]);

        if ($isGuest) {
            // Get guest cart from session
            $cartItems = $request->session()->get('guest_cart', []);
            $guestInfo = $request->session()->get('guest_checkout_info', []);
            $savedAddresses = []; // No saved addresses for guests
            
            Log::info('Guest checkout - cart items', ['cart_count' => count($cartItems)]);
        } else {
            // Get logged-in user cart from API
            Log::info('Logged-in user checkout - fetching cart from API', [
                'user_id' => $this->loggedInUser['id'] ?? 'not_set'
            ]);
            
            $cartItems = $this->getUserCartFromAPI();
			//print_r($cartItems);die;
			
            
            $guestInfo = [];
            $savedAddresses = $this->getUserAddressesFromAPI(); // Fetch saved addresses
            
            Log::info('Logged-in user checkout - cart fetched and updated', [
                'cart_count' => count($cartItems),
                'cart_items' => $cartItems
            ]);
        }
	  //print_r($cartItems);die;
        // Calculate totals
        $subtotal = 0;
        foreach ($cartItems as $item) {
            $price = floatval($item['product_price'] ?? $item['price'] ?? 0);
            $qty = intval($item['qty'] ?? $item['cart_qty'] ?? 1);
            $subtotal += $price * $qty;
        }
        
        // Add delivery charges logic
        $delivery_charge = 0;
        if ($subtotal > 0 && $subtotal < 100) {
            $delivery_charge = 0; // AED 25 if subtotal is less than 100
        }
		
		// Apply coupon if exists
        if ($coupon) {
            $response = $client->post($this->nodeappUrl . 'apply_coupon', [
                'json' => [
                    'store_id' => 1,
                    'coupon_code' =>$coupon,
                    'user_id' => $user_id,
                    'total_delivery' => 1,
                    'cart_value'=>$subtotal,
                ]
            ]);
            if ($response->getStatusCode() === 200) {
                $apply_coupon = json_decode($response->getBody()->getContents(), true);
            }
        }

         // Get app info
        $response = $client->post($this->nodeappUrl . 'app_info', [
            'json' => [
                'app_name' => 'customer',
                'platform' => 'android',
                'actual_device_id' => '',
                'user_id' => $user_id
            ]
        ]);
        if ($response->getStatusCode() === 200) {
            $app_info = json_decode($response->getBody()->getContents(), true);
        }
    //     echo "<pre>";
    //    print_r($app_info);die();
        
        //Coupon code 
    //     $save_amount=0;
    //     if($coupon){    
    //     if($apply_coupon['status'] == 1)
    //     {    
    //     $save_amount =$apply_coupon['data']['save_amount'];
    //     }
    // }
    //kalyani guest coupon
     $save_amount=0;
		//print_r(session()->get('guestUserId'));
		//print_r($apply_coupon);die;
        if($coupon){  
			
			$totalAmountGuest=0;
				//$save_amount=54;
				 $subtotal = 0;
				foreach ($cartItems as $item) {
					$price = floatval($item['product_price'] ?? $item['price'] ?? 0);
					$qty = intval($item['qty'] ?? $item['cart_qty'] ?? 1);
					$subtotal += $price * $qty;
				}
        		$totalAmountGuest=$subtotal;
                // Add delivery charges logic
                    $delivery_charge = 0;
                    if ($subtotal > 0 && $subtotal < 100) {
                        $delivery_charge = 0; // AED 25 if subtotal is less than 100
                    }
			if($isGuest)
			{
				
				if(session()->get('guestUserId'))
				{
						$user_id=session()->get('guestUserId');
						
						$response = $client->post($this->nodeappUrl . 'apply_coupon', [
						'json' => [
						'store_id' => 1,
						'coupon_code' =>$coupon,
						'user_id' => $user_id,
						'total_delivery' => 1,
						'cart_value'=>$subtotal,
						]
					]);
					if ($response->getStatusCode() === 200) {
						$apply_coupon = json_decode($response->getBody()->getContents(), true);


					}
				}
				//print_r($apply_coupon);die;
				
            				if(isset($apply_coupon['data']))
            				{
            
            					$couponData=$apply_coupon['data']['coupon_guest_data'];
            					$type=($couponData['type']);
            					$am=$couponData['amount'];
            					//print_r($totalAmountGuest);die;
            					if($type=='%'||$type=='Percentage'||$type=='percentage'){
            								$per = ($totalAmountGuest*$am)/100;  
            								$discount_amount = $totalAmountGuest-$per;
            							}
            							else{
            								$per = $am;
            								$discount_amount = $totalAmountGuest-$am; 
            							}
            					$save_amount = $totalAmountGuest-$discount_amount;
            				}
            			}
            			else
            			{
            				if($apply_coupon['status'] == 1)
            				{    
            				$save_amount =$apply_coupon['data']['save_amount'];
            				}
            			}
                }
                
     //print_r($apply_coupon);
	 //echo $apply_coupon['data']['coupon_type'];
	 //echo $apply_coupon['data']['coupon_guest_data']['amount'];
	  //die;
        
        $total = (($subtotal + $delivery_charge)- $save_amount);
        
        // Create local variable for view
        $loggedInUser = $this->loggedInUser;
        
        // Get summary counts for header (cart and wishlist counts)
        $summary = $this->getSummaryCount();
		
		
		$client = new Client(['timeout' => 10]);
		$response = $client->post($this->nodeappUrl . 'couponlist', [
			'json' => [
				'device_id' => ''
				// If the API requires user_id, uncomment the next line
				// 'user_id' => $this->loggedInUser['id'],
			]
		]);

		if ($response->getStatusCode() === 200) {
			$couponData = json_decode($response->getBody()->getContents(), true);
			$couponList = !empty($couponData['data']) ? $couponData['data'] : [];
		}
		
		
$cod_active = 'Yes';
        try {
            $response_cod = $client->get($this->nodeappUrl . 'cod_status');
            if ($response_cod->getStatusCode() === 200) {
                $cod_data = json_decode($response_cod->getBody()->getContents(), true);
                $cod_active = $cod_data['cod_status'] ?? 'Yes';
            }
        } catch (\Exception $e) {
            Log::error('Failed to fetch COD status via API: ' . $e->getMessage());
        }
        
        return view('checkout-unified', compact('cartItems', 'subtotal', 'total', 'delivery_charge', 'isGuest', 'guestInfo', 'savedAddresses', 'loggedInUser', 'summary','coupon','save_amount','app_info','apply_coupon','couponList','cod_active'));
    }
    /**
     * Get user cart from API
     */
    private function getUserCartFromAPI()
    {
        try {
            if (empty($this->loggedInUser) || !isset($this->loggedInUser['id'])) {
                Log::warning('getUserCartFromAPI: No logged-in user or missing user ID');
                return [];
            }

            // Log::info('getUserCartFromAPI: Calling API', [
            //     'user_id' => $this->loggedInUser['id'],
            //     'api_url' => $this->nodeappUrl . 'show_cart'
            // ]);

            $client = new \GuzzleHttp\Client(['timeout' => 10]);
            $response = $client->post($this->nodeappUrl . 'show_cart', [
                'json' => [
                    'user_id' => $this->loggedInUser['id'],
                    'device_id' => ''
                ]
            ]);
            
            // Log::info('getUserCartFromAPI: API response received', [
            //     'status_code' => $response->getStatusCode()
            // ]);

            if ($response->getStatusCode() === 200) {
                $responseData = json_decode($response->getBody()->getContents(), true);
                $cartData = $responseData['data']['data'] ?? []; // The actual cart items are in data.data
               
				
                // Debug: Log the raw API response
                // Log::info('Raw API response', [
                //     'full_response' => $responseData,
                //     'cart_data_raw' => $cartData,
                //     'cart_data_type' => gettype($cartData),
                //     'cart_data_count' => is_array($cartData) ? count($cartData) : 'not_array'
                // ]);
                
                // Check if cart data is empty or contains only empty items
                $hasValidItems = false;
                foreach ($cartData as $item) {
                    if (!empty($item['varient_id']) || !empty($item['product_id']) || !empty($item['product_name'])) {
                        $hasValidItems = true;
                        break;
                    }
                }
                
                // If no valid items, return empty array
                if (!$hasValidItems) {
                    Log::info('Cart is empty or contains only empty items, returning empty array');
                    return [];
                }
                
                // Normalize cart data to match the expected structure for unified checkout
                $normalizedCart = [];
                foreach ($cartData as $item) {
                    // Skip empty items
                    if (empty($item['varient_id']) && empty($item['product_id']) && empty($item['product_name'])) {
                        continue;
                    }
                    
                    // Remove CDN URL prefix from image if present
                    $imageUrl = $item['product_image'] ?? $item['image'] ?? '';
                    if (!empty($imageUrl)) {
                        $imageUrl = str_replace([env('BUNNY_NET_URL'), 'https://byyu.b-cdn.net/', 'https://byyu.b-cdn.net'], '', $imageUrl);
                        $imageUrl = ltrim($imageUrl, '/');
                    }
                    
                    $normalizedCart[] = [
                        'varient_id' => $item['varient_id'] ?? $item['product_id'] ?? '',
                        'product_id' => $item['varient_id'] ?? $item['product_id'] ?? '',
                        'product_name' => $item['product_name'] ?? '',
                        'product_price' => floatval($item['price'] ?? 0),
                        'price' => floatval($item['price'] ?? 0),
                        'mrp' => floatval($item['price'] ?? 0), // Same as price for now
                        'product_image' => $imageUrl,
                        'qty' => intval($item['qty'] ?? $item['cart_qty'] ?? 1),
                        'cart_qty' => intval($item['qty'] ?? $item['cart_qty'] ?? 1),
                        'delivery_type' => $item['delivery_type'] ?? 'standard',
                        'delivery_date' => $item['delivery_date'] ?? '',
                        'delivery_time' => $item['delivery_time'] ?? '',
                        'is_time_valid' => 0,
                       // 'personalized_text' => !empty($item['personalized_text']) ? json_encode($item['personalized_text']) : '',
                       'personalized_text'=>($item['other_message']),
                        'personalized_image' => !empty($item['personalized_image']) ? json_encode($item['personalized_image']) : '',
						'delivery_type_new'=>$item['pdelievry'] ?? '',
						
						
                    ];
                }
                
                // Log::info('Final normalized cart after filtering', [
                //     'original_count' => count($cartData),
                //     'filtered_count' => count($normalizedCart)
                // ]);
                
                return $normalizedCart;
            }

            return [];
        } catch (\Exception $e) {
            Log::error('Failed to fetch user cart: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Get user addresses from API
     */
    private function getUserAddressesFromAPI()
    {
        try {
            if (empty($this->loggedInUser) || !isset($this->loggedInUser['id'])) {
                return [];
            }

            $client = new \GuzzleHttp\Client(['timeout' => 10]);
            $response = $client->post($this->nodeappUrl . 'show_address', [
                'json' => [
                    'user_id' => $this->loggedInUser['id']
                ]
            ]);

            if ($response->getStatusCode() === 200) {
                $responseData = json_decode($response->getBody()->getContents(), true);
                return $responseData['data'] ?? [];
            }

            return [];
        } catch (\Exception $e) {
            Log::error('Failed to fetch user addresses: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Process unified checkout
     */
    // public function processUnifiedCheckout(Request $request)
    // {
        
    //     $this->loggedInUser = $request->session()->get('userdata') ?? [];
    //     $isGuest = empty($this->loggedInUser);
        
    //     // Store checkout info in session
    //     if ($isGuest) {

    //         try {
    //         // Prepare payload from request
    //         $payload = [
    //         "contact_name"   => $request->name,
    //         "contact_phone"  => $request->phone,
    //         "contact_email"  => $request->email,
    //         "receiver_name"  => $request->delivery_name,
    //         "receiver_phone" => $request->delivery_phone,
    //         "city"           => $request->delivery_address,
    //         "delivery_date"  => $request->delivery_date,
    //         "time_slot"      => $request->time_slot,
    //         "device_id"=> "",
    //         ];
            

    //         // Initialize Guzzle client
    //         $client = new Client(['timeout' => 10]);

    //         // Make POST request to external API
    //         $response = $client->post($this->nodeappUrl.'saveuseraddress', [
    //         'json' => $payload, // send as JSON
    //         ]);

    //         // Decode response
    //         $statusCode = $response->getStatusCode();
    //         $body = json_decode($response->getBody()->getContents(), true);

    //         if ($statusCode === 200 || $statusCode === 201) {
    //         // ✅ Success — store response in session if needed

    //         Log::info('Guest address API response:', $body);
    //         } else {
    //         // ⚠️ Log failure
    //         Log::error('Failed to call saveuseraddress API', [
    //         'status' => $statusCode,
    //         'body'   => $body
    //         ]);
    //         }

    //         } catch (\Exception $e) {
    //         Log::error('Error calling saveuseraddress API: ' . $e->getMessage());
    //         }

            
    //         try {
    //         // Prepare payload from request
    //         $guestCart = session()->get('guest_cart', []);
    //         $orderArray = [];
            
    //         foreach ($guestCart as $order) {
    //         $orderArray[] = [
    //         'qty' => $order['qty'],
    //         'varient_id' => $order['varient_id'],
    //         'product_name' => $order['product_name'],
    //         'product_price' => $order['product_price'] ,
    //         'product_image' => $order['product_image'] ?? null,
    //         'device_id' => $order['device_id'] ?? '',
    //         'delivery_type' => 3,
    //         'delivery_date' => $request->delivery_date,
    //         'delivery_time' =>$request->time_slot,
    //         'egg_eggless' => $order['egg_eggless'] ?? null,
    //         'flavour' => $order['flavour'] ?? null,
    //         'user_id'=>$body['user_id']
    //         ];
    //         }

    //         // Initialize Guzzle client
    //         $client = new Client(['timeout' => 10]);

    //         // Make POST request to external API
    //         $response = $client->post($this->nodeappUrl.'saveStoreOrders', [
    //         'json' => $orderArray, // send as JSON
    //         ]);

    //         // Decode response
    //         $statusCode = $response->getStatusCode();
    //         $body_cart = json_decode($response->getBody()->getContents(), true);

    //         if ($statusCode === 200 || $statusCode === 201) {
    //         // ✅ Success — store response in session if needed

    //         Log::info('Guest address API response:', $body_cart);
    //         } else {
    //         // ⚠️ Log failure
    //         Log::error('Failed to call saveuseraddress API', [
    //         'status' => $statusCode,
    //         'body'   => $body_cart
    //         ]);
    //         }

    //         } catch (\Exception $e) {
    //         Log::error('Error calling saveuseraddress API: ' . $e->getMessage());
    //         }

    //         $payload_data = [
    //         "user_id"=>$body['user_id'] ?? null,
    //         "address_id"=>$body['address_id'] ?? null,
    //         "total_price"=>$request->total_cart_price,
    //         "used_wallet_amount"=> $request->used_wallet_amount,
    //         "remaining_total_amount"=>($request->total_cart_price-$request->used_wallet_amount),
    //         "hd_coupon_amount" =>0,
    //         "txt_coupon_code"=>"",
    //         "selectmessagenameinput"=>$request->special_requests ?? "",
    //         "delivery_date"=> $request->delivery_date,
    //         "time_slot"=> $request->time_slot
    //         ];


    //     } else {
    //         $user_id = $this->loggedInUser['id'] ?? null;
    //         $payload_data = [
    //         "user_id"=> $user_id,
    //         "address_id"=>$request->selected_address,
    //         "total_price"=>$request->total_cart_price,
    //         "used_wallet_amount"=> $request->used_wallet_amount,
    //         "remaining_total_amount"=> ($request->total_cart_price-$request->used_wallet_amount),
    //         "hd_coupon_amount" =>$request->hd_coupon_amount,
    //         "txt_coupon_code"=>$request->txt_coupon_code,
    //         "selectmessagenameinput"=>$request->special_requests ?? "",
    //         "delivery_date"=>$request->delivery_date,
    //         "time_slot"=> $request->time_slot
    //         ];

    //         try {
    //         $payload=[
    //         "user_id"=> $user_id,
    //         "delivery_date"=>$request->delivery_date,
    //         "time_slot"=> $request->time_slot
    //         ];
    //         // Initialize Guzzle client
    //         $client = new Client(['timeout' => 10]);

    //         // Make POST request to external API
    //         $response = $client->post($this->nodeappUrl.'updateorderdates', [
    //         'json' => $payload, // send as JSON
    //         ]);

    //         // Decode response
    //         $statusCode = $response->getStatusCode();
    //         $body = json_decode($response->getBody()->getContents(), true);

    //         if ($statusCode === 200 || $statusCode === 201) {
    //         // ✅ Success — store response in session if needed

    //         Log::info('Guest address API response:', $body);
    //         } else {
    //         // ⚠️ Log failure
    //         Log::error('Failed to call saveuseraddress API', [
    //         'status' => $statusCode,
    //         'body'   => $body
    //         ]);
    //         }

    //         } catch (\Exception $e) {
    //         Log::error('Error calling saveuseraddress API: ' . $e->getMessage());
    //         }





    //     }
    //     // Call the payment processing method
    //   return $this->proceedPayment($payload_data);
    // }
    public function processUnifiedCheckout(Request $request)
    {
        
        $this->loggedInUser = $request->session()->get('userdata') ?? [];
        $isGuest = empty($this->loggedInUser);
        $coupon = session()->get('coupon');
		$apply_coupon=[];
        // Store checkout info in session
        if ($isGuest) {

            try {
            // Prepare payload from request
            $payload = [
            "contact_name"   => $request->name,
            "contact_phone"  => $request->phone,
            "contact_email"  => $request->email,
            "receiver_name"  => $request->delivery_name,
            "receiver_phone" => $request->delivery_phone,
            "city"           => $request->delivery_address,
            "delivery_date"  => $request->delivery_date,
            "time_slot"      => $request->time_slot,
            "device_id"=> "",
            ];
            

            // Initialize Guzzle client
            $client = new Client(['timeout' => 10]);

            // Make POST request to external API
            $response = $client->post($this->nodeappUrl.'saveuseraddress', [
            'json' => $payload, // send as JSON
            ]);

            // Decode response
            $statusCode = $response->getStatusCode();
            $body = json_decode($response->getBody()->getContents(), true);

            if ($statusCode === 200 || $statusCode === 201) {
            // ✅ Success — store response in session if needed

            Log::info('Guest address API response:', $body);
            } else {
            // ⚠️ Log failure
            Log::error('Failed to call saveuseraddress API', [
            'status' => $statusCode,
            'body'   => $body
            ]);
            }

            } catch (\Exception $e) {
            Log::error('Error calling saveuseraddress API: ' . $e->getMessage());
            }

            
            try {
            // Prepare payload from request
            $guestCart = session()->get('guest_cart', []);
            $orderArray = [];
            
            foreach ($guestCart as $order) {
            $orderArray[] = [
            'qty' => $order['qty'],
            'varient_id' => $order['varient_id'],
            'product_name' => $order['product_name'],
            'product_price' => $order['product_price'] ,
            'product_image' => $order['product_image'] ?? null,
            'device_id' => $order['device_id'] ?? '',
            'delivery_type' => 3,
            'delivery_date' => $request->delivery_date,
            'delivery_time' =>$request->time_slot,
            'egg_eggless' => $order['egg_eggless'] ?? null,
            'flavour' => $order['flavour'] ?? null,
            'user_id'=>$body['user_id']
            ];
            }

            // Initialize Guzzle client
            $client = new Client(['timeout' => 10]);

            // Make POST request to external API
            $response = $client->post($this->nodeappUrl.'saveStoreOrders', [
            'json' => $orderArray, // send as JSON
            ]);

            // Decode response
            $statusCode = $response->getStatusCode();
            $body_cart = json_decode($response->getBody()->getContents(), true);

            if ($statusCode === 200 || $statusCode === 201) {
            // ✅ Success — store response in session if needed

            Log::info('Guest address API response:', $body_cart);
            } else {
            // ⚠️ Log failure
            Log::error('Failed to call saveuseraddress API', [
            'status' => $statusCode,
            'body'   => $body_cart
            ]);
            }

            } catch (\Exception $e) {
            Log::error('Error calling saveuseraddress API: ' . $e->getMessage());
            }

            $payload_data = [
            "user_id"=>$body['user_id'] ?? null,
            "address_id"=>$body['address_id'] ?? null,
            "total_price"=>$request->total_cart_price,
            "used_wallet_amount"=> $request->used_wallet_amount ?? 0,
            "remaining_total_amount"=>number_format(($request->total_cart_price-($request->used_wallet_amount ?? 0)),2),
            "hd_coupon_amount" =>$request->hd_coupon_amount ?? 0,
            "txt_coupon_code"=>$request->txt_coupon_code ?? '',
            "selectmessagenameinput"=>$request->special_requests ?? "",
            "delivery_date"=> $request->delivery_date,
            "time_slot"=> $request->time_slot,
            "payment_method"=> $request->payment_method ?? 'card'
            ];
            
            $user_id=$body['user_id'];
			
			//to check coupon data for guest user
			 if ($coupon) {
                $response = $client->post($this->nodeappUrl . 'apply_coupon', [
                    'json' => [
                        'store_id' => 1,
                        'coupon_code' =>$coupon,
                        'user_id' => $user_id,
                        'total_delivery' => 1
                    ]
                ]);
                if ($response->getStatusCode() === 200) {
                $apply_coupon = json_decode($response->getBody()->getContents(), true);
				}
			 }


        } else {
            $user_id = $this->loggedInUser['id'] ?? null;
            $payload_data = [
            "user_id"=> $user_id,
            "address_id"=>$request->selected_address,
            "total_price"=>$request->total_cart_price,
            "used_wallet_amount"=> $request->used_wallet_amount ?? 0,
            "remaining_total_amount"=>number_format(($request->total_cart_price-($request->used_wallet_amount ?? 0)),2),
            "hd_coupon_amount" =>$request->hd_coupon_amount ?? 0,
            "txt_coupon_code"=>$request->txt_coupon_code ?? '',
            "selectmessagenameinput"=>$request->special_requests ?? "",
            "delivery_date"=>$request->delivery_date,
            "time_slot"=> $request->time_slot,
            "payment_method"=> $request->payment_method ?? 'card'
            ];

            try {
            $payload=[
            "user_id"=> $user_id,
            "delivery_date"=>$request->delivery_date,
            "time_slot"=> $request->time_slot
            ];
            // Initialize Guzzle client
            $client = new Client(['timeout' => 10]);

            // Make POST request to external API
            $response = $client->post($this->nodeappUrl.'updateorderdates', [
            'json' => $payload, // send as JSON
            ]);

            // Decode response
            $statusCode = $response->getStatusCode();
            $body = json_decode($response->getBody()->getContents(), true);

            if ($statusCode === 200 || $statusCode === 201) {
            // ✅ Success — store response in session if needed

            Log::info('Guest address API response:', $body);
            } else {
            // ⚠️ Log failure
            Log::error('Failed to call saveuseraddress API', [
            'status' => $statusCode,
            'body'   => $body
            ]);
            }

            } catch (\Exception $e) {
            Log::error('Error calling saveuseraddress API: ' . $e->getMessage());
            }





        }
        // Call the payment processing method
      if (!empty($apply_coupon) && isset($apply_coupon['status']) && $apply_coupon['status'] == 0) 
		{
			session()->put('guestUserId',$user_id);
			
			return redirect('checkout-unified');
		}
		else
		{
			//print_r($payload_data);die;
       		return $this->proceedPayment($payload_data);
		}
    }


public function proceedPayment($payload_data)
{
    try {
        // $cartData = $request->session()->get('cartdata', []);
        $cartTotalPrice = $payload_data['total_price'] ?? 0;
        $usedWalletAmount = $payload_data['used_wallet_amount'] ?? 0;
        $remainingTotalAmount = $payload_data['remaining_total_amount'] ?? 0;
        $couponAmount = $payload_data['hd_coupon_amount'] ?? 0;
        $couponCode = $payload_data['txt_coupon_code'] ?? '';
        $message = $payload_data['selectmessagenameinput'] ?? '';

        // $this->loggedInUser = $request->session()->get('userdata', []);

        // if (empty($this->loggedInUser)) {
        //     return redirect()->route('login');
        // }

        $userId = $payload_data['user_id'];
        $addressId = $payload_data['address_id'];

        $client = new Client(['timeout' => 10]);

        // Get app info (optional, can be removed if not needed)
        $response = $client->post($this->nodeappUrl . 'app_info', [
            'json' => [
                'app_name' => 'customer',
                'platform' => 'android',
                'actual_device_id' => '',
                'user_id' => $userId,
            ]
        ]);

        $appInfo = [];
        if ($response->getStatusCode() === 200) {
            $appInfo = json_decode($response->getBody()->getContents(), true);
        }

        // Determine payment method - Check COD first, then Wallet, then Card
        $requestedPaymentMethod = strtoupper($payload_data['payment_method'] ?? 'card');
        
        if ($requestedPaymentMethod === 'COD') {
            // COD payment - no gateway interaction needed
            $paymentMethod = 'COD';
            $paymentStatus = 'success';
            $paymentId = '';
            $paymentGateway = '';
        } elseif ($usedWalletAmount && $remainingTotalAmount == 0) {
            // Wallet covers full amount
            $paymentMethod = 'Wallet';
            $paymentStatus = 'success';
            $paymentId = 0;
            $paymentGateway = null;
        } else {
            // Card payment (default)
            $paymentMethod = 'Card';
            $paymentStatus = 'pending';
            $paymentId = '';
            $paymentGateway = '';
        }
        
        // Parse remainingTotalAmount to ensure it's numeric (handle comma-formatted strings)
        $remainingTotalAmountNumeric = is_numeric($remainingTotalAmount) 
            ? floatval(str_replace(',', '', $remainingTotalAmount)) 
            : floatval($remainingTotalAmount);

        // Send payment request - Match mobile app API format exactly
        $response = $client->post($this->nodeappUrl . 'payment-request', [
            'json' => [
                'user_id' => $userId,
                'address_id' => $addressId,
                'payment_method' => $paymentMethod,
                'payment_status' => $paymentStatus,
                'wallet' => 'no',
                'message' => $message ?? '',
                'payment_id' => $paymentId,
                'payment_gateway' => $paymentGateway,
                'coupon_code' => $couponCode ?? '',
                'coupon_amount' => floatval($couponAmount) ?? 0.0,
                'wallet_amount' => floatval($usedWalletAmount) ?? 0.0,
                'total_mrp' => round($remainingTotalAmountNumeric, 2),
                'tapcustomer_id' => null,
                'transaction_status' => null,
                'charge_id' => null,
                'description' => '',
                'platform' => 'Web'
            ]
        ]);

        if ($response->getStatusCode() === 200) {
            $paymentResponse = json_decode($response->getBody()->getContents(), true);

            if (!empty($paymentResponse['status']) && $paymentResponse['status'] == "1") {
                if (!empty($paymentResponse['message']) && $paymentResponse['message'] === "Payment URL") {
                    return redirect($paymentResponse['data']);
                    
                }
                
                $orderData = $paymentResponse['data'] ?? [];
//gtag
                // return redirect('/success');
                  return redirect('/success')->with('orderData', $orderData);
            }

            return redirect('/failed');
        }

    } catch (RequestException $e) {
        Log::error('Payment RequestException: ' . $e->getMessage());
        return back()->with('error', 'Payment request failed. Please try again.');
    } catch (\Exception $e) {
        Log::error('Payment Exception: ' . $e->getMessage());
        return back()->with('error', 'An error occurred. Please try again.');
    }
}

    /**
     * Add to cart - Routes to appropriate controller based on user status
     */
    public function addToCart(Request $request)
    {
        $this->loggedInUser = $request->session()->get('userdata') ?? [];
        $isGuest = empty($this->loggedInUser);
        
        // Route guest users to GuestCartController
        if ($isGuest) {
            $guestCartController = new \App\Http\Controllers\GuestCartController();
            return $guestCartController->addToGuestCart($request);
        }
    
    // LOGGED-IN USER LOGIC (Original, Unchanged)
    $personalized_text = [];
    if (!empty($request->message)) {
        foreach ($request->message as $i => $msg) {
            $personalized_text[] = [
                "name"  => $request->textname[$i] ?? "Text",
                "value" => $msg,
            ];
        }
    }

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

    try {
        $client = new Client(['timeout' => 10]);

        $response = $client->post($this->nodeappUrl . 'add_to_cart', [
            'json' => [
                "user_id"             => $this->loggedInUser['id'],
                "qty"                 => $request->quantity,
                "varient_id"          => $request->product_id,
                "special"             => 0,
                "device_id"           => "",
                "platform"            => "web",
                "delivery_type"       => $request->delivery,
                "delivery_date"       => $request->delivery_date,
                "delivery_time"       => $request->delivery_time,
                "personalized_message"=> null,
                "personalized_text"   => $personalized_text,
                "personalized_image"  => $personalized_image,
                "egg_eggless"         => $request->egg_eggless,
                "flavour"             => $request->flavour,
            ]
        ]);

        $statusCode = $response->getStatusCode();
        $addToCart  = json_decode($response->getBody()->getContents(), true);

        if ($statusCode === 200) {
            if ($addToCart['status'] == 1) {
                // Get updated cart summary for popup
                $cartSummary = $this->getLoggedInCartSummary($this->loggedInUser['id']);
                
                // Return JSON for popup
                return response()->json([
                    'status' => 1,
                    'message' => $addToCart['message'] ?? 'Product added to cart',
                    'is_guest' => false,
                    'show_popup' => true,
                    'popup_data' => [
                        'product_name' => $request->product_name ?? '',
                        'product_image' => $request->product_image ?? '',
                        'product_price' => floatval($request->product_price ?? 0),
                        'quantity' => $request->quantity ?? 1,
                        'item_total' => floatval($request->product_price ?? 0) * intval($request->quantity ?? 1),
                        'cart_count' => $cartSummary['cart_count'],
                        'cart_subtotal' => $cartSummary['subtotal'],
                        'cart_total' => $cartSummary['total'],
                    ],
                    'cart_url' => route('cart'),
                    'continue_shopping_url' => $request->current_page ?? url()->previous()
                ]);
            } else {
                return response()->json([
                    'status' => 0,
                    'message' => $addToCart['message'] ?? 'Failed to add to cart'
                ]);
            }
        } else {
            return response()->json([
                'status' => 0,
                'message' => 'Something went wrong. Please try again.'
            ]);
        }

    } catch (\GuzzleHttp\Exception\RequestException $e) {
        Log::error('Add to Cart API error: ' . $e->getMessage());
        return response()->json([
            'status' => 0,
            'message' => 'Unable to add product to cart.'
        ]);
    } catch (\Exception $e) {
        Log::error('Add to Cart error: ' . $e->getMessage());
        return response()->json([
            'status' => 0,
            'message' => 'Something went wrong. Please try again.'
        ]);
    }
}

/**
 * Handle add to cart for guest users
 */
private function handleGuestAddToCart(Request $request, $cartItem)
{
    // Get existing guest cart from session
    $guestCart = $request->session()->get('guest_cart', []);
    
    // Check if same product already exists (update quantity)
    $existingIndex = null;
    foreach ($guestCart as $index => $item) {
        if ($item['varient_id'] == $cartItem['varient_id']) {
            $existingIndex = $index;
            break;
        }
    }
    
    // Update quantity if exists, else add new
    if ($existingIndex !== null) {
        $guestCart[$existingIndex]['qty'] += $cartItem['qty'];
        $message = 'Cart updated successfully';
    } else {
        $guestCart[] = $cartItem;
        $message = 'Product added to cart';
    }
    
    // Save to session
    $request->session()->put('guest_cart', $guestCart);
    
    // Calculate cart summary
    $cartSummary = $this->calculateGuestCartSummary($guestCart);
    
    // Return popup data for guest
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
        'cart_url' => route('cart'),
        'continue_shopping_url' => $request->current_page ?? url()->previous()
    ]);
}

/**
 * Handle add to cart for logged-in users
 */
private function handleLoggedInAddToCart(Request $request, $cartItem)
{
    try {
        $client = new Client(['timeout' => 10]);
        
        $response = $client->post($this->nodeappUrl . 'add_to_cart', [
            'json' => array_merge($cartItem, [
                'user_id' => $this->loggedInUser['id']
            ])
        ]);
        
        if ($response->getStatusCode() === 200) {
            $result = json_decode($response->getBody()->getContents(), true);
            
            if ($result['status'] == 1) {
                // Fetch updated cart summary
                $cartSummary = $this->getLoggedInCartSummary($this->loggedInUser['id']);
                
                return response()->json([
                    'status' => 1,
                    'message' => $result['message'] ?? 'Product added to cart',
                    'is_guest' => false,
                    'show_popup' => true,
                    'popup_data' => [
                        'product_name' => $cartItem['product_name'],
                        'product_image' => $cartItem['product_image'],
                        'product_price' => $cartItem['product_price'],
                        'quantity' => $cartItem['qty'],
                        'item_total' => $cartItem['product_price'] * $cartItem['qty'],
                        'cart_count' => $cartSummary['cart_count'],
                        'cart_subtotal' => $cartSummary['subtotal'],
                        'cart_total' => $cartSummary['total'],
                    ],
                    'cart_url' => route('cart'),
                    'continue_shopping_url' => $request->current_page ?? url()->previous()
                ]);
            }
            
            return response()->json([
                'status' => 0,
                'message' => $result['message'] ?? 'Failed to add to cart'
            ]);
        }
        
        return response()->json([
            'status' => 0,
            'message' => 'Failed to add to cart. Please try again.'
        ]);
        
    } catch (\Exception $e) {
        Log::error('Add to Cart error: ' . $e->getMessage());
        return response()->json([
            'status' => 0,
            'message' => 'Unable to add product to cart. Please try again.'
        ]);
    }
}

/**
 * Helper: Get guest identifier (device fingerprint)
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
 * Helper: Prepare personalized text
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
 * Helper: Prepare personalized images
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

/**
 * Calculate guest cart summary
 */
private function calculateGuestCartSummary($guestCart)
{
    $subtotal = 0;
    $discount = 0;
    $delivery_charge = 0;
    
    foreach ($guestCart as $item) {
        $price = floatval($item['product_price'] ?? 0);
        $qty = intval($item['qty'] ?? 1);
        $subtotal += $price * $qty;
    }
    
    // Add delivery charges logic here
    if ($subtotal > 0 && $subtotal < 100) {
        $delivery_charge = 25; // AED 25 if subtotal is less than 100
    }
    
    $total = $subtotal - $discount + $delivery_charge;
    
    return [
        'subtotal' => number_format($subtotal, 2, '.', ''),
        'discount' => number_format($discount, 2, '.', ''),
        'delivery_charge' => number_format($delivery_charge, 2, '.', ''),
        'total' => number_format($total, 2, '.', ''),
        'item_count' => count($guestCart)
    ];
}

/**
 * Get logged-in user cart summary
 */
private function getLoggedInCartSummary($userId)
{
    try {
        $client = new Client(['timeout' => 10]);
        
        $response = $client->post($this->nodeappUrl . 'show_cart', [
            'json' => [
                'user_id' => $userId,
                'device_id' => ''
            ]
        ]);
        
        if ($response->getStatusCode() === 200) {
            $responseData = json_decode($response->getBody()->getContents(), true);
            $cartData = $responseData['data'] ?? [];
            
            // Handle if cart data is array of items
            if (is_array($cartData) && !isset($cartData['total_price'])) {
                $subtotal = 0;
                foreach ($cartData as $item) {
                    $subtotal += ($item['price'] ?? 0) * ($item['qty'] ?? 1);
                }
                
                return [
                    'cart_count' => count($cartData),
                    'total_items' => count($cartData),
                    'subtotal' => number_format($subtotal, 2),
                    'discount' => '0.00',
                    'delivery_charge' => '0.00',
                    'total' => number_format($subtotal, 2),
                    'total_price' => $subtotal, // Numeric value for payment
                ];
            }
            
            $totalPrice = $cartData['total_price'] ?? 0;
            
            return [
                'cart_count' => $cartData['total_items'] ?? count($cartData),
                'total_items' => $cartData['total_items'] ?? count($cartData),
                'subtotal' => number_format($cartData['subtotal'] ?? 0, 2),
                'discount' => number_format($cartData['discount'] ?? 0, 2),
                'delivery_charge' => number_format($cartData['delivery_charge'] ?? 0, 2),
                'total' => number_format($totalPrice, 2),
                'total_price' => $totalPrice, // Numeric value for payment
            ];
        }
        
    } catch (\Exception $e) {
        Log::error('Get cart summary error: ' . $e->getMessage());
    }
    
    return [
        'cart_count' => 0,
        'total_items' => 0,
        'subtotal' => '0.00',
        'discount' => '0.00',
        'delivery_charge' => '0.00',
        'total' => '0.00',
        'total_price' => 0,
    ];
}

/**
 * Get Cart Summary - Routes to appropriate controller
 */
public function getCartSummary(Request $request)
{
    // Route ALL users (both guest and logged-in) to unified checkout
    return redirect()->route('checkout.unified');
}


public function getAddress(Request $request)
{
    // Route ALL users (both guest and logged-in) to unified checkout
    return redirect()->route('checkout.unified');
}

public function getCheckoutDetails(Request $request)
{
    $this->loggedInUser = $request->session()->get('userdata', []);
    $isGuest = empty($this->loggedInUser);
    
    // ========== GUEST USER CHECKOUT ==========
    if ($isGuest && $request->address_id === 'guest') {
        // Store guest info in session
        $request->session()->put('guest_checkout_info', [
            'name' => $request->guest_name,
            'email' => $request->guest_email,
            'phone' => $request->guest_phone,
            'address' => $request->delivery_address,
            'city' => $request->delivery_city,
            'emirate' => $request->delivery_emirate,
            'landmark' => $request->landmark ?? '',
            'create_account' => $request->create_account ?? false
        ]);
        
        $guestCart = $request->session()->get('guest_cart', []);
        $normalizedCart = app(\App\Http\Controllers\GuestCartController::class)->normalizeGuestCart($guestCart);
        $totals = app(\App\Http\Controllers\GuestCartController::class)->calculateGuestCartTotals($guestCart);
        
        $cartDetail = [
            'data' => $normalizedCart,
            'total_price' => $totals['total_numeric'],
            'subtotal' => $totals['subtotal_numeric'],
            'delivery_charge' => $totals['delivery_charge_numeric'],
            'delivery_charge_discount' => 0, // No delivery discount for guests
            'discountonmrp' => 0, // No discount for guests
            'order_coupon_amount' => 0, // No coupon for guests initially
            'wallet_used_balance' => 0, // No wallet for guests
            'total_items' => count($normalizedCart)
        ];
        
        $summary = [
            'cart_count' => count($guestCart),
            'wishlist_count' => 0
        ];
        
        $userAddresses = [];
        $app_info = [];
        $getmessages = ['data' => []]; // Checkout view expects $getmessages['data']
        $apply_coupon = false; // No coupons for guests (prevents checkout view errors)
        $user_id = null;
        
        // Store address_id for payment processing
        $request->session()->put('address_id', 'guest');
        
        return view('checkout', compact(
            'cartDetail',
            'user_id',
            'userAddresses',
            'summary',
            'app_info',
            'getmessages',
            'apply_coupon',
            'isGuest'
        ));
    }
    
    // ========== LOGGED-IN USER CHECKOUT (Original Logic) ==========
    $summary = $this->getSummaryCount();
    $user_id = $this->loggedInUser['id'] ?? null;
    $isGuest = false;

    // Ensure user has a mobile number
    if (empty($this->loggedInUser['user_phone'])) {
        $request->session()->put('targetPage', $request->getRequestUri());
        return redirect()->route('userprofile')->with('error', 'Please update your mobile number to proceed further');
    }

    // Ensure address is selected
    if (empty($request->address_id)) {
        return redirect()->back()->with('error', 'Please select/add address to proceed further');
    }

    $request->session()->put('address_id', $request->address_id);
    $coupon_code = $request->query('coupon_code', null);

    $cartDetail = [];
    $userAddresses = [];
    $app_info = [];
    $getmessages = [];
    $apply_coupon = [];

    $client = new Client(['timeout' => 10]);

    try {
        // Get cart details
        $response = $client->post($this->nodeappUrl . 'show_cart', [
            'json' => [
                'user_id' => $user_id,
                'device_id' => ''
            ]
        ]);
        if ($response->getStatusCode() === 200) {
            $cartItems = json_decode($response->getBody()->getContents(), true);
            $cartDetail = $cartItems['data'] ?? [];
        }

        // Get app info
        $response = $client->post($this->nodeappUrl . 'app_info', [
            'json' => [
                'app_name' => 'customer',
                'platform' => 'android',
                'actual_device_id' => '',
                'user_id' => $user_id
            ]
        ]);
        if ($response->getStatusCode() === 200) {
            $app_info = json_decode($response->getBody()->getContents(), true);
        }

        // Get user addresses
        $response = $client->post($this->nodeappUrl . 'show_address', [
            'json' => ['user_id' => $user_id]
        ]);
        if ($response->getStatusCode() === 200) {
            $userAddresses = json_decode($response->getBody()->getContents(), true);
            $userAddresses = $userAddresses['data'] ?? [];
        }

        // Get messages
        $response = $client->post($this->nodeappUrl . 'getmessages', [
            'json' => ['user_id' => $user_id]
        ]);
        if ($response->getStatusCode() === 200) {
            $getmessages = json_decode($response->getBody()->getContents(), true);
        }

        // Apply coupon if exists
        if ($coupon_code) {
            $response = $client->post($this->nodeappUrl . 'apply_coupon', [
                'json' => [
                    'store_id' => 1,
                    'coupon_code' => $coupon_code,
                    'user_id' => $user_id,
                    'total_delivery' => 1
                ]
            ]);
            if ($response->getStatusCode() === 200) {
                $apply_coupon = json_decode($response->getBody()->getContents(), true);
            }
        }
    } catch (RequestException $e) {
        Log::error('Checkout RequestException: ' . $e->getMessage());
    } catch (\Exception $e) {
        Log::error('Checkout Exception: ' . $e->getMessage());
    }

    return view('checkout', compact(
        'cartDetail',
        'user_id',
        'userAddresses',
        'summary',
        'app_info',
        'getmessages',
        'apply_coupon'
    ));
}





public function viewCoupons(Request $request)
{
    $summary = $this->getSummaryCount();
    $couponList = [];

    try {
        $this->loggedInUser = $request->session()->get('userdata', []);

        if (empty($this->loggedInUser)) {
            return redirect()->route('login');
        }

        $client = new Client(['timeout' => 10]);
        $response = $client->post($this->nodeappUrl . 'couponlist', [
            'json' => [
                'device_id' => ''
                // If the API requires user_id, uncomment the next line
                // 'user_id' => $this->loggedInUser['id'],
            ]
        ]);

        if ($response->getStatusCode() === 200) {
            $couponData = json_decode($response->getBody()->getContents(), true);
            $couponList = !empty($couponData['data']) ? $couponData['data'] : [];
        }

    } catch (RequestException $e) {
        Log::error('Coupon list RequestException: ' . $e->getMessage());
        // Optionally, you can set $couponList = [] or show an error message
    } catch (\Exception $e) {
        Log::error('Coupon list Exception: ' . $e->getMessage());
    }

    return view('coupons', compact('couponList', 'summary'));
}

public function selectCoupon(Request $request)
{
	if(!empty($request->coupontext))
	{
		session()->put('coupon',$request->coupontext);
		$coupon=$request->coupontext;
		//return $this->showUnifiedCheckout($request);
		//return redirect('checkout-unified');
		
		$this->loggedInUser = $request->session()->get('userdata') ?? [];
        $isGuest = empty($this->loggedInUser);
		$user_id = $this->loggedInUser['id'] ?? 0;
        $coupon = session()->get('coupon');
        
		$apply_coupon = [];
		$client = new Client(['timeout' => 10]);

				
				
        if ($isGuest) {
            // Get guest cart from session
            $cartItems = $request->session()->get('guest_cart', []);
            $guestInfo = $request->session()->get('guest_checkout_info', []);
            $savedAddresses = []; // No saved addresses for guests
			if(session()->get('guestUserId'))
				{
						$user_id=session()->get('guestUserId');
				}
            
            Log::info('Guest checkout - cart items', ['cart_count' => count($cartItems)]);
        } else {
            // Get logged-in user cart from API
            Log::info('Logged-in user checkout - fetching cart from API', [
                'user_id' => $this->loggedInUser['id'] ?? 'not_set'
            ]);
            
            $cartItems = $this->getUserCartFromAPI();
            
            $guestInfo = [];
            $savedAddresses = $this->getUserAddressesFromAPI(); // Fetch saved addresses
            
            Log::info('Logged-in user checkout - cart fetched and updated', [
                'cart_count' => count($cartItems),
                'cart_items' => $cartItems
            ]);
        }
        // Calculate totals
        $subtotal = 0;
        foreach ($cartItems as $item) {
            $price = floatval($item['product_price'] ?? $item['price'] ?? 0);
            $qty = intval($item['qty'] ?? $item['cart_qty'] ?? 1);
            $subtotal += $price * $qty;
        }
        
        // Add delivery charges logic
        $delivery_charge = 0;
        if ($subtotal > 0 && $subtotal < 100) {
            $delivery_charge = 0; // AED 25 if subtotal is less than 100
        }
		
		// Apply coupon if exists
        if ($coupon) {
            $response = $client->post($this->nodeappUrl . 'apply_coupon', [
                'json' => [
                    'store_id' => 1,
                    'coupon_code' =>$coupon,
                    'user_id' => $user_id,
                    'total_delivery' => 1,
                    'cart_value'=>$subtotal,
                ]
            ]);
            if ($response->getStatusCode() === 200) {
                $apply_coupon = json_decode($response->getBody()->getContents(), true);
            }
        }

	
			return response()->json([
			'coupon' => $coupon,
			'apply_coupon'=>$apply_coupon,
			'delivery_charge'=>$delivery_charge,
			
		]);
	}//end if
	else
	{
		session()->forget('coupon');
	}
	
}
	
	


public function applyCoupon(Request $request)
{
    $this->loggedInUser = $request->session()->get('userdata', []);

    if (empty($this->loggedInUser)) {
        return redirect()->route('login');
    }

    if (empty($request->coupon_code)) {
        return response()->json([
            'status' => 0,
            'message' => 'Coupon code is required.'
        ]);
    }

    try {
        $client = new Client(['timeout' => 10]);
        $response = $client->post($this->nodeappUrl . 'apply_coupon', [
            'json' => [
                'store_id' => 1,
                'coupon_code' => $request->coupon_code,
                'user_id' => $this->loggedInUser['id'],
                'total_delivery' => 1
            ]
        ]);

        if ($response->getStatusCode() === 200) {
            $couponApply = json_decode($response->getBody()->getContents(), true);
            return response()->json($couponApply);
        }

        return response()->json([
            'status' => 0,
            'message' => 'Failed to apply coupon.'
        ]);

    } catch (RequestException $e) {
        Log::error('Apply Coupon RequestException: ' . $e->getMessage());
        return response()->json([
            'status' => 0,
            'message' => 'Request failed. Please try again.'
        ]);
    } catch (\Exception $e) {
        Log::error('Apply Coupon Exception: ' . $e->getMessage());
        return response()->json([
            'status' => 0,
            'message' => 'An error occurred. Please try again.'
        ]);
    }
}

public function orderDetail()
{
return view('order-summary');
}

public function success()
{
$summary = $this->getSummaryCount();
return view('payment.success',compact('summary'));
}

public function failed()
{
$summary = $this->getSummaryCount();
return view('payment.failed',compact('summary'));
}

/**
 * Get Cart Count - Returns JSON with cart count for AJAX requests
 */
public function getCartCount(Request $request)
{
    $this->loggedInUser = $request->session()->get('userdata', []);
    $isGuest = empty($this->loggedInUser);
    
    if ($isGuest) {
        $guestCart = $request->session()->get('guest_cart', []);
        return response()->json([
            'status' => 1,
            'cart_count' => count($guestCart),
            'is_guest' => true
        ]);
    }
    
    $summary = $this->getSummaryCount();
    
    return response()->json([
        'status' => 1,
        'cart_count' => $summary['cart_count'] ?? 0,
        'is_guest' => false
    ]);
}

/**
 * Update Cart Item Quantity - Routes to appropriate controller
 */
public function updateCartItem(Request $request)
{
    $this->loggedInUser = $request->session()->get('userdata', []);
    $isGuest = empty($this->loggedInUser);

    
    // Route guest users to GuestCartController
    if ($isGuest) {
        $guestCartController = new \App\Http\Controllers\GuestCartController();
        return $guestCartController->updateGuestCartItem($request);
    }
    
    // LOGGED-IN USER LOGIC (Using add_to_cart API for quantity updates)
    $productId = $request->product_id;
    $action = $request->action;
    $deliveryDate = $request->delivery_date;
    $timeSlot = $request->time_slot;
    $quantity = $request->quantity;
    $price=$request->price;
    
    Log::info('Update cart request (logged-in user)', [
        'user_id' => $this->loggedInUser['id'],
        'product_id' => $productId,
        'action' => $action,
        'delivery_date' => $deliveryDate,
        'time_slot' => $timeSlot,
        'api_url' => $this->nodeappUrl . 'add_to_cart'
    ]);
    
 try {
        $client = new Client(['timeout' => 10]);

        // Prepare API payload
        $apiPayload = [
            'user_id' => $this->loggedInUser['id'],
            'type' => "checkout",
            'cart_items' => [
                [
                    'varient_id' => $productId,
                    'qty' => (int) $quantity,
                    'price' => (float) $price
                ]
            ]
        ];

        // Call Node.js API
        $response = $client->post($this->nodeappUrl . 'update_cart', [
            'json' => $apiPayload
        ]);

        $statusCode = $response->getStatusCode();
        $body = $response->getBody()->getContents();
        $result = json_decode($body, true);

        Log::info('Update cart API response (add_to_cart)', [
            'status_code' => $statusCode,
            'response_body' => $body,
            'quantity_sent' => $quantity
        ]);

        if ($statusCode === 200 && isset($result['status'])) {
            Log::info('Cart updated successfully (add_to_cart)', ['result' => $result]);
            return response()->json($result);
        }

    } catch (\Exception $e) {
        Log::error('Update cart error (add_to_cart): ' . $e->getMessage());
        return response()->json([
            'status' => 0,
            'message' => 'Failed to update cart: ' . $e->getMessage()
        ], 500);
    }

    // Default fallback response
    return response()->json([
        'status' => 0,
        'message' => 'Failed to update cart'
    ]);
}

/**
 * Remove Cart Item - Supports both guest and logged-in users
 */
public function removeCartItem(Request $request)
{
    $this->loggedInUser = $request->session()->get('userdata', []);
    $isGuest = empty($this->loggedInUser);
    
    $productId = $request->product_id;
    
    // ========== GUEST USER REMOVE ==========
    if ($isGuest) {
        $guestCart = $request->session()->get('guest_cart', []);
        
        foreach ($guestCart as $index => $item) {
            if ($item['varient_id'] == $productId) {
                unset($guestCart[$index]);
                $guestCart = array_values($guestCart); // Re-index array
                break;
            }
        }
        
        // Save updated cart
        $request->session()->put('guest_cart', $guestCart);
        
        return response()->json([
            'status' => 1,
            'message' => 'Item removed from cart',
            'is_guest' => true,
            'cart_count' => count($guestCart)
        ]);
    }
    
    // ========== LOGGED-IN USER REMOVE ==========
    try {
        $client = new Client(['timeout' => 10]);
        
        $response = $client->post($this->nodeappUrl . 'remove_from_cart', [
            'json' => [
                'user_id' => $this->loggedInUser['id'],
                'varient_id' => $productId
            ]
        ]);
        
        if ($response->getStatusCode() === 200) {
            $result = json_decode($response->getBody()->getContents(), true);
            return response()->json($result);
        }
        
    } catch (\Exception $e) {
        Log::error('Remove cart item error: ' . $e->getMessage());
    }
    
    return response()->json([
        'status' => 0,
        'message' => 'Failed to remove item'
    ]);
}

/**
 * Create guest user in Node.js database
 */
public function createGuestUser($data = [])
{
    try {
        // Validate required fields
        $required = ['name', 'email', 'phone', 'address', 'city', 'emirate', 'cart_items'];
        foreach ($required as $field) {
            if (!isset($data[$field])) {
                return [
                    'status' => 'error',
                    'message' => "Missing required field: {$field}"
                ];
            }
        }
        
        $client = new \GuzzleHttp\Client(['timeout' => 10]);
        $apiUrl = $this->nodeappNewUrl . 'create_guest_user';
        Log::info('Calling Node.js API for guest user creation', ['url' => $apiUrl, 'data' => $data]);
        
        $response = $client->post($apiUrl, [
            'json' => $data
        ]);
        
        if ($response->getStatusCode() === 200) {
            $responseBody = $response->getBody()->getContents();
            Log::info('Node.js API response body', ['body' => $responseBody]);
            
            $responseData = json_decode($responseBody, true);
            Log::info('Node.js API parsed response', ['data' => $responseData]);
            
            if ($responseData && isset($responseData['status']) && $responseData['status'] === '1') {
                return [
                    'status' => 'success',
                    'data' => $responseData
                ];
            } else {
                return [
                    'status' => 'error',
                    'message' => 'Node.js API returned error',
                    'response' => $responseData
                ];
            }
        }
        
        return [
            'status' => 'error',
            'message' => 'Failed to create guest user',
            'response' => json_decode($response->getBody()->getContents(), true)
        ];
        
    } catch (\Exception $e) {
        return [
            'status' => 'error',
            'message' => 'API error: ' . $e->getMessage()
        ];
    }
}


public function removeFromCart(Request $request)
{
    $userdata = $request->session()->get('userdata', []);
    $varient_id = $request->input('varient_id');
    $guestCart = session()->get('guest_cart', []);

    if(empty($userdata)){
    // Filter out the item to be removed
    $updatedCart = array_filter($guestCart, function ($item) use ($varient_id) {
        return $item['varient_id'] != $varient_id;
    });

    // Re-index array (important!)
    $updatedCart = array_values($updatedCart);

    // Save updated cart back to session
    session()->put('guest_cart', $updatedCart);

    return response()->json([
        'status' => 1,
        'message' => 'Item removed successfully',
        'cart_count' => count($updatedCart),
        'cart' => $updatedCart
    ]);
}else{
$user_id = $userdata['id'];
    try {
        $client = new Client(['timeout' => 10]);

        // Send request to Node.js API
        $response = $client->post($this->nodeappUrl . 'remove_from_cart', [
            'json' => [
                'user_id' => $user_id,
                'varient_id' => $varient_id,
            ],
        ]);

        // Decode Node.js API response
        if ($response->getStatusCode() === 200) {
            $result = json_decode($response->getBody()->getContents(), true);

            return response()->json([
                'status' => $result['status'] ?? 1,
                'message' => $result['message'] ?? 'Item removed successfully',
                'cart_count' => $result['cart_count'] ?? 0,
                'cart' => $result['cart'] ?? [],
            ]);
        }
    } catch (\Exception $e) {
        Log::error('Remove cart item error: ' . $e->getMessage());
        return response()->json([
            'status' => 0,
            'message' => 'Error while removing item: ' . $e->getMessage(),
        ], 500);
    }

    // Default fallback (if no valid response)
    return response()->json([
        'status' => 0,
        'message' => 'Unexpected error occurred while removing the item',
    ]);

}
}


public function removeCoupon(Request $request)
{
    session()->forget('coupon');
    return response()->json([
    'status' => true,
    'message' => 'Coupon removed successfully.'
    ]);
}


}