@extends('layouts.app')

@section('content')
<div class="container pt-4">
    <h2><i class="bi bi-truck"></i> Supplier Maintenance</h2>

    @if(session('success'))
        <div class="alert alert-success mt-2">{{ session('success') }}</div>
    @endif

    <a href="{{ route('maintenance.suppliers.create') }}" class="btn btn-primary mb-3">
        <i class="bi bi-plus-circle"></i> Add Supplier
    </a>

    <table class="table table-hover table-bordered">
        <thead class="table-dark">
            <tr>
                <th style="width: 60px;" class="text-center">ID</th>
                <th class="text-center">Name</th>
                <th>Address</th>
                <th style="width: 140px;" class="text-center">Contact No.</th>
                <th>Email</th>
                <th style="width: 220px;" class="text-center">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($suppliers as $supplier)
            <tr>
                <td class="text-center">{{ $supplier->id }}</td>
                <td class="text-center">
                    <span class="badge bg-info text-dark px-3 py-2">{{ $supplier->name }}</span>
                </td>
                <td>{{ $supplier->address }}</td>
                <td class="text-center">{{ $supplier->contact_no }}</td>
                <td>{{ $supplier->email }}</td>
                <td class="text-center">
                    <a href="{{ route('maintenance.suppliers.edit', $supplier->id) }}" class="btn btn-sm btn-warning">
                        <i class="bi bi-pencil-square"></i> Edit
                    </a>
                    <form action="{{ route('maintenance.suppliers.destroy', $supplier->id) }}" method="POST" style="display:inline;">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger" onclick="return confirm('Delete supplier?')">
                            <i class="bi bi-trash-fill"></i> Delete
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" class="text-center">No suppliers found.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{ $suppliers->links() }}
</div>
@endsection