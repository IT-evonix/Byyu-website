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
                <!-- <div class="col-lg-1"></div> -->
                <div class="col-lg-2">
                    @include('aboutuser/aboutuser-leftmenu')
                </div>
                <div class="col-lg-10">
                    <div class="user_rightside">
                        <div class="heading">
                            Your Orders
                        </div>
                        <hr>
                        <div class="div">
                            @foreach($orders as $order)
                                <div class="transaction_his_list">
                                    <a href="{{ url('/orderd_deatils/' . $order['cart_id']) }}">
                                        <div class="orderd_product_img">
                                            <img src="{{ str_replace('/api/', '/', env('BUNNY_NET_URL')) . $order['data'][0]['varient_image'] }}" class="img-fluid">
                                        </div>
                                        <div class="myorder_list">
                                            <div class="order_bottom_top">
                                                {{ $order['data'][0]['product_name'] }}
                                            </div>
                                            <div class="order_bottom_box">
                                                <div class="order_id_box">
                                                    Order ID: <b class="outfitfont">{{ $order['group_cart_id'] }}</b>
                                                </div>
                                                <div class="order_date_box">
                                                    Delivery Date: <b class="outfitfont">{{ $order['delivery_date'] }}</b>
                                                </div>
                                                <div class="order_time_box">
                                                    Time: <b class="outfitfont">{{ $order['time_slot'] }}</b>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="order_status_box">
                                            <div class="history_status" style="background-color: {{ $order['order_status'] == 'Pending' ? '#F5F5F5' : '#E6D5C3' }};">
                                                <b>Order Status</b>
                                                <span>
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
                                                </span> 
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

@include('layout/footer')
