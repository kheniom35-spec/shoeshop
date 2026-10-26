<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Shoe Shop') - Premium Footwear</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;900&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Inter', sans-serif; }
        body { background: #f0f2f5; }

        /* ── Navbar ── */
        .navbar-main { background: linear-gradient(90deg, #0f0c29, #302b63, #24243e); box-shadow: 0 2px 20px rgba(0,0,0,0.4); }
        .navbar-brand-text { font-weight: 900; font-size: 1.6rem; letter-spacing: -1px; }
        .navbar-brand-text span { color: #e94560; }
        .nav-link-custom { color: rgba(255,255,255,0.8) !important; font-weight: 600; transition: color .2s; }
        .nav-link-custom:hover { color: #e94560 !important; }
        .cart-pill { background: #e94560; color: white; border-radius: 20px; padding: 6px 14px; font-weight: 700; }
        .cart-pill:hover { background: #c73652; color: white !important; }
        .cart-badge { background: #fff; color: #e94560; border-radius: 50%; padding: 1px 6px; font-size: .7rem; font-weight: 900; }

        /* ── Brand Colors ── */
        .brand-nike    { --bc: #111111; --bl: #fff; }
        .brand-adidas  { --bc: #000000; --bl: #fff; }
        .brand-puma    { --bc: #E42313; --bl: #fff; }
        .brand-campus  { --bc: #1565C0; --bl: #fff; }
        .brand-redtape { --bc: #B71C1C; --bl: #fff; }
        .brand-reebok  { --bc: #CC0000; --bl: #fff; }
        .brand-skechers{ --bc: #003DA5; --bl: #fff; }
        .brand-woodland{ --bc: #2E7D32; --bl: #fff; }
        .brand-asics   { --bc: #1A237E; --bl: #fff; }
        .brand-newbalance{ --bc: #CC0000; --bl: #fff; }
        .brand-default { --bc: #607d8b; --bl: #fff; }

        /* ── Product Card ── */
        .product-card {
            border: none;
            border-radius: 18px;
            overflow: hidden;
            background: #fff;
            transition: transform .3s ease, box-shadow .3s ease;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        }
        .product-card:hover { transform: translateY(-8px); box-shadow: 0 20px 40px rgba(0,0,0,0.15); }

        .card-brand-bar {
            height: 6px;
            background: var(--bc, #607d8b);
        }
        .card-img-wrap {
            background: #f8f9fa;
            display: flex; align-items: center; justify-content: center;
            height: 220px; overflow: hidden; position: relative;
        }
        .card-img-wrap img {
            width: 100%; height: 100%; object-fit: cover;
            transition: transform .4s ease;
        }
        .product-card:hover .card-img-wrap img { transform: scale(1.07); }

        .brand-logo-badge {
            position: absolute; top: 10px; left: 10px;
            background: white; border-radius: 8px;
            padding: 4px 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.15);
        }
        .brand-logo-badge img { height: 22px; width: auto; object-fit: contain; }

        .featured-ribbon {
            position: absolute; top: 10px; right: 10px;
            background: #e94560; color: white;
            font-size: .7rem; font-weight: 700;
            padding: 4px 10px; border-radius: 20px;
        }

        .card-body-inner { padding: 16px; }
        .brand-name-tag {
            font-size: .72rem; font-weight: 700; letter-spacing: 1px;
            text-transform: uppercase; color: var(--bc, #607d8b);
        }
        .product-title { font-size: .95rem; font-weight: 700; color: #1a1a2e; line-height: 1.3; }
        .product-price { font-size: 1.15rem; font-weight: 900; color: var(--bc, #333); }
        .btn-add-cart {
            border: 2px solid var(--bc, #333);
            color: var(--bc, #333);
            border-radius: 10px;
            font-weight: 700; font-size: .85rem;
            transition: all .2s;
            background: transparent;
        }
        .btn-add-cart:hover {
            background: var(--bc, #333);
            color: var(--bl, #fff);
        }

        /* ── Pagination Fix ── */
        .pagination svg {
            width: 1rem !important;
            height: 1rem !important;
            display: inline-block !important;
        }
        .pagination .page-item.active .page-link {
            background-color: #e94560;
            border-color: #e94560;
            color: #fff;
        }
        .pagination .page-link {
            color: #302b63;
            font-weight: 600;
            border-radius: 8px;
            margin: 0 3px;
        }
        .pagination .page-link:hover {
            background-color: #f0f2f5;
            color: #e94560;
        }

        /* ── Hero ── */
        .hero-section {
            background: linear-gradient(135deg, #0f0c29 0%, #302b63 60%, #e94560 100%);
            color: white; padding: 100px 0 80px;
            position: relative; overflow: hidden;
        }
        .hero-section::before {
            content: ''; position: absolute; top: -50%; right: -10%;
            width: 600px; height: 600px; border-radius: 50%;
            background: rgba(255,255,255,0.04);
        }

        /* ── Category Cards ── */
        .cat-card {
            border-radius: 16px; border: none;
            transition: transform .3s, box-shadow .3s;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            overflow: hidden; cursor: pointer;
        }
        .cat-card:hover { transform: translateY(-5px); box-shadow: 0 15px 30px rgba(0,0,0,0.15); }

        /* ── Footer ── */
        .footer { background: #0f0c29; color: #888; }
        .footer a { color: #aaa; }

        /* ── Alerts ── */
        .alert-bar { border-radius: 0; border: none; margin: 0; }
    </style>
    @yield('styles')
</head>
<body>

{{-- Navbar --}}
<nav class="navbar navbar-expand-lg navbar-main py-2">
    <div class="container">
        <a class="navbar-brand text-white navbar-brand-text text-decoration-none" href="{{ route('home') }}">
            <i class="fas fa-shoe-prints me-1" style="color:#e94560;"></i>Shoe<span>Shop</span>
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav me-auto ms-3 gap-1">
                <li class="nav-item"><a class="nav-link nav-link-custom" href="{{ route('home') }}">Home</a></li>
                <li class="nav-item"><a class="nav-link nav-link-custom" href="{{ route('products.index') }}">All Shoes</a></li>
                <li class="nav-item"><a class="nav-link nav-link-custom" href="{{ route('products.index', ['category'=>'mens-shoes']) }}">Men</a></li>
                <li class="nav-item"><a class="nav-link nav-link-custom" href="{{ route('products.index', ['category'=>'womens-shoes']) }}">Women</a></li>
                <li class="nav-item"><a class="nav-link nav-link-custom" href="{{ route('products.index', ['category'=>'kids-shoes']) }}">Kids</a></li>
                <li class="nav-item"><a class="nav-link nav-link-custom" href="{{ route('products.index', ['category'=>'sports']) }}">Sports</a></li>
            </ul>
            <div class="d-flex align-items-center gap-3">
                <form class="d-flex" action="{{ route('products.index') }}" method="GET">
                    <div class="input-group input-group-sm">
                        <input class="form-control border-0 rounded-start-3" type="search" name="search" placeholder="Search shoes..." value="{{ request('search') }}" style="background:rgba(255,255,255,0.12);color:#fff;">
                        <button class="btn btn-sm" type="submit" style="background:#e94560;color:#fff;border-radius:0 8px 8px 0;"><i class="fas fa-search"></i></button>
                    </div>
                </form>
                <a class="cart-pill text-decoration-none" href="{{ route('cart.index') }}">
                    <i class="fas fa-shopping-bag me-1"></i>
                    Cart
                    @php $cartCount = session('cart') ? count(session('cart')) : 0; @endphp
                    @if($cartCount > 0)
                        <span class="cart-badge">{{ $cartCount }}</span>
                    @endif
                </a>
            </div>
        </div>
    </div>
</nav>

{{-- Flash Messages --}}
@if(session('success'))
<div class="alert alert-success alert-bar alert-dismissible fade show px-4" role="alert">
    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif
@if(session('error'))
<div class="alert alert-danger alert-bar alert-dismissible fade show px-4" role="alert">
    <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

@yield('content')

<footer class="footer py-4 mt-5">
    <div class="container text-center">
        <p class="mb-1 fw-bold text-white"><i class="fas fa-shoe-prints me-2" style="color:#e94560;"></i>ShoeShop</p>
        <p class="mb-0 small">Premium Footwear for Every Step &copy; {{ date('Y') }}</p>
        <small><a href="{{ route('admin.dashboard') }}" class="text-decoration-none"><i class="fas fa-cog me-1"></i>Admin Panel</a></small>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@yield('scripts')
</body>
</html>
