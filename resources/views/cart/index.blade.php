@extends('layouts.app')
@section('title', 'Shopping Cart')
@section('content')
<div class="container py-5">
    <h2 class="fw-bold mb-4"><i class="fas fa-shopping-cart me-2"></i>Shopping Cart</h2>
    @if(empty($cart))
    <div class="text-center py-5">
        <i class="fas fa-shopping-cart fa-4x text-muted mb-3"></i>
        <h4>Your cart is empty!</h4>
        <a href="{{ route('products.index') }}" class="btn btn-primary mt-3">Continue Shopping</a>
    </div>
    @else
    <div class="row">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-body p-0">
                    <table class="table mb-0">
                        <thead class="table-dark">
                            <tr><th>Product</th><th>Size</th><th>Price</th><th>Qty</th><th>Subtotal</th><th></th></tr>
                        </thead>
                        <tbody>
                            @foreach($cart as $key => $item)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="{{ $item['image'] }}" width="60" height="60" style="object-fit:cover;" class="rounded me-3" onerror="this.src='https://via.placeholder.com/60?text=Shoe'">
                                        <strong>{{ $item['name'] }}</strong>
                                    </div>
                                </td>
                                <td>{{ $item['size'] ?: 'N/A' }}</td>
                                <td>&#8377;{{ number_format($item['price'], 2) }}</td>
                                <td style="width:120px;">
                                    <form action="{{ route('cart.update', $key) }}" method="POST" class="d-flex">
                                        @csrf
                                        <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="0" class="form-control form-control-sm me-1" style="width:65px;">
                                        <button class="btn btn-sm btn-outline-secondary">&#8635;</button>
                                    </form>
                                </td>
                                <td>&#8377;{{ number_format($item['price'] * $item['quantity'], 2) }}</td>
                                <td>
                                    <a href="{{ route('cart.remove', $key) }}" class="btn btn-sm btn-danger" onclick="return confirm('Remove this item?')"><i class="fas fa-trash"></i></a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <a href="{{ route('products.index') }}" class="btn btn-outline-secondary mt-3"><i class="fas fa-arrow-left me-2"></i>Continue Shopping</a>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-header bg-dark text-white fw-bold">Order Summary</div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2"><span>Subtotal</span><strong>&#8377;{{ number_format($total, 2) }}</strong></div>
                    <div class="d-flex justify-content-between mb-2"><span>Shipping</span><strong class="text-success">FREE</strong></div>
                    <hr>
                    <div class="d-flex justify-content-between mb-3"><span class="fw-bold fs-5">Total</span><strong class="text-primary fs-5">&#8377;{{ number_format($total, 2) }}</strong></div>
                    <a href="{{ route('orders.checkout') }}" class="btn btn-primary w-100 btn-lg"><i class="fas fa-lock me-2"></i>Proceed to Checkout</a>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection
