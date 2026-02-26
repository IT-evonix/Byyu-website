
@include('layout.header')

{{-- ✅ CSRF Token for AJAX requests --}}
<meta name="csrf-token" content="{{ csrf_token() }}">

{{-- ✅ Unified Checkout CSS --}}
<link rel="stylesheet" href="{{ asset('assets/checkout-unified.css') }}">

<form method="post" action="{{url('https://www.byyu.com/select-coupons')}}" >
	@csrf     
	<input type="hidden" name="coupontext" id="coupontext" placeholder="Enter coupon code" required>
</form>
<main class="new_payment_main">
    <section class="new_payment_section">
        <div class="new_payment_wrapper">
            <div class="new_payment_background_box">
                <div class="new_payment_background_left"></div>
                <div class="new_payment_background_right"></div>
            </div>
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                          <!-- H1 Heading for SEO -->
                        <h1 class="sr-only" style="position: absolute; width: 1px; height: 1px; padding: 0; margin: -1px; overflow: hidden; clip: rect(0, 0, 0, 0); white-space: nowrap; border-width: 0;">Checkout - Complete Your Order</h1>
                        <form action="{{ route('checkout.unified.process') }}" method="POST" id="unified-checkout-form">
                            @csrf
                            <div class="new_payment_contenbox">
                                <div class="new_payment_leftbox">
                                    <div class="new_payment_sticky_box">
                                        {{-- CONTACT SECTION --}}
                                        <div class="new_payment_listing">
                                            <div class="new_payment_list_headingbox">
                                                <h3 class="subheading">@if(!session()->has('userdata')) Sender Details <span style="color: #8b4a26; font-size:13px">(Order as a Guest) </span> @else Personal Details @endif </h3> 
                                                
                                                @if(!auth()->check() && !session()->has('userdata'))
                                                <div class="new_payment_signin_box new_payment_signin_box_contact">
                                                    <a href="{{ route('login', ['redirect_to' => 'checkout-unified']) }}">
                                                        <div>
                                                            <svg width="14" height="14" x="0" y="0" viewBox="0 0 512 512">
                                                                <g>
                                                                    <path d="M256 0c-74.439 0-135 60.561-135 135s60.561 135 135 135 135-60.561 135-135S330.439 0 256 0zm0 240c-57.897 0-105-47.103-105-105S198.103 30 256 30s105 47.103 105 105-47.103 105-105 105zM423.966 358.195C387.006 320.667 338.009 300 286 300h-60c-52.008 0-101.006 20.667-137.966 58.195C51.255 395.539 31 444.833 31 497c0 8.284 6.716 15 15 15h420c8.284 0 15-6.716 15-15 0-52.167-20.255-101.461-57.034-138.805zM61.66 482c7.515-85.086 78.351-152 164.34-152h60c85.989 0 156.825 66.914 164.34 152H61.66z" fill="#ffffff" opacity="1" data-original="#000000"></path>
                                                                </g>
                                                            </svg>
                                                        </div>
                                                        <div>Sign In</div>
                                                    </a>
                                                </div>
                                                @endif
                                                
                                            </div>
                                            
                                            <div class="new_payment_list_content">
                                                <div class="new_payment_form_listing">
                                                    <div class="form_group form_group_full_size">
                                                        <input class="form-control withoutborder" type="email" name="email" id="email" 
                                                            placeholder="Email Id" 
                                                            value="{{ old('email', $isGuest ? ($guestInfo['email'] ?? '') : (isset($loggedInUser) ? ($loggedInUser['email'] ?? '') : '')) }}"
                                                           required>
                                                    </div>
                                                    <div class="form_group">
                                                        <input class="form-control" type="text" name="name" id="name" 
                                                            placeholder="Your Name" 
                                                            value="{{ $isGuest ? ($guestInfo['name'] ?? '') : (isset($loggedInUser) ? ($loggedInUser['name'] ?? '') : '') }}" 
                                                             required>
                                                    </div>
                                                    <div class="form_group">
                                                        <input class="form-control" type="text" name="phone" id="phone" 
                                                            placeholder="Phone Number" 
                                                            value="{{ $isGuest ? ($guestInfo['phone'] ?? '') : (isset($loggedInUser) ? ($loggedInUser['user_phone'] ?? '') : '') }}" 
                                                            {{ !$isGuest ? 'readonly' : '' }} required>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="new_payment_listing mt-5">
                                                <div class="new_payment_list_headingbox">
                                                    <h3 class="subheading">Select Delivery Date & Timeslot</h3>
                                                </div>
                                                <div class="new_payment_list_content">
                                                <div class="new_payment_form_listing">
                                                   
                                                    <div class="two_form_group form_group_full_size">
                                                        <div class="form_group position-relative">
                                                            <input class="form-control invalid_icon_shift" type="text" name="delivery_date" id="delivery_date" 
                                                                placeholder="Delivery Date" value="{{ $isGuest ? ($guestInfo['delivery_date'] ?? '') : '' }}" required onchange="handleDateChange(this.value)">
                                                            <span class="delivery_date_calender_iconbox">
                                                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" class="bi bi-calendar" viewBox="0 0 16 16">
                                                                    <path d="M3.5 0a.5.5 0 0 1 .5.5V1h8V.5a.5.5 0 0 1 1 0V1h1a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V3a2 2 0 0 1 2-2h1V.5a.5.5 0 0 1 .5-.5zM1 4v10a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V4H1z" />
                                                                </svg>
                                                            </span>
                                                        </div>
                                                        <div class="form_group">
                                                            <select class="form-select" name="time_slot" id="time_slot" required>
                                                                <option value="">Time Slot</option>
                                                                <option value="08:00 am - 12:00 pm" {{ $isGuest && ($guestInfo['time_slot'] ?? '') == '08:00 am - 12:00 pm' ? 'selected' : '' }}>08:00 am - 12:00 pm</option>
                                                                <option value="12:00 pm - 04:00 pm" {{ $isGuest && ($guestInfo['time_slot'] ?? '') == '12:00 pm - 04:00 pm' ? 'selected' : '' }}>12:00 pm - 04:00 pm</option>
                                                                <option value="04:00 pm - 08:00 pm" {{ $isGuest && ($guestInfo['time_slot'] ?? '') == '04:00 pm - 08:00 pm' ? 'selected' : '' }}>04:00 pm - 08:00 pm</option>
                                                            </select>
                                                            <input type="hidden" name="total_cart_price" id="total_cart_price" value="{{ $total }}">
                                                            <input type="hidden" name="hd_coupon_amount" id="hd_coupon_amount" value="{{ $save_amount ?? 0 }}">
															<input type="hidden" id="couponType" name="couponType" value="{{$apply_coupon['data']['coupon_type'] ?? ''}}">
															<input type="hidden" id="couponConstAmount" name="couponConstAmount" value="{{ $apply_coupon['data']['coupon_guest_data']['amount'] ?? 0}}">
                                                            <input type="hidden" name="txt_coupon_code" id="txt_coupon_code" value="{{$coupon}}">
                                                            <input type="hidden" name="total_wallet_amount" id="total_wallet_amount" value="{{$app_info['userwallet']}}">
                                                            <input type="hidden" name="used_wallet_amount" id="used_wallet_amount">
                                                            @if(!session()->has('userdata'))
                                                            <input type="hidden" name="wallet_amount" id="wallet_amount" onclick="applyed_wallet()">
                                                            @endif
                                                        </div>
                                                    </div>
                                                    
                                                </div>
                                                <span class="mt-2 text-start" style="color:#8B4A26;font-size:12px;" id="messageDelivery" id="display:none"></span>

                                            </div>
                                        @php
                                        $user = session('userdata');
											
                                        @endphp
                                        {{-- DELIVERY ADDRESS SECTION --}}
                               <div class="new_payment_listing mt-5 mb-2">
                                            <div class="new_payment_list_headingbox">
                                                <h3 class="subheading">Receiver Details</h3>
                                                <?php if(session()->has('userdata')) { ?><div class="new_payment_signin_box">
                                                    <a href="{{ url('address-new/cart'.'/' .$user['id']) }}" id="add-address-btn">
                                                        <div>
                                                            <svg width="14" height="14" x="0" y="0" viewBox="0 0 24 24">
                                                                <g transform="matrix(1.500000000000002,0,0,1.500000000000002,-6.000000000000025,-6.000000000000025)">
                                                                    <path d="M19 11h-6V5a1 1 0 0 0-2 0v6H5a1 1 0 0 0 0 2h6v6a1 1 0 0 0 2 0v-6h6a1 1 0 0 0 0-2z" fill="#ffffff" opacity="1" data-original="#000000" class=""></path>
                                                                </g>
                                                            </svg>
                                                        </div>
                                                      <div>Add Address</div>
                                                    </a>
                                                </div><?php } ?>
                                            </div>
                                            
                                                @if(!$isGuest && isset($savedAddresses) && count($savedAddresses) > 0)
                                                {{-- Show saved addresses for logged-in users --}}
                                                <div class="saved-addresses address_mainbox mb-4">
                                                    @foreach($savedAddresses as $address)
                                                    <div class="address_list" data-address-id="{{ $address['address_id'] ?? '' }}">
                                                        <input type="radio" name="selected_address" value="{{ $address['address_id'] ?? '' }}" id="address_{{ $address['address_id'] ?? '' }}">
                                                        <label for="address_{{ $address['address_id'] ?? '' }}">
                                                            <div class="address-type">{{ $address['type'] ?? 'Home' }}</div>
                                                              @php
                                                                $apartment = $address['building_villa'] ?? $address['apartment'] ?? '';
                                                                $building = $address['house_no'] ?? $address['vila'] ?? $address['building_name'] ?? '';
                                                                $addressParts = [];
                                                                if ($apartment) {
                                                                    $addressParts[] = 'Apt ' . $apartment;
                                                                }
                                                                if ($building) {
                                                                    $addressParts[] = $building;
                                                                }
                                                                $addressLine = !empty($addressParts) ? implode(', ', $addressParts) : ($address['address'] ?? '');
                                                            @endphp
                                                            <div class="address-details">{{ $addressLine }}</div>
                                                            <div class="address-location">{{ $address['city'] ?? 'Dubai' }}</div>



                                                            <div class="address_info" onclick="address_info{{ $address['address_id'] ?? '' }}()"><img src="{{ asset('assets/images/address_info.png') }}" class="img-fluid"></div>
                                                            <div class="address_popup" id="address_popup{{ $address['address_id'] ?? '' }}">
                                                                <div class="address_popup_close d-flex justify-content-end" onclick="address_info{{ $address['address_id'] ?? '' }}()">x</div>
                                                                {{ $address['city'] ?? 'Dubai' }}, {{ $address['emirate'] ?? 'UAE' }}
                                                            </div>


                                                        </label>
                                                    </div>
                                                    <script>
                                                        function address_info{{ $address['address_id'] ?? '' }}() {
                                                                var x = document.getElementById("address_popup{{ $address['address_id'] ?? '' }}");
                                                                if (x.className === "address_popup") {
                                                                    x.className += " address_popup_open";
                                                                } else {
                                                                    x.className = "address_popup";
                                                                }
                                                            }
                                                    </script>
                                                    @endforeach
                                                </div>
                                                @else
                                             @if(session()->has('userdata'))
                                                <p class="m-0">
                                                    Please add the address
                                                </p>
                                                @endif

                                                <div class="new_payment_list_content">
                                                <div class="new_payment_form_listing">
                                                  @if(!session()->has('userdata'))
                                                    <div class="form_group form_group_full_size">
                                                        <input class="form-control" type="text" name="delivery_name" id="delivery_name" 
                                                            placeholder="Name" 
                                                            value="{{ $isGuest ? ($guestInfo['name'] ?? '') : (isset($loggedInUser) ? ($loggedInUser['name'] ?? '') : '') }}" required>
                                                    </div>
                                                    <div class="form_group">
                                                        <input class="form-control" type="email" name="delivery_email" id="delivery_email" 
                                                            placeholder="Email Id" 
                                                            value="{{ $isGuest ? ($guestInfo['email'] ?? '') : (isset($loggedInUser) ? ($loggedInUser['email'] ?? '') : '') }}">
                                                    </div>
                                                    <div class="form_group">
                                                        <input class="form-control" type="text" name="delivery_phone" id="delivery_phone" 
                                                            placeholder="Mobile" 
                                                            value="{{ $isGuest ? ($guestInfo['phone'] ?? '') : (isset($loggedInUser) ? ($loggedInUser['user_phone'] ?? '') : '') }}" required>
                                                    </div>
                                             <div class="form_group form_group_full_size" style="position: relative;">
                                                        <textarea class="form-control" name="delivery_address" id="delivery_address" 
                                                            rows="2" placeholder="Address" required>{{ $isGuest ? ($guestInfo['address'] ?? '') : '' }}</textarea>
                                                        <button type="button" class="map-select-btn" onclick="openMapModal()" title="Select location on map">
                                                            <svg width="18" height="18" viewBox="0 0 368.16 368.16" style="fill: #8b4a26;">
                                                                <g>
                                                                    <path d="M184.08 0c-74.992 0-136 61.008-136 136 0 24.688 11.072 51.24 11.536 52.36 3.576 8.488 10.632 21.672 15.72 29.4l93.248 141.288c3.816 5.792 9.464 9.112 15.496 9.112s11.68-3.32 15.496-9.104l93.256-141.296c5.096-7.728 12.144-20.912 15.72-29.4.464-1.112 11.528-27.664 11.528-52.36 0-74.992-61.008-136-136-136zM293.8 182.152c-3.192 7.608-9.76 19.872-14.328 26.8l-93.256 141.296c-1.84 2.792-2.424 2.792-4.264 0L88.696 208.952c-4.568-6.928-11.136-19.2-14.328-26.808-.136-.328-10.288-24.768-10.288-46.144 0-66.168 53.832-120 120-120s120 53.832 120 120c0 21.408-10.176 45.912-10.28 46.152z"></path>
                                                                    <path d="M184.08 64.008c-39.704 0-72 32.304-72 72s32.296 72 72 72 72-32.304 72-72-32.296-72-72-72zm0 128c-30.872 0-56-25.12-56-56s25.128-56 56-56 56 25.12 56 56-25.128 56-56 56z"></path>
                                                                </g>
                                                            </svg>
                                                        </button>
                                                        <input type="hidden" id="address_lat" name="address_lat" value="">
                                                        <input type="hidden" id="address_lng" name="address_lng" value="">
													</div>
                                                    @endif
                                                        </div>
                                                        </div>                                                
                                                @endif
                                            </div>
                                        </div>
                                       <!-- <div class="select_map_btn">
                                            <div class="new_payment_signin_box">
                                                <a href="#" id="select-map-btn">
                                                    <div>
                                                        <svg width="14" height="14" x="0" y="0" viewBox="0 0 368.16 368.16">
                                                            <g>
                                                                <path d="M184.08 0c-74.992 0-136 61.008-136 136 0 24.688 11.072 51.24 11.536 52.36 3.576 8.488 10.632 21.672 15.72 29.4l93.248 141.288c3.816 5.792 9.464 9.112 15.496 9.112s11.68-3.32 15.496-9.104l93.256-141.296c5.096-7.728 12.144-20.912 15.72-29.4.464-1.112 11.528-27.664 11.528-52.36 0-74.992-61.008-136-136-136zM293.8 182.152c-3.192 7.608-9.76 19.872-14.328 26.8l-93.256 141.296c-1.84 2.792-2.424 2.792-4.264 0L88.696 208.952c-4.568-6.928-11.136-19.2-14.328-26.808-.136-.328-10.288-24.768-10.288-46.144 0-66.168 53.832-120 120-120s120 53.832 120 120c0 21.408-10.176 45.912-10.28 46.152z" fill="#3a1e14" opacity="1" data-original="#000000"></path>
                                                                <path d="M184.08 64.008c-39.704 0-72 32.304-72 72s32.296 72 72 72 72-32.304 72-72-32.296-72-72-72zm0 128c-30.872 0-56-25.12-56-56s25.128-56 56-56 56 25.12 56 56-25.128 56-56 56z" fill="#3a1e14" opacity="1" data-original="#000000"></path>
                                                            </g>
                                                        </svg>
                                                    </div>
                                                    <div>Select Map</div>
                                                </a>
                                            </div>
                                        </div>-->
                                    </div>
                                </div>

                                {{-- RIGHT COLUMN: ORDER SUMMARY --}}
                                <div class="new_payment_rightbox">
                                    {{-- CART ITEMS --}}
                                    <div class="new_payment_right_firstbox" id="productDetailsBox">
										<h3 class="subheading">Product Details</h3>
                                        @if(count($cartItems) > 0)
										
                                            @foreach($cartItems as $item)
												@if(!empty($item['delivery_type_new']))
    <input type="hidden" value="{{ $item['delivery_type_new'] }}" 
           id="delivery_type_{{ $item['varient_id'] }}" class="delivery_type_class">
@endif
                                            <div class="payment_products_listing cart-item" id="product_{{ $item['varient_id'] }}" data-item-id="{{ $item['varient_id'] }}">
                                                <div class="payment_product_imgbox">
                                                    @php
                                                        $imageUrl = $item['product_image'] ?? '';
                                                        // If image already has CDN URL, use it directly, otherwise prepend CDN URL
                                                        if (strpos($imageUrl, 'http') === 0 || strpos($imageUrl, '//') === 0) {
                                                            $fullImageUrl = $imageUrl;
                                                        } else {
                                                            $fullImageUrl = ENV('BUNNY_NET_URL') . $imageUrl;
                                                        }
                                                    @endphp
                                                    <img src="{{ $fullImageUrl }}?width=200&height=200" alt="Product image" class="img-fluid">
                                                </div>
                                                @php
														if (isset($item['delivery_type_new'])) {
															if ($item['delivery_type_new'] == 1) {
																$deliveryType = 'Express Delivery';
															} elseif ($item['delivery_type_new'] == 2) {
																$deliveryType = 'Same Day Delivery';
															} elseif ($item['delivery_type_new'] == 3) {
																$deliveryType = 'Scheduled Delivery';
															} else {
																$deliveryType = '';
															}
														} else {
															$deliveryType = '';
														}
													@endphp
                                                <div class="payment_product_name_box">
                                                    <div class="payment_product_name">{{ $item['product_name'] }}-({{$deliveryType}})</div>
                                                    <div class="payment_product_qty_box">
                                                        <button type="button" class="btn btn-sm quantity-btn" data-action="decrease">-</button>
                                                        <span class="mx-2 quantity">{{ $item['qty'] }}</span>
                                                        <button type="button" class="btn btn-sm quantity-btn" data-action="increase" >+</button>
                                                    </div>
                                                    <?php
													if(!empty($item['personalized_text']))
													 {
														$messageToDisplay=array();
															//print_r($item['personalized_text']);die;
															foreach($item['personalized_text'] as $pt)
															{
																//$messageToDisplay[]=htmlspecialchars($pt['name']).'-' 
																//. htmlspecialchars($pt['value']);
																$messageToDisplay[]=htmlspecialchars($pt['value']);
													  		?>
																<!--span class="text__other_message" name="other_message">
																Message: <?php echo htmlspecialchars($pt['name']); ?> - 
																<?php echo htmlspecialchars($pt['value']); ?>
															</span-->
															<?php
																}
															?>
																<span class="text__other_message" name="other_message">
																Message: <?php echo implode(',',$messageToDisplay) ?>
															</span><br>
															<?php
													  }
													?>
                                                </div>
                                                <div class="payment_product_price_box">
                                                    AED <span class="item-total" data-original-qty="{{ $item['qty'] }}" data-original-total="{{ $item['product_price'] * $item['qty'] }}">{{ $item['product_price'] * $item['qty'] }}</span>
                                                    <button type="button" class="btn btn-sm btn-outline-danger ms-2" onclick="removeFromCart1({{ $item['varient_id'] }})">×</button>
                                                </div>
                                                

                                            </div>
                                            @endforeach
                                        @else
                                            <div class="">
                                                <div class="payment_product_name_box" >
                                                    <div class="payment_product_name">Please add items to your cart</div>
                                                    <!--<div class="payment_product_qty_box">Please add items to your cart</div>-->
                                                </div>
                                            </div>
                                        @endif
                                    </div>
									
									<div class="payment_product_name_box" id="productDetailsMsg" style="display:none">
													<h3 class="subheading">Product Details</h3>
                                                    <div class="payment_product_name">Please add items to your cart</div>
                                                    <!--<div class="payment_product_qty_box">Please add items to your cart</div>-->
                                                </div>
                                     <div class="one_coupon_applied"><span class="mt-2 text-start" style="color:#8B4A26;font-size:14px;" id="show_delivery_free_mesg"></span></div>
                                    {{-- MESSAGES SECTION --}}
                                    <div class="new_payment_right_secondbox">
                                        <div class="new_payment_listing">
                                            <h3 class="subheading">Messages</h3>
                                            <div class="new_payment_list_content">
                                                <div class="new_payment_form_listing">
                                                    <div class="form_group form_group_full_size">
                                                        <textarea class="form-control" name="special_requests" id="special_requests" 
                                                            rows="2" placeholder="Any special requests?"></textarea>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="new_payment_coupons_offer_mainbox">
                                        <div class="view_coupon_btnbox">
                                            <div class="new_apply_btn_mainbox">
                                                <div class="new_apply_btn_box_listing_box">
                                                    <div class="new_apply_btn_box_listing form_group new_apply_btn_box_listing_first">
                                                        <input type="text" id="couponcodeText" name="couponcodeText" class="form-control" placeholder="Apply Coupon" value="{{$coupon ?? ''}}">
                                                        <div class="new_apply_btn_box_listing_cross">
                                                            <svg width="12" height="12" x="0" y="0" viewBox="0 0 32 32"><g transform="matrix(1.499999999999999,0,0,1.499999999999999,-7.9938559532165385,-8.006140232086175)">
                                                                <path d="m17.414 16 6.293-6.293a1 1 0 0 0-1.414-1.414L16 14.586 9.707 8.293a1 1 0 0 0-1.414 1.414L14.586 16l-6.293 6.293a1 1 0 1 0 1.414 1.414L16 17.414l6.293 6.293a1 1 0 0 0 1.414-1.414z" fill="#000000" opacity="1" data-original="#000000"></path></g>
                                                            </svg>
                                                        </div>
                                                    </div>
                                                    <div class="new_apply_btn_box_listing">
                                                        <button type="button" id="sendCoupon"  class="btn btn-sm btn-primary">Apply</button>
                                                    </div>
                                                </div>
                                                <div class="new_apply_btn_box_listing_anchore">
                                                    <a href="">Offer Available</a>
                                                </div>
                                                 
                                            </div>
                                        <div class="flat_offer_mainbox" id="flat_offer_mainbox">
											
													
											@if(!empty($couponList))
											@foreach($couponList as $coupons)
                                            <label class="flat_offer_listing" data-popup="popup{{$coupons['coupon_code']}}" onclick="applyCoupon('{{$coupons['coupon_code']}}')">
                                                <input type="radio" name="offer"  class="offer-radio" @if($coupons['coupon_code'] == $coupon) checked @endif >
                                                <div class="flate_info_iconbox" onclick="showPopup(this)">
                                                    <svg width="8" height="8" x="0" y="0" viewBox="0 0 111.577 111.577">
                                                        <g>
                                                            <path d="m78.962 99.536-1.559 6.373c-4.677 1.846-8.413 3.251-11.195 4.217-2.785.969-6.021 1.451-9.708 1.451-5.662 0-10.066-1.387-13.207-4.142-3.141-2.766-4.712-6.271-4.712-10.523 0-1.646.114-3.339.351-5.064.239-1.727.619-3.672 1.139-5.846l5.845-20.688c.52-1.981.962-3.858 1.316-5.633.359-1.764.532-3.387.532-4.848 0-2.642-.547-4.49-1.636-5.529-1.089-1.036-3.167-1.562-6.252-1.562-1.511 0-3.064.242-4.647.71-1.59.47-2.949.924-4.09 1.346l1.563-6.378c3.829-1.559 7.489-2.894 10.99-4.002 3.501-1.111 6.809-1.667 9.938-1.667 5.623 0 9.962 1.359 13.009 4.077 3.047 2.72 4.57 6.246 4.57 10.591 0 .899-.1 2.483-.315 4.747-.21 2.269-.601 4.348-1.171 6.239l-5.82 20.605c-.477 1.655-.906 3.547-1.279 5.676-.385 2.115-.569 3.731-.569 4.815 0 2.736.61 4.604 1.833 5.597 1.232.993 3.354 1.487 6.368 1.487 1.415 0 3.025-.251 4.814-.744 1.784-.493 3.085-.926 3.892-1.305zm1.476-86.506c0 3.59-1.353 6.656-4.072 9.177-2.712 2.53-5.98 3.796-9.803 3.796-3.835 0-7.111-1.266-9.854-3.796-2.738-2.522-4.11-5.587-4.11-9.177 0-3.583 1.372-6.654 4.11-9.207C59.447 1.274 62.729 0 66.563 0c3.822 0 7.091 1.277 9.803 3.823 2.721 2.553 4.072 5.625 4.072 9.207z" fill="#8b4a26"></path>
                                                        </g>
                                                    </svg>
                                                </div>
                                                <div class="flat_offer_contentbox">
													<!-- <div class="flat_offer_heading">{{$coupons['coupon_code']}}</div> -->
                                                    <div class="flat_offer_heading">{{$coupons['coupon_name']}}</div>
                                                    <div class="flat_offer_para">Expiry Date: {{$coupons['end_date']}}</div>
                                                </div>
                                            </label>
											@endforeach
											@endif
                                           
                                        </div>
                                        <div class="payment_price_list_price new_one_time_pay_box" id="mainBox">
                                            @if(($coupon && $apply_coupon['status'] != 0)) 
                                            <div class="one_time_pay_box">
                                                <div class="one_payment_mainbox">
                                                    <div class="one_coupon_applied" >
                                                        1 Coupon applied <span class="subtotal1">{{$coupon}}</span>
                                                    </div>
                                                   <!-- <div class="subtotal1" style="color:green">{{$coupon}}</div> -->
                                                </div>
                                                 <!-- <span id="coupon-error-message" style="display: none; color: #dc3545; font-size: 12px; margin-top: 8px; width: 100%; clear: both;"></span> -->
												@if($coupon != '')
												<!-- <div class="address_popup_close" onclick="remove_coupon()">
	<svg width="18" height="18" x="0" y="0" viewBox="0 0 24 24"><g><path fill="#8b4a26" fill-rule="evenodd" d="M5 17.586a1 1 0 1 0 1.415 1.415L12 13.414 17.586 19A1 1 0 0 0 19 17.586L13.414 12 19 6.414A1 1 0 0 0 17.585 5L12 10.586 6.414 5A1 1 0 0 0 5 6.414L10.586 12z" clip-rule="evenodd" opacity="1" data-original="#000000"></path></g></svg>
