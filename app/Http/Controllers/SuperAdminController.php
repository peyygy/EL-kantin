<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Canteen;
use App\Models\Order;

class SuperAdminController extends Controller
{
    /**
     * SuperAdmin Dashboard
     */
    public function dashboard()
    {
        $totalUsers = User::count();
        $totalCanteens = Canteen::count();
        $totalOrders = Order::count();
        $totalRevenue = Order::where('status', 'completed')->sum('total_price');

        $recentOrders = Order::latest()->take(10)->get();

        return view('superadmin.dashboard', [
            'totalUsers' => $totalUsers,
            'totalCanteens' => $totalCanteens,
            'totalOrders' => $totalOrders,
            'totalRevenue' => $totalRevenue,
            'recentOrders' => $recentOrders,
        ]);
    }

    /**
     * View reports
     */
    public function reports()
    {
        return view('superadmin.reports');
    }

    /**
     * System settings
     */
    public function settings()
    {
        return view('superadmin.settings');
    }
}
