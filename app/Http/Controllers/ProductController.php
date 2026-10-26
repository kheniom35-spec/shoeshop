<?php
namespace App\Http\Controllers;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller {
    public function index(Request $request) {
        $query = Product::with('category');
        if ($request->category) {
            $query->whereHas('category', fn($q) => $q->where('slug', $request->category));
        }
        if ($request->search) {
            $query->where('name', 'like', '%'.$request->search.'%');
        }
        if ($request->sort == 'price_asc') $query->orderBy('price');
        elseif ($request->sort == 'price_desc') $query->orderByDesc('price');
        else $query->latest();
        $products = $query->paginate(9);
        $categories = Category::all();
        return view('products.index', compact('products', 'categories'));
    }

    public function show($slug) {
        $product = Product::where('slug', $slug)->with('category')->firstOrFail();
        $related = Product::where('category_id', $product->category_id)->where('id', '!=', $product->id)->take(4)->get();
        return view('products.show', compact('product', 'related'));
    }
}
