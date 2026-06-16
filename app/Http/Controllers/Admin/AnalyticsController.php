<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Analytics;

class AnalyticsController extends Controller
{
    public function index()
    {
        $analytics = Analytics::all();

        return view('admin.analytics', compact('analytics'));
    }
}