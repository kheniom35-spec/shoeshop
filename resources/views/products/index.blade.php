@extends('layouts.app')
@section('title', 'Products')
@section('content')
<div class="container py-5">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-3 mb-4">
            <div class="card shadow-sm border-0 rounded-4 overflow-hidden">
                <div class="card-header text-white fw-bold py-3" style="background: linear-gradient(135deg, #0f0c29, #302b63);">
                    <i class="fas fa-filter me-2 text-danger"></i>Filters
                </div>
                <div class="card-body p-3">
                    <h6 class="fw-bold text-uppercase text-muted small mb-2" style="letter-spacing:1px;">Categories</h6>
                    <div class="list-group list-group-flush mb-3">
                        <a href="{{ route('products.index', array_merge(request()->except('category', 'page'))) }}" 
                           class="list-group-item list-group-item-action d-flex justify-content-between align-items-center border-0 rounded-3 mb-1 {{ !request('category') ? 'active text-white' : '' }}"
                           style="{{ !request('category') ? 'background:#e94560;' : '' }}">
                           <span>All Shoes</span>
                        </a>
                        @foreach($categories as $cat)
                        <a href="{{ route('products.index', array_merge(request()->except('category', 'page'), ['category' => $cat->slug])) }}" 
                           class="list-group-item list-group-item-action d-flex justify-content-between align-items-center border-0 rounded-3 mb-1 {{ request('category') == $cat->slug ? 'active text-white' : '' }}"
                           style="{{ request('category') == $cat->slug ? 'background:#e94560;' : '' }}">
                           <span>{{ $cat->name }}</span>
                        </a>
                        @endforeach
                    </div>
                    <hr>
                    <h6 class="fw-bold text-uppercase text-muted small mb-2" style="letter-spacing:1px;">Sort By</h6>
                    <div class="d-flex flex-column gap-2">
                        <a href="{{ route('products.index', array_merge(request()->all(), ['sort' => 'price_asc'])) }}" 
                           class="btn btn-sm text-start {{ request('sort') == 'price_asc' ? 'btn-dark' : 'btn-outline-secondary' }}">
                           <i class="fas fa-sort-amount-down-alt me-1"></i> Price: Low to High
                        </a>
                        <a href="{{ route('products.index', array_merge(request()->all(), ['sort' => 'price_desc'])) }}" 
                           class="btn btn-sm text-start {{ request('sort') == 'price_desc' ? 'btn-dark' : 'btn-outline-secondary' }}">
                           <i class="fas fa-sort-amount-up me-1"></i> Price: High to Low
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Products -->
        <div class="col-md-9">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="fw-bold mb-0">
                    @if(request('category'))
                        {{ optional($categories->firstWhere('slug', request('category')))->name ?? 'Shoes' }}
                    @else
                        All Shoes
                    @endif
                    <span class="badge bg-secondary ms-2 fs-6">{{ $products->total() }}</span>
                </h4>
            </div>

            <div class="row g-4">
                @forelse($products as $product)
                <div class="col-sm-6 col-lg-4">
                    <div class="card product-card h-100 shadow-sm brand-{{ Str::slug($product->brand) }}">
                        <div class="card-brand-bar"></div>
                        <div class="card-img-wrap">
                            @if($product->featured)
                                <span class="featured-ribbon">Featured</span>
                            @endif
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
                @empty
                <div class="col-12 text-center py-5">
                    <i class="fas fa-shoe-prints fa-3x text-muted mb-3"></i>
                    <h5>No products found</h5>
                    <a href="{{ route('products.index') }}" class="btn btn-outline-primary btn-sm mt-2">Clear Filters</a>
                </div>
                @endforelse
            </div>

            <div class="mt-5 d-flex justify-content-center">
                {{ $products->withQueryString()->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
