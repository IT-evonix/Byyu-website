@include('layout.header')
<div class="middle_box width100">
        <section class="" style="position: relative;min-height: 500px;">
                <div class="container" style="height:65vh;">
                        <div class="row cart_empty_box h-100">
                                <div class="col-lg-12 text-center h-100"> 
                                        <div class="success_msg_inner h-100">
                                                <div class="success_msg_inner_box">
                                                        <span class="heading mb-3">Your order has been successfully placed.</span> 
                                                <span style="font-size: 16px;">Please click on below button to continue</span>
                                                <a href="{{url('/myorders')}}" class="red_button mt-3" style="text-decoration: none;">My Orders</a>
                                                </div>
                                        </div>
                                </div>
                        </div>
                </div>
        </section>
</div>       

{{-- ⭐ GA4 PURCHASE EVENT --}}
@if(session('orderData'))
<script>
gtag("event", "purchase", {
    transaction_id: "{{ session('orderData')['order_unique_id'] ?? session('orderData')['order_id'] }}",
    value: {{ session('orderData')['total_price'] ?? 0 }},
    currency: "AED",
    items: [
        @foreach(session('orderData')['cart_items'] ?? [] as $item)
        {
            item_id: "{{ $item['varient_id'] }}",
            item_name: "{{ $item['product_name'] }}",
            price: {{ $item['product_price'] }},
            quantity: {{ $item['qty'] }}
        },
        @endforeach
    ]
});
</script>
@endif


@include('layout.footer')