<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\StorefrontController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\CustomerOrderController;
use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\MidtransController;
use Illuminate\Support\Facades\Route;

// =============================================
// GOOGLE OAUTH ROUTES
// =============================================
Route::get('/auth/google', [GoogleController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('/auth/google/callback', [GoogleController::class, 'handleGoogleCallback'])->name('auth.google.callback');

// =============================================
// MIDTRANS PAYMENT ROUTES
// =============================================
Route::post('/midtrans/snap-token', [MidtransController::class, 'createSnapToken'])->name('midtrans.snap-token')->middleware('auth');
Route::post('/midtrans/notification', [MidtransController::class, 'handleNotification'])->name('midtrans.notification');
Route::get('/midtrans/status/{orderId}', [MidtransController::class, 'getStatus'])->name('midtrans.status')->middleware('auth');

// Checkout callback routes
Route::get('/checkout/failed/{order}', [CheckoutController::class, 'failed'])->name('checkout.failed')->middleware('auth');
Route::get('/checkout/pending/{order}', [CheckoutController::class, 'pending'])->name('checkout.pending')->middleware('auth');

// =============================================
// STOREFRONT ROUTES (Public & Customer)
// =============================================
Route::get('/', [StorefrontController::class, 'index'])->name('home');
Route::get('/shop', [StorefrontController::class, 'shop'])->name('shop');
Route::get('/product/{product:slug}', [StorefrontController::class, 'show'])->name('product.show');
Route::get('/category/{category:slug}', [StorefrontController::class, 'category'])->name('category.show');

// =============================================
// CART ROUTES
// =============================================
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::patch('/cart/update/{cartItem}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/remove/{cartItem}', [CartController::class, 'remove'])->name('cart.remove');

// =============================================
// CHECKOUT & ORDER ROUTES (Auth Required)
// =============================================
Route::middleware('auth')->group(function () {
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'process'])->name('checkout.process');
    Route::get('/checkout/success/{order}', [CheckoutController::class, 'success'])->name('checkout.success');

    Route::get('/my-orders', [CustomerOrderController::class, 'index'])->name('orders.index');
    Route::get('/my-orders/{order}', [CustomerOrderController::class, 'show'])->name('orders.show');
    
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// =============================================
// ADMIN ROUTES (RBAC Protected)
// =============================================
Route::middleware(['auth', 'verified', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // Admin Dashboard
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Product Management
    Route::resource('products', AdminProductController::class);

    // Category Management
    Route::resource('categories', AdminCategoryController::class);

    // Order Management
    Route::get('orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
    Route::patch('orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.updateStatus');
});

// Include Auth Routes if Breeze installed successfully
if (file_exists(__DIR__.'/auth.php')) {
    require __DIR__.'/auth.php';
}
