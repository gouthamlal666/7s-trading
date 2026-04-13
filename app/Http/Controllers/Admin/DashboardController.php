<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\View\View;
use Throwable;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'products' => 0,
            'orders' => 0,
            'pending_orders' => 0,
            'admins' => 0,
            'customers' => 0,
        ];
        $recentOrders = collect();
        $recentProducts = collect();
        $recentUsers = collect();
        $dashboardWarning = null;

        try {
            $stats = [
                'products' => Product::count(),
                'orders' => Order::count(),
                'pending_orders' => Order::where('status', 'pending')->count(),
                'admins' => User::where('is_admin', true)->count(),
                'customers' => User::where('is_admin', false)->count(),
            ];

            $recentOrders = Order::query()
                ->withSum('items as subtotal_amount', 'line_total')
                ->latest()
                ->take(8)
                ->get();
            $recentProducts = Product::latest()->take(8)->get();
            $recentUsers = User::where('is_admin', false)->latest()->take(8)->get();
        } catch (Throwable $e) {
            report($e);
            $dashboardWarning = 'Dashboard data is temporarily unavailable. Please verify database settings and try again.';
        }

        return view('admin.dashboard', compact('stats', 'recentOrders', 'recentProducts', 'recentUsers', 'dashboardWarning'));
    }
}
