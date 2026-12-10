<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $paid = [OrderStatus::Paid, OrderStatus::Shipped, OrderStatus::Delivered];
        $month = Order::whereIn('status', $paid)->where('created_at', '>=', now()->startOfMonth());

        return view('admin.dashboard', [
            'revenueMonth' => (clone $month)->sum('total'),
            'ordersMonth' => (clone $month)->count(),
            'pendingOrders' => Order::where('status', OrderStatus::Pending)->count(),
            'customers' => User::where('is_admin', false)->count(),
            'lowStock' => Product::active()->where('stock', '<=', 5)->orderBy('stock')->take(8)->get(),
            'recentOrders' => Order::latest()->take(8)->get(),
        ]);
    }
}
