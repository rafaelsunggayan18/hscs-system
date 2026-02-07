@extends('layouts.app')

@section('content')
<div class="container pt-4">
    <h2><i class="bi bi-boxes"></i> Inventory Records</h2>

    @if(session('success'))
        <div class="alert alert-success mt-2">{{ session('success') }}</div>
    @endif
    
    @if(session('error'))
        <div class="alert alert-danger mt-2">{{ session('error') }}</div>
    @endif

    <div class="card mb-4 mt-3">
        <div class="card-body">
            <form action="{{ route('inventory.index') }}" method="GET" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label small fw-bold">Search Product</label>
                    <input type="text" name="search" class="form-control" 
                           placeholder="Name or Barcode..." value="{{ request('search') }}">
                </div>

                <div class="col-md-3">
                    <label class="form-label small fw-bold">Category</label>
                    <select name="category_id" class="form-select">
                        <option value="">-- All Categories --</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label small fw-bold">Expiration Status</label>
                    <select name="expiry_filter" class="form-select">
                        <option value="">-- All Status --</option>
                        <option value="upcoming" {{ request('expiry_filter') == 'upcoming' ? 'selected' : '' }}>Upcoming (Next 30 Days)</option>
                        <option value="expired" {{ request('expiry_filter') == 'expired' ? 'selected' : '' }}>Expired</option>
                    </select>
                </div>

                <div class="col-md-3 d-flex align-items-end gap-2">
                    <button type="submit" class="btn btn-primary flex-grow-1">Apply Filters</button>
                    <a href="{{ route('inventory.index') }}" class="btn btn-outline-secondary">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <div class="d-flex justify-content-start mb-3">
        <a href="{{ route('inventory.create') }}" class="btn btn-success">
            <i class="bi bi-plus-circle"></i> Add Inventory
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover table-bordered shadow-sm">
            <thead class="table-dark">
                <tr>
                    <th class="text-center">ID</th>
                    <th>Supplier</th>
                    <th>Date Added</th>
                    <th>Barcode</th>
                    <th>Product</th>
                    <th>Category</th>
                    <th>Expiry Date</th>
                    <th class="text-center">Cost</th>
                    <th class="text-center">Selling</th>
                    <th class="text-center">Qty</th>
                    {{-- Tinanggal ang Actions Header dito --}}
                </tr>
            </thead>
            <tbody>
                @forelse($inventories as $inventory)
                <tr @if($inventory->expiry_date && $inventory->expiry_date < now()) class="table-danger" @endif>
                    <td class="text-center">{{ $inventory->id }}</td>
                    <td>{{ $inventory->supplier->name }}</td>
                    <td>{{ $inventory->date_added }}</td>
                    <td>{{ $inventory->barcode }}</td>
                    <td>{{ $inventory->product->name }}</td>
                    <td>{{ $inventory->category->name }}</td>
                    <td>
                        @if($inventory->expiry_date)
                            @if($inventory->expiry_date < now())
                                <span class="badge bg-danger">Expired</span> {{ $inventory->expiry_date }}
                            @else
                                {{ $inventory->expiry_date }}
                            @endif
                        @else
                            <span class="badge bg-secondary">N/A</span>
                        @endif
                    </td>
                    <td class="text-center">{{ number_format($inventory->cost_price, 2) }}</td>
                    <td class="text-center">{{ number_format($inventory->selling_price, 2) }}</td>
                    <td class="text-center fw-bold">{{ $inventory->quantity }}</td>
                    {{-- Tinanggal ang Actions Button Cell dito --}}
                </tr>
                @empty
                <tr>
                    {{-- Inadjust ang colspan sa 10 para sakto ang alignment --}}
                    <td colspan="10" class="text-center">No inventory records found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $inventories->links() }}
    </div>
</div>
@endsection