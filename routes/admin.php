<?php

use App\Http\Controllers\admin\AddressController;
use App\Http\Controllers\Admin\AdminsController;
use App\Http\Controllers\Admin\affiliate\AffiliateController;
use App\Http\Controllers\Admin\AttributeController;
use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ChildCategoryController;
use App\Http\Controllers\admin\ColorController;
use App\Http\Controllers\Admin\CouponsController;
use App\Http\Controllers\Admin\CourierApiController;
use App\Http\Controllers\Admin\FeatureActivationController;
use App\Http\Controllers\Admin\GeneralWebSettingsController;
use App\Http\Controllers\Admin\OrderManageController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ReportsController;
use App\Http\Controllers\Admin\ReviewsController;
use App\Http\Controllers\Admin\SliderController;
use App\Http\Controllers\Admin\SocialMediaController;
use App\Http\Controllers\Admin\SubCategoryController;
use App\Http\Controllers\admin\PaymentController;
use App\Http\Controllers\admin\SmtpController;
use App\Http\Controllers\admin\PagesController;
use App\Http\Controllers\APIController;
use App\Http\Controllers\IncompleteOrdersController;
use App\Http\Controllers\UserController;
use App\Models\Orders;
use App\Models\PaymentAPIS;
use App\Models\Product;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;



