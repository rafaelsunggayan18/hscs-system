@extends('layouts.app')

@section('content')
<div class="container pt-4">
    <h2><i class="bi bi-boxes"></i> Inventory Records</h2>

    @if(session('success'))
        <div class="alert alert-success mt-2">{{ session('success') }}</div>
    @endif

    <div class="d-flex justify-content-between mb-3">
        <a href="{{ route('inventory.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Add Inventory
        </a>

        <!-- Search Bar -->
        <form action="{{ route('inventory.index') }}" method="GET" class="d-flex">
            <input type="text" name="search" class="form-control me-2"
                   placeholder="Search product..." value="{{ request('search') }}">
            <button type="submit" class="btn btn-outline-secondary">
                <i class="bi bi-search"></i> Search
            </button>
        </form>
    </div>

    <table class="table table-hover table-bordered">
        <thead class="table-dark">
            <tr>
                <th style="width: 60px;" class="text-center">ID</th>
                <th>Supplier</th>
                <th>Date Added</th>
                <th>Barcode</th>
                <th>Product</th>
                <th>Category</th>
                <th>Description</th>
                <th>Expiry Date</th>
                <th class="text-center">Cost Price</th>
                <th class="text-center">Selling Price</th>
                <th class="text-center">Quantity</th>
            </tr>
        </thead>
        <tbody>
            @forelse($inventories as $inventory)
            <tr>
                <td class="text-center">{{ $inventory->id }}</td>
                <td>{{ $inventory->supplier->name }}</td>
                <td>{{ $inventory->date_added }}</td>
                <td>{{ $inventory->barcode }}</td>
                <td>{{ $inventory->product->name }}</td>
                <td>{{ $inventory->category->name }}</td>
                <td>{{ $inventory->description }}</td>
                <td>
                    @if($inventory->expiry_date)
                        {{ $inventory->expiry_date }}
                    @else
                        <span class="badge bg-secondary">N/A</span>
                    @endif
                </td>
                <td class="text-center">{{ number_format($inventory->cost_price, 2) }}</td>
                <td class="text-center">{{ number_format($inventory->selling_price, 2) }}</td>
                <td class="text-center">{{ $inventory->quantity }}</td>
            </tr>
            @empty
            <tr><td colspan="11" class="text-center">No inventory records found.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{ $inventories->links() }}
</div>
@endsection