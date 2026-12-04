@extends('layouts.app')
@section('title', 'Customer Dashboard')

@section('styles')
<style>
    .customer-dashboard {
        --dashboard-navy: #101a31;
        --dashboard-orange: #f27b35;
        --dashboard-muted: #748094;
        background: #f4f6fa;
        min-height: 100vh;
        padding: 2rem 0 4rem;
    }
    .dashboard-hero {
        position: relative;
        overflow: hidden;
        padding: clamp(1.5rem, 4vw, 2.75rem);
        border-radius: 24px;
        color: #fff;
        background: linear-gradient(115deg, #101a31 0%, #172b4c 68%, #213859 100%);
        box-shadow: 0 18px 42px rgba(16, 26, 49, .18);
    }
    .dashboard-hero::after {
        position: absolute;
        content: "";
        width: 340px;
        height: 340px;
        top: -190px;
        right: -60px;
        border: 1px solid rgba(255,255,255,.1);
        border-radius: 50%;
        box-shadow: 0 0 0 42px rgba(255,255,255,.035), 0 0 0 84px rgba(255,255,255,.025);
        pointer-events: none;
    }
    .dashboard-hero-content { position: relative; z-index: 1; }
    .dashboard-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: .45rem;
        padding: .45rem .8rem;
        border: 1px solid rgba(255,255,255,.15);
        border-radius: 30px;
        background: rgba(255,255,255,.09);
        color: #ffd2b6;
        font-size: .76rem;
        font-weight: 700;
        letter-spacing: .04em;
    }
    .dashboard-hero h1 {
        margin: 1rem 0 .45rem;
        font-size: clamp(1.7rem, 3.2vw, 2.45rem);
        font-weight: 800;
        letter-spacing: -.04em;
    }
    .dashboard-hero p { color: #c3ccda; max-width: 620px; margin-bottom: 0; }
    .dashboard-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: .5rem;
        min-height: 44px;
        padding: .7rem 1rem;
        border-radius: 12px;
        font-weight: 700;
        text-decoration: none;
        transition: transform .18s ease, background .18s ease;
    }
    .dashboard-button:hover { transform: translateY(-2px); }
    .dashboard-button-primary { color: #fff; background: var(--dashboard-orange); }
    .dashboard-button-primary:hover { color: #fff; background: #de6825; }
    .dashboard-button-outline { color: #fff; border: 1px solid rgba(255,255,255,.28); }
    .dashboard-button-outline:hover { color: #fff; background: rgba(255,255,255,.1); }
    .dashboard-stat {
        display: flex;
        align-items: center;
        gap: 1rem;
        height: 100%;
        padding: 1.25rem;
        border: 1px solid #edf0f5;
        border-radius: 18px;
        background: #fff;
        box-shadow: 0 8px 24px rgba(17, 31, 55, .045);
    }
    .dashboard-stat-icon {
        display: grid;
        width: 52px;
        height: 52px;
        flex: 0 0 52px;
        place-items: center;
        border-radius: 15px;
        font-size: 1.15rem;
    }
    .dashboard-stat-label { color: var(--dashboard-muted); font-size: .8rem; font-weight: 600; }
    .dashboard-stat-value { color: var(--dashboard-navy); font-size: 1.55rem; font-weight: 800; line-height: 1.25; }
    .dashboard-panel {
        height: 100%;
        padding: 1.4rem;
        border: 1px solid #edf0f5;
        border-radius: 20px;
        background: #fff;
        box-shadow: 0 8px 24px rgba(17, 31, 55, .045);
    }
    .dashboard-panel-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        margin-bottom: 1rem;
    }
    .dashboard-panel-heading h2 { margin: 0; color: var(--dashboard-navy); font-size: 1.12rem; font-weight: 800; }
    .dashboard-panel-heading a { color: #d96524; font-size: .82rem; font-weight: 700; text-decoration: none; }
    .order-card {
        display: grid;
        grid-template-columns: 76px minmax(0, 1fr) auto;
        gap: 1rem;
        align-items: center;
        padding: 1rem 0;
        border-top: 1px solid #eef0f4;
    }
    .order-card:first-of-type { border-top: 0; }
    .order-product-image {
        width: 76px;
        height: 76px;
        border-radius: 14px;
        background: #f0f3f8;
        object-fit: cover;
    }
    .order-product-title { color: var(--dashboard-navy); font-weight: 750; }
    .order-meta { color: var(--dashboard-muted); font-size: .78rem; line-height: 1.7; }
    .order-status {
        display: inline-flex;
        align-items: center;
        gap: .35rem;
        padding: .36rem .65rem;
        border-radius: 30px;
        background: #fff3e9;
        color: #ad541b;
        font-size: .72rem;
        font-weight: 750;
        text-transform: capitalize;
    }
    .order-status.status-delivered, .order-status.status-completed { background: #e8f7ed; color: #217342; }
    .order-status.status-cancelled { background: #fff0ef; color: #b34035; }
    .order-status.status-processing, .order-status.status-shipped { background: #eaf2ff; color: #315d9b; }
    .order-actions { display: flex; flex-wrap: wrap; gap: .45rem; margin-top: .55rem; }
    .order-actions .btn { font-size: .74rem; font-weight: 700; }
    .account-card {
        padding: 1rem;
        border-radius: 16px;
        background: linear-gradient(135deg, #f7f8fb, #f0f3f9);
    }
    .account-avatar {
        display: grid;
        width: 42px;
        height: 42px;
        place-items: center;
        border-radius: 50%;
        color: #fff;
        background: var(--dashboard-navy);
        font-weight: 800;
    }
    .dashboard-nav { display: grid; gap: .35rem; }
    .dashboard-nav-link {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: .65rem;
        padding: .72rem .8rem;
        border-radius: 11px;
        color: #354156;
        font-size: .86rem;
        font-weight: 650;
        text-decoration: none;
        transition: background .16s ease, color .16s ease;
    }
    .dashboard-nav-link span { display: inline-flex; align-items: center; gap: .7rem; }
    .dashboard-nav-link:hover, .dashboard-nav-link.active { color: #d96524; background: #fff3e9; }
    .dashboard-nav-link i { width: 18px; text-align: center; }
    .recommended-card {
        height: 100%;
        overflow: hidden;
        border: 1px solid #edf0f5;
        border-radius: 18px;
        background: #fff;
        box-shadow: 0 8px 24px rgba(17, 31, 55, .045);
        transition: transform .2s ease, box-shadow .2s ease;
    }
    .recommended-card:hover { transform: translateY(-4px); box-shadow: 0 16px 30px rgba(17, 31, 55, .1); }
    .recommended-image-wrap { position: relative; height: 190px; background: #f4f6f9; }
    .recommended-image { width: 100%; height: 100%; object-fit: cover; }
    .wishlist-toggle {
        position: absolute;
        top: .75rem;
        right: .75rem;
        display: grid;
        width: 38px;
        height: 38px;
        place-items: center;
        border: 0;
        border-radius: 50%;
        color: #596579;
        background: #fff;
        box-shadow: 0 3px 12px rgba(16, 26, 49, .12);
    }
    .wishlist-toggle.is-saved { color: #e34f65; }
    .recommended-card-body { display: flex; flex-direction: column; min-height: 195px; padding: 1rem; }
    .recommended-title { min-height: 2.5rem; color: var(--dashboard-navy); font-size: .95rem; font-weight: 750; }
    .recommended-rating { color: #788397; font-size: .73rem; }
    .recommended-rating i { color: #e8a34c; }
    .recommended-price { color: var(--dashboard-navy); font-size: 1.1rem; font-weight: 850; }
    .recommended-sizes { min-height: 32px; border-radius: 9px; font-size: .78rem; }
    .recommended-actions { display: grid; grid-template-columns: 1fr 1fr; gap: .5rem; margin-top: auto; }
    .recommended-actions .btn { padding: .55rem .35rem; border-radius: 10px; font-size: .75rem; font-weight: 700; }
    .dashboard-empty {
        padding: 2.3rem 1rem;
        border: 1px dashed #dce2eb;
        border-radius: 16px;
        background: #fafbfd;
        text-align: center;
    }
    .dashboard-empty-icon {
        display: grid;
        width: 58px;
        height: 58px;
        place-items: center;
        margin: 0 auto 1rem;
        border-radius: 18px;
        color: #d96524;
        background: #fff0e5;
        font-size: 1.35rem;
    }
    @media (max-width: 767.98px) {
        .customer-dashboard { padding-top: 1rem; }
        .order-card { grid-template-columns: 60px minmax(0, 1fr); gap: .75rem; }
        .order-product-image { width: 60px; height: 60px; }
        .order-card-side { grid-column: 2; }
        .dashboard-panel { padding: 1.05rem; }
    }
    @media (max-width: 420px) {
        .dashboard-hero-actions { display: grid !important; grid-template-columns: 1fr; }
        .dashboard-hero-actions .dashboard-button { width: 100%; }
        .order-card { grid-template-columns: 52px minmax(0, 1fr); }
        .order-product-image { width: 52px; height: 52px; }
    }
</style>
@endsection

@section('content')
<main class="customer-dashboard">
    <div class="container">
        <section class="dashboard-hero mb-4" aria-labelledby="dashboard-title">
            <div class="dashboard-hero-content row align-items-center g-4">
                <div class="col-lg-7">
                    <span class="dashboard-eyebrow"><i class="fas fa-user-check"></i> Customer Dashboard</span>
                    <h1 id="dashboard-title">Welcome back, {{ $user->name }}!</h1>
                    <p>Manage your orders, track deliveries, and discover our latest footwear drops.</p>
                </div>
                <div class="col-lg-5">
                    <div class="dashboard-hero-actions d-flex flex-wrap justify-content-lg-end gap-2">
                        <a href="{{ route('products.index') }}" class="dashboard-button dashboard-button-primary">
                            <i class="fas fa-bag-shopping"></i> Shop Shoes
                        </a>
                        <a href="{{ route('home') }}" class="dashboard-button dashboard-button-outline">
                            <i class="fas fa-store"></i> Storefront
                        </a>
                        <a href="{{ route('profile') }}" class="dashboard-button dashboard-button-outline">
                            <i class="fas fa-user-pen"></i> Profile
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <section class="row g-3 mb-4" aria-label="Order statistics">
            <div class="col-6 col-xl-3">
                <div class="dashboard-stat">
                    <div class="dashboard-stat-icon" style="color:#344c7a;background:#edf1fb"><i class="fas fa-box-open"></i></div>
                    <div><div class="dashboard-stat-label">Total Orders</div><div class="dashboard-stat-value">{{ $stats['total_orders'] }}</div></div>
                </div>
            </div>
            <div class="col-6 col-xl-3">
                <div class="dashboard-stat">
                    <div class="dashboard-stat-icon" style="color:#d96524;background:#fff0e5"><i class="fas fa-indian-rupee-sign"></i></div>
                    <div><div class="dashboard-stat-label">Total Spent</div><div class="dashboard-stat-value">&#8377;{{ number_format($stats['total_spent'], 0) }}</div></div>
                </div>
            </div>
            <div class="col-6 col-xl-3">
                <div class="dashboard-stat">
                    <div class="dashboard-stat-icon" style="color:#ad7412;background:#fff7df"><i class="fas fa-truck-fast"></i></div>
                    <div><div class="dashboard-stat-label">Active Orders</div><div class="dashboard-stat-value">{{ $stats['active_orders'] }}</div></div>
                </div>
            </div>
            <div class="col-6 col-xl-3">
                <div class="dashboard-stat">
                    <div class="dashboard-stat-icon" style="color:#248052;background:#e8f7ed"><i class="fas fa-circle-check"></i></div>
                    <div><div class="dashboard-stat-label">Completed</div><div class="dashboard-stat-value">{{ $stats['completed_orders'] }}</div></div>
                </div>
            </div>
        </section>

        <div class="row g-4 mb-5">
            <section class="col-lg-8" aria-labelledby="recent-orders-title">
                <div class="dashboard-panel">
                    <div class="dashboard-panel-heading">
                        <h2 id="recent-orders-title"><i class="fas fa-receipt me-2" style="color:#f27b35"></i>Recent Orders</h2>
                        <a href="{{ route('orders.index') }}">View All <i class="fas fa-arrow-right ms-1"></i></a>
                    </div>

                    @forelse($recentOrders as $order)
                        @php
                            $firstItem = $order->items->first();
                            $firstProduct = $firstItem?->product;
                            $orderStatus = strtolower($order->status);
                        @endphp
                        <article class="order-card">
                            <img
                                class="order-product-image"
                                src="{{ $firstProduct?->image ?: asset('images/login-shoe.jpg') }}"
                                alt="{{ $firstProduct?->name ?: 'Shoe order' }}"
                                loading="lazy"
                                onerror="this.onerror=null;this.src='{{ asset('images/login-shoe.jpg') }}'">
                            <div class="min-w-0">
                                <div class="order-product-title text-truncate">
                                    {{ $firstProduct?->name ?: 'Order items' }}
                                    @if($order->items->count() > 1)
                                        <span class="text-muted fw-normal">+{{ $order->items->count() - 1 }} more</span>
                                    @endif
                                </div>
                                <div class="order-meta">
                                    Order #{{ $order->id }} · {{ $order->created_at->format('d M Y') }}<br>
                                    {{ $order->items->sum('quantity') }} item(s) · &#8377;{{ number_format($order->total, 2) }}
                                </div>
                                <div class="order-actions">
                                    <a href="{{ route('orders.confirmation', $order->id) }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">View Details</a>
                                    <a href="{{ route('orders.track', $order->id) }}" class="btn btn-sm rounded-pill px-3 text-white" style="background:#172b4c">Track Order</a>
                                </div>
                            </div>
                            <div class="order-card-side text-lg-end">
                                <span class="order-status status-{{ $orderStatus }}">
                                    <i class="fas fa-circle" style="font-size:.42rem"></i>{{ ucfirst($order->status) }}
                                </span>
                            </div>
                        </article>
                    @empty
                        <div class="dashboard-empty">
                            <div class="dashboard-empty-icon"><i class="fas fa-shoe-prints"></i></div>
                            <h3 class="h6 fw-bold" style="color:#101a31">You haven't placed any orders yet</h3>
                            <p class="small text-muted mb-3">Your next favorite pair is waiting to be discovered.</p>
                            <a href="{{ route('products.index') }}" class="dashboard-button dashboard-button-primary">
                                <i class="fas fa-compass"></i> Browse Collection
                            </a>
                        </div>
                    @endforelse
                </div>
            </section>

            <aside class="col-lg-4" aria-label="Customer quick access">
                <div class="dashboard-panel">
                    <div class="dashboard-panel-heading"><h2><i class="fas fa-bolt me-2" style="color:#f27b35"></i>Quick Access</h2></div>
                    <div class="account-card d-flex align-items-center gap-3 mb-3">
                        <div class="account-avatar">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
                        <div class="min-w-0">
                            <div class="fw-bold text-truncate" style="color:#101a31">{{ $user->name }}</div>
                            <div class="small text-muted text-truncate">{{ $user->email }}</div>
                            @if($user->phone)
                                <div class="small text-muted"><i class="fas fa-phone me-1"></i>{{ $user->phone }}</div>
                            @endif
                        </div>
                    </div>

                    <nav class="dashboard-nav" aria-label="Customer dashboard">
                        <a href="{{ route('customer.dashboard') }}" class="dashboard-nav-link active" aria-current="page">
                            <span><i class="fas fa-gauge-high"></i> Dashboard</span>
                        </a>
                        <a href="{{ route('orders.index') }}" class="dashboard-nav-link">
                            <span><i class="fas fa-box"></i> My Orders</span><span class="badge rounded-pill bg-light text-dark">{{ $stats['total_orders'] }}</span>
                        </a>
                        <a href="{{ route('wishlist.index') }}" class="dashboard-nav-link">
                            <span><i class="fas fa-heart"></i> My Wishlist</span><span class="badge rounded-pill bg-light text-dark">{{ $wishlistCount }}</span>
                        </a>
                        <a href="{{ route('cart.index') }}" class="dashboard-nav-link">
                            <span><i class="fas fa-cart-shopping"></i> My Shopping Cart</span><span class="badge rounded-pill bg-light text-dark">{{ $cartCount }}</span>
                        </a>
                        <a href="{{ route('profile') }}" class="dashboard-nav-link">
                            <span><i class="fas fa-user-pen"></i> Profile &amp; Address</span><i class="fas fa-chevron-right small"></i>
                        </a>
                    </nav>

                    <hr class="my-3">
                    <div class="small text-uppercase fw-bold text-muted mb-2" style="letter-spacing:.07em">Shop by collection</div>
                    <nav class="dashboard-nav" aria-label="Shoe collections">
                        <a href="{{ route('products.index', ['category' => 'mens-shoes']) }}" class="dashboard-nav-link">
                            <span><i class="fas fa-person"></i> Men's Collection</span><i class="fas fa-arrow-up-right-from-square small"></i>
                        </a>
                        <a href="{{ route('products.index', ['category' => 'womens-shoes']) }}" class="dashboard-nav-link">
                            <span><i class="fas fa-person-dress"></i> Women's Collection</span><i class="fas fa-arrow-up-right-from-square small"></i>
                        </a>
                        <a href="{{ route('products.index', ['category' => 'sports']) }}" class="dashboard-nav-link">
                            <span><i class="fas fa-person-running"></i> Sports &amp; Running</span><i class="fas fa-arrow-up-right-from-square small"></i>
                        </a>
                    </nav>

                    <form action="{{ route('logout') }}" method="POST" class="mt-3">
                        @csrf
                        <button type="submit" class="dashboard-nav-link w-100 border-0 bg-transparent text-danger text-start">
                            <span><i class="fas fa-right-from-bracket"></i> Logout</span><i class="fas fa-chevron-right small"></i>
                        </button>
                    </form>
                </div>
            </aside>
        </div>

        <section aria-labelledby="recommended-title">
            <div class="dashboard-panel-heading mb-3">
                <div>
                    <div class="small text-uppercase fw-bold mb-1" style="color:#d96524;letter-spacing:.1em">Picked for you</div>
                    <h2 id="recommended-title" class="h4">Recommended Shoes</h2>
                </div>
                <a href="{{ route('products.index') }}">Explore all <i class="fas fa-arrow-right ms-1"></i></a>
            </div>

            @if($featuredProducts->isEmpty())
                <div class="dashboard-empty">
                    <div class="dashboard-empty-icon"><i class="fas fa-shoe-prints"></i></div>
                    <h3 class="h6 fw-bold" style="color:#101a31">New styles are on the way</h3>
                    <p class="small text-muted mb-0">There are no in-stock products to recommend right now.</p>
                </div>
            @else
                <div class="row g-3">
                    @foreach($featuredProducts as $product)
                        @php $isWishlisted = in_array($product->id, $wishlistProductIds, true); @endphp
                        <div class="col-sm-6 col-xl-3">
                            <article class="recommended-card">
                                <div class="recommended-image-wrap">
                                    <a href="{{ route('products.show', $product->slug) }}" aria-label="View {{ $product->name }}">
                                        <img
                                            class="recommended-image"
                                            src="{{ $product->image ?: asset('images/login-shoe.jpg') }}"
                                            alt="{{ $product->name }}"
                                            loading="lazy"
                                            onerror="this.onerror=null;this.src='{{ asset('images/login-shoe.jpg') }}'">
                                    </a>
                                    <form action="{{ $isWishlisted ? route('wishlist.destroy', $product) : route('wishlist.store', $product) }}" method="POST">
                                        @csrf
                                        @if($isWishlisted) @method('DELETE') @endif
                                        <button type="submit" class="wishlist-toggle {{ $isWishlisted ? 'is-saved' : '' }}" aria-label="{{ $isWishlisted ? 'Remove from wishlist' : 'Add to wishlist' }}" title="{{ $isWishlisted ? 'Remove from wishlist' : 'Add to wishlist' }}">
                                            <i class="{{ $isWishlisted ? 'fas' : 'far' }} fa-heart"></i>
                                        </button>
                                    </form>
                                </div>
                                <div class="recommended-card-body">
                                    <div class="small text-uppercase text-muted fw-bold mb-1">{{ $product->brand ?: ($product->category->name ?? 'Footwear') }}</div>
                                    <a href="{{ route('products.show', $product->slug) }}" class="recommended-title text-decoration-none">{{ $product->name }}</a>
                                    <div class="recommended-rating mb-2" title="Product reviews are not available yet">
                                        <i class="far fa-star"></i><i class="far fa-star"></i><i class="far fa-star"></i><i class="far fa-star"></i><i class="far fa-star me-1"></i>
                                        Not rated yet
                                    </div>
                                    <div class="recommended-price mb-2">&#8377;{{ number_format($product->price, 2) }}</div>
                                    <form action="{{ route('cart.add', $product->id) }}" method="POST">
                                        @csrf
                                        @if($product->sizes_array)
                                            <select name="size" class="form-select recommended-sizes mb-2" aria-label="Select shoe size for {{ $product->name }}" required>
                                                <option value="">Select size</option>
                                                @foreach($product->sizes_array as $size)
                                                    <option value="{{ $size }}">UK {{ $size }}</option>
                                                @endforeach
                                            </select>
                                        @endif
                                        <input type="hidden" name="quantity" value="1">
                                        <div class="recommended-actions">
                                            <button type="submit" class="btn text-white" style="background:#f27b35" {{ $product->stock < 1 ? 'disabled' : '' }}>
                                                <i class="fas fa-cart-plus me-1"></i>Add to Cart
                                            </button>
                                            <a href="{{ route('products.show', $product->slug) }}" class="btn btn-outline-dark">View Product</a>
                                        </div>
                                    </form>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>
    </div>
</main>
@endsection
