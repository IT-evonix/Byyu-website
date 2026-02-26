@php
$productDetail = isset($product['detail']) ? $product['detail'] : null;
// Get product image - ensure it's an absolute URL
if (!empty($productDetail['product_image'])) {
    $productImage = ENV('BUNNY_NET_URL') . $productDetail['product_image'];
} elseif (!empty($productDetail['images'][0]['image'])) {
    $productImage = ENV('BUNNY_NET_URL') . $productDetail['images'][0]['image'];
} else {
    $productImage = url(asset('assets/images/product-placeholder.png'));
}
// Ensure image URL is absolute
if (!empty($productImage) && !preg_match('/^https?:\/\//', $productImage)) {
    $productImage = url($productImage);
}
$productName = $productDetail['product_name'] ?? 'Product';
$productDescription = !empty($productDetail['description']) ? strip_tags($productDetail['description']) : ($productDetail['product_name'] ?? 'Check out this amazing product');
$productPrice = $productDetail['price'] ?? '0';
$currentUrl = url(\URL::current());
$siteName = config('app.name', 'BYYU');

// Set $data_arr for header meta tags
$data_arr = [
    'title' => $productName . ' - ' . $siteName,
    'description' => Str::limit($productDescription, 160),
    'image' => $productImage,
    'canonical' => $currentUrl,
    'type' => 'product' // Override default 'website' type
];
@endphp
@include('layout.header')
@push('meta')
{{-- Additional Open Graph Meta Tags for Product --}}
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="product:price:amount" content="{{ $productPrice }}">
<meta property="product:price:currency" content="AED">
{{-- Twitter Card Meta Tags --}}
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $productName }} - {{ $siteName }}">
<meta name="twitter:description" content="{{ Str::limit($productDescription, 160) }}">
<meta name="twitter:image" content="{{ $productImage }}">
@endpush
{{-- ✅ Node.js API URL for time slot fetching --}}
<script>
var node_app_url = "https://node.byyu.com/api/";
console.log('Node App URL:', node_app_url);
</script>
<link href="{{ENV('APP_URL')}}assets/xzoom.css" rel="stylesheet" type="text/css" />
<style type="text/css">
/* Share Modal Styles */
.share-modal-overlay {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.5);
    z-index: 9999;
    align-items: center;
    justify-content: center;
    backdrop-filter: blur(4px);
}

.share-modal-overlay.show {
    display: flex;
}

.share-modal-content {
    background-color: #fff;
    border-radius: 12px;
    width: 90%;
    max-width: 500px;
    max-height: 90vh;
    overflow-y: auto;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
    animation: slideUp 0.3s ease-out;
}

@keyframes slideUp {
    from {
        transform: translateY(50px);
        opacity: 0;
    }
    to {
        transform: translateY(0);
        opacity: 1;
    }
}

.share-modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 20px 24px;
    border-bottom: 1px solid #e5e5e5;
}

.share-modal-title {
    font-size: 18px;
    font-weight: 600;
    color: #333;
    display: flex;
    align-items: center;
}

.share-modal-close {
    background: none;
    border: none;
    font-size: 20px;
    color: #666;
    cursor: pointer;
    padding: 5px;
    width: 32px;
    height: 32px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    transition: all 0.2s;
}

.share-modal-close:hover {
    background-color: #f0f0f0;
    color: #333;
}

.share-product-preview {
    display: flex;
    padding: 20px 24px;
    border-bottom: 1px solid #e5e5e5;
    gap: 16px;
}

.share-product-image {
    width: 80px;
    height: 80px;
    border-radius: 8px;
    overflow: hidden;
    flex-shrink: 0;
    background-color: #f5f5f5;
}

.share-product-info {
    flex: 1;
    min-width: 0;
}

.share-product-title {
    font-size: 14px;
    font-weight: 500;
    color: #333;
    margin-bottom: 8px;
    line-height: 1.4;
    word-break: break-word;
}

.share-product-url {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 12px;
    color: #666;
}

#share-product-url-text {
    flex: 1;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.copy-link-btn {
    background: none;
    border: 1px solid #ddd;
    border-radius: 4px;
    padding: 6px 10px;
    cursor: pointer;
    color: #666;
    font-size: 14px;
    transition: all 0.2s;
    flex-shrink: 0;
}

.copy-link-btn:hover {
    background-color: #f5f5f5;
    border-color: #999;
    color: #333;
}

.share-using-section {
    padding: 20px 24px;
}

.share-using-title {
    font-size: 14px;
    font-weight: 600;
    color: #666;
    margin-bottom: 16px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.share-apps-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 16px;
}

.share-app-item {
    display: flex;
    flex-direction: column;
    align-items: center;
    text-decoration: none;
    color: #333;
    padding: 12px;
    border-radius: 8px;
    transition: all 0.2s;
}

.share-app-item:hover {
    background-color: #f5f5f5;
    transform: translateY(-2px);
}

.share-app-icon {
    width: 48px;
    height: 48px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 8px;
}

.share-app-name {
    font-size: 12px;
    text-align: center;
    color: #333;
    word-break: break-word;
}

.copy-link-message {
    margin: 16px 24px;
    padding: 12px;
    background-color: #d4edda;
    color: #155724;
    border-radius: 6px;
    font-size: 14px;
    text-align: center;
    border: 1px solid #c3e6cb;
}

.copy-link-message i {
    margin-right: 6px;
}

/*.new_product_details_share {*/
/*    position: absolute;*/
/*    top: 0;*/
/*    right: 70px;*/
/*    z-index: 10;*/
/*    width: 50px;*/
/*    height: 50px;*/
/*    display: flex;*/
/*    justify-content: center;*/
/*    align-items: center;*/
/*    cursor: pointer;*/
/*    transition: transform 0.2s ease;*/
/*}*/

.new_product_details_share:hover {
    transform: scale(1.1);
}

.new_product_details_share div {
    display: flex;
    align-items: center;
    justify-content: center;
}


/* Zoom Controls Styles - Mobile Only */
.product-zoom-controls {
    position: absolute;
    top: 320px;
    right: unset;
    right: 6px;
    z-index: 10;
    display:none;
    flex-direction: column;
    gap: 8px;
}

.zoom-btn {
width: 28px;
  height: 28px;
  display: flex;
  justify-content: center;
  align-items: center;
  cursor: pointer;
  transition: all 0.2s ease;
}

.zoom-btn:hover {
    transform: scale(1.05);
    background-color: rgba(255, 255, 255, 1);
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
}

.zoom-btn:active {
    transform: scale(0.95);
}

.zoom-btn svg {
    width: 20px;
    height: 20px;
    stroke: #8b4a26;
    fill: none;
    stroke-width: 2;
    stroke-linecap: round;
    stroke-linejoin: round;
}

/* Product Image Zoom Styles */
#xzoom-default {
    transition: transform 0.3s ease;
    transform-origin: center center;
}

.product_details_imagebox {
    position: relative;
    overflow: hidden;
    touch-action: pan-x pan-y;
}

.product_details_imagebox.zoomed {
    overflow: auto;
    -webkit-overflow-scrolling: touch;
    cursor: grab;
}

.product_details_imagebox.zoomed:active {
    cursor: grabbing;
}

#xzoom-default {
    will-change: transform;
    backface-visibility: hidden;
}

/* Image Zoom Modal Styles */
.image-zoom-modal {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.95);
    z-index: 10000;
    overflow: hidden;
    touch-action: none;
}

.image-zoom-modal.active {
    display: flex;
    align-items: center;
    justify-content: center;
}

.zoom-modal-content {
    position: relative;
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    padding: 80px 0 40px 0;
    box-sizing: border-box;
}

.zoom-modal-image {
    max-width: 100%;
    max-height: 100%;
    width: auto;
    height: auto;
    object-fit: contain;
    object-position: center;
    user-select: none;
    -webkit-user-drag: none;
    touch-action: none;
    transform-origin: center center;
    transition: transform 0.1s ease-out;
    display: block;
    margin: auto;
}

.zoom-modal-close {
    position: absolute;
    top: 20px;
    right: 20px;
    width: 44px;
    height: 44px;
    background-color: rgba(255, 255, 255, 0.9);
    border: none;
    border-radius: 50%;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 10001;
    transition: all 0.2s ease;
}

.zoom-modal-close:hover {
    background-color: rgba(255, 255, 255, 1);
    transform: scale(1.1);
}

.zoom-modal-close svg {
    width: 24px;
    height: 24px;
    stroke: #8b4a26;
    stroke-width: 2;
}



@media (max-width: 480px) {
    
    
    .zoom-btn svg {
        width: 18px;
        height: 18px;
    }
    
}

