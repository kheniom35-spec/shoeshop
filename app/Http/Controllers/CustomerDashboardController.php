<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class CustomerDashboardController extends Controller
{
    /**
     * Show the customer dashboard after user login.
     */
    public function index()
    {
        $user = Auth::user();

        $orders = Order::forCustomer($user);

        $stats = [
            'total_orders' => (clone $orders)->count(),
            'total_spent' => (clone $orders)->where('status', '!=', 'cancelled')->sum('total'),
            'active_orders' => (clone $orders)->whereIn('status', ['pending', 'processing', 'shipped'])->count(),
            'completed_orders' => (clone $orders)->whereIn('status', ['delivered', 'completed'])->count(),
        ];

        $recentOrders = (clone $orders)->with('items.product')->latest()->take(5)->get();
        $featuredProducts = Product::with('category')
            ->where('stock', '>', 0)
            ->orderByDesc('featured')
            ->latest()
            ->take(4)
            ->get();
        $wishlistProductIds = $user->wishlist()
            ->pluck('products.id')
            ->map(fn ($productId) => (int) $productId)
            ->all();
        $wishlistCount = count($wishlistProductIds);
        $cartCount = collect(session('cart', []))->sum('quantity');

        return view('customer.dashboard', compact(
            'user',
            'stats',
            'recentOrders',
            'featuredProducts',
            'cartCount',
            'wishlistProductIds',
            'wishlistCount'
        ));
    }
}
