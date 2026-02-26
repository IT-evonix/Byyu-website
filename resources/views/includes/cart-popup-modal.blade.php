
<div class="modal fade product_popup_main" id="addToCartModal" tabindex="-1" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-body">
                <div class="product_modal_mainbox">
                    <!--<div class="product_modal_firstbox">-->
                    <!--    <h2 class="product_modal_heading">-->
                    <!--        Cart Subtotal: <span id="modal-cart-total">AED 0</span>-->
                    <!--    </h2>-->
                    <!--    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>-->
                    <!--</div>-->
                    <div class="product_modal_secondbox">
                        <div class="new_payment_listing">
                            <div class="new_payment_list_headingbox">
                                <h2 class="heading m-0">Add On</h3>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="new_payment_list_content">
                                <div class="swiper mySwiper">
                                    <div class="swiper-wrapper new_swiper_wraper" id="addon-products-container">
                                        <div class="swiper-slide" id="addon-loading">
                                            <div class="text-center p-4">
                                                <p>Loading add-ons...</p>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Optional navigation -->
                                    <!-- <div class="my_swipper_new_btn">
                                        <div class="swiper-button-next">
                                        <svg width="24" height="24" viewBox="0 0 24 24">
                                            <path d="M8 4l8 8-8 8" stroke="#8B4A26" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </div>
                                    <div class="swiper-button-prev">
                                        <svg width="24" height="24" viewBox="0 0 24 24">
                                            <path d="M16 4l-8 8 8 8" stroke="#8B4A26" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </div>
                                    </div>
                                    </div>
                                    </div> -->
                                <!-- <div class="owl-addon_popup" id="addon-products-container">
                                    <div class="item" id="addon-loading">
                                        <div class="text-center p-4">
                                            <p>Loading add-ons...</p>
                                        </div>
                                    </div>
                                </div> -->
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <!-- <div class="col-lg-3"></div> -->
                        <div class="col-lg-12">
                            <div class="product_modal_thirdbox">
                                <div class="pop_up_btn_box">
                                    <div class="new_payment_right_fifthbox m_new_new_payment_right_fifthbox  mt-4 mb-0">
                                        <a href="javascript:void(0)" data-bs-dismiss="modal">
                                            <div class="popup_model_btn_icon_box">
                                                <img src="{{ asset('assets/images/home/contineue-shopping-icon2.png') }}"
                                                    alt="Continue Shopping" class="img-fluid">
                                            </div>
                                            <div>Continue Shopping</div>
                                        </a>
                                    </div>
                                    <div class="new_payment_right_fifthbox mt-4 mb-0">
                                        <a href="{{ route('checkout.unified') }}">
                                            <div class="popup_model_btn_icon_box">
                                                <img src="{{ asset('assets/images/home/details-cart-icon.png') }}"
                                                    alt="Checkout" class="img-fluid">
                                            </div>
                                            <div>CHECKOUT</div>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                </div>
            </div>
        </div>
    </div>
