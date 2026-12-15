<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'stats' => [
                'products' => Product::count(),
                'activeProducts' => Product::active()->count(),
                'categories' => Category::count(),
                'orders' => Order::count(),
                'revenue' => (int) Order::where('status', '!=', 'dibatalkan')->sum('total'),
                'lowStock' => Product::where('stock', '<=', 10)->count(),
                'users' => User::count(),
                'admins' => User::where('is_admin', true)->where('is_active', true)->count(),
            ],
            'recentOrders' => Order::latest()->take(5)->get(),
            'topProducts' => Product::with('category')->orderByDesc('sold')->take(5)->get(),
            'lowStockProducts' => Product::with('category')->where('stock', '<=', 10)
                ->orderBy('stock')->take(5)->get(),
        ]);
    }
}