Route::prefix('admin')->middleware('auth:admin')->group(function () {
    Route::get('dashboard', function () {
        $topSellingProducts = Product::with('firstImage')->withCount('orderDetails')->orderBy('order_details_count', 'desc')->take(5)->get();
        $orders = Orders::all();

        return view('adminDash.dashboard', compact('orders', 'topSellingProducts'));
    })->name('admin.dashboard');

    Route::get('/clear-cache', function () {
        try {
            Artisan::call('cache:clear');
            Artisan::call('config:clear');
            Artisan::call('route:clear');
            Artisan::call('view:clear');

            return response()->json(['success' => true, 'message' => 'Cache cleared successfully!']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Something went wrong!'], 500);
        }
    })->name('clear.cache');


    Route::controller(AdminsController::class)->group(function () {
        Route::get('admins', 'index')->name('admin.index');
        Route::get('admins/create', 'create')->name('admin.create');
        Route::get('admins/role', '')->name('admin.role');
        Route::post('admins/status', 'status')->name('admin.status');
    });


    Route::get('admins', [AdminsController::class, 'index'])->name('admin.index');
    Route::get('admins/create', [AdminsController::class, 'create'])->name('admin.create');
    Route::get('admins/role', [AdminsController::class, 'role'])->name('admin.role');
    Route::get('admins/permission/assaign/{id}', [AdminsController::class, 'permission'])->name('admin.permission');


    Route::controller(OrderManageController::class)->group(function () {
        Route::get('orders', 'index')->name('order-index');
        Route::get('new-orders', 'new')->name('order-new');
        Route::get('pending-orders', 'pending')->name('order-pending');
        Route::get('approved-orders', 'approved')->name('order-approved');
        Route::get('packaging-orders', 'packaging')->name('order-packaging');
        Route::get('incourier-orders', 'incourier')->name('order-incourier');
        Route::get('delivered-orders', 'delivered')->name('order-delivered');
        Route::get('canceled-orders', 'canceled')->name('order-canceled');
        Route::get('returned-orders', 'returned')->name('order-returned');
        Route::get('orders/create', 'create')->name('admin.order-create');
        Route::get('orders/details/{id}', 'show')->name('admin.order-show');
        Route::get('order-invoice/{id}', 'invoice')->name('order-invoice');
        Route::get('orders/edit/{id}', 'edit')->name('admin.order-edit');
        Route::post('orders/update', 'update')->name('admin.order-update');
        Route::get('orders/destroy', 'destroy')->name('admin.order-destroy');
        Route::post('orders/status', 'updateStatus')->name('order.update.status');
        Route::get('/orders/filter', 'orderFilter')->name('admin.order-filter');
        Route::get('orders/search', 'orderSearch')->name('admin.order-search');
        Route::get('/api/check-new-orders', 'checkNewOrders')->name('check.new.orders');
        Route::get('/get-upazilas/{district}', 'getUpazilas');
        Route::get('/admin/product-search', 'searchProducts')->name('admin.product-search');


        // {orderId} হলো আপনার নির্দিষ্ট অর্ডারটির আইডি (যেমন: 1, 10, 50)
        Route::post('orders/steadfast-entry/{id}', 'placeSteadfastOrder')->name('entry.steadfast');
        Route::post('/orders/popup-seen/{id}', 'popupSeen')->name('order.popup_seen');

        Route::post('/courier/history', 'getCourierHistory')->name('courier.history');


        Route::get('/live', 'live')->name('live');
    });


    Route::controller(IncompleteOrdersController::class)->group(function () {

        Route::get('/incomplete/orders', 'index')->name('incomplete.index');
        Route::post('/fraud-check', 'checkFraud')->name('fraud.check');
    });

    Route::prefix('orders')->middleware('auth:admin')->group(function () {

        Route::get('/filter', [OrderManageController::class, 'filter'])
            ->name('admin.orders.filter');

        Route::post('/update-status', [OrderManageController::class, 'updateStatus'])
            ->name('admin.orders.update-status');

        Route::post('/bulk-update', [OrderManageController::class, 'bulkUpdate'])
            ->name('admin.orders.bulk-update');

        Route::get('/status-count', [OrderManageController::class, 'statusCount'])
            ->name('admin.orders.status-count');
    });



    // Assuming this is in a route group for 'admin'
    // Route::get('/orders/filter', [OrderManageController::class, 'filterByStatus'])->name('admin.orders.filter');


    // Products Routes
    Route::controller(ProductController::class)->group(function () {
        Route::get('products', 'index')->name('product.index');
        Route::get('products/details/{id}', 'view')->name('product.view');
        Route::get('products/bulk-create', 'bulk')->name('product.bulk');
        Route::get('products/create', 'create')->name('product.create');

        Route::get('products/attributevalue{attribute_id}', 'AttributeValue')->name('product.attributevalues');

        Route::post('products/store', 'store')->name('product.store');
        Route::get('products/edit{id}', 'edit')->name('product.edit');
        Route::post('products/update{id}', 'update')->name('product.update');
        Route::delete('products/destroy/{id}', 'destroy')->name('product.destroy');
        Route::post('products/status', 'status')->name('product.status');
        Route::post('products/todays_deal_status', 'todays_deal_status')->name('product.todays_deal_status');

        // Routes for Category cascading
        Route::get('get-subcategories/{category_id}', 'getSubcategories');
        Route::get('get-childcategories/{subcategory_id}', 'getChildCategory');

        Route::post('product-copy', 'copy')->name('product.copy');
        Route::get('get-attribute-values/{attribute_id}', 'getAttributeValues');
    });



    // Attribute Routes
    Route::controller(AttributeController::class)->group(function () {
        Route::get('attributes', 'index')->name('attribute.index');
        Route::get('attributes/create/{id}', 'create')->name('attribute.create');
        Route::post('attributes/store', 'store')->name('attribute.store');
        Route::post('attributevalues/store/{id}', 'valuestore')->name('value.store');
        Route::get('attributes/edit', 'edit')->name('attribute.edit');
        Route::post('attributes/update', 'update')->name('attribute.update');
        Route::post('attributes/destroy', 'destroy')->name('attribute.destroy');
        Route::post('attributes/status', 'status')->name('attribute.status');
    });




    // Category Routes
    Route::controller(CategoryController::class)->group(function () {

        Route::get('category', 'index')->name('category.index');
        Route::get('category/create', 'create')->name('category.create');
        Route::post('category/store', 'store')->name('category.store');
        Route::get('category/edit', 'edit')->name('category.edit');
        Route::post('category/update', 'update')->name('category.update');
        Route::post('category/status', 'status')->name('category.status');
        Route::post('category/destroy', 'destroy')->name('category.destroy');
    });
    Route::controller(SubCategoryController::class)->group(function () {

        Route::get('sub-category', 'index')->name('sub-category.index');
        Route::get('sub-category/create', 'create')->name('sub-category.create');
        Route::post('sub-category/store', 'store')->name('sub-category.store');
        Route::get('sub-category/edit', 'edit')->name('sub-category.edit');
        Route::post('sub-category/update', 'update')->name('sub-category.update');
        Route::post('sub-category/destroy', 'destroy')->name('sub-category.destroy');
    });

    Route::controller(ChildCategoryController::class)->group(function () {

        Route::get('child-category', 'index')->name('child-category.index');
        Route::get('child-category/create', 'create')->name('child-category.create');
        Route::post('child-category/store', 'store')->name('child-category.store');
        Route::get('child-category/edit', 'edit')->name('child-category.edit');
        Route::post('child-category/update', 'update')->name('child-category.update');
        Route::post('child-category/destroy', 'destroy')->name('child-category.destroy');
    });

    // Colour Routes

    Route::controller(ColorController::class)->group(function () {

        Route::get('color', 'index')->name('color.index');
        Route::get('color/create', 'create')->name('color.create');
        Route::post('color/store', 'store')->name('color.storee');
        Route::get('color/edit{id}', 'edit')->name('color.edit');
        Route::post('color/update{id}', 'update')->name('color.update');
        Route::post('color/joma', 'joma')->name('color.joma');
        Route::get('color/destroy{id}', 'destroy')->name('color.destroy');
        Route::post('color/status', 'status')->name('color.status');

        Route::post('color/store', 'imgstore')->name('img.store');
    });


    // Reviews Routes

    Route::controller(ReviewsController::class)->group(function () {

        Route::get('reviews', 'index')->name('reviews.index');
        Route::post('reviews/view', 'view')->name('reviews.view');
        Route::post('reviews/status', 'status')->name('reviews.status');
        Route::post('reviews/admin?destroy', 'admin_destroy')->name('reviews.admin_destroy');
    });




    // Promotions And Coupons
    Route::controller(CouponsController::class)->group(function () {

        Route::get('/coupons', 'coupons')->name('coupons');
        Route::post('/coupon/store', 'store')->name('coupon.store');
        Route::post('/coupon/status', 'status')->name('coupon.status');
        Route::get('/coupon/edit/{id}', 'edit');
        Route::post('/coupon/update', 'update')->name('coupon.update');
        Route::delete('/coupon/delete/{id}', 'destroy')->name('coupon.delete');
    });


    // Report Routes

    Route::controller(ReportsController::class)->group(function () {

        Route::get('reports/order', 'order')->name('report.order');
        Route::get('reports/Product', 'Product')->name('report.Product');
        Route::get('reports/WebOrder', 'WebOrder')->name('report.WebOrder');
        Route::get('reports/MetaAds', 'MetaAds')->name('report.MetaAds');
        Route::get('reports/Profit&sales', 'Profit&sales')->name('report.Profit&sales');
        Route::get('reports/Employee', 'Employee')->name('report.Employee');
        Route::get('reports/MyLimits', 'MyLimits')->name('report.MyLimits');
    });


    Route::controller(UserController::class)->group(function () {
        Route::get('customer/registered', 'regCustomer')->name('regCustomer');
        Route::get('customer/non-registered', 'nonRegCustomer')->name('nonRegCustomer');
        Route::get('customer/customer-block', 'customerBlock')->name('customerBlock');
        Route::get('customer/customer-ip-block', 'customeripBlock')->name('customeripBlock');
    });
    // Slider & Banner Routes

    Route::controller(SliderController::class)->group(function () {

        Route::get('sliders', 'index')->name('slider.index');
        Route::get('sliders/create', 'create')->name('slider.create');
        Route::post('sliders/store', 'store')->name('slider.store');
        Route::post('sliders/status', 'status')->name('slider.status');
        Route::get('sliders/edit', 'edit')->name('slider.edit');
        Route::post('sliders/update', 'update')->name('slider.update');
        Route::post('sliders/destroy', 'destroy')->name('slider.destroy');
    });
    Route::controller(BannerController::class)->group(function () {

        Route::get('banners', 'index')->name('banner.index');
        Route::get('banners/create', 'create')->name('banner.create');
        Route::post('banners/store', 'store')->name('banner.store');
        Route::post('banners/status', 'status')->name('banner.status');
        Route::get('banners/edit', 'edit')->name('banner.edit');
        Route::post('banners/update', 'update')->name('banner.update');
        Route::post('banners/destroy', 'destroy')->name('banner.destroy');
    });




    // Affiliate Routes


    Route::controller(AffiliateController::class)->group(function () {

        Route::get('/affiliate', 'index')->name('affiliate.index');
        Route::post('/affiliate/affiliate_option_store', 'affiliate_option_store')->name('affiliate.store');

        Route::get('/affiliate/configs', 'configs')->name('affiliate.configs');
        Route::post('/affiliate/configs/store', 'config_store')->name('affiliate.configs.store');

        Route::get('/affiliate/users', 'users')->name('affiliate.users');
        Route::get('/affiliate/verification/{id}', 'show_verification_request')->name('affiliate_users.show_verification_request');

        Route::get('/affiliate/approve/{id}', 'approve_user')->name('affiliate_user.approve');
        Route::get('/affiliate/reject/{id}', 'reject_user')->name('affiliate_user.reject');

        Route::post('/affiliate/approved', 'updateApproved')->name('affiliate_user.approved');

        Route::post('/affiliate/payment_modal', 'payment_modal')->name('affiliate_user.payment_modal');
        Route::post('/affiliate/pay/store', 'payment_store')->name('affiliate_user.payment_store');

        Route::get('/affiliate/payments/show/{id}', 'payment_history')->name('affiliate_user.payment_history');
        Route::get('/refferal/users', 'refferal_users')->name('refferals.users');

        // Affiliate Withdraw Request
        Route::get('/affiliate/withdraw_requests', 'affiliate_withdraw_requests')->name('affiliate.withdraw_requests');
        Route::post('/affiliate/affiliate_withdraw_modal', 'affiliate_withdraw_modal')->name('affiliate_withdraw_modal');
        Route::post('/affiliate/withdraw_request/payment_store', 'withdraw_request_payment_store')->name('withdraw_request.payment_store');
        Route::get('/affiliate/withdraw_request/reject/{id}', 'reject_withdraw_request')->name('affiliate.withdraw_request.reject');

        Route::get('/affiliate/logs', 'affiliate_logs_admin')->name('affiliate.logs');
    });





    Route::controller(SocialMediaController::class)->group(function () {

        Route::get('/socialmedia', 'index')->name('social.index');
        Route::post('/socialmedia/status', 'status')->name('social.status');
        Route::post('/socialmedia/store', 'store')->name('social.store');
        Route::post('/socialmedia/edit', 'edit')->name('social.edit');
        Route::post('/socialmedia/destroy/{id}', 'destroy')->name('social.destroy');
    });


    // --------------------API----------------------

    Route::controller(CourierApiController::class)->group(function () {

        Route::get('/courier-api', 'index')->name('courier.index');
        Route::post('/update-courier-status', 'updateStatus')->name('courier.update.status');
    });


    Route::controller(PaymentAPIS::class)->group(function () {
        Route::get('/payment-api',  'index')->name('payment.index');
    });

    Route::controller(PaymentController::class)->group(function () {});




    Route::controller(FeatureActivationController::class)->group(function () {

        Route::get('/feature', 'index')->name('feature.index');
        Route::post('/feature/status', 'status')->name('feature.status');
    });

    Route::controller(APIController::class)->group(function () {
        Route::get('/froud-check/api', 'froudCheck')->name('fraudCheck.index');
    });


    Route::controller(GeneralWebSettingsController::class)->group(function () {

        Route::get('/websettings', 'index')->name('websettings.index');
        Route::post('/websettings/webDetails', 'webDetails')->name('websettings.webDetails');
        Route::post('/websettings/webContact', 'webContact')->name('websettings.webContact');
        Route::post('/websettings/webMeta', 'webMeta')->name('websettings.webMeta');
        Route::post('/websettings/headerLogo', 'headerLogo')->name('websettings.headerLogo');
        Route::post('/websettings/footerLogo', 'footerLogo')->name('websettings.footerLogo');
        Route::post('/websettings/favicon', 'favicon')->name('websettings.favicon');

        Route::post('/websettings/maintainance', 'maintainance_mode')->name('websettings.maintainance');
        Route::get('/smtpsettings', 'smtp')->name('websettings.smtp');
        Route::get('/gtag&fbpixel', 'gtag_fbpixel')->name('websettings.gtag_fbpixel');
    });



    Route::controller(AddressController::class)->group(function () {

        Route::get('/address', 'address')->name('address.index');
        Route::post('/address-districtstore', 'districtstore')->name('district.store');
        Route::post('/address-districtstatus', 'districtstatus')->name('district.status');
        Route::post('/address-thanastore', 'thanastore')->name('thana.store');
        Route::post('/address-thanastatus', 'thanastatus')->name('thana.status');
    });

    Route::controller(PagesController::class)->group(function () {
        Route::get('/pages', 'index')->name('pages.index');
        Route::get('/pages/create', 'create')->name('pages.create');
        Route::post('/pages/store', 'store')->name('pages.store');
        Route::post('/pages/status', 'status')->name('pages.status');
        Route::get('/pages/edit/{id}', 'edit')->name('pages.edit');
        Route::post('/pages/destroy/{id}', 'destroy')->name('pages.destroy');
    });

    Route::controller(SmtpController::class)->group(function () {
        Route::get('/smtp', 'index')->name('smtp.index');
    });
});