</div> -->   
												@endif
                                            </div>
                                           @endif
											@if($coupon && $apply_coupon['status'] == 0)
											<p class="mt-2 text-start" style="color:#8B4A26;font-size:12px;" id="mainBoxMessage">{{ rtrim($apply_coupon['message'], '.') }}-{{ $coupon }}</p>
											@endif
								
                                        </div>
											
										<div class="payment_price_list_price new_one_time_pay_box" style="display:none" id="showCoupon" >
                                            
                                            <div class="one_time_pay_box" id="couponDisplayBox">
                                                <div class="one_payment_mainbox">
                                                    <div class="one_coupon_applied" >
                                                        1 Coupon applied <span class="subtotal1" id="coupon_message"></span>
                                                    </div>
                                                   <!-- <div class="subtotal1" style="color:green" id="coupon_message"></div>-->
                                                </div>
                                                 <!-- <span id="coupon-error-message" style="display: none; color: #dc3545; font-size: 12px; margin-top: 8px; width: 100%; clear: both;"></span> -->
												
												<!-- <div class="address_popup_close" onclick="remove_coupon()">
	<svg width="18" height="18" x="0" y="0" viewBox="0 0 24 24"><g><path fill="#8b4a26" fill-rule="evenodd" d="M5 17.586a1 1 0 1 0 1.415 1.415L12 13.414 17.586 19A1 1 0 0 0 19 17.586L13.414 12 19 6.414A1 1 0 0 0 17.585 5L12 10.586 6.414 5A1 1 0 0 0 5 6.414L10.586 12z" clip-rule="evenodd" opacity="1" data-original="#000000"></path></g></svg>