@media (max-width: 640px) {
    .share-apps-grid {
        grid-template-columns: repeat(3, 1fr);
        gap: 12px;
    }
    .product-zoom-controls{
        display:block;
    }
    
    .share-modal-content {
        width: 95%;
        max-height: 85vh;
    }
    
    .share-product-preview {
        flex-direction: column;
    }
    
    .share-product-image {
        width: 100%;
        height: 200px;
    }
    	
}
</style>
<!-- CSS -->
<!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.1/dist/css/bootstrap.min.css" rel="stylesheet"> -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" />
<!-- jQuery -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
@php
$productDetail = isset($product['detail']) ? $product['detail'] : null;
@endphp
<main class="new_product_detail_main new_product_details_page_mainbox">
    <div class="middle_box width100">
        @if($productDetail!=null)
        <section class="product_details_mainbox">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <nav class="breadcrumb-wrapper product_details__bredcrum_box">
							<a href="{{route('home')}}">Home</a>
							<span class="separator">›</span>

							<a href="{{ url('product-list/' . Str::slug($product['detail']['cat_title']) . '-' . $product['parent_id']) }}">

								{{ $product['detail']['cat_title'] }}
							</a>
							<span class="separator">›</span>

							<span class="current">
								{{ $productDetail['product_name'] ?? '' }}
							</span>
						</nav>
						
						<!-- H1 Heading for SEO -->
                        <h1 class="sr-only" style="position: absolute; width: 1px; height: 1px; padding: 0; margin: -1px; overflow: hidden; clip: rect(0, 0, 0, 0); white-space: nowrap; border-width: 0;">{{ $productDetail['product_name'] ?? 'Product' }} - Byyu</h1>
                        <div class="new_product_details_mainbox">
                            
                            <div class="product-details-leftbox">
                                <div class="col-lg-12">
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <div class="row">
                                                <div class="col-lg-12 " style="position: relative;">
                                                    <!-- <p class="alert alert-info alert-message d-none"></p> -->
                                                    <div class="product-details-leftbox">
                                                        <div id="slideshow-items-container"
                                                            class="product_details_imagebox mb-4">
                                                            @if(!empty($productDetail['images'][0]['image']))
                                                            <img class="xzoom" id="xzoom-default"
                                                                src="{{ ENV('BUNNY_NET_URL') }}{{ $productDetail['images'][0]['image'] }}"
                                                                alt="{{ $productDetail['product_name'] ?? '' }}"
                                                                xoriginal="{{ ENV('BUNNY_NET_URL') }}{{ $productDetail['images'][0]['image'] }}" />
                                                            @else
                                                            <img class="xzoom" id="xzoom-default"
                                                                src="/path/to/default.jpg" alt="No Image Available" />
                                                            @endif
                                                            <div class="product_wishlist new_product_details_wishlist"
                                                                data-product-id="{{$productDetail['varient_id']}}">
                                                                    @if($productDetail['isFavourite'] == "true")
                                                                    <div><img
                                                                            src="{{ asset('assets/images/home/wishlist-icon.svg') }}"
                                                                            alt="wishliated"></div>
                                                                    @endif
                                                                    @if($productDetail['isFavourite'] == "false")
                                                                    <div><img
                                                                            src="{{ asset('assets/images/home/wishlist-icon-without.svg') }}"
                                                                            alt="wishliated"></div>
                                                                    @endif
                                                            </div>
                                                              <div class="product_share_icon new_product_details_share" onclick="openShareModal()">
                                                                <div>
                                                                <svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" width="24" height="24" x="0" y="0" viewBox="0 0 60 60" style="enable-background:new 0 0 512 512" xml:space="preserve" class=""><g><path d="M15 20a10 10 0 1 0 7.722 16.346l13.45 8.967a10.006 10.006 0 1 0 1.11-1.664L23.83 34.682a9.953 9.953 0 0 0 0-9.364l13.452-8.967a10.026 10.026 0 1 0-1.11-1.664l-13.45 8.967A9.984 9.984 0 0 0 15 20zm30 22a8 8 0 1 1-8 8 8.009 8.009 0 0 1 8-8zm0-40a8 8 0 1 1-8 8 8.009 8.009 0 0 1 8-8zM15 38a8 8 0 1 1 8-8 8.009 8.009 0 0 1-8 8z" fill="#8b4a26" opacity="1" data-original="#000000"></path></g></svg>
                                                                </div>
                                                            </div>
                                                            
                                                              <div class="product-zoom-controls">
                                                                <button class="zoom-btn" onclick="openImageZoom()" title="Zoom Image">
                                                                    <!--<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">-->
                                                                    <!--    <path d="M8 3H5a2 2 0 0 0-2 2v3m18 0V5a2 2 0 0 0-2-2h-3m0 18h3a2 2 0 0 0 2-2v-3M3 16v3a2 2 0 0 0 2 2h3"></path>-->
                                                                    <!--</svg>-->
                                                                    <img src="{{ENV('APP_URL')}}assets/images/zoom_icon.png" alt="">
                                                                </button>
                                                            </div>
                                                            
                                                            <!-- Image Zoom Modal -->
                                                            <div class="image-zoom-modal" id="imageZoomModal">
                                                                <div class="zoom-modal-content">
                                                                    <img class="zoom-modal-image" id="zoomModalImage" src="" alt="Zoomed Product Image">
                                                                    <button class="zoom-modal-close" onclick="closeImageZoom()">
                                                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                            <line x1="18" y1="6" x2="6" y2="18"></line>
                                                                            <line x1="6" y1="6" x2="18" y2="18"></line>
                                                                        </svg>
                                                                    </button>
                                                                </div>
                                                            </div>
                                                            
                                                            <?php
                                                            $price = $productDetail['price'];
                                                            $mrp = $productDetail['mrp'];
                                                            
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
                                                            <div class="product_listing_offer_box product_listing_offer_box_product_details" style="<?php echo $style?>">
                                                            <div class="product_listing_offer_content">{{$discount}}%</div>
                                                            <div class="product_listing_offer_off">OFF</div>
                                                            </div>
                                                            @endif
                                                            
                                                        </div>
                                                        <div class="slideshow-items-list">
                                                            <div class="row">
                                                                <div class="col-lg-12">
                                                                    <div class="thumbnail_images_list">
                                                                        <div class="xzoom-thumbs">
                                                                            @if(!empty($productDetail['images']))
                                                                            @foreach($productDetail['images'] as $image)
                                                                            <a
                                                                                href="{{ENV('BUNNY_NET_URL')}}{{$image['image']}}?width=800&height=800">
                                                                                <img class="xzoom-gallery" width="80"
                                                                                    src="{{ENV('BUNNY_NET_URL')}}{{$image['image']}}?width=200&height=200"
                                                                                    xpreview="{{ENV('BUNNY_NET_URL')}}{{$image['image']}}?width=500&height=500"
                                                                                    alt="{{$productDetail['product_name']}}">
                                                                            </a>
                                                                            @endforeach
                                                                            @endif
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-12" style="display: none;">
                                            <div class="row">
                                                <div class="product_img_gallerybox"
                                                    style="max-width: 95%; margin: 0 auto; overflow: hidden;">
                                                    <div id="sync1" class="owl-carousel_img_gallery">
                                                        @if(!empty($productDetail['images']))
                                                        @foreach($productDetail['images'] as $image)
                                                        <div class="item">
                                                            <!-- <img class="xzoom" id="xzoom-default"  src="{{ENV('BUNNY_NET_URL')}}{{$productDetail['images'][0]['image']}}?width=800&height=800" alt="{{$productDetail['product_name']}}" xoriginal="{{ENV('BUNNY_NET_URL')}}{{$productDetail['images'][0]['image']}}?width=800&height=800" /> -->
                                                            <img class="xzoom" id="xzoom-default"
                                                                src="{{ENV('BUNNY_NET_URL')}}{{$image['image']}}?width=800&height=800"
                                                                alt="{{$productDetail['product_name']}}"
                                                                xoriginal="{{ENV('BUNNY_NET_URL')}}{{$productDetail['images'][0]['image']}}?width=800&height=800" />
                                                        </div>
                                                        @endforeach
                                                        @endif
                                                    </div>
                                                    <div id="sync2" class="owl-carousel_img_gallery">
                                                        @if(!empty($productDetail['images']))
                                                        @foreach($productDetail['images'] as $image)
                                                        <div class="item">
                                                            <a
                                                                href="{{ENV('BUNNY_NET_URL')}}{{$image['image']}}?width=800&height=800">
                                                                <img class="xzoom-gallery" width="80"
                                                                    src="{{ENV('BUNNY_NET_URL')}}{{$image['image']}}?width=200&height=200"
                                                                    xpreview="{{ENV('BUNNY_NET_URL')}}{{$image['image']}}?width=500&height=500"
                                                                    alt="{{$productDetail['product_name']}}">
                                                            </a>
                                                        </div>
                                                        @endforeach
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="new_product_details_rightbox">
                                <div class="col-lg-12 right-section">
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <div class="new_product_details_headingbox">
                                                <h2 class="heading">{{$productDetail['product_name'] ?? ''}}</h2>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    @if(!empty($productDetail['varients']) && count($productDetail['varients'])> 1)
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <div class="available_box">
                                                <div class="row">
                                                    <div class="col-lg-12 mb-4">
                                                        <div class="new_details_varient_wraper">
                                                            <div class="new_payment_list_headingbox">
                                                                <h3 class="subheading">Select variant</h3>
                                                            </div>
                                                            <div class="new_details_varient_list">
                                                                @if(!empty($productDetail['varients']))
                                                                @foreach($productDetail['varients'] as $key=>$varient)
                                                                @php
                                                                $varient_slug =
                                                                \Str::slug($productDetail['product_name'],'+').'-'.$varient['varient_id'];
                                                                @endphp
                                                                <div class="select_varient_list"
                                                                    data-is-favourite="{{$varient['isFavourite']}}">
                                                                    <input type="radio" name="varient22"
                                                                        class="varients_dd"
                                                                        value="{{$varient['varient_id']}}"
                                                                        id="varient{{$varient['varient_id']}}">
                                                                    <label for="varient{{$varient['varient_id']}}">
                                                                        <div class="varient_img"><img
                                                                                src="{{ENV('BUNNY_NET_URL')}}{{$productDetail['images'][0]['image']}}?width=800&height=800"
                                                                                  class="img-fluid" alt="{{$productDetail['product_name'] ?? 'Product variant'}}"></div>>-->
                                                                        <div class="varient_rightbox">
                                                                            <div class="varient_text">
                                                                                {{$varient['quantity']}}
                                                                                {{$varient['unit']}}</div>
                                                                            <div class="varient_price">AED
                                                                                {{$varient['price'] ?? '0'}}
                                                                                <input type="hidden" name="varient_price_{{$varient['varient_id']}}" value="{{$varient['price']}}" id="varient_price_{{$varient['varient_id']}}">
                                                                            </div>
                                                                        </div>
                                                                    </label>
                                                                </div>
                                                                @endforeach
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        @endif
                                            <?php 
                                        $varient=explode(',',$productDetail['varient']);
                                        if((!empty($productDetail['flavour']) && count($productDetail['flavour']) > 0) || ($productDetail['varient'] != NULL && $productDetail['varient'] != ' ') ) {  
                                        ?>
                                            <div class="row mb-4">
                                                <div class="col-lg-12">
                                                    <div class="available_box">
                                                        <?php if(count($varient) == 2 && ($productDetail['varient'] != NULL && $productDetail['varient'] != ' ')) {  ?>
                                                        <div class="egg_box">
                                                            <div class="flavour_heading">Choose Type:</div>
                                                            <div class="details_nonveg">
                                                                <input type="radio" id="withegg" value="egg"
                                                                    name="egg_eggless">
                                                                <label for="withegg">
                                                                    <img src="{{ENV('APP_URL')}}assets/images/withegg_icon.png"
                                                                        alt="">
                                                                    With Egg
                                                                    <!-- <span><img
                                                                            src="{{ENV('APP_URL')}}assets/images/egg_tick.png"
                                                                            alt="" class="img-fluid"></span> -->
                                                                </label>
                                                            </div>
                                                            <div class="details_veg">
                                                                <input type="radio" id="eggless" value="eggless"
                                                                    name="egg_eggless">
                                                                <label for="eggless">
                                                                    <img src="{{ENV('APP_URL')}}assets/images/eggless_icon.png"
                                                                        alt="">
                                                                    Eggless
                                                                    <!-- <span><img
                                                                            src="{{ENV('APP_URL')}}assets/images/egg_tick.png"
                                                                            alt="" class="img-fluid"></span> -->
                                                                </label>
                                                            </div>
                                                        </div>
                                                        <?php } ?>
                                                        <?php if(count($varient) == 1 && ($productDetail['varient'] != NULL && $productDetail['varient'] != ' ')) {  ?>
                                                        <div class="egg_box">
                                                            <div class="flavour_heading">Choose Type:</div>
                                                            @if($productDetail['varient'] == 'egg')
                                                            <div class="details_nonveg">
                                                                <input type="radio" id="withegg" value="egg"
                                                                    name="egg_eggless">
                                                                <label for="withegg">
                                                                    <img src="{{ENV('APP_URL')}}assets/images/withegg_icon.png"
                                                                        alt="">
                                                                    With Egg
                                                                    <!--<span><img-->
                                                                    <!--        src="{{ENV('APP_URL')}}assets/images/egg_tick.png"-->
                                                                    <!--        alt="" class="img-fluid"></span>-->
                                                                </label>
                                                            </div>
                                                            @endif
                                                            @if($productDetail['varient'] == 'eggless')
                                                            <div class="details_veg">
                                                                <input type="radio" id="eggless" value="eggless"
                                                                    name="egg_eggless">
                                                                <label for="eggless">
                                                                    <img src="{{ENV('APP_URL')}}assets/images/eggless_icon.png"
                                                                        alt="">
                                                                    Eggless
                                                                    <!--<span><img-->
                                                                    <!--        src="{{ENV('APP_URL')}}assets/images/egg_tick.png"-->
                                                                    <!--        alt="" class="img-fluid"></span>-->
                                                                </label>
                                                            </div>
                                                            @endif
                                                        </div>
                                                        <?php } ?>
                                                        <?php if(count($productDetail['flavour']) > 0) {  ?>
                                                        <div class="flavour_box">
                                                            <div class="flavour_heading">
                                                                {{$productDetail['flavour_name']}}:
                                                            </div>
                                                            <!--<select class="form-select" name="flavour">-->
                                                            <!--    <option>Select {{$productDetail['flavour_name']}}-->
                                                            <!--    </option>-->
                                                            <!--    @foreach($productDetail['flavour'] as $flavour)-->
                                                            <!--    <option value="{{$flavour['name']}}">-->
                                                            <!--        {{$flavour['name']}}-->
                                                            <!--    </option>-->
                                                            <!--    @endforeach-->
                                                            <!--</select>-->
                                                             <select class="form-select" name="flavour">
                                                                @if(count($productDetail['flavour']) > 1)
                                                                <option value="">Select {{$productDetail['flavour_name']}}
                                                                </option>
                                                                @endif
                                                                @foreach($productDetail['flavour'] as $flavour)
                                                                <option value="{{$flavour['name']}}" {{ count($productDetail['flavour']) == 1 ? 'selected' : '' }}>
                                                                    {{$flavour['name']}}
                                                                </option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                        <?php } ?>
                                                    </div>
                                                </div>
                                            </div>
                                            <?php } ?>
                                            @if(!empty($productDetail['varients']) && count($productDetail['varients'])>
                                            1)
                                            <!-- <div class="row" id="top">
                                            <div class="col-lg-12 mb-4">
                                            <div class="available_box"
                                            style="background-color: #f9f8ee; padding: 20px 30px 20px 30px; position: relative;">
                                            <div class="row">
                                                <div class="col-lg-12 text_25_black mb-2">Select Variant:</div>
                                            </div>
                                            <div class="row ">
                                                <div class="col-lg-12">        
                                                    <div class="delivery_box">
                                                        <input type="radio" id="nextday" name="delivery"> -->
                                            <!--   <label for="nextday">
                                                    <div class="whitebox_main">
                                                        <div class="row">
                                                            <div class="col-lg-12" style="position: relative;"> -->
                                            <?php //print_r($productDetail['varients']); ?>
                                            @if(!empty($productDetail['varients']))
                                            <!--  <select name="varients_dd" class="varients_dd">
                                                                    <option value="" disabled>Select Variant</option> -->
                                            @foreach($productDetail['varients'] as $key=>$varient)
                                            @php
                                            $varient_slug =
                                            \Str::slug($productDetail['product_name'],'+').'-'.$varient['varient_id'];
                                            @endphp
                                            <!-- <option value="{{$varient['varient_id']}}" data-slug="{{url('product-details') .'/'.$varient_slug}}" @if($key==0) selected @endif>{{$varient['quantity']}} {{$varient['unit']}}</option> -->
                                            @endforeach
                                            <!-- </select> -->
                                            @endif
                                            <!-- </div> -->
                                            <!-- </div> -->
                                            <!-- </div> -->
                                            <!-- </label> -->
                                            <!-- </div> -->
                                            <!-- </div> -->
                                            <!-- </div> -->
                                            <!-- </div> -->
                                            <!-- </div> -->
                                            <!-- </div>   -->
                                            @endif
                                            <!--<form method="post" action="{{url('add-to-cart')}}">-->
                                            <input type="hidden" name="_token" value="{{csrf_token()}}" />
                                            <input type="hidden" name="product_id" class="product_id"
                                                value="{{$productDetail['varient_id'] ?? ''}}">
                                            <input type="hidden" name="product_delivery_type"
                                                class="product_delivery_type"
                                                value="{{$productDetail['delivery'] ?? ''}}">
                                            <input type="hidden" name="delivery_date" class="delivery_date" value="">
                                            <input type="hidden" name="delivery_time" class="delivery_time" value="">
                                            <input type="hidden" name="quantity" id="quantity" value="1">
                                            <input type="hidden" name="currentpage" value="{{\URL::current()}}">
                                            {{-- ✅ NEW: Required fields for popup modal --}}
                                            <input type="hidden" name="product_name"
                                                value="{{$productDetail['product_name'] ?? ''}}">
                                            <input type="hidden" name="product_price"
                                                value="{{$productDetail['price'] ?? 0}}">
                                            <input type="hidden" name="product_image"
                                                value="{{!empty($productDetail['product_image']) ? ENV('BUNNY_NET_URL') . $productDetail['product_image'] : ''}}">
                                            <input type="hidden" name="current_page" value="{{\URL::current()}}">
                                            <div class="product_details_addtocartfix_mobile">
                                                <div class="row">
                                                    <div class="col-lg-12">
														<div class="my_product_details_price_mainbox">
                                                            <div class="details_price_box new_product_detail_price_firstbox">
                                                                    <!-- <div class="home_product_price">
                                                                        {{$productDetail['base_price'] ?? '0'}}
                                                                        <span>{{$productDetail['base_mrp'] ?? '0'}}</span>
                                                                        <div class="discount_text">{{$productDetail['discountper'] ?? ''}}% Off
                                                                        </div>
                                                                        <div class="currency_text">AED</div>
                                                                    </div> -->
                                                                @if(!empty($productDetail['varients']))
                                                                @foreach($productDetail['varients'] as $key=>$varient)
                                                                <div class="home_product_price @if($key != 0) d-none @endif"
                                                                    id="home_product_price_{{$varient['varient_id']}}">
                                                                    <div class="currency_text">AED {{$varient['price'] ?? '0'}}</div>
                                                                    @if($varient['discountper'] > 0)
                                                                    <!--<span>{{$varient['mrp'] ?? '0'}}</span>-->
                                                                    @endif
                                                                    <div class="discount_text">@if($varient['discountper'] >
                                                                        0){{$varient['discountper'] ?? ''}}% Off @endif
                                                                    </div>
                                                                </div>
                                                                @endforeach
                                                                @endif
                                                                
                                                            </div>
                                                            <div class="addcard_btn quantity_box new_addcard_btn d-none">
                                                                <button class="btn btn-theme-round btn-number btn-de-qty"
                                                                    type="button">-</button>
                                                                <span class="quantity">@if($productDetail['cart_qty'] >
                                                                    0){{$productDetail['cart_qty']}} @else 1 @endif</span>
                                                                <button class="btn btn-theme-round btn-number btn-in-qty"
                                                                    type="button">+</button>
                                                            </div>
                                                            <div class="new_product_detail_price_thirdbox">
                                                                <div class="earliest_text">
                                                                    <div>Earliest Delivery:</div>
                                                                    @if(!empty($productDetail['delivery']))
                                                                    @if($productDetail['delivery'] == 1)
                                                                    <span>Express</span>
                                                                    @elseif($productDetail['delivery'] == 2)
                                                                    <span>Today</span>
                                                                    @elseif($productDetail['delivery'] == 3)
                                                                    <span>Tomorrow</span>
                                                                    @endif
                                                                    @endif
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                                <div class="customize_message_box">
                                                <?php
                                                    //print_r($product['other_details']);
                                                    if(is_array($product['other_details']) && !empty($product['other_details']))
                                                    {
                                                        foreach($product['other_details'] as $detail)
                                                        {
                                                            if($detail['field_type']=='Text')
                                                            {
                                                                ?>
                                                                <div class="form_group">
                                                                    <input type="text" name="other_details" id="other_details_text" class="form-control other_details_text" placeholder="<?php echo $detail['field_value']?>"  maxlength="<?php echo $detail['character_limt']?>">
                                                                    <span class="customize_message_note">You can enter up to <?php echo $detail['character_limt']?> characters only.</span>
                                                                </div>
                                                                <?php
                                                            }
                                                        }
                                                            
                                                        
                                                    }
                                                ?>
                                            </div>
                                            <div class="product_detail_add_to_cart_box">
                                                <button type="button" class="addToCartBtn" onclick="addToCart('{{ $productDetail['varient_id'] }}', '{{ addslashes($productDetail['product_name']) }}', '{{ $productDetail['price'] }}', '{{ $productDetail['product_image'] }}','{{ $productDetail['delivery'] }}')">
                                                    <img src="{{ asset('assets/images/home/details-cart-icon.png') }}"
                                                        alt="Cart icon">
                                                    Add to Cart
                                                </button>
                                            </div>
  <div id="shareModal" class="share-modal-overlay" onclick="closeShareModal(event)">
                                                <div class="share-modal-content" onclick="event.stopPropagation()">
                                                    <div class="share-modal-header">
                                                        <div class="share-modal-title">
                                                            <i class="fas fa-share-alt" style="margin-right: 8px;"></i>
                                                            Share link
                                                        </div>
                                                        <button type="button" class="share-modal-close" onclick="closeShareModal()">
                                                            <i class="fas fa-times"></i>
                                                        </button>
                                                    </div>
                                                    
                                                    <div class="share-product-preview">
                                                        <div class="share-product-image">
                                                            <img src="{{ !empty($productDetail['product_image']) ? ENV('BUNNY_NET_URL') . $productDetail['product_image'] : asset('assets/images/product-placeholder.png') }}" alt="{{ $productDetail['product_name'] ?? 'Product' }}" style="width: 100%; height: 100%; object-fit: cover;">
                                                        </div>
                                                        <div class="share-product-info">
                                                            <div class="share-product-title">{{ $productDetail['product_name'] ?? 'Product' }} - {{ config('app.name') }}</div>
                                                            <div class="share-product-url">
                                                                <span id="share-product-url-text">{{ \URL::current() }}</span>
                                                                <button type="button" class="copy-link-btn" onclick="copyProductLink()" title="Copy Link">
                                                                    <i class="fas fa-copy"></i>
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="share-using-section">
                                                        <div class="share-using-title">Share using</div>
                                                        <div class="share-apps-grid">
                                                            <a href="https://wa.me/?text={{ urlencode($productDetail['product_name'] ?? 'Check out this product') }}%20{{ urlencode(\URL::current()) }}" target="_blank" class="share-app-item social-button">
                                                                <div class="share-app-icon" style="display: flex; align-items: center; justify-content: center;">
                                                                    <svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" width="24" height="24" x="0" y="0" viewBox="0 0 152 152" style="enable-background:new 0 0 512 512" xml:space="preserve" class=""><circle r="76" cx="76" cy="76" fill="#ffffff" shape="circle" transform="matrix(0.7,0,0,0.7,22.800000000000004,22.800000000000004)"></circle><g transform="matrix(1,0,0,1,0,0)"><g data-name="Layer 2"><g data-name="08.whatsapp"><path d="m97 55-.15-.15A29.51 29.51 0 0 0 49.7 89.08l1.3 2.56-2.43 11.78v.15l11.67-2.77 2.66 1.32a29.53 29.53 0 0 0 34-5.56A29.53 29.53 0 0 0 97 55zm-1.18 33c-1.43 2.25-3.7 5-6.53 5.69-5 1.21-12.61 0-22.14-8.81l-.12-.11c-8.29-7.74-10.49-14.19-10-19.3.29-2.9 2.71-5.52 4.75-7.24a2.71 2.71 0 0 1 4.25 1l3.07 7a2.7 2.7 0 0 1-.33 2.76l-1.56 2a2.65 2.65 0 0 0-.21 2.95 29 29 0 0 0 5.27 5.85 30.59 30.59 0 0 0 7.3 5.23 2.64 2.64 0 0 0 2.89-.61l1.79-1.81a2.72 2.72 0 0 1 2.75-.84l7.3 2.1a2.73 2.73 0 0 1 1.54 4.08z" fill="#8b4a26" opacity="1" data-original="#000000"></path><path d="M76 0a76 76 0 1 0 76 76A76 76 0 0 0 76 0zm37.67 76.89a37.71 37.71 0 0 1-54.46 32.55l-19 4.52a1.47 1.47 0 0 1-1.54-.6 1.44 1.44 0 0 1-.23-1.13l4-19.42a37.7 37.7 0 1 1 71.26-15.92z" fill="#8b4a26" opacity="1" data-original="#000000"></path></g></g></g></svg>
                                                                </div>
                                                                <div class="share-app-name">WhatsApp</div>
                                                            </a>
                                                            <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(\URL::current()) }}" target="_blank" class="share-app-item social-button">
                                                                <div class="share-app-icon" style="display: flex; align-items: center; justify-content: center;">
                                                                   <svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" width="24" height="24" x="0" y="0" viewBox="0 0 49.652 49.652" style="enable-background:new 0 0 512 512" xml:space="preserve"><circle r="24.826" cx="24.826" cy="24.826" fill="#ffffff" shape="circle" transform="matrix(0.7,0,0,0.7,7.447799491882325,7.447799491882325)"></circle><g transform="matrix(1,0,0,1,3.552713678800501e-15,3.552713678800501e-15)"><path d="M24.826 0C11.137 0 0 11.137 0 24.826c0 13.688 11.137 24.826 24.826 24.826 13.688 0 24.826-11.138 24.826-24.826C49.652 11.137 38.516 0 24.826 0zM31 25.7h-4.039v14.396h-5.985V25.7h-2.845v-5.088h2.845v-3.291c0-2.357 1.12-6.04 6.04-6.04l4.435.017v4.939h-3.219c-.524 0-1.269.262-1.269 1.386v2.99h4.56z" fill="#8b4a26" opacity="1" data-original="#000000"></path></g></svg>
                                                                </div>
                                                                <div class="share-app-name">Facebook</div>
                                                            </a>
                                                            <a href="https://twitter.com/intent/tweet?text={{ urlencode($productDetail['product_name'] ?? 'Check out this product') }}&url={{ urlencode(\URL::current()) }}" target="_blank" class="share-app-item social-button">
                                                                <div class="share-app-icon" style="display: flex; align-items: center; justify-content: center;">
                                                                   <svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" width="24" height="24" x="0" y="0" viewBox="0 0 1227 1227" style="enable-background:new 0 0 512 512" xml:space="preserve" class=""><g><path d="M613.5 0C274.685 0 0 274.685 0 613.5S274.685 1227 613.5 1227 1227 952.315 1227 613.5 952.315 0 613.5 0z" fill="#8b4a26" opacity="1" data-original="#000000"></path><path fill="#ffffff" d="m680.617 557.98 262.632-305.288h-62.235L652.97 517.77 470.833 252.692H260.759l275.427 400.844-275.427 320.142h62.239l240.82-279.931 192.35 279.931h210.074L680.601 557.98zM345.423 299.545h95.595l440.024 629.411h-95.595z" opacity="1" data-original="#ffffff"></path></g></svg>
                                                                </div>
                                                                <div class="share-app-name">Twitter</div>
                                                            </a>
                                                            <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode(\URL::current()) }}" target="_blank" class="share-app-item social-button">
                                                                <div class="share-app-icon" style="display: flex; align-items: center; justify-content: center;">
                                                                    <svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" width="24" height="24" x="0" y="0" viewBox="0 0 152 152" style="enable-background:new 0 0 512 512" xml:space="preserve"><circle r="76" cx="76" cy="76" fill="#ffffff" shape="circle" transform="matrix(0.7,0,0,0.7,22.800000000000004,22.800000000000004)"></circle><g transform="matrix(1,0,0,1,0,0)"><g data-name="Layer 2"><path d="M76 0a76 76 0 1 0 76 76A76 76 0 0 0 76 0zM53.9 116H37.32V62.59H53.9zm-8.3-60.7a9.65 9.65 0 1 1 9.61-9.7 9.68 9.68 0 0 1-9.61 9.7zM116 116H99.43V90c0-6.2-.12-14.15-8.62-14.15s-10 6.74-10 13.7V116H64.3V62.59h15.91v7.28h.23c2.21-4.2 7.62-8.63 15.69-8.63 16.78 0 19.87 11.06 19.87 25.42z" data-name="10.Linkedin" fill="#8b4a26" opacity="1" data-original="#000000"></path></g></g></svg>
                                                                </div>
                                                                <div class="share-app-name">LinkedIn</div>
                                                            </a>
                                                            <a href="https://mail.google.com/mail/?view=cm&fs=1&to=&su={{ urlencode($productDetail['product_name'] ?? 'Check out this product') }}&body={{ urlencode('Check out this product: ' . \URL::current()) }}" target="_blank" class="share-app-item social-button">
                                                                <div class="share-app-icon" style="display: flex; align-items: center; justify-content: center;">
                                                                   <svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" width="24" height="24" x="0" y="0" viewBox="0 0 512 512" style="enable-background:new 0 0 512 512" xml:space="preserve" class=""><circle r="256" cx="256" cy="256" fill="#ffffff" shape="circle" transform="matrix(0.7,0,0,0.7,76.80000000000001,76.80000000000001)"></circle><g transform="matrix(1,0,0,1,0,0)"><path fill-rule="evenodd" d="M256 0c141.385 0 256 114.615 256 256S397.385 512 256 512 0 397.385 0 256 114.615 0 256 0zm162.5 355.241V164.978l-95.137 95.131zm-304.676 3.876h284.358l-86.908-86.908-33.123 33.118a8.563 8.563 0 0 1-6.05 2.5h-32.2a8.553 8.553 0 0 1-6.051-2.5l-33.122-33.118-86.908 86.908zM93.5 164.972v190.274l95.137-95.137zm312.906-12.089H105.6l137.844 137.844h25.117z" fill="#8b4a26" opacity="1" data-original="#000000"></path></g></svg>
                                                                </div>
                                                                <div class="share-app-name">Gmail</div>
                                                            </a>
                                                            <a href="https://t.me/share/url?url={{ urlencode(\URL::current()) }}&text={{ urlencode($productDetail['product_name'] ?? 'Check out this product') }}" target="_blank" class="share-app-item social-button">
                                                                <div class="share-app-icon" style="display: flex; align-items: center; justify-content: center;">
                                                                    <svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" width="24" height="24" x="0" y="0" viewBox="0 0 512 512" style="enable-background:new 0 0 512 512" xml:space="preserve" class=""><g><linearGradient id="a" x1="-1980.761" x2="-1980.761" y1="6242.157" y2="6241.649" gradientTransform="matrix(1000 0 0 -1000 1981017 6242157)" gradientUnits="userSpaceOnUse"><stop stop-opacity="1" stop-color="#2aabee" offset="0"></stop><stop stop-opacity="1" stop-color="#8b4a26" offset="0"></stop></linearGradient><g fill-rule="evenodd" clip-rule="evenodd"><circle cx="256" cy="256" r="256" fill="url(#a)" opacity="1" data-original="url(#a)" class=""></circle><path fill="#ffffff" d="M115.88 253.298c74.629-32.515 124.394-53.951 149.293-64.307 71.094-29.57 85.867-34.707 95.495-34.877 2.118-.037 6.853.488 9.92 2.977 4.55 3.692 4.576 11.706 4.071 17.01-3.853 40.48-20.523 138.713-29.004 184.051-3.589 19.184-10.655 25.617-17.495 26.246-14.866 1.368-26.155-9.825-40.554-19.263-22.531-14.77-35.26-23.964-57.131-38.376-25.275-16.656-8.89-25.81 5.514-40.771 3.77-3.915 69.271-63.494 70.539-68.899.159-.676.306-3.196-1.191-4.526s-3.706-.876-5.3-.514c-2.26.513-38.254 24.304-107.982 71.372-10.217 7.016-19.471 10.434-27.762 10.255-9.141-.197-26.723-5.168-39.794-9.417-16.032-5.211-28.774-7.967-27.664-16.817.578-4.611 6.926-9.325 19.045-14.144z" opacity="1" data-original="#ffffff"></path></g></g></svg>
                                                                </div>
                                                                <div class="share-app-name">Telegram</div>
                                                            </a>
                                                            <a href="https://www.reddit.com/submit?url={{ urlencode(\URL::current()) }}&title={{ urlencode($productDetail['product_name'] ?? 'Check out this product') }}" target="_blank" class="share-app-item social-button">
                                                                <div class="share-app-icon" style="display: flex; align-items: center; justify-content: center;">
                                                                    <svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" width="24" height="24" x="0" y="0" viewBox="0 0 512 512" style="enable-background:new 0 0 512 512" xml:space="preserve" class=""><circle r="256" cx="256" cy="256" fill="#ffffff" shape="circle" transform="matrix(0.7,0,0,0.7,76.80000000000001,76.80000000000001)"></circle><g transform="matrix(1,0,0,1,0,0)"><path d="M309.605 343.348c-11.468 11.468-36.042 15.562-53.554 15.562-17.563 0-42.086-4.094-53.555-15.562a6.887 6.887 0 0 0-9.777 0 6.887 6.887 0 0 0 0 9.777c18.176 18.176 53.094 19.61 63.332 19.61s45.105-1.434 63.336-19.61a6.987 6.987 0 0 0 0-9.777 6.892 6.892 0 0 0-9.782 0zM224 282.676C224 267.98 212.02 256 197.324 256c-14.691 0-26.676 11.98-26.676 26.676 0 14.691 11.985 26.676 26.676 26.676 14.696 0 26.676-11.98 26.676-26.676zm0 0" fill="#8b4a26" opacity="1" data-original="#000000" class=""></path><path d="M256 0C114.637 0 0 114.637 0 256s114.637 256 256 256 256-114.637 256-256S397.363 0 256 0zm148.531 290.148c.563 3.688.871 7.426.871 11.215 0 57.446-66.867 103.989-149.351 103.989s-149.352-46.543-149.352-103.989c0-3.84.309-7.629.871-11.316-13.004-5.836-22.066-18.89-22.066-34.047 0-20.582 16.691-37.324 37.324-37.324 10.035 0 19.098 3.941 25.805 10.394 25.906-18.687 61.75-30.62 101.633-31.644 0-.512 18.636-89.293 18.636-89.293a6.57 6.57 0 0 1 2.868-4.196c1.484-.972 3.277-1.28 5.02-.921l62.054 13.207c4.351-8.805 13.308-14.899 23.804-14.899 14.747 0 26.676 11.93 26.676 26.676s-11.93 26.676-26.676 26.676c-14.285 0-25.855-11.266-26.52-25.395l-55.554-11.828-16.996 80.027c39.168 1.38 74.344 13.258 99.84 31.692 6.707-6.5 15.82-10.496 25.906-10.496 20.637 0 37.324 16.691 37.324 37.324 0 15.258-9.164 28.312-22.117 34.148zm0 0" fill="#8b4a26" opacity="1" data-original="#000000" class=""></path><path d="M314.676 256C299.98 256 288 267.98 288 282.676c0 14.691 11.98 26.676 26.676 26.676 14.691 0 26.676-11.985 26.676-26.676 0-14.696-11.98-26.676-26.676-26.676zm0 0" fill="#8b4a26" opacity="1" data-original="#000000" class=""></path></g></svg>
                                                                </div>
                                                                <div class="share-app-name">Reddit</div>
                                                            </a>
                                                            <a href="javascript:void(0);" onclick="copyProductLink()" class="share-app-item" style="cursor: pointer;">
                                                                <div class="share-app-icon" style="display: flex; align-items: center; justify-content: center;">
                                                                   <svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" width="24" height="24" x="0" y="0" viewBox="0 0 512 512" style="enable-background:new 0 0 512 512" xml:space="preserve" class=""><circle r="256" cx="256" cy="256" fill="#ffffff" shape="circle" transform="matrix(0.7,0,0,0.7,76.80000000000001,76.80000000000001)"></circle><g transform="matrix(1,0,0,1,0,0)"><path d="M256 0C114.841 0 0 114.841 0 256s114.841 256 256 256c141.158 0 255.999-114.841 255.999-256S397.158 0 256 0zm-16.59 341.334-23.264 23.264c-12.622 12.621-29.188 18.938-45.722 18.938-16.417.001-32.802-6.226-45.267-18.69-12.089-12.089-18.715-28.242-18.657-45.483.058-17.211 6.771-33.372 18.905-45.505l59.054-59.055c12.133-12.133 28.294-18.847 45.505-18.904l.223-.001c17.158 0 33.223 6.621 45.26 18.658 8.833 8.833 14.83 19.991 17.343 32.269 1.329 6.492-2.857 12.833-9.35 14.162-6.494 1.336-12.833-2.856-14.163-9.35-1.567-7.657-5.302-14.611-10.801-20.11-7.501-7.502-17.544-11.628-28.292-11.628h-.14c-10.831.036-20.993 4.253-28.615 11.875l-59.054 59.055c-7.622 7.622-11.839 17.784-11.875 28.614-.036 10.801 4.093 20.898 11.628 28.433 7.502 7.502 17.544 11.628 28.292 11.628h.141c10.831-.036 20.993-4.253 28.614-11.875l23.264-23.264c4.686-4.686 12.285-4.687 16.971 0 4.686 4.685 4.686 12.282 0 16.969zm147.36-103.365-58.661 58.661c-12.509 12.508-28.939 18.763-45.371 18.763-16.431 0-32.861-6.254-45.37-18.763a63.748 63.748 0 0 1-17.376-32.192c-1.349-6.488 2.818-12.843 9.307-14.191 6.485-1.35 12.842 2.817 14.191 9.307a39.806 39.806 0 0 0 10.849 20.106c15.659 15.66 41.14 15.657 56.799 0l58.661-58.661c15.66-15.66 15.66-41.14 0-56.8-7.545-7.545-17.631-11.7-28.4-11.7s-20.854 4.155-28.399 11.7l-23.109 23.109c-4.687 4.686-12.284 4.686-16.971 0-4.686-4.687-4.687-12.284 0-16.971l23.109-23.109c12.078-12.078 28.191-18.73 45.37-18.73 17.18 0 33.292 6.652 45.371 18.73 25.017 25.017 25.017 65.723 0 90.741z" fill="#8b4a26" opacity="1" data-original="#000000"></path></g></svg>
                                                                </div>
                                                                <div class="share-app-name">Copy Link</div>
                                                            </a>
                                                        </div>
                                                    </div>
                                                    
                                                    <div id="copy-link-message" class="copy-link-message" style="display: none;">
                                                        <i class="fas fa-check-circle"></i> Link copied to clipboard!
                                                    </div>
                                                </div>
                                            </div>

                                        <div class="row">
                                            <div class="col-lg-12">
                                                <!-- USP section start -->
                                                <div class="details_usp_mainbox">
                                                    <div class="details_usp_listing">
                                                        <div class="details_usp_icon">
                                                            <svg width="24" height="24" x="0" y="0" viewBox="0 0 512 512"><g><path fill-rule="evenodd" d="M256 80.462c70.32 0 127.325 57.005 127.325 127.325S326.319 335.112 256 335.112s-127.325-57.006-127.325-127.325S185.681 80.462 256 80.462zm-39.795 333.459c-23.451 5.713-47.66-3.756-61.017-24.18l-16.859-25.779c-2.476-3.786-5.292-6.387-9.107-8.358L85.17 450.223c-1.247 2.676 1.023 5.636 3.931 5.128l55.242-9.652 28.175 48.486c1.482 2.549 5.211 2.38 6.455-.293zm79.591 0 37.232 79.971c1.244 2.673 4.974 2.841 6.455.293l28.175-48.486 55.242 9.652c2.908.508 5.178-2.452 3.931-5.128l-44.052-94.62c-3.816 1.971-6.632 4.573-9.107 8.358l-16.859 25.779c-13.359 20.425-37.567 29.893-61.017 24.181zM280.527 24.289c-14.765-11.052-34.289-11.052-49.054 0l-24.66 18.458c-6.744 5.048-13.843 7.632-22.254 8.1l-30.754 1.711c-18.415 1.024-33.372 13.574-37.578 31.531l-7.025 29.99c-1.922 8.202-5.698 14.744-11.841 20.509l-22.46 21.08c-13.448 12.622-16.838 31.849-8.518 48.309l13.896 27.49c3.8 7.518 5.112 14.958 4.112 23.322l-3.656 30.585c-2.189 18.313 7.573 35.222 24.527 42.483l28.315 12.127c7.744 3.316 13.531 8.172 18.141 15.222l16.859 25.779c10.095 15.435 28.441 22.113 46.096 16.777l29.485-8.911c8.064-2.437 15.618-2.437 23.682 0l29.485 8.911c17.655 5.336 36.001-1.342 46.096-16.777l16.859-25.779c4.611-7.05 10.398-11.906 18.142-15.222l28.315-12.126c16.954-7.261 26.716-24.169 24.527-42.483l-3.656-30.585c-1-8.365.312-15.804 4.112-23.322l13.896-27.49c8.32-16.46 4.93-35.687-8.518-48.309l-22.46-21.08c-6.142-5.765-9.919-12.307-11.841-20.509l-7.025-29.99c-4.207-17.957-19.163-30.507-37.578-31.531l-30.754-1.711c-8.411-.468-15.51-3.051-22.254-8.1zm-8.502 149.129a7.967 7.967 0 0 1 1.771-2.71c3.108-3.111 6.475-8.142 7.086-12.575v-20.711c0-18.517-15.15-33.661-33.666-33.661v28.069c0 23.321-20.943 33.888-37.36 46.216l-.014 92.47c20.83 19.95 40.935 15.442 76.771 9.272a13.25 13.25 0 0 0 4.075.638h21.593c7.357 0 13.376-6.019 13.376-13.375s-6.019-13.377-13.376-13.377h7.978c7.357-.001 13.376-6.019 13.376-13.377 0-7.357-6.019-13.376-13.376-13.376h9.386c7.357 0 13.376-6.019 13.376-13.376s-6.019-13.376-13.376-13.376h-5.635c7.357 0 13.376-6.019 13.376-13.376s-6.02-13.375-13.376-13.376l-51.985.001zm-78.188 97.098.079-92.459h-19.708v92.459z" clip-rule="evenodd" fill="#8b4a26" opacity="1" data-original="#000000"></path></g></svg>
                                                        </div>
                                                        <div class="details_usp_heading">
                                                            Premium Quality Guaranteed
                                                        </div>
                                                    </div>
                                                    <div class="details_usp_listing">
                                                        <div class="details_usp_icon">
                                                            <svg width="24" height="24" x="0" y="0" viewBox="0 0 512 512" style="enable-background:new 0 0 512 512" xml:space="preserve" class=""><g><path fill-rule="evenodd" d="m286.323 29.141 30.486 22.82c8.338 6.241 17.114 9.435 27.513 10.014l38.021 2.115c22.767 1.266 41.258 16.781 46.458 38.983l8.686 37.077c2.375 10.14 7.045 18.228 14.639 25.355l27.767 26.061c16.626 15.604 20.817 39.375 10.531 59.725l-17.179 33.985c-4.698 9.295-6.32 18.492-5.084 28.833l4.52 37.812c2.706 22.641-9.363 43.544-30.323 52.521l-35.006 14.992c-9.574 4.1-16.728 10.103-22.428 18.819l-20.843 31.87c-12.48 19.083-35.162 27.338-56.988 20.742l-36.452-11.016c-9.969-3.013-19.308-3.013-29.278 0l-36.452 11.016c-21.826 6.596-44.508-1.659-56.988-20.742l-20.843-31.87c-5.701-8.716-12.855-14.719-22.428-18.819L69.644 404.44c-20.96-8.977-33.029-29.88-30.323-52.521l4.52-37.812c1.236-10.341-.386-19.538-5.084-28.833l-17.179-33.985c-10.286-20.349-6.095-44.12 10.531-59.725l27.767-26.061c7.594-7.127 12.263-15.215 14.638-25.355l8.686-37.077c5.2-22.201 23.691-37.716 46.458-38.983l38.021-2.115c10.399-.578 19.175-3.773 27.513-10.014l30.486-22.82c18.253-13.662 42.391-13.662 60.645.002zm-49.77 239.919-33.084-33.084c-8.575-8.575-22.484-8.575-31.058 0-8.575 8.575-8.575 22.483 0 31.058l48.661 48.66c8.575 8.574 22.484 8.575 31.058 0 29.33-29.331 58.328-58.991 87.523-88.456 8.513-8.592 8.486-22.456-.095-30.989-8.582-8.535-22.486-8.511-31.008.096zM256 92.454c-45.161 0-86.048 18.306-115.644 47.902C110.76 169.953 92.454 210.839 92.454 256s18.306 86.048 47.902 115.644S210.839 419.546 256 419.546s86.048-18.306 115.644-47.902S419.546 301.161 419.546 256s-18.306-86.048-47.902-115.644S301.161 92.454 256 92.454zm104.331 59.215c-26.7-26.7-63.587-43.215-104.331-43.215s-77.631 16.515-104.331 43.215S108.454 215.256 108.454 256s16.515 77.631 43.215 104.331S215.256 403.546 256 403.546s77.631-16.515 104.331-43.214c26.7-26.7 43.214-63.587 43.214-104.331.001-40.745-16.514-77.632-43.214-104.332z" clip-rule="evenodd" fill="#8b4a26" opacity="1" data-original="#000000"></path></g></svg>
                                                        </div>
                                                        <div class="details_usp_heading">
                                                            100% Customer Satisfaction
                                                        </div>
                                                    </div>
                                                    <div class="details_usp_listing">
                                                        <div class="details_usp_icon">
                                                            <svg width="24" height="24" x="0" y="0" viewBox="0 0 512 512" style="enable-background:new 0 0 512 512" xml:space="preserve" class=""><g><path fill-rule="evenodd" d="M395.538 28.012v22.742c-7.788-1.474-15.822-2.255-24.039-2.255s-16.25.78-24.038 2.255V28.012h-8.395c-6.191 0-11.256-5.065-11.256-11.256v-.001c0-6.191 5.065-11.256 11.256-11.256h64.866c6.191 0 11.256 5.065 11.256 11.256v.001c0 6.191-5.065 11.256-11.256 11.256zm-58.757 186.665H439.3c10.538 0 19.527 5.619 23.337 14.592l39.67 93.406c1.173 2.763 1.693 5.298 1.693 8.262V446.5c0 8.262-6.738 15-15 15h-11.609c0-33.684-27.316-61-61-61s-61 27.316-61 61h-18.61zM128.673 416.5c24.853 0 45 20.147 45 45s-20.147 45-45 45-45-20.147-45-45c.001-24.853 20.147-45 45-45zm0 22.5c-12.435 0-22.5 10.065-22.5 22.5s10.064 22.5 22.5 22.5c12.435 0 22.5-10.064 22.5-22.5.001-12.435-10.064-22.5-22.5-22.5zm287.718-22.5c-24.853 0-45 20.147-45 45s20.147 45 45 45 45-20.147 45-45-20.147-45-45-45zm0 22.5c-12.435 0-22.5 10.065-22.5 22.5s10.064 22.5 22.5 22.5c12.435 0 22.5-10.064 22.5-22.5 0-12.435-10.065-22.5-22.5-22.5zM8 441.501c0 11.015 8.984 20 19.999 20h39.675c0-33.684 27.316-61 61-61s61 27.316 61 61H320.78V299.468H8zm0-185.533v-85.473c0-11.015 8.984-19.999 19.999-19.999h272.782c11.015 0 19.999 8.985 19.999 19.999v85.473zm458.29 60.547-27.607-65.004c-1.602-3.773-5.105-6.091-9.204-6.091h-59.954c-5.508 0-10 4.492-10 10v58.049c0 5.508 4.492 10 10 10h92.163c1.729 0 3.215-.799 4.169-2.24.954-1.442 1.108-3.122.433-4.714zM123.688 31.708a8 8 0 0 1 0-16h87.5a8 8 0 0 1 0 16zm-20.001 82a8 8 0 0 1 0-16h111a8 8 0 0 1 0 16zm-20-41a8 8 0 0 1 0-16h92.501a8 8 0 0 1 0 16zm279.812 65.499a8 8 0 0 1 16 0v30.791h31.686a8 8 0 0 1 0 16h-39.686a8 8 0 0 1-8-8zm8-73.708c-47.09 0-87.416 28.938-104.185 69.997h36.404c14.154-22.523 39.217-37.497 67.781-37.497 44.182 0 80 35.818 80 80a79.982 79.982 0 0 1-3.24 22.59c11.57 2.392 21.668 9.402 27.416 19.934 5.361-13.12 8.324-27.475 8.324-42.524 0-62.131-50.369-112.5-112.5-112.5z" clip-rule="evenodd" fill="#8b4a26" opacity="1" data-original="#000000"></path></g></svg>
                                                        </div>
                                                        <div class="details_usp_heading">
                                                            Timely Delivery Across Dubai
                                                        </div>
                                                    </div>
                                                </div> 
                                                <!-- USP section ends -->
                                                <!-- FAQ section start -->
                                                <div class="new_product_details_faq_box">
                                                    <div class="accordion" id="product_details_accordion">
                                                        <div class="accordion-item">
                                                            <h2 class="accordion-header" id="details_headingOne">
                                                                <a class="accordion-button" data-bs-toggle="collapse"
                                                                    data-bs-target="#deyails_collapseOne"
                                                                    aria-expanded="true"
                                                                    aria-controls="deyails_collapseOne">
                                                                    About This Product
                                                                </a>
                                                            </h2>
                                                            <div id="deyails_collapseOne"
                                                                class="accordion-collapse collapse show"
                                                                aria-labelledby="details_headingOne"
                                                                data-bs-parent="#product_details_accordion">
                                                                <div class="accordion-body">
                                                                    {!! $productDetail['description'] ?? '' !!}
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="accordion-item">
                                                            <h2 class="accordion-header" id="deyails_headingTwo">
                                                                <a class="accordion-button collapsed"
                                                                    data-bs-toggle="collapse"
                                                                    data-bs-target="#deyails_collapseTwo"
                                                                    aria-expanded="false"
                                                                    aria-controls="deyails_collapseTwo">
                                                                    After-care Instructions
                                                                </a>
                                                            </h2>
                                                            <div id="deyails_collapseTwo"
                                                                class="accordion-collapse collapse"
                                                                aria-labelledby="deyails_headingTwo"
                                                                data-bs-parent="#product_details_accordion">
                                                                 <div class="accordion-body">
                                                                    @php
                                                                        $deliveryInfo = $product['delivery_information']['delivery_information'] ?? null;
                                                                    @endphp
                                                                
                                                                    @if($deliveryInfo)
                                                                        <ul>
                                                                            <li>{!! $deliveryInfo !!}</li>
                                                                        </ul>
                                                                    @else
                                                                        <p>No delivery information available.</p>
                                                                    @endif
                                                                </div>

                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!-- FAQ section ends -->
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- <div class="row">
                    <div class="col-lg-12 text_25_black pb-2 mt-5">
                        Similar Products:
                    </div>
                </div>
                <div class="related_pro_listbox mb-4">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="owl-carousel_similar">
                                @if(!empty($product['similar_product'] ?? []))
                                @foreach($product['similar_product'] as $sproduct)
                                @php
                                $product_slug = \Str::slug($sproduct['product_name'],'-').'-'.$sproduct['product_id'];
                                @endphp
                                <div class="item">
                                    <div class="related_pro_list_mainbox">
                                        <div class="related_pro_list">
                                            <div class="imgshow">
                                                <img src="{{ENV('BUNNY_NET_URL')}}{{$sproduct['product_image']}}?width=500&height=500"
                                                    class="img-fluid" alt="{{$sproduct['product_name']}}">
                                                <a href="{{url('product-details/'.$product_slug)}}"
                                                    class="related_pro_viewbox"><span>View Details</span></a>
                                            </div>
                                            <div class="related_pro_head">{{$sproduct['product_name']}}</div>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-12 text_25_black pb-2 mt-2">
                        Frequently Bought Together:
                    </div>
                </div>
                <div class="related_pro_listbox mb-4">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="owl-carousel_frequent">
                                @if(!empty($product['frequentlyboughttogether_product'] ?? []))
                                @foreach($product['frequentlyboughttogether_product'] as $fproduct)
                                @php
                                $product_slug = \Str::slug($fproduct['product_name'],'-').'-'.$fproduct['product_id'];
                                @endphp
                                <div class="item">
                                    <div class="related_pro_list_mainbox">
                                        <div class="related_pro_list">
                                            <div class="imgshow">
                                                <img src="{{ENV('BUNNY_NET_URL')}}{{$fproduct['product_image']}}??width=500&height=500"
                                                    class="img-fluid" alt="{{$fproduct['product_name']}}">
                                                <a href="{{url('product-details/'.$product_slug)}}"
                                                    class="related_pro_viewbox"><span>View Details</span></a>
                                            </div>
                                            <div class="related_pro_head">{{$fproduct['product_name']}}</div>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                                @endif
                            </div>
                        </div>
                    </div>
                </div> -->
                </div>
        </section>
        <!-- Similar product section start -->
        <section class="product_listing_section">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <h2 class="heading text-center">Handpicked for You</h2>
                        @if(!empty($product['similar_product'] ?? []))
                        <div class="product_listing_mainbox">
                            <div class="owl-home_product_listing">
                                @if(!empty($product['similar_product'] ?? []))
                                @foreach($product['similar_product'] as $sproduct)
                                @php
                                $product_slug =
                                \Str::slug($sproduct['product_name'],'-').'-'.$sproduct['product_id'];
                                @endphp
                                <div class="item">
                                    <div class="product_listing">
                                        <div class="product_listing_content_mainbox">
                                            <div class="product_listing_image_mainbox">
                                                <a href="{{url('product-details/'.$product_slug)}}">
                                                    <div class="product_listing_image_box my_product_image_main_box">
                                                        <img class="my_product_main_image" src="{{ENV('BUNNY_NET_URL')}}{{$sproduct['product_image']}}"
                                                            alt="{{$sproduct['product_name']}}" class="img-fluid"
                                                            loading="lazy">
                                                        <img class="my_product_hover_image" src="{{ENV('BUNNY_NET_URL')}}{{$sproduct['product_image']}}"
                                                            alt="{{$sproduct['product_name']}}" class="img-fluid"
                                                            loading="lazy">    
                                                    </div>
                                                </a>
                                                <div class="product_listing_buy_now_box" onclick="addToCart('{{ $sproduct['varient_id'] }}', '{{ addslashes($sproduct['product_name']) }}', '{{ $sproduct['price'] }}', '{{ $sproduct['product_image'] }}','{{ $sproduct['delivery'] }}')">
                                                ADD TO CART
                                                </div>
                                            </div>
                                            <div class="product_listing_content_cox">
                                                <h3 class="products_heading">{{$sproduct['product_name']}}</h3>
                                                <div class="product_price_box">
                                                    AED
                                                    {{$sproduct['price']}}
                                                    @if($sproduct['price'] != $sproduct['mrp'])
                                                    <!--<span>{{$sproduct['mrp']}}</span>-->
                                                    @if(!empty($sproduct['discountper']))
                                                    <div class="discount_text"><b>{{$sproduct['discountper']}}%</b> Off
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
                                                        @if(!empty($sproduct['delivery']))
                                                        @if($sproduct['delivery'] == 1)
                                                        Express
                                                        @elseif($sproduct['delivery'] == 2)
                                                        Today
                                                        @elseif($sproduct['delivery'] == 3)
                                                        Tomorrow
                                                        @endif
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="product_listing_whishlist_box">
                                            @if($sproduct['isFavourite'] == "true")
                                            <div class="product_wishlist"
                                                data-product-id="{{ $sproduct['varient_id'] }}"
                                                style="cursor: pointer;">
                                                <img src="{{ asset('assets/images/home/wishlist-icon.svg') }}"
                                                    alt="Wishlist icon" class="img-fluid">
                                            </div>
                                            @endif
                                            @if($sproduct['isFavourite'] == "false")
                                            <div class="product_wishlist"
                                                data-product-id="{{ $sproduct['varient_id'] }}"
                                                style="cursor: pointer;">
                                                <img src="{{ asset('assets/images/home/wishlist-icon-without.svg') }}"
                                                    alt="Wishlist icon" class="img-fluid">
                                            </div>
                                            @endif
                                        </div>
                                        
                                    <?php
                                    $price = $sproduct['price'];
                                    $mrp = $sproduct['mrp'];
                                    
                                    if ($mrp > 0 && $price < $mrp) {
                                    $discount = round((($mrp - $price) / $mrp) * 100);
                                    } else {
                                    $discount = 0;
                                    }
                                    ?>
                                    @if($discount)
                                    <div class="product_listing_offer_box">
                                        <div class="product_listing_offer_content">{{$discount}}%</div>
                                        <div class="product_listing_offer_off">OFF</div>
                                    </div>
                                    @endif
                                        
                                        
                                    </div>
                                </div>
                                @endforeach
                                @endif
                            </div>
                        </div>
                        @else
                        <div class="text-center my-4">
                        <h5>Product not found</h5>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </section>
        <!-- Similar product section ends -->
        <!-- Frequently bought section start -->
        <section class="product_listing_section product_details_frequently_section">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <h2 class="heading text-center">Buy Together, Save More</h2>
                        <div class="product_listing_mainbox">
                            <div class="owl-home_product_listing">
                                @if(!empty($product['frequentlyboughttogether_product'] ?? []))
                                @foreach($product['frequentlyboughttogether_product'] as $fproduct)
                                @php
                                $product_slug =
                                \Str::slug($fproduct['product_name'],'-').'-'.$fproduct['product_id'];
                                @endphp
                                <div class="item">
                                    <div class="product_listing">
                                        <div class="product_listing_content_mainbox">
                                            <div class="product_listing_image_mainbox">
                                                <a href="{{url('product-details/'.$product_slug)}}">
                                                    <div class="product_listing_image_box my_product_image_main_box">
                                                        <img class="my_product_main_image" src="{{ENV('BUNNY_NET_URL')}}{{$fproduct['product_image']}}"
                                                            alt="{{$fproduct['product_name']}}" class="img-fluid"
                                                            loading="lazy">
                                                        <img class="my_product_hover_image" src="{{ENV('BUNNY_NET_URL')}}{{$fproduct['product_image']}}"
                                                            alt="{{$fproduct['product_name']}}" class="img-fluid"
                                                            loading="lazy">    
                                                    </div>
                                                </a>
                                                <div class="product_listing_buy_now_box" onclick="addToCart('{{ $fproduct['varient_id'] }}', '{{ addslashes($fproduct['product_name']) }}', '{{ $fproduct['price'] }}', '{{ $fproduct['product_image'] }}','{{ $fproduct['delivery'] }}')">
                                                    ADD TO CART
                                                </div>
                                            </div>
                                            <div class="product_listing_content_cox">
                                                <h3 class="products_heading">{{$fproduct['product_name']}}</h3>
                                                <div class="product_price_box">
                                                    AED
                                                    {{$fproduct['price']}}
                                                    @if($fproduct['price'] != $fproduct['mrp'])
                                                    <!--<span>{{$fproduct['mrp']}}</span>-->
                                                    @if(!empty($fproduct['discountper']))
                                                    <div class="discount_text"><b>{{$fproduct['discountper']}}%</b> Off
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
                                                        @if(!empty($fproduct['delivery']))
                                                        @if($fproduct['delivery'] == 1)
                                                        Express
                                                        @elseif($fproduct['delivery'] == 2)
                                                        Today
                                                        @elseif($fproduct['delivery'] == 3)
                                                        Tomorrow
                                                        @endif
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="product_listing_whishlist_box">
                                            @if($fproduct['isFavourite'] == "true")
                                            <div class="product_wishlist"
                                                data-product-id="{{ $fproduct['varient_id'] }}"
                                                style="cursor: pointer;">
                                                <img src="{{ asset('assets/images/home/wishlist-icon.svg') }}"
                                                    alt="Wishlist icon" class="img-fluid">
                                            </div>
                                            @endif
                                            @if($fproduct['isFavourite'] == "false")
                                            <div class="product_wishlist"
                                                data-product-id="{{ $fproduct['varient_id'] }}"
                                                style="cursor: pointer;">
                                                <img src="{{ asset('assets/images/home/wishlist-icon-without.svg') }}"
                                                    alt="Wishlist icon" class="img-fluid">
                                            </div>
                                            @endif
                                        </div>
                                        
                                    <?php
                                    $price = $fproduct['price'];
                                    $mrp = $fproduct['mrp'];
                                    
                                    if ($mrp > 0 && $price < $mrp) {
                                    $discount = round((($mrp - $price) / $mrp) * 100);
                                    } else {
                                    $discount = 0;
                                    }
                                    ?>
                                    @if($discount)
                                    <div class="product_listing_offer_box">
                                        <div class="product_listing_offer_content">{{$discount}}%</div>
                                        <div class="product_listing_offer_off">OFF</div>
                                    </div>
                                    @endif
                                        
                                    </div>
                                </div>
                                @endforeach
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Frequently bought section ends  -->
        @else
        <section class="">
            <section class="">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12 pt-4 mb-5">
                            <div class="row">
                                <div class="col-lg-12  black_heading text-center"
                                    style="padding: 160px 0; font-size: 21px;">
                                    <span style="color: #f03613;">Product not available!</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </section>
        @endif
    </div>
</main>
@include('layout.footer')
<!-- PRODUCT-IMAGE-GALLERY-START -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/owl-carousel/1.3.3/owl.carousel.min.css">
<!-- <script src="https://code.jquery.com/jquery-2.2.4.min.js"></script> -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/owl-carousel/1.3.3/owl.carousel.min.js"></script>
<script>
$(document).ready(function() {
    var sync1 = $("#sync1");
    var sync2 = $("#sync2");
    sync1.owlCarousel({
        singleItem: true,
        autoPlay: false,
        slideSpeed: 1000,
        navigation: false,
        center: true,
        pagination: false,
        afterAction: syncPosition,
        responsiveRefreshRate: 200,
    });
    sync2.owlCarousel({
        items: 5,
        navigation: true,
        itemsDesktop: [1199, 10],
        itemsDesktopSmall: [979, 10],
        itemsTablet: [768, 8],
        itemsMobile: [479, 4],
        pagination: false,
        responsiveRefreshRate: 100,
        afterInit: function(el) {
            el.find(".owl-item").eq(0).addClass("synced");
        }
    });

    function syncPosition(el) {
        var current = this.currentItem;
        $("#sync2")
            .find(".owl-item")
            .removeClass("synced")
            .eq(current)
            .addClass("synced")
        if ($("#sync2").data("owlCarousel") !== undefined) {
            center(current)
        }
    }
    $("#sync2").on("click", ".owl-item", function(e) {
        e.preventDefault();
        var number = $(this).data("owlItem");
        sync1.trigger("owl.goTo", number);
    });

    function center(number) {
        var sync2visible = sync2.data("owlCarousel").owl.visibleItems;
        var num = number;
        var found = false;
        for (var i in sync2visible) {
            if (num === sync2visible[i]) {
                var found = true;
            }
        }
        if (found === false) {
            if (num > sync2visible[sync2visible.length - 1]) {
                sync2.trigger("owl.goTo", num - sync2visible.length + 2)
            } else {
                if (num - 1 === -1) {
                    num = 0;
                }
                sync2.trigger("owl.goTo", num);
            }
        } else if (num === sync2visible[sync2visible.length - 1]) {
            sync2.trigger("owl.goTo", sync2visible[1])
        } else if (num === sync2visible[0]) {
            sync2.trigger("owl.goTo", num - 1)
        }
    }
});
</script>
<!-- PRODUCT-IMAGE-GALLERY-END -->
<script src="{{ENV('APP_URL')}}assets/js/xzoom.js"></script>
@if($productDetail!=null)
<script type="text/javascript">
$(document).ready(function() {
    $(".xzoom, .xzoom-gallery").xzoom({
        tint: '#333',
        Xoffset: 15,
        fadeIn: true,
        smoothZoomMove: 3,
        smoothLensMove: 3,
        scroll: true,
        hover: true,
        lens: '#DEDEDE',
        lensOpacity: 0.4
    });
    // $('.varients_dd').on('change',function(){
    //     $('.home_product_price').addClass('d-none');
    //     $('#home_product_price_'+$(this).val()).removeClass('d-none');
    //     $('.product_id').val($(this).val());
    //     // console.log("{{url('product-details/')}}"+$(this).data('slug'));
    //     // var selected = $(this).find('option:selected');
    //     // var url = selected.data('slug'); 
    //     // console.log(slug);
    //     // window.location.href = url;
    // });
    $('.select_varient_list').on('click', function() {
        
        // uncheck all radios first
        $('input[name="varient22"]').prop('checked', false);
        
        // check only the clicked one
        $(this).find('input[type="radio"]').prop('checked', true);
        
        // get selected variant ID
        let selectedVarient = $(this).find('input[name="varient22"]:checked').val();
        let selectedPrice = $('#varient_price_' + selectedVarient).val(); // ✅ Get price
        
        // Get existing button attributes
        let btn = $('.addToCartBtn');
        let productName = "{{ addslashes($productDetail['product_name']) }}";
        let productImage = "{{ $productDetail['product_image'] }}";
         let delivery = "{{ $productDetail['delivery'] }}";
        
        // Update button onclick dynamically
        btn.attr(
        'onclick',
        "addToCart('" + selectedVarient + "', '" + productName + "', '" + selectedPrice + "', '" + productImage + "','"+delivery+"')"
        );
        
        $('.select_varient_list').find('input:radio').removeAttr('checked');
        $(this).find('input:radio').attr('checked', true);
        $(this).find('input:radio').prop('checked', true);
        $('.home_product_price').addClass('d-none');
        $('#home_product_price_' + $(this).find('input:radio').val()).removeClass('d-none');
        $('.product_id').val($(this).find('input:radio').val());
        $('.product_wishlist').attr('data-product-id', $(this).find('input:radio').val());
        if ($(this).data('is-favourite') == true) {
            var iconurl = "{{ENV('APP_URL')}}" + 'assets/images/home/wishlist-icon.svg';
            $('.product_wishlist img').attr('src', iconurl);
        } else {
            var iconurl = "{{ENV('APP_URL')}}" + 'assets/images/home/wishlist-icon-without.svg';
            $('.product_wishlist img').attr('src', iconurl);
        }
    });
    $('body').on('click', function() {
        $('.xzoom-preview').remove();
        $('.xzoom-source').remove();
    });
    var delivery_type = "{{$productDetail['delivery']}}";
    if (delivery_type == "1") {
        $('#datePicker2').attr('disabled', true);
        $('.ptimeslot').attr('disabled', true);
        loadDeliveryData(delivery_type);
    } else {
        if (delivery_type != "2") {
            $('#datePicker2').removeAttr('disabled');
        }
        $('.ptimeslot').removeAttr('disabled');
        loadDeliveryData(delivery_type);
        if ($('#datePicker2').val() != '') {
            fetchTimeSlot($('#datePicker2').val());
        }
    }

    function loadDeliveryData(dtype) {
        console.log(dtype);
        if (dtype == 1) {
            console.log(dtype, "if");
            // if($('.product_delivery_type').val() != $(this).val()){
            //   $('.express-message').removeClass('d-none');  
            // }
            var d = new Date();
            var month = d.getMonth() + 1;
            var day = d.getDate();
            var todayDate = d.getFullYear() + '-' +
                (('' + month).length < 2 ? '0' : '') + month + '-' +
                (('' + day).length < 2 ? '0' : '') + day;
            $('.delivery_date').val(todayDate);
            $('.delivery_time').val(formatAMPM(new Date));
            console.log($('.delivery_date').val(), $('.delivery_time').val());
        }
        if (dtype == 2) {
            // $('#datePicker2').atrr('disabled',false);
            // $('.ptimeslot').atrr('disabled',false);
            var dtToday = new Date();
            var month = dtToday.getMonth() + 1;
            var day = dtToday.getDate();
            var year = dtToday.getFullYear();
            if (month < 10)
                month = '0' + month.toString();
            if (day < 10)
                day = '0' + day.toString();
            var maxDate = year + '-' + month + '-' + day;
            $('#datePicker2').attr('min', maxDate);
            $('#datePicker2').attr('disabled', true);
            $('#datePicker2').val(maxDate);
            fetchTimeSlot(maxDate);
        }
        if (dtype == 3) {
            // $('#datePicker2').atrr('disabled',false);
            // $('.ptimeslot').atrr('disabled',false);
            var dtToday = new Date();
            // Increment the day by 1
            dtToday.setDate(dtToday.getDate() + 1);
            var month = dtToday.getMonth() + 1; // Months are zero-based
            var day = dtToday.getDate();
            var year = dtToday.getFullYear();
            if (month < 10) {
                month = '0' + month.toString();
            }
            if (day < 10) {
                day = '0' + day.toString();
            }
            var maxDate = year + '-' + month + '-' + day;
            var from_date = $('#from_date').val();
            var to_date = $('#to_date').val();
            if (to_date && from_date) {
                $('#datePicker2').attr('min', from_date);
                $('#datePicker2').attr('max', to_date);
            } else {
                $('#datePicker2').attr('min', maxDate);
            }
            $('#datePicker2').val(maxDate);
            fetchTimeSlot(maxDate);
        }
    }
});
</script>
@endif
{{-- ✅ Bootstrap 5 JS (Required for Modal) --}}
<!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.1/dist/js/bootstrap.bundle.min.js"></script> -->
{{-- :white_check_mark: Add to Cart Popup Modal (Always load) --}}
@include('includes.cart-popup-modal')
{{-- :white_check_mark: Script to show modal after add to cart on product details page --}}
<script>
// Store the original functions
const originalAddToCart = window.addToCart;
//const originalCartBtn = window.cart_btn;
// Override cart_btn to prevent left-side popup on product details page
// window.cart_btn = function() {
//     // Do nothing - we only want the modal on product details page
//     console.log('Left-side cart popup disabled on product details page');
// };
// Override addToCart to show modal on product details page
window.addToCart = function(productId, productName, price, productImage,delivery) {
    // Store current product name for add-ons API
    window.currentProductName = productName;
    
     window.suppressCartPopupOnProductDetails = true;
    // Call the original function
    if (originalAddToCart) {
        originalAddToCart(productId, productName, price, productImage,delivery);
    }
    // Wait a bit for cart to update, then show the modal
    setTimeout(function() {
        // Update modal cart total
        const cart = window.cart || [];
        const totalPrice = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
        const modalCartTotalElement = document.getElementById('modal-cart-total');
        if (modalCartTotalElement) {
            modalCartTotalElement.textContent = 'AED ' + totalPrice.toFixed(0);
        }
        // Show the modal
        var addToCartModal = new bootstrap.Modal(document.getElementById('addToCartModal'));
        addToCartModal.show();
        // cart_btn();
    }, 300);
};
</script>
{{-- :white_check_mark: Cart Handler JavaScript (Always load) --}}
<script src="{{ asset('assets/js/cart-handler.js') }}"></script>
<!--GA4 event script start-->
<script>
document.addEventListener("DOMContentLoaded", function () {
   console.log("product_name:", "<?php echo $productDetail['product_name'];?>" );
    console.log("Price:", "<?php echo $productDetail['price']; ?>");

    gtag("event", "view_item", {
        debug_mode: true,
        currency: 'AED',
        platform: 'web',
        items: [{
            item_id: "<?php echo $productDetail['product_id'];?>",
            item_name: "<?php echo $productDetail['product_name']; ?>",
            price: <?php echo $productDetail['price']; ?>,
            
        }]
    });
});
</script>
{{-- Share functionality --}}
<script src="{{ asset('assets/js/share.js') }}"></script>
<script>
// Open share modal
function openShareModal() {
    var modal = document.getElementById('shareModal');
    if (modal) {
        modal.classList.add('show');
        document.body.style.overflow = 'hidden'; // Prevent background scrolling
    }
}

// Close share modal
function closeShareModal(event) {
    if (event && event.target !== event.currentTarget) {
        return; // Don't close if clicking inside modal content
    }
    var modal = document.getElementById('shareModal');
    if (modal) {
        modal.classList.remove('show');
        document.body.style.overflow = ''; // Restore scrolling
    }
}

// Close modal on Escape key
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        closeShareModal();
    }
});

// Copy product link to clipboard
function copyProductLink() {
    var productUrl = window.location.href;
    var copyMessage = document.getElementById('copy-link-message');
    
    // Try using the modern Clipboard API
    if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(productUrl).then(function() {
            // Show success message
            if (copyMessage) {
                copyMessage.style.display = 'block';
                setTimeout(function() {
                    copyMessage.style.display = 'none';
                }, 3000);
            }
        }).catch(function(err) {
            console.error('Failed to copy: ', err);
            fallbackCopyTextToClipboard(productUrl);
        });
    } else {
        // Fallback for older browsers
        fallbackCopyTextToClipboard(productUrl);
    }
}

// Fallback method for copying text
function fallbackCopyTextToClipboard(text) {
    var textArea = document.createElement("textarea");
    textArea.value = text;
    textArea.style.position = "fixed";
    textArea.style.left = "-999999px";
    textArea.style.top = "-999999px";
    document.body.appendChild(textArea);
    textArea.focus();
    textArea.select();
    
    try {
        var successful = document.execCommand('copy');
        var copyMessage = document.getElementById('copy-link-message');
        if (successful && copyMessage) {
            copyMessage.style.display = 'block';
            setTimeout(function() {
                copyMessage.style.display = 'none';
            }, 3000);
        }
    } catch (err) {
        console.error('Fallback: Oops, unable to copy', err);
        alert('Unable to copy link. Please copy manually: ' + text);
    }
    
    document.body.removeChild(textArea);
}

// Image Zoom Modal with Pinch-to-Zoom functionality
var zoomModal = null;
var zoomModalImage = null;
var currentScale = 1;
var minScale = 1;
var maxScale = 5;
var lastTouchDistance = 0;
var isDragging = false;
var startX = 0;
var startY = 0;
var currentX = 0;
var currentY = 0;
var initialX = 0;
var initialY = 0;

function openImageZoom() {
    var mainImage = document.getElementById('xzoom-default');
    if (!mainImage) return;
    
    zoomModal = document.getElementById('imageZoomModal');
    zoomModalImage = document.getElementById('zoomModalImage');
    
    if (zoomModal && zoomModalImage && mainImage) {
        // Get the original or high-res image source
        var imageSrc = mainImage.getAttribute('xoriginal') || mainImage.src;
        zoomModalImage.src = imageSrc;
        
        // Reset zoom and position
        currentScale = 1;
        currentX = 0;
        currentY = 0;
        
        // Wait for image to load before showing modal
        var imageLoaded = function() {
            // Small delay to ensure dimensions are calculated correctly
            setTimeout(function() {
                updateZoomTransform();
                // Show modal after image loads
                zoomModal.classList.add('active');
                document.body.style.overflow = 'hidden';
                // Initialize touch events
                initializeZoomGestures();
            }, 150);
        };
        
        zoomModalImage.onload = imageLoaded;
        
        // If image is already loaded
        if (zoomModalImage.complete && zoomModalImage.naturalWidth > 0) {
            imageLoaded();
        }
    }
}

