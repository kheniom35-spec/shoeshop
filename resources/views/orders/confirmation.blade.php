@extends('layouts.app')
@section('title', 'Order Confirmed')
@section('content')
<div class="container py-5 text-center">
    <div class="card shadow-sm p-5 mx-auto" style="max-width:600px;">
        <i class="fas fa-check-circle fa-5x text-success mb-4"></i>
        <h2 class="fw-bold text-success">Order Placed Successfully!</h2>
        <p class="text-muted mb-3">Thank you, <strong>{{ $order->name }}</strong>! Your order has been received.</p>
        <div class="badge bg-secondary fs-6 mb-3">Order #{{ $order->id }}</div>
        <div class="table-responsive">
            <table class="table text-start">
                <thead><tr><th>Product</th><th>Qty</th><th>Price</th></tr></thead>
                <tbody>
                    @foreach($order->items as $item)
                    <tr>
                        <td>{{ $item->product->name }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td>&#8377;{{ number_format($item->price * $item->quantity, 2) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <h5 class="text-primary">Total: &#8377;{{ number_format($order->total, 2) }}</h5>
        <p class="text-muted">A confirmation will be sent to <strong>{{ $order->email }}</strong></p>
        <a href="{{ route('home') }}" class="btn btn-primary mt-3"><i class="fas fa-home me-2"></i>Back to Home</a>
    </div>
</div>
@endsection
