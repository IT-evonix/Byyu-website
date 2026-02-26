<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Controller;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\GuestCartController;
use App\Http\Controllers\LoginController;    
     
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/clear-all', function () {
Artisan::call('config:cache');
Artisan::call('config:clear');
Artisan::call('route:clear');
Artisan::call('view:clear');
return "Cache, route, view, config is cleared";
});



//Home Controller Routes        
Route::get('/', [HomeController::class, 'index'])->middleware('block.iprange')->name('home');
Route::get('/new-index', [HomeController::class, 'newindex'])->middleware('block.iprange')->name('new-index');
Route::post('/cart/remove', [CartController::class, 'removeFromCart'])->middleware('block.iprange')->name('cart.remove');
Route::get('sendsms', [UserController::class, 'sendsms'])->middleware('block.iprange')->name('sendsms');


//Product Controller Routes
Route::get('category-listing', [ProductController::class, 'getCategories'])->middleware('block.iprange');
Route::get('product-details/{product_id}', [ProductController::class, 'getProductDetail'])->middleware('block.iprange');
// Route::get('product-list/{category_id}', [ProductController::class, 'index'])->middleware('block.iprange');
// Route::get('product-list/{category_id}/{subcategory_id?}/{event_id?}/{delivery_id?}', [ProductController::class, 'index'])->middleware('block.iprange');
Route::get('product-list/{category_id}/{subcategory_id?}/{event_id?}/{delivery_id?}/{special_id?}', 
    [ProductController::class, 'index']
)->middleware('block.iprange');
Route::get('event-product-list/{event_id}', [ProductController::class, 'eventProductListing'])->middleware('block.iprange');
Route::post('product-filter', [ProductController::class, 'productFilters'])->middleware('block.iprange');
Route::get('product-filter', [ProductController::class, 'getproductFilters'])->middleware('block.iprange');
Route::get('search', [ProductController::class, 'search'])->middleware('block.iprange');
Route::get('product-gift-now', [ProductController::class, 'productGiftNow'])->middleware('block.iprange');
Route::get('product-delivery-now', [ProductController::class, 'productGiftNowDelivery'])->middleware('block.iprange');


//Profile Controller Routes
Route::post('add-to-wishlist', [ProfileController::class, 'addToWishlist'])->middleware('block.iprange');
Route::post('add-to-wishlist', [ProfileController::class, 'addToWishlist'])->middleware('block.iprange');
Route::get('wishlist', [ProfileController::class, 'getWishlist'])->middleware('block.iprange');


//User Controller Routes
Route::get('applink', [UserController::class, 'applink'])->middleware('block.iprange')->name('applink');
Route::get('login', [UserController::class, 'login'])->middleware('block.iprange')->name('login');
Route::get('loginotp/{id?}', [UserController::class, 'loginotp'])->middleware('block.iprange')->name('loginotp');
Route::get('register/{id?}', [UserController::class, 'register'])->middleware('block.iprange')->name('register');
Route::get('logingoogle', [UserController::class, 'logingoogle'])->name('login.google');
Route::get('auth/google/callback', [LoginController::class, 'callback'])->name('callback');
Route::get('loginuser/{id}', [UserController::class, 'loginuser'])->middleware('block.iprange')->name('loginuser');
Route::get('logout', [UserController::class, 'logout'])->middleware('block.iprange')->name('logout');
Route::get('userprofile', [UserController::class, 'userprofile'])->middleware('block.iprange')->name('userprofile');
Route::post('delete-account', [UserController::class, 'deleteaccount'])->middleware('block.iprange')->name('deleteaccount');
Route::get('special-day', [UserController::class, 'specialday'])->middleware('block.iprange')->name('specialday');
Route::get('referralearn', [UserController::class, 'referralearn'])->middleware('block.iprange')->name('referralearn');
Route::get('wallet', [UserController::class, 'wallet'])->middleware('block.iprange')->name('wallet');
Route::get('faq', [UserController::class, 'faq'])->middleware('block.iprange')->name('faq');
Route::post('contact-us-submit', [UserController::class, 'contactus_submit'])->middleware('block.iprange')->name('contactussubmit');
Route::get('contact-us', [UserController::class, 'contactus'])->middleware('block.iprange')->name('contactus');
Route::get('corporategifts', [UserController::class, 'corporategifts'])->middleware('block.iprange')->name('corporategifts');
Route::get('refreshcaptcha', [UserController::class, 'refreshcaptcha'])->middleware('block.iprange')->name('refreshcaptcha');
Route::get('validatecaptcha', [UserController::class, 'validatecaptcha'])->middleware('block.iprange')->name('validatecaptcha');
Route::get('offers', [UserController::class, 'offers'])->middleware('block.iprange')->name('offers');
Route::get('coupons-list', [UserController::class, 'couponslist'])->middleware('block.iprange')->name('couponslist');
Route::get('updatemobilenumber/{updateField}', [UserController::class, 'updatemobilenumber'])->middleware('block.iprange')->name('updatemobilenumber');
Route::get('privacypolicy', [UserController::class, 'privacypolicy'])->middleware('block.iprange')->name('privacypolicy');
Route::get('termsconditions', [UserController::class, 'termsconditions'])->middleware('block.iprange')->name('termsconditions');
Route::get('comingsoon', [UserController::class, 'comingsoon'])->middleware('block.iprange')->name('comingsoon');
Route::get('privacypolicy.html', [UserController::class, 'privacypolicy'])->middleware('block.iprange')->name('privacypolicy');
Route::get('user-contact-us', [UserController::class, 'usercontactus'])->middleware('block.iprange')->name('usercontactus');
Route::get('myorders', [UserController::class, 'myorders'])->middleware('block.iprange')->name('myorders');
Route::get('orderd_deatils/{id}', [UserController::class, 'order_details'])->middleware('block.iprange')->name('orderd_deatils');
Route::post('loginsubmit', [UserController::class, 'loginsubmit'])->middleware('block.iprange')->name('loginsubmit');
Route::post('login', [LoginController::class, 'processLogin'])->middleware('block.iprange')->name('login.process');
Route::post('registeruser', [UserController::class, 'registeruser'])->middleware('block.iprange')->name('registeruser');
Route::post('loginotpsubmit', [UserController::class, 'loginotpsubmit'])->middleware('block.iprange')->name('loginotpsubmit');
Route::post('userprofilesubmit', [UserController::class, 'userprofilesubmit'])->middleware('block.iprange')->name('userprofilesubmit');
Route::get('specialdayadd/{id}', [UserController::class, 'specialdayadd'])->middleware('block.iprange')->name('specialdayadd');
Route::post('specialdaysubmit', [UserController::class, 'specialdaysubmit'])->middleware('block.iprange')->name('specialdaysubmit');
Route::get('useraddress', [UserController::class, 'address'])->middleware('block.iprange')->name('address');
Route::get('giftvoucher', [UserController::class, 'giftvoucher'])->middleware('block.iprange')->name('giftvoucher');
Route::post('redeemgiftvoucher', [UserController::class, 'redeemgiftvoucher'])->middleware('block.iprange')->name('redeemgiftvoucher');
Route::get('getmap/{addresstype}/{id}', [UserController::class, 'getmap'])->middleware('block.iprange')->name('getmap');
Route::get('address-new/{addresstype}/{id}', [UserController::class, 'addressnew'])->middleware('block.iprange')->name('addressnew');
Route::post('addaddress', [UserController::class, 'addaddress'])->middleware('block.iprange')->name('addaddress');
Route::get('deleteaddress/{id}', [UserController::class, 'deleteaddress'])->middleware('block.iprange')->name('deleteaddress');
Route::get('deletemember/{id}', [UserController::class, 'deletemember'])->middleware('block.iprange')->name('deletemember');
Route::get('updatemember', [UserController::class, 'updatemember'])->middleware('block.iprange')->name('updatemember');

