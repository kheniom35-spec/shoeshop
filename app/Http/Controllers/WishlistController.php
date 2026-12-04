<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class WishlistController extends Controller
{
    public function index(): View
    {
        $products = auth()->user()
            ->wishlist()
            ->with('category')
            ->orderByPivot('created_at', 'desc')
            ->paginate(12);

        return view('wishlist.index', compact('products'));
    }

    public function store(Product $product): RedirectResponse
    {
        auth()->user()->wishlist()->syncWithoutDetaching([$product->id]);

        return back()->with('success', $product->name . ' was added to your wishlist.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        auth()->user()->wishlist()->detach($product->id);

        return back()->with('success', $product->name . ' was removed from your wishlist.');
    }
}
