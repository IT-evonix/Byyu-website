@include('layout.header')
<link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.3/css/intlTelInput.min.css" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/css/intlTelInput.css">
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/intlTelInput.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js"></script>
<script src="https://apis.google.com/js/platform.js" async defer></script>


<main class="middle_box width100 wishlist_mainbox">
    <section class="mt-5 mb-5" id="top" style="min-height: 400px;">
        <div class="container" style="position: relative;">
            <div class="row">
                <div class="col-12">
                    <h2 class="heading">Wishlist</h2>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-12">


                    <div class="product_listing_mainbox">
                        <!-- <p class="alert alert-info alert-message d-none"></p> -->

                        @if(!empty($wishListItems))
                        @foreach($wishListItems as $wishListItem)
                        <div class="about_product_listing my_about_product_listing">
                            <div class="home_product_list">
                                @php
                                $product_slug =
                                \Str::slug($wishListItem['product_name'],'+').'-'.$wishListItem['product_id'];
                                @endphp
                                <a href="{{url('product-details/'.$product_slug)}}" style="text-decoration: none;">
                                    <div class="product_listing_image_box my_product_image_main_box">
                                        <img class="my_product_main_image" src="{{ENV('BUNNY_NET_URL')}}{{$wishListItem['product_image']}}?width=500&height=500"
                                            class="img-fluid" />
                                        <img class="my_product_hover_image" src="{{ENV('BUNNY_NET_URL')}}{{$wishListItem['product_image']}}?width=500&height=500"
                                            class="img-fluid" />    
                                    </div>
                                    <div class="product_listing_content_cox">
                                        <h3 class="products_heading">{{$wishListItem['product_name']}}</h3>
                                        <div class="product_price_box">AED {{$wishListItem['price']}}</div>
                                        <div class="product_listing_whishlist_box"
                                            data-product-id="{{$wishListItem['varient_id']}}">
                                            <a style="opacity: 1;background-color: #e9dcb7;padding: 7px 7px 15px 15px;">
                                                <img src="assets/images/home/wishlist-icon.svg" alt="wishliated"
                                                    style="max-width:20px">
                                            </a>
                                        </div>
                                    </div>
                                </a>
                            </div>
                            <div class="product_wishlist" data-product-id="{{$wishListItem['varient_id']}}">
                                <a>
                                    <img src="{{ asset('assets/images/home/wishlist-icon.svg') }}" alt="wishliated">
                                </a>
                            </div>
                            <!-- <div class="product_listing_whishlist_box new_wishlist_page"
                                data-product-id="{{$wishListItem['varient_id']}}">
                                <div>
                                    <img src="{{ asset('assets/images/home/wishlist-icon.svg') }}" alt="Wishlist icon"
                                        class="img-fluid" loading="lazy">
                                </div>
                            </div> -->
                        </div>
                        @endforeach
                        @else
                        <div class="col-lg-12" style="background-color: #fff;">
                            <p class="alert alert-info alert-message d-none"></p>
                            <div class="row">
                                <div class="col-lg-12 text_18_black mb-1 home_product_name">No Products Found</div>
                            </div>
                        </div>
                        @endif

                    </div>

                </div>
            </div>
        </div>
    </section>
</main>


@include('layout.footer')