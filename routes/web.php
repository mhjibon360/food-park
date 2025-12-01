<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Frontend\CartController;
use App\Http\Controllers\Frontend\CoponController;
use App\Http\Controllers\Backend\BackendController;
use App\Http\Controllers\Frontend\CouponController;
use App\Http\Controllers\Frontend\PayPalController;
use App\Http\Controllers\Frontend\AccountController;
use App\Http\Controllers\Frontend\FrontendController;
use App\Http\Controllers\Frontend\WishlistController;
use App\Http\Controllers\Frontend\StripePaymentController;

Route::controller(FrontendController::class)->group(function () {
    Route::get('/', 'index')->name('home.index');
    Route::get('/product/{slug}', 'details')->name('product.details');
    Route::get('/product-quick-view', 'productquickview')->name('product-quick-view');
    Route::get('/about', 'about')->name('about');
    Route::get('/shop', 'shop')->name('shop');
    Route::get('/chef', 'chef')->name('chef');
    Route::get('/blog', 'blog')->name('blog');
    Route::get('/blog/details/{slug}', 'blogdetails')->name('blog.details');
    Route::get('/contact', 'contact')->name('contact');
    Route::get('/checkout', 'checkout')->name('checkout')->middleware(['auth', 'verified']);
    Route::get('/checkout/content', 'checkoutcontent')->name('checkout.content');
    Route::get('/checkout/store', 'checkoutstore')->name('checkout.store');
    Route::get('/select/district', 'selectdistrict')->name('select.district');
    Route::get('/select/state', 'selectstate')->name('select.state');
    Route::get('/get/delivery/charge', 'getdeliverycharge')->name('get.delivery.charge');
    Route::get('/search/product', 'searchproduct')->name('search.product');
});

// cart all routes
Route::controller(CartController::class)->group(function () {
    Route::post('/add-to-cart', 'addToCart')->name('add.to.cart');
    Route::get('/my/cart', 'mycart')->name('my.cart');
    Route::get('/my/cart/content', 'mycartcontent')->name('my.cart.content');
    Route::get('/mini/cart', 'minicart')->name('mini.cart.content');
    Route::get('/cart/count', 'cartcount')->name('cart.count');
    Route::post('/remove/cart/item', 'removecartitem')->name('remove.cart.item');
    Route::post('/cart/qty/increment', 'cartqtyincrement')->name('cart.qty.increment');
    Route::post('/cart/qty/decrement', 'cartqtydecrement')->name('cart.qty.decrement');
    Route::post('/cart/clear', 'cartcleard')->name('cart.clear');
});

// wishlist all routes
Route::controller(WishlistController::class)->group(function () {
    Route::post('/add/wishlist', 'addwishlist')->name('add.wishlist');
});

Route::controller(CoponController::class)->group(function () {
    Route::get('coupon/apply', 'couponapplay')->name('coupon.apply');
    Route::get('coupon/calculation', 'couponcalculation')->name('coupon.calculation');
    Route::get('coupon/remove', 'couponremove')->name('coupon.remove');
});

Route::get('paypal', [PayPalController::class, 'index'])->name('paypal');
Route::get('paypal/payment', [PayPalController::class, 'payment'])->name('paypal.payment');
Route::get('paypal/payment/success', [PayPalController::class, 'paymentSuccess'])->name('paypal.payment.success');
Route::get('paypal/payment/cancel', [PayPalController::class, 'paymentCancel'])->name('paypal.payment/cancel');


Route::controller(StripePaymentController::class)->group(function () {
    Route::get('stripe', 'stripe')->name('stripe.payment');
    Route::post('stripe', 'stripePost')->name('stripe.post');
});





require __DIR__ . '/auth.php';

Route::middleware(['auth', 'verified', 'role:user'])->group(function () {
    Route::controller(AccountController::class)->group(function () {
        Route::get('/dashboard', 'index')->name('dashboard');
        Route::put('/profile/update', 'profileupdate')->name('profile.update');
        Route::put('/profile/photo/update', 'profilephotoupdate')->name('profile.photo.update');
        Route::put('/password/update', 'passwordupdate')->name('user.password.update');
        Route::get('/order/details/{id}', 'orderdetails')->name('order.details');
        Route::get('/order/track', 'ordertrack')->name('order.track');
        Route::get('/live/chat', 'livechat')->name('live.chat');
        Route::post('/send/message', 'sendmessage')->name('send.message');
        Route::get('/fetch/message', 'fetchmessage')->name('fetch.message');

        Route::post('/add/review', 'addreview')->name('add.review');
    });
});
