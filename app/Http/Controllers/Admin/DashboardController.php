<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\Category;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        // Total Revenue (dari order yang sudah paid/shipped/delivered)
        $totalRevenue = Order::whereIn('status', ['paid', 'shipped', 'delivered'])
            ->sum('total_amount');

        // Pending Orders (status pending)
        $pendingOrders = Order::where('status', 'pending')->count();

        // Orders to Ship (status paid)
        $toShipOrders = Order::where('status', 'paid')->count();

        // Total Products
        $totalProducts = Product::count();

        // Low Stock Products (stok < 5)
        $lowStockProducts = Product::where('stock', '<', 5)->count();

        // Total Users
        $totalUsers = User::where('role', 'user')->count();

        // Total Orders
        $totalOrders = Order::count();

        // Recent Orders (5 terbaru)
        $recentOrders = Order::with('user')
            ->latest()
            ->limit(5)
            ->get();

        // Top Products (5 produk dengan penjualan terbanyak)
        $topProducts = Product::with('category', 'orderItems')
            ->get()
            ->map(function ($product) {
                $product->total_sold = $product->orderItems->sum('quantity');
                return $product;
            })
            ->sortByDesc('total_sold')
            ->take(5)
            ->values();

        // Order Status Distribution
        $statusCounts = [
            'pending' => Order::where('status', 'pending')->count(),
            'paid' => Order::where('status', 'paid')->count(),
            'shipped' => Order::where('status', 'shipped')->count(),
            'delivered' => Order::where('status', 'delivered')->count(),
            'cancelled' => Order::where('status', 'cancelled')->count(),
        ];

        return view('admin.dashboard', compact(
            'totalRevenue',
            'pendingOrders',
            'toShipOrders',
            'totalProducts',
            'lowStockProducts',
            'totalUsers',
            'totalOrders',
            'recentOrders',
            'topProducts',
            'statusCounts'
        ));
    }
}
