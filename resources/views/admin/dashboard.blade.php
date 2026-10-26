@extends('layouts.admin')
@section('title', 'Dashboard')
@section('content')
<h2 class="fw-bold mb-4">Dashboard</h2>
<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="card text-white bg-primary shadow">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div><h3 class="fw-bold">{{ $products }}</h3><p class="mb-0">Total Products</p></div>
                <i class="fas fa-box fa-3x opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-success shadow">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div><h3 class="fw-bold">{{ $orders }}</h3><p class="mb-0">Total Orders</p></div>
                <i class="fas fa-shopping-bag fa-3x opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-warning shadow">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div><h3 class="fw-bold">&#8377;{{ number_format($revenue, 2) }}</h3><p class="mb-0">Total Revenue</p></div>
                <i class="fas fa-rupee-sign fa-3x opacity-50"></i>
            </div>
        </div>
    </div>
</div>
<div class="card shadow-sm">
    <div class="card-header fw-bold">Recent Orders</div>
    <div class="card-body p-0">
        <table class="table mb-0">
            <thead class="table-light"><tr><th>#</th><th>Customer</th><th>Total</th><th>Status</th><th>Date</th></tr></thead>
            <tbody>
                @forelse($recentOrders as $order)
                <tr>
                    <td><a href="{{ route('admin.orders.show', $order->id) }}">#{{ $order->id }}</a></td>
                    <td>{{ $order->name }}</td>
                    <td>&#8377;{{ number_format($order->total, 2) }}</td>
                    <td><span class="badge {{ $order->status == 'delivered' ? 'bg-success' : ($order->status == 'cancelled' ? 'bg-danger' : 'bg-warning') }}">{{ ucfirst($order->status) }}</span></td>
                    <td>{{ $order->created_at->format('d M Y') }}</td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center text-muted py-3">No orders yet</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
