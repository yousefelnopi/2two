<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Visit;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'visits' => Visit::count(),
            'newOrders' => Order::where('status', 'new')->count(),
            'sales' => Order::where('status', 'delivered')->sum('total'),
        ]);
    }
}
