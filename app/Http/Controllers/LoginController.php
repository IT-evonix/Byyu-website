<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Http;
use GuzzleHttp\Client;
use Carbon\carbon;
use Symfony\Component\HttpFoundation\Session\Session;
use Auth;
use Hash;
use Mail;
use DB;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Log;

class LoginController extends Controller
{

public function __construct(Request $request){
//construct
}
public function logingoogle(){
return Socialite::driver('google')->redirect();
}

public function callback(Request $request)
{
    
        $user = Socialite::driver('google')->stateless()->user();
        $name = $user->getName();
        $email = $user->getEmail();
        

    try {
        // Get user info from Google
        $user = Socialite::driver('google')->user();
        $name = $user->getName();
        $email = $user->getEmail();

        // Metadata for view (if needed)
        $title = "byyu";
        $data_arr = [
            'title' => "byyu Online Gifts Dubai | byyu Online Gift Store | byyu Dubai",
            'keywords' => "",
            'description' => "",
            'canonical' => ""
        ];

        $nodeappUrl = env('NODE_APP_URL');
        $data = [];

        // ===== Social Media Login API =====
        try {
            $client = new Client(['timeout' => 10]);
            $response = $client->post($nodeappUrl . 'socialmedialogin', [
                'json' => [
                    'email' => $email,
                    'name' => $name,
                    'fcm_token' => '',
                    'device_id' => '',
                    'role' => 'socialMedia',
                ]
            ]);

            if ($response->getStatusCode() === 200) {
                $responseData = json_decode($response->getBody()->getContents(), true);
                if (!empty($responseData['data'][0])) {
                    $request->session()->put('userdata', $responseData['data'][0]);
                }
            }
        } catch (\Exception $e) {
            Log::error('Social Media Login API Error: ' . $e->getMessage());
        }

        return redirect()->route('home');
    } catch (\Exception $e) {
        Log::error('Google Callback Error: ' . $e->getMessage());
        return redirect()->route('login')->with('error', 'An error occurred. Please try again.');
    }
}

public function loginuser(Request $request, $id)
{
    $nodeappUrl = env('NODE_APP_URL');
    $data = [];

    try {
        $client = new Client(['timeout' => 10]);
        $response = $client->post($nodeappUrl . 'fetchuser', [
            'json' => [
                'user_id' => $id,
            ]
        ]);

        if ($response->getStatusCode() === 200) {
            $responseData = json_decode($response->getBody()->getContents(), true);

            if (!empty($responseData['user'])) {
                $request->session()->put('userdata', $responseData['user']);

                return response()->json([
                    'status' => 1,
                    'message' => 'Login successful',
                ]);
            } else {
                return response()->json([
                    'status' => 0,
                    'message' => 'User not found',
                ]);
            }
        } else {
            return response()->json([
                'status' => 0,
                'message' => 'Failed to fetch user',
            ]);
        }
    } catch (RequestException $e) {
        Log::error('Login User Request Error: ' . $e->getMessage());
        return response()->json([
            'status' => 0,
            'message' => 'Request error: ' . $e->getMessage(),
        ]);
    } catch (\Exception $e) {
        Log::error('Login User Error: ' . $e->getMessage());
        return response()->json([
            'status' => 0,
            'message' => 'Error: ' . $e->getMessage(),
        ]);
    }
}

public function logout(Request $request)
{
    // Remove 'userdata' from session if exists
    $request->session()->forget('userdata');

    // Redirect to home or login page
    return redirect()->route('home')->with('status', 'Logged out successfully');
}    

public function login(Request $request)
{
    $title = "byyu";
    $data_arr = [
        'title' => "byyu Online Gifts Dubai | byyu Online Gift Store | byyu Dubai",
        'keywords' => "",
        'description' => "",
        'canonical' => "",
    ];

    $nodeappUrl = env('NODE_APP_URL');
    $data = [];
    $searchfilters = [];

    //===========Current location fetch API=================
    try {
        $client = new Client(['timeout' => 10]);
        $response = $client->post($nodeappUrl . 'fetchCountryCode');

        if ($response->getStatusCode() === 200) {
            $data = json_decode($response->getBody()->getContents(), true);
        } else {
            Log::warning('Failed to fetch country code. Status code: ' . $response->getStatusCode());
        }
    } catch (RequestException $e) {
        Log::error('Login FetchCountryCode Request Error: ' . $e->getMessage());
    } catch (\Exception $e) {
        Log::error('Login FetchCountryCode Error: ' . $e->getMessage());
    }

    return view('login.login', compact('title', 'data_arr', 'data', 'searchfilters'));
}

/**
 * Process login and handle redirects robustly
 */
public function processLogin(Request $request)
{
    try {
        // Validate required fields
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string|min:6',
        ]);

