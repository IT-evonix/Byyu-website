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
use Illuminate\Support\Facades\Log;//added by niks
use Illuminate\Support\Str;

class ProductController extends Controller
{

protected $nodeappUrl;
protected $loggedInUser;
protected $summary;
use ProfileTrait;
public function __construct(){

$this->nodeappUrl = env('NODE_APP_URL');
$this->nodeappnewUrl = env('NODE_APP_NEW_URL');
} 

// public function index(Request $request)
// {
//     $this->loggedInUser = $request->session()->get('userdata') ?? [];
//     $summary = $this->getSummaryCount();

//     // Redirect if + in category_id
//     if (!empty($request->category_id) && Str::contains($request->category_id, '+')) {
//         $category_name = str_replace("+", "-", $request->category_id);
//         return redirect('product-list/' . $category_name);
//     }

//     // Extract category id & name safely
//     $category_id = 0;
//     $category_name = '';
//     if (!empty($request->category_id)) {
//         $category_url = explode('-', $request->category_id);
//         $category_id = intval(end($category_url));
//         array_pop($category_url);
//         $category_name = ucwords(implode(' ', $category_url));
//     }

//     // Extract subcategory id
//     $subcatId = 0;
//     if (!empty($request->subcategory_id)) {
//         $subcatDataArr = explode('-', $request->subcategory_id);
//         $subcatId = $subcatDataArr[1] ?? 0;
//     }

//     $selectedFilters = !empty($request->selectedFilters) ? explode(',', $request->selectedFilters) : [];

//     // SEO meta defaults
//     $title = $category_name . " | Online Gift Shops in Dubai";
//     $data_arr = [
//         'title'       => $title,
//         'keywords'    => "",
//         'description' => "",
//         'canonical'   => env('APP_URL') . "product-list/" . ($request->category_id ?? ''),
//         'image'       => ''
//     ];

//     // ===== Categories API =====
//     $categories = [];
//     try {
//         $client = new Client(['timeout' => 10]);
//         $response = $client->post($this->nodeappnewUrl . 'catee', [
//             'json' => ["page" => "1"]
//         ]);

//         if ($response->getStatusCode() == 200) {
//             $categories = json_decode($response->getBody()->getContents(), true);
//             $categories = $categories['data'] ?? [];

//             foreach ($categories as $category) {
//                 if ($category['cat_id'] == $category_id) {
//                     $data_arr['description'] = $category['meta_description'] ?? '';
//                     $data_arr['title'] = $category['meta_title'] ?? $title;
//                     $data_arr['image'] = !empty($category['image'])
//                         ? env('BUNNY_NET_URL') . $category['image'] . '?width=256&height=256'
//                         : '';
//                 }
//             }
//         }
//     } catch (\Exception $e) {
//         \Log::error("Categories API error: " . $e->getMessage());
//     }

//     // ===== Filters API =====
//     $filterOccasion = $filterPrice = $filterDiscount = $filterSort = [];
//     try {
//         $client = new Client(['timeout' => 10]);
//         $response = $client->post($this->nodeappnewUrl . 'sortfillter', [
//             'json' => ["page" => "1"]
//         ]);

//         if ($response->getStatusCode() == 200) {
//             $filterData = json_decode($response->getBody()->getContents(), true);
//             $filterPrice    = $filterData['filter_price'] ?? [];
//             $filterDiscount = $filterData['filter_discount'] ?? [];
//             $filterOccasion = $filterData['occasion'] ?? [];
//             $filterSort     = $filterData['sort'] ?? [];
//         }
//     } catch (\Exception $e) {
//         \Log::error("Filters API error: " . $e->getMessage());
//     }

//     // ===== Events API =====
//     $events = [];
//     try {
//         $client = new Client(['timeout' => 10]);
//         $response = $client->post($this->nodeappUrl . 'all_event', [
//             'json' => ["page" => "1"]
//         ]);

//         if ($response->getStatusCode() == 200) {
//             $responseData = json_decode($response->getBody()->getContents(), true);
//             $events = $responseData['data'] ?? [];
//         }
//     } catch (\Exception $e) {
//         \Log::error("Events API error: " . $e->getMessage());
//     }

//     // ===== Products API with Pagination =====
//     $page = $request->get('page', 1);

//     $categoryProducts = [];
//     $pagination = [
//         'current_page' => $page,
//         'total_pages'  => 1
//     ];

//     try {
//         $client = new Client(['timeout' => 10]);
//         $url = !empty($request->subcategory_id)
//             ? $this->nodeappnewUrl . 'sub_cat_product_new'
//             : $this->nodeappnewUrl . 'cat_Product_new';

//         $response = $client->post($url, [
//             'json' => [
//                 "cat_id"          => empty($subcatId) ? $category_id : $subcatId,
//                 "user_id"         => $this->loggedInUser['id'] ?? '',
//                 "platform"        => "web",
//                 "sortid"          => $request->sortid ?? "",
//                 "pricesortid"     => $request->pricesortid ?? "",
//                 "discountsortid"  => $request->discountsortid ?? "",
//                 "occasionid"      => $request->occasionid ?? "",
//                 "page"            => $page
//             ]
//         ]);

//         if ($response->getStatusCode() == 200) {
//             $categoryProductsNew = json_decode($response->getBody()->getContents(), true);

//             $categoryProducts = $categoryProductsNew['data'] ?? [];
//             $pagination = [
//                 'current_page' => $categoryProductsNew['pagination']['current_page'] ?? $page,
//                 'total_pages'  => $categoryProductsNew['pagination']['total_pages'] ?? 1
//             ];
// //print_r($filterOccasion);die();
//             if ($request->ajax()) {
//                 return view('includes.filtered-product-list', compact('categoryProducts', 'pagination','filterOccasion'));
//             } else {
//                 return view('category-product-listing', compact(
//                     'title', 'data_arr', 'categoryProducts', 'pagination',
//                     'categories', 'category_name', 'filterOccasion',
//                     'filterPrice', 'filterDiscount', 'filterSort',
//                     'selectedFilters', 'summary', 'events'
//                 ));
//             }
//         }
//     } catch (\Exception $e) {
//         \Log::error("Products API error: " . $e->getMessage());
//     }

//     // ===== Fallback full page =====
//     return view('category-product-listing', compact(
//         'title', 'data_arr', 'categoryProducts', 'pagination',
//         'categories', 'category_name', 'filterOccasion',
//         'filterPrice', 'filterDiscount', 'filterSort',
//         'selectedFilters', 'summary', 'events'
//     ));
// }

public function index(Request $request)
{

    $this->loggedInUser = $request->session()->get('userdata') ?? [];
    $summary = $this->getSummaryCount();

    // Redirect if + in category_id
    if (!empty($request->category_id) && Str::contains($request->category_id, '+')) {
        $category_name = str_replace("+", "-", $request->category_id);
        return redirect('product-list/' . $category_name);
    }

    // Extract category id & name safely
    $category_id = 0;
    $category_name = '';
    if (!empty($request->category_id)) {
        $category_url = explode('-', $request->category_id);
        $category_id = intval(end($category_url));
		
        array_pop($category_url);
        $category_name = ucwords(implode(' ', $category_url));
    }
	

    // Extract subcategory id
    //$subcatId = 0;
    //if (!empty($request->subcategory_id)) {
        //$subcatDataArr = explode('-', $request->subcategory_id);
        //$subcatId = $subcatDataArr[1] ?? 0;
    //}
	//code added by kausial
	$subcatId = 0;
	if (!empty($request->subcategory_id)) {
    $parts   = explode('-', $request->subcategory_id);
    $subcatId = intval(end($parts));   // exotic-flowers-26 -> 26
	}
	
	$eventId=0;
	if (!empty($request->event_id)) {
    $parts   = explode('-', $request->event_id);
    $eventId = intval(end($parts));   
	}
	
	$delivery_id=0;
	if(!empty($request->delivery_id))
	{
		$parts   = explode('-', $request->delivery_id);
		
    	$delivery_id = intval(end($parts));   
	}
	$special_id = 0;
	  if (!empty($request->special_id)) {
        $parts = explode('-', $request->special_id);
        if (isset($parts[1]) && strlen($parts[1]) >= 30) {
            $special_id = Str::substr($parts[1], 30, 31);
        }
    }

	
	
	
	
	
	
	

    $selectedFilters = !empty($request->selectedFilters) ? explode(',', $request->selectedFilters) : [];
	$subCategories = [];

    // SEO meta defaults
    $title = $category_name . " | Online Gift Shops in Dubai";
    $data_arr = [
        'title'       => $title,
        'keywords'    => "",
        'description' => "",
        'canonical'   => env('APP_URL') . "product-list/" . ($request->category_id ?? ''),
        'image'       => ''
    ];
	
	//api to getvoffer lebal active or not
	$offerStatus=[];
	try{
		$client = new Client(['timeout' => 10]);
        $response = $client->post($this->nodeappUrl . 'offerStatus', [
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
	
	
	//for all filter api 
	$filters=[];
	try{
		$client = new Client(['timeout' => 10]);
        $response = $client->post($this->nodeappUrl . 'get-filter-data', [
            'json' => ["page"=> "1",
               "cat_id"=>$category_id]
        ]);
      
       
		
		 if ($response->getStatusCode() == 200) {
            $responseData = json_decode($response->getBody()->getContents(), true);
			//	print_r($responseData);die;
          
			
          
                $filters = $responseData['data'] ?? [];
               
        }
	}catch(\Exception $e) {
		//print_r($e->getMessage());die;
        \Log::error("flavour API error: " . $e->getMessage());
    }
	
	//get sub cat api
	
	try{
		$client = new Client(['timeout' => 10]);
        $response = $client->post($this->nodeappUrl . 'subCat', [
            'json' => ["cat_id"=> $category_id]
        ]);
		
		 if ($response->getStatusCode() == 200) {
            $responseData = json_decode($response->getBody()->getContents(), true);
			
            $subCategories = $responseData['subcatlist'] ?? [];
			 
        }
	}catch(\Exception $e) {
        \Log::error("SubCategories API error: " . $e->getMessage());
    }
	

    // ===== Categories API =====
    $categories = [];
    try {
        $client = new Client(['timeout' => 10]);
        $response = $client->post($this->nodeappnewUrl . 'catee', [
            'json' => ["page" => "1"]
        ]);

        if ($response->getStatusCode() == 200) {
            $categories = json_decode($response->getBody()->getContents(), true);
            $categories = $categories['data'] ?? [];

            foreach ($categories as $category) {
              
                if ($category['cat_id'] == $category_id || (!empty($subcatId) && $category['cat_id'] == $subcatId)) {
                    $data_arr['description'] = $category['meta_description'] ?? '';
                    $data_arr['title'] = $category['meta_title'] ?? $title;
                    $data_arr['image'] = !empty($category['image'])
                        ? env('BUNNY_NET_URL') . $category['image'] . '?width=256&height=256'
                        : '';
                }
            }
        }
    } catch (\Exception $e) {
        \Log::error("Categories API error: " . $e->getMessage());
    }

    // ===== Filters API =====
    $filterOccasion = $filterPrice = $filterDiscount = $filterSort = [];
    try {
        $client = new Client(['timeout' => 10]);
        $response = $client->post($this->nodeappnewUrl . 'sortfillter', [
            'json' => ["page" => "1"]
        ]);

        if ($response->getStatusCode() == 200) {
            $filterData = json_decode($response->getBody()->getContents(), true);
            $filterPrice    = $filterData['filter_price'] ?? [];
            $filterDiscount = $filterData['filter_discount'] ?? [];
            $filterOccasion = $filterData['occasion'] ?? [];
            $filterSort     = $filterData['sort'] ?? [];
        }
    } catch (\Exception $e) {
        \Log::error("Filters API error: " . $e->getMessage());
    }


    // ===== Events API =====
    $events = [];
    try {
        $client = new Client(['timeout' => 10]);
        $response = $client->post($this->nodeappUrl . 'all_event', [
            'json' => ["page" => "1"]
        ]);

        if ($response->getStatusCode() == 200) {
            $responseData = json_decode($response->getBody()->getContents(), true);
            $events = $responseData['data'] ?? [];
        }
    } catch (\Exception $e) {
        \Log::error("Events API error: " . $e->getMessage());
    }

    // ===== Products API with Pagination =====
	$VariantFilterData=$request->input('VariantFilter');
	$quantity=[];
	$unit=[];
	if($VariantFilterData)
	{
		
		foreach($VariantFilterData as $vData)
		{
			$implodeData=explode('-',$vData);
			$quantity[]=$implodeData[0];
			$unit[]=$implodeData[1];
		}
	
	}
    $page = $request->get('page', 1);

    $categoryProducts = [];
    $eventDetailsName=[];
    $pagination = [
        'current_page' => $page,
        'total_pages'  => 1
    ];
	
    try {
					$client = new Client(['timeout' => 10]);
					
				   $url = (!empty($subcatId) && $subcatId != 0)
					? $this->nodeappnewUrl . 'sub_cat_product_new'
					: $this->nodeappnewUrl . 'cat_Product_new';




					$response = $client->post($url, [
						'json' => [
							"cat_id"          => empty($subcatId) ? $category_id : $subcatId,
							"user_id"         => $this->loggedInUser['id'] ?? '',
							"platform"        => "web",
							"sortid"          => $request->sortid ?? "",
							"pricesortid"     => $request->pricesortid ?? "",
							"discountsortid"  => $request->discountsortid ?? "",
							"occasionid"      => $request->occasionid ?? "",
							"page"            => $page,
							"deliveryType"    =>$request->deliveryType ?? "",
							"flavourFilter"   =>$request->flavourFilter ?? "",
							"plantFilter"     =>$request->plantFilter ?? "",
							"packFilter"      =>$request->packFilter ?? "",
							"quantity"		  =>$quantity ?? "",
							"unit"          =>$unit ?? "",
							"TypeFilter"   =>$request->TypeFilter ?? "",
							"eventId"      =>$eventId ?? "",
							"sliderFilter1"=>$request->sliderFilter1 ?? "",
							"sliderFilter2"=>$request->sliderFilter2 ?? "",
							"colorFilter"=>$request->colorFilter ?? "",

						]
					]);
						if($delivery_id!=0)
						{
							//echo 'f1=>'.$request->TypeFilter;
							//echo 'f2=>'.$request->sliderFilter2;
							//die;
							 $response = $client->post($this->nodeappnewUrl . 'productfilter', [
									'json' => [
										"min_age" => $request->min_age ?? "",
										"max_age" => $request->max_age ?? "",
										"sortid" => $request->sortid ?? "",
										"pricesortid" => $request->pricesortid ?? "",
										"discountsortid" => $request->discountsortid ?? "",
										"cat_id" => $request->cat_id ?? "",
										"cat_type" => $request->cat_type ?? "",
										"platform"=>"web",
										"delivery_type"  => 1,
										"sliderFilter1"=>$request->sliderFilter1 ?? "",
										"sliderFilter2"=>$request->sliderFilter2 ?? "",
										"ocassionid"      => $request->occasionid ?? "",
										"colorFilter"=>$request->colorFilter ?? "",
										"packFilter"      =>$request->packFilter ?? "",
										"plantFilter"     =>$request->plantFilter ?? "",
										"flavourFilter"   =>$request->flavourFilter ?? "",
										"quantity"		  =>$quantity ?? "",
										"unit"          =>$unit ?? "",
										"TypeFilter"   =>$request->TypeFilter ?? "",
									]
								]);
						}
//added by kaushal						
						 if (!empty($special_id) && $special_id != 0) {
                                    // print_r('SPECIAL ID => ' . $special_id);
                                    // die;

                                    try {
                                        $response = $client->post($this->nodeappnewUrl . 'event_details', [
                                            'json' => [
                                                "event_id"        => $special_id,
                                                "user_id"         => $this->loggedInUser['id'] ?? '',
                                                "byname"          => "",
                                                "min_price"       => "",
                                                "max_price"       => "",
                                                "max_rating"      => "",
                                                "stock"           => "",
                                                "min_discount"    => "",
                                                "max_discount"    => "",
                                                "min_rating"      => "",
                                                "platform"        => "web",
                                                "sortid"          => $request->sortid ?? "",
                                                "pricesortid"     => $request->pricesortid ?? "",
                                                "discountsortid"  => $request->discountsortid ?? "",
                                                "ocassionid"      => $request->occasionid ?? "",
                                                "cat_id"          => $category_id,
                                                "cat_type"        => $request->cat_type ?? "",
												"sliderFilter1"   =>$request->sliderFilter1 ?? "",
										        "sliderFilter2"    =>$request->sliderFilter2 ?? "",
                                                "colorFilter"     =>$request->colorFilter ?? "",
                                                "packFilter"      =>$request->packFilter ?? "",
                                                "plantFilter"     =>$request->plantFilter ?? "",
                                                "flavourFilter"   =>$request->flavourFilter ?? "",
                                                	"quantity"		  =>$quantity ?? "",
									               	"unit"          =>$unit ?? "",
                                    
                                                "TypeFilter"   =>$request->TypeFilter ?? "",
                                                "delivery_type" => $request->deliveryType ?? null,

                                            ]
                                        ]);

                                        if ($response->getStatusCode() == 200) {

                                            $eventData = json_decode($response->getBody()->getContents(), true);
                                            // print_r($eventData);die;
                                            $categoryProducts = $eventData['productlist'] ?? [];
                                            $eventDetailsName=$eventData['event_details'] ?? [];
                                            $pagination = [
                                                'current_page' => $eventData['pagination']['current_page'] ?? 1,
                                                'total_pages'  => $eventData['pagination']['total_pages'] ?? 1
                                            ];

                                            // ---------- AJAX REQUEST ----------
                                            if ($request->ajax()) {
                                                return view('includes.filtered-product-list',
                                                    compact('categoryProducts', 'pagination', 'filterOccasion','eventDetailsName','offerStatus')
                                                );
                                            }

                                           
                                            return view(
                                                'category-product-listing',
                                                compact(
                                                    'title', 'data_arr', 'categoryProducts', 'pagination',
                                                    'categories', 'category_name', 'filterOccasion',
                                                    'filterPrice', 'filterDiscount', 'filterSort',
                                                    'selectedFilters', 'summary', 'events', 'subCategories',
                                                    'subcatId', 'category_id', 'filters','eventDetailsName','offerStatus'
                                                )
                                            );
                                        }

                                    } catch (\Exception $e) {
                                        \Log::error("Event API error: " . $e->getMessage());
                                    }
                                }

//

						if ($response->getStatusCode() == 200) {
						$categoryProductsNew = json_decode($response->getBody()->getContents(), true);
				// 		print_r($categoryProductsNew);die;
						$categoryProducts = $categoryProductsNew['data'] ?? [];
						$pagination = [
							'current_page' => $categoryProductsNew['pagination']['current_page'] ?? $page,
							'total_pages'  => $categoryProductsNew['pagination']['total_pages'] ?? 1
						];
			//print_r($filterOccasion);die();
						if ($request->ajax()) {
							return view('includes.filtered-product-list', compact('categoryProducts', 'pagination','filterOccasion','eventDetailsName'));
						} else {
							return view('category-product-listing', compact(
								'title', 'data_arr', 'categoryProducts', 'pagination',
								'categories', 'category_name', 'filterOccasion',
								'filterPrice', 'filterDiscount', 'filterSort',
								'selectedFilters', 'summary','events','subCategories','subcatId','category_id','filters','eventDetailsName','offerStatus'
							));
						}
					}
    } catch (\Exception $e) {
        \Log::error("Products API error: " . $e->getMessage());
    }

    // ===== Fallback full page =====
    return view('category-product-listing', compact(
        'title', 'data_arr', 'categoryProducts', 'pagination',
        'categories', 'category_name', 'filterOccasion',
        'filterPrice', 'filterDiscount', 'filterSort',
        'selectedFilters', 'summary', 'events','subCategories','subcatId','category_id','filters','eventDetailsName','offerStatus'
    ));
}
public function eventProductListing(Request $request)
{
    $event_url = $request->event_id ?? '';

    return redirect("product-list/0/0/0/0/{$event_url}");
}


// public function eventProductListing(Request $request)
// {

//     $summary = $this->getSummaryCount();
//     $this->loggedInUser = $request->session()->get('userdata') ?? [];

//     // Extract event_id safely
//     $event_id = '';
//     if (!empty($request->event_id)) {
//         $parts = explode('-', $request->event_id);
//         if (isset($parts[1]) && strlen($parts[1]) >= 30) {
//             $event_id = Str::substr($parts[1], 30, 31);
//         }
//     }

//     $selectedFilters = !empty($request->selectedFilters) ? explode(',', $request->selectedFilters) : [];

//     // SEO meta defaults
//     $title = '';
//     $data_arr = [
//         'title'       => '',
//         'keywords'    => '',
//         'description' => '',
//         'canonical'   => env('APP_URL') . "event-product-list/" . ($request->event_id ?? '')
//     ];

//     // Category ID handling
//     $catId = 0;
//     if (!empty($request->category_id)) {
//         $catDataArr = explode('-', $request->category_id);
//         $catId = $catDataArr[1] ?? 0;
//     }

//     $cat_type = $request->cat_type ?? '';
//     $cat_id = $request->cat_id ?? ($catId ?: '');

//     if (empty($cat_id)) {
//         $cat_type = ''; // reset if no category
//     }

//     $eventProducts = [];
//     $eventDetails  = [];
    
 

//     // ===== Event Details API =====
//     try {
//         $client = new Client(['timeout' => 10]);
//         $response = $client->post($this->nodeappnewUrl . 'event_details', [
//             'json' => [
//                 "event_id"        => $event_id ?: '',
//                 "user_id"         => $this->loggedInUser['id'] ?? '',
//                 "byname"          => " ",
//                 "min_price"       => "",
//                 "max_price"       => "",
//                 "max_rating"      => "",
//                 "stock"           => "",
//                 "min_discount"    => "",
//                 "max_discount"    => "",
//                 "min_rating"      => "",
//                 "platform"        => "web",
//                 "sortid"          => $request->sortid ?? "",
//                 "pricesortid"     => $request->pricesortid ?? "",
//                 "discountsortid"  => $request->discountsortid ?? "",
//                 "ocassionid"      => $request->occasionid ?? "",
//                 "cat_id"          => $cat_id,
//                 "cat_type"        => $cat_type
//             ]
//         ]);

//         if ($response->getStatusCode() == 200) {
//             $eventResponse = json_decode($response->getBody()->getContents(), true);

//             $eventProducts = $eventResponse['productlist'] ?? [];
//             $eventDetails  = $eventResponse['event_details'] ?? [];

//             if (!empty($eventDetails)) {
//                 $data_arr['description'] = $eventDetails['meta_description'] ?? '';
//                 $data_arr['title']       = $eventDetails['meta_title'] ?? '';
//             }
//         }
//     } catch (\Exception $e) {
//         $userIp = request()->ip(); // get user's IP address
//         \Log::error("Event details API error: " . $e->getMessage() . " | User IP: " . $userIp);
//     }

//     // ===== Filters API =====
//     $filterPrice = $filterDiscount = $filterOccasion = $filterSort = [];
//     try {
//         $client = new Client(['timeout' => 10]);
//         $response = $client->post($this->nodeappnewUrl . 'sortfillter', [
//             'json' => ["page" => "1"]
//         ]);

//         if ($response->getStatusCode() == 200) {
//             $filterData     = json_decode($response->getBody()->getContents(), true);
//             $filterPrice    = $filterData['filter_price'] ?? [];
//             $filterDiscount = $filterData['filter_discount'] ?? [];
//             $filterOccasion = $filterData['occasion'] ?? [];
//             $filterSort     = $filterData['sort'] ?? [];
//         }
//     } catch (\Exception $e) {
//         $userIp = request()->ip(); // get user's IP address
//         \Log::error("Filters API error: " . $e->getMessage() . " | User IP: " . $userIp ) ;
//     }

//     // ===== Categories API =====
//     $categories = [];
//     try {
//         $client = new Client(['timeout' => 10]);
//         $response = $client->post($this->nodeappnewUrl . 'catee', [
//             'json' => ["page" => "1"]
//         ]);

//         if ($response->getStatusCode() == 200) {
//             $categories = json_decode($response->getBody()->getContents(), true);
//             $categories = $categories['data'] ?? [];
//         }
//     } catch (\Exception $e) {
//         $userIp = request()->ip(); // get user's IP address
//         \Log::error("Categories API error: " . $e->getMessage(). " | User IP: " . $userIp);
//     }

//     // ===== Return Response =====
//     if ($request->ajax()) {
//         $categoryProducts = $eventProducts;
//         return view('includes.filtered-product-list', compact('categoryProducts'));
//     }
    
//     // print_r($eventProducts);die();

//     return view('event-product-listing', compact(
//         'title',
//         'data_arr',
//         'eventProducts',
//         'eventDetails',
//         'filterOccasion',
//         'filterPrice',
//         'filterDiscount',
//         'filterSort',
//         'selectedFilters',
//         'categories',
//         'summary'
//     ));
// }

public function getCategories(Request $request)
{
    $summary = $this->getSummaryCount();

    $title = "";
    $data_arr = [
        'title' => "Online Gift Shops in Dubai | byyu Online Gift Store",
        'keywords' => "",
        'description' => "Shop the best at byyu Online Gift Store! Explore a variety of presents at one of the leading online gift shops in Dubai. Find your perfect gift today!",
        'canonical' => "https://www.byyu.com/category-listing"
    ];

    $categories = [];

    try {
        $client = new Client(['timeout' => 10]);

        $response = $client->post($this->nodeappUrl . 'catee', [
            'json' => [
                'user_id' => '',
                'page' => 1
            ]
        ]);

        if ($response->getStatusCode() === 200) {
            $result = json_decode($response->getBody()->getContents(), true);
            $categories = !empty($result['data']) ? $result['data'] : [];
        }
    } catch (RequestException $e) {
        \Log::error("RequestException in getCategories: " . $e->getMessage());
        $categories = [];
    } catch (\Exception $e) {
        \Log::error("Exception in getCategories: " . $e->getMessage());
        $categories = [];
    }

    return view('category-listing', compact('title', 'data_arr', 'categories', 'summary'));
}

public function getProductDetail(Request $request)
{
    try {
        // ===== Time-based delivery message =====
        $timezone = "Asia/Dubai";
        $five_pm = Carbon::createFromFormat('h:i a', '05:00 pm', $timezone);
        $current_time = Carbon::now($timezone);

        $show_message = $current_time->greaterThanOrEqualTo($five_pm)
            ? "Please order before 4:00 PM for express delivery"
            : "Delivery within 90-120 minutes";

        $summary = $this->getSummaryCount();

        // ===== Redirect if + in product_id =====
        if (Str::contains($request->product_id, '+')) {
            $product_name = str_replace("+", "-", $request->product_id);
            return redirect('product-details/' . $product_name);
        }

        // ===== Safely parse product URL =====
        $product_url = explode('-', $request->product_id);
        if (count($product_url) > 1) {
            $product_id = end($product_url);
            array_pop($product_url);
            $product_title = implode(' ', $product_url);
        } else {
            $product_id = $request->product_id;
            $product_title = '';
        }

        $data_arr = [
            'title' => $product_title . " | Online - byyu",
            'keywords' => "",
            'description' => "",
            'image' => "",
            'canonical' => env('APP_URL') . "product-details/" . $request->product_id
        ];

        $this->loggedInUser = $request->session()->get('userdata', []);

        // ===== Fetch product details from API =====
        $product = [];
        try {
            $client = new Client(['timeout' => 10]);
            $response = $client->post($this->nodeappUrl . 'product_det', [
                'json' => [
                    'user_id' => $this->loggedInUser['id'] ?? '',
                    'product_id' => $product_id ?? ''
                ]
            ]);

            if ($response->getStatusCode() === 200) {
                $responseData = json_decode($response->getBody()->getContents(), true);
                $product = $responseData['data'] ?? [];

                // ===== Update SEO meta safely =====
                $data_arr['description'] = $product['detail']['meta_description'] 
                    ?? substr(strip_tags($product['detail']['description'] ?? ''), 0, 160);

                $data_arr['image'] = !empty($product['detail']['product_image']) 
                    ? ENV('BUNNY_NET_URL') . $product['detail']['product_image'] . '?width=256&height=256' 
                    : '';

                $data_arr['title'] = $product['detail']['meta_title'] 
                    ?? $product_title . " | Online - byyu";
            }
        } catch (RequestException $e) {
            Log::error('Product API Request Failed: ' . $e->getMessage());
        } catch (\Exception $e) {
            Log::error('Product API Error: ' . $e->getMessage());
        }
        
        //api to getvoffer lebal active or not
	$offerStatus=[];
	try{
		$client = new Client(['timeout' => 10]);
        $response = $client->post($this->nodeappUrl . 'offerStatus', [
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
	

        // ===== Return view =====
        return view('product-details', compact('data_arr', 'product', 'summary', 'show_message','offerStatus'));

    } catch (\Exception $e) {
        Log::error('Product Detail Error: ' . $e->getMessage());
        return back()->withError('Error loading product details');
    }
}

public function search(Request $request)
{
    $summary = $this->getSummaryCount();
    $this->loggedInUser = $request->session()->get('userdata', []);

    $title = "";
    $data_arr = [
        'title' => "byyu Online Gifts Dubai | byyu Online Gifts Store | byyu Dubai",
        'keywords' => "",
        'description' => "",
        'canonical' => ""
    ];

    $selectedFilters = !empty($request->selectedFilters) ? explode(',', $request->selectedFilters) : [];

    $categoryProducts = [];
    $filterPrice = [];
    $filterDiscount = [];
    $filterSort = [];
    $filterOcassion = [];

    $search_text = str_replace('-', ' ', $request->search_text ?? '');
    $didYouMean = null;

    // Full pipeline: preprocess, misspell correction, singularization
    $fuzzyService = app(\App\Services\FuzzySearchService::class);
    $keywordForApi = !empty(trim($search_text)) ? $fuzzyService->prepareKeyword($search_text) : '';

    // ===== Category ID handling =====
    $catId = 0;
    if (!empty($request->category_id)) {
        $catDataArr = explode('-', $request->category_id);
        $catId = $catDataArr[1] ?? 0;
    }

    $cat_type = $request->cat_type ?? '';
    $cat_id = $request->cat_id ?? ($catId ?: '');
    if (!$catId) $cat_type = '';

    // ===== Search Products API =====
    try {
        $client = new Client(['timeout' => 10]);
        $response = $client->post($this->nodeappnewUrl . 'searchbystore', [
            'json' => [
                "cat_id" => $cat_id,
                "cat_type" => $cat_type,
                "store_id" => "",
                "keyword" => $keywordForApi ?: "",
                "user_id" => $this->loggedInUser['id'] ?? '',
                "byname" => "",
                "sub_cat_id" => "",
                "min_price" => "",
                "max_price" => "",
                "stock" => "",
                "min_discount" => "",
                "max_discount" => "",
                "min_rating" => "",
                "max_rating" => "",
                "sort" => "",
                "sortname" => "",
                "sortprice" => "",
                "sortid" => $request->sortid ?? "",
                "pricesortid" => $request->pricesortid ?? "",
                "discountsortid" => $request->discountsortid ?? "",
                "platform" => "web",
                "ocassionid" => $request->occasionid ?? ""
            ]
        ]);

        if ($response->getStatusCode() === 200) {
            $categoryProductsData = json_decode($response->getBody()->getContents(), true);
            $categoryProducts = $categoryProductsData['data'] ?? [];
        }
    } catch (\Exception $e) {
        Log::error('Search API Error: ' . $e->getMessage());
    }

    // ===== Fuzzy fallback when no results =====
    if (empty($categoryProducts) && !empty(trim($search_text))) {
        $matchedTerm = $fuzzyService->findClosest($search_text);
        if ($matchedTerm !== null) {
            $matchedSingular = $fuzzyService->toSingular($matchedTerm);
            $queryNorm = strtolower(trim(preg_replace('/\s+/', ' ', str_replace('-', ' ', $search_text))));
            $matchNorm = strtolower(trim(preg_replace('/\s+/', ' ', str_replace('-', ' ', $matchedTerm))));
            if ($queryNorm !== $matchNorm) {
                try {
                    $client = new Client(['timeout' => 10]);
                    $response = $client->post($this->nodeappnewUrl . 'searchbystore', [
                        'json' => [
                            "cat_id" => $cat_id,
                            "cat_type" => $cat_type,
                            "store_id" => "",
                            "keyword" => $matchedSingular,
                            "user_id" => $this->loggedInUser['id'] ?? '',
                            "byname" => "",
                            "sub_cat_id" => "",
                            "min_price" => "",
                            "max_price" => "",
                            "stock" => "",
                            "min_discount" => "",
                            "max_discount" => "",
                            "min_rating" => "",
                            "max_rating" => "",
                            "sort" => "",
                            "sortname" => "",
                            "sortprice" => "",
                            "sortid" => $request->sortid ?? "",
                            "pricesortid" => $request->pricesortid ?? "",
                            "discountsortid" => $request->discountsortid ?? "",
                            "platform" => "web",
                            "ocassionid" => $request->occasionid ?? ""
                        ]
                    ]);
                    if ($response->getStatusCode() === 200) {
                        $categoryProductsData = json_decode($response->getBody()->getContents(), true);
                        $categoryProducts = $categoryProductsData['data'] ?? [];
                        $didYouMean = $matchedSingular;
                    }
                } catch (\Exception $e) {
                    Log::error('Fuzzy Search Retry API Error: ' . $e->getMessage());
                }
            }
        }
    }

    // ===== Categories List API =====
    $categories = [];
    try {
        $client = new Client(['timeout' => 10]);
        $response = $client->post($this->nodeappnewUrl . 'catee', ['json' => ["page" => 1]]);
        if ($response->getStatusCode() === 200) {
            $categoriesData = json_decode($response->getBody()->getContents(), true);
            $categories = $categoriesData['data'] ?? [];
        }
    } catch (\Exception $e) {
        Log::error('Categories API Error: ' . $e->getMessage());
    }

    // ===== Filters API =====
    try {
        $client = new Client(['timeout' => 10]);
        $response = $client->post($this->nodeappnewUrl . 'sortfillter', ['json' => ["page" => 1]]);
        if ($response->getStatusCode() === 200) {
            $filterData = json_decode($response->getBody()->getContents(), true);
            $filterPrice = $filterData['filter_price'] ?? [];
            $filterDiscount = $filterData['filter_discount'] ?? [];
            $filterOcassion = $filterData['occasion'] ?? [];
            $filterSort = $filterData['sort'] ?? [];
        }
    } catch (\Exception $e) {
        Log::error('Filters API Error: ' . $e->getMessage());
    }

    // ===== Return response =====
    if ($request->ajax()) {
        return view('includes.filtered-product-list', compact('categoryProducts', 'didYouMean'));
    } else {
        return view('product-listing', compact(
            'title', 'data_arr', 'categoryProducts', 'categories', 
            'filterOcassion', 'filterPrice', 'filterDiscount', 
            'filterSort', 'selectedFilters', 'summary', 'didYouMean'
        ));
    }
}

public function productFilters(Request $request)
{
    $summary = $this->getSummaryCount();

    $title = "";
    $data_arr = [
        'title' => "byyu Online Gifts Dubai | byyu Online Gifts Store | byyu Dubai",
        'keywords' => "",
        'description' => "",
        'canonical' => ""
    ];

    $categoryProducts = [];
    $categoryProductNew = [];
    $filterPrice = [];
    $filterDiscount = [];
    $filterSort = [];
    $categories = [];

    $category_id = explode('-', $request->productfilters);
    $occasion_name = $request->occasion_name;
    $age_id = 'age-' . $request->min_age . '-' . $request->max_age;

    // ===== Product Filters API =====
    try {
        $client = new Client(['timeout' => 10]);
        $response = $client->post($this->nodeappUrl . 'productfilters', [
            'json' => [
                "age_id" => $age_id,
                "gender_id" => $request->gender_id,
                "occasion_id" => $request->occasion_id,
                "relationship_id" => $request->relationship_id,
                "min_age" => $request->min_age,
                "max_age" => $request->max_age
            ]
        ]);

        if ($response->getStatusCode() === 200) {
            $responseData = json_decode($response->getBody()->getContents(), true);
            $categoryProductNew = $responseData;
            $categoryProducts = $responseData['data'] ?? [];
        }
    } catch (\Exception $e) {
        Log::error('Product Filters API Error: ' . $e->getMessage());
    }

    // ===== Categories API =====
    try {
        $client = new Client(['timeout' => 10]);
        $response = $client->post($this->nodeappUrl . 'catee', [
            'json' => ["page" => 1]
        ]);

        if ($response->getStatusCode() === 200) {
            $categoriesData = json_decode($response->getBody()->getContents(), true);
            $categories = $categoriesData['data'] ?? [];
        }
    } catch (\Exception $e) {
        Log::error('Categories API Error: ' . $e->getMessage());
    }

    // ===== Filters API =====
    try {
        $client = new Client(['timeout' => 10]);
        $response = $client->post($this->nodeappUrl . 'sortfillter', [
            'json' => ["page" => 1]
        ]);

        if ($response->getStatusCode() === 200) {
            $filterData = json_decode($response->getBody()->getContents(), true);
            $filterPrice = $filterData['filter_price'] ?? [];
            $filterDiscount = $filterData['filter_discount'] ?? [];
            $filterSort = $filterData['sort'] ?? [];
        }
    } catch (\Exception $e) {
        Log::error('Filters API Error: ' . $e->getMessage());
    }

    // ===== Return view =====
    return view('product-listing', compact(
        'title',
        'data_arr',
        'categories',
        'categoryProducts',
        'categoryProductNew',
        'filterPrice',
        'filterDiscount',
        'filterSort',
        'occasion_name',
        'summary'
    ));
}

public function getproductFilters(Request $request)
{

        $summary = $this->getSummaryCount();



        $title = "";

        $data_arr = array();

        $data_arr['title'] ="byyu Online Gifts Dubai | byyu Online Gifts Store | byyu Duabi";

        $data_arr['keywords'] = "";

        $data_arr['description'] = "";

        $data_arr['canonical'] = "";

        

        

        $data=array();

        $searchfilters=array();

        $category_id = explode('-',$request->productfilters);

        $occasion_name = $request->occasion_name;

        //===========ONEAPI=================

        try {

            $client = new Client(['timeout' => 10,]);

            $response = $client->post($this->nodeappUrl.'cat_product', [

            'json' => [

            // Data to send in the request body

            "cat_id"=>'',"user_id"=>!empty($this->loggedInUser['id'])? $this->loggedInUser['id']:'',"byname"=>" ","min_price"=>"","max_price"=>"","max_rating"=>"","stock"=>"","min_discount"=>"","max_discount"=>"","min_rating"=>"","platform"=>"web","sortid"=>!empty($request->sortid) ? $request->sortid : "","pricesortid"=>!empty($request->pricesortid) ? $request->pricesortid : "","discountsortid"=>!empty($request->discountsortid) ? $request->discountsortid : ""

            ]

            ]);
            
            
            // Check the response status code

            $statusCode = $response->getStatusCode();

            

            if ($statusCode == 200) {

                // Response is successful, decode the JSON response

                $categoryProducts = json_decode($response->getBody()->getContents(), true);

                // print_r($categoryProducts);
                $categoryProductNew =  $categoryProducts;        
                $categoryProducts = !empty($categoryProducts['data'])?$categoryProducts['data']:[];

                $categoryTitle = !empty($category_id[0])? str_replace('+', ' ', $category_id[0]):'';

                // echo "<pre>";print_r($categoryProducts);echo "</pre>";exit;

                // Process the data as needed

            } else {
                
                // Handle non-200 status code

                // You may throw an exception or handle it according to your requirements

            }

        } catch (RequestException $e) {

            $errorMessage = $e->getMessage();print_r($errorMessage); // Handle the exception // Log the error or return a response indicating a failure

        } catch (\Exception $e) {

            $errorMessage = $e->getMessage();print_r($errorMessage); // Other exceptions occurred // Handle the exception // Log the error or return a response indicating a failure

        }



        try {

            $client = new Client(['timeout' => 10,]);

            $response = $client->post($this->nodeappUrl.'catee', [

            'json' => [

            // Data to send in the request body

            "page"=>"1"

            ]

            ]);

            

            // Check the response status code

            $statusCode = $response->getStatusCode();

            

            if ($statusCode == 200) {

                // Response is successful, decode the JSON response

                $categories = json_decode($response->getBody()->getContents(), true);

                $categories = $categories['data'];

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

            $response = $client->post($this->nodeappUrl.'sortfillter', [

            'json' => [

            // Data to send in the request body

            "page"=>"1"

            ]

            ]);

            

            // Check the response status code

            $statusCode = $response->getStatusCode();

            

            if ($statusCode == 200) {

                // Response is successful, decode the JSON response

                $filterData = json_decode($response->getBody()->getContents(), true);

                $filterPrice = $filterData['filter_price'];

                $filterDiscount = $filterData['filter_discount'];

                $filterSort = $filterData['sort'];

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



        return view('product-listing', compact('title','data_arr','categories','categoryProducts','categoryProductNew','filterPrice','filterDiscount','filterSort','occasion_name','summary'));

    }
    
public function productGiftNow(Request $request)
{
    $summary = $this->getSummaryCount();

    $title = "";
    $data_arr = [
        'title' => "byyu Online Gifts Dubai | byyu Online Gifts Store | byyu Dubai",
        'keywords' => "",
        'description' => "",
        'canonical' => "",
        'occasion_id' => $request->occasion_id,
        'gender_id' => $request->gender_id,
        'relationship_id' => $request->relationship_id,
        'min_age' => $request->min_age,
        'max_age' => $request->max_age
    ];

    $categoryProducts = [];
    $categories = [];
    $filterPrice = [];
    $filterDiscount = [];
    $filterSort = [];
    $filterOcassion = [];
    $events = [];

    $age_id = (!empty($request->min_age) && !empty($request->max_age)) 
        ? 'age-' . $request->min_age . '-' . $request->max_age 
        : '';

    $occasion_id = !empty($request->occasion_id) 
        ? (!empty($request->occasionid) ? 'occasion-' . $request->occasionid : $request->occasion_id)
        : (!empty($request->occasionid) ? 'occasion-' . $request->occasionid : '');

    // ===== Product Filters API =====
    try {
        $client = new Client(['timeout' => 10]);
        $response = $client->post($this->nodeappnewUrl . 'productfilter', [
            'json' => [
                "age_id" => $age_id,
                "gender_id" => $request->gender_id,
                "occasion_id" => $occasion_id,
                "relationship_id" => $request->relationship_id,
                "min_age" => $request->min_age,
                "max_age" => $request->max_age,
                "sortid" => $request->sortid ?? "",
                "pricesortid" => $request->pricesortid ?? "",
                "discountsortid" => $request->discountsortid ?? "",
                "cat_id" => $request->cat_id,
                "cat_type" => $request->cat_type,
            ]
        ]);

        if ($response->getStatusCode() === 200) {
            $responseData = json_decode($response->getBody()->getContents(), true);
            $categoryProducts = $responseData['data'] ?? [];
        }
    } catch (\Exception $e) {
        Log::error('Product Filter API Error: ' . $e->getMessage());
    }

    // ===== Categories API =====
    try {
        $client = new Client(['timeout' => 10]);
        $response = $client->post($this->nodeappnewUrl . 'catee', ['json' => ["page" => 1]]);
        if ($response->getStatusCode() === 200) {
            $categoriesData = json_decode($response->getBody()->getContents(), true);
            $categories = $categoriesData['data'] ?? [];
        }
    } catch (\Exception $e) {
        Log::error('Categories API Error: ' . $e->getMessage());
    }

    // ===== Sort & Filters API =====
    try {
        $client = new Client(['timeout' => 10]);
        $response = $client->post($this->nodeappnewUrl . 'sortfillter', ['json' => ["page" => 1]]);
        if ($response->getStatusCode() === 200) {
            $filterData = json_decode($response->getBody()->getContents(), true);
            $filterPrice = $filterData['filter_price'] ?? [];
            $filterDiscount = $filterData['filter_discount'] ?? [];
            $filterSort = $filterData['sort'] ?? [];
            $filterOcassion = $filterData['occasion'] ?? [];
        }
    } catch (\Exception $e) {
        Log::error('Sort/Filter API Error: ' . $e->getMessage());
    }

    // ===== Events API =====
    try {
        $client = new Client(['timeout' => 10]);
        $response = $client->post($this->nodeappUrl . 'all_event', ['json' => ["page" => 1]]);
        if ($response->getStatusCode() === 200) {
            $eventsData = json_decode($response->getBody()->getContents(), true);
            $events = $eventsData['data'] ?? [];
        }
    } catch (\Exception $e) {
        Log::error('Events API Error: ' . $e->getMessage());
    }

//api to getvoffer lebal active or not
	$offerStatus=[];
	try{
		$client = new Client(['timeout' => 10]);
        $response = $client->post($this->nodeappUrl . 'offerStatus', [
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
    // ===== Return view =====
    if ($request->ajax()) {
        return view('includes.filtered-product-list', compact('categoryProducts'));
    } else {
        return view('product-listing', compact(
            'title',
            'data_arr',
            'categoryProducts',
            'categories',
            'filterOcassion',
            'filterPrice',
            'filterDiscount',
            'filterSort',
            'summary',
            'events',
            'offerStatus'
        ));
    }
}



public function productGiftNowDelivery(Request $request)
{
    $summary = $this->getSummaryCount();

    $title = "";
    $data_arr = [
        'title' => "byyu Online Gifts Dubai | byyu Online Gifts Store | byyu Dubai",
        'keywords' => "",
        'description' => "",
        'canonical' => "",
        'occasion_id' => "",
        'gender_id' => "",
        'relationship_id' => "",
        'min_age' => "",
        'max_age' => ""
    ];

    $categoryProducts = [];
    $categories = [];
    $filterPrice = [];
    $filterDiscount = [];
    $filterSort = [];
    $filterOcassion = [];
    $events = [];

  

    // ===== Product Filters API =====
    try {
        $client = new Client(['timeout' => 10]);
        $response = $client->post($this->nodeappnewUrl . 'productFiltersDelivery', [
            'json' => [
                "min_age" => $request->min_age,
                "max_age" => $request->max_age,
                "sortid" => $request->sortid ?? "",
                "pricesortid" => $request->pricesortid ?? "",
                "discountsortid" => $request->discountsortid ?? "",
                "cat_id" => $request->cat_id,
                "cat_type" => $request->cat_type,
				"platform"=>"web"
            ]
        ]);

        if ($response->getStatusCode() === 200) {
            $responseData = json_decode($response->getBody()->getContents(), true);
            $categoryProducts = $responseData['data'] ?? [];
        }
    } catch (\Exception $e) {
        Log::error('Product Filter API Error: ' . $e->getMessage());
    }

    // ===== Categories API =====
    try {
        $client = new Client(['timeout' => 10]);
        $response = $client->post($this->nodeappnewUrl . 'catee', ['json' => ["page" => 1]]);
        if ($response->getStatusCode() === 200) {
            $categoriesData = json_decode($response->getBody()->getContents(), true);
            $categories = $categoriesData['data'] ?? [];
        }
    } catch (\Exception $e) {
        Log::error('Categories API Error: ' . $e->getMessage());
    }

    // ===== Sort & Filters API =====
    try {
        $client = new Client(['timeout' => 10]);
        $response = $client->post($this->nodeappnewUrl . 'sortfillter', ['json' => ["page" => 1]]);
        if ($response->getStatusCode() === 200) {
            $filterData = json_decode($response->getBody()->getContents(), true);
            $filterPrice = $filterData['filter_price'] ?? [];
            $filterDiscount = $filterData['filter_discount'] ?? [];
            $filterSort = $filterData['sort'] ?? [];
            $filterOcassion = $filterData['occasion'] ?? [];
        }
    } catch (\Exception $e) {
        Log::error('Sort/Filter API Error: ' . $e->getMessage());
    }

    // ===== Events API =====
    try {
        $client = new Client(['timeout' => 10]);
        $response = $client->post($this->nodeappUrl . 'all_event', ['json' => ["page" => 1]]);
        if ($response->getStatusCode() === 200) {
            $eventsData = json_decode($response->getBody()->getContents(), true);
            $events = $eventsData['data'] ?? [];
        }
    } catch (\Exception $e) {
        Log::error('Events API Error: ' . $e->getMessage());
    }

    // ===== Return view =====
    if ($request->ajax()) {
        return view('includes.filtered-product-list', compact('categoryProducts'));
    } else {
        return view('product-listing', compact(
            'title',
            'data_arr',
            'categoryProducts',
            'categories',
            'filterOcassion',
            'filterPrice',
            'filterDiscount',
            'filterSort',
            'summary',
            'events'
        ));
    }
}


// kalyani code 
public function subcatDisplay($slug,Request $request)
{
    $this->loggedInUser = $request->session()->get('userdata') ?? [];
    
    $summary = $this->getSummaryCount();
    
    
    // Extract category id & name safely
     
    $category_id = 0;
    $category_name = '';
    $subcatId=0;
    if (!empty($slug)) {
        if (preg_match('/-(\d+)-sub-.*-(\d+)$/', $slug, $matches)) {
    $cat_id = $matches[1];      // 5
    $sub_cat_id = $matches[2];  // 11

    $category_id=$cat_id;
    $subcatId=$sub_cat_id;
    } 
        // $category_url = explode('-sub', $slug);
        // print_r($category_url[0]);
        // $category_id = intval(end($category_url));
        // print_r($category_id);
        // die;
        // if (strpos($slug, 'sub') !== false) {
        //     $subcatId=explode('sub',$slug);
            
        //     //$subcatId=$subcatId[1];
        //     $subcatData=explode('_',$subcatId[1]);
        //     //print_r($subcatData[2]);
        //     $subIdFromurl=(implode(',',$subcatData));
        //     //print_r($subIdFromurl);
        //    $subcatId=$subcatData[2];
        // }
        
        

        // array_pop($category_url);
        // $category_name = ucwords(implode(' ', $category_url));
        
    }

    // ===== Filters API =====
    $filterOccasion = $filterPrice = $filterDiscount = $filterSort = [];
    try {
        $client = new Client(['timeout' => 10]);
        $response = $client->post($this->nodeappnewUrl . 'sortfillter', [
            'json' => ["page" => "1"]
        ]);
        

        if ($response->getStatusCode() == 200) {
            $filterData = json_decode($response->getBody()->getContents(), true);
            $filterPrice    = $filterData['filter_price'] ?? [];
            $filterDiscount = $filterData['filter_discount'] ?? [];
            $filterOccasion = $filterData['occasion'] ?? [];
            $filterSort     = $filterData['sort'] ?? [];
        }
    } catch (\Exception $e) {
        \Log::error("Filters API error: " . $e->getMessage());
    }
   
    $getSubCat=DB::table('categories')->where('parent',$category_id)->get();
    $categoryProducts='';
    $pagination='';
    return view('category-product-listing',compact('getSubCat','filterPrice','filterDiscount','filterOccasion','filterSort','categoryProducts','subcatId','pagination'));

}

public function subcatDataDisplay(Request $request)
{
    $this->loggedInUser = $request->session()->get('userdata') ?? [];
    
    $summary = $this->getSummaryCount();

     $subcatId = $request->input('subcatId'); // or $request->subcatId
     
    $sortId = $request->input('sortid');
    $discountSortId = $request->input('discountsortid');
    $priceSortId = $request->input('pricesortid');
    $occasionId = $request->input('occasionid');
    $category_id=$request->input('parent');
    $deliveryType = $request->input('deliveryType');
	$flavourFilter=$request->input('flavourFilter');
	$colorFilter=$request->input('colorFilter');
	$packFilter=$request->input('packFilter');
	$plantFilter=$request->input('plantFilter');
	$TypeFilter=$request->input('TypeFilter');
	$sliderFilter1=$request->input('sliderFilter1');
	$sliderFilter2=$request->input('sliderFilter2');
	$VariantFilterData=$request->input('VariantFilter');
	
	$quantity=[];
	$unit=[];
	if($VariantFilterData)
	{
		
		foreach($VariantFilterData as $vData)
		{
			$implodeData=explode('-',$vData);
			$quantity[]=$implodeData[0];
			$unit[]=$implodeData[1];
		}
	
	}
  // print_r('deli',$deliveryType);
    
    // / ===== Filters API =====
    $filterOccasion = $filterPrice = $filterDiscount = $filterSort = [];
    try {
        $client = new Client(['timeout' => 10]);
        $response = $client->post($this->nodeappnewUrl . 'sortfillter', [
            'json' => ["page" => "1"]
        ]);
        

        if ($response->getStatusCode() == 200) {
            $filterData = json_decode($response->getBody()->getContents(), true);
            $filterPrice    = $filterData['filter_price'] ?? [];
            $filterDiscount = $filterData['filter_discount'] ?? [];
            $filterOccasion = $filterData['occasion'] ?? [];
            $filterSort     = $filterData['sort'] ?? [];
        }
    } catch (\Exception $e) {
        \Log::error("Filters API error: " . $e->getMessage());
    }
    $page = $request->get('page', 1);
    //$page=$request->input('page');
    //echo 'page:'.$page;
    // die;
    $categoryProducts = [];
    $pagination = [
        'current_page' => $page,
        'total_pages'  => 1
    ];
    //$subcatId=implode(',',$subcatId);
    $client = new Client(['timeout' => 10]);
        $url =$this->nodeappnewUrl . 'sub_cat_product_new';
        
        $response = $client->post($url, [
            'json' => [
                "cat_id"          => $subcatId ?? "",
                "user_id"         => $this->loggedInUser['id'] ?? '',
                "platform"        => "web",
                "sortid"          => $sortId ?? "",
                "pricesortid"     => $priceSortId ?? "",
                "discountsortid"  => $discountSortId ?? "",
                "occasionid"      => $occasionId ?? "",
                "delivery_type"   => $deliveryType ,
                "page"            => $page,
				"flavourFilter"  => $flavourFilter ?? "",
				"colorFilter"   =>$colorFilter ?? "",
				"packFilter"	=> $packFilter ?? "",
				"plantFilter" 	=>$plantFilter ?? "",
				"quantity"		=>$quantity ?? "",
				"unit"			=>$unit ?? "",
				"TypeFilter"  =>$TypeFilter ?? "",
				"sliderFilter1"=>$sliderFilter1 ?? "",
				"sliderFilter2"=>$sliderFilter2 ?? "",
            ]
        ]);

        if ($response->getStatusCode() == 200) {
            $categoryProductsNew = json_decode($response->getBody()->getContents(), true);
			//print_r($categoryProductsNew);die;
            $categoryProducts = $categoryProductsNew['data'] ?? [];
            
           $categoryProducts = $categoryProductsNew['data'] ?? [];
			
            $pagination = [
                'current_page' => $categoryProductsNew['pagination']['current_page'] ?? $page,
                'total_pages'  => $categoryProductsNew['pagination']['total_pages'] ?? 1
            ];
            

            
           if ($request->ajax()) {
                // print_r('yes');
                // die;
                return view('includes.filtered-product-list', compact('categoryProducts', 'pagination','filterOccasion'));
            }
       
        }
        // print_r($categoryProducts);
        // die;
        //return $categoryProducts;
        
   
    

}




}