//Guest Cart Routes (Separate from logged-in users)
Route::post('guest/add-to-cart', [GuestCartController::class, 'addToGuestCart'])->middleware('block.iprange')->name('guest.cart.add');
Route::get('guest/cart', [GuestCartController::class, 'showGuestCart'])->middleware('block.iprange')->name('guest.cart');
Route::get('guest/cart/show', [GuestCartController::class, 'getGuestCart'])->middleware('block.iprange')->name('guest.cart.show');
Route::post('guest/update-cart', [GuestCartController::class, 'updateGuestCartItem'])->middleware('block.iprange')->name('guest.cart.update');
Route::post('guest/remove-cart', [GuestCartController::class, 'removeGuestCartItem'])->middleware('block.iprange')->name('guest.cart.remove');
Route::get('guest/cart-count', [GuestCartController::class, 'getGuestCartCount'])->middleware('block.iprange')->name('guest.cart.count');
Route::get('guest/checkout', [GuestCartController::class, 'showGuestCheckout'])->middleware('block.iprange')->name('guest.checkout');

//Cart Controller Routes (For logged-in users only - UNCHANGED)
Route::post('add-to-cart', [CartController::class, 'addToCart'])->middleware('block.iprange')->name('cart.add');
Route::get('cart-summary', [CartController::class, 'getCartSummary'])->middleware('block.iprange')->name('cart');
Route::get('cart-count', [CartController::class, 'getCartCount'])->middleware('block.iprange')->name('cart.count');
Route::post('update-cart-item', [CartController::class, 'updateCartItem'])->middleware('block.iprange')->name('cart.update');
Route::post('remove-cart-item', [CartController::class, 'removeCartItem'])->middleware('block.iprange')->name('cart.remove');
Route::post('apply-coupon', [CartController::class, 'applyCoupon'])->middleware('block.iprange')->name('apply.coupon');
Route::get('address', [CartController::class, 'getAddress'])->middleware('block.iprange')->name('cartaddress');
Route::get('checkout', [CartController::class, 'getCheckoutDetails'])->middleware('block.iprange');
Route::get('checkout-unified', [CartController::class, 'showUnifiedCheckout'])->middleware('block.iprange')->name('checkout.unified');
Route::post('checkout-unified', [CartController::class, 'processUnifiedCheckout'])->middleware('block.iprange')->name('checkout.unified.process');
Route::post('payment-process', [CartController::class, 'proceedPayment'])->middleware('block.iprange');
Route::get('order-summary', [CartController::class, 'orderDetail'])->middleware('block.iprange');
Route::get('success', [CartController::class, 'success'])->middleware('block.iprange');
Route::get('failed', [CartController::class, 'failed'])->middleware('block.iprange');
Route::get('coupons', [CartController::class, 'viewCoupons'])->middleware('block.iprange');
Route::post('select-coupons', [CartController::class, 'selectCoupon'])->middleware('block.iprange');
Route::post('remove-coupon', [CartController::class, 'removeCoupon'])->middleware('block.iprange');

//kalyani 

// kalyani code 
Route::get('subcatFilter/{slug}',[ProductController::class,'subcatDisplay'])->middleware('block.iprange');
Route::post('subCatData',[ProductController::class,'subcatDataDisplay'])->name('subCatData')->middleware('block.iprange');


Route::view('/coming-soon', 'coming-soon')->name('coming.soon');