function closeImageZoom() {
    if (zoomModal) {
        zoomModal.classList.remove('active');
        document.body.style.overflow = '';
        currentScale = 1;
        currentX = 0;
        currentY = 0;
    }
}

function initializeZoomGestures() {
    if (!zoomModalImage) return;
    
    // Touch events for pinch-to-zoom
    zoomModalImage.addEventListener('touchstart', handleTouchStart, { passive: false });
    zoomModalImage.addEventListener('touchmove', handleTouchMove, { passive: false });
    zoomModalImage.addEventListener('touchend', handleTouchEnd, { passive: false });
    
    // Mouse events for desktop zoom and drag
    zoomModalImage.addEventListener('mousedown', handleMouseDown);
    zoomModalImage.addEventListener('mousemove', handleMouseMove);
    zoomModalImage.addEventListener('mouseup', handleMouseUp);
    zoomModalImage.addEventListener('mouseleave', handleMouseUp);
    zoomModalImage.addEventListener('wheel', handleWheel, { passive: false });
    
    // Close on background click
    if (zoomModal) {
        zoomModal.addEventListener('click', function(e) {
            if (e.target === zoomModal) {
                closeImageZoom();
            }
        });
    }
}

function getDistance(touches) {
    var dx = touches[0].clientX - touches[1].clientX;
    var dy = touches[0].clientY - touches[1].clientY;
    return Math.sqrt(dx * dx + dy * dy);
}

