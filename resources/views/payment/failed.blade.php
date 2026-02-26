@include('layout.header')
<div class="middle_box width100">
        <section class="" style="position: relative;min-height: 500px">
                <div class="container" style="height:65vh;">
			<div class="row cart_empty_box h-100">
                                <div class="col-lg-12 text-center h-100">
                                        <div class="success_msg_inner h-100">
                                                <div class="success_msg_inner_box">
                                                        <span class="heading mb-3">Your payment is failed.</span>
                                                        <span style="font-size: 16px;">Please click on below button to continue</span>
                                                        <a href="{{url('/cart-summary')}}" class="red_button mt-3" style="text-decoration: none;">Retry Payment</a>
                                                </div>
                                        </div>
                                </div>
                        </div>
                </div>
        </section>
</div>                    
@include('layout.footer')