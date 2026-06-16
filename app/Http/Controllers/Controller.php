<?php

namespace App\Http\Controllers;
use App\Models\Produk;
use App\Models\Customer;
use App\Models\Penjualan;

class AdminController extends Controller
{
    public function dashboard()
    {
    return view('admin.dashboard', [
        'totalProduk' => Produk::count(),
        'totalCustomer' => Customer::count(),
        'totalPenjualan' => Penjualan::count()
    ]);
}
}
