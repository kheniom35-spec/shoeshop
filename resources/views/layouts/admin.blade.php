<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - @yield('title', 'Dashboard')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; background: #e9eaed; font-family: Inter, sans-serif; }
        .admin-page-shell { min-height: 100vh; padding: 22px; }
        .admin-app {
            display: grid;
            grid-template-columns: 220px minmax(0, 1fr);
            max-width: 1680px;
            min-height: calc(100vh - 44px);
            margin: 0 auto;
            overflow: hidden;
            border-radius: 25px;
            background: #222431;
            box-shadow: 0 24px 70px rgba(31, 33, 45, .2);
        }
        .admin-sidebar {
            display: flex;
            min-height: 100%;
            flex-direction: column;
            justify-content: space-between;
            padding: 25px 16px 18px;
            background: #2b2d3e;
        }
        .admin-brand {
            display: flex;
            align-items: center;
            gap: 9px;
            padding: 0 9px;
            color: #fff;
            font-size: 1.15rem;
            font-weight: 800;
            letter-spacing: -.04em;
            text-decoration: none;
        }
        .admin-brand-icon { color: #f04469; }
        .admin-brand span span { color: #f04469; }
        .admin-side-caption {
            margin: 28px 10px 10px;
            color: #878b9b;
            font-size: .64rem;
            font-weight: 700;
            letter-spacing: .12em;
            text-transform: uppercase;
        }
        .admin-nav { display: grid; gap: 6px; }
        .admin-nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            min-height: 43px;
            padding: 0 12px;
            border-radius: 11px;
            color: #c4c6d0;
            font-size: .83rem;
            font-weight: 600;
            text-decoration: none;
            transition: background .18s ease, color .18s ease;
        }
        .admin-nav-link i { width: 18px; color: #a4a7b6; text-align: center; }
        .admin-nav-link:hover { color: #fff; background: rgba(255,255,255,.07); }
        .admin-nav-link.active { color: #fff; background: #202231; box-shadow: inset 3px 0 #f04469; }
        .admin-nav-link.active i { color: #ff6682; }
        .admin-nav-count {
            display: grid;
            width: 21px;
            height: 21px;
            place-items: center;
            margin-left: auto;
            border-radius: 50%;
            color: #fff;
            background: #f04469;
            font-size: .65rem;
        }
        .admin-sidebar-bottom { display: grid; gap: 8px; }
        .admin-sidebar-bottom form { margin: 0; }
        .admin-sidebar-bottom button {
            width: 100%;
            border: 0;
            background: transparent;
            text-align: left;
        }
        .admin-nav-link.logout-link { color: #ffc0ca; }
        .admin-nav-link.logout-link i { color: #f76b83; }
        .admin-main { min-width: 0; background: #222431; color: #f4f5f8; }
        .admin-topbar {
            display: flex;
            min-height: 76px;
            align-items: center;
            justify-content: space-between;
            gap: 1.25rem;
            padding: 14px clamp(18px, 3vw, 36px);
            border-bottom: 1px solid rgba(255,255,255,.055);
        }
        .admin-search-form { width: min(390px, 55%); }
        .admin-search-wrap { position: relative; }
        .admin-search-wrap > i {
            position: absolute;
            top: 50%;
            left: 14px;
            color: #85899a;
            font-size: .8rem;
            transform: translateY(-50%);
        }
        .admin-search-input {
            width: 100%;
            height: 40px;
            padding: 0 15px 0 38px;
            border: 1px solid transparent;
            border-radius: 10px;
            outline: 0;
            color: #eff0f5;
            background: #2d3041;
            font-size: .78rem;
        }
        .admin-search-input::placeholder { color: #9296a5; }
        .admin-search-input:focus { border-color: rgba(240,68,105,.65); box-shadow: 0 0 0 3px rgba(240,68,105,.1); }
        .admin-topbar-actions { display: flex; align-items: center; gap: 14px; }
        .admin-icon-link {
            position: relative;
            display: grid;
            width: 38px;
            height: 38px;
            place-items: center;
            border-radius: 10px;
            color: #c5c7d1;
            text-decoration: none;
        }
        .admin-icon-link:hover { color: #fff; background: #2d3041; }
        .admin-user {
            display: flex;
            align-items: center;
            gap: 9px;
            color: #f3f4f7;
            font-size: .78rem;
            font-weight: 650;
        }
        .admin-user-avatar {
            display: grid;
            width: 36px;
            height: 36px;
            place-items: center;
            overflow: hidden;
            border: 2px solid rgba(255,255,255,.13);
            border-radius: 50%;
            color: #fff;
            background: #f04469;
            font-size: .76rem;
            font-weight: 800;
        }
        .admin-content { padding: clamp(18px, 3vw, 34px); }
        .admin-content .card { color: #212529; }
        .admin-content .alert { color: #212529; }
        .admin-mobile-brand { display: none; }
        @media (max-width: 850px) {
            .admin-page-shell { padding: 0; }
            .admin-app { grid-template-columns: 1fr; min-height: 100vh; border-radius: 0; }
            .admin-sidebar { min-height: auto; padding: 15px 18px 12px; }
            .admin-sidebar-top { display: flex; align-items: center; justify-content: space-between; gap: 1rem; }
            .admin-side-caption { display: none; }
            .admin-nav { display: flex; gap: 5px; margin-top: 12px; overflow-x: auto; }
            .admin-nav-link { flex: 0 0 auto; min-height: 38px; padding: 0 10px; font-size: .76rem; }
            .admin-nav-link.active { box-shadow: inset 0 -2px #f04469; }
            .admin-nav-link i { width: auto; }
            .admin-sidebar-bottom { display: flex; align-items: center; justify-content: flex-end; gap: 6px; margin-top: 7px; }
            .admin-sidebar-bottom .admin-nav-link { min-height: 34px; }
            .admin-main { min-height: auto; }
            .admin-topbar { min-height: 64px; }
        }
        @media (max-width: 520px) {
            .admin-topbar { gap: .6rem; padding: 12px 14px; }
            .admin-search-form { width: 100%; }
            .admin-topbar-actions { gap: 5px; }
            .admin-user-name { display: none; }
            .admin-icon-link { width: 34px; }
            .admin-user-avatar { width: 33px; height: 33px; }
            .admin-content { padding: 18px 13px 25px; }
        }
    </style>
    @yield('styles')
</head>
<body>
<div class="admin-page-shell">
    <div class="admin-app">
        <aside class="admin-sidebar">
            <div>
                <div class="admin-sidebar-top">
                    <a href="{{ route('admin.dashboard') }}" class="admin-brand">
                        <i class="fas fa-shoe-prints admin-brand-icon"></i>
                        <span>Shoe<span>Shop</span></span>
                    </a>
                </div>
                <div class="admin-side-caption">Workspace</div>
                <nav class="admin-nav" aria-label="Admin navigation">
                    <a href="{{ route('admin.dashboard') }}" class="admin-nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i class="fas fa-chart-pie"></i> Dashboard
                    </a>
                    <a href="{{ route('admin.dashboard') }}#sales-overview" class="admin-nav-link">
                        <i class="fas fa-chart-line"></i> Statistics
                    </a>
                    <a href="{{ route('admin.products.index') }}" class="admin-nav-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
                        <i class="fas fa-box"></i> Products
                    </a>
                    <a href="{{ route('admin.orders.index') }}" class="admin-nav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
                        <i class="fas fa-bag-shopping"></i> Orders
                    </a>
                </nav>
            </div>

            <div class="admin-sidebar-bottom">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="admin-nav-link logout-link">
                        <i class="fas fa-arrow-right-from-bracket"></i> Sign Out
                    </button>
                </form>
            </div>
        </aside>

        <div class="admin-main">
            <header class="admin-topbar">
                <form action="{{ route('admin.products.index') }}" method="GET" class="admin-search-form" role="search">
                    <label class="visually-hidden" for="adminSearch">Search products</label>
                    <div class="admin-search-wrap">
                        <i class="fas fa-search"></i>
                        <input id="adminSearch" type="search" name="search" class="admin-search-input" placeholder="Search products..." value="{{ request('search') }}">
                    </div>
                </form>
                <div class="admin-topbar-actions">
                    <a href="{{ route('admin.orders.index') }}" class="admin-icon-link" aria-label="View orders" title="View orders">
                        <i class="far fa-bell"></i>
                    </a>
                    @auth
                        <div class="admin-user">
                            <span class="admin-user-name">{{ Auth::user()->name }}</span>
                            <span class="admin-user-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
                        </div>
                    @endauth
                </div>
            </header>

            <main class="admin-content">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show rounded-3" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show rounded-3" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                @yield('content')
            </main>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@yield('scripts')
</body>
</html>
