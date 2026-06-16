<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;

// Halaman utama
Route::get('/', function () {
    return view('welcome');
});

// Daftar Route untuk semua halaman Admin
Route::get('/admin/dashboard', function () {
    return view('admin.dashboard');
});

Route::get('/admin/report', function () {
    return view('admin.report');
});

Route::get('/admin/analytic', function () {
    return view('admin.analytic');
});

Route::get('/admin/laporan', function () {
    return view('admin.laporan');
});

Route::get('/admin/manajemen-produk', function () {
    return view('admin.manajemenProduk');
});

Route::get('/admin/order', function () {
    return view('admin.order');
});

Route::get('/admin/waste', function () {
    return view('admin.waste');
});

Route::get('/dashboard', [AdminController::class, 'dashboard']);

Route::get('/produk', [AdminController::class, 'produk']);

Route::get('/waste', [AdminController::class, 'waste']);

Route::get('/order', [AdminController::class, 'order']);

Route::get('/laporan', [AdminController::class, 'laporan']);

Route::get('/analytic', [AdminController::class, 'analytic']);

Route::get('/report', [AdminController::class, 'report']);

use App\Http\Controllers\Admin\AnalyticsController;

Route::get('/analytics', [AnalyticsController::class, 'index']);