</div> --> 
												
                                            </div>
                                           
											
											<p class="mt-2 text-start" style="color:#8B4A26;font-size:12px;" id="couponMessage"> </p>
											
								
                                        </div>
											<!-- Loader start -->
                                <div id="loader" class="text-center py-3" style="display:none;">
                                    <!--<img src="{{ ENV('APP_URL') }}assets/images/xloading.gif" width="40">-->
                                     <img src="{{ ENV('APP_URL') }}assets/images/xloading.gif" width="40" alt="Loading">
                                </div>
                                <!-- Loader ends  -->
											
                                        <div class="popups-container" >
											@if(!empty($couponList))
											@foreach($couponList as $coupon)
                                            <div style="overflow: hidden;height: 140px;overflow-y: scroll;" id="popup{{$coupon['coupon_code']}}" class="popup text-start">{{$coupon['term_and_conditions']}}</div>
											@endforeach
											@endif
                                          
                                        </div>
                                    </div>
                                   @if(session()->has('userdata'))
                                   <div class="new__wallet_outerbox">
                                    <div class="new_payment_wallet_mainbox">
                                        <div class="payment_price_listing coupon_applied_box">
                                            <div class="payment_price_list_name" id="wallet_amount_value">
                                                Wallet: <span id="wallet_change_value">{{$app_info['userwallet']}} AED</span>
                                            </div>
                                            <div class="payment_price_list_price">
                                                <!--input type="checkbox" name="wallet_amount" id="wallet_amount" onclick="applyed_wallet()"-->
                                                <input type="checkbox" name="wallet_amount1" id="wallet_amount1">
                                            </div>
                                        </div>
                                    </div>
                                     <div class="form_group">
                                            <input class="form-control" type="text" name="wallet_amount_final" id="wallet_amount_final" onkeyup="applyed_wallet()" style="display:none" placeholder="Enter Amount to Redeem" >
                                        </div>
                                    </div>
                                        <span class="mt-2 text-start" style="color:#8B4A26;font-size:12px;" id="wallet_message"></span>
                                  	@endif
                                    {{-- ORDER SUMMARY --}}
                                    <div class="new_payment_right_thirdbox mb-4">
                                        
										@if(session()->has('userdata'))
										<div class="new_payment_right_thirdbox_first d-none">
                                            <div class="form_group">
                                                <input class="form-control" type="text" name="coupon_code" id="coupon_code" 
                                                    placeholder="Coupon Code">
													
                                            </div>
                                            <div class="form_group">
                                                <input class="form-control apply_btn" type="button" value="APPLY" id="apply-coupon">
											
                                            </div>
											<a href="{{url('coupons')}}" style="font-size: 12px;color: #8B4A26;margin: 4px 0 0 15px;float: left;">View Coupons</a>
                                        </div>
										@endif

                                        <div class="new_payment_right_thirdbox_second">
                                            <div class="payment_price_listing">
                                                <div class="payment_price_list_name">Subtotal : <span class="item-count">{{ count($cartItems) }}</span> items</div>
                                                <div class="payment_price_list_price">AED <span class="subtotal" id="subtotal">{{ $subtotal }}</span></div>
                                            </div>
                                            
                                                   
                                             <div class="payment_price_listing">
                                                <div class="payment_price_list_name">Coupon Discount</div>
                                                <div class="payment_price_list_price">AED <span class="delivery-fee1" id="coupon_disocunt">{{ $save_amount ?? 0 }}</span></div> 
												 
                                            </div>
                                           

                                            <div class="payment_price_listing">
                                                <div class="payment_price_list_name">Delivery Fee</div>
                                                <div class="payment_price_list_price">AED <span class="delivery-fee" id="delivery_charges">{{ $delivery_charge ?? 0 }}</span></div>
                                            </div>
											@if(session()->has('userdata'))
                                            <div class="payment_price_listing">
                                                <div class="payment_price_list_name">Wallet Amount</div>
                                                <div class="payment_price_list_price">AED <span class="wallet-amount" id="wallet_amount">0</span></div>
                                            </div>
											@endif
                                        </div>
                                        <div class="new_payment_right_thirdbox_third">
                                            <div class="new_payment_right_total_heading">Total Amount:</div>
                                            <div class="new_payment_right_total_price"> <b>AED <span class="total-amount" id="total_amount">{{ $total }}</span></b></div>
                                        </div>
                                    </div>
                                    <div id="coupon-error-message" style="display: none; color: #8b4a26; font-size: 12px; margin-top: 8px; width: 100%; clear: both; font-weight:bold; text-align:center"></div>

                                {{-- PAYMENT OPTIONS --}}
                                    <div class="new_payment_right_fourthbox new_payment_right_fifthbox">
                                        <div class="payment-options" style="font-size: 13px;">
                                            {{-- Hidden input for payment method --}}
                                            <input type="hidden" name="payment_method" id="payment_method" value="card">
                                            
                                            {{-- Card Payment Button --}}
                                            <a href="#" id="place-order-btn">
                                                <div>
                                                    <img src="{{ asset('assets/images/home/wallet-icon.svg') }}" alt="Place order" class="img-fluid">
                                                </div>
                                                <div>PROCEED TO PAYMENT <br>AED <span class="total-amount" id="finalTotalButton" style="font-family:var(--font-outfit-medium)"> {{ $total }}</span></div>
                                            </a>
                                            
                                            {{-- COD Payment Button --}}
                                           
                                            @if(isset($cod_active) && strtolower(trim($cod_active)) == 'yes')

                                            <a href="#" id="place-order-btn-cod" style="background-color:#b4b4b4">
                                                <div>
                                                    <img src="{{ asset('assets/images/home/cod_icon.png') }}" style="max-height: 26px;" alt="Place order" class="img-fluid">
                                                </div>
                                                <div>CASH ON DELIVERY <!--AED <span class="total-amount" id="finalTotalButtonCOD"> {{ $total }}</span>--></div>
                                            </a>
                                              @endif
                                        </div>
                                    </div>

                                    {{-- PLACE ORDER BUTTON --}}
                                    <div class="new_payment_right_fifthbox">
                                        
                                    </div>
                                </div>
                            </div>
								 
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

{{-- External Libraries --}}
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

{{-- JavaScript --}}
	
	
<script>
	
	function applyCoupon(couponCode) {
		document.getElementById('coupontext').value = couponCode; // Set coupon code in input
		$('#couponcodeText').val(couponCode);
		$('.new_apply_btn_box_listing_cross').css('display', 'block');
		//couponBox
		//document.querySelector("form[action='{{url('select-coupons')}}']").submit(); // Submit form
	}
	
	
	$('.new_apply_btn_box_listing_cross').on('click',function(){
		$('#couponcodeText').val('');
		const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
				$.ajax({
			url: "{{ url('https://www.byyu.com/select-coupons') }}",
			type: "POST",
			headers: {
				'X-CSRF-TOKEN': csrfToken
			},
			contentType: "application/json",
			data: JSON.stringify({
				coupontext: ''
			}),
			success: function (response) {
				console.log(response);
				remove_coupon();
			}
				});
		remove_coupon();
		
	});
	$(document).ready(function() 
	{
	    updateSubtotal();
		//console.log('from check',totalItems);
		
		var couponCode=$('#couponcodeText').val();
		//alert(couponCode);
	if(couponCode!='')
	{
		$('.new_apply_btn_box_listing_cross').css('display', 'block');
	}
		$('#sendCoupon').on('click',function()
		{

			getCoupon();

		});
	});
		function getCoupon()
	{
			//alert('call');
			 $('#loader').show(); // show before request
			
			//alert('yes');
			const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
			var couponCode= $('#couponcodeText').val();
			//alert(couponCode);
			
				//alert(couponCode);
				fetch("{{ url('https://www.byyu.com/select-coupons')  }}", {
					method: 'POST',
					headers: {
						'Content-Type': 'application/json',
						'X-CSRF-TOKEN': csrfToken
					},
					body: JSON.stringify({ coupontext: couponCode })
				})
				.then(response => response.json()) // HTML returned from showUnifiedCheckout
				.then(html => {
					console.log(html.apply_coupon['status']);
					//console.log(html.apply_coupon['data']['coupon_guest_data']['amount']);
					var status = Number(html.apply_coupon.status);
					//alert(status);
					if(status===1)
					{
						
						console.log(html.apply_coupon['data']['coupon_type']);
						var couponData=html.apply_coupon['data'];
						$('#coupon_disocunt').html(couponData['save_amount']);
						$('#couponConstAmount').val(html.apply_coupon['data']['coupon_guest_data']['amount']);
						$('#delivery_charges').html(html.delivery_charge);
						
						var finalTotal=Number(couponData['discounted_amount']);
						var finalTotalValue = finalTotal.toFixed(2);
						$('#finalTotalButton').html(finalTotalValue);
						$('#finalTotalButtonCOD').html(finalTotalValue);
						$('#total_amount').html(finalTotalValue);
						document.getElementById('total_cart_price').value = finalTotalValue;
						
						// Update COD button visibility
						updateCODButtonVisibility();
						$('#mainBox').hide();
						$('#showCoupon').show();
						$('#coupon_message').html(html.coupon);
						$('#mainBoxMessage').hide();
						$('#couponDisplayBox').show();
						$('#couponMessage').html('');
						$('#couponType').val(couponData['coupon_type']);
						$('#hd_coupon_amount').val(couponData['save_amount']);
						$('#txt_coupon_code').val(html.coupon);
							$('#loader').hide();

					}
					 else
					{
						//alert('yes');
						$('#mainBox').hide();
						$('#showCoupon').show();
						$('#couponDisplayBox').hide();
						$('#mainBoxMessage').hide();
						var message=html.apply_coupon['message'];
						 message = message.replace(/\.$/, '');

						// Final text like Blade output
						let finalText = message + '-' +html.coupon;
						$('#couponConstAmount').val(0);
						$('#couponMessage').html(finalText);
						$('#coupon_disocunt').html(0);
						$('#delivery_charges').html(html.delivery_charge);
						var finalTotal=Number($('#subtotal').html())+Number(html.delivery_charge);
						var finalTotalValue = finalTotal.toFixed(2);
						$('#total_amount').html(finalTotalValue);
						$('#finalTotalButton').html(finalTotalValue);
						$('#finalTotalButtonCOD').html(finalTotalValue);
						document.getElementById('total_cart_price').value = finalTotalValue;
						
						// Update COD button visibility
						updateCODButtonVisibility();
						$('#hd_coupon_amount').val(0);
						$('#txt_coupon_code').val('');
						$('#couponType').val();
						$('#hd_coupon_amount').val(0);
						console.log(finalText);
						$('#loader').hide();
					}
					updateSubtotal();
				 //$('#couponBox').html(html); // dynamically update checkout
				//alert('Coupon applied successfully!');
				})
				.catch(error => {
					console.error('Error:', error);
					//alert('Something went wrong!');
					$('#loader').hide();
				});
			}
			
			 
		
		
	
	
	

	
// Initialize date picker
// flatpickr("#delivery_date", {
//     dateFormat: "Y-m-d",
//     minDate: "today"
// });

const todayDubai = new Date(
  new Date().toLocaleString("en-US", { timeZone: "Asia/Dubai" })
);

flatpickr("#delivery_date", {
  dateFormat: "Y-m-d",
  minDate: todayDubai ,// hides all previous dates
  disableMobile: true,
});

// Function to check if wallet covers full amount and hide/show COD button
function updateCODButtonVisibility() {
    const codButton = document.getElementById('place-order-btn-cod');
    if (!codButton) return;
    
    // Get the final total amount (after wallet deduction)
    const finalTotalElement = document.getElementById('finalTotalButton');
    const finalTotal = finalTotalElement ? parseFloat(finalTotalElement.textContent.trim().replace(/[^\d.-]/g, '')) : 0;
    
    // If final total is 0 or less (wallet covers full amount), hide COD button
    if (finalTotal <= 0) {
        codButton.style.display = 'none';
    } else {
        codButton.style.display = 'block';
    }
}

// Payment method selection
document.addEventListener('DOMContentLoaded', () => {
    const cardDetails = document.querySelector('.card-details');
    const radios = document.querySelectorAll('input[name="payment_method"]');

    // Show by default if "card" is preselected
    const selected = document.querySelector('input[name="payment_method"]:checked');
    if (selected && selected.value === 'card') {
        cardDetails.style.display = 'block';
    }

    // Toggle when user changes payment method
    radios.forEach(radio => {
        radio.addEventListener('change', () => {
            if (radio.value === 'card') {
                cardDetails.style.display = 'block';
                cardDetails.style.animation = 'fadeIn 0.3s ease-in-out';
            } else {
                cardDetails.style.display = 'none';
            }
        });
    });
    
    // Check COD button visibility on page load
    setTimeout(() => {
        updateCODButtonVisibility();
    }, 500);
});


