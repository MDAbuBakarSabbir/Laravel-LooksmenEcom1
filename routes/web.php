<?php

use App\Http\Controllers\AddressController;
use App\Http\Controllers\admin\GeneralWebSettingsController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\FrontCategoryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::middleware(['maintainance'])->group(function () {

    Route::get('/dashboard', [HomeController::class, 'userDash'])->middleware(['auth', 'verified'])->name('dashboard');
    Route::get('/', [HomeController::class, 'home'])->name('home');

    Route::middleware('auth')->group(function () {
        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

        // Route::controller(ProfileController::class)->group(function(){
            Route::get('/purchase-history',[ProfileController::class,'purchaseHistory'])->name('purchaseHistory');
            Route::get('/wishlist',[ProfileController::class,'wishlist'])->name('wishlist');
            Route::get('/compare',[ProfileController::class,'compare'])->name('compare');
            Route::get('/conversation',[ProfileController::class,'conversation'])->name('conversation');
            Route::get('/my-wallet',[ProfileController::class,'myWallet'])->name('myWallet');
            Route::get('/support-ticket',[ProfileController::class,'supportTicket'])->name('supportTicket');
        // });
        Route::delete('/profile', [ProfileController::class, 'sellerChat'])->name('seller.chat');
    });

    Route::controller(CartController::class)->group(function () {
        Route::get('/cart/view', 'cartView')->name('cartView');

        Route::post('/cart/add', 'addToCart')->name('cart.add');
        Route::get('/cart/show-modal', 'showModal')->name('cart.showModal');
        Route::post('/cart/update', 'updateCart')->name('cart.update');
        Route::post('/cart/remove', 'removeFromCart')->name('cart.remove');
        Route::get('/cart/count', 'getCartCount')->name('cart.count');
    });
    Route::controller(CheckoutController::class)->group(function () {
        Route::match(['get', 'post'],'/checkout',  'checkout')->name('checkout');
        Route::post('/checkout/coupon-apply',  'applyCoupon')->name('coupon.apply');
        Route::post('/check-customer-fraud',  'checkFraud')->name('check.fraud');

        Route::post('/storeIncompleteOrder',  'storeIncompleteOrder')->name('order.incomplete.store');
        Route::post('/storeOrder', 'storeOrder')->name('order.store');



        Route::post('/bkashPayment', 'bkashPayment')->name('bkash.payment');
        Route::get('/bkash/callback','bkashCallback')->name('bkash.callback');
        Route::post('/bkash/refund/{id}','bkashRefund')->name('bkash.refund');



        Route::post('/othersPayment', 'othersPayment')->name('others.payment');
        // Route::post('/ssl/pay', 'initPayment')->name('ssl.pay');
        Route::post('/ssl/success', 'success')->name('ssl.success');
        Route::post('/ssl/fail', function(){ return redirect()->route('checkout')->with('error','Payment Failed'); })->name('ssl.fail');
        Route::post('/ssl/cancel', function(){ return redirect()->route('checkout')->with('error','Payment Cancelled'); })->name('ssl.cancel');



        Route::post('/storeOrder/test', 'storeOrderTest')->name('order.store.test');

        Route::get('/order/success/{id}','showInvoice')->name('order.invoice');

        Route::post('/test-run',  'testrun')->name('check.test');
    });


    Route::controller(FrontCategoryController::class)->group(function () {
        Route::get('/all-category', 'allcategory')->name('front.allCategory');
        Route::get('/category/{slug}{id}', 'catProductView')->name('catProductView');
        Route::get('/category/sub-{slug}{id}', 'subCatProductView')->name('subCatProductView');
        Route::get('/category/child-{slug}{id}', 'childCatProductView')->name('childCatProductView');
        Route::get('/product/{slug}{id}', 'ProductView')->name('ProductView');
        Route::get('/product/compare', 'ProductCompare')->name('ProductCompare');


        Route::get('/page/{slug}', 'pages')->name('pages');
    });
    Route::controller(AddressController::class)->group(function(){
        Route::post('addresses/store','store')->name('addresses.store');
        Route::post('addresses/update','update')->name('address.update');
        Route::get('/get-thanas/{district_id}','getThanasByDistrict')->name('get.thanas');
        Route::post('/addresses/set-default','set_default')->name('addresses.default');
        Route::delete('/addresses/destroy/{id}', 'destroy')->name('addresses.destroy');
    });
});

Route::get('/under-maintainance', [GeneralWebSettingsController::class, 'maintainance'])->name('maintainance.mode');


require __DIR__ . '/auth.php';
require __DIR__ . '/admin_auth.php';
require __DIR__ . '/admin.php';
