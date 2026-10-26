<?php
namespace App\Http\Controllers;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller {
    public function index() {
        $cart = session()->get('cart', []);
        $total = array_sum(array_map(fn($item) => $item['price'] * $item['quantity'], $cart));
        return view('cart.index', compact('cart', 'total'));
    }

    public function add(Request $request, $id) {
        $product = Product::findOrFail($id);
        $cart = session()->get('cart', []);
        $key = $id . '_' . ($request->size ?? 'default');
        if (isset($cart[$key])) {
            $cart[$key]['quantity'] += $request->quantity ?? 1;
        } else {
            $cart[$key] = [
                'id' => $product->id,
                'name' => $product->name,
                'price' => $product->price,
                'image' => $product->image,
                'size' => $request->size ?? '',
                'quantity' => $request->quantity ?? 1,
            ];
        }
        session()->put('cart', $cart);
        return redirect()->back()->with('success', $product->name . ' added to cart!');
    }

    public function update(Request $request, $key) {
        $cart = session()->get('cart', []);
        if (isset($cart[$key])) {
            if ($request->quantity > 0) {
                $cart[$key]['quantity'] = $request->quantity;
            } else {
                unset($cart[$key]);
            }
            session()->put('cart', $cart);
        }
        return redirect()->route('cart.index')->with('success', 'Cart updated!');
    }

    public function remove($key) {
        $cart = session()->get('cart', []);
        unset($cart[$key]);
        session()->put('cart', $cart);
        return redirect()->route('cart.index')->with('success', 'Item removed from cart!');
    }
}
