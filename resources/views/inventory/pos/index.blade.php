@extends('layouts.app')

@section('content')
<div class="container pt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-cart4"></i> Point of Sale (POS)</h2>
        <h4 id="clock">{{ date('h:i A') }}</h4>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-primary text-white fw-bold d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-box-seam"></i> Available Products</span>
                    <span class="badge bg-light text-primary">VAT ({{ number_format($vatRate, 2) }}%) Inclusive</span>
                </div>
                <div class="card-body bg-light" style="height: 600px; overflow-y: auto;">
                    <div class="row">
                        @forelse($products as $item)
                        <div class="col-md-4 mb-3">
                            <div class="card h-100 border-0 shadow-sm text-center product-card">
                                <div class="card-body">
                                    <h6 class="fw-bold mb-1 text-dark">{{ $item->product->name }}</h6>
                                    <span class="badge bg-secondary mb-2">{{ $item->product->category->name ?? 'N/A' }}</span>
                                    <p class="text-primary fw-bold mb-1" style="font-size: 1.1rem;">₱{{ number_format($item->selling_price, 2) }}</p>
                                    <small class="text-muted d-block mb-2">Available: {{ $item->quantity }}</small>
                                </div>
                                <div class="card-footer p-0 border-0">
                                    <button class="btn btn-primary w-100 rounded-0 py-2 fw-bold" 
                                        onclick="addToCart({{ $item->id }}, '{{ $item->product->name }}', {{ $item->selling_price }}, '{{ $item->product->category->name ?? '' }}', {{ $item->quantity }})">
                                        <i class="bi bi-plus-lg"></i> ADD TO CART
                                    </button>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="col-12 text-center py-5">
                            <i class="bi bi-inbox text-muted" style="font-size: 3rem;"></i>
                            <p class="text-muted mt-2">Walang stocks sa inventory.</p>
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-dark text-white fw-bold">
                    <i class="bi bi-receipt"></i> Current Order
                </div>
                <div class="card-body p-0" style="min-height: 300px; max-height: 400px; overflow-y: auto;">
                    <table class="table table-hover mb-0">
                        <thead class="table-light sticky-top">
                            <tr class="small text-uppercase">
                                <th class="ps-3">Item</th>
                                <th class="text-center">Qty</th>
                                <th class="text-end pe-3">Subtotal</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody id="cart-items">
                            <tr><td colspan="4" class="text-center py-5 text-muted">Empty Cart</td></tr>
                        </tbody>
                    </table>
                </div>

                <div class="p-3 bg-light border-top">
                    <div class="mb-3">
                        <label class="small fw-bold text-uppercase text-muted mb-1">Customer Type:</label>
                        <select class="form-select fw-bold" id="discount-type" onchange="renderCart()">
                            <option value="0" data-rate="0">REGULAR (NO DISCOUNT)</option>
                            @foreach($discounts as $d)
                                <option value="{{ $d->id }}" data-rate="{{ $d->rate }}">
                                    {{ strtoupper($d->name) }} ({{ $d->rate }}%)
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="text-muted">Gross Amount:</span>
                        <span id="gross-display" class="fw-bold">₱0.00</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center text-danger mb-2">
                        <span class="small" id="tax-label">VAT Exemption:</span>
                        <span id="discount-display" class="fw-bold">- ₱0.00</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="fw-bold mb-0">TOTAL:</h5>
                        <h4 class="fw-bold text-success mb-0" id="total-amount">₱0.00</h4>
                    </div>
                </div>

                <div class="card-footer bg-white border-0 pb-3">
                    <button class="btn btn-success w-100 py-3 fw-bold shadow-sm" onclick="processPayment()">
                        <i class="bi bi-check2-all me-1"></i> CONFIRM PAYMENT
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .product-card { transition: all 0.2s; border: 1px solid #eee !important; }
    .product-card:hover { transform: translateY(-5px); box-shadow: 0 .5rem 1rem rgba(0,0,0,.15)!important; border-color: #0d6efd !important; }
    #cart-items small { font-size: 0.75rem; }
</style>

<script>
    let cart = [];
    // Kinukuha ang VAT rate galing sa Controller
    const systemVatRate = {{ $vatRate }}; 

    function addToCart(id, name, price, category, stock) {
        let existingItem = cart.find(item => item.id === id);
        if (existingItem) {
            if (existingItem.qty < stock) {
                existingItem.qty++;
            } else {
                alert('Pasensya na, ' + stock + ' lang ang available na stock.');
            }
        } else {
            cart.push({
                id: id,
                name: name,
                price: price,
                category: category.toLowerCase(),
                qty: 1
            });
        }
        renderCart();
    }

    function removeItem(id) {
        cart = cart.filter(item => item.id !== id);
        renderCart();
    }

    function renderCart() {
        const cartTable = document.getElementById('cart-items');
        const grossDisplay = document.getElementById('gross-display');
        const discountDisplay = document.getElementById('discount-display');
        const totalDisplay = document.getElementById('total-amount');
        
        // Dynamic detection ng napiling discount
        const discountSelect = document.getElementById('discount-type');
        const selectedOption = discountSelect.options[discountSelect.selectedIndex];
        const discountPercent = parseFloat(selectedOption.getAttribute('data-rate'));

        cartTable.innerHTML = '';
        let grossTotal = 0;
        let totalVatExemption = 0;

        if (cart.length === 0) {
            cartTable.innerHTML = '<tr><td colspan="4" class="text-center py-5 text-muted">Empty Cart</td></tr>';
            grossDisplay.innerText = '₱0.00';
            discountDisplay.innerText = '- ₱0.00';
            totalDisplay.innerText = '₱0.00';
            return;
        }

        cart.forEach(item => {
            let itemTotal = item.price * item.qty;
            grossTotal += itemTotal;

            // Logic para sa VAT Exemption base sa maintenance rate
            if (discountPercent > 0) {
                const excluded = ['junk food', 'junkfood', 'alcohol', 'liquor', 'beer', 'wine'];
                const isSpecial = selectedOption.text.includes('SENIOR') || selectedOption.text.includes('PWD');
                
                // Exempt lang kung HINDI junk food/alcohol (para sa Senior)
                if (!(isSpecial && excluded.includes(item.category))) {
                    let divisor = 1 + (systemVatRate / 100);
                    let vatValue = (itemTotal / divisor) * (systemVatRate / 100);
                    totalVatExemption += vatValue;
                }
            }

            cartTable.innerHTML += `
                <tr class="align-middle">
                    <td class="ps-3 py-2">
                        <div class="fw-bold text-dark">${item.name}</div>
                        <small class="text-muted">@ ₱${item.price.toFixed(2)}</small>
                    </td>
                    <td class="text-center fw-bold">${item.qty}</td>
                    <td class="text-end pe-3 fw-bold">₱${itemTotal.toFixed(2)}</td>
                    <td class="text-center">
                        <button class="btn btn-sm text-danger" onclick="removeItem(${item.id})">
                            <i class="bi bi-x-circle-fill"></i>
                        </button>
                    </td>
                </tr>
            `;
        });

        let finalTotal = grossTotal - totalVatExemption;

        grossDisplay.innerText = `₱${grossTotal.toLocaleString('en-US', {minimumFractionDigits: 2})}`;
        discountDisplay.innerText = `- ₱${totalVatExemption.toLocaleString('en-US', {minimumFractionDigits: 2})}`;
        totalDisplay.innerText = `₱${finalTotal.toLocaleString('en-US', {minimumFractionDigits: 2})}`;
    }

    function processPayment() {
        if (cart.length === 0) {
            alert('Pumili muna ng items bago mag-payment.');
            return;
        }
        
        const amount = document.getElementById('total-amount').innerText;
        if(confirm('TOTAL TO PAY: ' + amount + '\n\nIpagpatuloy ang bayad?')) {
            alert('Transaction Successful!');
            // Ang susunod nating gagawin ay ang pag-update ng database stocks via AJAX.
        }
    }
</script>
@endsection