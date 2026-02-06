@extends('layouts.app')

@section('content')
<div class="container pt-4">
    <h2><i class="bi bi-percent"></i> Discount & VAT Maintenance</h2>

    @if(session('success'))
        <div class="alert alert-success mt-2">{{ session('success') }}</div>
    @endif

    <!-- VAT Section -->
    <div class="card mb-4">
        <div class="card-header bg-info text-dark">
            <strong>VAT Rate</strong>
        </div>
        <div class="card-body">
            <form action="{{ route('maintenance.discount.vat.updateVat') }}" method="POST">
                @csrf @method('PUT')
                <div class="mb-3">
                    <label>VAT (%)</label>
                    <input type="number" step="0.01" name="rate" class="form-control" 
                           value="{{ old('rate', $vat->rate) }}" required>
                </div>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-circle-fill"></i> Update VAT
                </button>
            </form>
        </div>
    </div>

    <!-- Discounts Section -->
    <div class="card">
        <div class="card-header bg-success text-white">
            <strong>Discounts</strong>
        </div>
        <div class="card-body">
            <form action="{{ route('maintenance.discount.vat.storeDiscount') }}" method="POST" class="mb-3">
                @csrf
                <div class="row g-2">
                    <div class="col-md-5">
                        <input type="text" name="name" class="form-control" placeholder="Discount name" required>
                    </div>
                    <div class="col-md-3">
                        <input type="number" step="0.01" name="rate" class="form-control" placeholder="Rate (%)" required>
                    </div>
                    <div class="col-md-4">
                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-save-fill"></i> Add Discount
                        </button>
                    </div>
                </div>
            </form>

            <table class="table table-hover table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th style="width: 60px;" class="text-center">ID</th>
                        <th>Name</th>
                        <th style="width: 120px;" class="text-center">Rate (%)</th>
                        <th style="width: 220px;" class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($discounts as $discount)
                    <tr>
                        <td class="text-center">{{ $discount->id }}</td>
                        <td>{{ $discount->name }}</td>
                        <td class="text-center">{{ $discount->rate }}</td>
                        <td class="text-center">
                            <!-- Inline edit form -->
                            <form action="{{ route('maintenance.discount.vat.updateDiscount', $discount->id) }}" method="POST" style="display:inline;">
                                @csrf @method('PUT')
                                <input type="text" name="name" value="{{ $discount->name }}" class="form-control d-inline-block w-auto" required>
                                <input type="number" step="0.01" name="rate" value="{{ $discount->rate }}" class="form-control d-inline-block w-auto" required>
                                <button class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil-square"></i> Update
                                </button>
                            </form>
                            <form action="{{ route('maintenance.discount.vat.destroyDiscount', $discount->id) }}" method="POST" style="display:inline;">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger" onclick="return confirm('Delete discount?')">
                                    <i class="bi bi-trash-fill"></i> Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="text-center">No discounts found.</td></tr>
                    @endforelse
                </tbody>
            </table>

            {{ $discounts->links() }}
        </div>
    </div>
</div>
@endsection