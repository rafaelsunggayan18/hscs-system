@extends('layouts.app')

@section('content')
<div class="container pt-4">
    <h2><i class="bi bi-plus-circle"></i> Add Product</h2>

    <form action="{{ route('maintenance.products.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Product Name</label>
            <input type="text" name="name" class="form-control" placeholder="Enter product name" required>
        </div>

        <div class="mb-3">
            <label>Category</label>
            <select name="category_id" class="form-control" required>
                <option value="">-- Select Category --</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Description</label>
            <textarea name="description" class="form-control" placeholder="Enter description"></textarea>
        </div>

        <div class="mb-3">
            <label>Expiration</label><br>
            <div class="form-check form-check-inline">
                <input type="radio" name="has_expiration" value="1" class="form-check-input" required>
                <label class="form-check-label">With Expiration</label>
            </div>
            <div class="form-check form-check-inline">
                <input type="radio" name="has_expiration" value="0" class="form-check-input" required>
                <label class="form-check-label">No Expiration</label>
            </div>
        </div>

        <button type="submit" class="btn btn-success">
            <i class="bi bi-save-fill"></i> Save Product
        </button>
        <a href="{{ route('maintenance.products.index') }}" class="btn btn-secondary">
            <i class="bi bi-x-circle-fill"></i> Cancel
        </a>
    </form>
</div>
@endsection