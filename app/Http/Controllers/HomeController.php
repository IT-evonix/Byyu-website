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
use App\Traits\ProfileTrait;
use Illuminate\Support\Facades\Log;

class HomeController extends Controller
{
 
protected $nodeappUrl;
protected $loggedInUser;
use ProfileTrait;

public function __construct(){
$this->nodeappUrl = env('NODE_APP_URL');
$this->nodeappnewUrl = env('NODE_APP_NEW_URL');
} 
    
public function index(Request $request)
{   
        
    // Summary Count
    $summary = $this->getSummaryCount();

    // Logged-in User
    $this->loggedInUser = $request->session()->get('userdata', []);

    // SEO Metadata
    $title = "Byyu";
    $data_arr = [
        'title'       => "Byyu Online Gift Store | Online Flowers Delivery in Dubai",
        'keywords'    => "",
        'description' => "Find the perfect gift at Byyu Online Gift Store! Enjoy seamless online flowers delivery in Dubai. Explore our exquisite collection today.",
        'canonical'   => "https://www.byyu.com/",
    ];

   $nodeappUrlNode = env('NODE_APP_NEW_URL');
	$nodeappUrl = env('NODE_APP_URL');
    $data = [];
    $searchfilters = [];
	$expicks=[];
	
	try {
            $client = new Client(['timeout' => 10,]);
            $response = $client->post($nodeappUrl.'getpicks', [
				'headers' => [
            'Accept' => 'application/json',
            'Content-Type' => 'application/json'
        	],
            'json' => [
            // Data to send in the request body
            'platform'=>"web",
            ]
            ]);
            // Check the response status code
            $statusCode = $response->getStatusCode();
            if ($statusCode == 200) {
                // Response is successful, decode the JSON response
                $dataAll = json_decode($response->getBody()->getContents(), true);
				
				 if (json_last_error() !== JSON_ERROR_NONE) {
            throw new \Exception('Invalid JSON: ' . json_last_error_msg());
        	}
				//print_r($dataAll);die;
				$expicks=$dataAll['picks'] ?? "";
				//print_r($expicks);die;
                // Process the data as needed
            } 
        } catch (RequestException $e) {
            $errorMessage = $e->getMessage(); // Handle the exception // Log the error or return a response indicating a failure
        } catch (\Exception $e) {
            $errorMessage = $e->getMessage(); // Other exceptions occurred // Handle the exception // Log the error or return a response 				indicating a failure
        }
        
        //api to getvoffer lebal active or not
	$offerStatus=[];
	try{
		$client = new Client(['timeout' => 10]);
        $response = $client->post($nodeappUrl . 'offerStatus', [
            'json' => ["page"=> "1"]
        ]);
      
       
		
		 if ($response->getStatusCode() == 200) {
            $responseData = json_decode($response->getBody()->getContents(), true);
			//print_r($responseData);die;
          	$offerStatus = $responseData['data'] ?? [];
               
        }
	}catch(\Exception $e) {
		//print_r($e->getMessage());die;
        \Log::error("Offer API error: " . $e->getMessage());
    }


    return view('index', compact('title', 'data_arr', 'data', 'searchfilters', 'summary','expicks','offerStatus'));

    //return view('index', compact('title', 'data_arr', 'data', 'searchfilters', 'summary'));
}
    
    
public function newindex(Request $request)
{
        $summary = $this->getSummaryCount();
        $this->loggedInUser = !empty($request->session()->get('userdata'))? $request->session()->get('userdata'):[];
        $title = "Byyu";
        $data_arr = array();
        $data_arr['title'] ="Byyu Online Gifts Dubai | Byyu Online Gifts Store | Byyu Duabi";
        $data_arr['keywords'] = "";
        $data_arr['description'] = "";
        $data_arr['canonical'] = "";
        
        $nodeappUrl = env('NODE_APP_URL');
        $data=array();
        $searchfilters=array();
        //===========ONEAPI=================
        try {
            $client = new Client(['timeout' => 10,]);
            $response = $client->post($nodeappUrl.'oneapi', [
            'json' => [
            // Data to send in the request body
            'user_id' => !empty($this->loggedInUser['id'])? $this->loggedInUser['id']:'',
            'platform'=>"web",
            ]
            ]);
            
            // Check the response status code
            $statusCode = $response->getStatusCode();
            
            if ($statusCode == 200) {
                // Response is successful, decode the JSON response
                $data = json_decode($response->getBody()->getContents(), true);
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

        try {
            $client = new Client(['timeout' => 10,]);
            $response = $client->get($nodeappUrl.'searchfilters', []);
            
            // Check the response status code
            $statusCode = $response->getStatusCode();
            
            if ($statusCode == 200) {
                // Response is successful, decode the JSON response
                $searchfilters = json_decode($response->getBody()->getContents(), true);
                $searchfilters = $searchfilters['data'];
                // echo "<pre>";print_r($searchfilters);echo "</pre>";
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
        
        return view('new-index', compact('title','data_arr','data','searchfilters','summary'));
    }

    


    
    
}