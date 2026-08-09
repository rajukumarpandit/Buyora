<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\AdminAuthController;
use App\Http\Controllers\Category\CategoryController;
use App\Http\Controllers\Brand\BrandController;
use App\Http\Controllers\Tax\TaxController;
use App\Http\Controllers\Commission\CommissionController;
use App\Http\Controllers\Attribute\AttributeController;
use App\Http\Controllers\Product\ProductController;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\ShopController;
use App\Http\Controllers\Frontend\CheckoutController;
use Illuminate\Support\Facades\Route;

// Frontend Home Route
Route::get('/', [HomeController::class, 'index'])->name('home');

// Shop Route
Route::get('/shop', [ShopController::class, 'index'])->name('shop.index');

// Product Details Page Route
Route::get('/product/{id}', [\App\Http\Controllers\Frontend\ProductController::class, 'show'])->name('product.show');

// Cart Routes
Route::get('/cart', [\App\Http\Controllers\Frontend\CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add', [\App\Http\Controllers\Frontend\CartController::class, 'add'])->name('cart.add');
Route::patch('/cart/update', [\App\Http\Controllers\Frontend\CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/remove', [\App\Http\Controllers\Frontend\CartController::class, 'remove'])->name('cart.remove');

// Guest Track Order Routes
Route::get('/track-order', [\App\Http\Controllers\Frontend\TrackOrderController::class, 'index'])->name('track-order.index');
Route::post('/track-order', [\App\Http\Controllers\Frontend\TrackOrderController::class, 'track'])->name('track-order.track');

// Guest Routes (Only unauthenticated users can access)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
    Route::post('/admin/login', [AdminAuthController::class, 'login']);
});

// Authenticated Routes (Requires login)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Checkout Routes
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout/process', [CheckoutController::class, 'process'])->name('checkout.process');
    Route::get('/checkout/success', [CheckoutController::class, 'success'])->name('checkout.success');

    // Wishlist Routes
    Route::get('/wishlist', [\App\Http\Controllers\Frontend\WishlistController::class, 'index'])->name('wishlist.index');
    Route::post('/wishlist/toggle', [\App\Http\Controllers\Frontend\WishlistController::class, 'toggle'])->name('wishlist.toggle');

    // Customer Order Routes
    Route::get('/my-orders', [\App\Http\Controllers\Frontend\UserOrderController::class, 'index'])->name('user.orders.index');
    Route::get('/my-orders/{id}', [\App\Http\Controllers\Frontend\UserOrderController::class, 'show'])->name('user.orders.show');
    Route::post('/my-orders/{id}/cancel', [\App\Http\Controllers\Frontend\UserOrderController::class, 'cancelOrder'])->name('user.orders.cancel');
    Route::post('/my-orders/{orderId}/items/{itemId}/cancel', [\App\Http\Controllers\Frontend\UserOrderController::class, 'cancelItem'])->name('user.orders.items.cancel');

    // Customer Profile Routes
    Route::get('/my-profile', [\App\Http\Controllers\Frontend\UserProfileController::class, 'index'])->name('user.profile.index');
    Route::put('/my-profile', [\App\Http\Controllers\Frontend\UserProfileController::class, 'update'])->name('user.profile.update');
    Route::put('/my-profile/password', [\App\Http\Controllers\Frontend\UserProfileController::class, 'updatePassword'])->name('user.profile.password');

    // Category Routes
    Route::prefix('categories')->name('categories.')->group(function () {
        Route::get('/', [CategoryController::class, 'index'])->name('index');
        Route::get('/create', [CategoryController::class, 'create'])->name('create');
        Route::get('/trash', [CategoryController::class, 'trash'])->name('trash');
        Route::post('/', [CategoryController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [CategoryController::class, 'edit'])->name('edit');
        Route::put('/{id}', [CategoryController::class, 'update'])->name('update');
        Route::delete('/{id}', [CategoryController::class, 'destroy'])->name('destroy');
        Route::patch('/{id}/restore', [CategoryController::class, 'restore'])->name('restore');
        Route::delete('/{id}/force-delete', [CategoryController::class, 'forceDelete'])->name('force-delete');
        Route::post('/bulk-action', [CategoryController::class, 'bulkAction'])->name('bulk-action');
        Route::patch('/{id}/toggle-status', [CategoryController::class, 'toggleStatus'])->name('toggle-status');
        Route::patch('/{id}/toggle-featured', [CategoryController::class, 'toggleFeatured'])->name('toggle-featured');
    });

    // Brand Routes
    Route::prefix('brands')->name('brands.')->group(function () {
        Route::get('/', [BrandController::class, 'index'])->name('index');
        Route::get('/create', [BrandController::class, 'create'])->name('create');
        Route::get('/trash', [BrandController::class, 'trash'])->name('trash');
        Route::post('/', [BrandController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [BrandController::class, 'edit'])->name('edit');
        Route::put('/{id}', [BrandController::class, 'update'])->name('update');
        Route::delete('/{id}', [BrandController::class, 'destroy'])->name('destroy');
        Route::patch('/{id}/restore', [BrandController::class, 'restore'])->name('restore');
        Route::delete('/{id}/force-delete', [BrandController::class, 'forceDelete'])->name('force-delete');
        Route::post('/bulk-action', [BrandController::class, 'bulkAction'])->name('bulk-action');
        Route::patch('/{id}/toggle-status', [BrandController::class, 'toggleStatus'])->name('toggle-status');
        Route::patch('/{id}/toggle-featured', [BrandController::class, 'toggleFeatured'])->name('toggle-featured');
    });

    // Tax Routes
    Route::prefix('taxes')->name('taxes.')->group(function () {
        Route::get('/', [TaxController::class, 'index'])->name('index');
        Route::get('/create', [TaxController::class, 'create'])->name('create');
        Route::get('/trash', [TaxController::class, 'trash'])->name('trash');
        Route::post('/', [TaxController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [TaxController::class, 'edit'])->name('edit');
        Route::put('/{id}', [TaxController::class, 'update'])->name('update');
        Route::delete('/{id}', [TaxController::class, 'destroy'])->name('destroy');
        Route::patch('/{id}/restore', [TaxController::class, 'restore'])->name('restore');
        Route::delete('/{id}/force-delete', [TaxController::class, 'forceDelete'])->name('force-delete');
        Route::post('/bulk-action', [TaxController::class, 'bulkAction'])->name('bulk-action');
        Route::patch('/{id}/toggle-status', [TaxController::class, 'toggleStatus'])->name('toggle-status');
    });

    // Commission Routes
    Route::prefix('commissions')->name('commissions.')->group(function () {
        Route::get('/', [CommissionController::class, 'index'])->name('index');
        Route::get('/create', [CommissionController::class, 'create'])->name('create');
        Route::get('/trash', [CommissionController::class, 'trash'])->name('trash');
        Route::post('/', [CommissionController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [CommissionController::class, 'edit'])->name('edit');
        Route::put('/{id}', [CommissionController::class, 'update'])->name('update');
        Route::delete('/{id}', [CommissionController::class, 'destroy'])->name('destroy');
        Route::patch('/{id}/restore', [CommissionController::class, 'restore'])->name('restore');
        Route::delete('/{id}/force-delete', [CommissionController::class, 'forceDelete'])->name('force-delete');
        Route::post('/bulk-action', [CommissionController::class, 'bulkAction'])->name('bulk-action');
        Route::patch('/{id}/toggle-status', [CommissionController::class, 'toggleStatus'])->name('toggle-status');
    });

    // Attribute Routes
    Route::prefix('attributes')->name('attributes.')->group(function () {
        Route::get('/', [AttributeController::class, 'index'])->name('index');
        Route::get('/create', [AttributeController::class, 'create'])->name('create');
        Route::get('/trash', [AttributeController::class, 'trash'])->name('trash');
        Route::post('/', [AttributeController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [AttributeController::class, 'edit'])->name('edit');
        Route::put('/{id}', [AttributeController::class, 'update'])->name('update');
        Route::delete('/{id}', [AttributeController::class, 'destroy'])->name('destroy');
        Route::patch('/{id}/restore', [AttributeController::class, 'restore'])->name('restore');
        Route::delete('/{id}/force-delete', [AttributeController::class, 'forceDelete'])->name('force-delete');
        Route::post('/bulk-action', [AttributeController::class, 'bulkAction'])->name('bulk-action');
        Route::patch('/{id}/toggle-status', [AttributeController::class, 'toggleStatus'])->name('toggle-status');
    });

    // Product Routes
    Route::prefix('products')->name('products.')->group(function () {
        Route::get('/', [ProductController::class, 'index'])->name('index');
        Route::get('/create', [ProductController::class, 'create'])->name('create');
        Route::get('/trash', [ProductController::class, 'trash'])->name('trash');
        Route::post('/', [ProductController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [ProductController::class, 'edit'])->name('edit');
        Route::put('/{id}', [ProductController::class, 'update'])->name('update');
        Route::delete('/{id}', [ProductController::class, 'destroy'])->name('destroy');
        Route::patch('/{id}/restore', [ProductController::class, 'restore'])->name('restore');
        Route::delete('/{id}/force-delete', [ProductController::class, 'forceDelete'])->name('force-delete');
        Route::post('/bulk-action', [ProductController::class, 'bulkAction'])->name('bulk-action');
        Route::patch('/{id}/toggle-status', [ProductController::class, 'toggleStatus'])->name('toggle-status');
        Route::patch('/{id}/toggle-featured', [ProductController::class, 'toggleFeatured'])->name('toggle-featured');
    });

    // User Routes
    Route::prefix('users')->name('users.')->group(function () {
        Route::get('/', [\App\Http\Controllers\User\UserController::class, 'index'])->name('index');
        Route::get('/create', [\App\Http\Controllers\User\UserController::class, 'create'])->name('create');
        Route::get('/trash', [\App\Http\Controllers\User\UserController::class, 'trash'])->name('trash');
        Route::post('/', [\App\Http\Controllers\User\UserController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [\App\Http\Controllers\User\UserController::class, 'edit'])->name('edit');
        Route::put('/{id}', [\App\Http\Controllers\User\UserController::class, 'update'])->name('update');
        Route::delete('/{id}', [\App\Http\Controllers\User\UserController::class, 'destroy'])->name('destroy');
        Route::patch('/{id}/restore', [\App\Http\Controllers\User\UserController::class, 'restore'])->name('restore');
        Route::delete('/{id}/force-delete', [\App\Http\Controllers\User\UserController::class, 'forceDelete'])->name('force-delete');
        Route::post('/bulk-action', [\App\Http\Controllers\User\UserController::class, 'bulkAction'])->name('bulk-action');
        Route::patch('/{id}/toggle-status', [\App\Http\Controllers\User\UserController::class, 'toggleStatus'])->name('toggle-status');
    });

    // Role Routes
    Route::prefix('roles')->name('roles.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Role\RoleController::class, 'index'])->name('index');
        Route::get('/create', [\App\Http\Controllers\Role\RoleController::class, 'create'])->name('create');
        Route::post('/', [\App\Http\Controllers\Role\RoleController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [\App\Http\Controllers\Role\RoleController::class, 'edit'])->name('edit');
        Route::put('/{id}', [\App\Http\Controllers\Role\RoleController::class, 'update'])->name('update');
        Route::delete('/{id}', [\App\Http\Controllers\Role\RoleController::class, 'destroy'])->name('destroy');
    });

    // Tag Routes
    Route::prefix('tags')->name('tags.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Tag\TagController::class, 'index'])->name('index');
        Route::get('/create', [\App\Http\Controllers\Tag\TagController::class, 'create'])->name('create');
        Route::get('/trash', [\App\Http\Controllers\Tag\TagController::class, 'trash'])->name('trash');
        Route::post('/', [\App\Http\Controllers\Tag\TagController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [\App\Http\Controllers\Tag\TagController::class, 'edit'])->name('edit');
        Route::put('/{id}', [\App\Http\Controllers\Tag\TagController::class, 'update'])->name('update');
        Route::delete('/{id}', [\App\Http\Controllers\Tag\TagController::class, 'destroy'])->name('destroy');
        Route::patch('/{id}/restore', [\App\Http\Controllers\Tag\TagController::class, 'restore'])->name('restore');
        Route::delete('/{id}/force-delete', [\App\Http\Controllers\Tag\TagController::class, 'forceDelete'])->name('force-delete');
        Route::post('/bulk-action', [\App\Http\Controllers\Tag\TagController::class, 'bulkAction'])->name('bulk-action');
    });

    // Coupon Routes
    Route::prefix('coupons')->name('coupons.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Coupon\CouponController::class, 'index'])->name('index');
        Route::get('/create', [\App\Http\Controllers\Coupon\CouponController::class, 'create'])->name('create');
        Route::get('/trash', [\App\Http\Controllers\Coupon\CouponController::class, 'trash'])->name('trash');
        Route::post('/', [\App\Http\Controllers\Coupon\CouponController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [\App\Http\Controllers\Coupon\CouponController::class, 'edit'])->name('edit');
        Route::put('/{id}', [\App\Http\Controllers\Coupon\CouponController::class, 'update'])->name('update');
        Route::delete('/{id}', [\App\Http\Controllers\Coupon\CouponController::class, 'destroy'])->name('destroy');
        Route::patch('/{id}/restore', [\App\Http\Controllers\Coupon\CouponController::class, 'restore'])->name('restore');
        Route::delete('/{id}/force-delete', [\App\Http\Controllers\Coupon\CouponController::class, 'forceDelete'])->name('force-delete');
        Route::post('/bulk-action', [\App\Http\Controllers\Coupon\CouponController::class, 'bulkAction'])->name('bulk-action');
        Route::patch('/{id}/toggle-status', [\App\Http\Controllers\Coupon\CouponController::class, 'toggleStatus'])->name('toggle-status');
    });

    // Product Review Routes
    Route::prefix('product-reviews')->name('product-reviews.')->group(function () {
        Route::get('/', [\App\Http\Controllers\ProductReview\ProductReviewController::class, 'index'])->name('index');
        Route::get('/create', [\App\Http\Controllers\ProductReview\ProductReviewController::class, 'create'])->name('create');
        Route::get('/trash', [\App\Http\Controllers\ProductReview\ProductReviewController::class, 'trash'])->name('trash');
        Route::post('/', [\App\Http\Controllers\ProductReview\ProductReviewController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [\App\Http\Controllers\ProductReview\ProductReviewController::class, 'edit'])->name('edit');
        Route::put('/{id}', [\App\Http\Controllers\ProductReview\ProductReviewController::class, 'update'])->name('update');
        Route::delete('/{id}', [\App\Http\Controllers\ProductReview\ProductReviewController::class, 'destroy'])->name('destroy');
        Route::patch('/{id}/restore', [\App\Http\Controllers\ProductReview\ProductReviewController::class, 'restore'])->name('restore');
        Route::delete('/{id}/force-delete', [\App\Http\Controllers\ProductReview\ProductReviewController::class, 'forceDelete'])->name('force-delete');
        Route::post('/bulk-action', [\App\Http\Controllers\ProductReview\ProductReviewController::class, 'bulkAction'])->name('bulk-action');
        Route::patch('/{id}/toggle-status', [\App\Http\Controllers\ProductReview\ProductReviewController::class, 'toggleStatus'])->name('toggle-status');
    });

    // Activity Logs Routes
    Route::prefix('activity-logs')->name('activity-logs.')->group(function () {
        Route::get('/', [\App\Http\Controllers\ActivityLogController::class, 'index'])->name('index');
    });

    // Admin Order Routes
    Route::prefix('orders')->name('orders.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Order\OrderController::class, 'index'])->name('index');
        Route::get('/{id}', [\App\Http\Controllers\Order\OrderController::class, 'show'])->name('show');
        Route::get('/{id}/invoice', [\App\Http\Controllers\Order\OrderController::class, 'invoice'])->name('invoice');
        Route::post('/{id}/status', [\App\Http\Controllers\Order\OrderController::class, 'updateStatus'])->name('status');
    });
});
