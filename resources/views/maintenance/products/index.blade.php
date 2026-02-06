@extends('layouts.app')

@section('content')
<div class="container pt-4">
    <h2><i class="bi bi-box-seam"></i> Product Maintenance</h2>

    @if(session('success'))
        <div class="alert alert-success mt-2">{{ session('success') }}</div>
    @endif

    <a href="{{ route('maintenance.products.create') }}" class="btn btn-primary mb-3">
        <i class="bi bi-plus-circle"></i> Add Product
    </a>

    <table class="table table-hover table-bordered">
        <thead class="table-dark">
            <tr>
                <th style="width: 160px;" class="text-center">Barcode</th> <!-- widened -->
                <th class="text-center">Name</th>
                <th class="text-center">Category</th>
                <th>Description</th>
                <th style="width: 140px;" class="text-center">Expiration</th>
                <th style="width: 200px;" class="text-center">Actions</th> <!-- narrowed to fit buttons -->
            </tr>
        </thead>
        <tbody>
            @forelse($products as $product)
            <tr>
                <td class="text-center">{{ $product->barcode }}</td>
                <td class="text-center">
                    <span class="badge bg-info text-dark px-3 py-2">{{ $product->name }}</span>
                </td>
                <td class="text-center">{{ $product->category->name }}</td>
                <td>{{ $product->description }}</td>
                <td class="text-center">
                    @if($product->has_expiration)
                        <span class="badge bg-danger">With Expiration</span>
                    @else
                        <span class="badge bg-success">No Expiration</span>
                    @endif
                </td>
                <td class="text-center">
                    <a href="{{ route('maintenance.products.edit', $product->barcode) }}" class="btn btn-sm btn-warning">
                        <i class="bi bi-pencil-square"></i> Edit
                    </a>
                    <form action="{{ route('maintenance.products.destroy', $product->barcode) }}" method="POST" style="display:inline;">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger" onclick="return confirm('Delete product?')">
                            <i class="bi bi-trash-fill"></i> Delete
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" class="text-center">No products found.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{ $products->links() }}
</div>
@endsection