function handleTouchStart(e) {
    if (e.touches.length === 2) {
        // Pinch gesture
        e.preventDefault();
        lastTouchDistance = getDistance(e.touches);
    } else if (e.touches.length === 1) {
        // Single touch - start drag
        e.preventDefault();
        isDragging = true;
        startX = e.touches[0].clientX - currentX;
        startY = e.touches[0].clientY - currentY;
    }
}

function handleTouchMove(e) {
    if (e.touches.length === 2) {
        // Pinch-to-zoom
        e.preventDefault();
        var distance = getDistance(e.touches);
        var scaleChange = distance / lastTouchDistance;
        currentScale = Math.max(minScale, Math.min(maxScale, currentScale * scaleChange));
        lastTouchDistance = distance;
        updateZoomTransform();
    } else if (e.touches.length === 1 && isDragging && currentScale > 1) {
        // Drag
        e.preventDefault();
        currentX = e.touches[0].clientX - startX;
        currentY = e.touches[0].clientY - startY;
        updateZoomTransform();
    }
}

function handleTouchEnd(e) {
    if (e.touches.length === 0) {
        isDragging = false;
        lastTouchDistance = 0;
    }
}

function handleMouseDown(e) {
    if (currentScale > 1) {
        isDragging = true;
        startX = e.clientX - currentX;
        startY = e.clientY - currentY;
        zoomModalImage.style.cursor = 'grabbing';
    }
}

