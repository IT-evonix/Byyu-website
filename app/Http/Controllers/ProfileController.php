<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Http;
use GuzzleHttp\Client;
use Carbon\carbon;
use Auth;
use Hash;
use Mail;
use DB;
use Session;
use App\Traits\ProfileTrait;
use Illuminate\Support\Facades\Log;

class ProfileController extends Controller
{
    
protected $nodeappUrl;
protected $loggedInUser;
use ProfileTrait;

public function __construct(){
$this->nodeappUrl = env('NODE_APP_URL');
} 

public function addToWishlist(Request $request)
{
    $product_id = $request->product_id;
    $this->loggedInUser = $request->session()->get('userdata', []);

    // If user is not logged in, store product in session and return message
    if (empty($this->loggedInUser)) {
        $request->session()->put('wishlist_product_id', $product_id);
        return response()->json([
            'success' => false,
            'message' => 'Please log in to add item to wishlist'
        ]);
    }

    //===========Call Node API to add/remove wishlist=================
    try {
        $client = new Client(['timeout' => 10]);
        $response = $client->post($this->nodeappUrl.'add_rem_wishlist', [
            'json' => [
                'user_id'    => $this->loggedInUser['id'],
                'varient_id' => $product_id
            ]
        ]);

        // Check the response status code
        if ($response->getStatusCode() === 200) {
            $addToWishlist = json_decode($response->getBody()->getContents(), true);
            return response()->json($addToWishlist);
        } else {
            Log::warning('Wishlist API returned non-200 status: '.$response->getStatusCode());
            return response()->json([
                'success' => false,
                'message' => 'Failed to add item to wishlist'
            ]);
        }
    } catch (RequestException $e) {
        Log::error('Wishlist RequestException: '.$e->getMessage());
        return response()->json([
            'success' => false,
            'message' => 'Server error while adding to wishlist'
        ]);
    } catch (\Exception $e) {
        Log::error('Wishlist Exception: '.$e->getMessage());
        return response()->json([
            'success' => false,
            'message' => 'Unexpected error while adding to wishlist'
        ]);
    }
}

public function getWishlist(Request $request)
{
    $summary = $this->getSummaryCount();
    $wishListItems = [];

    // Get logged-in user from session
    $this->loggedInUser = $request->session()->get('userdata', []);

    if (empty($this->loggedInUser)) {
        return redirect()->route('login');
    }

    try {
        $client = new Client(['timeout' => 10]);
        $response = $client->post($this->nodeappUrl.'show_wishlist', [
            'json' => [
                'user_id' => $this->loggedInUser['id'],
            ]
        ]);

        if ($response->getStatusCode() === 200) {
            $responseData = json_decode($response->getBody()->getContents(), true);
            $wishListItems = $responseData['data'] ?? [];
        } else {
            Log::warning('Wishlist API returned non-200 status: '.$response->getStatusCode());
        }
    } catch (RequestException $e) {
        Log::error('Wishlist RequestException: '.$e->getMessage());
    } catch (\Exception $e) {
        Log::error('Wishlist Exception: '.$e->getMessage());
    }

    return view('aboutuser.wishlist', compact('wishListItems', 'summary'));
}

}