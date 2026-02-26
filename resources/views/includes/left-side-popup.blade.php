<div class="cart_mainbox" id="cart_mainbox">
    <div class="cart_close" onclick="cart_btn()">x</div>
    <div class="cart_mainbox_inner">
        <div class="row">
            <div class="col-lg-12 heading m_new_cart_heading mb-2">Cart Summary</div>
        </div>
        <div class="row">
            <div class="col-lg-12 cart_subtotal mb-5" style="font-size: 16px; font-family: var(--font-outfit-medium);">Cart Subtotal: AED <span id="cart-total">0</span></div>
        </div>
        <div id="cart-items">
            <div class="row align-items-center mb-4">
                <div class="col-lg-12">
                    <p>Your cart is empty</p>
                </div>
            </div>
        </div>
        
        <div class="row mt-5">
            <div class="col-lg-12">
                <div class="m_new_cart_btn_mainbox">
                    <div>
                        <a class="my_cart_btn" href="{{ route('checkout.unified') }}" style="text-transform: uppercase;" id="checkoutButton">Checkout</a>
                    </div>
                    <div>
                        <a class="my_cart_btn_with_line" href="{{ ENV('APP_URL') }}" style="text-transform: uppercase;">Continue Shopping</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>