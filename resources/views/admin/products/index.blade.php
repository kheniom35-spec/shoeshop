@extends('layouts.admin')
@section('title', 'Products')
@section('content')
<div class="d-flex justify-content-between mb-4">
    <h2 class="fw-bold">Products</h2>
    <a href="{{ route('admin.products.create') }}" class="btn btn-primary"><i class="fas fa-plus me-2"></i>Add Product</a>
</div>
<div class="card shadow-sm">
    <div class="card-body p-0">
        <table class="table mb-0">
            <thead class="table-dark"><tr><th>Image</th><th>Name</th><th>Category</th><th>Price</th><th>Stock</th><th>Actions</th></tr></thead>
            <tbody>
                @forelse($products as $product)
                <tr>
                    <td><img src="{{ $product->image }}" width="50" height="50" style="object-fit:cover;" class="rounded" onerror="this.src='https://via.placeholder.com/50?text=Shoe'"></td>
                    <td class="fw-bold">{{ $product->name }}</td>
                    <td>{{ $product->category->name }}</td>
                    <td>&#8377;{{ number_format($product->price, 2) }}</td>
                    <td><span class="badge {{ $product->stock > 0 ? 'bg-success' : 'bg-danger' }}">{{ $product->stock }}</span></td>
                    <td>
                        <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-sm btn-warning me-1"><i class="fas fa-edit"></i></a>
                        <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this product?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-3">No products found</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