</div>
<script>
// Function to fetch and display add-on products
function loadAddonProducts() {
    const addonContainer = document.getElementById('addon-products-container');
    const loadingElement = document.getElementById('addon-loading');
    
    // API URL
    const apiUrl = '{{ env("NODE_APP_NEW_URL") }}addon_products';
    
    // Prepare request body based on user type
    const isLoggedIn = {{ session()->has('userdata') ? 'true' : 'false' }};
    
    let requestBody = {
        platform: 'web',
        limit: 50,
        user_type: isLoggedIn ? 'user' : 'guest'
    };
    
    // Add user-specific parameters
    if (isLoggedIn) {
        requestBody.user_id = '{{ session("userdata.id", "") }}';
    } else {
        // Guest user - get product name
        // First try to get from window.currentProductName (set on product details page)
        if (window.currentProductName) {
            requestBody.product_name = window.currentProductName;
        } 
        // Otherwise try to get the last added product name from the cart
        else if (window.cart && window.cart.length > 0) {
            const lastProduct = window.cart[window.cart.length - 1];
            requestBody.product_name = lastProduct.name;
        }
    }
    
    console.log('Fetching add-ons with params:', requestBody);
    
    // Fetch add-on products from API
    fetch(apiUrl, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify(requestBody)
    })
        .then(response => response.json())
        .then(data => {
            console.log('Add-on products loaded:', data);
            
            // Remove loading element
            if (loadingElement) {
                loadingElement.remove();
            }
            
            // Check if we have products
            if (data && data.data && data.data.length > 0) {
                // Clear container
                addonContainer.innerHTML = '';
                
                // Loop through products and create carousel items
                data.data.forEach(product => {
                    const productSlug = product.product_name.toLowerCase().replace(/\s+/g, '-') + '-' + product.product_id;
                    const productImage = product.product_image.startsWith('http') ? product.product_image : '{{ env("BUNNY_NET_URL") }}' + product.product_image;
                    
                    const itemHTML = `
                        <div class="swiper-slide">
                            <div class="add_on_popup_listing">
                                <div class="add_on_popup_img">
                                    <img src="${productImage}" alt="${product.product_name}" class="img-fluid">
                                </div>
                                <div class="add_on_popup_viewbtn">
                                    <a href="javascript:void(0)" id="addon-btn-${product.product_id}" onclick="addAddonOnly('${product.varient_id}', '${product.product_name.replace(/'/g, "\\'")}', '${product.price}', '${product.product_image}', '${product.delivery}',this)">
                                        ADD
                                    </a>
                                </div>
                            </div>
                            <div class="add_on_popup_price_box">
                                AED ${product.price}
                            </div>
                        </div>
                    `;
                    
                    addonContainer.innerHTML += itemHTML;
                });
                
                // Initialize or refresh Owl Carousel
                if (typeof $.fn.owlCarousel !== 'undefined') {
                    $('.owl-addon_popup').owlCarousel('destroy');
                    $('.owl-addon_popup').owlCarousel({
                        loop: true,
                        margin: 10,
                        nav: true,
                        dots: false,
                        responsive: {
                            0: {
                                items: 2
                            },
                            576: {
                                items: 3
                            },
                            768: {
                                items: 3
                            },
                            992: {
                                items: 3
                            },
                            1200: {
                                items: 6
                            }
                        }
                    });
                }
            } else {
                addonContainer.innerHTML = '<div class="item"><div class="text-center p-4"><p>No add-ons available</p></div></div>';
            }
        })
        .catch(error => {
            console.error('Error loading add-on products:', error);
            if (loadingElement) {
                loadingElement.innerHTML = '<div class="text-center p-4"><p>Failed to load add-ons</p></div>';
            }
        });
}

// Function to update modal cart total
function updateModalCartTotal() {
    setTimeout(function() {
        const cart = window.cart || [];
        const totalPrice = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
        const modalCartTotalElement = document.getElementById('modal-cart-total');
        if (modalCartTotalElement) {
            modalCartTotalElement.textContent = 'AED ' + totalPrice.toFixed(0);
            console.log('Updated modal cart total:', totalPrice);
        }
    }, 500);
}

