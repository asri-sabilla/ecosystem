<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Penjualan;
use App\Models\Produk;

class AdminController extends Controller
{
    public function dashboard()
    {
        return view('admin.dashboard', [
            'totalProduk' => Produk::count(),
            'totalCustomer' => Customer::count(),
            'totalPenjualan' => Penjualan::count(),
        ]);
    }

    public function produk()
    {
        return view('admin.manajemenProduk');
    }

    public function waste()
    {
        return view('admin.waste');
    }

    public function order()
    {
        return view('admin.order');
    }

    public function laporan()
    {
        return view('admin.laporan');
    }

    public function analytic()
    {
        return view('admin.analytic');
    }

    public function report()
    {
        return view('admin.report');
    }
}
