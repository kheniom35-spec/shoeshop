@extends('layouts.app')
@section('title', 'Home')
@section('content')
<div class="hero-section text-center">
    <div class="container position-relative" style="z-index: 2;">
        <span class="badge px-3 py-2 rounded-pill mb-3" style="background: rgba(233,69,96,0.25); color: #ff859b; border: 1px solid rgba(233,69,96,0.4); font-size: 0.9rem;">
            🔥 New Season Drop
        </span>
        <h1 class="display-3 fw-bolder mb-3 text-white">Step Into Style</h1>
        <p class="lead mb-4 text-white-50 mx-auto" style="max-width: 600px;">
            Discover curated premium footwear from Nike, Adidas, Puma, Campus, Red Tape & more for every walk of life.
        </p>
        <div class="d-flex justify-content-center gap-3">
            <a href="{{ route('products.index') }}" class="btn btn-lg px-5 py-3 rounded-pill fw-bold text-white shadow-lg" style="background:#e94560;">
                <i class="fas fa-shopping-bag me-2"></i>Shop Collection
            </a>
            <a href="{{ route('products.index', ['category' => 'kids-shoes']) }}" class="btn btn-outline-light btn-lg px-4 py-3 rounded-pill fw-bold">
                <i class="fas fa-child me-2"></i>Kids Edition
            </a>
        </div>
    </div>
</div>

<!-- Categories -->
<section class="py-5" style="background: #eef1f6;">
    <div class="container">
        <div class="text-center mb-5">
            <h6 class="text-uppercase fw-bold text-danger mb-1" style="letter-spacing: 2px;">Browse Collections</h6>
            <h2 class="fw-bold">Shop by Category</h2>
        </div>
        <div class="row g-4 justify-content-center">
            @php
                $catIcons = [
                    'mens-shoes' => 'fa-person',
                    'womens-shoes' => 'fa-person-dress',
                    'kids-shoes' => 'fa-child',
                    'sports' => 'fa-bolt',
                ];
            @endphp
            @foreach($categories as $cat)
            <div class="col-6 col-md-3">
                <a href="{{ route('products.index', ['category' => $cat->slug]) }}" class="text-decoration-none">
                    <div class="card cat-card p-4 text-center border-0 shadow-sm h-100 bg-white rounded-4">
                        <div class="d-inline-flex align-items-center justify-content-center mx-auto mb-3 rounded-circle" style="width: 64px; height: 64px; background: rgba(233,69,96,0.1);">
                            <i class="fas {{ $catIcons[$cat->slug] ?? 'fa-shoe-prints' }} fa-2x" style="color:#e94560;"></i>
                        </div>
                        <h5 class="fw-bold text-dark mb-1">{{ $cat->name }}</h5>
                        <small class="text-muted fw-semibold">{{ $cat->products_count }} products</small>
                    </div>
                </a>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Featured Products -->
<section class="py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <h6 class="text-uppercase fw-bold text-danger mb-1" style="letter-spacing: 2px;">Handpicked For You</h6>
                <h2 class="fw-bold mb-0">Featured Products</h2>
            </div>
            <a href="{{ route('products.index') }}" class="btn btn-outline-dark rounded-pill px-4 fw-semibold d-none d-md-inline-block">
                View All <i class="fas fa-arrow-right ms-1"></i>
            </a>
        </div>
        <div class="row g-4">
            @foreach($featured as $product)
            <div class="col-sm-6 col-md-4 col-lg-3">
                <div class="card product-card h-100 shadow-sm brand-{{ Str::slug($product->brand) }}">
                    <div class="card-brand-bar"></div>
                    <div class="card-img-wrap">
                        <span class="featured-ribbon">Featured</span>
                        <span class="badge bg-dark bg-opacity-75 text-white position-absolute" style="top: 10px; left: 10px; font-size: 0.72rem; letter-spacing: 0.5px; border-radius: 6px; z-index: 2;">
                            {{ $product->brand }}
                        </span>
                        <img src="{{ $product->image }}" alt="{{ $product->name }}" onerror="this.src='https://via.placeholder.com/400x230?text=Shoe'">
                    </div>
                    <div class="card-body card-body-inner d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="brand-name-tag">{{ $product->brand }}</span>
                            <small class="text-muted">{{ $product->category->name ?? '' }}</small>
                        </div>
                        <h6 class="product-title mb-2">{{ $product->name }}</h6>
                        <div class="mt-auto d-flex justify-content-between align-items-center pt-2 border-top">
                            <span class="product-price">&#8377;{{ number_format($product->price, 2) }}</span>
                            <a href="{{ route('products.show', $product->slug) }}" class="btn btn-sm btn-primary px-3 rounded-pill" style="background:#e94560;border-color:#e94560;">
                                View Details
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        <div class="text-center mt-5">
            <a href="{{ route('products.index') }}" class="btn btn-dark btn-lg px-5 py-3 rounded-pill fw-bold shadow">
                Explore All {{ \App\Models\Product::count() }} Shoes <i class="fas fa-arrow-right ms-2"></i>
            </a>
        </div>
    </div>
</section>
@endsection