// Accordion functionality
const radios = document.querySelectorAll('.option input[type="radio"]');
radios.forEach(radio => {
    radio.addEventListener('change', function() {
        radios.forEach(r => r.closest('.option')?.classList.remove('active'));
        this.closest('.option')?.classList.add('active');
    });
});

// Function to check if wallet covers full amount and hide/show COD button
function updateCODButtonVisibility() {
    const codButton = document.getElementById('place-order-btn-cod');
    if (!codButton) return;
    
    // Get the final total amount (after wallet deduction)
    const finalTotalElement = document.getElementById('finalTotalButton');
    if (!finalTotalElement) return;
    
    const finalTotalText = finalTotalElement.textContent.trim();
    const finalTotal = parseFloat(finalTotalText.replace(/[^\d.-]/g, '')) || 0;
    
    // If final total is 0 or less (wallet covers full amount), hide COD button
    if (finalTotal <= 0) {
        codButton.style.display = 'none';
    } else {
        codButton.style.display = 'inherit';
    }
}

// Function to show coupon error message
function showCouponErrorMessage(message) {
    const errorMsg = document.getElementById('coupon-error-message');
    if (errorMsg) {
        errorMsg.textContent = message;
        errorMsg.style.display = 'block';
        errorMsg.style.width = '100%';
        errorMsg.style.clear = 'both';
        errorMsg.style.marginTop = '8px';
        // Hide message after 5 seconds
        setTimeout(() => {
            errorMsg.style.display = 'none';
        }, 5000);
    }
}

// Function to check if coupon is applied
function isCouponApplied() {
    const couponCode = document.getElementById('txt_coupon_code')?.value || document.getElementById('couponcodeText')?.value || '';
    const couponAmount = parseFloat(document.getElementById('hd_coupon_amount')?.value || 0);
    return couponCode.trim() !== '' || couponAmount > 0;
}

// Form validation function
function validateAndSubmitForm(paymentMethod) {
    // Set payment method
    const paymentMethodInput = document.getElementById('payment_method');
    if (paymentMethodInput) {
        paymentMethodInput.value = paymentMethod;
    }
    
    // Check if COD is selected and coupon is applied
    if (paymentMethod === 'COD' && isCouponApplied()) {
        showCouponErrorMessage('Coupon discounts is only valid for card payments.');
        return false; // Prevent form submission
    }

    @php
        $loggedInUser = session('userdata', []);
    @endphp

    @if(empty($loggedInUser))
        const requiredFields = ['email', 'name', 'phone', 'delivery_name', 'delivery_phone', 'delivery_date', 'delivery_address', 'time_slot'];
    @else
        const requiredFields = ['email', 'name', 'phone', 'delivery_date', 'time_slot', 'selected_address'];
    @endif

    let isValid = true;
    let firstInvalidField = null;

    requiredFields.forEach(field => {
        // Handle radio button group separately
        if (field === 'selected_address') {
            const radios = document.querySelectorAll(`[name="${field}"]`);
            const checked = Array.from(radios).some(r => r.checked);
            if (!checked) {
                isValid = false;
                if (!firstInvalidField && radios.length > 0) {
                    firstInvalidField = radios[0];
                }
                // Optional: highlight labels for the address radio buttons
                radios.forEach(r => r.classList.add('is-invalid'));
            } else {
                radios.forEach(r => r.classList.remove('is-invalid'));
            }
        } else {
            // Normal text/number/date inputs
            const input = document.querySelector(`[name="${field}"]`);
            if (!input || !input.value.trim()) {
                if (input) {
                    input.classList.add('is-invalid');
                    if (!firstInvalidField) firstInvalidField = input;
                }
                isValid = false;
            } else {
                if (input) input.classList.remove('is-invalid');
            }
        }
    });

    if (!isValid) {
        if (firstInvalidField) {
            //firstInvalidField.focus();
            //firstInvalidField.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
        return;
    }

    // ✅ Submit form if everything valid
    document.getElementById('unified-checkout-form').submit();
}

// Card Payment Button
// Card Payment Button
document.getElementById('place-order-btn').addEventListener('click', function(e) {
    e.preventDefault();
    validateAndSubmitForm('card');
});

// COD Payment Button
const codButton = document.getElementById('place-order-btn-cod');
if (codButton) {
    codButton.addEventListener('click', function(e) {
        e.preventDefault();
        
        // Check if coupon is applied
        if (isCouponApplied()) {
            showCouponErrorMessage('Coupon discounts is only valid for card payments.');
            return false; // Prevent form submission
        }
        
        validateAndSubmitForm('COD');
    });
    
    // Check visibility on page load
    setTimeout(() => {
        updateCODButtonVisibility();
    }, 1000);
}


// Apply coupon button (vanilla JS)
const applyCouponBtn = document.getElementById('apply-coupon');
if (applyCouponBtn) {
    applyCouponBtn.addEventListener('click', function() {
        const couponCode = document.getElementById('coupon_code').value;
        if (!couponCode) {
            alert('Please enter a coupon code');
            return;
        }

        // Use fetch API instead of jQuery
        fetch('https://www.byyu.com/apply-coupon', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                coupon_code: couponCode
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 1) {
                alert('Coupon applied successfully!');
                location.reload();
            } else {
                alert(data.message || 'Invalid coupon code');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Failed to apply coupon. Please try again.');
        });
    });
}

// Quantity buttons
document.querySelectorAll('.quantity-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        const cartItem = this.closest('.cart-item');
        const itemId = cartItem.dataset.itemId;
		//alert(itemId);
        const action = this.dataset.action;
        const quantitySpan = this.closest('.payment_product_qty_box').querySelector('.quantity');
        const itemTotalSpan = cartItem.querySelector('.item-total');
		
        let currentQty = parseInt(quantitySpan.textContent);
        var coupon_disocunt=0;
		var couponType=$('#couponType').val();
        if (action === 'increase') {
			
            currentQty++;
			//alert(currentQty);
			//alert(couponType);
			//if(couponType=='percentage')
			//{
			 	//coupon_disocunt=Number($('#couponConstAmount').val())*Number(currentQty);
			//}
			//else
			//{
				//coupon_disocunt=Number($('#coupon_disocunt').html());
			//}
				
        } else if (action === 'decrease' && currentQty > 0) {
			if(currentQty == 1){
				// Reload the page when trying to decrease from 1
				//location.reload();
				 coupon_disocunt=0;
			}
			//else
			//{
				 //if(couponType=='percentage')
				//{
			 		//coupon_disocunt=Number($('#couponConstAmount').val())/Number(currentQty);
				//}
				//else
				//{
					//coupon_disocunt=Number($('#coupon_disocunt').html());
				//}
			//}
            currentQty--;
        }
		
        
        // Update quantity in UI immediately
        quantitySpan.textContent = currentQty;
		
		

        
        // Get the price per item (from the item total divided by original quantity)
        const originalQty = parseInt(itemTotalSpan.dataset.originalQty || 1);
        const originalTotal = parseFloat(itemTotalSpan.dataset.originalTotal || itemTotalSpan.textContent);
        const pricePerItem = originalTotal / originalQty;
        
        // Update item total immediately
        const newItemTotal = pricePerItem * currentQty;
        itemTotalSpan.textContent = newItemTotal.toFixed(2);
        
        // Update subtotal immediately
        updateSubtotal();

		if (currentQty === 0) {
           cartItem.remove();   // remove that product div
			//alert('yes');
			$('#delivery_type_'+itemId).remove();
			deliveryTypeLoad();
			
            //return;              // stop further execution
        }
		
			
        // Store original values for future calculations
        itemTotalSpan.dataset.originalQty = currentQty;
        itemTotalSpan.dataset.originalTotal = newItemTotal;
        
              // Get delivery date and time from the form
              const deliveryDate = document.querySelector('input[name="delivery_date"]').value;
              const timeSlot = document.querySelector('select[name="time_slot"]').value;
              
              // Update via AJAX
              fetch('https://www.byyu.com/update-cart-item', {
                  method: 'POST',
                  headers: {
                      'Content-Type': 'application/json',
                      'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                  },
                  body: JSON.stringify({
                      product_id: itemId,
                      action: action,
                      delivery_date: deliveryDate,
                      time_slot: timeSlot,
                      quantity: currentQty,
                      price:pricePerItem,
					  
                  })
              })
        .then(response => response.json())
        .then(data => {
            console.log('Update cart response:', data);
            if (data.status === 1) {
				$('.item-count').html(data.cart_count);
				if(data.cart_count==0)
				{
					//alert('no more product');
					$('#productDetailsBox').hide();
					$('#productDetailsMsg').show();
					hidePaymentButton();
					remove_coupon();
				}
                // If API call succeeded, keep the UI changes
                console.log('Cart updated successfully');
				var couponCode= $('#couponcodeText').val();
				if(couponCode!='')
				{
					getCoupon();
				}
                //location.reload();
            } else {
                // If API call failed, show error but keep UI changes for now
                console.error('Cart update failed:', data.message);
                // Don't reload immediately - let user continue with their changes
                // You could show a toast notification here instead
            }
        })
        .catch(error => {
            console.error('Error:', error);
            // On error, reload to get correct state
           // location.reload();
        });
    });
});

// // Function to update subtotal and total
// function updateSubtotal() {
	
	
	
// 		//alert(coupon_disocunt);
	
// 	var couponType=$('#couponType').val();
//     //alert(coupon_disocunt);
//     let subtotal = 0;
//     document.querySelectorAll('.item-total').forEach(itemTotal => {
// 		//alert(itemTotal.textContent);
//         subtotal += parseFloat(itemTotal.textContent);
//     });
    
//     // Update subtotal display
//     const subtotalSpan = document.querySelector('.subtotal');
//     if (subtotalSpan) {
//         subtotalSpan.textContent = subtotal.toFixed(2);
//     }
//     var coupon_disocunt=0;
// 	var amountPer=$('#couponConstAmount').val();
	
// 		if(couponType=='percentage')
// 		{

// 			coupon_disocunt=Number((subtotal*amountPer)/100);

// 		}
// 		else
// 		{
// 			coupon_disocunt=amountPer;
// 		}
	
	
//     // Calculate delivery charge
//     let deliveryCharge = 0;
//     if (subtotal > 0 && subtotal < 100) {
//         deliveryCharge = 0;
//     }
    
