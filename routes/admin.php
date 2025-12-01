<?php

use App\Http\Controllers\Backend\AdvertisementController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Backend\ChefController;
use App\Http\Controllers\Backend\SliderController;
use App\Http\Controllers\Backend\BackendController;
use App\Http\Controllers\Backend\BloCategoryController;
use App\Http\Controllers\Backend\BlogPostController;
use App\Http\Controllers\Backend\BloTagController;
use App\Http\Controllers\Backend\CategoryController;
use App\Http\Controllers\Backend\ChooseusController;
use App\Http\Controllers\Backend\CounterController;
use App\Http\Controllers\Backend\CouponController;
use App\Http\Controllers\Backend\OrderController;
use App\Http\Controllers\Backend\PlatformController;
use App\Http\Controllers\Backend\ProductController;
use App\Http\Controllers\Backend\SettingController;
use App\Http\Controllers\Backend\TestimonialController;
use App\Models\BlogCategory;

// require __DIR__ . '/auth.php';
Route::get('/admin/login', [BackendController::class, 'adminlogin'])->name('admin.login');

Route::middleware(['auth', 'verified', 'role:admin'])->prefix('admin')->as('admin.')->group(function () {

    Route::controller(BackendController::class)->group(function () {
        Route::get('/dashboard', 'index')->name('dashboard');
        Route::post('/logout', 'logout')->name('logout');
        // admin account all routes
        Route::get('/profile', 'profile')->name('profile.edit');
        Route::put('/profile/update', 'profileupdate')->name('profile.update');
        Route::get('/password', 'password')->name('password.edit');
        Route::put('/password/update', 'passwordupdate')->name('password.update');

        Route::get('/live/chat', 'livechat')->name('live.chat');
        Route::post('/send/message', 'sendmessage')->name('send.message');
        Route::get('/select/chat/user', 'selectchatuser')->name('select.chat.user');
        Route::get('/fetch/message', 'fetchcmessage')->name('fetch.message');
    });

    // slider  all routes
    Route::get('/slider/status/{id}', [SliderController::class, 'status'])->name('slider.status');
    Route::resource('/slider', SliderController::class);

    // testimonial  all routes
    Route::get('/testimonial/status/{id}', [TestimonialController::class, 'status'])->name('testimonial.status');
    Route::resource('/testimonial', TestimonialController::class);

    // chooseus  all routes
    Route::get('/chooseus/status/{id}', [ChooseusController::class, 'status'])->name('chooseus.status');
    Route::resource('/chooseus', ChooseusController::class);

    // chef  all routes
    Route::get('/chef/status/{id}', [ChefController::class, 'status'])->name('chef.status');
    Route::resource('/chef', ChefController::class);

    // platform  all routes
    Route::get('/platform/status/{id}', [PlatformController::class, 'status'])->name('platform.status');
    Route::resource('/platform', PlatformController::class);

    // counter  all routes
    Route::get('/counter/status/{id}', [CounterController::class, 'status'])->name('counter.status');
    Route::resource('/counter', CounterController::class);

    // advertisement  all routes
    Route::get('/advertisement/status/{id}', [AdvertisementController::class, 'status'])->name('advertisement.status');
    Route::resource('/advertisement', AdvertisementController::class);

    // resturent category  all routes
    Route::get('/resturent-category/status/{id}', [CategoryController::class, 'status'])->name('resturent.category.status');
    Route::resource('/resturent-category', CategoryController::class);

    // product  all routes
    Route::controller(ProductController::class)->group(function () {
        Route::get('/product/status/{id}', 'status')->name('product.status');
        Route::get('/product/gallery/{id}', 'gallery')->name('product.gallery');
        Route::post('/product/gallery/store', 'gallerystore')->name('product.gallery.store');
        Route::delete('/product/gallery/delete/{id}', 'gallerydelete')->name('product.gallery.delete');
        Route::get('/product/gallery/status/{id}', 'gallerystatus')->name('product.gallery.status');
        Route::put('/product/gallery/update/{id}', 'galleryupdate')->name('product.gallery.update');

        Route::get('/product/size&option/{id}', 'sizeoption')->name('product.size.option');
        Route::post('/product/size&option/store', 'sizeoptionstore')->name('product.size.option.store');
        Route::delete('/product/size&option/delete/{id}', 'sizeoptiondelete')->name('product.size.option.delete');

        Route::post('/product/option/store', 'optionstore')->name('product.option.store');
        Route::delete('/product/option/delete/{id}', 'optiondelete')->name('product.option.delete');
    });
    Route::resource('/product', ProductController::class);




    // coupon  all routes
    Route::get('/coupon/status/{id}', [CouponController::class, 'status'])->name('coupon.status');
    Route::resource('/coupon', CouponController::class);

    // blog cateogry all route
    Route::get('/blog-category/status/{id}', [BloCategoryController::class, 'status'])->name('blog.category.status');
    Route::resource('/blog-category', BloCategoryController::class);

    // blog tag all route
    Route::get('/blog-tag/status/{id}', [BloTagController::class, 'status'])->name('blog.tag.status');
    Route::resource('/blog-tag', BloTagController::class);

    // blog-post  all routes
    Route::controller(BlogPostController::class)->group(function () {
        Route::get('/blog/status/{id}', 'status')->name('blog.status');
    });
    Route::resource('/blog', BlogPostController::class);

    Route::controller(OrderController::class)->group(function () {
        Route::get('/all/order', 'allorder')->name('all.order');
        Route::get('/cancel/order', 'cancelorders')->name('cancel.orders');
        Route::get('/pending/order', 'pendingorder')->name('pending.order');
        Route::get('/processing/order', 'processingorder')->name('processing.order');
        Route::get('/delivered/order', 'deliveredorder')->name('delivered.order');
        Route::get('/order/view/{id}', 'vieworder')->name('view.order');
        Route::get('/order/approve/{id}', 'approveorder')->name('approve.order');
        Route::get('/order/cancel/{id}', 'cancelorder')->name('cancel.order');
    });

    // settings all routes
    Route::controller(SettingController::class)->group(function () {
        Route::get('/setting', 'setting')->name('setting');

        Route::get('/general/setting', 'generalsetting')->name('general.setting');
        Route::put('/general/setting/update', 'generalsettingupdate')->name('general.setting.update');

        Route::get('/seo/setting', 'seosetting')->name('seo.setting');
        Route::put('/seo/setting/update', 'seosettingupdate')->name('seo.setting.update');

        Route::get('/smtp/setting', 'smtpsetting')->name('smtp.setting');
        Route::put('/smtp/setting/update', 'smtpsettingupdate')->name('smtp.setting.update');

        Route::get('/paypal/setting', 'paypalsetting')->name('paypal.setting');
        Route::put('/paypal/setting/update', 'paypalsettingupdate')->name('paypal.setting.update');

        Route::get('/stripe/setting', 'stripesetting')->name('stripe.setting');
        Route::put('/stripe/setting/update', 'stripesettingupdate')->name('stripe.setting.update');

        Route::get('/pusher/setting', 'pushersetting')->name('pusher.setting');
        Route::put('/pusher/setting/update', 'pushersettingupdate')->name('pusher.setting.update');
    });
});
