@extends('layouts.app')
@section('title', 'Track Order #' . $order->id)

@section('styles')
<style>
    .customer-page { min-height: 65vh; padding: 2rem 0 4rem; background: #f4f6fa; }
    .tracking-card { padding: clamp(1.1rem, 3vw, 2rem); border: 1px solid #edf0f5; border-radius: 20px; background: #fff; box-shadow: 0 8px 24px rgba(17,31,55,.045); }
    .tracking-step { position: relative; display: flex; gap: 1rem; padding: 0 0 1.5rem; color: #9aa4b4; }
    .tracking-step:not(:last-child)::before { position: absolute; content: ""; top: 32px; bottom: 0; left: 15px; width: 2px; background: #e8ecf2; }
    .tracking-step.is-complete { color: #24334d; }
    .tracking-step.is-complete:not(:last-child)::before { background: #f27b35; }
    .tracking-step-icon { position: relative; z-index: 1; display: grid; width: 32px; height: 32px; flex: 0 0 32px; place-items: center; border: 2px solid #e4e8ef; border-radius: 50%; background: #fff; }
    .tracking-step.is-complete .tracking-step-icon { border-color: #f27b35; color: #fff; background: #f27b35; }
    .tracking-product { display: flex; align-items: center; gap: .9rem; padding: .85rem 0; border-top: 1px solid #eef0f4; }
    .tracking-product img { width: 62px; height: 62px; border-radius: 12px; object-fit: cover; background: #f0f3f8; }
</style>
@endsection

@section('content')
<main class="customer-page">
    <div class="container" style="max-width:1000px">
        <div class="mb-4">
            <a href="{{ route('orders.index') }}" class="small text-decoration-none text-muted"><i class="fas fa-arrow-left me-1"></i>My Orders</a>
            <h1 class="h3 fw-bold mt-2 mb-1" style="color:#101a31">Track Order #{{ $order->id }}</h1>
            <p class="text-muted mb-0">Placed {{ $order->created_at->format('d M Y') }} · &#8377;{{ number_format($order->total, 2) }}</p>
        </div>

        @if(strtolower($order->status) === 'cancelled')
            <div class="alert alert-danger rounded-4"><i class="fas fa-circle-xmark me-2"></i>This order has been cancelled.</div>
        @else
            @php
                $status = strtolower($order->status);
                $currentStep = $status === 'completed' ? 3 : array_search($status, ['pending', 'processing', 'shipped', 'delivered'], true);
                $currentStep = $currentStep === false ? 0 : $currentStep;
                $trackingSteps = [
                    ['label' => 'Order placed', 'icon' => 'fa-clipboard-check', 'description' => 'We have received your order.'],
                    ['label' => 'Processing', 'icon' => 'fa-box', 'description' => 'Your shoes are being prepared.'],
                    ['label' => 'Shipped', 'icon' => 'fa-truck-fast', 'description' => 'Your order is on its way.'],
                    ['label' => 'Delivered', 'icon' => 'fa-house-circle-check', 'description' => 'Your order has been delivered.'],
                ];
            @endphp
            <section class="tracking-card mb-4" aria-label="Delivery progress">
                <h2 class="h5 fw-bold mb-4" style="color:#101a31">Delivery progress</h2>
                @foreach($trackingSteps as $stepIndex => $step)
                    <div class="tracking-step {{ $stepIndex <= $currentStep ? 'is-complete' : '' }}">
                        <div class="tracking-step-icon"><i class="fas {{ $step['icon'] }} small"></i></div>
                        <div>
                            <div class="fw-bold">{{ $step['label'] }}</div>
                            <div class="small text-muted">{{ $step['description'] }}</div>
                        </div>
                    </div>
                @endforeach
            </section>
        @endif

        <div class="row g-4">
            <section class="col-lg-7">
                <div class="tracking-card">
                    <h2 class="h5 fw-bold mb-3" style="color:#101a31">Items in this order</h2>
                    @foreach($order->items as $item)
                        <div class="tracking-product">
                            <img src="{{ $item->product?->image ?: asset('images/login-shoe.jpg') }}" alt="{{ $item->product?->name ?: 'Shoe' }}" onerror="this.onerror=null;this.src='{{ asset('images/login-shoe.jpg') }}'">
                            <div class="flex-grow-1 min-w-0">
                                <div class="fw-bold text-truncate">{{ $item->product?->name ?: 'Product no longer available' }}</div>
                                <div class="small text-muted">Qty {{ $item->quantity }}{{ $item->size ? ' · Size ' . $item->size : '' }}</div>
                            </div>
                            <div class="fw-bold">&#8377;{{ number_format($item->price * $item->quantity, 2) }}</div>
                        </div>
                    @endforeach
                    <hr>
                    <div class="d-flex justify-content-between fw-bold"><span>Order total</span><span>&#8377;{{ number_format($order->total, 2) }}</span></div>
                </div>
            </section>
            <aside class="col-lg-5">
                <div class="tracking-card">
                    <h2 class="h5 fw-bold mb-3" style="color:#101a31">Delivery details</h2>
                    <div class="fw-semibold">{{ $order->name }}</div>
                    <div class="small text-muted">{{ $order->phone }}</div>
                    <div class="small text-muted mt-2"><i class="fas fa-location-dot me-1"></i>{{ $order->address }}</div>
                    <a href="{{ route('profile') }}" class="btn btn-sm btn-outline-secondary rounded-pill mt-3">Manage saved address</a>
                </div>
                <a href="{{ route('orders.index') }}" class="btn btn-outline-dark rounded-pill mt-3"><i class="fas fa-list me-2"></i>All Orders</a>
            </aside>
        </div>
    </div>
</main>
@endsection
