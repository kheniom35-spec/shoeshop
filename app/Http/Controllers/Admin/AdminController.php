<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\Order;

class AdminController extends Controller {
    public function dashboard() {
        $products = Product::count();
        $orders = Order::count();
        $revenue = Order::where('status', '!=', 'cancelled')->sum('total');
        $recentOrders = Order::latest()->take(5)->get();
        return view('admin.dashboard', compact('products', 'orders', 'revenue', 'recentOrders'));
    }
}