        $nodeappUrl = env('NODE_APP_URL');
        
        // Call Node.js login API
        $client = new Client(['timeout' => 10]);
        $response = $client->post($nodeappUrl . 'login', [
            'json' => [
                'email' => $request->email,
                'password' => $request->password,
                'fcm_token' => '',
                'device_id' => '',
            ]
        ]);

        if ($response->getStatusCode() === 200) {
            $responseData = json_decode($response->getBody()->getContents(), true);
            
            if (!empty($responseData['status']) && $responseData['status'] == 1) {
                // Store user data in session
                if (!empty($responseData['data'][0])) {
                    $request->session()->put('userdata', $responseData['data'][0]);
                    
                    // Handle redirect robustly
                    $redirectTo = $request->get('redirect_to');
                    
                    // Validate redirect parameter for security
                    $allowedRedirects = [
                        'checkout-unified',
                        'dashboard',
                        'profile',
                        'orders'
                    ];
                    
                    if (in_array($redirectTo, $allowedRedirects)) {
                        switch ($redirectTo) {
                            case 'checkout-unified':
                                return redirect()->route('checkout.unified')->with('success', 'Login successful!');
                            case 'dashboard':
                                return redirect()->route('dashboard')->with('success', 'Login successful!');
                            case 'profile':
                                return redirect()->route('profile')->with('success', 'Login successful!');
                            case 'orders':
                                return redirect()->route('orders')->with('success', 'Login successful!');
                            default:
                                return redirect()->intended('/')->with('success', 'Login successful!');
                        }
                    }
                    
                    // Default redirect if no valid redirect specified
                    return redirect()->intended('/')->with('success', 'Login successful!');
                }
            }
        }
        
        // Login failed
        return back()->withErrors([
            'email' => 'Invalid credentials. Please try again.'
        ])->withInput($request->only('email'));
        
    } catch (RequestException $e) {
        Log::error('Login API Request Error: ' . $e->getMessage());
        return back()->withErrors([
            'email' => 'Network error. Please try again.'
        ])->withInput($request->only('email'));
    } catch (\Exception $e) {
        Log::error('Login Process Error: ' . $e->getMessage());
        return back()->withErrors([
            'email' => 'An error occurred. Please try again.'
        ])->withInput($request->only('email'));
    }
}

public function loginotp($id = null)
{
    $title = "byyu";
    $data_arr = [
        'title' => "byyu Online Gifts Dubai | byyu Online Gift Store | byyu Dubai",
        'keywords' => "",
        'description' => "",
        'canonical' => "",
    ];
    $nodeappUrl = env('NODE_APP_URL');
    $data = [];

    //===========Fetch user by ID=================
    try {
        $client = new Client(['timeout' => 10]);
        $response = $client->post($nodeappUrl.'fetchuser', [
            'json' => [
                'user_id' => $id,
            ]
        ]);

        if ($response->getStatusCode() === 200) {
            $data = json_decode($response->getBody()->getContents(), true);
        } else {
            Log::warning('Failed to fetch user. Status code: '.$response->getStatusCode());
            $data = [];
        }
    } catch (RequestException $e) {
        Log::error('LoginOTP FetchUser Request Error: '.$e->getMessage());
        $data = [];
    } catch (\Exception $e) {
        Log::error('LoginOTP FetchUser Error: '.$e->getMessage());
        $data = [];
    }

    $user = $data['user'] ?? [];

    return view('login.login-otp', compact('title', 'data_arr', 'user'));
}


public function register(Request $request)
{
    $title = "byyu";
    $data_arr = [
        'title' => "byyu Online Gifts Dubai | byyu Online Gift Store | byyu Dubai",
        'keywords' => "",
        'description' => "",
        'canonical' => "",
    ];
    $nodeappUrl = env('NODE_APP_URL');
    $data = [];

    //===========Current location fetch API=================
    try {
        $client = new Client(['timeout' => 10]);
        $response = $client->post($nodeappUrl.'fetchCountryCode');

        if ($response->getStatusCode() === 200) {
            $data = json_decode($response->getBody()->getContents(), true);
        } else {
            Log::warning('Failed to fetch country code. Status code: '.$response->getStatusCode());
        }
    } catch (RequestException $e) {
        Log::error('Register FetchCountryCode Request Error: '.$e->getMessage());
    } catch (\Exception $e) {
        Log::error('Register FetchCountryCode Error: '.$e->getMessage());
    }

    return view('register', compact('title', 'data_arr', 'data'));
}

}
