@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <!-- Dashboard Header -->
<div class="d-flex justify-content-between align-items-center mb-4 p-3 bg-white shadow-sm rounded mt-5">
    <div>
        <h1 class="fw-bold text-primary mb-0">Dashboard</h1>
        <small class="text-muted">Overview of your system activity</small>
    </div>
    <div>
        <a href="{{ route('inventory.index') }}" class="btn btn-sm btn-outline-primary">
            <i class="bi bi-box-seam"></i> Go to Inventory
        </a>
    </div>
</div>

    <!-- Stats Row -->
    <div class="row g-4">
        <!-- Products Card -->
        <div class="col-md-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="me-3 text-primary">
                        <i class="bi bi-box-seam" style="font-size: 2rem;"></i>
                    </div>
                    <div>
                        <h6 class="card-subtitle mb-1 text-muted">Total Products</h6>
                        <h4 class="fw-bold">123</h4>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sales Card -->
        <div class="col-md-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="me-3 text-success">
                        <i class="bi bi-cash-stack" style="font-size: 2rem;"></i>
                    </div>
                    <div>
                        <h6 class="card-subtitle mb-1 text-muted">Total Sales</h6>
                        <h4 class="fw-bold">₱45,000</h4>
                    </div>
                </div>
            </div>
        </div>

        <!-- Low Stock Card -->
        <div class="col-md-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="me-3 text-warning">
                        <i class="bi bi-exclamation-triangle" style="font-size: 2rem;"></i>
                    </div>
                    <div>
                        <h6 class="card-subtitle mb-1 text-muted">Low Stock Items</h6>
                        <h4 class="fw-bold">8</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="row mt-5">
        <div class="col-md-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-primary text-white fw-bold">
                    Recent Activity
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">Product <strong>ABC</strong> was added to inventory.</li>
                        <li class="list-group-item">Sale recorded: ₱1,500 by Staff.</li>
                        <li class="list-group-item">Supplier <strong>XYZ</strong> updated contact details.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection