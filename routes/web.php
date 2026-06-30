<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\AdminController;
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
    Route::get('/logout', [AuthController::class, 'logout']);
    Route::get('/checkout', [CheckoutController::class, 'show'])->name('checkout.show');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
    Route::get('/invoice', [CheckoutController::class, 'latestInvoice'])->name('invoice.latest');
    Route::get('/invoice/{order}', [CheckoutController::class, 'invoice'])->name('invoice.show');
    Route::post('/invoice/{order}/confirm-payment', [CheckoutController::class, 'confirmPayment'])->name('invoice.confirm-payment');
    Route::get('/account', [AccountController::class, 'index'])->name('account');
});

Route::redirect('/dashboard', '/admin/dashboard')->name('dashboard');

Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/dashboard/metrics', [AdminController::class, 'metrics'])->name('dashboard.metrics');
    Route::get('/report', [AdminController::class, 'report'])->name('report');
    Route::post('/report/import', [AdminController::class, 'importReport'])->name('report.import');
    Route::get('/report/{type}/{format}', [AdminController::class, 'exportReport'])->name('report.export');
    Route::get('/analytic', [AdminController::class, 'analytic'])->name('analytic');
    Route::get('/analytics', [AdminController::class, 'analytic'])->name('analytics');
    Route::get('/analytics/export/excel', [AdminController::class, 'exportAnalyticsExcel'])->name('analytics.export.excel');
    Route::get('/analytics/report-ai/pdf', [AdminController::class, 'generateAiReportPdf'])->name('analytics.report-ai.pdf');
    Route::get('/laporan', [AdminController::class, 'laporan'])->name('laporan');
    Route::get('/manajemen-produk', [AdminController::class, 'produk'])->name('produk');
    Route::post('/manajemen-produk', [AdminController::class, 'storeProduk'])->name('produk.store');
    Route::get('/manajemen-produk/export/excel', [AdminController::class, 'exportProdukExcel'])->name('produk.export.excel');
    Route::get('/manajemen-produk/export/pdf', [AdminController::class, 'exportProdukPdf'])->name('produk.export.pdf');
    Route::get('/order', [AdminController::class, 'order'])->name('order');
    Route::get('/order/{order}', [AdminController::class, 'showOrder'])->name('order.show');
    Route::patch('/order/{order}/status', [AdminController::class, 'updateOrderStatus'])->name('order.status');
    Route::get('/karyawan', [AdminController::class, 'karyawan'])->name('karyawan');
    Route::post('/karyawan', [AdminController::class, 'storeKaryawan'])->name('karyawan.store');
    Route::put('/karyawan/{karyawan}', [AdminController::class, 'updateKaryawan'])->name('karyawan.update');
    Route::delete('/karyawan/{karyawan}', [AdminController::class, 'destroyKaryawan'])->name('karyawan.destroy');
    Route::get('/waste', [AdminController::class, 'waste'])->name('waste');
    Route::post('/waste/pengumpulan', [AdminController::class, 'storePengumpulan'])->name('waste.pengumpulan.store');
    Route::put('/waste/pengumpulan/{pengumpulan}', [AdminController::class, 'updatePengumpulan'])->name('waste.pengumpulan.update');
    Route::delete('/waste/pengumpulan/{pengumpulan}', [AdminController::class, 'destroyPengumpulan'])->name('waste.pengumpulan.destroy');
    Route::post('/waste/pemilahan', [AdminController::class, 'storePemilahan'])->name('waste.pemilahan.store');
    Route::delete('/waste/pemilahan/{pemilahan}', [AdminController::class, 'destroyPemilahan'])->name('waste.pemilahan.destroy');
});

Route::prefix('dashboard')->group(function () {
    Route::redirect('/dashboard', '/admin/dashboard');
    Route::redirect('/produk', '/admin/manajemen-produk');
    Route::redirect('/waste', '/admin/waste');
    Route::redirect('/order', '/admin/order');
    Route::redirect('/karyawan', '/admin/karyawan');
    Route::redirect('/laporan', '/admin/laporan');
    Route::redirect('/analytics', '/admin/analytics');
});

