@extends('layouts.app')

@section('content')
<div class="container pt-4">
    <h2><i class="bi bi-plus-circle"></i> Add Supplier</h2>

    <form action="{{ route('maintenance.suppliers.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Supplier Name</label>
            <input type="text" name="name" class="form-control" placeholder="Enter supplier name" required>
        </div>
        <div class="mb-3">
            <label>Address</label>
            <input type="text" name="address" class="form-control" placeholder="Enter address" required>
        </div>
        <div class="mb-3">
            <label>Contact No.</label>
            <input type="text" name="contact_no" class="form-control" placeholder="Enter contact number" required>
        </div>
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" placeholder="Enter email" required>
        </div>

        <button type="submit" class="btn btn-success">
            <i class="bi bi-save-fill"></i> Save Supplier
        </button>
        <a href="{{ route('maintenance.suppliers.index') }}" class="btn btn-secondary">
            <i class="bi bi-x-circle-fill"></i> Cancel
        </a>
    </form>
</div>
@endsection