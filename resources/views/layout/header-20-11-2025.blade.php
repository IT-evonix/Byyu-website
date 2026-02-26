<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="format-detection" content="telephone=no">
    <meta name="google-site-verification" content="W-ReOSL2ClWUpZW8_L5MQbJ7_bbjrQWi6EJiVqvF4oY" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description"
        content="{{ $data_arr['description'] ?? 'Find the perfect gift at byyu Online Gift Store! Enjoy seamless online flowers delivery in Dubai. Explore our exquisite collection today.' }}">
    <meta name="robots" content="index,follow">
    <link rel="canonical" href="{{ $data_arr['canonical'] ?? URL::current() }}" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
    <link href="{{ asset('assets/style.css') }}" rel="stylesheet" >
    <link rel="icon" type="image/png" sizes="16x16" href="{{ENV('APP_URL')}}assets/images/favicon.ico">
    <!-- Google tag (gtag.js) -->
    <!--<script async src="https://www.googletagmanager.com/gtag/js?id=G-GNNXG6LWWR"></script>-->
    <!--<script>-->
    <!--window.dataLayer = window.dataLayer || [];-->

    <!--function gtag() {-->
    <!--    dataLayer.push(arguments);-->
    <!--}-->
    <!--gtag('js', new Date());-->
    <!--gtag('config', 'G-GNNXG6LWWR');-->
    <!--</script>-->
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
    <meta property="og:url" content="{{ $data_arr['canonical'] ?? URL::current() }}">
    <meta property="og:description" content="{{ $data_arr['description'] ?? 'Find the perfect gift at byyu Online Gift Store! Enjoy seamless online flowers delivery in Dubai. Explore our exquisite collection today.' }}">
    <meta property="og:type" content="website">
    <meta property="og:image" content="{{ $data_arr['image'] ?? 'https://www.byyu.com/assets/logo/logo.png'}}">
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
        "url": "{{ $data_arr['canonical'] ?? \URL::current() }}",
        "potentialAction": {
            "@type": "SearchAction",
            "target": "{{ $data_arr['canonical'] ?? \URL::current() }}{search_term_string}",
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
                        <div class="giftnow_hamburger_menu" onclick="giftnow()">
                            <img src="{{ asset('assets/images/giftnow/giftnow_hamburger_menu.png') }}" alt="giftnow_hamburger_menu" class="img-fluid">
                        </div>
                        <div class="hamburger_gift_mainbox" id="hamburger_gift_mainbox">
                            <div class="cart_close" onclick="giftnow()">x</div>
                            <div class="hamburger_gift_inner">
                                <div class="row">
                                    <div class="col-lg-12 heading pb-2 mb-3" style="border-bottom: 1px solid #D9D9D9; font-family: Raleway-Medium; font-size:28px">For your Loved once</div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-12 mb-3"><div class="giftnow_heading2">Choose Recipient</div></div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-12 mb-3">
                                        <div class="giftnow_list">
                                            <input type="radio" name="gender_id" id="male1">
                                            <label class="gift_leftlist recipient_box" for="male">
                                                <img loading="lazy" src="{{ asset('assets/images/giftnow/male.png') }}" class="img-fluid" alt="Male">
                                                <span>Male</span>
                                            </label>
                                        </div>
                                        <div class="giftnow_list">
                                            <input type="radio" name="gender_id" id="female1">
                                            <label class="gift_leftlist recipient_box" for="female">
                                                <img loading="lazy" src="{{ asset('assets/images/giftnow/female.png') }}" class="img-fluid" alt="female">
                                                <span>Male</span>
                                            </label>
                                        </div>
                                        <div class="giftnow_list">
                                            <input type="radio" name="gender_id" id="other">
                                            <label class="gift_leftlist recipient_box" for="other">
                                                <img loading="lazy" src="{{ asset('assets/images/giftnow/other.png') }}" class="img-fluid" alt="other">
                                                <span>Male</span>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-12 mb-3"><div class="giftnow_heading2">Choose Relation</div></div>
                                </div>
                                <div class="row">
                                    <div class=" mb-3">
                                        <div class="giftnow_list">
                                            <input type="radio" name="relation" id="father">
                                            <label class="gift_leftlist recipient_box" for="father">
                                                <img loading="lazy" src="{{ asset('assets/images/giftnow/male.png') }}" class="img-fluid" alt="Male">
                                                <span>Father</span>
                                            </label>
                                        </div>
                                        <div class="giftnow_list">
                                            <input type="radio" name="relation" id="son">
                                            <label class="gift_leftlist recipient_box" for="son">
                                                <img loading="lazy" src="{{ asset('assets/images/giftnow/female.png') }}" class="img-fluid" alt="female">
                                                <span>Son</span>
                                            </label>
                                        </div>
                                        <div class="giftnow_list">
                                            <input type="radio" name="relation" id="husband">
                                            <label class="gift_leftlist recipient_box" for="husband">
                                                <img loading="lazy" src="{{ asset('assets/images/giftnow/other.png') }}" class="img-fluid" alt="other">
                                                <span>Husband</span>
                                            </label>
                                        </div>
                                        <div class="giftnow_list">
                                            <input type="radio" name="relation" id="father">
                                            <label class="gift_leftlist recipient_box" for="father">
                                                <img loading="lazy" src="{{ asset('assets/images/giftnow/male.png') }}" class="img-fluid" alt="Male">
                                                <span>Brother</span>
                                            </label>
                                        </div>
                                        <div class="giftnow_list">
                                            <input type="radio" name="relation" id="son">
                                            <label class="gift_leftlist recipient_box" for="son">
                                                <img loading="lazy" src="{{ asset('assets/images/giftnow/female.png') }}" class="img-fluid" alt="female">
                                                <span>Grandfather</span>
                                            </label>
                                        </div>
                                        <div class="giftnow_list">
                                            <input type="radio" name="relation" id="husband">
                                            <label class="gift_leftlist recipient_box" for="husband">
                                                <img loading="lazy" src="{{ asset('assets/images/giftnow/other.png') }}" class="img-fluid" alt="other">
                                                <span>Grandson</span>
                                            </label>
                                        </div>
                                        <div class="giftnow_list">
                                            <input type="radio" name="relation" id="father">
                                            <label class="gift_leftlist recipient_box" for="father">
                                                <img loading="lazy" src="{{ asset('assets/images/giftnow/male.png') }}" class="img-fluid" alt="Male">
                                                <span>Uncle</span>
                                            </label>
                                        </div>
                                        <div class="giftnow_list">
                                            <input type="radio" name="relation" id="son">
                                            <label class="gift_leftlist recipient_box" for="son">
                                                <img loading="lazy" src="{{ asset('assets/images/giftnow/female.png') }}" class="img-fluid" alt="female">
                                                <span>Nephew</span>
                                            </label>
                                        </div>
                                        <div class="giftnow_list">
                                            <input type="radio" name="relation" id="husband">
                                            <label class="gift_leftlist recipient_box" for="husband">
                                                <img loading="lazy" src="{{ asset('assets/images/giftnow/other.png') }}" class="img-fluid" alt="other">
                                                <span>Cousins</span>
                                            </label>
                                        </div>
                                        <div class="giftnow_list">
                                            <input type="radio" name="relation" id="father">
                                            <label class="gift_leftlist recipient_box" for="father">
                                                <img loading="lazy" src="{{ asset('assets/images/giftnow/male.png') }}" class="img-fluid" alt="Male">
                                                <span>Others</span>
                                            </label>
                                        </div>
                                        <div class="giftnow_list">
                                            <input type="radio" name="relation" id="son">
                                            <label class="gift_leftlist recipient_box" for="son">
                                                <img loading="lazy" src="{{ asset('assets/images/giftnow/female.png') }}" class="img-fluid" alt="female">
                                                <span>Brother In Law</span>
                                            </label>
                                        </div>
                                        <div class="giftnow_list">
                                            <input type="radio" name="relation" id="husband">
                                            <label class="gift_leftlist recipient_box" for="husband">
                                                <img loading="lazy" src="{{ asset('assets/images/giftnow/other.png') }}" class="img-fluid" alt="other">
                                                <span>Self</span>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-3 mb-3"><div class="giftnow_heading2">Choose Age</div></div>
                                    <div class="col-lg-9 giftnow_yeardropdown">
                                        <select>
                                            <option>18 Year</option>
                                        </select>
                                        <span>to</span>
                                        <select>
                                            <option>18 Year</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-12"></div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-12"></div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-12"></div>
                                </div>
                            </div>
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
                                <a href="{{ url('/login') }}">
                                    <img src="{{ asset('assets/images/home/header-log-in.svg') }}" alt="Login button"
                                        class="img-fluid">
                                </a>
                                @endif
                            </div>

                            @if(session()->has('userdata'))
                            <!-- Logout Icon (Logged-in users only) -->
                            <div class="top_icon">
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
                                    <li><a href="{{ENV('APP_URL')}}product-list/dry-fruits-17">Dry Fruits</a></li>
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
