<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function dashboard(): View
    {
        $now = now();
        $chartStart = $now->copy()->startOfMonth()->subMonths(11);
        $ordersForChart = Order::query()
            ->whereBetween('created_at', [$chartStart, $now])
            ->get(['created_at', 'status', 'total'])
            ->groupBy(fn (Order $order) => $order->created_at->format('Y-m'));

        $monthlyData = collect(range(0, 11))
            ->map(function (int $offset) use ($chartStart, $ordersForChart): array {
                $month = $chartStart->copy()->addMonths($offset);
                $monthOrders = $ordersForChart->get($month->format('Y-m'), collect());

                return [
                    'label' => $month->format('M'),
                    'orders' => $monthOrders->count(),
                    'sales' => $monthOrders->where('status', '!=', 'cancelled')->sum('total'),
                ];
            });

        $products = Product::count();
        $orders = Order::count();
        $pendingOrders = Order::where('status', 'pending')->count();
        $dispatchedOrders = Order::whereIn('status', ['shipped', 'dispatched'])->count();
        $deliveredOrders = Order::whereIn('status', ['delivered', 'completed'])->count();
        $revenue = Order::whereNotIn('status', ['cancelled'])->sum('total');

        $customerQuery = User::query()
            ->where('is_admin', false)
            ->where(function ($query) {
                $query->whereNull('role')->orWhere('role', '!=', 'admin');
            });
        $customerCount = (clone $customerQuery)->count();
        $newCustomerCount = (clone $customerQuery)
            ->where('created_at', '>=', $now->copy()->startOfMonth())
            ->count();

        $topProducts = OrderItem::query()
            ->select('order_items.product_id')
            ->selectRaw('SUM(order_items.quantity) as quantity_sold')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->whereNotIn('orders.status', ['cancelled'])
            ->groupBy('order_items.product_id')
            ->orderByDesc('quantity_sold')
            ->with('product')
            ->take(3)
            ->get();

        $recentOrders = Order::with('items.product')->latest()->take(6)->get();

        return view('admin.dashboard', compact(
            'products',
            'orders',
            'pendingOrders',
            'dispatchedOrders',
            'deliveredOrders',
            'revenue',
            'customerCount',
            'newCustomerCount',
            'monthlyData',
            'topProducts',
            'recentOrders'
        ));
    }
}
