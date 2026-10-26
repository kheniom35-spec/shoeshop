@extends('layouts.app')
@section('title', $product->name)
@section('content')
<div class="container py-5">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none text-muted">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('products.index') }}" class="text-decoration-none text-muted">Products</a></li>
            <li class="breadcrumb-item active text-dark fw-semibold">{{ $product->name }}</li>
        </ol>
    </nav>
    <div class="row g-5 align-items-center">
        <div class="col-md-6">
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden position-relative" style="background:#f8f9fa;">
                <span class="badge bg-dark bg-opacity-75 text-white position-absolute m-3 px-3 py-2" style="top:0; left:0; font-size:0.85rem; border-radius:8px; z-index:2;">
                    {{ $product->brand }}
                </span>
                <img src="{{ $product->image }}" class="img-fluid w-100" alt="{{ $product->name }}" onerror="this.src='https://via.placeholder.com/600x400?text=Shoe'" style="height:420px;object-fit:cover;">
            </div>
        </div>
        <div class="col-md-6">
            <span class="badge mb-2 px-3 py-2 rounded-pill fw-semibold" style="background:rgba(233,69,96,0.12); color:#e94560;">{{ $product->category->name }}</span>
            <h1 class="fw-bold mb-2 text-dark">{{ $product->name }}</h1>
            <p class="text-muted mb-2">Brand: <strong class="text-dark">{{ $product->brand }}</strong></p>
            <h2 class="fw-bold mb-3" style="color:#e94560;">&#8377;{{ number_format($product->price, 2) }}</h2>
            <p class="mb-3">
                @if($product->stock > 0)
                    <span class="badge bg-success-subtle text-success px-3 py-2 rounded-pill">
                        <i class="fas fa-check-circle me-1"></i> In Stock ({{ $product->stock }} units available)
                    </span>
                @else
                    <span class="badge bg-danger-subtle text-danger px-3 py-2 rounded-pill">
                        <i class="fas fa-times-circle me-1"></i> Out of Stock
                    </span>
                @endif
            </p>
            <p class="text-muted lead fs-6 mb-4">{{ $product->description }}</p>
            <form action="{{ route('cart.add', $product->id) }}" method="POST">
                @csrf
                @if($product->sizes)
                <div class="mb-4">
                    <label class="fw-bold mb-2 text-dark">Select Size (UK / India):</label>
                    <div class="d-flex flex-wrap gap-2">
                        @foreach($product->sizes_array as $size)
                        <div>
                            <input type="radio" class="btn-check" name="size" id="size{{ $size }}" value="{{ $size }}" required>
                            <label class="btn btn-outline-dark px-3 py-2 fw-semibold rounded-3" for="size{{ $size }}">UK {{ $size }}</label>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
                <div class="mb-4">
                    <label class="fw-bold mb-2 text-dark">Quantity:</label>
                    <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}" class="form-control form-control-lg rounded-3 text-center" style="width: 100px;">
                </div>
                @if($product->stock > 0)
                <button type="submit" class="btn btn-lg px-5 py-3 rounded-pill fw-bold text-white shadow" style="background:#e94560; border-color:#e94560;">
                    <i class="fas fa-shopping-bag me-2"></i>Add to Cart
                </button>
                @else
                <button type="button" class="btn btn-secondary btn-lg px-5 py-3 rounded-pill" disabled>Out of Stock</button>
                @endif
            </form>
        </div>
    </div>

    @if($related->count() > 0)
    <div class="mt-5 pt-4 border-top">
        <h4 class="fw-bold mb-4">You May Also Like</h4>
        <div class="row g-4">
            @foreach($related as $rel)
            <div class="col-sm-6 col-md-3">
                <div class="card product-card h-100 shadow-sm brand-{{ Str::slug($rel->brand) }}">
                    <div class="card-brand-bar"></div>
                    <div class="card-img-wrap" style="height: 190px;">
                        <span class="badge bg-dark bg-opacity-75 text-white position-absolute" style="top: 8px; left: 8px; font-size: 0.68rem; border-radius: 6px; z-index: 2;">
                            {{ $rel->brand }}
                        </span>
                        <img src="{{ $rel->image }}" alt="{{ $rel->name }}" onerror="this.src='https://via.placeholder.com/300x190?text=Shoe'">
                    </div>
                    <div class="card-body card-body-inner d-flex flex-column">
                        <small class="text-muted">{{ $rel->brand }}</small>
                        <h6 class="product-title mb-2 text-truncate">{{ $rel->name }}</h6>
                        <div class="mt-auto d-flex justify-content-between align-items-center pt-2 border-top">
                            <span class="product-price fs-6">&#8377;{{ number_format($rel->price, 2) }}</span>
                            <a href="{{ route('products.show', $rel->slug) }}" class="btn btn-sm btn-outline-dark rounded-pill px-3">
                                View
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif
</div>
@endsection
