<?php
namespace App\Http\Controllers;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;

class OrderController extends Controller {
    public function checkout() {
        $cart = session()->get('cart', []);
        if (empty($cart)) return redirect()->route('cart.index')->with('error', 'Cart is empty!');
        $total = array_sum(array_map(fn($item) => $item['price'] * $item['quantity'], $cart));
        return view('orders.checkout', compact('cart', 'total'));
    }

    public function store(Request $request) {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required|string|max:20',
            'address' => 'required|string',
        ]);
        $cart = session()->get('cart', []);
        if (empty($cart)) return redirect()->route('cart.index')->with('error', 'Cart is empty!');
        $total = array_sum(array_map(fn($item) => $item['price'] * $item['quantity'], $cart));
        $order = Order::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
            'total' => $total,
            'status' => 'pending',
        ]);
        foreach ($cart as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item['id'],
                'quantity' => $item['quantity'],
                'price' => $item['price'],
                'size' => $item['size'] ?? '',
            ]);
        }
        session()->forget('cart');
        return redirect()->route('orders.confirmation', $order->id);
    }

    public function confirmation($id) {
        $order = Order::with('items.product')->findOrFail($id);
        return view('orders.confirmation', compact('order'));
    }
}
