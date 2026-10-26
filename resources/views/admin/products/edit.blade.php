@extends('layouts.admin')
@section('title', 'Edit Product')
@section('content')
<div class="d-flex justify-content-between mb-4">
    <h2 class="fw-bold">Edit Product</h2>
    <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary"><i class="fas fa-arrow-left me-2"></i>Back</a>
</div>
<div class="card shadow-sm">
    <div class="card-body">
        <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-bold">Product Name *</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $product->name) }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold">Category *</label>
                    <select name="category_id" class="form-select" required>
                        @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ $product->category_id == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold">Price (&#8377;) *</label>
                    <input type="number" name="price" class="form-control" value="{{ old('price', $product->price) }}" step="0.01" min="0" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold">Stock *</label>
                    <input type="number" name="stock" class="form-control" value="{{ old('stock', $product->stock) }}" min="0" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold">Brand</label>
                    <input type="text" name="brand" class="form-control" value="{{ old('brand', $product->brand) }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold">Sizes (comma-separated)</label>
                    <input type="text" name="sizes" class="form-control" value="{{ old('sizes', $product->sizes) }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold">Image URL</label>
                    <input type="text" name="image" class="form-control" value="{{ old('image', $product->image) }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold">Upload New Image</label>
                    <input type="file" name="image_file" class="form-control" accept="image/*">
                    @if($product->image)
                    <div class="mt-2"><img src="{{ $product->image }}" width="80" height="80" style="object-fit:cover;" class="rounded"></div>
                    @endif
                </div>
                <div class="col-md-6 d-flex align-items-end">
                    <div class="form-check">
                        <input type="checkbox" name="featured" value="1" class="form-check-input" id="featured" {{ $product->featured ? 'checked' : '' }}>
                        <label class="form-check-label fw-bold" for="featured">Featured Product</label>
                    </div>
                </div>
                <div class="col-12">
                    <label class="form-label fw-bold">Description</label>
                    <textarea name="description" class="form-control" rows="3">{{ old('description', $product->description) }}</textarea>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary btn-lg"><i class="fas fa-save me-2"></i>Update Product</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
