<?php

use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\BrandController as AdminBrandController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\ContentController as AdminContentController;
use App\Http\Controllers\Admin\CouponController as AdminCouponController;
use App\Http\Controllers\Admin\CustomerController as AdminCustomerController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\InventoryController as AdminInventoryController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\SettingController as AdminSettingController;
use App\Http\Controllers\Admin\StaffController as AdminStaffController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\Customer\AccountController;
use App\Http\Controllers\Storefront\CartController;
use App\Http\Controllers\Storefront\CheckoutController;
use App\Http\Controllers\Storefront\HomeController;
use App\Http\Controllers\Storefront\ShopController;
use App\Http\Controllers\Storefront\WishlistController;
use Illuminate\Support\Facades\Route;

// SEO
Route::get('/sitemap.xml', [HomeController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [HomeController::class, 'robots'])->name('robots');

// Public Storefront
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/shop', [ShopController::class, 'index'])->name('shop');
Route::get('/search', [ShopController::class, 'index'])->name('search');
Route::get('/search/autocomplete', [ShopController::class, 'autocomplete'])->middleware('throttle:60,1')->name('search.autocomplete');
Route::get('/categories', [HomeController::class, 'categories'])->name('categories.index');
Route::get('/category/{slug}', [HomeController::class, 'category'])->name('category.show');
Route::get('/brand/{slug}', [HomeController::class, 'brand'])->name('brand.show');
Route::get('/product/{slug}', [ShopController::class, 'show'])->name('product.show');
Route::post('/product/{product}/reviews', [ShopController::class, 'storeReview'])->middleware('auth')->name('product.reviews.store');

Route::get('/deals', [HomeController::class, 'deals'])->name('deals');
Route::get('/new-arrivals', [HomeController::class, 'newArrivals'])->name('new-arrivals');
Route::get('/best-sellers', [HomeController::class, 'bestSellers'])->name('best-sellers');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::post('/contact', [HomeController::class, 'submitContact'])->middleware('throttle:10,1')->name('contact.submit');
Route::get('/faq', [HomeController::class, 'faq'])->name('faq');
Route::get('/blog', [HomeController::class, 'blog'])->name('blog.index');
Route::get('/blog/{slug}', [HomeController::class, 'blogShow'])->name('blog.show');
Route::post('/newsletter/subscribe', [HomeController::class, 'subscribeNewsletter'])->middleware('throttle:15,1')->name('newsletter.subscribe');

Route::get('/privacy-policy', [HomeController::class, 'page'])->defaults('slug', 'privacy-policy')->name('privacy-policy');
Route::get('/terms', [HomeController::class, 'page'])->defaults('slug', 'terms')->name('terms');
Route::get('/shipping-policy', [HomeController::class, 'page'])->defaults('slug', 'shipping-policy')->name('shipping-policy');
Route::get('/return-policy', [HomeController::class, 'page'])->defaults('slug', 'return-policy')->name('return-policy');
Route::get('/cancellation-policy', [HomeController::class, 'page'])->defaults('slug', 'cancellation-policy')->name('cancellation-policy');

// Authentication
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1')->name('login.attempt');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:10,1')->name('register.store');
    Route::get('/forgot-password', [PasswordResetController::class, 'showForgot'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetController::class, 'sendResetLink'])->middleware('throttle:5,1')->name('password.email');
    Route::get('/reset-password/{token?}', [PasswordResetController::class, 'showReset'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'reset'])->name('password.update');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Cart & Checkout
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::patch('/cart/items/{item}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/items/{item}', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/coupon', [CartController::class, 'applyCoupon'])->name('cart.coupon.apply');
Route::delete('/cart/coupon', [CartController::class, 'removeCoupon'])->name('cart.coupon.remove');

Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout/calculate', [CheckoutController::class, 'calculateTotals'])->name('checkout.calculate');
Route::post('/checkout/place-order', [CheckoutController::class, 'placeOrder'])->name('checkout.place-order');
Route::post('/checkout/razorpay/verify', [CheckoutController::class, 'verifyRazorpay'])->name('checkout.razorpay.verify');
Route::get('/checkout/success', [CheckoutController::class, 'success'])->name('checkout.success');
Route::get('/orders/{order}/track', [CheckoutController::class, 'trackOrder'])->name('orders.track');

// Razorpay Webhook (CSRF excluded in bootstrap/app.php)
Route::post('/webhooks/razorpay', [CheckoutController::class, 'razorpayWebhook'])->name('webhooks.razorpay');

// Customer Dashboard
Route::middleware('auth')->prefix('account')->name('account.')->group(function () {
    Route::get('/', [AccountController::class, 'dashboard'])->name('dashboard');
    Route::get('/profile', [AccountController::class, 'profile'])->name('profile');
    Route::put('/profile', [AccountController::class, 'updateProfile'])->name('profile.update');
    Route::put('/password', [AccountController::class, 'updatePassword'])->name('password.update');

    Route::get('/addresses', [AccountController::class, 'addresses'])->name('addresses');
    Route::post('/addresses', [AccountController::class, 'storeAddress'])->name('addresses.store');
    Route::put('/addresses/{address}', [AccountController::class, 'updateAddress'])->name('addresses.update');
    Route::delete('/addresses/{address}', [AccountController::class, 'destroyAddress'])->name('addresses.destroy');

    Route::get('/orders', [AccountController::class, 'orders'])->name('orders');
    Route::get('/orders/{order}', [AccountController::class, 'orderShow'])->name('orders.show');
    Route::post('/orders/{order}/cancel', [AccountController::class, 'cancelOrder'])->name('orders.cancel');
    Route::get('/orders/{order}/invoice', [AccountController::class, 'downloadInvoice'])->name('orders.invoice');
    Route::post('/orders/{order}/returns', [AccountController::class, 'storeReturn'])->name('orders.return');

    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist');
    Route::post('/wishlist/toggle', [WishlistController::class, 'toggle'])->name('wishlist.toggle');
    Route::delete('/wishlist/{item}', [WishlistController::class, 'remove'])->name('wishlist.remove');
    Route::post('/wishlist/{item}/move-to-cart', [WishlistController::class, 'moveToCart'])->name('wishlist.move-to-cart');

    Route::get('/reviews', [AccountController::class, 'reviews'])->name('reviews');
    Route::get('/returns', [AccountController::class, 'returns'])->name('returns');
});

// Admin Auth
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->middleware('throttle:10,1')->name('login.attempt');
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

    Route::middleware('admin')->group(function () {
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::get('/analytics', [AdminDashboardController::class, 'analytics'])->middleware('permission:view-analytics')->name('analytics');
        Route::get('/profile', [AdminAuthController::class, 'profile'])->name('profile');
        Route::put('/profile', [AdminAuthController::class, 'updateProfile'])->name('profile.update');

        // Products & Media Manager
        Route::middleware('permission:manage-products')->group(function () {
            Route::get('/products/export/csv', [AdminProductController::class, 'exportCsv'])->name('products.export');
            Route::post('/products/import/csv', [AdminProductController::class, 'importCsv'])->name('products.import');
            Route::resource('/products', AdminProductController::class)->except(['show']);
            Route::post('/products/{product}/images/{image}', [AdminProductController::class, 'updateImage'])->name('products.images.update');
            Route::delete('/products/{product}/images/{image}', [AdminProductController::class, 'deleteImage'])->name('products.images.delete');
        });

        // Categories & Brands
        Route::middleware('permission:manage-categories')->group(function () {
            Route::resource('/categories', AdminCategoryController::class)->except(['show']);
        });
        Route::middleware('permission:manage-brands')->group(function () {
            Route::get('/brands', [AdminBrandController::class, 'index'])->name('brands.index');
            Route::post('/brands', [AdminBrandController::class, 'store'])->name('brands.store');
            Route::put('/brands/{brand}', [AdminBrandController::class, 'update'])->name('brands.update');
            Route::delete('/brands/{brand}', [AdminBrandController::class, 'destroy'])->name('brands.destroy');
        });

        // Inventory
        Route::middleware('permission:manage-inventory')->group(function () {
            Route::get('/inventory', [AdminInventoryController::class, 'index'])->name('inventory.index');
            Route::patch('/inventory/{product}', [AdminInventoryController::class, 'updateStock'])->name('inventory.update');
        });

        // Orders, Payments, Returns & Refunds
        Route::middleware('permission:manage-orders')->group(function () {
            Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
            Route::get('/orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
            Route::patch('/orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.status');
            Route::post('/orders/{order}/shipment', [AdminOrderController::class, 'updateShipment'])->name('orders.shipment');
            Route::post('/orders/{order}/collect-cod', [AdminOrderController::class, 'collectCod'])->name('orders.collect-cod');
            Route::post('/orders/{order}/refund', [AdminOrderController::class, 'refund'])->middleware('permission:process-refunds')->name('orders.refund');
            Route::get('/payments', [AdminOrderController::class, 'payments'])->name('payments.index');
            Route::get('/returns', [AdminOrderController::class, 'returns'])->name('returns.index');
            Route::patch('/returns/{orderReturn}', [AdminOrderController::class, 'updateReturn'])->name('returns.update');
        });

        // Coupons
        Route::middleware('permission:manage-coupons')->group(function () {
            Route::get('/coupons', [AdminCouponController::class, 'index'])->name('coupons.index');
            Route::post('/coupons', [AdminCouponController::class, 'store'])->name('coupons.store');
            Route::patch('/coupons/{coupon}/toggle', [AdminCouponController::class, 'toggle'])->name('coupons.toggle');
            Route::delete('/coupons/{coupon}', [AdminCouponController::class, 'destroy'])->name('coupons.destroy');
        });

        // Customers
        Route::middleware('permission:manage-customers')->group(function () {
            Route::get('/customers', [AdminCustomerController::class, 'index'])->name('customers.index');
            Route::get('/customers/{customer}', [AdminCustomerController::class, 'show'])->name('customers.show');
            Route::patch('/customers/{customer}/toggle', [AdminCustomerController::class, 'toggleStatus'])->name('customers.toggle');
        });

        // Content & Marketing
        Route::middleware('permission:manage-banners')->group(function () {
            Route::get('/banners', [AdminContentController::class, 'banners'])->name('banners.index');
            Route::post('/banners', [AdminContentController::class, 'storeBanner'])->name('banners.store');
            Route::patch('/banners/{banner}/toggle', [AdminContentController::class, 'toggleBanner'])->name('banners.toggle');
            Route::delete('/banners/{banner}', [AdminContentController::class, 'destroyBanner'])->name('banners.destroy');
        });
        Route::middleware('permission:manage-reviews')->group(function () {
            Route::get('/reviews', [AdminContentController::class, 'reviews'])->name('reviews.index');
            Route::patch('/reviews/{review}', [AdminContentController::class, 'updateReview'])->name('reviews.update');
        });
        Route::middleware('permission:manage-blogs')->group(function () {
            Route::get('/blogs', [AdminContentController::class, 'blogs'])->name('blogs.index');
            Route::post('/blogs', [AdminContentController::class, 'storeBlog'])->name('blogs.store');
            Route::delete('/blogs/{blog}', [AdminContentController::class, 'destroyBlog'])->name('blogs.destroy');
        });
        Route::middleware('permission:manage-pages')->group(function () {
            Route::get('/pages', [AdminContentController::class, 'pages'])->name('pages.index');
            Route::put('/pages/{page}', [AdminContentController::class, 'updatePage'])->name('pages.update');
        });
        Route::middleware('permission:manage-messages')->group(function () {
            Route::get('/messages', [AdminContentController::class, 'messages'])->name('messages.index');
            Route::patch('/messages/{message}', [AdminContentController::class, 'updateMessage'])->name('messages.update');
            Route::get('/subscribers', [AdminContentController::class, 'subscribers'])->name('subscribers.index');
            Route::get('/subscribers/export', [AdminContentController::class, 'exportSubscribers'])->name('subscribers.export');
        });

        // Staff & Roles
        Route::middleware('permission:manage-staff')->group(function () {
            Route::get('/staff', [AdminStaffController::class, 'index'])->name('staff.index');
            Route::post('/staff', [AdminStaffController::class, 'storeStaff'])->name('staff.store');
            Route::post('/roles', [AdminStaffController::class, 'storeRole'])->name('roles.store');
            Route::put('/roles/{role}/permissions', [AdminStaffController::class, 'updateRolePermissions'])->name('roles.permissions');
        });

        // Settings
        Route::middleware('permission:manage-settings')->group(function () {
            Route::get('/settings', [AdminSettingController::class, 'index'])->name('settings.index');
            Route::put('/settings', [AdminSettingController::class, 'update'])->name('settings.update');
            Route::post('/settings/shipping', [AdminSettingController::class, 'storeShippingMethod'])->name('settings.shipping.store');
            Route::post('/settings/tax', [AdminSettingController::class, 'storeTaxRate'])->name('settings.tax.store');
        });
    });
});
