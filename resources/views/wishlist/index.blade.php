@extends('layouts.app')
@section('title', 'My Wishlist')

@section('styles')
<style>
    .customer-page { min-height: 65vh; padding: 2rem 0 4rem; background: #f4f6fa; }
    .wishlist-product { height: 100%; overflow: hidden; border: 1px solid #edf0f5; border-radius: 18px; background: #fff; box-shadow: 0 8px 24px rgba(17,31,55,.045); }
    .wishlist-product-image { width: 100%; height: 205px; object-fit: cover; background: #f0f3f8; }
    .wishlist-heart { position: absolute; top: .8rem; right: .8rem; display: grid; width: 38px; height: 38px; place-items: center; border: 0; border-radius: 50%; color: #e34f65; background: #fff; }
</style>
@endsection

@section('content')
<main class="customer-page">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <a href="{{ route('customer.dashboard') }}" class="small text-decoration-none text-muted"><i class="fas fa-arrow-left me-1"></i>Dashboard</a>
                <h1 class="h3 fw-bold mt-2 mb-0" style="color:#101a31">My Wishlist</h1>
                <p class="text-muted small mb-0">Keep the shoes you love in one place.</p>
            </div>
            <a href="{{ route('products.index') }}" class="btn text-white rounded-pill px-4" style="background:#f27b35"><i class="fas fa-compass me-2"></i>Discover Shoes</a>
        </div>

        @if($products->isEmpty())
            <div class="rounded-4 bg-white text-center p-5 shadow-sm">
                <div class="mx-auto mb-3 rounded-4" style="display:grid;place-items:center;width:60px;height:60px;background:#fff0e5;color:#d96524"><i class="far fa-heart fa-lg"></i></div>
                <h2 class="h5 fw-bold">Your wishlist is waiting</h2>
                <p class="text-muted">Save your favorite footwear here and come back when you're ready.</p>
                <a href="{{ route('products.index') }}" class="btn text-white rounded-pill px-4" style="background:#f27b35">Browse Collection</a>
            </div>
        @else
            <div class="row g-4">
                @foreach($products as $product)
                    <div class="col-sm-6 col-lg-4 col-xl-3">
                        <article class="wishlist-product">
                            <div class="position-relative">
                                <a href="{{ route('products.show', $product->slug) }}">
                                    <img class="wishlist-product-image" src="{{ $product->image ?: asset('images/login-shoe.jpg') }}" alt="{{ $product->name }}" loading="lazy" onerror="this.onerror=null;this.src='{{ asset('images/login-shoe.jpg') }}'">
                                </a>
                                <form action="{{ route('wishlist.destroy', $product) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="wishlist-heart" aria-label="Remove {{ $product->name }} from wishlist"><i class="fas fa-heart"></i></button>
                                </form>
                            </div>
                            <div class="p-3">
                                <div class="small text-uppercase text-muted fw-bold">{{ $product->brand ?: ($product->category->name ?? 'Footwear') }}</div>
                                <a href="{{ route('products.show', $product->slug) }}" class="d-block fw-bold text-decoration-none text-dark mt-1">{{ $product->name }}</a>
                                <div class="fw-bold mt-2" style="color:#101a31">&#8377;{{ number_format($product->price, 2) }}</div>
                                <form action="{{ route('cart.add', $product->id) }}" method="POST" class="mt-3">
                                    @csrf
                                    @if($product->sizes_array)
                                        <select name="size" class="form-select form-select-sm mb-2" aria-label="Select size for {{ $product->name }}" required>
                                            <option value="">Select size</option>
                                            @foreach($product->sizes_array as $size)
                                                <option value="{{ $size }}">UK {{ $size }}</option>
                                            @endforeach
                                        </select>
                                    @endif
                                    <input type="hidden" name="quantity" value="1">
                                    <button type="submit" class="btn btn-sm w-100 text-white rounded-pill" style="background:#f27b35" {{ $product->stock < 1 ? 'disabled' : '' }}>
                                        <i class="fas fa-cart-plus me-1"></i>{{ $product->stock > 0 ? 'Add to Cart' : 'Out of Stock' }}
                                    </button>
                                </form>
                            </div>
                        </article>
                    </div>
                @endforeach
            </div>
            @if($products->hasPages())
                <div class="mt-4">{{ $products->links() }}</div>
            @endif
        @endif
    </div>
</main>
@endsection
