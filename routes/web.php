<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminOrderController;


// Main Welcome Route
Route::get('/', function () {
    return view('welcome');
});

// Design System Reference Page
Route::get('/design-system', function () {
    return view('design-system');
})->name('design-system');

// Public "Shop" Route
Route::get('/shop', [ProductController::class, 'shop'])->name('shop.index');

// Cart Routes
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart', [CartController::class, 'store'])->name('cart.store');
Route::patch('/cart/{rowId}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/remove/{rowId}', [CartController::class, 'destroy'])->name('cart.destroy'); 
Route::delete('/cart/clear', [CartController::class, 'clear'])->name('cart.clear'); 

// Checkout (public view, but auth for submission)
Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index'); 

// Regular User Dashboard
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // User Orders
    Route::get('/orders', [OrderController::class, 'userIndex'])->name('orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'userShow'])->name('orders.show');

    // Checkout submission
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
});

// Admin Routes
Route::middleware(['auth', \App\Http\Middleware\CheckIsAdmin::class])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::resource('products', ProductController::class);
    Route::resource('categories', CategoryController::class);

    // Users Management
Route::get('/users', [AdminController::class, 'users'])->name('users.index');

// ORDERS - NOW CORRECTLY POINTING TO AdminController
Route::get('/orders', [AdminController::class, 'orders'])->name('orders.index');
Route::get('/orders/{order}', [AdminController::class, 'showOrder'])->name('orders.show');
Route::patch('/orders/{order}/status', [AdminController::class, 'updateOrderStatus'])->name('orders.updateStatus');
Route::delete('/orders/{order}', [AdminController::class, 'destroyOrder'])->name('orders.destroy');
});

require __DIR__.'/auth.php';