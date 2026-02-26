@include('layout.header')
<main class="home_main">
    <!-- Old code for website and mobile banner image start -->
    <!-- <section class="home_banner_mainbox desktop_homebanner">
        <div id="banner_show" class="home_banner_mainbox">
            <div class="owl-carousel_homebanner">
                @if(!empty($data['events']))
                @foreach($data['events'] as $events)
                <div class="item">
                    <a href="{{url('event-product-list/specialdays-'.Str::random(30).$events['id'])}}"><img
                            loading="lazy" src="{{ENV('BUNNY_NET_URL')}}{{$events['event_banner_img']}}"
                            class="img-fluid" alt="{{$events['event_name']}}"></a>
                </div>
                @endforeach
                @endif
            </div>
        </div>
    </section>
    <section class="mobile_homebanner">
        <div id="banner_show">
            <div class="owl-carousel_homebanner">
                @if(!empty($data['events_details_app']))
                @foreach($data['events_details_app'] as $events_details)
                <div class="item">
                    <a href="{{url('event-product-list/specialdays-'.Str::random(30).$events_details['id'])}}">
                        <img loading="lazy" src="{{ENV('BUNNY_NET_URL')}}{{$events_details['event_banner_img']}}"
                            class="img-fluid" alt="{{$events_details['event_name']}}">
                    </a>
                </div>
                @endforeach
                @endif
            </div>
        </div>
    </section> -->
    <!-- Old code for website and mobile banner image ends -->


    @php
    use GuzzleHttp\Client;
    use GuzzleHttp\Exception\RequestException;

    $data = [];
    $loggedInUser = session()->get('userdata', []);

    try {
    $client = new Client(['timeout' => 20]);
    $nodeappUrl = env('NODE_APP_NEW_URL'); // Replace with your API Base URL

    $response = $client->post($nodeappUrl . 'oneapifirst', [
    'json' => [
    'user_id' => $loggedInUser['id'] ?? '',
    'platform'=>'web'
    ]
    ]);

    if ($response->getStatusCode() === 200) {
    $data = json_decode($response->getBody()->getContents(), true);
    }
    } catch (RequestException $e) {
    $errorMessage = $e->getMessage();
    \Log::error('API Request Error: ' . $errorMessage);
    } catch (\Exception $e) {
    $errorMessage = $e->getMessage();
    \Log::error('API General Error: ' . $errorMessage);
    }
    @endphp

    <?php
    // echo "<pre>";
    // print_r($data['eventsbanner']);die();
    ?>

    <!-- Banner section start -->
    <section class="banner_section">
        <div class="owl-carousel_homebanner">
            <!-- <div class="item">
                <div class="banner_list" style="background-image: url({{env('APP_URL')}}assets/images/banner/halloween-bg.webp);">
                    <div class="container p-0">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="banner_small_mobile_imgbox">
                                    <img src="{{ asset('assets/images/banner/halloween-bg.webp') }}" alt="Halloween banner" class="img-fluid">
                                </div>
                                <div class="banner_text1">
                                    Boo-tiful <br>Blooms Await! <br>
                                    <a href="{{ENV('APP_URL')}}event-product-list/specialdays-xT81031gBF7xOPvpUvzLpi9gslVABX4" class="giftnow_btn">SHOP HALLOWEEN SPECIALS</a>
                                </div>
                                
                            </div>                            
                        </div>
                    </div>
                </div>
            </div>
            <div class="item">
               <div class="banner_list" style="background-image: url({{env('APP_URL')}}assets/images/banner/diwali_bg.webp);">
                   <div class="container p-0">
                       <div class="row">
                           <div class="col-lg-12">
                               <div class="banner_small_mobile_imgbox">
                                   <img src="{{ asset('assets/images/banner/diwali_bg.webp') }}" alt="Diwali banner" class="img-fluid">
                               </div>
                               <div class="banner_text1 text-white">
                                   Make Their Diwali <br>Shine Brighter <br>
                                   <a href="{{ENV('APP_URL')}}event-product-list/specialdays-xT81031gBF7xOPvpUvzLpi9gslVABX4" class="giftnow_btn">Explore Diwali Collection</a>
                               </div>
                                
                           </div>                           
                       </div>
                   </div>
               </div>
            </div>
            <div class="item">
                <div class="banner_list" style="background-image: url({{env('APP_URL')}}assets/images/banner/birthday_bg.webp);">
                    <div class="container p-0">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="banner_small_mobile_imgbox">
                                    <img src="{{ asset('assets/images/banner/birthday_bg.webp') }}" alt="Birthday banner" class="img-fluid">
                                </div>
                                <div class="banner_text1">
                                    Birthday Magic,<br> Wrapped by BYYU <br>
                                    <a href="{{ENV('APP_URL')}}event-product-list/specialdays-xT81031gBF7xOPvpUvzLpi9gslVABX4" class="giftnow_btn">Make Their Birthday Beautiful</a>
                                </div>
                                
                            </div>                            
                        </div>
                    </div>
                </div>
            </div>
            <div class="item">
                <div class="banner_list" style="background-image: url({{env('APP_URL')}}assets/images/banner/home_bg.webp);">
                    <div class="container p-0">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="banner_small_mobile_imgbox">
                                    <img src="{{ asset('assets/images/banner/home_bg.webp') }}" alt="Home banner" class="img-fluid">
                                </div>
                                <div class="banner_text1">
                                    Where Every Gift <br>Feels Like Home<br>
                                    <a href="{{ENV('APP_URL')}}event-product-list/specialdays-xT81031gBF7xOPvpUvzLpi9gslVABX4" class="giftnow_btn">Order our Signature Rose Box</a>
                                </div>
                                
                            </div>                            
                        </div>
                    </div>
                </div>
            </div>
            <div class="item">
                <div class="banner_list" style="background-image: url({{env('APP_URL')}}assets/images/banner/leadership_bg.webp);">
                    <div class="container p-0">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="banner_small_mobile_imgbox">
                                    <img src="{{ asset('assets/images/banner/leadership_bg.webp') }}" alt="Leadership banner" class="img-fluid">
                                </div>
                                <div class="banner_text1">
                                    Appreciate Leadership, <br>Gifting Done Right.<br>
                                    <a href="{{ENV('APP_URL')}}event-product-list/specialdays-xT81031gBF7xOPvpUvzLpi9gslVABX4" class="giftnow_btn">Shop for Your Boss</a>
                                </div>
                                
                            </div>                            
                        </div>
                    </div>
                </div>
            </div>
            <div class="item">
                <div class="banner_list" style="background-image: url({{env('APP_URL')}}assets/images/banner/age_bg.webp);">
                    <div class="container p-0">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="banner_small_mobile_imgbox">
                                    <img src="{{ asset('assets/images/banner/age_bg.png') }}" alt="Age banner" class="img-fluid">
                                </div>
                                <div class="banner_text1">
                                    Because Their <br>Love Never Ages<br>
                                    <a href="{{ENV('APP_URL')}}event-product-list/specialdays-xT81031gBF7xOPvpUvzLpi9gslVABX4" class="giftnow_btn">Discover Thoughtful Blooms</a>
                                </div>
                                
                            </div>                            
                        </div>
                    </div>
                </div>
            </div> -->

            <!-- @foreach($data['eventsbanner'] as $eventsbanner)-->
            <!--<div class="item">-->
            <!--    <div class="banner_list" style="background-image: url({{env('BUNNY_NET_URL')}}{{$eventsbanner['event_banner_img']}});">-->
            <!--        <div class="container p-0">-->
            <!--            <div class="row">-->
            <!--                <div class="col-lg-12">-->
            <!--                    <div class="banner_small_mobile_imgbox">-->
            <!--                        <img src="{{env('BUNNY_NET_URL')}}{{$eventsbanner['event_banner_img']}}" alt="{{$eventsbanner['event_name']}}" class="img-fluid">-->
            <!--                    </div>-->
            <!--                    <div class="banner_text1">-->
            <!--                        {{$eventsbanner['event_name']}}-->
            <!--                        <a href="{{ENV('APP_URL')}}event-product-list/specialdays-xT81031gBF7xOPvpUvzLpi9gslVABX4" class="giftnow_btn">{{$eventsbanner['event_description']}}</a>-->
            <!--                    </div>-->

            <!--                </div>                            -->
            <!--            </div>-->
            <!--        </div>-->
            <!--    </div>-->
            <!--</div>-->
            <!--@endforeach -->
            @foreach($data['eventsbanner'] as $eventsbanner)
            <div class="item">
                <div class="new_banner_listing">
                    <div class="new_banner_imgbox">
                        <img src="{{env('BUNNY_NET_URL')}}{{$eventsbanner['event_banner_img']}}"
                            alt="{{$eventsbanner['event_name']}}" class="img-fluid" @if($loop->first) fetchpriority="high" @else loading="lazy" @endif>
                    </div>
                    <div class="container">
                        <div class="row">
                            <div class="col-xl-6 col-lg-7 col-md-7 col-sm-8 col-8">
                                <div class="new_banner_contentbox">
                                    <div class="banner_text1" style="color:{{$eventsbanner['colorcode']}};">
                                        {{$eventsbanner['event_name']}}
                                    </div>
                                    <div class="new_banner_btnbox">
                                        <a href="{{url('event-product-list/specialdays-'.Str::random(30).$eventsbanner['id'])}}"
                                            class="giftnow_btn">
                                            {{$eventsbanner['event_description']}}
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- <div class="item">
                <div class="banner_list"
                    style="background-image: url({{env('BUNNY_NET_URL')}}{{$eventsbanner['event_banner_img']}});">
                    <div class="container p-0">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="banner_small_mobile_imgbox">
                                    <img src="{{env('BUNNY_NET_URL')}}{{$eventsbanner['event_banner_img']}}"
                                        alt="{{$eventsbanner['event_name']}}" class="img-fluid">
                                </div>
                                <div class="banner_text1">
                                    {{$eventsbanner['event_name']}}
                                    <a href="{{ENV('APP_URL')}}event-product-list/specialdays-xT81031gBF7xOPvpUvzLpi9gslVABX4"
                                        class="giftnow_btn">
                                        {{$eventsbanner['event_description']}}
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div> -->
            @endforeach
        </div>
    </section>
    <!-- Banner section ends  -->
    
     <!-- H1 Heading for SEO -->
    <section class="sr-only" style="position: absolute; width: 1px; height: 1px; padding: 0; margin: -1px; overflow: hidden; clip: rect(0, 0, 0, 0); white-space: nowrap; border-width: 0;">
        <div class="container">
            <h1>Byyu Online Gift Store - Online Flowers Delivery in Dubai</h1>
        </div>
    </section>

    <!-- USP section start  -->
    <section class="home_usp_section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xxl-10 col-xl-11 col-lg-12">
                    <div class="home_usp_mainbox">
                        <div class="home_usp_listing">
                            <div class="home_usp_icon">
                                <img src="{{ asset('assets/images/home/USP-01.svg') }}" alt="Express Delivery icon"
                                    class="img-fluid">
                            </div>
                            <div class="home_usp_content">
                                <div class="home_usp_heading">Express Delivery</div>
                                <div class="home_usp_subheading">Delivered in Just 1 Hour</div>
                            </div>
                        </div>
                        <div class="home_usp_listing">
                            <div class="home_usp_icon">
                                <img src="{{ asset('assets/images/home/USP-02.svg') }}" alt="Free delivery icon"
                                    class="img-fluid">
                            </div>
                            <div class="home_usp_content">
                                <div class="home_usp_heading">Free delivery</div>
                                <div class="home_usp_subheading">Zero Delivery Charges</div>
                            </div>
                        </div>
                        <div class="home_usp_listing">
                            <div class="home_usp_icon">
                                <img src="{{ asset('assets/images/home/USP-03.svg') }}" alt="Secure Payments icon"
                                    class="img-fluid">
                            </div>
                            <div class="home_usp_content">
                                <div class="home_usp_heading">Secure Payments</div>
                                <div class="home_usp_subheading">Pay Safe. Stay Secure</div>
                            </div>
                        </div>
                        <div class="home_usp_listing">
                            <div class="home_usp_icon">
                                <img src="{{ asset('assets/images/home/USP-04.svg') }}" alt="Dedicated  icon"
                                    class="img-fluid">
                            </div>
                            <div class="home_usp_content">
                                <div class="home_usp_heading">Dedicated</div>
                                <div class="home_usp_subheading">Help Center</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- USP section ends   -->
    <!-- Story section start   -->
    <section class="home_story_section">
        <div class="container-fluid">
            <!-- <div class="row">
                <div class="col-lg-12 p-0">
                    <div class="home_story_mainbox">
                        <div class="home_story_leftbox">
                            <h2 class="heading">Every gift <br> tells a story.</h2>
                            <div class="home_story_para">
                                At BYYU, we believe a gift is more than what’s inside the box:  It’s a reflection of
                                emotion, care, and connection.
                                <br><br>
                                Every BYYU creation is designed to tell a story - crafted with purpose, wrapped in
                                beauty, and made to be remembered.
                                 Because ordinary isn’t our style.
                            </div>
                        </div>
                        <div class="home_story_rightbox">
                            <video id="byyuVideo" autoplay loop muted playsinline poster="thumbnail.jpg">
                                <source src="{{ asset('assets/video/BYYU-video.mp4') }}" type="video/mp4">
                                Your browser does not support the video tag.
                            </video>
                        </div>
                        
                    </div>
                </div>
            </div> -->
            <div class="row" style="align-items: center;">
                <div class="col-lg-1"></div>
                <div class="col-lg-4 pt-5 pb-5">
                    <div class="home_story_leftbox">
                        <h2 class="heading">Every gift <br> tells a story.</h2>
                        <div class="home_story_para">
                            At BYYU, we believe a gift is more than what’s inside the box:  It’s a reflection of
                            emotion, care, and connection.
                            <br><br>
                            Every BYYU creation is designed to tell a story - crafted with purpose, wrapped in
                            beauty, and made to be remembered.
                             Because ordinary isn’t our style.
                        </div>
                    </div>
                </div>
                <div class="col-lg-1"></div>
                <div class="col-lg-6 p-0">
                    <div class="home_story_rightbox">
                        <video id="byyuVideo" autoplay loop muted playsinline preload="none" poster="{{ asset('assets/video/thumbnail.jpg') }}">
                            <source src="{{ asset('assets/video/BYYU-video.webm') }}" type="video/webm">
                            <source src="{{ asset('assets/video/BYYU-video.mp4') }}" type="video/mp4">
                            Your browser does not support the video tag.
                        </video>
                        <!--<video id="byyuVideo" autoplay loop muted playsinline poster="thumbnail.jpg">-->
                        <!--    <source src="{{ asset('assets/video/BYYU-video.mp4') }}" type="video/mp4">-->
                        <!--    Your browser does not support the video tag.-->
                        <!--</video>-->
                    </div>
                </div>
            </div>
        </div>
    </section>




    <!-- Story section ends   -->
    <!-- Occations section start  -->
    <section class="occation_section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-11 col-md-12">
                    <h2 class="heading text-center">Celebrate Every Occasion</h2>
                    <div class="occation_mainbox">
                        <div class="owl-home_occasion">
                            @foreach($data['eventsoccasion'] as $events)
                            <div class="item">
                                <div class="occation_listing">
                                    <a href="{{url('event-product-list/specialdays-'.Str::random(30).$events['id'])}}">
                                        <div class="occasion_list_icon">
                                            <img src="{{ENV('BUNNY_NET_URL')}}{{$events['event_image']}}?height=60"
                                                alt="{{$events['event_name']}}" class="img-fluid">
                                        </div>
                                        <div class="occasion_list_name">
                                            {{$events['event_name']}}
                                        </div>
                                    </a>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Occations section ends   -->
    <!-- Categories section start  -->
    <section class="categories_section">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <h2 class="heading text-center">Curated Just for You</h2>
                    @if(isset($data['top_cat']) && is_array($data['top_cat']))
                    <div class="categories_mainbox" id="categoriesMainbox">
                        @foreach($data['top_cat'] as $top_cat)
                        @php
                        $category_slug = \Str::slug($top_cat['title'],'-').'-'.$top_cat['cat_id'];
                        @endphp
                        <a href="{{'product-list/'.$category_slug}}">
                            <div class="categories_listing">
                                <div class="categories_imgbox">
                                    <img src="{{ ENV('BUNNY_NET_URL') }}{{ $top_cat['image'] }}"
                                        alt="{{$top_cat['title']}}" class="img-fluid" width="600" height="600">
                                </div>
                                <h3 class="categories_heading">{{$top_cat['title']}}</h3>
                            </div>
                        </a>
                        @endforeach
                    </div>
                    @endif
                    <div class="categories_readmore_box" id="categoriesReadMore" aria-hidden="true" title="Show more">
                        <svg width="40" height="40" x="0" y="0" viewBox="0 0 128 128">
                            <g
                                transform="matrix(-2.626867384171074e-16,1.4300000000000008,-1.4300000000000008,-2.626867384171074e-16,155.52009000778207,-27.51993705749514)">
                                <path
                                    d="M44 108a3.988 3.988 0 0 1-2.828-1.172 3.997 3.997 0 0 1 0-5.656L78.344 64 41.172 26.828c-1.563-1.563-1.563-4.094 0-5.656s4.094-1.563 5.656 0l40 40a3.997 3.997 0 0 1 0 5.656l-40 40A3.988 3.988 0 0 1 44 108z"
                                    fill="#8b4a26" opacity="1" data-original="#000000"></path>
                            </g>
                        </svg>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Categories section ends   -->
    @php
    $data = [];
    $loggedInUser = session()->get('userdata', []);

    try {
    $client = new Client(['timeout' => 20]);
    $nodeappUrl = env('NODE_APP_NEW_URL'); // Replace with your API Base URL

    $response = $client->post($nodeappUrl . 'oneapiseconds', [
    'json' => [
    'user_id' => $loggedInUser['id'] ?? '',
    ]
    ]);

    if ($response->getStatusCode() === 200) {
    $data = json_decode($response->getBody()->getContents(), true);
    }
    } catch (RequestException $e) {
    $errorMessage = $e->getMessage();
    \Log::error('API Request Error: ' . $errorMessage);
    } catch (\Exception $e) {
    $errorMessage = $e->getMessage();
    \Log::error('API General Error: ' . $errorMessage);
    }
    @endphp


    <!-- Product listing section start  -->
    @foreach($data['recentselling'] as $recentselling)
    <section class="product_listing_section">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <h2 class="heading text-start text-sm-center">{{$recentselling['cat_name']}}</h2>
                    <div class="product_listing_mainbox">
                        <div class="owl-home_product_listing">
                            <?php $i=1; ?>

                            @foreach($recentselling['product_list'] as $product_list)


                            @php
                            $product_slug =
                            \Str::slug($product_list['product_name'],'-').'-'.$product_list['product_id'];
                            @endphp
                            <div class="item">
                                <div class="product_listing">
                                    <div class="product_listing_content_mainbox">
                                        <div class="product_listing_image_mainbox">
                                            <a href="{{url('product-details/'.$product_slug)}}">
                                                <div class="product_listing_image_box my_product_image_main_box">
                                                    <img class="my_product_hover_image"
                                                        src="{{ENV('BUNNY_NET_URL')}}{{$product_list['product_image']}}"
                                                        alt="{{$product_list['product_name']}}" class="img-fluid"
                                                        loading="lazy">
                                                    <img class="my_product_main_image"
                                                        src="{{ENV('BUNNY_NET_URL')}}{{$product_list['product_image']}}"
                                                        alt="{{$product_list['product_name']}}" class="img-fluid"
                                                        loading="lazy">
                                                </div>
                                            </a>
                                            <div class="product_listing_buy_now_box"
                                                onclick="addToCart('{{ $product_list['varient_id'] }}', '{{ addslashes($product_list['product_name']) }}', '{{ $product_list['price'] }}', '{{ $product_list['product_image'] }}','{{ $product_list['delivery'] }}')">
                                                ADD TO CART
                                            </div>

                                        </div>
                                        <div class="product_listing_content_cox">
                                            <h3 class="products_heading">{{$product_list['product_name']}}</h3>
                                            <div class="product_price_box">
                                                AED
                                                {{$product_list['price']}}
                                                @if($product_list['price'] != $product_list['mrp'])
                                                <!--<span>{{$product_list['mrp']}}</span>-->
                                                @if(!empty($product_list['discountper']))
                                                <div class="discount_text"><b>{{$product_list['discountper']}}%</b> Off
                                                </div>
                                                @endif
                                                @endif
                                            </div>
                                            <div class="product_delivery_box">
                                                <div>
                                                    <svg width="25" height="25" x="0" y="0" viewBox="0 0 24 24">
                                                        <g>
                                                            <path
                                                                d="M12 2.25A9.75 9.75 0 1 0 21.75 12 9.76 9.76 0 0 0 12 2.25zm0 18A8.25 8.25 0 1 1 20.25 12 8.26 8.26 0 0 1 12 20.25zm3.53-5.78a.75.75 0 0 1 0 1.06.75.75 0 0 1-1.06 0l-3-3a.75.75 0 0 1-.22-.53V6a.75.75 0 0 1 1.5 0v5.69z"
                                                                fill="#8b4a26" opacity="1" data-original="#000000"
                                                                class="">
                                                            </path>
                                                        </g>
                                                    </svg>
                                                </div>
                                                <div>
                                                    @if(!empty($product_list['delivery']))
                                                    @if($product_list['delivery'] == 1)
                                                    Express
                                                    @elseif($product_list['delivery'] == 2)
                                                    Today
                                                    @elseif($product_list['delivery'] == 3)
                                                    Tomorrow
                                                    @endif
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="product_listing_whishlist_box">
                                        @if($product_list['isFavourite'] == "true")
                                        <div class="product_wishlist"
                                            data-product-id="{{ $product_list['varient_id'] }}"
                                            style="cursor: pointer;">
                                            <img src="{{ asset('assets/images/home/wishlist-icon.svg') }}"
                                                alt="Wishlist icon" class="img-fluid">
                                        </div>
                                        @endif

                                        @if($product_list['isFavourite'] == "false")
                                        <div class="product_wishlist"
                                            data-product-id="{{ $product_list['varient_id'] }}"
                                            style="cursor: pointer;">
                                            <img src="{{ asset('assets/images/home/wishlist-icon-without.svg') }}"
                                                alt="Wishlist icon" class="img-fluid">
                                        </div>
                                        @endif
                                        <a href="">

                                        </a>
                                    </div>
                                    <?php
                                    $price = $product_list['price'];
                                    $mrp = $product_list['mrp'];
                                    
                                    // if ($mrp > 0 && $price < $mrp) {
                                    // $discount = round((($mrp - $price) / $mrp) * 100);
                                    // } else {
                                    // $discount = 0;
                                    // }
                                    
                                    if(isset($offerStatus) && !empty($offerStatus) && $offerStatus['po_status']==1)
										{
											

											if ($mrp > 0 && $price < $mrp) {
											$discount = round((($mrp - $price) / $mrp) * 100);
											} else {
											$discount = 0;
											}
											$style="";
										}
										else if(isset($offerStatus) && !empty($offerStatus) && $offerStatus['po_status']==0)
										{
											$style="display:none";
											$discount = 0;
										}
										else
										{
											

											if ($mrp > 0 && $price < $mrp) {
											$discount = round((($mrp - $price) / $mrp) * 100);
											} else {
											$discount = 0;
											}
											$style="";
										}
                                    ?>
                                    @if($discount)
                                    <div class="product_listing_offer_box" style="<?php echo $style?>">
                                        <div class="product_listing_offer_content">{{$discount}}%</div>
                                        <div class="product_listing_offer_off">OFF</div>
                                    </div>
                                    @endif
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="container view_all_box">
            <div class="row">
                <div class="col-lg-12">
                    @php
                    $category_slug = \Str::slug( $recentselling['cat_name'],'+').'-'. $recentselling['cat_id'];
                    @endphp
                    <div class="product_listing_view_all_box">
                        <a href="{{'product-list/'.$category_slug}}"><span>VIEW ALL</span></a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @endforeach
    <!-- Product listing section ends   -->
    <!-- offers section start   -->
    <section class="offer_section">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <h2 class="heading text-center">Exclusive Picks</h2>
                    <div class="owl-home_offers">
                        <?php 
							foreach($expicks as $picks)
							{
								//echo ($picks['ep_image_path']);
								?>
								<div class="item">
									<a href="<?php echo $picks['ep_url']?>">
                            			<img src="<?php echo ('admin/'.$picks['ep_image_path'])?>" alt="Referral Program"
                                		class="img-fluid" loading="lazy">
									</a>
                        		</div>
							<?php
							}
						?>
                        <!--div class="item">
                            <img src="{{ asset('assets/images/home/exclusive-picks-1.webp') }}" alt="Referral Program"
                                class="img-fluid" loading="lazy">
                        </div>
                        <div class="item">
                            <img src="{{ asset('assets/images/home/exclusive-picks-2.webp') }}" alt="Same Day"
                                class="img-fluid" loading="lazy">
                        </div>
                        <div class="item">
                            <img src="{{ asset('assets/images/home/exclusive-picks-3.webp') }}" alt="Sitewide Coupon"
                                class="img-fluid" loading="lazy">
                        </div>
                        <div class="item">
                            <img src="{{ asset('assets/images/home/exclusive-picks-4.webp') }}" alt="Winter Season"
                                class="img-fluid" loading="lazy">
                        </div-->
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- offers section ends   -->
    <!-- Testiomonials section start   -->
    <section class="testiomonial_section">
        <div class="container-fluid">
            <div class="row justify-content-center">
                <div class="col-lg-12">
                    <div class="testiomonial_mainbox">
                        <div class="position-relative new_loved_mainbox new__loved_mainbox mb-4">
                            <h2 class="heading text-center mb-0">Loved by You</h2>
                             <div class="product_listing_view_all_box">
                                <a href="https://g.page/r/CZs6ox-F_5_EEAE/review" target="_blank" rel="noopener noreferrer">
                                    <svg width="16" height="16" viewBox="0 0 24 24" style="display: inline-block; vertical-align: middle; margin-right: 6px;">
                                        <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                                        <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                                        <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                                        <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                                    </svg>
                                    <span>Review Us on Google</span>
                                </a>
                            </div>
                        </div>
                        <div class="owl-home_testimonials">
                            <div class="item">
                                <div class="testiomonial_listing">
                                    <div class="testimonial_star_mainbox">
                                        <div class="testimonial_star_listing">
                                            <img src="{{ asset('assets/images/home/star.svg') }}" alt="Start icon"
                                                class="img-fluid">
                                        </div>
                                        <div class="testimonial_star_listing">
                                            <img src="{{ asset('assets/images/home/star.svg') }}" alt="Start icon"
                                                class="img-fluid">
                                        </div>
                                        <div class="testimonial_star_listing">
                                            <img src="{{ asset('assets/images/home/star.svg') }}" alt="Start icon"
                                                class="img-fluid">
                                        </div>
                                        <div class="testimonial_star_listing">
                                            <img src="{{ asset('assets/images/home/star.svg') }}" alt="Start icon"
                                                class="img-fluid">
                                        </div>
                                        <div class="testimonial_star_listing">
                                            <img src="{{ asset('assets/images/home/star.svg') }}" alt="Start icon"
                                                class="img-fluid">
                                        </div>
                                    </div>
                                    <div class="testimonial_namebox">Pokroff Sergey</div>
                                    <div class="testimonial_content">
                                        They offer a wide selection of flowers, including even the tulips. So far, these
                                        are the freshest flowers I’ve found in the desert.
                                    </div>
                                </div>
                            </div>
                            <div class="item">
                                <div class="testiomonial_listing">
                                    <div class="testimonial_star_mainbox">
                                        <div class="testimonial_star_listing">
                                            <img src="{{ asset('assets/images/home/star.svg') }}" alt="Start icon"
                                                class="img-fluid">
                                        </div>
                                        <div class="testimonial_star_listing">
                                            <img src="{{ asset('assets/images/home/star.svg') }}" alt="Start icon"
                                                class="img-fluid">
                                        </div>
                                        <div class="testimonial_star_listing">
                                            <img src="{{ asset('assets/images/home/star.svg') }}" alt="Start icon"
                                                class="img-fluid">
                                        </div>
                                        <div class="testimonial_star_listing">
                                            <img src="{{ asset('assets/images/home/star.svg') }}" alt="Start icon"
                                                class="img-fluid">
                                        </div>
                                        <div class="testimonial_star_listing">
                                            <img src="{{ asset('assets/images/home/star.svg') }}" alt="Start icon"
                                                class="img-fluid">
                                        </div>
                                    </div>
                                    <div class="testimonial_namebox">Anleey Pereira</div>
                                    <div class="testimonial_content">
                                        We recently met the team at BYYU and were really impressed with their creativity
                                        and the wide range of services they offer...
                                    </div>
                                </div>
                            </div>
                            <div class="item">
                                <div class="testiomonial_listing">
                                    <div class="testimonial_star_mainbox">
                                        <div class="testimonial_star_listing">
                                            <img src="{{ asset('assets/images/home/star.svg') }}" alt="Start icon"
                                                class="img-fluid">
                                        </div>
                                        <div class="testimonial_star_listing">
                                            <img src="{{ asset('assets/images/home/star.svg') }}" alt="Start icon"
                                                class="img-fluid">
                                        </div>
                                        <div class="testimonial_star_listing">
                                            <img src="{{ asset('assets/images/home/star.svg') }}" alt="Start icon"
                                                class="img-fluid">
                                        </div>
                                        <div class="testimonial_star_listing">
                                            <img src="{{ asset('assets/images/home/star.svg') }}" alt="Start icon"
                                                class="img-fluid">
                                        </div>
                                        <div class="testimonial_star_listing">
                                            <img src="{{ asset('assets/images/home/star.svg') }}" alt="Start icon"
                                                class="img-fluid">
                                        </div>
                                    </div>
                                    <div class="testimonial_namebox">Sayeed Asmin</div>
                                    <div class="testimonial_content">
                                        BYYU flowers always has supported me in delivering the flowers in a very
                                        organized way, timely delivery, and with great quality. Very much appreciated -
                                        guys do prefer BYYU flowers for any occasions.
                                    </div>
                                </div>
                            </div>
                            <div class="item">
                                <div class="testiomonial_listing">
                                    <div class="testimonial_star_mainbox">
                                        <div class="testimonial_star_listing">
                                            <img src="{{ asset('assets/images/home/star.svg') }}" alt="Start icon"
                                                class="img-fluid">
                                        </div>
                                        <div class="testimonial_star_listing">
                                            <img src="{{ asset('assets/images/home/star.svg') }}" alt="Start icon"
                                                class="img-fluid">
                                        </div>
                                        <div class="testimonial_star_listing">
                                            <img src="{{ asset('assets/images/home/star.svg') }}" alt="Start icon"
                                                class="img-fluid">
                                        </div>
                                        <div class="testimonial_star_listing">
                                            <img src="{{ asset('assets/images/home/star.svg') }}" alt="Start icon"
                                                class="img-fluid">
                                        </div>
                                        <div class="testimonial_star_listing">
                                            <img src="{{ asset('assets/images/home/star.svg') }}" alt="Start icon"
                                                class="img-fluid">
                                        </div>
                                    </div>
                                    <div class="testimonial_namebox">Habibi Rehman</div>
                                    <div class="testimonial_content">
                                        Customers rave about the exquisite quality of their products and the seamless
                                        online shopping experience. BYYU Gift & Flowers delivers smiles, one gift and
                                        flower at a time.
                                    </div>
                                </div>
                            </div>
                            <div class="item">
                                <div class="testiomonial_listing">
                                    <div class="testimonial_star_mainbox">
                                        <div class="testimonial_star_listing">
                                            <img src="{{ asset('assets/images/home/star.svg') }}" alt="Start icon"
                                                class="img-fluid">
                                        </div>
                                        <div class="testimonial_star_listing">
                                            <img src="{{ asset('assets/images/home/star.svg') }}" alt="Start icon"
                                                class="img-fluid">
                                        </div>
                                        <div class="testimonial_star_listing">
                                            <img src="{{ asset('assets/images/home/star.svg') }}" alt="Start icon"
                                                class="img-fluid">
                                        </div>
                                        <div class="testimonial_star_listing">
                                            <img src="{{ asset('assets/images/home/star.svg') }}" alt="Start icon"
                                                class="img-fluid">
                                        </div>
                                        <div class="testimonial_star_listing">
                                            <img src="{{ asset('assets/images/home/star.svg') }}" alt="Start icon"
                                                class="img-fluid">
                                        </div>
                                    </div>
                                    <div class="testimonial_namebox">Yeth Espinas</div>
                                    <div class="testimonial_content">
                                        I've ordered from them multiple times, and they never disappoint! Deliveries are
                                        always made on time, and the flowers are fresh and beautifully arranged, all
                                        without breaking the bank. Their customer service is superb!
                                    </div>
                                </div>
                            </div>
                            <div class="item">
                                <div class="testiomonial_listing">
                                    <div class="testimonial_star_mainbox">
                                        <div class="testimonial_star_listing">
                                            <img src="{{ asset('assets/images/home/star.svg') }}" alt="Start icon"
                                                class="img-fluid">
                                        </div>
                                        <div class="testimonial_star_listing">
                                            <img src="{{ asset('assets/images/home/star.svg') }}" alt="Start icon"
                                                class="img-fluid">
                                        </div>
                                        <div class="testimonial_star_listing">
                                            <img src="{{ asset('assets/images/home/star.svg') }}" alt="Start icon"
                                                class="img-fluid">
                                        </div>
                                        <div class="testimonial_star_listing">
                                            <img src="{{ asset('assets/images/home/star.svg') }}" alt="Start icon"
                                                class="img-fluid">
                                        </div>
                                        <div class="testimonial_star_listing">
                                            <img src="{{ asset('assets/images/home/star.svg') }}" alt="Start icon"
                                                class="img-fluid">
                                        </div>
                                    </div>
                                    <div class="testimonial_namebox">Shantanu Mishra</div>
                                    <div class="testimonial_content">
                                        Have been trying out their services very often lately, and I have to say, they
                                        deliver more than expected EVERY TIME! Do try their chocolate cakes, its a fan
                                        favorite!
                                    </div>
                                </div>
                            </div>
                            <div class="item">
                                <div class="testiomonial_listing">
                                    <div class="testimonial_star_mainbox">
                                        <div class="testimonial_star_listing">
                                            <img src="{{ asset('assets/images/home/star.svg') }}" alt="Start icon"
                                                class="img-fluid">
                                        </div>
                                        <div class="testimonial_star_listing">
                                            <img src="{{ asset('assets/images/home/star.svg') }}" alt="Start icon"
                                                class="img-fluid">
                                        </div>
                                        <div class="testimonial_star_listing">
                                            <img src="{{ asset('assets/images/home/star.svg') }}" alt="Start icon"
                                                class="img-fluid">
                                        </div>
                                        <div class="testimonial_star_listing">
                                            <img src="{{ asset('assets/images/home/star.svg') }}" alt="Start icon"
                                                class="img-fluid">
                                        </div>
                                        <div class="testimonial_star_listing">
                                            <img src="{{ asset('assets/images/home/star.svg') }}" alt="Start icon"
                                                class="img-fluid">
                                        </div>
                                    </div>
                                    <div class="testimonial_namebox">Vaishnavi Naik</div>
                                    <div class="testimonial_content">
                                        BYYU makes gifting so easy and enjoyable! The platform is user-friendly, with a
                                        great selection of gifts for any occasion. I love how the personalized options
                                        make it feel extra special. Highly recommend it for anyone looking to find the
                                        perfect gift!
                                    </div>
                                </div>
                            </div>
                            <div class="item">
                                <div class="testiomonial_listing">
                                    <div class="testimonial_star_mainbox">
                                        <div class="testimonial_star_listing">
                                            <img src="{{ asset('assets/images/home/star.svg') }}" alt="Start icon"
                                                class="img-fluid">
                                        </div>
                                        <div class="testimonial_star_listing">
                                            <img src="{{ asset('assets/images/home/star.svg') }}" alt="Start icon"
                                                class="img-fluid">
                                        </div>
                                        <div class="testimonial_star_listing">
                                            <img src="{{ asset('assets/images/home/star.svg') }}" alt="Start icon"
                                                class="img-fluid">
                                        </div>
                                        <div class="testimonial_star_listing">
                                            <img src="{{ asset('assets/images/home/star.svg') }}" alt="Start icon"
                                                class="img-fluid">
                                        </div>
                                        <div class="testimonial_star_listing">
                                            <img src="{{ asset('assets/images/home/star.svg') }}" alt="Start icon"
                                                class="img-fluid">
                                        </div>
                                    </div>
                                    <div class="testimonial_namebox">Sakchyam Choudhary</div>
                                    <div class="testimonial_content">
                                        I had an amazing experience with this gifting platform! The selection of gifts
                                        is diverse and unique, and the ordering process was seamless. Delivery was
                                        prompt, and the gifts were beautifully packaged.
                                    </div>
                                </div>
                            </div>
                            <div class="item">
                                <div class="testiomonial_listing">
                                    <div class="testimonial_star_mainbox">
                                        <div class="testimonial_star_listing">
                                            <img src="{{ asset('assets/images/home/star.svg') }}" alt="Start icon"
                                                class="img-fluid">
                                        </div>
                                        <div class="testimonial_star_listing">
                                            <img src="{{ asset('assets/images/home/star.svg') }}" alt="Start icon"
                                                class="img-fluid">
                                        </div>
                                        <div class="testimonial_star_listing">
                                            <img src="{{ asset('assets/images/home/star.svg') }}" alt="Start icon"
                                                class="img-fluid">
                                        </div>
                                        <div class="testimonial_star_listing">
                                            <img src="{{ asset('assets/images/home/star.svg') }}" alt="Start icon"
                                                class="img-fluid">
                                        </div>
                                        <div class="testimonial_star_listing">
                                            <img src="{{ asset('assets/images/home/star.svg') }}" alt="Start icon"
                                                class="img-fluid">
                                        </div>
                                    </div>
                                    <div class="testimonial_namebox">Boshra Bassam</div>
                                    <div class="testimonial_content">
                                        Thank you so much for your services It was a great experience to buy through
                                        this store
                                        <br>
                                        Thank you BYYU ❤️
                                    </div>
                                </div>
                            </div>
                            <div class="item">
                                <div class="testiomonial_listing">
                                    <div class="testimonial_star_mainbox">
                                        <div class="testimonial_star_listing">
                                            <img src="{{ asset('assets/images/home/star.svg') }}" alt="Start icon"
                                                class="img-fluid">
                                        </div>
                                        <div class="testimonial_star_listing">
                                            <img src="{{ asset('assets/images/home/star.svg') }}" alt="Start icon"
                                                class="img-fluid">
                                        </div>
                                        <div class="testimonial_star_listing">
                                            <img src="{{ asset('assets/images/home/star.svg') }}" alt="Start icon"
                                                class="img-fluid">
                                        </div>
                                        <div class="testimonial_star_listing">
                                            <img src="{{ asset('assets/images/home/star.svg') }}" alt="Start icon"
                                                class="img-fluid">
                                        </div>
                                        <div class="testimonial_star_listing">
                                            <img src="{{ asset('assets/images/home/star.svg') }}" alt="Start icon"
                                                class="img-fluid">
                                        </div>
                                    </div>
                                    <div class="testimonial_namebox">Jaspreet Singh</div>
                                    <div class="testimonial_content">
                                        I recently used BYYU for a special gift, and I couldn’t be happier with the
                                        experience! The packaging was beautiful, and everything arrived in perfect
                                        condition. Customer service was also top-notch-responsive and helpful. I’ll
                                        definitely be using them again!
                                    </div>
                                </div>
                            </div>
                            <div class="item">
                                <div class="testiomonial_listing">
                                    <div class="testimonial_star_mainbox">
                                        <div class="testimonial_star_listing">
                                            <img src="{{ asset('assets/images/home/star.svg') }}" alt="Start icon"
                                                class="img-fluid">
                                        </div>
                                        <div class="testimonial_star_listing">
                                            <img src="{{ asset('assets/images/home/star.svg') }}" alt="Start icon"
                                                class="img-fluid">
                                        </div>
                                        <div class="testimonial_star_listing">
                                            <img src="{{ asset('assets/images/home/star.svg') }}" alt="Start icon"
                                                class="img-fluid">
                                        </div>
                                        <div class="testimonial_star_listing">
                                            <img src="{{ asset('assets/images/home/star.svg') }}" alt="Start icon"
                                                class="img-fluid">
                                        </div>
                                        <div class="testimonial_star_listing">
                                            <img src="{{ asset('assets/images/home/star.svg') }}" alt="Start icon"
                                                class="img-fluid">
                                        </div>
                                    </div>
                                    <div class="testimonial_namebox">Karan Gupta</div>
                                    <div class="testimonial_content">
                                        Best gifting experience with a high quality unique gifts and flowers. Also the
                                        support is very helpful and responsive.
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Testiomonials section ends   -->

</main>

@include('layout.footer')