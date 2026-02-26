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
use App\Traits\ProfileTrait;
use App\Traits\PhpTextClass;
use Illuminate\Support\Facades\Crypt; // Import the Crypt facade if you want to use Laravel's encryption
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;


class UserController extends Controller
{

use ProfileTrait;
use PhpTextClass;

public function __construct(Request $request){
//construct
}

public function logingoogle(){
    return Socialite::driver('google')->redirect();
}
    
public function callback(Request $request)
{
        try {
            $user = Socialite::driver('google')->user();
                            // echo "<pre>";print_r($user);exit;
            // Now you can access user information like name, email, etc.
            $title = "byyu";
            $data_arr = array();
            $data_arr['title'] ="byyu Online Gifts Dubai | byyu Online Gifts Store | byyu Duabi";
            $data_arr['keywords'] = "";
            $data_arr['description'] = "";
            $data_arr['canonical'] = "";
            $nodeappUrl = env('NODE_APP_URL');
            $data=array();
            $name = $user->getName();
            $email = $user->getEmail();
//===========socialmedialogin  API=================
        try {
            $client = new Client(['timeout' => 10,]);
            $response = $client->post($nodeappUrl.'socialmedialogin', [
            'json' => [
            // Data to send in the request body
            'email' => $email,
            'name' => $name,
            'fcm_token' => '',
            'device_id' => '',
            'role' => 'socialMedia',
            ]
            ]);
            // Check the response status code
            $statusCode = $response->getStatusCode();
            if ($statusCode == 200) {
                // Response is successful, decode the JSON response
                $data = json_decode($response->getBody()->getContents(), true);
                $request->session()->put('userdata', $data['data'][0]);
                return redirect()->route('home');
                // Process the data as needed
            } else {
            }
        } catch (RequestException $e) {
            $errorMessage = $e->getMessage(); // Handle the exception // Log the error or return a response indicating a failure
        } catch (\Exception $e) {
            $errorMessage = $e->getMessage(); // Other exceptions occurred // Handle the exception // Log the error or return a response indicating a failure
        }
            return redirect()->route('home');
        } catch (\Exception $e) {
            // Handle any exceptions that might occur
             return redirect()->route('login')->with('error', 'An error occurred. Please try again.');
        }
    }
    
public function loginuser(Request $request,$id)
{
        // $userid = $userdata[0]['userid'];


        $nodeappUrl = env('NODE_APP_URL');
        $data=array();

        try {
            $client = new Client(['timeout' => 10,]);
            $response = $client->post($nodeappUrl.'fetchuser', [
            'json' => [
            // Data to send in the request body
            'user_id' => $id,
            ]
            ]);

            // Check the response status code
            $statusCode = $response->getStatusCode();

            if ($statusCode == 200) {
                // Response is successful, decode the JSON response
                $data = json_decode($response->getBody()->getContents(), true);
                $request->session()->put('userdata', $data['user']);
                return response()->json([
                    'status' => 1,
                    'message' => 'Login successful',
                ]);

            } else {
                // Handle non-200 status code
                // You may throw an exception or handle it according to your requirements
            }
        } catch (RequestException $e) {
            $errorMessage = $e->getMessage(); // Handle the exception // Log the error or return a response indicating a failure
        } catch (\Exception $e) {
            $errorMessage = $e->getMessage(); // Other exceptions occurred // Handle the exception // Log the error or return a response indicating a failure
        }

    }

public function logout(Request $request)
{
        // Check if 'userdata' exists in the session
        if ($request->session()->has('userdata')) {
            // Remove 'userdata' from the session
            $request->session()->forget('userdata');
        }

        // Redirect the user to the login page or any other page
        return redirect()->route('home');
    }

public function login(Request $request)
{
        $title = "byyu";
        $data_arr = array();
        $data_arr['title'] ="Login - Online Gift Shops in Dubai";
        $data_arr['keywords'] = "";
        $data_arr['description'] = "Discover a world of gifts! Login to our online gift shop in Dubai for a curated selection of unique presents. Explore now for special surprises!";
        $data_arr['canonical'] = "https://www.byyu.com/login";

        $nodeappUrl = env('NODE_APP_URL');
        $data=array();
        $searchfilters=array();
        //===========current location fetch api=================
        try {
            $client = new Client(['timeout' => 10,]);
            $response = $client->post($nodeappUrl.'fetchCountryCode', [
            ]);
            $statusCode = $response->getStatusCode();

            if ($statusCode == 200) {
                $data = json_decode($response->getBody()->getContents(), true);

            } else {

            }
        } catch (RequestException $e) {
            $errorMessage = $e->getMessage(); // Handle the exception // Log the error or return a response indicating a failure
        } catch (\Exception $e) {
            $errorMessage = $e->getMessage(); // Other exceptions occurred // Handle the exception // Log the error or return a response indicating a failure
        }
        return view('login.login', compact('title','data_arr','data','searchfilters'));

    }

public function loginotp($id = null)
{
        $title = "byyu";
        $data_arr = array();
        $data_arr['title'] ="byyu Online Gifts Dubai | byyu Online Gift Store | byyu Dubai";
        $data_arr['keywords'] = "";
        $data_arr['description'] = "";
        $data_arr['canonical'] = "";
        $nodeappUrl = env('NODE_APP_URL');
        $user= array();
        //===========fetchuser=================
        $decodedId = $id;
        try {
            $client = new Client(['timeout' => 10,]);
            $response = $client->post($nodeappUrl.'fetchuser', [
            'json' => [
            // Data to send in the request body
            'user_id' => $decodedId,
            ]
            ]);

            // Check the response status code
            $statusCode = $response->getStatusCode();

            if ($statusCode == 200) {
                // Response is successful, decode the JSON response
                $data = json_decode($response->getBody()->getContents(), true);
                $user=$data['user'];

                // Process the data as needed
            } else {
                // Handle non-200 status code
                // You may throw an exception or handle it according to your requirements
            }
        } catch (RequestException $e) {
            $errorMessage = $e->getMessage(); // Handle the exception // Log the error or return a response indicating a failure
        } catch (\Exception $e) {
            $errorMessage = $e->getMessage(); // Other exceptions occurred // Handle the exception // Log the error or return a response indicating a failure
        }


        return view('login.login-otp', compact('title', 'data_arr','user'));
    }

public function register(Request $request,$id = null)
{
        $title = "byyu";
        $data_arr = array();
        $data_arr['title'] ="byyu Online Gifts Dubai | byyu Online Gifts Store | byyu Dubai";
        $data_arr['keywords'] = "";
        $data_arr['description'] = "";
        $data_arr['canonical'] = "";
        $nodeappUrl = env('NODE_APP_URL');
        $data=array();
        //===========current location fetch api=================
        $decodedId = base64_decode($id);
        try {
            $client = new Client(['timeout' => 10,]);
            $response = $client->post($nodeappUrl.'fetchCountryCode', [
            ]);
            $statusCode = $response->getStatusCode();

            if ($statusCode == 200) {
                $data = json_decode($response->getBody()->getContents(), true);
            } else {

            }
        } catch (RequestException $e) {
            $errorMessage = $e->getMessage(); // Handle the exception // Log the error or return a response indicating a failure
        } catch (\Exception $e) {
            $errorMessage = $e->getMessage(); // Other exceptions occurred // Handle the exception // Log the error or return a response indicating a failure
        }
        
        $userdataDetails=array();
        $client = new Client(['timeout' => 10,]);
        $response = $client->post($nodeappUrl.'fetchuser', [
        'json' => [
        'user_id' => $decodedId,
        ]
        ]);
        
        // Check the response status code
        $statusCode = $response->getStatusCode();
        
        if ($statusCode == 200) {
        $userdata1 = json_decode($response->getBody()->getContents(), true);
        if(@$userdata1['user']){
        $userdataDetails=$userdata1['user'];
        }
        }

        
        
        
        return view('register', compact('title','data_arr','data','userdataDetails'));


    }

public function userprofile()
{
    $summary = $this->getSummaryCount();

    $title = "byyu";
    $data_arr = [
        'title' => "byyu Online Gifts Dubai | byyu Online Gift Store | byyu Dubai",
        'keywords' => "",
        'description' => "",
        'canonical' => ""
    ];

    $nodeappUrl = env('NODE_APP_URL');
    $userdata = [];
    $data = [];

    // Fetch logged-in user data
    if (session()->has('userdata')) {
        $user = session()->get('userdata');
        try {
            $client = new Client(['timeout' => 10]);
            $response = $client->post($nodeappUrl.'fetchuser', [
                'json' => [
                    'user_id' => $user['id'],
                ]
            ]);

            if ($response->getStatusCode() === 200) {
                $responseData = json_decode($response->getBody()->getContents(), true);
                $userdata = $responseData['user'] ?? [];
            } else {
                Log::warning('Fetch user API returned non-200 status: '.$response->getStatusCode());
            }
        } catch (RequestException $e) {
            Log::error('Fetch user RequestException: '.$e->getMessage());
        } catch (\Exception $e) {
            Log::error('Fetch user Exception: '.$e->getMessage());
        }
    }

    // Fetch country codes
    try {
        $client = new Client(['timeout' => 10]);
        $response = $client->post($nodeappUrl.'fetchCountryCode');

        if ($response->getStatusCode() === 200) {
            $data = json_decode($response->getBody()->getContents(), true);
        } else {
            Log::warning('Fetch country code API returned non-200 status: '.$response->getStatusCode());
        }
    } catch (RequestException $e) {
        Log::error('Fetch country code RequestException: '.$e->getMessage());
    } catch (\Exception $e) {
        Log::error('Fetch country code Exception: '.$e->getMessage());
    }
    return view('aboutuser.userprofile', compact('title', 'data', 'data_arr', 'userdata', 'summary'));
}

// public function specialday()
// {
//     $summary = $this->getSummaryCount();
//     $title = "byyu";
//     $data_arr = [
//         'title' => "byyu Online Gifts Dubai | byyu Online Gift Store | byyu Dubai",
//         'keywords' => "",
//         'description' => "",
//         'canonical' => ""
//     ];

//     $nodeappUrl = env('NODE_APP_URL');
//     $member = [];

//     try {
//         if (session()->has('userdata')) {
//             $user = session()->get('userdata');
//             $client = new Client(['timeout' => 10]);
//             $response = $client->post($nodeappUrl.'show_member', [
//                 'json' => [
//                     'user_id' => $user['id'],
//                 ]
//             ]);

//             if ($response->getStatusCode() === 200) {
//                 $responseData = json_decode($response->getBody()->getContents(), true);
//                 $member = $responseData['data'] ?? [];
//             } else {
//                 Log::warning('Show member API returned non-200 status: '.$response->getStatusCode());
//             }
//         }
//     } catch (RequestException $e) {
//         Log::error('Show member RequestException: '.$e->getMessage());
//     } catch (\Exception $e) {
//         Log::error('Show member Exception: '.$e->getMessage());
//     }

//     return view('aboutuser.special-day', compact('title','data_arr','member','summary'));
// }
public function specialday()
{
    $summary = $this->getSummaryCount();
    $title = "byyu";
    $data_arr = [
        'title' => "byyu Online Gifts Dubai | byyu Online Gift Store | byyu Dubai",
        'keywords' => "",
        'description' => "",
        'canonical' => ""
    ];

    $nodeappUrl = env('NODE_APP_URL');
    $member = [];
    $celebration_events = [];
    $relations = [];
    $editMember = [];

    // Get edit member data if ID is provided (for inline edit)
    $editId = request()->get('edit_id');
    if ($editId) {
        try {
            if (session()->has('userdata')) {
                $user = session()->get('userdata');
                $client = new Client(['timeout' => 10]);
                $responsemember = $client->post($nodeappUrl . 'edit_member', [
                    'json' => ['id' => $editId]
                ]);
                if ($responsemember->getStatusCode() === 200) {
                    $editMember = json_decode($responsemember->getBody()->getContents(), true);
                }
            }
        } catch (\Exception $e) {
            Log::error('SpecialDay EditMember Exception: ' . $e->getMessage());
        }
    }

    try {
        if (session()->has('userdata')) {
            $user = session()->get('userdata');
            $client = new Client(['timeout' => 10]);
            
            // Get member list
            $response = $client->post($nodeappUrl.'show_member', [
                'json' => [
                    'user_id' => $user['id'],
                ]
            ]);

            if ($response->getStatusCode() === 200) {
                $responseData = json_decode($response->getBody()->getContents(), true);
                $member = $responseData['data'] ?? [];
            } else {
                Log::warning('Show member API returned non-200 status: '.$response->getStatusCode());
            }

            // Get celebration events for form
            try {
                $responseEvents = $client->post($nodeappUrl . 'celebration_event', [
                    'json' => ['user_id' => $user['id']]
                ]);
                if ($responseEvents->getStatusCode() === 200) {
                    $celebration_events = json_decode($responseEvents->getBody()->getContents(), true);
                    // Ensure it's an array with 'data' key
                    if (!isset($celebration_events['data']) || !is_array($celebration_events['data'])) {
                        $celebration_events = ['data' => []];
                    }
                } else {
                    $celebration_events = ['data' => []];
                    Log::warning('Celebration events API returned non-200 status: '.$responseEvents->getStatusCode());
                }
            } catch (\Exception $e) {
                $celebration_events = ['data' => []];
                Log::error('Celebration events API Exception: '.$e->getMessage());
            }

            // Get user relations for form
            try {
                $responserelation = $client->post($nodeappUrl . 'userrelation', [
                    'json' => ['user_id' => $user['id']]
                ]);
                if ($responserelation->getStatusCode() === 200) {
                    $relations = json_decode($responserelation->getBody()->getContents(), true);
                    // Ensure it's an array with 'data' key
                    if (!isset($relations['data']) || !is_array($relations['data'])) {
                        $relations = ['data' => []];
                    }
                } else {
                    $relations = ['data' => []];
                    Log::warning('User relations API returned non-200 status: '.$responserelation->getStatusCode());
                }
            } catch (\Exception $e) {
                $relations = ['data' => []];
                Log::error('User relations API Exception: '.$e->getMessage());
            }
        }
    } catch (RequestException $e) {
        Log::error('Show member RequestException: '.$e->getMessage());
        // Ensure arrays are initialized even on error
        if (empty($celebration_events)) {
            $celebration_events = ['data' => []];
        }
        if (empty($relations)) {
            $relations = ['data' => []];
        }
    } catch (\Exception $e) {
        Log::error('Show member Exception: '.$e->getMessage());
        // Ensure arrays are initialized even on error
        if (empty($celebration_events)) {
            $celebration_events = ['data' => []];
        }
        if (empty($relations)) {
            $relations = ['data' => []];
        }
    }

    return view('aboutuser.special-day', compact('title','data_arr','member','summary','celebration_events','relations','editMember'));
}
public function referralearn()
{
    $summary = $this->getSummaryCount();
    $title = "byyu";
    $data_arr = [
        'title' => "byyu Online Gifts Dubai | byyu Online Gift Store | byyu Dubai",
        'keywords' => "",
        'description' => "",
        'canonical' => ""
    ];

    $nodeappUrl = env('NODE_APP_URL');
    $member = [];

    // Check if user is logged in
    if (!session()->has('userdata')) {
        return redirect()->route('login')->with('error', 'Please login to view referral earnings.');
    }

    $user = session()->get('userdata');

    try {
        $client = new Client(['timeout' => 10]);
        $response = $client->post($nodeappUrl.'app_info', [
            'json' => [
                "app_name" => "customer",
                "platform" => "android",
                "actual_device_id" => "TP1A.220624.014",
                "user_id" => $user['id'],
                "app_link" => ""
            ]
        ]);

        if ($response->getStatusCode() === 200) {
            $data = json_decode($response->getBody()->getContents(), true);
            $member = $data ?? [];
        } else {
            Log::warning('App info API returned non-200 status: '.$response->getStatusCode());
        }

    } catch (RequestException $e) {
        Log::error('App info RequestException: '.$e->getMessage());
    } catch (\Exception $e) {
        Log::error('App info Exception: '.$e->getMessage());
    }

    return view('aboutuser.referralearn', compact('title','data_arr','member','summary'));
}

public function usercontactus()
{
    $summary = $this->getSummaryCount();
    $title = "byyu";
    $data_arr = [
        'title' => "byyu Online Gifts Dubai | byyu Online Gift Store | byyu Dubai",
        'keywords' => "",
        'description' => "",
        'canonical' => ""
    ];

    $nodeappUrl = env('NODE_APP_URL');
    $member = [];

    // Check if user is logged in
    if (session()->has('userdata')) {
        $user = session()->get('userdata');

        try {
            $client = new Client(['timeout' => 10]);
            $response = $client->post($nodeappUrl.'show_member', [
                'json' => [
                    'user_id' => $user['id'],
                ]
            ]);

            if ($response->getStatusCode() === 200) {
                $memberArr = json_decode($response->getBody()->getContents(), true);
                $member = $memberArr['data'] ?? [];
            } else {
                Log::warning('Show member API returned non-200 status: '.$response->getStatusCode());
            }

        } catch (RequestException $e) {
            Log::error('Show member RequestException: '.$e->getMessage());
        } catch (\Exception $e) {
            Log::error('Show member Exception: '.$e->getMessage());
        }
    }

    return view('aboutuser.user-contact-us', compact('title', 'data_arr', 'member', 'summary'));
}

public function wallet()
{
    $summary = $this->getSummaryCount();
    $title = "byyu";
    $data_arr = [
        'title' => "byyu Online Gifts Dubai | byyu Online Gift Store | byyu Dubai",
        'keywords' => "",
        'description' => "",
        'canonical' => ""
    ];
    $nodeappUrl = env('NODE_APP_URL');
    $wallet = [];
    $errorMessage = '';

    // Check if user is logged in
    if (session()->has('userdata')) {
        $user = session()->get('userdata');

        try {
            $client = new Client(['timeout' => 10]);
            $response = $client->post($nodeappUrl . 'cash_reward_wallet_history', [
                'json' => [
                    'user_id' => $user['id'],
                ]
            ]);

            if ($response->getStatusCode() === 200) {
                $wallet = json_decode($response->getBody()->getContents(), true);
            } else {
                $errorMessage = "Error: Received status code " . $response->getStatusCode();
                Log::warning($errorMessage);
            }

        } catch (RequestException $e) {
            $errorMessage = $e->getMessage();
            Log::error('Wallet RequestException: ' . $errorMessage);
        } catch (\Exception $e) {
            $errorMessage = $e->getMessage();
            Log::error('Wallet Exception: ' . $errorMessage);
        }

    } else {
        $errorMessage = "User not logged in.";
    }

    return view('aboutuser.wallet', compact('title', 'data_arr', 'wallet', 'summary', 'errorMessage'));
}

public function deletemember($id)
{
    $nodeappUrl = env('NODE_APP_URL');

    if (!session()->has('userdata')) {
        return redirect()->route('login')->with('error', 'You must be logged in.');
    }

    $user = session()->get('userdata');

    try {
        $client = new Client(['timeout' => 10]);
        $response = $client->post($nodeappUrl . 'delete_member', [
            'json' => [
                'user_id' => $user['id'],
                'mem_id'  => $id,
            ]
        ]);

        if ($response->getStatusCode() === 200) {
            $data = json_decode($response->getBody()->getContents(), true);

            if (!empty($data['status'])) {
                switch ($data['status']) {
                    case 1:
                        return redirect()->route('specialday')->with('success', $data['message']);
                    case 2:
                        return redirect()->back()->with('success', $data['message']);
                    default:
                        return redirect()->back()->with('error', $data['message'] ?? 'Something went wrong.');
                }
            } else {
                return redirect()->back()->with('error', 'Invalid response from server.');
            }

        } else {
            return redirect()->back()->with('error', 'Error: Received status code ' . $response->getStatusCode());
        }

    } catch (RequestException $e) {
        Log::error('Delete Member RequestException: ' . $e->getMessage());
        return redirect()->back()->with('error', 'Request failed: ' . $e->getMessage());
    } catch (\Exception $e) {
        Log::error('Delete Member Exception: ' . $e->getMessage());
        return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
    }
}

public function specialdayadd($id)
{
    $summary = $this->getSummaryCount();
    $title = "byyu";
    $data_arr = [
        'title' => "byyu Online Gifts Dubai | byyu Online Gift Store | byyu Dubai",
        'keywords' => "",
        'description' => "",
        'canonical' => ""
    ];
    $nodeappUrl = env('NODE_APP_URL');

    // Initialize variables to avoid undefined errors
    $celebration_events = [];
    $relations = [];
    $member = [];

    if (!session()->has('userdata')) {
        return redirect()->route('login')->with('error', 'You must be logged in.');
    }

    $user = session()->get('userdata');

    try {
        $client = new Client(['timeout' => 10]);

        // Get celebration events
        $response = $client->post($nodeappUrl . 'celebration_event', [
            'json' => ['user_id' => $user['id']]
        ]);
        if ($response->getStatusCode() === 200) {
            $celebration_events = json_decode($response->getBody()->getContents(), true);
        }

        // Get user relations
        $responserelation = $client->post($nodeappUrl . 'userrelation', [
            'json' => ['user_id' => $user['id']]
        ]);
        if ($responserelation->getStatusCode() === 200) {
            $relations = json_decode($responserelation->getBody()->getContents(), true);
        }

        // Get member details
        $responsemember = $client->post($nodeappUrl . 'edit_member', [
            'json' => ['id' => $id]
        ]);
        if ($responsemember->getStatusCode() === 200) {
            $member = json_decode($responsemember->getBody()->getContents(), true);
        }

    } catch (RequestException $e) {
        Log::error('SpecialDayAdd RequestException: ' . $e->getMessage());
    } catch (\Exception $e) {
        Log::error('SpecialDayAdd Exception: ' . $e->getMessage());
    }

    return view('aboutuser.special-day-add', compact(
        'title',
        'data_arr',
        'celebration_events',
        'relations',
        'member',
        'summary'
    ));
}

// public function specialdaysubmit(Request $request)
// {
//     $nodeappUrl = env('NODE_APP_URL');

//     // Validation rules
//     $rules = [
//         'name' => 'required|string|max:255',
//         'relation' => 'required|string',
//         'celebration_name' => 'required|string|max:255',
//         'date_day' => 'required|numeric|min:1|max:31',
//         // 'date_month' => 'required|numeric|min:1|max:12',
//     ];

//     $messages = [
//         'name.required' => 'The name field is required.',
//         'relation.required' => 'The relation field is required.',
//         'celebration_name.required' => 'The celebration name field is required.',
//         'date_day.required' => 'The day field is required.',
//         'date_day.numeric' => 'The day must be a number.',
//         'date_day.min' => 'The day must be at least :min.',
//         'date_day.max' => 'The day may not be greater than :max.',
//         'date_month.required' => 'The month field is required.',
//         // 'date_month.numeric' => 'The month must be a number.',
//         // 'date_month.min' => 'The month must be at least :min.',
//         // 'date_month.max' => 'The month may not be greater than :max.',
//     ];

//     $validated = $request->validate($rules, $messages);

//     if (!session()->has('userdata')) {
//         return redirect()->route('login')->with('error', 'You must be logged in.');
//     }

//     $user = session()->get('userdata');

//     try {
//         $client = new Client(['timeout' => 10]);

//         $relation = ($request->relation === 'Others') ? $request->otherrelation : $request->relation;

//         $payload = [
//             'user_id' => $user['id'],
//             'name' => $request->name,
//             'relation' => $relation,
//             'celebration_name' => $request->celebration_name,
//             'date_day' => $request->date_day,
//             'date_month' => $request->date_month,
//             'date_year' => "",
//         ];

//         if ($request->filled('id')) {
//             $payload['mem_id'] = $request->id;
//             $response = $client->post($nodeappUrl . 'update_member', ['json' => $payload]);
//         } else {
//             $response = $client->post($nodeappUrl . 'add_member', ['json' => $payload]);
//         }

//         if ($response->getStatusCode() === 200) {
//             $data = json_decode($response->getBody()->getContents(), true);

//             if ($data['status'] == 1) {
//                 return redirect()->route('specialday')->with('success', $data['message']);
//             } else {
//                 return back()->with('error', $data['message']);
//             }
//         }

//     } catch (RequestException $e) {
//         Log::error('SpecialDaySubmit RequestException: ' . $e->getMessage());
//         return back()->with('error', 'Failed to submit special day. Please try again.');
//     } catch (\Exception $e) {
//         Log::error('SpecialDaySubmit Exception: ' . $e->getMessage());
//         return back()->with('error', 'An error occurred. Please try again.');
//     }
// }
public function specialdaysubmit(Request $request)
{
    $nodeappUrl = env('NODE_APP_URL');

    // Validation rules
    $rules = [
        'name' => 'required|string|max:255',
        'relation' => 'required|string',
        'otherrelation' => 'required_if:relation,Others|nullable|string|max:255',
        'celebration_name' => 'required|string|max:255',
        'date_day' => 'required|numeric|min:1|max:31',
        'date_month' => 'required|string|in:January,February,March,April,May,June,July,August,September,October,November,December',
    ];

    $messages = [
        'name.required' => 'The name field is required.',
        'relation.required' => 'The relation field is required.',
        'otherrelation.required_if' => 'Please enter your relation.',
        'celebration_name.required' => 'The celebration name field is required.',
        'date_day.required' => 'The day field is required.',
        'date_day.numeric' => 'The day must be a number.',
        'date_day.min' => 'The day must be at least :min.',
        'date_day.max' => 'The day may not be greater than :max.',
        'date_month.required' => 'The month field is required.',
        'date_month.in' => 'Please select a valid month.',
    ];

    $validator = Validator::make($request->all(), $rules, $messages);
    if ($validator->fails()) {
        return redirect()->route('specialday')
            ->withErrors($validator)
            ->withInput();
    }

    if (!session()->has('userdata')) {
        return redirect()->route('login')->with('error', 'You must be logged in.');
    }

    $user = session()->get('userdata');

    try {
        $client = new Client(['timeout' => 10]);

        $relation = ($request->relation === 'Others') ? $request->otherrelation : $request->relation;

        $payload = [
            'user_id' => $user['id'],
            'name' => $request->name,
            'relation' => $relation,
            'celebration_name' => $request->celebration_name,
            'date_day' => $request->date_day,
            'date_month' => $request->date_month,
            'date_year' => "",
        ];

        if ($request->filled('id')) {
            $payload['mem_id'] = $request->id;
            $response = $client->post($nodeappUrl . 'update_member', ['json' => $payload]);
        } else {
            $response = $client->post($nodeappUrl . 'add_member', ['json' => $payload]);
        }

        if ($response->getStatusCode() === 200) {
            $data = json_decode($response->getBody()->getContents(), true);

            if ($data['status'] == 1) {
                return redirect()->route('specialday')->with('success', $data['message']);
            } else {
                return back()->with('error', $data['message']);
            }
        }

    } catch (RequestException $e) {
        Log::error('SpecialDaySubmit RequestException: ' . $e->getMessage());
        return back()->with('error', 'Failed to submit special day. Please try again.');
    } catch (\Exception $e) {
        Log::error('SpecialDaySubmit Exception: ' . $e->getMessage());
        return back()->with('error', 'An error occurred. Please try again.');
    }
}
public function myorders()
{
    $summary = $this->getSummaryCount();
    $title = "byyu";
    $data_arr = [
        'title' => "byyu Online Gifts Dubai | byyu Online Gift Store | byyu Dubai",
        'keywords' => "",
        'description' => "",
        'canonical' => ""
    ];

    $orders = [];
    $nodeappUrl = env('NODE_APP_URL');

    if (!session()->has('userdata')) {
        return redirect()->route('login')->with('error', 'You must be logged in.');
    }

    $user = session()->get('userdata');
    try {
        $client = new Client(['timeout' => 60]);

        $response = $client->post($nodeappUrl . 'my_orders', [
            'json' => [
                'user_id' =>$user['id'],
            ]
        ]);
        if ($response->getStatusCode() === 200) {
            $responseData = json_decode($response->getBody()->getContents(), true);
            $orders = $responseData['data'] ?? [];
        }

    } catch (RequestException $e) {
        Log::error('MyOrders RequestException: ' . $e->getMessage());
    } catch (\Exception $e) {
        Log::error('MyOrders Exception: ' . $e->getMessage());
    }

    return view('aboutuser.myorder', compact('title', 'data_arr', 'orders', 'summary'));
}
    
public function order_details($id)
{
    $summary = $this->getSummaryCount();
    $title = "byyu";
    $data_arr = [
        'title' => "byyu Online Gifts Dubai | byyu Online Gift Store | byyu Dubai",
        'keywords' => "",
        'description' => "",
        'canonical' => ""
    ];

    $orderDetails = [];
    $nodeappUrl = env('NODE_APP_URL');

    if (!session()->has('userdata')) {
        return redirect()->route('login')->with('error', 'You must be logged in.');
    }

    $user = session()->get('userdata');

    try {
        $client = new Client(['timeout' => 10]);

        $response = $client->post($nodeappUrl . 'order_details', [
            'json' => [
                'user_id' => $user['id'],
                'cart_id' => $id
            ]
        ]);

        if ($response->getStatusCode() === 200) {
            $responseData = json_decode($response->getBody()->getContents(), true);
            $orderDetails = $responseData['data'] ?? [];
        }

    } catch (RequestException $e) {
        Log::error('OrderDetails RequestException: ' . $e->getMessage());
    } catch (\Exception $e) {
        Log::error('OrderDetails Exception: ' . $e->getMessage());
    }

    return view('aboutuser.orderdetails', compact('title', 'data_arr', 'orderDetails', 'summary'));
}

public function loginsubmit(Request $request)
{
        $nodeappUrl = env('NODE_APP_URL');
        $rules = [
            'mobile' => 'required|numeric'
        ];

        $messages = [
            'mobile.required' => 'The mobile field is required.',
            'mobile.numeric' => 'The mobile field must be a number.'
        ];

        $validated = $request->validate($rules, $messages);


        try {
            $client = new Client(['timeout' => 10,]);
            $response = $client->post($nodeappUrl . 'login', [
                'json' => [
                    'user_phone' => $request->mobile,
                    'country_code' => $request->country_code,
                    'dialcode' => "",
                    'device_id' => "",
                    'reactivate'=> $request->reactivate
                ]
            ]);

            $statusCode = $response->getStatusCode();


            if ($statusCode == 200) {

                $data = json_decode($response->getBody()->getContents(), true);
                if ($data['status'] == 1) {
                    $randomString = substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789'), 0, 24);
                    $combinedString = $data['data']['id'] . $randomString;
                    $encodedId = base64_encode($combinedString);
                    $userString = substr($encodedId, 0, 32);
                    return redirect()->route('loginotp', ['id' => $data['data']['id']]);
                } elseif ($data['status'] == 2) {
                    $randomString = substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789'), 0, 24);
                    $combinedString = $data['user_id'];
                    $encodedId = base64_encode($combinedString);
                    $userString = substr($encodedId, 0, 32);
                    return redirect()->route('register', ['id' => $userString]);

                } else {
                    return back()->with('alert', $data['message']);
                }

            } else {
                return back()->with('error', 'Unexpected response from server.');
            }
        } catch (RequestException $e) {
            $errorMessage = $e->getMessage(); // Handle the exception
            return back()->with('error', 'Request failed: ' . $errorMessage);
        } catch (\Exception $e) {
            $errorMessage = $e->getMessage(); // Other exceptions occurred
            return back()->with('error', 'An error occurred: ' . $errorMessage);
        }
    }
    
public function contactus(Request $request)
{
    $summary = $this->getSummaryCount();
    $title = "byyu";

    $data_arr = [
        'title' => "Contact Us | Online Gift Shops in Dubai",
        'keywords' => "",
        'description' => "Have questions? Get in touch with us! Discover top-notch service at our online gift shops in Dubai. Reach out today for all your gifting needs.",
        'canonical' => "https://www.byyu.com/contact-us"
    ];

    $nodeappUrl = env('NODE_APP_URL');
    $data = []; // initialize to avoid undefined variable

    //===========current location fetch api=================
    try {
        $client = new Client(['timeout' => 10]);
        $response = $client->post($nodeappUrl . 'fetchCountryCode');

        if ($response->getStatusCode() === 200) {
            $data = json_decode($response->getBody()->getContents(), true);
        }
    } catch (RequestException $e) {
        \Log::error('RequestException in contactus: ' . $e->getMessage());
    } catch (\Exception $e) {
        \Log::error('General Exception in contactus: ' . $e->getMessage());
    }

    return view('contactus', compact('title', 'data_arr', 'data', 'summary'));
}

    
public function faq(Request $request)
{
    $summary = $this->getSummaryCount();
    $title = "byyu";

    $data_arr = [
        'title' => "FAQ | Online Gift Shops in Dubai",
        'keywords' => "",
        'description' => "Have questions? Get in touch with us! Discover top-notch service at our online gift shops in Dubai. Reach out today for all your gifting needs.",
        'canonical' => "https://www.byyu.com/faq"
    ];

    $nodeappUrl = env('NODE_APP_URL');
    $data = []; // initialize to avoid undefined variable

    //===========current location fetch api=================
    try {
        $client = new Client(['timeout' => 10]);
        $response = $client->post($nodeappUrl . 'fetchCountryCode');

        if ($response->getStatusCode() === 200) {
            $data = json_decode($response->getBody()->getContents(), true);
        }
    } catch (RequestException $e) {
        \Log::error('RequestException in faq: ' . $e->getMessage());
    } catch (\Exception $e) {
        \Log::error('General Exception in faq: ' . $e->getMessage());
    }

    return view('faq', compact('title', 'data_arr', 'data', 'summary'));
}

    
public function corporategifts(Request $request)
{
    $summary = $this->getSummaryCount();
    $title = "byyu";

    $data_arr = [
        'title' => "Corporategift | Online Gift Shops in Dubai",
        'keywords' => "",
        'description' => "Have questions? Get in touch with us! Discover top-notch service at our online gift shops in Dubai. Reach out today for all your gifting needs.",
        'canonical' => "https://www.byyu.com/contact-us"
    ];

    $nodeappUrl = env('NODE_APP_URL');
    $data = []; // initialize to avoid undefined variable

    //===========current location fetch api=================
    try {
        $client = new Client(['timeout' => 10]);
        $response = $client->post($nodeappUrl . 'fetchCountryCode');

        if ($response->getStatusCode() === 200) {
            $data = json_decode($response->getBody()->getContents(), true);
        }
    } catch (RequestException $e) {
        \Log::error('RequestException in corporategifts: ' . $e->getMessage());
    } catch (\Exception $e) {
        \Log::error('General Exception in corporategifts: ' . $e->getMessage());
    }

    // $captcha_image = $this->phpcaptcha('#162453','#fff',120,40,10,25,'','./assets/images/captcha');
    $captcha_image = "";

    return view('corporategifts', compact('title', 'data_arr', 'data', 'captcha_image', 'summary'));
}

    
public function refreshcaptcha()
{
        $captcha_image = $this->phpcaptcha('#162453','#fff',120,40,10,25,'','./assets/images/captcha');	
        return $captcha_image;
    }
    
public function validatecaptcha(Request $request)
{
        if(empty($request->session()->get('captcha_code') ) || strcasecmp($request->session()->get('captcha_code'), $request->captcha_code) != 0){  
            return response()->json(['success' => false,'message' => 'The Captcha code does not match!']);
    	}else{
    	    return response()->json(['success' => true,'message' => 'The Captcha code does match!']);;
    	}
}
    
public function offers(Request $request)
{
    $summary = $this->getSummaryCount();
    $title = "byyu";

    $data_arr = [
        'title' => "byyu Online Gifts Dubai | byyu Online Gift Store | byyu Dubai",
        'keywords' => "",
        'description' => "",
        'canonical' => ""
    ];

    $nodeappUrl = env('NODE_APP_URL');
    $data = []; // initialize to avoid undefined variable

    //===========current location fetch api=================
    try {
        $client = new Client(['timeout' => 10]);
        $response = $client->post($nodeappUrl . 'fetchCountryCode');

        if ($response->getStatusCode() === 200) {
            $data = json_decode($response->getBody()->getContents(), true);
        }
    } catch (RequestException $e) {
        \Log::error('RequestException in offers: ' . $e->getMessage());
    } catch (\Exception $e) {
        \Log::error('General Exception in offers: ' . $e->getMessage());
    }

    return view('offers', compact('title', 'data_arr', 'data', 'summary'));
}

    
public function privacypolicy(Request $request)
{
    $title = "byyu";

    $data_arr = [
        'title' => "Privacy Policy | Online Gift Shops in Dubai",
        'keywords' => "",
        'description' => "Discover our trusted online gift shops in Dubai. Explore unique collections with confidence knowing your data is secured by our strict Privacy Policy.",
        'canonical' => "https://www.byyu.com/privacypolicy"
    ];

    $nodeappUrl = env('NODE_APP_URL');
    $data = []; // initialize

    //===========current location fetch api=================
    try {
        $client = new Client(['timeout' => 10]);
        $response = $client->post($nodeappUrl . 'appprivacyNew', [
            'json' => [] // empty body for now
        ]);

        if ($response->getStatusCode() === 200) {
            $data = json_decode($response->getBody()->getContents(), true);
        }
    } catch (RequestException $e) {
        \Log::error('RequestException in privacypolicy: ' . $e->getMessage());
    } catch (\Exception $e) {
        \Log::error('General Exception in privacypolicy: ' . $e->getMessage());
    }

    return view('privacypolicy', compact('title', 'data_arr', 'data'));
}

    
public function termsconditions(Request $request)
{
    $summary = $this->getSummaryCount();
    $title = "byyu";

    $data_arr = [
        'title' => "Terms and Condition | Order Flowers Online Dubai",
        'keywords' => "",
        'description' => "Review our Terms and Conditions before you order flowers online in Dubai. We ensure a seamless experience for your floral gifting needs.",
        'canonical' => "https://www.byyu.com/termsconditions"
    ];

    $nodeappUrl = env('NODE_APP_URL');
    $data = []; // initialize to avoid undefined variable

    //===========current location fetch api=================
    try {
        $client = new Client(['timeout' => 10]);
        $response = $client->post($nodeappUrl . 'apptermsNew', [
            'json' => [] // no request body for now
        ]);

        if ($response->getStatusCode() === 200) {
            $data = json_decode($response->getBody()->getContents(), true);
        }
    } catch (RequestException $e) {
        \Log::error('RequestException in termsconditions: ' . $e->getMessage());
    } catch (\Exception $e) {
        \Log::error('General Exception in termsconditions: ' . $e->getMessage());
    }

    return view('termsconditions', compact('title', 'data_arr', 'data', 'summary'));
}

   
public function comingsoon(Request $request)
{
    $summary = $this->getSummaryCount();
    $title = "byyu";

    $data_arr = [
        'title' => "byyu Online Gift Store - byyu Dubai",
        'keywords' => "",
        'description' => "Explore byyu Online Gift Store for unique gifts and find the best selections at byyu Dubai. Discover quality, convenience, and exceptional service for all your gifting needs.",
        'canonical' => "https://www.byyu.com/comingsoon"
    ];

    $nodeappUrl = env('NODE_APP_URL');
    $data = []; // initialize to avoid undefined variable

    //===========current location fetch api=================
    try {
        $client = new Client(['timeout' => 10]);
        $response = $client->post($nodeappUrl . 'fetchCountryCode');

        if ($response->getStatusCode() === 200) {
            $data = json_decode($response->getBody()->getContents(), true);
        }
    } catch (RequestException $e) {
        \Log::error('RequestException: ' . $e->getMessage());
    } catch (\Exception $e) {
        \Log::error('General Exception: ' . $e->getMessage());
    }

    return view('comingsoon', compact('title', 'data_arr', 'data', 'summary'));
}


public function registeruser(Request $request)
{
        $nodeappUrl = env('NODE_APP_URL');

        // Define validation rules
        $rules = [
            'name' => 'required',
            'user_email' => 'required|email|regex:/^[\w.%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}$/',
            'mobile' => 'required|numeric',
            'privacy_policy_flag' => 'accepted'
        ];

        // Define custom error messages (optional)
        $messages = [
            'name.required' => 'name field is required.',
            'user_email.required' => 'email field is required.',
            'user_email.email' => 'email must be a valid email address.',
            'user_email.regex' => 'email must be a valid email address',
            'mobile.required' => 'mobile number is required.',
            'mobile.numeric' => 'mobile number must be a valid number.',
            'privacy_policy_flag.accepted' => 'You must accept the privacy policy.'
        ];

        // Validate the request
        $validated = $request->validate($rules, $messages);

        try {
            $client = new Client(['timeout' => 10,]);
            $requestData = [
                'name' => $request->name,
                'user_email' => $request->user_email,
                'user_phone' => $request->mobile,
                'dialcode' => $request->country_code,
                'country_code' => $request->country_code,
                'privacy_policy_flag' => $request->privacy_policy_flag === 'on' ? 1 : 0, // Set 1 if privacy_policy_flag is 'on', otherwise 0
                'flag_code' => $request->selected_flag_emoji,
                'dob' => $request->dob,
                'referral_code' => $request->referral_code,
                'whatsapp_flag' => $request->has('whatsapp_flag') ? 1 : 0, // Check if whatsapp_flag exists
                'user_gender'=>$request->user_gender

            ];
            // echo "<pre>";print_r($requestData); exit;


            $response = $client->post($nodeappUrl . 'register_details', [
                'json' => $requestData
            ]);

            $statusCode = $response->getStatusCode();

            if ($statusCode == 200) {
                $data = json_decode($response->getBody()->getContents(), true);


                if ($data['status'] == 1) {
                    $randomString = substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789'), 0, 24);
                    $combinedString = $data['data']['id'] . $randomString;
                    $encodedId = base64_encode($combinedString);
                    $userString = substr($encodedId, 0, 32);

                    return redirect()->route('loginotp', ['id' => $data['data']['id']]);
                } elseif ($data['status'] == 2) {
                    return redirect()->route('register');
                } else {
                    return back()->with('error', $data['message']);
                }
            } else {
                return back()->with('error', 'Unexpected response from server.');
            }
        } catch (RequestException $e) {
            $errorMessage = $e->getMessage(); // Handle the exception
            return back()->with('error', 'Request failed: ' . $errorMessage);
        } catch (\Exception $e) {
            $errorMessage = $e->getMessage(); // Other exceptions occurred
            return back()->with('error', 'An error occurred: ' . $errorMessage);
        }
    }

public function loginotpsubmit(Request $request)
{

        $nodeappUrl = env('NODE_APP_URL');
           $rules = [
            'otp' => 'required',
        ];

        $messages = [
            'otp.required' => 'The otp field is required.',

        ];
        $validated = $request->validate($rules, $messages);
        try {
            $client = new Client(['timeout' => 10,]);
            $requestData = [
                'otp' => $request->otp,
                "user_phone"=> $request->user_phone,
                "country_code"=> $request->country_code,
                "dialcode"=> $request->dialcode,
                "referral_code"=>"",
                "device_id"=> $request->device_id,

            ];


            $response = $client->post($nodeappUrl . 'verify_phone', [
                'json' => $requestData
            ]);

            $statusCode = $response->getStatusCode();

            if ($statusCode == 200) {
                $data = json_decode($response->getBody()->getContents(), true);


                if ($data['status'] == 1) {

                           $client = new Client(['timeout' => 10,]);
                            $responsenew = $client->post($nodeappUrl.'fetchuser', [
                            'json' => [
                            'user_id' => $request->userid,
                            ]
                            ]);
                            $statusCodenew = $responsenew->getStatusCode();

                            if ($statusCodenew == 200) {
                                // Response is successful, decode the JSON response
                                $datanew = json_decode($responsenew->getBody()->getContents(), true);

                                $request->session()->put('userdata', $datanew['user']);
				
				$request->session()->put('userdata', $datanew['user']);
                                if($request->session()->get('wishlist_product_id')){
                                
                                    $client = new Client(['timeout' => 10,]);
                                    $response = $client->post($nodeappUrl.'add_rem_wishlist', [
                                    'json' => [
                                        "user_id"=> $request->userid,
                                        "varient_id"=>$request->session()->get('wishlist_product_id')
                                    ]
                                    ]);
                                    
                                    // Check the response status code
                                    $statusCode = $response->getStatusCode();
                                    
                                    if ($statusCode == 200) {
                                        // Response is successful, decode the JSON response
                                        if(session()->get('wishlist_product_id')){
                                            session()->forget('wishlist_product_id');
                                        }
                                        // Process the data as needed
                                    } 
                                
                                }

                                if($request->session()->get('targetPage')){
                                    $targetUrl = $request->session()->get('targetPage');
                                    if(session()->get('targetPage')){
                                        session()->forget('targetPage');
                                    }

                                    if($request->session()->get('addToCartData')){
                                        $data = array('user_id'=>$request->userid) + $request->session()->get('addToCartData');
                                        $client = new Client(['timeout' => 10,]);
                                        $response = $client->post($nodeappUrl.'add_to_cart', [
                                        'json' => $data
                                        ]);

                                        // Check the response status code
                                        $statusCode = $response->getStatusCode();
                                        
                                        if ($statusCode == 200) {
                                            if(session()->get('addToCartData')){
                                                session()->forget('addToCartData');
                                            }
                                            return redirect('cart-summary');
                                        }
                                    }
                                    return redirect('cart-summary');
                                }


                                return redirect()->route('home');


                            } else {
                                // Handle non-200 status code
                                // You may throw an exception or handle it according to your requirements
                            }


                } elseif ($data['status'] == 2) {

                    return redirect()->back()->with('error', $data['message']);
                } else {
                    return redirect()->back()->with('error', $data['message']);

                }
            } else {
                return back()->with('error', 'Unexpected response from server.');
            }
        } catch (RequestException $e) {
            $errorMessage = $e->getMessage(); // Handle the exception
            return back()->with('error', 'Request failed: ' . $errorMessage);
        } catch (\Exception $e) {
            $errorMessage = $e->getMessage(); // Other exceptions occurred
            return back()->with('error', 'An error occurred: ' . $errorMessage);
        }


    }
   
public function userprofilesubmit(Request $request)
{

        $nodeappUrl = env('NODE_APP_URL');
        $rules = [
            'name' => 'required',

        ];
        $messages = [
            'name.required' => 'The name field is required.',

        ];
        if ($request->privacy == 0) {
            $rules['privacy_policy_flag'] = 'accepted';
            $messages['privacy_policy_flag.accepted'] = 'You must accept the privacy policy.';
        }


        $validated = $request->validate($rules, $messages);
        try {
            if (session()->has('userdata')) {
                $user = session()->get('userdata');
            $client = new Client(['timeout' => 10,]);
            $requestData = [
                'name' => $request->name,
                'email' => $request->email,
                'user_phone' => $request->mobile,
                'dob' => $request->dob,
                'country_code' => $request->country_code,
                'privacy_policy_flag' => $request->privacy_policy_flag === 'on' ? 1 : 0, // Set 1 if 'on', otherwise 0
                'user_gender' => $request->user_gender,
                'user_id' => $user['id'],
                'whatsapp_flag' => $request->has('whatsapp_flag') ? 1 : 0, // Check if whatsapp_flag exists
                'flag_code'=>$request->selected_flag_emoji

            ];

            if ($request->privacy == 0) {
                // If privacy is 0, set privacy_policy_flag based on the value of $request->privacy_policy_flag
                $requestData['privacy_policy_flag'] = $request->privacy_policy_flag === 'on' ? 1 : 0;
            } else {
                // If privacy is not 0, set privacy_policy_flag to 1
                $requestData['privacy_policy_flag'] = 1;
            }



            $response = $client->post($nodeappUrl . 'profile_update', [
                'json' => $requestData
            ]);

            $statusCode = $response->getStatusCode();


            if ($statusCode == 200) {
                $data = json_decode($response->getBody()->getContents(), true);


                if ($data['status'] == 1) {
                    $request->session()->put('userdata', $data['data']);
                    if(!empty(session()->get('targetPage'))){

                      $url = session()->get('targetPage');
                      session()->forget('targetPage');
                        // echo "here".$url;exit;
                        return redirect($url);
                    }else{
                        return redirect()->route('userprofile')->with('success', $data['message']);    
                    }
                    
                } elseif ($data['status'] == 2) {
                    return back()->with('error', $data['message']);
                } else {
                    return back()->with('error', $data['message']);
                }
            } else {
                return back()->with('error', 'Unexpected response from server.');
            }
        }
        } catch (RequestException $e) {
            $errorMessage = $e->getMessage(); // Handle the exception
            return back()->with('error', 'Request failed: ' . $errorMessage);
        } catch (\Exception $e) {
            $errorMessage = $e->getMessage(); // Other exceptions occurred
            return back()->with('error', 'An error occurred: ' . $errorMessage);
        }

    }

public function address()
{
    if (!session()->has('userdata')) {
        return redirect()->route('login');
    }

    $summary = $this->getSummaryCount();
    $title = "byyu";

    $data_arr = [
        'title' => "byyu Online Gifts Dubai | byyu Online Gift Store | byyu Dubai",
        'keywords' => "",
        'description' => "",
        'canonical' => ""
    ];

    $nodeappUrl = env('NODE_APP_URL');
    $user = session()->get('userdata');
    $addresses = []; // initialize

    try {
        $client = new Client(['timeout' => 10]);
        $response = $client->post($nodeappUrl . 'show_address', [
            'json' => [
                'user_id' => $user['id'],
            ]
        ]);

        if ($response->getStatusCode() === 200) {
            $addressData = json_decode($response->getBody()->getContents(), true);
            $addresses = $addressData['data'] ?? [];
        }
    } catch (RequestException $e) {
        \Log::error('RequestException in address: ' . $e->getMessage());
    } catch (\Exception $e) {
        \Log::error('General Exception in address: ' . $e->getMessage());
    }

    return view('aboutuser.useraddress', compact('title', 'data_arr', 'addresses', 'user', 'summary'));
}

public function giftvoucher()
{
    if (!session()->has('userdata')) {
        return redirect()->route('login');
    }

    $summary = $this->getSummaryCount();
    $title = "byyu";

    $data_arr = [
        'title' => "byyu Online Gifts Dubai | byyu Online Gift Store | byyu Dubai",
        'keywords' => "",
        'description' => "",
        'canonical' => ""
    ];

    $nodeappUrl = env('NODE_APP_URL');
    $user = session()->get('userdata');
    $addresses = []; // initialize

    try {
        $client = new Client(['timeout' => 10]);
        $response = $client->post($nodeappUrl . 'show_address', [
            'json' => [
                'user_id' => $user['id'],
            ]
        ]);

        if ($response->getStatusCode() === 200) {
            $addressData = json_decode($response->getBody()->getContents(), true);
            $addresses = $addressData['data'] ?? [];
        }
    } catch (RequestException $e) {
        \Log::error('RequestException in giftvoucher: ' . $e->getMessage());
    } catch (\Exception $e) {
        \Log::error('General Exception in giftvoucher: ' . $e->getMessage());
    }

    return view('aboutuser.giftvoucher', compact('title', 'data_arr', 'addresses', 'user', 'summary'));
}

    
public function redeemgiftvoucher(Request $request)
{
    if (!session()->has('userdata')) {
        return redirect()->route('login');
    }

    $summary = $this->getSummaryCount();
    $title = "byyu";

    $data_arr = [
        'title' => "byyu Online Gifts Dubai | byyu Online Gift Store | byyu Dubai",
        'keywords' => "",
        'description' => "",
        'canonical' => ""
    ];

    $nodeappUrl = env('NODE_APP_URL');
    $user = session()->get('userdata');

    try {
        $client = new Client(['timeout' => 10]);
        $response = $client->post($nodeappUrl . 'reward_wallet', [
            'json' => [
                "user_id" => $user['id'],
                "reward_code" => $request->gift_code,
                "device_id" => ""
            ]
        ]);

        if ($response->getStatusCode() === 200) {
            $redeemResponse = json_decode($response->getBody()->getContents(), true);

            if (!empty($redeemResponse['status']) && $redeemResponse['status'] == 1) {
                return redirect()->back()->with('message', $redeemResponse['message']);
            } else {
                return redirect()->back()->with('error', $redeemResponse['message'] ?? 'Something went wrong.');
            }
        }

    } catch (RequestException $e) {
        \Log::error('RequestException in redeemgiftvoucher: ' . $e->getMessage());
        return redirect()->back()->with('error', 'Failed to redeem voucher. Please try again.');
    } catch (\Exception $e) {
        \Log::error('General Exception in redeemgiftvoucher: ' . $e->getMessage());
        return redirect()->back()->with('error', 'Something went wrong. Please try again.');
    }
}

    
public function getmap($addresstype, $id)
{
	   //session()->put('targetPage','cart');
        return view('map',compact('addresstype'));
    }

public function addressnew(Request $request,$addresstype,$id)
{
	
    $ipAddress = $request->ip();
        
    $client = new Client(['timeout' => 10,]);
    $response = $client->get("http://ip-api.com/json/{$ipAddress}");
    if($response->getStatusCode() == 200){
      $data_ss = json_decode($response->getBody());
    //   print_r($data_ss);exit;
      $country_code = "";
    }else{
      $country_code="";   
    }    
    
    $summary = $this->getSummaryCount();
    $title = "byyu";
    $data_arr = array();
    $data_arr['title'] = "byyu Online Gifts Dubai | byyu Online Gift Store | byyu Dubai";
    $data_arr['keywords'] = "";
    $data_arr['description'] = "";
    $data_arr['canonical'] = "";
    $nodeappUrl = env('NODE_APP_URL');
    $addressdata=array();
    try {
    if (session()->has('userdata')) {
        $user = session()->get('userdata');
        $client = new Client(['timeout' => 10,]);
		$data=array();
        if($id == $user['id']){
            $responsenew = $client->post($nodeappUrl.'fetchuser_addresses', [
                'json' => [
					'user_id'=>$id,
                ]
                ]);

                $addressdata = json_decode($responsenew->getBody()->getContents(), true);


                    return view('address.address-new', compact('title','data_arr','addressdata','summary','country_code'));

        }else{
            
            $response = $client->post($nodeappUrl.'show_address_edit', [
            'json' => [
            'address_id'=>$id,
            ]
            ]);
            
            $data = json_decode($response->getBody()->getContents(), true);
            $responsenew = $client->post($nodeappUrl.'fetchuser_addresses', [
                'json' => [
                'user_id'=>$user['id'],
                ]
                ]);

                $addressdata = json_decode($responsenew->getBody()->getContents(), true);

                if (!empty($data)) {
                    return view('address.address-new', compact('title','data_arr','data','addressdata','summary','country_code'));
                }
        }


      }
    } catch (RequestException $e) {
        $errorMessage = $e->getMessage(); // Handle the exception // Log the error or return a response indicating a failure
    } catch (\Exception $e) {
        $errorMessage = $e->getMessage(); // Other exceptions occurred // Handle the exception // Log the error or return a response indicating a failure
    }
	

    return view('address.address-new', compact('title','data_arr','summary','addressdata'));


   }

public function addaddress(Request $request)
{
    
    // echo $request->userprofile;die();

                    //  echo "<pre>";print_r($request->all());exit;
                       

         $rules = [
            'name' => 'required',
            'user_phone' => 'required|numeric',
            'cityname' => 'required',
            'vila' => 'required',
            'apartment' => 'required',
            'street' => 'required',
            'option'=>'required',

        ];

        $messages = [
            'name.required' => 'name field is required.',
            'user_phone.required' => 'mobile field is required.',
            'user_phone.numeric' => 'mobile number must be a valid number.',
            'cityname.required' => 'city name is required.',
            'vila.required' => 'Building name field is required.',
            'apartment.required' => 'apartment field is required.',
            'street.required' => 'street field is required.',
            'option.required' => 'Type of addres field is required.',


        ];

        $validated = $request->validate($rules, $messages);

    if (session()->has('userdata')) {
        $user = session()->get('userdata');

        $nodeappUrl = env('NODE_APP_URL');

        // Prepare the data to be sent to the API
        $requestData = [
            'user_id' => $user['id'],
            'type' => $request->option,
            'receiver_name' => $request->name, // Use the validated name from the request
            'receiver_phone' => $request->user_phone,
            'cityname' => $request->cityname,
            'society_name'=>$request->street,
            'building_villa' => $request->apartment,
            'house_no' => $request->vila,
            'landmark' => $request->landmark, // This might be overwritten later, depending on how your API behaves
            'flag_code'=>$request->selected_flag_emoji,
            'country_code'=>$request->country_code,
            'city_name'=>$request->city,
            'lat'=>$request->lat,
            'lng'=>$request->lng,
            'whom'=>$request->whom,


        ];


        if (!empty($request->address_id)) {
            $requestData['address_id'] = $request->address_id;
        }else{
            $requestData['whome'] = $request->whom; // Conditionally set 'whome' based on the request

        }

        try {

            if (empty($request->address_id)) {
                $client = new Client(['timeout' => 10,]);

                $response = $client->post($nodeappUrl . 'add_address', [
                    'json' => $requestData
                ]);
            } else {
                $client = new Client(['timeout' => 10,]);


                $response = $client->post($nodeappUrl . 'edit_address', [
                    'json' => $requestData
                ]);
            }

            $statusCode = $response->getStatusCode();
            
            if($request->userprofile == "cart") {
            // return redirect()->route('cartaddress');
            return redirect()->route('checkout.unified');
            }else{
            return redirect()->route('address');
            }
            
            
            

            if ($statusCode == 200) {
                $data = json_decode($response->getBody()->getContents(), true);


                // if ($data['status'] == 1) {
                    
                // } else {
                //     return back()->with('error', $data['message']);
                // }
            } else {
                return back()->with('error', 'Unexpected response from server.');
            }
        } catch (\GuzzleHttp\Exception\RequestException $e) {
            $errorMessage = $e->getMessage(); // Handle the exception
            return back()->with('error', 'Request failed: ' . $errorMessage);
        } catch (\Exception $e) {
            $errorMessage = $e->getMessage(); // Other exceptions occurred
            return back()->with('error', 'An error occurred: ' . $errorMessage);
        }
    } else {
        return redirect()->route('login')->with('error', 'User not authenticated.');
    }
}

public function  deleteaddress($addressid)
{
        $nodeappUrl = env('NODE_APP_URL');

        try {
        if (session()->has('userdata')) {
            $user = session()->get('userdata');
            $client = new Client(['timeout' => 10,]);
            $response = $client->post($nodeappUrl.'remove_address', [
            'json' => [
            'user_id' => $user['id'],
            'address_id'=>$addressid,
            ]
            ]);

            // Check the response status code
            $statusCode = $response->getStatusCode();

            if ($statusCode == 200) {
                $data = json_decode($response->getBody()->getContents(), true);
                if ($data['status'] == 1) {
                    return redirect()->back()->with('success', $data['message']);
                } elseif ($data['status'] == 2) {
                    return redirect()->back()->with('success', $data['message']);

                } else {
                    return back()->with('error', $data['message']);
                }

            } else {
           }

          }
        } catch (RequestException $e) {
            $errorMessage = $e->getMessage(); // Handle the exception // Log the error or return a response indicating a failure
        } catch (\Exception $e) {
            $errorMessage = $e->getMessage(); // Other exceptions occurred // Handle the exception // Log the error or return a response indicating a failure
        }

    }

public function couponslist()
{
    $summary = $this->getSummaryCount();
    $title = "byyu";

    $data_arr = [
        'title' => "byyu Online Gifts Dubai | byyu Online Gift Store | byyu Dubai",
        'keywords' => "",
        'description' => "",
        'canonical' => ""
    ];

    $nodeappUrl = env('NODE_APP_URL');
    $data = []; // if needed in view
    $userdata = []; // if needed in view
    $couponList = []; // initialize

    try {
        $client = new Client(['timeout' => 10]);
        $response = $client->post($nodeappUrl . 'couponlist', [
            'json' => [
                "device_id" => ""
            ]
        ]);

        if ($response->getStatusCode() === 200) {
            $responseData = json_decode($response->getBody()->getContents(), true);
            $couponList = !empty($responseData['data']) ? $responseData['data'] : [];
        }
    } catch (RequestException $e) {
        \Log::error('RequestException in couponslist: ' . $e->getMessage());
    } catch (\Exception $e) {
        \Log::error('General Exception in couponslist: ' . $e->getMessage());
    }

    return view('aboutuser.couponslist', compact('title', 'data', 'data_arr', 'userdata', 'summary', 'couponList'));
}


public function updatemobilenumber(Request $request)
{
        $summary = $this->getSummaryCount();

        $title = "byyu";
        $data_arr = array();
        $data_arr['title'] = "byyu Online Gifts Dubai | byyu Online Gift Store | byyu Dubai";
        $data_arr['keywords'] = "";
        $data_arr['description'] = "";
        $data_arr['canonical'] = "";
        $nodeappUrl = env('NODE_APP_URL');
        $data=array();
        $userdata=array();
        $couponList=array();
        
        $this->loggedInUser = !empty($request->session()->get('userdata'))? $request->session()->get('userdata'):[];
        if(empty($this->loggedInUser)){
            return redirect()->route('login');
        }
            
        $userdata = array();
        if (session()->has('userdata')) {
            $user = session()->get('userdata');
            $client = new Client(['timeout' => 10,]);
            $response = $client->post($nodeappUrl.'fetchuser', [
            'json' => [
            'user_id' => $user['id'],
            ]
            ]);

            // Check the response status code
            $statusCode = $response->getStatusCode();

            if ($statusCode == 200) {
                $userdata1 = json_decode($response->getBody()->getContents(), true);
                $userdata=$userdata1['user'];
                $request->session()->put('userdata', $userdata);
            }

        }
        // print_r($userdata);exit;
  
        return view('aboutuser.updatemobilenumber', compact('title', 'data','data_arr','userdata','summary'));
    }
    
public function contactus_submit(Request $request)
{
        $summary = $this->getSummaryCount();

        $title = "byyu";
        $data_arr = array();
        $data_arr['title'] = "byyu Online Gifts Dubai | byyu Online Gift Store | byyu Dubai";
        $data_arr['keywords'] = "";
        $data_arr['description'] = "";
        $data_arr['canonical'] = "";
        $nodeappUrl = env('NODE_APP_URL');
            
        $userdata = array();
        $client = new Client(['timeout' => 10,]);
        $response = $client->post($nodeappUrl.'contactus_submit', [
        'json' => [
            "firstname"=>$request->firstname,
            "lastname"=>$request->lastname,
            "email"=>$request->email,
            "mobileno"=>$request->mobileno,
            "message"=>$request->message
        ]
        ]);

        // Check the response status code
        $statusCode = $response->getStatusCode();

        if ($statusCode == 200) {
            $data = json_decode($response->getBody()->getContents(), true);
            if ($data['status'] == 1) {
                return redirect()->back()->with('success', $data['message']);
            } else {
                return redirect()->back()->with('error', $data['message']);
            }
        }
    }	
    
public function deleteaccount(Request $request)
{
        $summary = $this->getSummaryCount();

        $title = "byyu";
        $data_arr = array();
        $data_arr['title'] = "byyu Online Gifts Dubai | byyu Online Gift Store | byyu Dubai";
        $data_arr['keywords'] = "";
        $data_arr['description'] = "";
        $data_arr['canonical'] = "";
        $nodeappUrl = env('NODE_APP_URL');
         
        $this->loggedInUser = !empty($request->session()->get('userdata'))? $request->session()->get('userdata'):[];    
        $userdata = array();
        $client = new Client(['timeout' => 10,]);
        $response = $client->post($nodeappUrl.'user_deactivate', [
            'json' => [
                "user_id"=>!empty($this->loggedInUser['id'])? $this->loggedInUser['id']:'',
                "activate_deactivate_status"=>"deactivate",
                "deactivate_by"=>"Customer"
            ]
        ]);

        // Check the response status code
        $statusCode = $response->getStatusCode();

        if ($statusCode == 200) {
            $data = json_decode($response->getBody()->getContents(), true);
            if ($data['status'] == 1) {
                return  redirect()->route('logout')->with('success', $data['message']);
            } else {
                return redirect()->back()->with('error', $data['message']);
            }
        }
    }


public function sendsms()
{
$otpval="123456";   
$Contacts="971585972287";
$user_name="developer@Byyu.com";
$password="Byyu@54321#";
$api_key="C2004469656b020880d071.35224989";

$SenderId="byyu";
$message="Your ultimate shopping experience begins in a few seconds! Your OTP to access your profile is $otpval ISPD3gfhC72"; 
$url="https://customers.smartvision.ae/sms/smsapi?api_key=".$api_key."&type=text&contacts=".$Contacts."&senderid=".$SenderId."&msg=".urlencode($message);
$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$response = curl_exec($ch);
curl_close($ch);
print_r($response);die();
}


public function applink(Request $request)
{
    try {
        // Get platform from query parameter or detect from user agent
        $platform = $request->get('platform', '');
        
        // Detect platform from user agent if not provided
        if (empty($platform)) {
            $userAgent = $request->header('User-Agent', '');
            if (stripos($userAgent, 'android') !== false) {
                $platform = 'android';
            } elseif (stripos($userAgent, 'iphone') !== false || stripos($userAgent, 'ipad') !== false || stripos($userAgent, 'ios') !== false) {
                $platform = 'ios';
            } else {
                // Default to android if can't detect
                $platform = 'android';
            }
        }
        
        // Normalize platform name
        $platform = strtolower($platform);
        if ($platform === 'iphone' || $platform === 'ipad') {
            $platform = 'ios';
        }
        
        // Get app store links from database
        $androidStoreLink = DB::table('app_versioning')
            ->where('app_name', 'customer')
            ->where('platform', 'android')
            ->value('app_link');
            
        $iosStoreLink = DB::table('app_versioning')
            ->where('app_name', 'customer')
            ->where('platform', 'ios')
            ->value('app_link');
        
        // App package names (from .well-known files)
        $androidPackage = 'com.byyu';
        $iosBundleId = 'com.byyu'; // From PLGTTQTJRJ.com.byyu
        
        // Build deep link URLs
        $currentUrl = $request->fullUrl();
        $deepLinkPath = $request->get('path', ''); // Optional path parameter
        
        // Android Intent URL (tries to open app, falls back to Play Store)
        $androidIntentUrl = "intent://byyu.com/applink" . ($deepLinkPath ? "/{$deepLinkPath}" : "") . "#Intent;scheme=https;package={$androidPackage};S.browser_fallback_url=" . urlencode($androidStoreLink ?? 'https://play.google.com/store/apps/details?id=' . $androidPackage) . ";end";
        
        // iOS Universal Link (works automatically if app installed, otherwise shows page)
        $iosUniversalLink = url('/applink' . ($deepLinkPath ? "/{$deepLinkPath}" : ""));
        
        // If requesting JSON, return JSON response
        if ($request->wantsJson() || $request->get('format') === 'json') {
            return response()->json([
                'status' => 1,
                'message' => 'App links retrieved successfully',
                'data' => [
                    'android_app_link' => $androidStoreLink ?? '',
                    'ios_app_link' => $iosStoreLink ?? '',
                    'android_intent_url' => $androidIntentUrl,
                    'ios_universal_link' => $iosUniversalLink,
                    'detected_platform' => $platform,
                    'android_package' => $androidPackage,
                    'ios_bundle_id' => $iosBundleId
                ]
            ]);
        }
        
        // For iOS: Universal Links work automatically, but we show page as fallback
        // For Android: We'll use JavaScript to try intent URL, then fallback to Play Store
        
        // Default: Show a page with auto-redirect JavaScript
        $title = "Opening BYYU App...";
        $data_arr = [
            'title' => "BYYU App - Online Gift Store Dubai",
            'keywords' => "byyu app, download byyu, mobile app",
            'description' => "Opening the BYYU mobile app or redirecting to download",
            'canonical' => url('/applink')
        ];
        
        $summary = $this->getSummaryCount();
        
        return view('applink', compact(
            'title', 
            'data_arr', 
            'summary', 
            'androidStoreLink', 
            'iosStoreLink', 
            'platform',
            'androidIntentUrl',
            'iosUniversalLink',
            'androidPackage',
            'iosBundleId'
        ));
        
    } catch (\Exception $e) {
        Log::error('App link error: ' . $e->getMessage());
        
        // Return error response
        if ($request->wantsJson() || $request->get('format') === 'json') {
            return response()->json([
                'status' => 0,
                'message' => 'Failed to retrieve app links',
                'error' => $e->getMessage()
            ], 500);
        }
        
        return redirect('/')->with('error', 'Unable to load app links. Please try again later.');
    }
}

}
