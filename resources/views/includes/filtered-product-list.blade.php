<section class="product_listing_section inner_product_listing_section">
    <div class="product_listing_mainbox">
                    <!-- ✅ Restored wrapper class for JS filters -->
                    <div class="product-wrapper">
                        <?php
                           if(isset($pagination) && is_array($pagination))
                           {
                                //echo $pagination['current_page']; // 1
                                ?>
                                    <input type="hidden" name="cpage" id="currentPage1" value="<?php echo $pagination['current_page']?>">
                                     <input type="hidden" name="tpage" id="totalPages1" value="<?php echo $pagination['total_pages']?>">
                                <?php
                           }
                           
                        ?>
                        
                        
                        @if(!empty($categoryProducts) && count($categoryProducts) > 0)
                            @foreach($categoryProducts as $categoryProduct)
                                @php
                                    $product_slug = \Str::slug($categoryProduct['product_name'],'-').'-'.$categoryProduct['product_id'];
                                @endphp
                                    <div class="product_listing product_listing_filter">
                                        <div class="product_listing_content_mainbox">
                                            <div class="product_listing_image_mainbox">
                                                <div class="product_listing_image_box">
                                                    <a href="{{ url('product-details/'.$product_slug) }}">
                                                        <div class="my_product_image_main_box">
                                                            <img class="my_product_main_image" src="{{ ENV('BUNNY_NET_URL') }}{{ $categoryProduct['product_image'] }}"
                                                                alt="{{ $categoryProduct['product_name'] }}"
                                                                class="img-fluid" loading="lazy">
                                                            <img class="my_product_hover_image" src="{{ ENV('BUNNY_NET_URL') }}{{ $categoryProduct['product_image'] }}"
                                                                alt="{{ $categoryProduct['product_name'] }}"
                                                                class="img-fluid" loading="lazy">
                                                        </div>     
                                                    </a>
                                                </div>
                                               <div class="product_listing_buy_now_box" onclick="addToCart('{{ $categoryProduct['varient_id'] }}', '{{ addslashes($categoryProduct['product_name']) }}', '{{ $categoryProduct['price'] }}', '{{ $categoryProduct['product_image'] }}','{{$categoryProduct['delivery']}}')">

                                                        ADD TO CART 
                                                </div>
                                            </div>
                                            <div class="product_listing_content_cox">
                                                <h3 class="products_heading">{{ $categoryProduct['product_name'] }}</h3>

                                                <div class="product_price_box">
                                                    AED {{ $categoryProduct['price'] }}
                                                    @if($categoryProduct['price'] < $categoryProduct['mrp'])
                                                        <!--<span class="old-price">{{ $categoryProduct['mrp'] }}</span>-->
                                                        @if(!empty($categoryProduct['discountper']))
                                                            <div class="discount_text"><b>{{ $categoryProduct['discountper'] }}%</b> Off</div>
                                                        @endif
                                                    @endif
                                                </div>

                                                <div class="product_delivery_box d-flex align-items-center gap-2">
                                                    <div>
                                                        <svg width="25" height="25" x="0" y="0" viewBox="0 0 24 24">
                                                            <g>
                                                                <path
                                                                    d="M12 2.25A9.75 9.75 0 1 0 21.75 12 9.76 9.76 0 0 0 12 2.25zm0 18A8.25 8.25 0 1 1 20.25 12 8.26 8.26 0 0 1 12 20.25zm3.53-5.78a.75.75 0 0 1 0 1.06.75.75 0 0 1-1.06 0l-3-3a.75.75 0 0 1-.22-.53V6a.75.75 0 0 1 1.5 0v5.69z"
                                                                    fill="#8b4a26" opacity="1" data-original="#000000">
                                                                </path>
                                                            </g>
                                                        </svg>
                                                    </div>
                                                    <div>
                                                        @if(!empty($categoryProduct['delivery']))
                                                            @if($categoryProduct['delivery'] == 1)
                                                                Express
                                                            @elseif($categoryProduct['delivery'] == 2)
                                                                Today
                                                            @elseif($categoryProduct['delivery'] == 3)
                                                                Tomorrow
                                                            @endif
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="product_listing_whishlist_box">
                                        @if($categoryProduct['isFavourite'] == "true")
                                        <div class="product_wishlist"
                                            data-product-id="{{ $categoryProduct['varient_id'] }}"
                                            style="cursor: pointer;">
                                            <img src="{{ asset('assets/images/home/wishlist-icon.svg') }}"
                                                alt="Wishlist icon" class="img-fluid">
                                        </div>
                                        @endif

                                        @if($categoryProduct['isFavourite'] == "false")
                                        <div class="product_wishlist"
                                            data-product-id="{{ $categoryProduct['varient_id'] }}"
                                            style="cursor: pointer;">
                                            <img src="{{ asset('assets/images/home/wishlist-icon-without.svg') }}"
                                                alt="Wishlist icon" class="img-fluid">
                                        </div>
                                        @endif
                                        
                                   
                                        
                                        <a href="">

                                        </a>
                                    </div>
                                    
                                     <?php
                                    $price = $categoryProduct['price'];
                                    $mrp = $categoryProduct['mrp'];
                                    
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
											$price = $categoryProduct['price'];
											$mrp = $categoryProduct['mrp'];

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
                            @endforeach
                        @else
                            <div class="col-lg-12 text-center">
                                <p>No Products Found</p>
                            </div>
                        @endif
                    </div>
                    <!-- ✅ end .product-wrapper -->
                </div>
</section>

<!-- Optional: keep pagination container if your JS updates it -->
<!-- 
<div class="page-indicator text-center mb-3">
    <span>Page <span id="currentPage">{{ $pagination['current_page'] ?? 1 }}</span> of {{ $pagination['total_pages'] ?? 1 }}</span>
</div>
-->
