<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReviewController;
use App\Http\Middleware\AdminNotifications;
use App\Http\Middleware\TrackVisits;
use Illuminate\Support\Facades\Route;

Route::middleware(TrackVisits::class)->group(function () {
    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::get('/shop', [CategoryController::class, 'index'])->name('shop');
    Route::get('/category/{category:slug}', [CategoryController::class, 'show'])->name('category');
    Route::get('/product/{product:slug}', [ProductController::class, 'show'])->name('product');
    Route::get('/contact', [ContactController::class, 'create'])->name('contact');
    Route::post('/contact', [ContactController::class, 'store'])->middleware('throttle:5,1')->name('contact.store');
    Route::get('/reviews', [ReviewController::class, 'index'])->name('reviews');
    Route::post('/reviews', [ReviewController::class, 'store'])->middleware('throttle:5,1')->name('reviews.store');

    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart', [CartController::class, 'store'])->name('cart.store');
    Route::patch('/cart/{variant}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/{variant}', [CartController::class, 'destroy'])->name('cart.destroy');

    Route::get('/checkout', [CheckoutController::class, 'create'])->name('checkout');
    Route::post('/checkout', [CheckoutController::class, 'store'])->middleware('throttle:5,1')->name('checkout.store');
    Route::get('/order/success', [CheckoutController::class, 'success'])->name('checkout.success');
});

// اللينك اللي في إيميل الباسورد محتاج الاسم password.reset بالظبط
Route::get('/admin/reset-password/{token}', [Admin\PasswordController::class, 'edit'])
    ->middleware('guest')->name('password.reset');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('login', [Admin\AuthController::class, 'create'])->name('login');
        Route::post('login', [Admin\AuthController::class, 'store'])->middleware('throttle:5,1');
        Route::get('forgot-password', [Admin\PasswordController::class, 'request'])->name('password.request');
        Route::post('forgot-password', [Admin\PasswordController::class, 'email'])->middleware('throttle:3,1')->name('password.email');
        Route::post('reset-password', [Admin\PasswordController::class, 'update'])->name('password.update');
    });

    Route::middleware(['auth', AdminNotifications::class])->group(function () {
        Route::get('notifications', [Admin\NotificationController::class, 'index'])->name('notifications.index');
        Route::get('notifications/poll', [Admin\NotificationController::class, 'poll'])->name('notifications.poll');

        Route::post('logout', [Admin\AuthController::class, 'destroy'])->name('logout');
        Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');

        Route::resource('categories', Admin\CategoryController::class)->except('show', 'destroy');
        Route::resource('products', Admin\ProductController::class)->except('show');
        Route::post('products/{product}/colors', [Admin\ProductController::class, 'storeColor'])->name('products.colors.store');
        Route::put('product-colors/{productColor}', [Admin\ProductController::class, 'updateStock'])->name('product-colors.update');
        Route::delete('product-colors/{productColor}', [Admin\ProductController::class, 'destroyColor'])->name('product-colors.destroy');
        Route::resource('colors', Admin\ColorController::class)->only('index', 'store', 'update', 'destroy');
        Route::resource('governorates', Admin\GovernorateController::class)->only('index', 'store', 'update');

        Route::get('orders', [Admin\OrderController::class, 'index'])->name('orders.index');
        Route::get('orders/{order}', [Admin\OrderController::class, 'show'])->name('orders.show');
        Route::post('orders/{order}/confirm', [Admin\OrderController::class, 'confirm'])->name('orders.confirm');
        Route::patch('orders/{order}/status', [Admin\OrderController::class, 'updateStatus'])->name('orders.status');

        Route::get('reviews', [Admin\ReviewController::class, 'index'])->name('reviews.index');
        Route::patch('reviews/{review}', [Admin\ReviewController::class, 'toggle'])->name('reviews.toggle');
        Route::delete('reviews/{review}', [Admin\ReviewController::class, 'destroy'])->name('reviews.destroy');

        Route::resource('messages', Admin\MessageController::class)->only('index', 'show', 'destroy');
        Route::get('video', [Admin\HeroController::class, 'index'])->name('hero.index');
        Route::post('video', [Admin\HeroController::class, 'store'])->name('hero.store');
        Route::get('logo', [Admin\LogoController::class, 'index'])->name('logo.index');
        Route::put('logo', [Admin\LogoController::class, 'update'])->name('logo.update');
        Route::get('content', [Admin\ContentController::class, 'edit'])->name('content.edit');
        Route::put('content', [Admin\ContentController::class, 'update'])->name('content.update');
    });
});