function handleMouseMove(e) {
    if (isDragging && currentScale > 1) {
        currentX = e.clientX - startX;
        currentY = e.clientY - startY;
        updateZoomTransform();
    }
}

function handleMouseUp(e) {
    isDragging = false;
    if (zoomModalImage) {
        zoomModalImage.style.cursor = currentScale > 1 ? 'grab' : 'default';
    }
}

function handleWheel(e) {
    e.preventDefault();
    var delta = e.deltaY > 0 ? 0.9 : 1.1;
    currentScale = Math.max(minScale, Math.min(maxScale, currentScale * delta));
    updateZoomTransform();
}

function updateZoomTransform() {
    if (!zoomModalImage) return;
    
    // Wait for image to load to get accurate dimensions
    if (zoomModalImage.complete && zoomModalImage.naturalWidth > 0) {
        calculateZoomConstraints();
    } else {
        var checkLoaded = function() {
            if (zoomModalImage.complete && zoomModalImage.naturalWidth > 0) {
                calculateZoomConstraints();
            } else {
                setTimeout(checkLoaded, 50);
            }
        };
        checkLoaded();
    }
}

function calculateZoomConstraints() {
    if (!zoomModalImage) return;
    
    var container = zoomModalImage.parentElement;
    if (!container) return;
    
    // Get container dimensions accounting for padding
    var containerWidth = container.clientWidth; // Full width, no side padding
    var containerHeight = container.clientHeight - 120; // 80px top + 40px bottom padding
    
    // Get actual image dimensions
    var imgWidth = zoomModalImage.naturalWidth || zoomModalImage.width || zoomModalImage.offsetWidth;
    var imgHeight = zoomModalImage.naturalHeight || zoomModalImage.height || zoomModalImage.offsetHeight;
    
    if (imgWidth === 0 || imgHeight === 0) {
        // Fallback: use displayed dimensions
        imgWidth = zoomModalImage.offsetWidth;
        imgHeight = zoomModalImage.offsetHeight;
    }
    
    if (imgWidth === 0 || imgHeight === 0) return;
    
    // Calculate the scale needed to fit the image in the container
    var scaleToFit = Math.min(containerWidth / imgWidth, containerHeight / imgHeight, 1);
    
    // Calculate displayed size at scale 1
    var displayedWidth = imgWidth * scaleToFit;
    var displayedHeight = imgHeight * scaleToFit;
    
    // Calculate scaled size with current zoom
    var scaledWidth = displayedWidth * currentScale;
    var scaledHeight = displayedHeight * currentScale;
    
    // Calculate maximum allowed translation
    var maxX = Math.max(0, (scaledWidth - containerWidth) / 2);
    var maxY = Math.max(0, (scaledHeight - containerHeight) / 2);
    
    // Constrain position
    currentX = Math.max(-maxX, Math.min(maxX, currentX));
    currentY = Math.max(-maxY, Math.min(maxY, currentY));
    
    // Apply transform
    zoomModalImage.style.transform = 'translate(' + currentX + 'px, ' + currentY + 'px) scale(' + currentScale + ')';
    zoomModalImage.style.cursor = currentScale > 1 ? 'grab' : 'default';
}

// Close modal on Escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape' && zoomModal && zoomModal.classList.contains('active')) {
        closeImageZoom();
    }
});

// Reset zoom when image changes (thumbnail click)
$(document).ready(function() {
    // Close zoom modal if open when image changes
    $('.xzoom-gallery').on('click', function() {
        setTimeout(function() {
            if (zoomModal && zoomModal.classList.contains('active')) {
                closeImageZoom();
            }
        }, 100);
    });
});
</script>
<!--GA4 event script ends-->