// Function to add addon product without opening modal again
function addAddonOnly(varientId, productName, price, productImage, delivery,buttonElement) {
    
    console.log('Adding addon only (no modal):', {varientId, productName, price, productImage});
    
    const isLoggedIn = {{ session()->has('userdata') ? 'true' : 'false' }};
    
    // Function to update button text
    const updateButtonText = () => {
        if (buttonElement) {
            buttonElement.textContent = 'Added to Cart';
            buttonElement.style.pointerEvents = 'none';
            buttonElement.style.opacity = '0.7';
        }
    };
    
    // Handle based on user type
    if (isLoggedIn) {
        // Logged-in user: Call add to cart API
        console.log('Logged-in user: Adding addon with varient_id:', varientId);
        
        const userId = '{{ session("userdata.id") }}';
        const apiUrl = '{{ env("NODE_APP_URL") }}add_to_cart';
        
        fetch(apiUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                user_id: userId,
                varient_id: varientId,
                qty: 1
            })
        })
        .then(response => response.json())
        .then(data => {
            console.log('Logged-in user add to cart API response:', data);
            
            if (data.status === 1 || data.status === '1') {
                // Initialize cart if it doesn't exist
                if (!window.cart) {
                    window.cart = [];
                }
                
                const existingItem = window.cart.find(item => item.id === varientId);
                
                if (existingItem) {
                    existingItem.quantity += 1;
                    console.log('Updated quantity for existing addon:', existingItem);
                } else {
                    const newItem = {
                        id: varientId,
                        name: productName,
                        price: parseFloat(price),
                        image: productImage.startsWith('http') ? productImage : '{{ env("BUNNY_NET_URL") }}' + productImage,
                        quantity: 1,
                        delivery:delivery,
                    };
                    window.cart.push(newItem);
                    console.log('Added new addon to cart:', newItem);
                }
                
                // Update displays
                if (typeof window.updateCartDisplay === 'function') {
                    window.updateCartDisplay();
                }
                
                // Update modal total and button
                updateModalCartTotal();
                updateButtonText();
            } else {
                console.error('Failed to add addon for logged-in user:', data.message);
            }
        })
        .catch(error => {
            console.error('Error adding addon to cart for logged-in user:', error);
        });
    } else {
        //alert(delivery);
        // Guest user: Call API first, then update local cart
        console.log('Guest user: Adding addon via API');
        fetch('https://www.byyu.com/guest/add-to-cart', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                product_id: varientId, 
                product_name: productName,
                product_price: parseFloat(price),
                product_image: productImage,
                quantity: 1,
                delivery: delivery
            })
        })
        .then(response => response.json())
        .then(data => {
            console.log('Guest cart API response:', data);
            if (data.status === 1) {
                // Initialize cart if it doesn't exist
                if (!window.cart) {
                    window.cart = [];
                }
                
                const existingItem = window.cart.find(item => item.id === varientId);
                if (existingItem) {
                    existingItem.quantity += 1;
                } else {
                    window.cart.push({
                        id: varientId,
                        name: productName,
                        price: parseFloat(price),
                        image: productImage.startsWith('http') ? productImage : '{{ env("BUNNY_NET_URL") }}' + productImage,
                        quantity: 1
                    });
                }
                
                // Update displays
                if (typeof window.updateCartDisplay === 'function') {
                    window.updateCartDisplay();
                }
                
                // Update modal total and button
                updateModalCartTotal();
                updateButtonText();
            } else {
                console.error('Failed to add addon:', data.message);
            }
        })
        .catch(error => {
            console.error('Error adding addon to cart:', error);
        });
    }
}

// Load add-on products when modal is shown
document.getElementById('addToCartModal').addEventListener('show.bs.modal', function () {
    loadAddonProducts();
});
</script>

<!-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css" />
<script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script> -->

<script>
// let swiper;

// $('#addToCartModal').on('shown.bs.modal', function () {
//     // Initialize Swiper only once
//     if (!swiper) {
//         swiper = new Swiper('.mySwiper', {
//             slidesPerView: 3,
//             spaceBetween: 20,
//             navigation: {
//                 nextEl: '.swiper-button-next',
//                 prevEl: '.swiper-button-prev',
//             },
//             breakpoints: {
//                 320: { slidesPerView: 2 },
//                 576: { slidesPerView: 3 },
//                 768: { slidesPerView: 3 },
//                 992: { slidesPerView: 5 },
//                 1200: { slidesPerView: 6 }
//             }
//         });
//     } else {
//         swiper.update(); // Recalculate slides when modal reopens
//     }
// });
</script>


