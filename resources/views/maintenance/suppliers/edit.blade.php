@extends('layouts.app')

@section('content')
<div class="container pt-4">
    <h2><i class="bi bi-pencil-square"></i> Edit Supplier</h2>

    <form action="{{ route('maintenance.suppliers.update', $supplier->id) }}" method="POST">
        @csrf @method('PUT')
        <div class="mb-3">
            <label>Supplier Name</label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $supplier->name) }}" required>
        </div>
        <div class="mb-3">
            <label>Address</label>
            <input type="text" name="address" class="form-control" value="{{ old('address', $supplier->address) }}" required>
        </div>
        <div class="mb-3">
            <label>Contact No.</label>
            <input type="text" name="contact_no" class="form-control" value="{{ old('contact_no', $supplier->contact_no) }}" required>
        </div>
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" value="{{ old('email', $supplier->email) }}" required>
        </div>

        <button type="submit" class="btn btn-primary">
            <i class="bi bi-check-circle-fill"></i> Update Supplier
        </button>
        <a href="{{ route('maintenance.suppliers.index') }}" class="btn btn-secondary">
            <i class="bi bi-x-circle-fill"></i> Cancel
        </a>
    </form>
</div>
@endsection