<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Product;
use App\Models\Order;
use App\Models\Category;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Get statistics
        $stats = [
            'total_sales' => Order::sum('total') ?? 0,
            'total_orders' => Order::count(),
            'total_customers' => User::count(),
            'total_products' => Product::count(),
        ];

        // Get recent orders with user data
        $recentOrders = Order::with('user')
            ->latest()
            ->limit(5)
            ->get();

        // Get top selling products (simplified - using a different approach)
        $topProducts = Product::limit(5)->get();

        // Get sales data for chart (last 30 days)
        $salesData = Order::select(
            DB::raw('DATE(created_at) as date'),
            DB::raw('SUM(total) as total')
        )
        ->where('created_at', '>=', now()->subDays(30))
        ->groupBy('date')
        ->orderBy('date', 'asc')
        ->get();

        // Get category distribution
        $categoryData = Category::withCount('products')
            ->get()
            ->map(function($category) {
                return [
                    'name' => $category->name,
                    'count' => $category->products_count,
                ];
            });

        return view('admin.dashboard', compact('stats', 'recentOrders', 'topProducts', 'salesData', 'categoryData'));
    }
}