//     // Update delivery charge display
//     const deliverySpan = document.querySelector('.delivery-fee');
//     if (deliverySpan) {
//         deliverySpan.textContent = deliveryCharge;
//     }
	
//     // Update total
//     const total = Number(subtotal) + Number(deliveryCharge) - Number(coupon_disocunt);
// 	//alert(total);
//     const totalSpan = document.querySelector('.total-amount');
//     if (totalSpan) {
//         totalSpan.textContent = total.toFixed(2);
//         document.getElementById('total_cart_price').value = total.toFixed(2);
// 		$('#coupon_disocunt').html(coupon_disocunt);
// 		$('#finalTotalButton').html(total.toFixed(2));
//         @if(session()->has('userdata'))
//         applyed_wallet();
//         @endif

//     }
	
	
// }

// Function to update subtotal and total
function updateSubtotal() {
	
	
	//alert('call from coupon');
		//alert(coupon_disocunt);
	
	var couponType=$('#couponType').val();
    //alert(coupon_disocunt);
    let subtotal = 0;
    document.querySelectorAll('.item-total').forEach(itemTotal => {
		//alert(itemTotal.textContent);
        subtotal += parseFloat(itemTotal.textContent);
    });
    
    // Update subtotal display
    const subtotalSpan = document.querySelector('.subtotal');
    if (subtotalSpan) {
        subtotalSpan.textContent = subtotal.toFixed(2);
    }
    var coupon_disocunt=0;
	var amountPer=$('#couponConstAmount').val();
	
		if(couponType=='percentage')
		{

			coupon_disocunt=Number((subtotal*amountPer)/100);

		}
		else
		{
			coupon_disocunt=amountPer;
		}
	
	
	// Update delivery charge display
	var deliveryCharge=0;
	async function fetchDeliveryCharge(subtotal) {
    try {
        // Wait for AJAX request to complete
        const data = await $.ajax({
            url: '/admin/api/deliveryCharges',
            type: 'POST',
            data: { mrp: subtotal }
        });

        //const deliveryCharge = data.data;
         if(subtotal!=0)
        {
           // alert('yes');
             deliveryCharge = data.data;
        }
        else
        {
            //alert('no');
             deliveryCharge = 0;
        }
        console.log('delivery_charge', deliveryCharge);
        //console.log('max_cart_value',data.max_cart_value);
        
        if(data.max_cart_value>0 && subtotal!=0)
		{
			$('#show_delivery_free_mesg').html('Add AED '+data.max_cart_value+' more to get free delivery');
		}
		else
		{
			$('#show_delivery_free_mesg').html('');
		}

        // Update the DOM
        const deliverySpan = document.querySelector('.delivery-fee');
        if (deliverySpan) {
            deliverySpan.textContent = deliveryCharge;
        }

        // Return the value in case you want to use it elsewhere
        return deliveryCharge;

    } catch (err) {
        console.error('Error fetching delivery charge:', err);
        return 0; // fallback
    }
}

// Usage example:
async function calculateTotal() {
    // Wait until deliveryCharge is fetched
    //deliveryCharge=await fetchDeliveryCharge(subtotal);
   if(couponType=='fixed' && coupon_disocunt==0 )
	{
		
      deliveryCharge=0;
      $('#show_delivery_free_mesg').html('');
	}
	else
	{
		deliveryCharge=await fetchDeliveryCharge(subtotal);
	}

    // Now deliveryCharge has the correct value
    const total = Number(subtotal) + Number(deliveryCharge) - Number(coupon_disocunt);
    console.log('Grand Total:', total);

    // Update DOM
    
	const totalSpan = document.querySelector('.total-amount');
    if (totalSpan) {
        totalSpan.textContent = total.toFixed(2);
        document.getElementById('total_cart_price').value = total.toFixed(2);
		$('#coupon_disocunt').html(coupon_disocunt);
		var totalValue = total.toFixed(2);
		$('#finalTotalButton').html(totalValue);
		$('#finalTotalButtonCOD').html(totalValue);
        @if(session()->has('userdata'))
        applyed_wallet();
        @else
        // Update COD button visibility after total calculation (for guest users)
        setTimeout(() => {
            updateCODButtonVisibility();
        }, 100);
        @endif

    }
}

	calculateTotal()
    
	
    // Update total
	//alert($('#wallet_amount').html());
	
    //const total = Number(subtotal) + Number(deliveryCharge) - Number(coupon_disocunt);
	//alert(total);
    
	
	
}

// Remove item buttons
document.querySelectorAll('.remove-item-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        if (confirm('Are you sure you want to remove this item?')) {
            const cartItem = this.closest('.cart-item');
            const itemId = cartItem.dataset.itemId;
            
            // Remove item from UI immediately
            cartItem.remove();
            
            // Update totals immediately
            updateSubtotal();
            
            // Update cart count
            const itemCountSpan = document.querySelector('.item-count');
			
            if (itemCountSpan) {
                const currentCount = parseInt(itemCountSpan.textContent);
                itemCountSpan.textContent = Math.max(0, currentCount - 1);
            }
            
            // Update via AJAX
            fetch('https://www.byyu.com/remove-cart-item', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    product_id: itemId
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.status !== 1) {
                    // If API call failed, reload to get correct state
                    location.reload();
                }
                // If successful, keep the UI changes we already made
            })
            .catch(error => {
                console.error('Error:', error);
                // On error, reload to get correct state
                location.reload();
            });
        }
    });
});

// Address selection functionality
document.querySelectorAll('input[name="selected_address"]').forEach(radio => {
    radio.addEventListener('change', function() {
        const addressId = this.value;
        const manualForm = document.getElementById('manual-address-form');
        
        if (this.checked) {
            // Hide manual form when saved address is selected
            if (manualForm) {
                manualForm.style.display = 'none';
            }
            
            // Fetch address details and populate hidden fields
            fetchAddressDetails(addressId);
        } else {
            // Show manual form when no saved address is selected
            if (manualForm) {
                manualForm.style.display = 'block';
            }
        }
    });
});

function fetchAddressDetails(addressId) {
    // AJAX call to get address details
    fetch(`/api/address/${addressId}`)
        .then(response => response.json())
        .then(data => {
            if (data.status === 1) {
                // Populate hidden fields with selected address
                const nameField = document.querySelector('input[name="delivery_name"]');
                const phoneField = document.querySelector('input[name="delivery_phone"]');
                const addressField = document.querySelector('textarea[name="delivery_address"]');
                
                if (nameField) nameField.value = data.data.name || '';
                if (phoneField) phoneField.value = data.data.phone || '';
                if (addressField) addressField.value = data.data.address || '';
            }
        })
        .catch(error => {
            console.error('Error fetching address details:', error);
        });
}
function removeFromCart1(itemId) {
    window.APP_URL = "{{ config('app.url') }}";

    // if (confirm('Are you sure you want to remove this item?')) {
        fetch('https://www.byyu.com/cart/remove', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({ varient_id: itemId })
        })
        .then(res => res.json())
        .then(data => {
            if (data.status === 1) {
               //location.reload(); // or update cart UI dynamically
				$('#product_'+itemId).remove();
				
				// Get delivery date and time from the form
              const deliveryDate = document.querySelector('input[name="delivery_date"]').value;
              const timeSlot = document.querySelector('select[name="time_slot"]').value;
              
              // Update via AJAX
              fetch('https://www.byyu.com/update-cart-item', {
                  method: 'POST',
                  headers: {
                      'Content-Type': 'application/json',
                      'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                  },
                  body: JSON.stringify({
                      product_id: itemId,
                      action: 'removeProduct',
                      delivery_date: deliveryDate,
                      time_slot: timeSlot,
                      quantity: 0,
                      price:0,
					  
                  })
              })
        .then(response => response.json())
        .then(data => {
            console.log('Update cart response:', data);
            if (data.status === 1) {
				$('.item-count').html(data.cart_count);
				if(data.cart_count==0)
				{
					//alert('no more product');
					$('#productDetailsBox').hide();
					$('#productDetailsMsg').show();
					hidePaymentButton();
					remove_coupon();
				}
                // If API call succeeded, keep the UI changes
                console.log('Cart updated successfully');
				var couponCode= $('#couponcodeText').val();
				if(couponCode!='')
				{
					getCoupon();
				}
                //location.reload();
            } else {
                // If API call failed, show error but keep UI changes for now
                console.error('Cart update failed:', data.message);
                // Don't reload immediately - let user continue with their changes
                // You could show a toast notification here instead
            }
        })
        .catch(error => {
            console.error('Error:', error);
            // On error, reload to get correct state
           // location.reload();
        });
				updateSubtotal();
				$('#delivery_type_'+itemId).remove();
				deliveryTypeLoad();
				
            } else {
                alert('Failed to remove item');
            }
        })
        .catch(err => console.error('Error:', err));
    //}
}

// function remove_coupon() {
//     const APP_URL = "{{ config('app.url') }}";  // get base URL from Laravel config

//     $.ajax({
//         url: `${APP_URL}remove-coupon`,  // use base URL dynamically
//         type: 'POST',
//         data: {
//             _token: '{{ csrf_token() }}'
//         },
//         success: function(response) {
//             if (response.status) {
//                 alert(response.message);
//                 // Optionally reload totals or UI
//                 location.reload(); // reloads page or update UI dynamically
//             } else {
//                // alert(response.message);
//             }
//         },
//         error: function(xhr) {
//             console.error('Error removing coupon:', xhr.responseText);
//         }
//     });
// }

function remove_coupon() {
	$('#couponcodeText').val('');
	$('.new_apply_btn_box_listing_cross').css('display', '');
	$('.offer-radio').prop('checked',false);
    const APP_URL = "{{ config('app.url') }}"; // get base URL from Laravel config
	$('#loader').show();
    $.ajax({
        url: `${APP_URL}remove-coupon`, // use base URL dynamically
        type: 'POST',
        data: {
            _token: '{{ csrf_token() }}'
        },
        success: function(response) {
            if (response.status) {
                // Swal.fire({
                //     title: 'Success!',
                //     text: response.message,
                //     icon: 'success',
                //     confirmButtonText: 'OK',
                //     timer: 2000,
                //     timerProgressBar: false,
                //     customClass: {
                //         popup: 'my-swal-popup',
                //         title: 'my-swal-title',
                //         confirmButton: 'my-swal-button'
                //     }
                // }).then(() => {
                //     location.reload(); // reload after alert closes
                // });
                //location.reload();
				$('#coupon_disocunt').html(0);
				$('#hd_coupon_amount').val(0);
						$('#txt_coupon_code').val('');
					
					var finalTotal=Number($('#subtotal').html());
					var finalTotalValue = finalTotal.toFixed(2);
					$('#total_amount').html(finalTotalValue);
					$('#finalTotalButton').html(finalTotalValue);
					$('#finalTotalButtonCOD').html(finalTotalValue);
					document.getElementById('total_cart_price').value = finalTotalValue;
					
					// Update COD button visibility
					updateCODButtonVisibility();
					$('#showCoupon').hide();
					$('#couponDisplayBox').hide();
					$('#couponcodeText').val('');
					$('#mainBox').hide();
					$('#loader').hide();
					$('#couponType').val('');
					$('#couponConstAmount').val(0);
					$('#couponMessage').html('');
					$('#coupon_message').html('');
            }
            updateSubtotal();
        },
        error: function(xhr) {
            console.error('Error removing coupon:', xhr.responseText);
        }
    });
}


