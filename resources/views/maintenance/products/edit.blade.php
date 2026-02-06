@extends('layouts.app')

@section('content')
<div class="container pt-4">
    <h2><i class="bi bi-pencil-square"></i> Edit Product</h2>

    <form action="{{ route('maintenance.products.update', $product->barcode) }}" method="POST">
        @csrf @method('PUT')

        <div class="mb-3">
            <label>Barcode</label>
            <input type="text" class="form-control" value="{{ $product->barcode }}" readonly>
        </div>

        <div class="mb-3">
            <label>Product Name</label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $product->name) }}" required>
        </div>

        <div class="mb-3">
            <label>Category</label>
            <select name="category_id" class="form-control" required>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Description</label>
            <textarea name="description" class="form-control">{{ old('description', $product->description) }}</textarea>
        </div>

        <div class="mb-3">
            <label>Expiration</label><br>
            <div class="form-check form-check-inline">
                <input type="radio" name="has_expiration" value="1" class="form-check-input" {{ $product->has_expiration ? 'checked' : '' }}>
                <label class="form-check-label">With Expiration</label>
            </div>
            <div class="form-check form-check-inline">
                <input type="radio" name="has_expiration" value="0" class="form-check-input" {{ !$product->has_expiration ? 'checked' : '' }}>
                <label class="form-check-label">No Expiration</label>
            </div>
        </div>

        <button type="submit" class="btn btn-primary">
            <i class="bi bi-check-circle-fill"></i> Update Product
        </button>
        <a href="{{ route('maintenance.products.index') }}" class="btn btn-secondary">
            <i class="bi bi-x-circle-fill"></i> Cancel
        </a>
    </form>
</div>
@endsection