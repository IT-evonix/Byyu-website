<div class="cart_mainbox" id="cart_mainbox">
    <div class="cart_close" onclick="cart_btn()">x</div>
    <div class="cart_mainbox_inner">
        <div class="row">
            <div class="col-lg-12 heading mb-4">Cart Summary</div>
        </div>
        <div class="row">
            <div class="col-lg-12 cart_subtotal mb-4" style="font-size: 18px; font-family: var(--font-outfit-medium);">Cart Subtotal: AED <span id="cart-total">0</span></div>
        </div>
        <div id="cart-items">
            <div class="row align-items-center mb-4">
                <div class="col-lg-12">
                    <p>Your cart is empty</p>
                </div>
            </div>
        </div>
        
        <div class="row mt-5">
            <div class="col-8 col-sm-6">
                <a class="my_cart_btn_with_line" href="{{ ENV('APP_URL') }}" style="text-transform: uppercase;">Continue Shopping</a>
            </div>
            <div class="col-4 col-sm-6 text-end">
                <a class="my_cart_btn" href="{{ route('checkout.unified') }}" style="text-transform: uppercase;">Checkout</a>
            </div>
        </div>
    </div>
</div>