// function applyed_wallet() {
//     // Get wallet balance and total amount
//     let wallet = parseFloat(document.getElementById("total_wallet_amount").value);
//     let total = parseFloat(document.getElementById("total_cart_price").value);
//     let payableAmountElement =document.querySelector('.total-amount');
//     let walletAmountElement =document.querySelector('.wallet-amount');
//     let walletCheckbox = document.getElementById("wallet_amount");

//     if (walletCheckbox.checked) {
//     // If wallet balance is greater than or equal to total
//     if (wallet >= total) {
//     payableAmountElement.textContent = "0";
//      $('#finalTotalButton').html(0);
//     walletAmountElement.textContent = total.toFixed(2);
//     document.getElementById('used_wallet_amount').value = total.toFixed(2);
//     }
//     else {
//     // Wallet covers partial amount
//     let remaining = total - wallet;
//     payableAmountElement.textContent = remaining.toFixed(2);  
//     walletAmountElement.textContent = wallet.toFixed(2);
//     $('#finalTotalButton').html(remaining.toFixed(2));
//     document.getElementById('used_wallet_amount').value = wallet.toFixed(2); 
//     } 
//     }else {
//     // Checkbox unchecked → revert to full amount
//     payableAmountElement.innerText = total.toFixed(2);
//     $('#finalTotalButton').html(total.toFixed(2));
//     walletAmountElement.textContent = 0;
//     document.getElementById('used_wallet_amount').value =0;
//     }
     
// }

// $('#wallet_amount1').on('change',function(){
	 
// 	let wallet = parseFloat(document.getElementById("total_wallet_amount").value);
//     let total = parseFloat(document.getElementById("total_cart_price").value);
//     let payableAmountElement =document.querySelector('.total-amount');
//     let walletAmountElement =document.querySelector('.wallet-amount');
//     let walletCheckbox = document.getElementById("wallet_amount1");
// 	let wallet_amount_final=parseFloat($('#wallet_amount_final').val());
// 	let couponAmount=$('#hd_coupon_amount').val() || 0;
// 	var subtotal=$('#subtotal').html();
// 		if (walletCheckbox.checked) 
// 		{
// 			$('#wallet_amount_final').show();
// 		}
// 		else
// 		{
// 			//alert(subtotal);
// 			//alert(couponAmount);
// 			var totalCoupon=parseFloat(subtotal)-parseFloat(couponAmount);
// 			$('#wallet_amount_final').hide();
// 			$('#wallet_amount_final').val('');
// 			payableAmountElement.innerText = (totalCoupon).toFixed(2);
// 		walletAmountElement.textContent = 0;
// 		document.getElementById('used_wallet_amount').value =0;
// 			$('#finalTotalButton').html((totalCoupon).toFixed(2));
// 			$('#wallet_change_value').html(wallet);
// 				$('#wallet_message').html('');
// 		}
// });
// function applyed_wallet() {
//     // Get wallet balance and total amount
	
//     let wallet = parseFloat(document.getElementById("total_wallet_amount").value);
//     let totalCart = parseFloat(document.getElementById("total_cart_price").value);
//     let payableAmountElement =document.querySelector('.total-amount');
//     let walletAmountElement =document.querySelector('.wallet-amount');
//     let walletCheckbox = document.getElementById("wallet_amount1");
// 	let wallet_amount_final=parseFloat($('#wallet_amount_final').val()) || 0;
// 	let couponAmount=parseFloat($('#hd_coupon_amount').val()) || 0;
// 	var subtotal=$('#subtotal').html();
// 	var walletDisplayAmount=parseFloat($('#total_wallet_amount').val());
// 	total=parseFloat(subtotal);
// 	//alert(total);
	
//     if (walletCheckbox.checked) {
// 		if(Number(wallet_amount_final<=wallet) && Number(wallet_amount_final<=totalCart))
		
// 		{
// 			payableAmountElement.textContent = ((total)-(wallet_amount_final)-(couponAmount)).toFixed(2);
// 			walletAmountElement.textContent = wallet_amount_final.toFixed(2);
// 			document.getElementById('used_wallet_amount').value =wallet_amount_final.toFixed(2);
// 			$('#finalTotalButton').html(parseFloat(total-wallet_amount_final-couponAmount).toFixed(2));
// 			$('#wallet_message').html('');
// 			var walletDeduct=(walletDisplayAmount-wallet_amount_final).toFixed(2);
// 			$('#wallet_change_value').html(walletDeduct);
			
// 		}
// 		else
// 		{
// 			$('#wallet_message').html('Please check wallet and total amount');
// 			$('#wallet_amount_final').val('');
// 			payableAmountElement.textContent = (total-couponAmount);
// 			walletAmountElement.textContent = '0.00';
// 			document.getElementById('used_wallet_amount').value=0;
// 			$('#finalTotalButton').html((total).toFixed(2));
// 			$('#wallet_change_value').html(walletDisplayAmount);
// 		}
//     // If wallet balance is greater than or equal to total
//     //if (wallet >= total) {
// 		//alert('yes');
//     //payableAmountElement.textContent = "0";
// 	//payableAmountElement.textContent = Number(total-wallet_amount_final);
//     //walletAmountElement.textContent = total.toFixed(2);
// 	//walletAmountElement.textContent = wallet_amount_final.toFixed(2);
//     //document.getElementById('used_wallet_amount').value = total.toFixed(2);
// 	//document.getElementById('used_wallet_amount').value = wallet_amount_final.toFixed(2);
//     //}
//     //else {
//     // Wallet covers partial amount
//     //let remaining = total - wallet;
//     //payableAmountElement.textContent = remaining.toFixed(2);  
//     //walletAmountElement.textContent = wallet.toFixed(2);
//     //document.getElementById('used_wallet_amount').value = wallet.toFixed(2); 
//     //} 
//     }else {
// 		//alert('yes');
//     // Checkbox unchecked → revert to full amount
//     payableAmountElement.innerText = total.toFixed(2);
//     walletAmountElement.textContent = 0;
//     document.getElementById('used_wallet_amount').value =0;
//     }
     
// }

// $('#wallet_amount1').on('change',function(){
	 
// 	let wallet = parseFloat(document.getElementById("total_wallet_amount").value);
//     let total = parseFloat(document.getElementById("total_cart_price").value);
//     let payableAmountElement =document.querySelector('.total-amount');
//     let walletAmountElement =document.querySelector('.wallet-amount');
//     let walletCheckbox = document.getElementById("wallet_amount1");
// 	let wallet_amount_final=parseFloat($('#wallet_amount_final').val());
// 	let couponAmount=$('#hd_coupon_amount').val() || 0;
// 	var subtotal=$('#subtotal').html();
// 		if (walletCheckbox.checked) 
// 		{
// 			$('#wallet_amount_final').show();
// 		}
// 		else
// 		{
// 			//alert(subtotal);
// 			//alert(couponAmount);
// 			var totalCoupon=parseFloat(subtotal)-parseFloat(couponAmount);
// 			$('#wallet_amount_final').hide();
// 			$('#wallet_amount_final').val('');
// 			payableAmountElement.innerText = (totalCoupon).toFixed(2);
// 		walletAmountElement.textContent = 0;
// 		document.getElementById('used_wallet_amount').value =0;
// 			$('#finalTotalButton').html((totalCoupon).toFixed(2));
// 			$('#wallet_change_value').html(wallet);
// 			//$('#total_cart_price').val(totalCoupon);
// 		}
// });
// function applyed_wallet() {
//     // Get wallet balance and total amount
// 	//alert('yes in function');
//     let wallet = parseFloat(document.getElementById("total_wallet_amount").value);
//     let totalCart = parseFloat(document.getElementById("total_cart_price").value);
//     let payableAmountElement =document.querySelector('.total-amount');
//     let walletAmountElement =document.querySelector('.wallet-amount');
//     let walletCheckbox = document.getElementById("wallet_amount1");
//   //alert(walletCheckbox.value);
// 	let wallet_amount_final=parseFloat($('#wallet_amount_final').val()) || 0;
// 	let couponAmount=parseFloat($('#hd_coupon_amount').val()) || 0;
// 	//alert(couponAmount);
// 	var subtotal=$('#subtotal').html();
// 	var walletDisplayAmount=parseFloat($('#total_wallet_amount').val());
// 	total=parseFloat(subtotal);
// 	var total_amount_final=$('#total_amount').val();
// 	//alert(total);
// 	//alert(wallet);
// 	//alert(totalCart);
// 	//alert(wallet_amount_final);
//     if (walletCheckbox.checked) {
//         //alert('yes');
// 		if(Number(wallet_amount_final<=wallet) && Number(wallet_amount_final<=totalCart))
		
// 		{
// 			payableAmountElement.textContent = ((total)-(couponAmount)-(wallet_amount_final)).toFixed(2);
// 			walletAmountElement.textContent = wallet_amount_final.toFixed(2);
// 			document.getElementById('used_wallet_amount').value =wallet_amount_final.toFixed(2);
// 			$('#finalTotalButton').html(parseFloat(total-couponAmount-wallet_amount_final).toFixed(2));
// 			$('#wallet_message').html('');
// 			var walletDeduct=(walletDisplayAmount-wallet_amount_final).toFixed(2);
// 			$('#wallet_change_value').html(walletDeduct);
// 			//$('#total_cart_price').val(((total)-(couponAmount)-(wallet_amount_final)).toFixed(2));
			
