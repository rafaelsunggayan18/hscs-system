@extends('layouts.app')

@section('content')
<div class="container pt-4">
    <h2><i class="bi bi-plus-circle"></i> Add Inventory</h2>

    <form action="{{ route('inventory.store') }}" method="POST">
        @csrf

        <!-- Supplier -->
        <div class="mb-3">
            <label>Supplier</label>
            <select name="supplier_id" class="form-control" required>
                <option value="">-- Select Supplier --</option>
                @foreach($suppliers as $supplier)
                    <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                @endforeach
            </select>
        </div>

        <!-- Date Added -->
        <div class="mb-3">
            <label>Date Added</label>
            <input type="text" class="form-control" value="{{ now()->toDateString() }}" readonly>
        </div>

        <!-- Product -->
        <div class="mb-3">
            <label>Product Name</label>
            <select name="product_barcode" class="form-control" id="productSelect" required>
                <option value="">-- Select Product --</option>
                @foreach($products as $product)
                    <option value="{{ $product->barcode }}"
                            data-barcode="{{ $product->barcode }}"
                            data-category="{{ $product->category->name }}"
                            data-description="{{ $product->description }}"
                            data-expiration="{{ $product->has_expiration }}">
                        {{ $product->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Barcode (auto load, frozen) -->
        <div class="mb-3">
            <label>Barcode</label>
            <input type="text" id="barcodeField" class="form-control" readonly>
        </div>

        <!-- Category (auto load, frozen) -->
        <div class="mb-3">
            <label>Category</label>
            <input type="text" id="categoryField" class="form-control" readonly>
        </div>

        <!-- Description (auto load, frozen) -->
        <div class="mb-3">
            <label>Description</label>
            <textarea id="descriptionField" class="form-control" readonly></textarea>
        </div>

        <!-- Expiry Date -->
        <div class="mb-3">
            <label>Expiry Date</label>
            <input type="date" name="expiry_date" id="expiryField" class="form-control">
        </div>

        <!-- Cost Price -->
        <div class="mb-3">
            <label>Cost Price</label>
            <input type="number" step="0.01" name="cost_price" class="form-control" required>
        </div>

        <!-- Selling Price -->
        <div class="mb-3">
            <label>Selling Price</label>
            <input type="number" step="0.01" name="selling_price" class="form-control" required>
        </div>

        <!-- Quantity -->
        <div class="mb-3">
            <label>Quantity</label>
            <input type="number" name="quantity" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-success">
            <i class="bi bi-save-fill"></i> Save Inventory
        </button>
        <a href="{{ route('inventory.index') }}" class="btn btn-secondary">
            <i class="bi bi-x-circle-fill"></i> Cancel
        </a>
    </form>
</div>

<script>
    document.getElementById('productSelect').addEventListener('change', function() {
        const selected = this.options[this.selectedIndex];
        document.getElementById('barcodeField').value = selected.dataset.barcode;
        document.getElementById('categoryField').value = selected.dataset.category;
        document.getElementById('descriptionField').value = selected.dataset.description;

        // Expiry date field toggle
        if (selected.dataset.expiration == 1) {
            document.getElementById('expiryField').removeAttribute('readonly');
        } else {
            document.getElementById('expiryField').value = '';
            document.getElementById('expiryField').setAttribute('readonly', true);
        }
    });
</script>
@endsection