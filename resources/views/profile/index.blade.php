@extends('layouts.app')
@section('title', 'My Profile - ShoeShop')

@section('styles')
<style>
    /* ── Profile Page Custom Styles ── */
    .profile-hero {
        background: linear-gradient(135deg, #0f0c29 0%, #302b63 50%, #24243e 100%);
        border-radius: 24px;
        padding: 40px;
        color: #fff;
        position: relative;
        overflow: hidden;
        box-shadow: 0 15px 35px rgba(15, 12, 41, 0.2);
    }
    .profile-hero::before {
        content: '';
        position: absolute;
        top: -60px;
        right: -60px;
        width: 250px;
        height: 250px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(233, 69, 96, 0.35) 0%, rgba(233, 69, 96, 0) 70%);
        pointer-events: none;
    }
    .profile-avatar-wrap {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        background: linear-gradient(135deg, #e94560 0%, #ff6b81 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2.5rem;
        font-weight: 800;
        color: #fff;
        border: 4px solid rgba(255, 255, 255, 0.2);
        box-shadow: 0 8px 25px rgba(233, 69, 96, 0.4);
    }
    .stat-card {
        background: #fff;
        border-radius: 18px;
        border: none;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        padding: 22px 20px;
        transition: transform .25s ease, box-shadow .25s ease;
        display: flex;
        align-items: center;
        gap: 16px;
    }
    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    }
    .stat-icon {
        width: 52px;
        height: 52px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.4rem;
    }
    .stat-icon-purple { background: rgba(48, 43, 99, 0.1); color: #302b63; }
    .stat-icon-rose   { background: rgba(233, 69, 96, 0.12); color: #e94560; }
    .stat-icon-amber  { background: rgba(255, 170, 0, 0.12); color: #ff9800; }
    .stat-icon-green  { background: rgba(46, 125, 50, 0.12); color: #2e7d32; }

    /* ── Side Navigation ── */
    .profile-nav-card {
        background: #fff;
        border-radius: 20px;
        border: none;
        box-shadow: 0 4px 18px rgba(0,0,0,0.06);
        overflow: hidden;
    }
    .profile-tab-btn {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 14px 20px;
        font-weight: 600;
        color: #495057;
        text-decoration: none;
        border: none;
        background: transparent;
        width: 100%;
        text-align: left;
        border-left: 4px solid transparent;
        transition: all 0.2s ease;
    }
    .profile-tab-btn:hover {
        background: #f8f9fc;
        color: #e94560;
    }
    .profile-tab-btn.active {
        background: rgba(233, 69, 96, 0.08);
        color: #e94560;
        border-left-color: #e94560;
        font-weight: 700;
    }

    /* ── Content Card ── */
    .profile-content-card {
        background: #fff;
        border-radius: 20px;
        border: none;
        box-shadow: 0 4px 18px rgba(0,0,0,0.06);
        padding: 32px;
    }
    .section-title {
        font-weight: 800;
        font-size: 1.3rem;
        color: #0f0c29;
        margin-bottom: 24px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .section-title i {
        color: #e94560;
    }

    /* ── Form Inputs ── */
    .custom-label {
        font-weight: 700;
        font-size: 0.88rem;
        color: #333;
        margin-bottom: 6px;
    }
    .input-icon-wrap {
        position: relative;
    }
    .input-icon-wrap i.input-icon {
        position: absolute;
        left: 16px;
        top: 50%;
        transform: translateY(-50%);
        color: #888;
        font-size: 0.95rem;
    }
    .input-icon-wrap textarea ~ i.input-icon {
        top: 22px;
    }
    .input-icon-wrap .form-control {
        padding-left: 44px;
        border-radius: 12px;
        border: 1.5px solid #e2e8f0;
        padding-top: 11px;
        padding-bottom: 11px;
        font-size: 0.95rem;
        transition: border-color .2s, box-shadow .2s;
    }
    .input-icon-wrap .form-control:focus {
        border-color: #e94560;
        box-shadow: 0 0 0 3px rgba(233, 69, 96, 0.15);
    }
    .btn-gradient {
        background: linear-gradient(135deg, #e94560 0%, #302b63 100%);
        color: #fff;
        font-weight: 700;
        border: none;
        border-radius: 12px;
        padding: 12px 28px;
        box-shadow: 0 4px 15px rgba(233, 69, 96, 0.3);
        transition: transform .2s, box-shadow .2s;
    }
    .btn-gradient:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(233, 69, 96, 0.45);
        color: #fff;
    }

    /* ── Orders Table & Cards ── */
    .order-item-row {
        border: 1px solid #edf2f7;
        border-radius: 14px;
        padding: 18px 20px;
        margin-bottom: 16px;
        transition: border-color .2s, box-shadow .2s;
    }
    .order-item-row:hover {
        border-color: #cbd5e1;
        box-shadow: 0 4px 12px rgba(0,0,0,0.04);
    }
    .order-status-badge {
        font-size: 0.78rem;
        font-weight: 700;
        padding: 6px 12px;
        border-radius: 20px;
        text-transform: capitalize;
    }
    .order-status-pending    { background: #fff8e1; color: #b78103; border: 1px solid #ffe082; }
    .order-status-processing { background: #e3f2fd; color: #1565c0; border: 1px solid #90caf9; }
    .order-status-shipped    { background: #ede7f6; color: #512da8; border: 1px solid #d1c4e9; }
    .order-status-delivered  { background: #e8f5e9; color: #2e7d32; border: 1px solid #a5d6a7; }
    .order-status-cancelled  { background: #ffebee; color: #c62828; border: 1px solid #ffcdd2; }

    .order-thumb {
        width: 50px;
        height: 50px;
        border-radius: 8px;
        object-fit: cover;
        background: #f8f9fa;
        border: 1px solid #eee;
    }
</style>
@endsection

@section('content')
<div class="container py-4">

    {{-- Breadcrumb --}}
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none text-muted"><i class="fas fa-home me-1"></i>Home</a></li>
            <li class="breadcrumb-item active text-dark fw-bold" aria-current="page">My Profile</li>
        </ol>
    </nav>

    {{-- Hero Profile Banner --}}
    <div class="profile-hero mb-4">
        <div class="row align-items-center">
            <div class="col-md-8">
                <div class="d-flex align-items-center gap-4 flex-wrap flex-sm-nowrap">
                    <div class="profile-avatar-wrap flex-shrink-0">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                    <div>
                        <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                            <h2 class="fw-bold mb-0 text-white">{{ $user->name }}</h2>
                            <span class="badge {{ $user->isAdmin() ? 'bg-danger' : 'bg-success' }} px-3 py-1 rounded-pill" style="font-size:0.75rem;">
                                <i class="fas {{ $user->isAdmin() ? 'fa-shield-alt' : 'fa-check-circle' }} me-1"></i>
                                {{ $user->isAdmin() ? 'Administrator' : 'Verified Customer' }}
                            </span>
                        </div>
                        <p class="text-white-50 mb-2 small">
                            <i class="fas fa-envelope me-1"></i> {{ $user->email }}
                            @if($user->phone)
                                <span class="mx-2">•</span>
                                <i class="fas fa-phone me-1"></i> {{ $user->phone }}
                            @endif
                        </p>
                        <div class="text-white-50 small">
                            <i class="far fa-calendar-alt me-1"></i> Member since {{ $user->created_at ? $user->created_at->format('F Y') : 'Recent' }}
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                <a href="{{ route('products.index') }}" class="btn btn-light rounded-pill px-4 py-2 fw-bold text-dark shadow-sm">
                    <i class="fas fa-shoe-prints me-2 text-danger"></i> Explore Shoes
                </a>
            </div>
        </div>
    </div>

    {{-- Quick Stats Row --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="stat-card">
                <div class="stat-icon stat-icon-purple">
                    <i class="fas fa-shopping-bag"></i>
                </div>
                <div>
                    <div class="text-muted small fw-semibold">Total Orders</div>
                    <div class="fs-4 fw-bold text-dark">{{ $stats['total_orders'] }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-card">
                <div class="stat-icon stat-icon-rose">
                    <i class="fas fa-indian-rupee-sign"></i>
                </div>
                <div>
                    <div class="text-muted small fw-semibold">Total Spent</div>
                    <div class="fs-4 fw-bold text-dark">&#8377;{{ number_format($stats['total_spent'], 0) }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-card">
                <div class="stat-icon stat-icon-amber">
                    <i class="fas fa-clock"></i>
                </div>
                <div>
                    <div class="text-muted small fw-semibold">In Progress</div>
                    <div class="fs-4 fw-bold text-dark">{{ $stats['pending_orders'] }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-card">
                <div class="stat-icon stat-icon-green">
                    <i class="fas fa-circle-check"></i>
                </div>
                <div>
                    <div class="text-muted small fw-semibold">Completed</div>
                    <div class="fs-4 fw-bold text-dark">{{ $stats['completed_orders'] }}</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Main Body --}}
    <div class="row g-4">
        {{-- Navigation Tabs Sidebar --}}
        <div class="col-lg-3">
            <div class="profile-nav-card p-2 sticky-top" style="top: 20px; z-index: 10;">
                <div class="px-3 py-2 text-muted fw-bold small text-uppercase letter-spacing-1">
                    Account Menu
                </div>
                <div class="nav flex-column nav-pills" id="profileTabs" role="tablist">
                    <button class="profile-tab-btn active" id="overview-tab" data-bs-toggle="pill" data-bs-target="#tab-overview" type="button" role="tab">
                        <i class="fas fa-id-card"></i> Overview
                    </button>
                    <button class="profile-tab-btn" id="edit-tab" data-bs-toggle="pill" data-bs-target="#tab-edit" type="button" role="tab">
                        <i class="fas fa-user-pen"></i> Edit Profile
                    </button>
                    <button class="profile-tab-btn" id="orders-tab" data-bs-toggle="pill" data-bs-target="#tab-orders" type="button" role="tab">
                        <i class="fas fa-box-open"></i> My Orders
                        @if($stats['total_orders'] > 0)
                            <span class="badge bg-secondary ms-auto rounded-pill">{{ $stats['total_orders'] }}</span>
                        @endif
                    </button>
                    <button class="profile-tab-btn" id="security-tab" data-bs-toggle="pill" data-bs-target="#tab-security" type="button" role="tab">
                        <i class="fas fa-shield-halved"></i> Change Password
                    </button>
                </div>
                <hr class="my-2 text-muted opacity-25">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="profile-tab-btn text-danger">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </button>
                </form>
            </div>
        </div>

        {{-- Tab Content Area --}}
        <div class="col-lg-9">
            <div class="tab-content" id="profileTabContent">

                {{-- TAB 1: OVERVIEW --}}
                <div class="tab-pane fade show active" id="tab-overview" role="tabpanel">
                    <div class="profile-content-card mb-4">
                        <h4 class="section-title"><i class="fas fa-user-circle"></i> Profile Overview</h4>

                        <div class="row g-4">
                            <div class="col-md-6">
                                <div class="p-3 rounded-4 bg-light">
                                    <div class="text-muted small mb-1 fw-semibold">Full Name</div>
                                    <div class="fw-bold text-dark fs-6">{{ $user->name }}</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="p-3 rounded-4 bg-light">
                                    <div class="text-muted small mb-1 fw-semibold">Email Address</div>
                                    <div class="fw-bold text-dark fs-6">{{ $user->email }}</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="p-3 rounded-4 bg-light">
                                    <div class="text-muted small mb-1 fw-semibold">Phone Number</div>
                                    <div class="fw-bold text-dark fs-6">
                                        {{ $user->phone ?: 'Not provided yet' }}
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="p-3 rounded-4 bg-light">
                                    <div class="text-muted small mb-1 fw-semibold">Account Role</div>
                                    <div class="fw-bold text-dark fs-6">
                                        <span class="badge {{ $user->isAdmin() ? 'bg-danger' : 'bg-primary' }}">
                                            {{ ucfirst($user->role ?: 'customer') }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="p-3 rounded-4 bg-light">
                                    <div class="text-muted small mb-1 fw-semibold">Default Delivery Address</div>
                                    <div class="fw-semibold text-dark">
                                        @if($user->address)
                                            <i class="fas fa-map-marker-alt text-danger me-1"></i> {{ $user->address }}
                                        @else
                                            <span class="text-muted fst-italic">No delivery address saved yet. Click "Edit Profile" to add one!</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-4 pt-3 border-top d-flex gap-2">
                            <button type="button" class="btn btn-outline-dark rounded-pill px-4 fw-semibold" onclick="document.getElementById('edit-tab').click();">
                                <i class="fas fa-edit me-1"></i> Edit Profile Info
                            </button>
                            <button type="button" class="btn btn-outline-secondary rounded-pill px-4 fw-semibold" onclick="document.getElementById('orders-tab').click();">
                                <i class="fas fa-box-open me-1"></i> View All Orders
                            </button>
                        </div>
                    </div>

                    {{-- Recent Orders Preview in Overview --}}
                    <div class="profile-content-card">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="fw-bold mb-0 text-dark"><i class="fas fa-clock-rotate-left text-danger me-2"></i> Recent Orders</h5>
                            @if($orders->count() > 0)
                                <a href="javascript:void(0)" onclick="document.getElementById('orders-tab').click();" class="text-decoration-none small fw-bold text-danger">
                                    See all ({{ $orders->count() }}) <i class="fas fa-arrow-right ms-1"></i>
                                </a>
                            @endif
                        </div>

                        @if($orders->isEmpty())
                            <div class="text-center py-4">
                                <i class="fas fa-shopping-bag fa-3x text-muted opacity-50 mb-3"></i>
                                <h6 class="fw-bold text-dark">No orders yet</h6>
                                <p class="text-muted small mb-3">You haven't placed any orders yet. Discover our latest shoe collection today!</p>
                                <a href="{{ route('products.index') }}" class="btn btn-sm btn-gradient rounded-pill px-3">
                                    Start Shopping
                                </a>
                            </div>
                        @else
                            @foreach($orders->take(3) as $order)
                                <div class="order-item-row d-flex flex-wrap justify-content-between align-items-center gap-3">
                                    <div>
                                        <div class="d-flex align-items-center gap-2 mb-1">
                                            <span class="fw-bold text-dark">Order #{{ $order->id }}</span>
                                            @php
                                                $status = strtolower($order->status);
                                            @endphp
                                            <span class="order-status-badge order-status-{{ $status }}">
                                                {{ ucfirst($order->status) }}
                                            </span>
                                        </div>
                                        <div class="text-muted small">
                                            {{ $order->created_at->format('M d, Y • h:i A') }} • {{ $order->items->count() }} item(s)
                                        </div>
                                    </div>
                                    <div class="text-end">
                                        <div class="fw-bold text-dark fs-6">&#8377;{{ number_format($order->total, 2) }}</div>
                                        <a href="{{ route('orders.confirmation', $order->id) }}" class="small text-decoration-none text-primary fw-semibold">
                                            View Receipt <i class="fas fa-chevron-right ms-1" style="font-size:0.75rem;"></i>
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        @endif
                    </div>
                </div>

                {{-- TAB 2: EDIT PROFILE --}}
                <div class="tab-pane fade" id="tab-edit" role="tabpanel">
                    <div class="profile-content-card">
                        <h4 class="section-title"><i class="fas fa-user-edit"></i> Edit Profile Information</h4>
                        <p class="text-muted small mb-4">Keep your contact details up-to-date for smooth order deliveries and notifications.</p>

                        <form action="{{ route('profile.update') }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="custom-label">Full Name <span class="text-danger">*</span></label>
                                    <div class="input-icon-wrap">
                                        <i class="fas fa-user input-icon"></i>
                                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" required placeholder="Enter full name">
                                    </div>
                                    @error('name')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="custom-label">Email Address <span class="text-danger">*</span></label>
                                    <div class="input-icon-wrap">
                                        <i class="fas fa-envelope input-icon"></i>
                                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" required placeholder="name@example.com">
                                    </div>
                                    @error('email')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="custom-label">Phone Number</label>
                                    <div class="input-icon-wrap">
                                        <i class="fas fa-phone input-icon"></i>
                                        <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone', $user->phone) }}" placeholder="e.g. +91 9876543210">
                                    </div>
                                    @error('phone')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="custom-label">Role</label>
                                    <div class="input-icon-wrap">
                                        <i class="fas fa-id-badge input-icon"></i>
                                        <input type="text" class="form-control bg-light" value="{{ ucfirst($user->role ?: 'Customer') }}" readonly disabled>
                                    </div>
                                    <div class="text-muted small mt-1">Role is managed by system administrator.</div>
                                </div>

                                <div class="col-12">
                                    <label class="custom-label">Default Shipping / Delivery Address</label>
                                    <div class="input-icon-wrap">
                                        <i class="fas fa-map-marker-alt input-icon"></i>
                                        <textarea name="address" class="form-control @error('address') is-invalid @enderror" rows="3" placeholder="Enter house no, street name, city, state, pin code...">{{ old('address', $user->address) }}</textarea>
                                    </div>
                                    @error('address')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12 mt-4">
                                    <button type="submit" class="btn btn-gradient">
                                        <i class="fas fa-save me-2"></i> Save Changes
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                {{-- TAB 3: MY ORDERS --}}
                <div class="tab-pane fade" id="tab-orders" role="tabpanel">
                    <div class="profile-content-card">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div>
                                <h4 class="section-title mb-1"><i class="fas fa-box-open"></i> My Orders</h4>
                                <p class="text-muted small mb-0">Track and view details of all your previous purchases.</p>
                            </div>
                            <span class="badge bg-dark rounded-pill px-3 py-2">
                                Total: {{ $orders->count() }}
                            </span>
                        </div>

                        @if($orders->isEmpty())
                            <div class="text-center py-5">
                                <div class="mb-3">
                                    <span class="d-inline-flex align-items-center justify-content-center rounded-circle" style="width:90px;height:90px;background:rgba(233,69,96,0.1);color:#e94560;font-size:2.5rem;">
                                        <i class="fas fa-shoe-prints"></i>
                                    </span>
                                </div>
                                <h5 class="fw-bold text-dark">You have no orders yet!</h5>
                                <p class="text-muted small mb-4" style="max-width: 400px; margin: 0 auto;">Check out our hot collection of Nike, Adidas, Puma, and more at incredible prices.</p>
                                <a href="{{ route('products.index') }}" class="btn btn-gradient">
                                    <i class="fas fa-shopping-cart me-2"></i> Shop Shoes Now
                                </a>
                            </div>
                        @else
                            <div class="d-flex flex-column gap-3">
                                @foreach($orders as $order)
                                    @php
                                        $status = strtolower($order->status);
                                    @endphp
                                    <div class="order-item-row">
                                        <div class="d-flex flex-wrap justify-content-between align-items-center pb-3 border-bottom mb-3 gap-2">
                                            <div>
                                                <span class="fw-bold text-dark fs-6 me-2">Order #{{ $order->id }}</span>
                                                <span class="text-muted small me-2"><i class="far fa-clock me-1"></i>{{ $order->created_at->format('M d, Y • h:i A') }}</span>
                                                <span class="order-status-badge order-status-{{ $status }}">
                                                    <i class="fas fa-circle me-1" style="font-size:0.5rem;vertical-align:middle;"></i> {{ ucfirst($order->status) }}
                                                </span>
                                            </div>
                                            <div>
                                                <a href="{{ route('orders.confirmation', $order->id) }}" class="btn btn-sm btn-outline-dark rounded-pill px-3 fw-semibold">
                                                    <i class="fas fa-file-invoice me-1"></i> Receipt
                                                </a>
                                            </div>
                                        </div>

                                        {{-- Items List inside Order --}}
                                        <div class="mb-3">
                                            <div class="table-responsive">
                                                <table class="table table-borderless table-sm align-middle mb-0">
                                                    <tbody>
                                                        @foreach($order->items as $item)
                                                            <tr>
                                                                <td style="width: 60px;">
                                                                    @if($item->product && $item->product->image)
                                                                        <img src="{{ $item->product->image }}" alt="{{ $item->product->name }}" class="order-thumb">
                                                                    @else
                                                                        <div class="order-thumb d-flex align-items-center justify-content-center text-muted">
                                                                            <i class="fas fa-shoe-prints"></i>
                                                                        </div>
                                                                    @endif
                                                                </td>
                                                                <td>
                                                                    <div class="fw-bold text-dark" style="font-size:0.92rem;">
                                                                        {{ $item->product ? $item->product->name : 'Product' }}
                                                                    </div>
                                                                    <div class="text-muted small">
                                                                        @if($item->size) Size: <strong>{{ $item->size }}</strong> • @endif
                                                                        Qty: {{ $item->quantity }}
                                                                    </div>
                                                                </td>
                                                                <td class="text-end fw-bold text-dark" style="font-size:0.95rem;">
                                                                    &#8377;{{ number_format($item->price * $item->quantity, 2) }}
                                                                </td>
                                                            </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>

                                        <div class="d-flex flex-wrap justify-content-between align-items-center pt-2 border-top gap-2">
                                            <div class="small text-muted">
                                                <i class="fas fa-truck me-1"></i> Shipped to: <strong>{{ Str::limit($order->address, 50) }}</strong>
                                            </div>
                                            <div class="fs-6">
                                                <span class="text-muted small">Grand Total:</span>
                                                <strong class="text-dark fs-5 ms-1">&#8377;{{ number_format($order->total, 2) }}</strong>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>

                {{-- TAB 4: CHANGE PASSWORD --}}
                <div class="tab-pane fade" id="tab-security" role="tabpanel">
                    <div class="profile-content-card">
                        <h4 class="section-title"><i class="fas fa-lock"></i> Change Password</h4>
                        <p class="text-muted small mb-4">Ensure your account is protected by using a strong password with letters, numbers, and symbols.</p>

                        <form action="{{ route('profile.password') }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="row g-3" style="max-width: 600px;">
                                <div class="col-12">
                                    <label class="custom-label">Current Password <span class="text-danger">*</span></label>
                                    <div class="input-icon-wrap">
                                        <i class="fas fa-key input-icon"></i>
                                        <input type="password" name="current_password" class="form-control @error('current_password') is-invalid @enderror" required placeholder="Enter current password">
                                    </div>
                                    @error('current_password')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12">
                                    <label class="custom-label">New Password <span class="text-danger">*</span></label>
                                    <div class="input-icon-wrap">
                                        <i class="fas fa-lock input-icon"></i>
                                        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required placeholder="At least 6 characters">
                                    </div>
                                    @error('password')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12">
                                    <label class="custom-label">Confirm New Password <span class="text-danger">*</span></label>
                                    <div class="input-icon-wrap">
                                        <i class="fas fa-shield-alt input-icon"></i>
                                        <input type="password" name="password_confirmation" class="form-control" required placeholder="Repeat new password">
                                    </div>
                                </div>

                                <div class="col-12 mt-4">
                                    <button type="submit" class="btn btn-gradient">
                                        <i class="fas fa-check-circle me-2"></i> Update Password
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // URL Hash handling for direct tab navigation (e.g., #orders)
    document.addEventListener('DOMContentLoaded', function () {
        const hash = window.location.hash;
        if (hash) {
            if (hash === '#orders' || hash === '#orders-tab') {
                const ordersTab = document.getElementById('orders-tab');
                if (ordersTab) ordersTab.click();
            } else if (hash === '#edit' || hash === '#edit-tab' || hash === '#edit-profile') {
                const editTab = document.getElementById('edit-tab');
                if (editTab) editTab.click();
            } else if (hash === '#security' || hash === '#security-tab') {
                const securityTab = document.getElementById('security-tab');
                if (securityTab) securityTab.click();
            }
        }
    });
</script>
@endsection
