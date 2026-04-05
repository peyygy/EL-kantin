<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Menu;
use App\Models\Order;
use App\Models\SalesReport;

class AdminController extends Controller
{
    /**
     * Admin Dashboard
     */
    public function dashboard()
    {
        $adminCanteen = Auth::user()->canteen_id;
        
        $todayOrders = Order::where('canteen_id', $adminCanteen)
            ->whereDate('created_at', today())
            ->count();

        $pendingOrders = Order::where('canteen_id', $adminCanteen)
            ->whereIn('status', ['pending', 'confirmed'])
            ->count();

        $totalRevenue = Order::where('canteen_id', $adminCanteen)
            ->where('status', 'completed')
            ->sum('total_price');

        $totalMenus = Menu::where('canteen_id', $adminCanteen)->count();

        $recentOrders = Order::where('canteen_id', $adminCanteen)
            ->with('user')
            ->latest()
            ->take(10)
            ->get();

        return view('admin.dashboard', [
            'todayOrders' => $todayOrders,
            'pendingOrders' => $pendingOrders,
            'totalRevenue' => $totalRevenue,
            'totalMenus' => $totalMenus,
            'recentOrders' => $recentOrders,
        ]);
    }

    /**
     * View reports
     */
    public function reports()
    {
        $adminCanteen = Auth::user()->canteen_id;
        
        $salesReports = SalesReport::where('canteen_id', $adminCanteen)
            ->latest()
            ->paginate(20);

        return view('admin.reports', ['reports' => $salesReports]);
    }
}
