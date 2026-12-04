<?php
namespace App\Http\Controllers;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\View\View;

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
            'user_id' => auth()->id(),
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

    public function index(): View {
        $orders = Order::forCustomer(auth()->user())
            ->with('items.product')
            ->latest()
            ->paginate(10);

        return view('orders.index', compact('orders'));
    }

    public function track($id): View {
        $order = $this->findCustomerOrder($id);

        return view('orders.track', compact('order'));
    }

    public function confirmation($id): View {
        $order = $this->findCustomerOrder($id);

        return view('orders.confirmation', compact('order'));
    }

    private function findCustomerOrder($id): Order {
        return Order::forCustomer(auth()->user())
            ->with('items.product')
            ->findOrFail($id);
    }
}
