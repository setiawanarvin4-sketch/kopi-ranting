<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\Promo;
use App\Models\Gallery;
use App\Models\Order;

class DashboardController extends Controller
{
    public function index()
    {
        $today = now()->toDateString();
        $stats = [
            'products'        => Product::where('is_active', true)->count(),
            'categories'      => Category::count(),
            'promos'          => Promo::where('is_active', true)->count(),
            'galleries'       => Gallery::count(),
            'orders'          => Order::count(),
            'orders_new'      => Order::where('status', 'pending')->count(),
            'done_today'      => Order::where('status', 'done')->whereDate('updated_at', $today)->count(),
            'revenue_today'   => Order::where('status', 'done')->whereDate('updated_at', $today)->sum('total'),
            'today'           => $today,
        ];
        $latestProducts = Product::with('category')->where('is_active', true)->latest()->take(10)->get();
        $latestOrders   = Order::with('items')->latest()->take(5)->get();
        return view('admin.dashboard', compact('stats', 'latestProducts', 'latestOrders'));
    }
}
