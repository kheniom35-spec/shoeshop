<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - @yield('title', 'Dashboard')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        .sidebar { min-height: 100vh; background: #1a1a2e; }
        .sidebar .nav-link { color: #aaa; padding: 12px 20px; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { color: white; background: rgba(255,255,255,0.1); border-radius: 8px; }
        .sidebar-brand { font-size: 1.3rem; font-weight: 800; color: white; }
        .main-content { background: #f8f9fa; min-height: 100vh; }
    </style>
</head>
<body>
<div class="d-flex">
    <div class="sidebar col-md-2 p-3">
        <div class="sidebar-brand mb-4"><i class="fas fa-shoe-prints me-2"></i>Admin</div>
        <nav class="nav flex-column gap-1">
            <a href="{{ route('admin.dashboard') }}" class="nav-link"><i class="fas fa-tachometer-alt me-2"></i>Dashboard</a>
            <a href="{{ route('admin.products.index') }}" class="nav-link"><i class="fas fa-box me-2"></i>Products</a>
            <a href="{{ route('admin.orders.index') }}" class="nav-link"><i class="fas fa-shopping-bag me-2"></i>Orders</a>
            <hr class="border-secondary">
            <a href="{{ route('home') }}" class="nav-link"><i class="fas fa-external-link-alt me-2"></i>View Store</a>
        </nav>
    </div>
    <div class="main-content flex-grow-1 p-4">
        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif
        @yield('content')
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