// 		}
// 		else
// 		{
// 		    //alert('in else');
// 			$('#wallet_message').html('Please check wallet and total amount');
// 			$('#wallet_amount_final').val('');
// 			payableAmountElement.textContent = (total-couponAmount);
// 			walletAmountElement.textContent = '0.00';
// 			document.getElementById('used_wallet_amount').value=0;
// 			$('#finalTotalButton').html((total-couponAmount).toFixed(2));
// 			$('#wallet_change_value').html(walletDisplayAmount);
// 			//$('#total_amount').html((total-couponAmount).toFixed(2));
// 			//$('#total_cart_price').val((total-couponAmount));
			
// 		}
    
//     }else {
// 		//alert('yes');
//     // Checkbox unchecked → revert to full amount
//   // $('#wallet_message').html('Please check wallet and total amount');
// 			$('#wallet_amount_final').val('');
// 			payableAmountElement.textContent = (total-couponAmount);
// 			walletAmountElement.textContent = '0.00';
// 			document.getElementById('used_wallet_amount').value=0;
// 			$('#finalTotalButton').html((total-couponAmount).toFixed(2));
// 			$('#wallet_change_value').html(walletDisplayAmount);
// 			//$('#total_amount').html((total-couponAmount).toFixed(2));
//     }
     
// }

$('#wallet_amount1').on('change',function(){
	 
	let wallet = parseFloat(document.getElementById("total_wallet_amount").value);
    let total = parseFloat(document.getElementById("total_cart_price").value);
    let payableAmountElement =document.querySelector('.total-amount');
    let walletAmountElement =document.querySelector('.wallet-amount');
    let walletCheckbox = document.getElementById("wallet_amount1");
	let wallet_amount_final=parseFloat($('#wallet_amount_final').val());
	let couponAmount=$('#hd_coupon_amount').val() || 0;
	var subtotal=$('#subtotal').html();
	var delivery=$('#delivery_charges').html();
	
		if (walletCheckbox.checked) 
		{
			$('#wallet_amount_final').show();
		}
		else
		{
			//alert(subtotal);
			//alert(couponAmount);
			var totalCoupon=parseFloat(subtotal)-parseFloat(couponAmount)+Number(delivery);
			$('#wallet_amount_final').hide();
			$('#wallet_amount_final').val('');
			payableAmountElement.innerText = (totalCoupon).toFixed(2);
		walletAmountElement.textContent = 0;
		document.getElementById('used_wallet_amount').value =0;
			var totalCouponValue = (totalCoupon).toFixed(2);
			$('#finalTotalButton').html(totalCouponValue);
			$('#finalTotalButtonCOD').html(totalCouponValue);
			$('#wallet_change_value').html(wallet);
			//$('#total_cart_price').val(totalCoupon);
			
			// Update COD button visibility
			updateCODButtonVisibility();
		}
});
function applyed_wallet() {
    // Get wallet balance and total amount
	//alert('yes in function');
    let wallet = parseFloat(document.getElementById("total_wallet_amount").value);
    let totalCart = parseFloat(document.getElementById("total_cart_price").value);
    let payableAmountElement =document.querySelector('.total-amount');
    let walletAmountElement =document.querySelector('.wallet-amount');
    let walletCheckbox = document.getElementById("wallet_amount1");
   //alert(walletCheckbox.value);
	let wallet_amount_final=parseFloat($('#wallet_amount_final').val()) || 0;
	let couponAmount=parseFloat($('#hd_coupon_amount').val()) || 0;
	//alert(couponAmount);
	var subtotal=$('#subtotal').html();
	var walletDisplayAmount=parseFloat($('#total_wallet_amount').val());
	total=parseFloat(subtotal);
	var total_amount_final=$('#total_amount').val();
	var delivery=$('#delivery_charges').html();
	//alert(delivery);
	//alert(total);
	//alert(wallet);
	//alert(totalCart);
	//alert(wallet_amount_final);
    if (walletCheckbox.checked) {
        //alert('yes');
		if(Number(wallet_amount_final<=wallet) && Number(wallet_amount_final<=totalCart))
		
		{
			payableAmountElement.textContent = ((total)-(couponAmount)-(wallet_amount_final)+Number(delivery)).toFixed(2);
			walletAmountElement.textContent = wallet_amount_final.toFixed(2);
			document.getElementById('used_wallet_amount').value =wallet_amount_final.toFixed(2);
			var finalTotalValue = parseFloat(total-couponAmount-wallet_amount_final+Number(delivery)).toFixed(2);
			$('#finalTotalButton').html(finalTotalValue);
			$('#finalTotalButtonCOD').html(finalTotalValue);
			$('#wallet_message').html('');
			var walletDeduct=(walletDisplayAmount-wallet_amount_final).toFixed(2);
			$('#wallet_change_value').html(walletDeduct);
			//$('#total_cart_price').val(((total)-(couponAmount)-(wallet_amount_final)).toFixed(2));
			
			// Update COD button visibility
			updateCODButtonVisibility();
		}
		else
		{
		    //alert('in else');
			$('#wallet_message').html('Please check wallet and total amount');
			$('#wallet_amount_final').val('');
			payableAmountElement.textContent = (total-couponAmount+Number(delivery));
			walletAmountElement.textContent = '0.00';
			document.getElementById('used_wallet_amount').value=0;
			var finalTotalValue = (total-couponAmount+Number(delivery)).toFixed(2);
			$('#finalTotalButton').html(finalTotalValue);
			$('#finalTotalButtonCOD').html(finalTotalValue);
			$('#wallet_change_value').html(walletDisplayAmount);
			//$('#total_amount').html((total-couponAmount).toFixed(2));
			//$('#total_cart_price').val((total-couponAmount));
			
			// Update COD button visibility
			updateCODButtonVisibility();
		}
    
    }else {
		//alert('yes');
    // Checkbox unchecked → revert to full amount
   // $('#wallet_message').html('Please check wallet and total amount');
			var finalTotalValue = (total-couponAmount+Number(delivery)).toFixed(2);
			$('#wallet_amount_final').val('');
			payableAmountElement.textContent = finalTotalValue;
			walletAmountElement.textContent = '0.00';
			document.getElementById('used_wallet_amount').value=0;
			$('#finalTotalButton').html(finalTotalValue);
			$('#finalTotalButtonCOD').html(finalTotalValue);
			$('#wallet_change_value').html(walletDisplayAmount);
			//$('#total_amount').html((total-couponAmount).toFixed(2));
			
			// Update COD button visibility
			updateCODButtonVisibility();
    }
     
}



</script>

<!-- flat discount start -->
<script>
    document.querySelector('.view_coupon_btnbox a').addEventListener('click', function(e) {
    e.preventDefault();

    const offerBox = document.getElementById('flat_offer_mainbox');
    
    if (offerBox.style.display === 'flex') {
        offerBox.style.display = 'none';
    } else {
        offerBox.style.display = 'flex';
    }
});

</script>
<script>
    document.getElementById("infoBtn").addEventListener("click", function () {
    const pop = document.getElementById("tooltipBox");

    if (pop.matches(":popover-open")) {
        pop.hidePopover();
    } else {
        pop.showPopover();
    }
});
</script>

<script>
function showPopup(icon) {
    const box = icon.parentElement;
    const popupId = box.getAttribute("data-popup");
    const popup = document.getElementById(popupId);
    document.querySelectorAll(".popup").forEach(p => p.style.display = "none");
    const rect = icon.getBoundingClientRect();
    popup.style.top = (rect.bottom + window.scrollY) + "px";
    popup.style.left = (rect.left + window.scrollX) + "px";
    popup.style.display = "block";
    document.removeEventListener("click", closeOnClickOutside);
    setTimeout(() => {
        document.addEventListener("click", closeOnClickOutside);
    }, 0);

    function closeOnClickOutside(e) {
        if (!popup.contains(e.target) && e.target !== icon) {
            popup.style.display = "none";
            document.removeEventListener("click", closeOnClickOutside);
        }
    }
}
</script>

<script>
    document.querySelectorAll('.flate_info_iconbox').forEach(function(icon) {
    icon.addEventListener('click', function(event) {
        event.stopPropagation(); // prevent label click
        event.preventDefault();  // prevent radio select
    });
});

</script>

<script>
	
	$(document).ready(function () {
		deliveryTypeLoad();
	});
	function deliveryTypeLoad()
	{
		//alert('yes');
		const getDeliveryTypes = () =>
        [...new Set($('.delivery_type_class').map(function () {
            return $(this).val();
        }).get())];

    const date = '';
//alert(getDeliveryTypes);

    console.log('deliverycheck', getDeliveryTypes());
	
	   getDeliveryType(getDeliveryTypes(), date);
	}

function handleDateChange(date) {
    getDeliveryType(
        [...new Set($('.delivery_type_class').map(function () {
            return $(this).val();
        }).get())],
        date
    );
}

	function getDeliveryType(delivery_type_array,date)
	{
		console.log(date);
		console.log(delivery_type_array);
		$('#time_slot').empty();
		$('#messageDelivery').html('');
		$.ajax({
			url: '/admin/api/delivery_type',
			type: 'POST',
			 contentType: 'application/json', // <-- important
			data: JSON.stringify({
			delivery_type_array: delivery_type_array,
			dateToPass:date,
		}),
			headers: {
				'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
			},
			success: function (response) {
				console.log('delivery_data',response);
				$('#delivery_date').val(response['Date']);
				console.log(response['type']);
				console.log(response['timeslotStatus']);
				var timeData='';
				if(response['timeslotStatus']=='yes' )
				{
					
					console.log('type 1 data:',response['time']);
					if(response['type']==1)
					{
							var timeSlots=response['time'];
							console.log('type 1 in if data:',response['time']);
							$.each(timeSlots,function(i,key){
								
							console.log('time to display',timeSlots);
							timeData='<option value="'+key.time_slots+'" >'+key.time_slots+'</option>';
							$('#time_slot').append(timeData);
						});					
					}
					else
					{
						
						console.log('else');
						var timeSlots = response.time;
						console.log('length check',timeSlots);
						
							$.each(timeSlots,function(i,key){
								console.log('time to display',key.time_slots);
								timeData='<option value="'+key.time_slots+'" >'+key.time_slots+'</option>';
								$('#time_slot').append(timeData);
							});
						

						
					}
				}
				
				
				$('#messageDelivery').html(response['message']);
			},
			error: function (xhr) {
				console.log(xhr.responseText);
			}
		});
	}



</script>
<!-- flat discount ends -->


@include('layout.footer')
@include('includes.map-modal')


