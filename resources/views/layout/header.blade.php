<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="format-detection" content="telephone=no">
    <meta name="google-site-verification" content="W-ReOSL2ClWUpZW8_L5MQbJ7_bbjrQWi6EJiVqvF4oY" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
  
      {{-- ✅ Performance: Resource Hints for Faster DNS Resolution --}}
    <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
    <link rel="preconnect" href="https://www.googletagmanager.com">
    <link rel="preconnect" href="https://www.google-analytics.com">
    <link rel="preconnect" href="https://connect.facebook.net">
    <link rel="dns-prefetch" href="https://www.facebook.com">
    <link rel="dns-prefetch" href="https://www.byyu.com">
    
  
    <meta name="description"
        content="{{ $data_arr['description'] ?? 'Find the perfect gift at byyu Online Gift Store! Enjoy seamless online flowers delivery in Dubai. Explore our exquisite collection today.' }}">
    <meta name="robots" content="index,follow">

   @php
        // AUTO-GENERATE CANONICAL URL - No need to set in controllers!
        // If canonical is explicitly set in data_arr, use it
        if (!empty($data_arr['canonical']) && $data_arr['canonical'] !== '') {
            $canonicalUrl = $data_arr['canonical'];
        } else {
            // Auto-generate canonical URL from current route
            $currentPath = request()->path();
            $baseUrl = config('app.url', 'https://www.byyu.com');
            
            // Handle homepage
            if ($currentPath === '/' || empty($currentPath)) {
                $canonicalUrl = rtrim($baseUrl, '/') . '/';
            } else {
                // Build canonical from current path (without query parameters)
                $canonicalUrl = rtrim($baseUrl, '/') . '/' . ltrim($currentPath, '/');
            }
        }
        
        // Normalize canonical URL - remove query parameters and ensure proper format
        $canonicalUrl = strtok($canonicalUrl, '?'); // Remove query parameters
        // Ensure it's absolute URL
        if (!preg_match('/^https?:\/\//', $canonicalUrl)) {
            $canonicalUrl = url($canonicalUrl);
        }
        // Remove trailing slash except for homepage
        $homepageUrl = rtrim(config('app.url', 'https://www.byyu.com'), '/') . '/';
        if ($canonicalUrl !== $homepageUrl && substr($canonicalUrl, -1) === '/') {
            $canonicalUrl = rtrim($canonicalUrl, '/');
        }
    @endphp
    <link rel="canonical" href="{{ $canonicalUrl }}" />
    <!--<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet"-->
    <!--    integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">-->
    <!--<link href="{{ asset('assets/style.css') }}" rel="stylesheet" >-->
    <!--<link href="{{ asset('assets/user_profile.css') }}" rel="stylesheet" >-->
    <link rel="stylesheet" href="{{ asset('assets/bootstrap.min.css') }}">
    <link rel="preload" href="{{ asset('assets/style.css') }}" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="{{ asset('assets/style.css') }}"></noscript>
    @if (!request()->routeIs('home'))
    <link rel="stylesheet" href="{{ asset('assets/user_profile.css') }}">
    @endif
    
    <link rel="icon" type="image/png" sizes="16x16" href="{{ENV('APP_URL')}}assets/images/favicon.ico">
    @isset($data['eventsbanner'][0])
        <link rel="preload" as="image" href="{{ env('BUNNY_NET_URL') . $data['eventsbanner'][0]['event_banner_img'] }}">
    @endisset

    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-N3L3C597GF"></script>
    <script>
    window.dataLayer = window.dataLayer || [];

    function gtag() {
        dataLayer.push(arguments);
    }
    gtag('js', new Date());
    gtag('config', 'G-N3L3C597GF');
    </script>
    <!-- Google Tag Manager -->
    <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
    new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
    j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
    'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
    })(window,document,'script','dataLayer','GTM-TTQTTNRP');</script>
    <!-- End Google Tag Manager -->
    <title>{{ $data_arr['title'] ?? 'byyu Online Gifts Dubai | byyu Online Gift Store | byyu Dubai'}}</title>
    <META NAME="ROBOTS" CONTENT="INDEX, FOLLOW">
    <meta property="og:title" content="{{ $data_arr['title'] ?? 'byyu Online Gifts Dubai | byyu Online Gift Store | byyu Dubai'}}" />
    <meta property="og:site_name" content="byyu">
    <!--<meta property="og:url" content="{{ $data_arr['canonical'] ?? URL::current() }}">-->
    <meta property="og:url" content="{{ $canonicalUrl ?? URL::current() }}">
    <meta property="og:description" content="{{ $data_arr['description'] ?? 'Find the perfect gift at byyu Online Gift Store! Enjoy seamless online flowers delivery in Dubai. Explore our exquisite collection today.' }}">
    <!--<meta property="og:type" content="website">-->
      <meta property="og:type" content="{{ $data_arr['type'] ?? 'website' }}">
    <meta property="og:image" content="{{ $data_arr['image'] ?? 'https://www.byyu.com/assets/logo/logo.png'}}">
      @stack('meta')
    <!-- Meta Pixel Code -->
    <script>
    ! function(f, b, e, v, n, t, s) {
        if (f.fbq) return;
        n = f.fbq = function() {
            n.callMethod ?
                n.callMethod.apply(n, arguments) : n.queue.push(arguments)
        };
        if (!f._fbq) f._fbq = n;
        n.push = n;
        n.loaded = !0;
        n.version = '2.0';
        n.queue = [];
        t = b.createElement(e);
        t.async = !0;
        t.src = v;
        s = b.getElementsByTagName(e)[0];
        s.parentNode.insertBefore(t, s)
    }(window, document, 'script',
        'https://connect.facebook.net/en_US/fbevents.js');
    fbq('init', '822673792778883');
    fbq('track', 'PageView');
    </script>
    <noscript><img height="1" width="1" style="display:none"
            src="https://www.facebook.com/tr?id=822673792778883&ev=PageView&noscript=1" /></noscript>
    <!-- End Meta Pixel Code -->

    <script>
    // HEADER-SEARCH-START
    function search_top() {
        var x = document.getElementById("search_top");
        if (x.className === "search_top") {
            x.className += " search_top_open";
        } else {
            x.className = "search_top";
        }
    }

        // LIST-BUY-NOW-CART-POPUP-START
        function cart_btn() {
            var x = document.getElementById("cart_mainbox");
            if (x.className === "cart_mainbox") {
                x.className += " cart_mainbox_open";
            } else {
                x.className = "cart_mainbox";
            }
        }
        // LIST-BUY-NOW-CART-POPUP-END

        // TOP-HAMBURGER-GIFTNOW-START
        function giftnow() {
            var x = document.getElementById("hamburger_gift_mainbox");
            if (x.className === "hamburger_gift_mainbox") {
                x.className += " hamburger_gift_mainbox_open";
            } else {
                x.className = "hamburger_gift_mainbox";
            }
        }
        // TOP-HAMBURGER-GIFTNOW-END


        // TOP-SEARCH-START
        function search_box() {
            var x = document.getElementById("search_box");
            if (x.className === "search_box") {
                x.className += " search_box_open";
            } else {
                x.className = "search_box";
            }
        }
        // TOP-SEARCH-END
        
        
        // HEADER-MENU-START
        function header_menu() {
            var x = document.getElementById("header_menubox");
            if (x.className === "header_menubox") {
                x.className += " header_menubox_open";
            } else {
                x.className = "header_menubox";
            }
        }
        // HEADER-MENU-END


    
    // HEADER-SEARCH-END
    </script>
    
    <!-- Meta Pixel Code -->
    <script>
    !function(f,b,e,v,n,t,s)
    {if(f.fbq)return;n=f.fbq=function(){n.callMethod?
    n.callMethod.apply(n,arguments):n.queue.push(arguments)};
    if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
    n.queue=[];t=b.createElement(e);t.async=!0;
    t.src=v;s=b.getElementsByTagName(e)[0];
    s.parentNode.insertBefore(t,s)}(window, document,'script',
    'https://connect.facebook.net/en_US/fbevents.js');
    fbq('init', '853453374047932');
    fbq('track', 'PageView');
    </script>
    <noscript><img height="1" width="1" style="display:none"
    src="https://www.facebook.com/tr?id=853453374047932&ev=PageView&noscript=1"
    /></noscript>
    <!-- End Meta Pixel Code -->

