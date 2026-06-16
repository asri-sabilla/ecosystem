<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ShopController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');
Route::view('/products', 'products')->name('products');
Route::view('/kerajinan', 'kerajinan')->name('kerajinan');
Route::view('/pupuk-padat', 'pupukpadat')->name('pupuk-padat');
Route::view('/pupuk-cair', 'pupukcair')->name('pupuk-cair');

Route::get('/shop', [ShopController::class, 'index'])->name('shop.index');
Route::post('/shop/{product}/favorite', [ShopController::class, 'toggleFavorite'])->name('shop.favorite');

Route::get('/keranjang', [CartController::class, 'index'])->name('cart.index');
Route::get('/cart', [CartController::class, 'index']);
Route::post('/cart/{product}', [CartController::class, 'add'])->name('cart.add');
Route::patch('/cart/{product}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/{product}', [CartController::class, 'remove'])->name('cart.remove');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/checkout', [CheckoutController::class, 'show'])->name('checkout.show');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
    Route::get('/invoice', [CheckoutController::class, 'latestInvoice'])->name('invoice.latest');
    Route::get('/invoice/{order}', [CheckoutController::class, 'invoice'])->name('invoice.show');
    Route::get('/account', [AccountController::class, 'index'])->name('account');
    Route::get('/admin/dashboard', [AccountController::class, 'index']);
});
