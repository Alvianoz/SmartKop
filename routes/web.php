<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\HistoryController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;

// ... (Route Login & Register) ...
Route::get('/', function () {
    return redirect('/login');
});

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

// Rute yang memerlukan login (dilindungi middleware)
Route::middleware(['auth'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // --- RUTE UNTUK SEMUA ROLE (Anggota, Kasir, Pengelola) ---
    Route::get('/home', [HomeController::class, 'index'])->name('home');
    Route::get('/history', [HistoryController::class, 'index'])->name('history.index');
    Route::get('/history/{id}', [HistoryController::class, 'show'])->name('history.show');
    Route::delete('/history/{id}', [HistoryController::class, 'destroy'])->name('history.destroy');
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profile/update', [ProfileController::class, 'updateProfile'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::post('/profile/photo', [ProfileController::class, 'updatePhoto'])->name('profile.photo.update');

    // --- RUTE HANYA UNTUK KASIR & PENGELOLA ---
    Route::middleware(['role:kasir,pengelola'])->group(function () {
        // Shop Routes
        Route::get('/shop', [ShopController::class, 'index'])->name('shop.index');
        Route::post('/shop/checkout', [ShopController::class, 'checkout'])->name('shop.checkout');
        Route::get('/shop/receipt/{id}', [ShopController::class, 'receipt'])->name('shop.receipt');

        // Product Management Routes
        Route::get('/manage', [ProductController::class, 'index'])->name('products.index');
        Route::post('/products', [ProductController::class, 'store'])->name('products.store');
        Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');
        Route::put('/products/{product}/restock', [ProductController::class, 'restock'])->name('products.restock');
        Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');
        
        // QR Code Routes
        Route::get('/products/{id}/qr', [ProductController::class, 'showQR'])->name('products.qr.show');
    });

    // --- RUTE HANYA UNTUK PENGELOLA ---
    Route::middleware(['role:pengelola'])->group(function () {
        Route::get('/manage-users', [UserController::class, 'index'])->name('users.index');
        Route::put('/users/{user}/update-role', [UserController::class, 'updateRole'])->name('users.update.role');
    });
});

// API Route untuk QR Scanner (tidak perlu auth karena diakses via AJAX)
Route::get('/api/product/{id}', [ShopController::class, 'getProductByQR']);