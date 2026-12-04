@extends('layouts.app')
@section('title', 'My Orders')

@section('styles')
<style>
    .customer-page { min-height: 65vh; padding: 2rem 0 4rem; background: #f4f6fa; }
    .customer-page-card { padding: clamp(1rem, 3vw, 1.6rem); border: 1px solid #edf0f5; border-radius: 20px; background: #fff; box-shadow: 0 8px 24px rgba(17,31,55,.045); }
    .customer-order-row { display: grid; grid-template-columns: 76px minmax(0,1fr) auto; gap: 1rem; align-items: center; padding: 1rem 0; border-top: 1px solid #eef0f4; }
    .customer-order-row:first-child { border-top: 0; }
    .customer-order-image { width: 76px; height: 76px; border-radius: 14px; object-fit: cover; background: #f0f3f8; }
    .customer-muted { color: #748094; font-size: .82rem; }
    .customer-order-status { display: inline-block; padding: .38rem .7rem; border-radius: 30px; background: #fff3e9; color: #ad541b; font-size: .73rem; font-weight: 750; text-transform: capitalize; }
    .customer-order-status.status-delivered, .customer-order-status.status-completed { background: #e8f7ed; color: #217342; }
    .customer-order-status.status-cancelled { background: #fff0ef; color: #b34035; }
    .customer-order-status.status-processing, .customer-order-status.status-shipped { background: #eaf2ff; color: #315d9b; }
    @media (max-width: 575.98px) {
        .customer-order-row { grid-template-columns: 58px minmax(0,1fr); gap: .75rem; }
        .customer-order-image { width: 58px; height: 58px; }
        .customer-order-row-side { grid-column: 2; }
    }
</style>
@endsection

@section('content')
<main class="customer-page">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <a href="{{ route('customer.dashboard') }}" class="small text-decoration-none text-muted"><i class="fas fa-arrow-left me-1"></i>Dashboard</a>
                <h1 class="h3 fw-bold mt-2 mb-0" style="color:#101a31">My Orders</h1>
                <p class="text-muted small mb-0">Review your purchases and follow each delivery.</p>
            </div>
            <a href="{{ route('products.index') }}" class="btn text-white rounded-pill px-4" style="background:#f27b35"><i class="fas fa-bag-shopping me-2"></i>Shop Shoes</a>
        </div>

        <section class="customer-page-card" aria-label="Order history">
            @forelse($orders as $order)
                @php
                    $firstItem = $order->items->first();
                    $firstProduct = $firstItem?->product;
                    $status = strtolower($order->status);
                @endphp
                <article class="customer-order-row">
                    <img class="customer-order-image" src="{{ $firstProduct?->image ?: asset('images/login-shoe.jpg') }}" alt="{{ $firstProduct?->name ?: 'Shoe order' }}" loading="lazy" onerror="this.onerror=null;this.src='{{ asset('images/login-shoe.jpg') }}'">
                    <div class="min-w-0">
                        <div class="fw-bold text-dark text-truncate">{{ $firstProduct?->name ?: 'Order items' }}</div>
                        <div class="customer-muted">Order #{{ $order->id }} · {{ $order->created_at->format('d M Y') }}</div>
                        <div class="customer-muted">{{ $order->items->sum('quantity') }} item(s) · &#8377;{{ number_format($order->total, 2) }}</div>
                    </div>
                    <div class="customer-order-row-side text-sm-end">
                        <span class="customer-order-status status-{{ $status }}">{{ ucfirst($order->status) }}</span>
                        <div class="d-flex gap-2 mt-2">
                            <a href="{{ route('orders.confirmation', $order->id) }}" class="btn btn-sm btn-outline-secondary rounded-pill">Details</a>
                            <a href="{{ route('orders.track', $order->id) }}" class="btn btn-sm text-white rounded-pill" style="background:#172b4c">Track</a>
                        </div>
                    </div>
                </article>
            @empty
                <div class="text-center py-5">
                    <div class="mx-auto mb-3 rounded-4" style="display:grid;place-items:center;width:60px;height:60px;background:#fff0e5;color:#d96524"><i class="fas fa-box-open fa-lg"></i></div>
                    <h2 class="h6 fw-bold">You haven't placed any orders yet</h2>
                    <p class="text-muted small">Browse our collections and your orders will appear here.</p>
                    <a href="{{ route('products.index') }}" class="btn text-white rounded-pill px-4" style="background:#f27b35">Browse Collection</a>
                </div>
            @endforelse
            @if($orders->hasPages())
                <div class="pt-3">{{ $orders->links() }}</div>
            @endif
        </section>
    </div>
</main>
@endsection