</head>

<body>
	<!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-TTQTTNRP"
    height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->
    @if(Request::is('event-product-list/*') || Request::is('product-list/*'))
    @if(Request::is('event-product-list/*'))
    @php $title = !empty($eventDetails['event_name']) ? $eventDetails['event_name'] : ''; @endphp
    @endif
    @if(Request::is('product-list/*'))
    @php $title = !empty($categoryTitle) ? $categoryTitle : ''; @endphp
    @endif
    <script type="application/ld+json">
    {
        "@context": "https://schema.org/",
        "@type": "WebSite",
        "name": "{{ $title ?? 'byyu Online Gifts Dubai | byyu Online Gift Store | byyu Dubai'}}",
        // "url": "{{ $data_arr['canonical'] ?? \URL::current() }}",
        "url": "{{ $canonicalUrl ?? \URL::current() }}",
        "potentialAction": {
            "@type": "SearchAction",
            // "target": "{{ $data_arr['canonical'] ?? \URL::current() }}{search_term_string}",
             "target": "{{ $canonicalUrl ?? \URL::current() }}{search_term_string}",
            "query-input": "required name=search_term_string"
        }
    }
    </script>
    @endif

    
    <!-- Header start -->
    <header>
        <!-- Top header section start -->
        <section class="top_scroll">
            <div class="marquee">
                <div class="marquee_content">
                    <!-- first set -->
                    <div class="marquee_list"><img class="top_scroll_icon" src="{{ asset('assets/images/express-delivery.webp') }}" alt="Express Delivery">Express Delivery</div>
                    <div class="marquee_list"><img class="top_scroll_icon" src="{{ asset('assets/images/all_orders.webp') }}" alt="10% off on all orders">10% off on all orders</div>
                    <div class="marquee_list"><img class="top_scroll_icon" src="{{ asset('assets/images/premium_flowers.webp') }}" alt="Premium Flowers and Gifts">Premium Flowers and Gifts</div>

                    <!-- duplicate set (exact same elements) -->
                    <div class="marquee_list"><img class="top_scroll_icon" src="{{ asset('assets/images/express-delivery.webp') }}" alt="Express Delivery">Express Delivery</div>
                    <div class="marquee_list"><img class="top_scroll_icon" src="{{ asset('assets/images/all_orders.webp') }}" alt="10% off on all orders">10% off on all orders</div>
                    <div class="marquee_list"><img class="top_scroll_icon" src="{{ asset('assets/images/premium_flowers.webp') }}" alt="Premium Flowers and Gifts">Premium Flowers and Gifts</div>
                </div>
            </div>
        </section> 
        <!-- <section class="top_scoll">
           <marquee behavior="scroll" direction="left" onmouseover="this.stop()" onmouseout="this.start()">
                <div class="marquee_list">
                    <img class="img-fluid top_scroll_icon" src="{{ asset('assets/images/express-delivery.webp') }}" alt="">Express Delivery
                </div>
                <div class="marquee_list">
                    <img class="img-fluid top_scroll_icon" src="{{ asset('assets/images/all_orders.webp') }}" alt="">10% off on all Diwali orders
                </div>
                <div class="marquee_list">
                    <img class="img-fluid top_scroll_icon" src="{{ asset('assets/images/premium_flowers.webp') }}" alt="">Premium Flowers and Gifts
                </div>
            </marquee>
        </section> -->
        <!-- Top header section ends  -->
        <section>
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="header_mainbox">
                        <div class="giftnow_hamburger_menu" data-bs-toggle="offcanvas" data-bs-target="#offcanvasExample" aria-controls="offcanvasExample">
                            <img src="{{ asset('assets/images/giftnow/giftnow_hamburger_menu.png') }}" alt="giftnow_hamburger_menu" class="img-fluid">
                        </div>
                        <div class="header_logobox">
                            <a href="{{ENV('APP_URL')}}">
                                <img src="{{ asset('assets/images/home/logo.webp') }}" alt="Header logo"
                                    class="img-fluid">
                            </a>
                        </div>
                        
                        <div class="header_login_box">
							
							<div class="top_icon header_searchbox" style="position: relative;">
                                <a onclick="search_box()" style="cursor: pointer;">
                                    <img src="{{ asset('assets/images/home/header-search.svg') }}" alt="Search button"
                                        class="img-fluid">
                                </a>
                                <form method="get" action="{{url('search')}}">
                                    <div class="search_box" id="search_box">
                                        <input type="text" name="search_text" placeholder="Search here..." class="search_text" value="{{str_replace('-', ' ', Request::get('search_text'))}}">
                                        @if(Request::get('category_id'))
                                        <input type="hidden" name="category_id" class="category_id" value="{{Request::get('category_id')}}" />
                                        @endif
                                        <input type="submit" value="Search" class="gobtn">
                                        <div class="search_close" onclick="search_box()">x</div>
                                    </div>
                                </form>
                            </div>
                                       
                            @if(session()->has('userdata'))
                            <!-- Wishlist Icon (Logged-in users only) -->
                            <div class="top_icon">
                                <a href="{{url('wishlist')}}">
                                    <img src="{{ asset('assets/images/home/header-wishlist.svg') }}" alt="Wishlist"
                                        class="img-fluid">
                                    <span id="wishlist_total_count" class="total_count">{{ $summary['wishlist_count'] ?? 0 }}</span>
                                </a>
                            </div>
                            @endif
                            
                            <!-- Cart Icon (All users) -->
                            <div class="top_icon">
                                <a onclick="addToCartOnly()">
                                    <img src="{{ asset('assets/images/home/header-cart.svg') }}" alt="Cart icon"
                                        class="img-fluid">
                                    <span id="cart_total_count" class="total_count">{{ $summary['cart_count'] ?? 0 }}</span>
                                </a>
                            </div>

                            

                            <div class="top_icon">
                                @if(session()->has('userdata'))
                                <!-- Profile Icon (Logged-in users) -->
                                <a href="{{url('userprofile')}}">
                                    <img src="{{ asset('assets/images/home/header-user.svg') }}" alt="Profile"
                                        class="img-fluid">
                                </a>
                                @else
                                <!-- Login Icon (Guest users) -->
                                <div class="hi_user_mainbox">
                                    <a href="{{ url('/login') }}">
                                        <img src="{{ asset('assets/images/home/header-log-in.svg') }}" alt="Login button"
                                            class="img-fluid">
                                    </a>
                                    <div class="hi_user_box">
                                        Hi Guest
                                    </div>
                                </div>
                                @endif
                            </div>

                            @if(session()->has('userdata'))
                            <!-- Logout Icon (Logged-in users only) -->
                            <div class="top_icon d-none">
                                <a href="{{ url('/logout') }}">
                                    <img src="{{ asset('assets/images/home/header-log-out.svg') }}" alt="Logout"
                                        class="img-fluid">
                                </a>
                            </div>
                            @endif
                            
                            

                            
                        </div>

                        <div class="header_menubox_main">
                            <div class="mobile_menu_heading" onclick="header_menu()">
                                <img src="{{ asset('assets/images/giftnow/giftnow_hamburger_menu.png') }}" class="img-fluid" alt="giftnow_hamburger_menu1">
                            </div>
                            <div class="header_menubox" id="header_menubox">
                                <div class="mobile_menu_close" onclick="header_menu()">x</div>
                                
                                <ul>
                                    <li><a href="{{ENV('APP_URL')}}product-list/luxury-blooms-5">Flowers</a></li>
                                    <li><a href="{{ENV('APP_URL')}}product-list/sweet-moments-8">Cakes</a></li>
                                    <li><a href="{{ENV('APP_URL')}}product-list/chocolates-7">Chocolates</a></li>
                                    <li><a href="{{ENV('APP_URL')}}product-list/plants-18">Plants</a></li>
                                    <li><a href="{{ENV('APP_URL')}}product-list/balloons-123">Balloons</a></li>
                                    <li><a href="{{ENV('APP_URL')}}product-list/perfect-pairings-77">Combos</a></li>
                                    <!--<li><a href="{{ENV('APP_URL')}}product-list/dry-fruits-17">Dry Fruits</a></li>-->
                                </ul>
                            </div>
                        </div>

                        
                    </div>
                </div>
            </div>
        </div>
        </section>
    </header>
    <!-- Header ends  -->
