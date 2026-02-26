@include('layout/header')

<main class="middle_box">
    <section class="aboutuser_pages">
        <div class="container">
            <div class="row">
                <div class="col-lg-2">
                    
                </div>
                <div class="col-lg-10">
                    <div class="profile_name_heading">
                        <?php
                        $loggedInUser = session()->get('userdata', []);
                        $Username=$loggedInUser['name'];
                        ?>
                        <div class="heading m-0">
                            Welcome<span> {{$Username}}</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-2">
                    @include('aboutuser/aboutuser-leftmenu')
                </div>
                @foreach ($orderDetails as $order)
                <div class="col-lg-10 order_details_main">
                    <div class="user_rightside">
                        <div class="heading">
                            Order Details
                        </div> 
                        <hr>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="shipping_address_box">
                                    <div class="order_details_box">
                                        <div class="order_detailsimg">
                                            <img src="{{ str_replace('/api/', '/', env('BUNNY_NET_URL')) . $order['data']['varient_image'] }}" class="img-fluid">
                                        </div>
                                        <div class="order_detailmiddle">
                                            <div class="orderdetailstop">
                                                <div class="sub_heading">
                                                    {{ $order['data']['product_name'] }}
                                                </div>
                                            </div>
                                            <div class="orderdetails1">
                                                <p> <span>Order Status:</span>                                                    
                                                    @if ($order['order_status'] == 'Pending')
                                                        Placed
                                                    @elseif ($order['order_status'] == 'Processing')
                                                        Processing
                                                    @elseif ($order['order_status'] == 'Out_For_Delivery')
                                                        Out For Delivery
                                                    @elseif ($order['order_status'] == 'Ready_For_Pickup')
                                                        Ready For Pickup
                                                    @elseif ($order['order_status'] == 'Completed')
                                                        Completed
                                                    @elseif ($order['order_status'] == 'Refund')
                                                    Refund
                                                    @elseif ($order['order_status'] == 'Cancelled')
                                                    Cancelled
                                                    @else
                                                        Unknown Status
                                                    @endif
                                                </p>
                                                <p><span>Expected by:</span>{{ $order['delivery_date'] }}</p>
                                                <p><span>Qty:</span>{{ $order['data']['qty'] }}</p>
                                                <p><span>Amount:</span> AED {{ $order['data']['qty']*$order['data']['price'] }}</p>
                                            </div>
                                            <div class="orderdetails2">
                                                <p><span>Order Date:</span> {{ $order['order_date'] }}</p>
                                                <p><span>Order ID:</span> {{ $order['group_cart_id'] }}</p>
                                                <p><span>Order total:</span> AED {{ $order['total_products_mrp'] }}</p>
                                            </div>
                                            
                                        </div>
                                        <div class="order_detaillast">
                                            <div class="sub_heading">Shipping Address:</div>
                                            <p><span>Delivery To:</span> {{ $order['user_name'] }}</p>
                                            <div class="shippingaddress_box">
                                                <span>Address:</span> {{ $order['delivery_address'] }}
                                            </div>
                                        </div>                                        
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="order_track_sec">
                            <div class="sub_heading">Order Track:</div>
                            <div class="track_list_main">
                                <div class="track_list {{ in_array($order['order_status'], ['Pending', 'Processing', 'Ready_For_Pickup', 'Out_For_Delivery', 'Completed', 'Refund']) ? 'track_list_selected' : '' }}">
                                    <div class="track_list_arrow"><img src="{{ asset('assets/images/user_profile_pages/check-mark.webp') }}"></div>
                                    <div class="track_list_text"><span>Order<br>Placed</span></div>
                                </div>
                                <div class="track_list_sept"></div>

                                <div class="track_list {{ in_array($order['order_status'], ['Processing', 'Ready_For_Pickup', 'Out_For_Delivery', 'Completed', 'Refund']) ? 'track_list_selected' : '' }}">
                                    <div class="track_list_arrow"><img src="{{ asset('assets/images/user_profile_pages/check-mark.webp') }}"></div>
                                    <div class="track_list_text"><span>Order<br>Processed</span></div>
                                </div>
                                <div class="track_list_sept"></div>

                                <div class="track_list {{ in_array($order['order_status'], ['Ready_For_Pickup', 'Out_For_Delivery', 'Completed', 'Refund']) ? 'track_list_selected' : '' }}">
                                    <div class="track_list_arrow"><img src="{{ asset('assets/images/user_profile_pages/check-mark.webp') }}"></div>
                                    <div class="track_list_text"><span>Ready For<br>PickUp</span></div>
                                </div>
                                <div class="track_list_sept"></div>

                                <div class="track_list {{ in_array($order['order_status'], ['Out_For_Delivery', 'Completed', 'Refund']) ? 'track_list_selected' : '' }}">
                                    <div class="track_list_arrow"><img src="{{ asset('assets/images/user_profile_pages/check-mark.webp') }}"></div>
                                    <div class="track_list_text"><span>Out For<br>Delivery</span></div>
                                </div>
                                <div class="track_list_sept"></div>

                                <div class="track_list {{ in_array($order['order_status'], ['Completed', 'Refund']) ? 'track_list_selected' : '' }}">
                                    <div class="track_list_arrow"><img src="{{ asset('assets/images/user_profile_pages/check-mark.webp') }}"></div>
                                    <div class="track_list_text"><span>Order<br>Completed</span></div>
                                </div>
                                @if ($order['order_status'] == 'Refund')
                                    <div class="track_list_sept"></div>
                                    <div class="track_list track_list_selected">
                                        <div class="track_list_arrow"><img src="{{ asset('assets/images/user_profile_pages/check-mark.webp') }}"></div>
                                        <div class="track_list_text"><span>Order<br>Return</span></div>
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="payment_summary_box">
                            <div class="sub_heading">Payment Summary:</div>
                            <div class="payment_summary_inner">                                    
                                    <div class="payment_summarytext"><span>Payment Method:</span> {{ $order['payment_method'] }}</div>
                                    @if ($order['discountonmrp'] > 0)
                                    <div class="payment_summarytext"><span>Discount price:</span> AED {{ $order['discountonmrp'] }}</div>
                                    @endif
                                    <!-- <div class="col-lg-6 mb-1">Coupon Discount: <b style="color: #26b312;">{{ $order['coupon_discount'] }} AED</b></div> -->
                                    @if ($order['coupon_discount'] > 0 && $order['coupon_id'])
                                        <div class="payment_summarytext"><span>Coupon Discount:</span> AED {{ $order['coupon_discount'] }}</div>
                                    @endif
                                    <div class="payment_summarytext"><span>Delivery fees:</span> AED {{ $order['delivery_charge'] }}</div>
                                    <div class="payment_summarytext" ><span>Total:</span> AED {{ $order['total_products_mrp'] }}</div>
                            </div>
                        </div>
                    </div>
                </div>                
                @endforeach
            </div>
        </div>
        <div class="profile_leftbox"></div>
    </section>
</main>
@include('layout/footer')
