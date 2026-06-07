<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\Admin;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\TestimonialController;
use App\Http\Controllers\Admin\TestimonialController as AdminTestimonialController;


// ── FRONTEND (publik) ──
Route::get('/', [HomeController::class, 'index'])->name('home');

// Testimonial
Route::middleware('auth')->group(function () {

    Route::get(
        '/testimonials/create/{order}',
        [TestimonialController::class,'create']
    )->name('testimonials.create');

    Route::post(
        '/testimonials/store',
        [TestimonialController::class,'store']
    )->name('testimonials.store');

});

//return
Route::view('/returns', 'returns.index')->name('returns');

// FAQ
Route::get('/faq', [FaqController::class, 'index'])->name('faq');

Route::get('/products', [ProductController::class, 'index'])
    ->name('products.index');

Route::get('/products/{product:slug}', [ProductController::class, 'show'])
    ->name('products.show');
        // ── CATEGORIES ──
        Route::get('/categories/{category:slug}', [Admin\CategoryController::class, 'index'])
            ->name('categories.show');
            Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])
    ->name('admin.categories.destroy');

Route::view('/about', 'about')->name('about');


// ── USER (wajib login) ──
Route::middleware('auth')->group(function () {

    // =========================
    // CART
    // =========================
    Route::get('/cart', [CartController::class, 'index'])
        ->name('cart.index');

    Route::post('/cart/{product}', [CartController::class, 'add'])
        ->name('cart.add');

    Route::patch('/cart/items/{cartItem}', [CartController::class, 'update'])
        ->name('cart.update');

    Route::delete('/cart/items/{cartItem}', [CartController::class, 'remove'])
        ->name('cart.remove');

    Route::delete('/cart', [CartController::class, 'clear'])
        ->name('cart.clear');


    // =========================
    // WISHLIST
    // =========================
    Route::get('/wishlist', [WishlistController::class, 'index'])
        ->name('wishlist.index');

    Route::post('/wishlist/{product}', [WishlistController::class, 'store'])
        ->name('wishlist.store');

    Route::delete('/wishlist/{product}', [WishlistController::class, 'destroy'])
        ->name('wishlist.destroy');


    // =========================
    // CHECKOUT
    // =========================
   Route::get('/checkout', [CheckoutController::class, 'index'])
    ->name('checkout.index');

    Route::get('/checkout/direct/{id}', [CheckoutController::class, 'directCheckout'])
        ->middleware('auth')
        ->name('checkout.direct');

    Route::post('/checkout', [CheckoutController::class, 'process'])
        ->name('checkout.process');

    Route::get('/checkout/success', [CheckoutController::class, 'success'])
        ->name('checkout.success');

    // =========================
    // ORDERS
    // =========================
    Route::get('/orders', [OrderController::class, 'index'])
        ->name('orders.index');

    Route::get('/orders/{order}', [OrderController::class, 'show'])
        ->name('orders.show');
});


// ── PROFILE ──
Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});


// ── ADMIN ──
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'admin'])
    ->group(function () {

        // Dashboard
        Route::get('/', [Admin\DashboardController::class, 'index'])
            ->name('dashboard');

        // Categories
        Route::resource('categories', \App\Http\Controllers\Admin\CategoryController::class);

        // Products
        Route::resource('products', Admin\ProductController::class);

        // Orders
        Route::get('/orders', [Admin\OrderController::class, 'index'])
            ->name('orders.index');

        Route::get('/orders/{order}', [Admin\OrderController::class, 'show'])
            ->name('orders.show');

        Route::patch('/orders/{order}/status', [Admin\OrderController::class, 'updateStatus'])
            ->name('orders.update-status');
            
       // Testimonials
    Route::get(
        '/testimonials',
        [AdminTestimonialController::class, 'index']
    )->name('testimonials.index');

    Route::patch(
        '/testimonials/{testimonial}/approve',
        [AdminTestimonialController::class, 'approve']
    )->name('testimonials.approve');

    Route::patch(
        '/testimonials/{testimonial}/reject',
        [AdminTestimonialController::class, 'reject']
    )->name('testimonials.reject');
    });

require __DIR__.'/auth.php';