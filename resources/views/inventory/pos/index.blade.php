@extends('layouts.app')

@section('content')
<div class="container-fluid bg-light" style="min-height: 92vh;">
    <div class="row g-0">
        <div class="col-md-8 p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="fw-bold text-primary">
                    <i class="bi bi-cpu shadow-sm p-2 rounded bg-white me-2"></i>Super Cashier
                </h4>
                
                <div class="input-group w-50 shadow-sm">
                    <span class="input-group-text bg-white border-end-0"><i class="bi bi-box-seam"></i></span>
                    <select id="product-selector" class="form-select border-start-0 fw-bold" onchange="addSelectedItem()">
                        <option value="">-- SELECT ITEM (VCUT, BOY BAWANG, ETC.) --</option>
                        @foreach($products as $item)
                            <option value="{{ $item->id }}" 
                                    data-name="{{ $item->product->name }}" 
                                    data-price="{{ $item->selling_price }}"
                                    data-category="{{ $item->product->category->name ?? 'N/A' }}"
                                    data-stock="{{ $item->quantity }}">
                                {{ strtoupper($item->product->name) }} (₱{{ number_format($item->selling_price, 2) }})
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-body p-0" style="height: 55vh; overflow-y: auto;">
                    <table class="table align-middle mb-0 text-center">
                        <thead class="bg-white sticky-top shadow-sm">
                            <tr class="text-muted small text-uppercase">
                                <th class="ps-4 text-start">Items</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th class="text-danger">Discount</th>
                                <th>Subtotal</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody id="cart-items">
                            <tr><td colspan="6" class="text-center py-5 text-muted">No items selected.</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="d-flex justify-content-between mt-4 align-items-center">
                <div class="d-flex gap-2">
                    <button class="btn btn-primary btn-lg px-5 py-3 shadow fw-bold" style="border-radius: 12px;" onclick="processPayment()">
                        CHARGE <span id="btn-total-display">₱0.00</span>
                    </button>
                    <button class="btn btn-outline-danger btn-lg px-4" style="border-radius: 12px;" onclick="clearCart()">
                        <i class="bi bi-trash"></i> Clear
                    </button>
                </div>
                
                <div class="btn-group shadow-sm" style="border-radius: 12px; overflow: hidden;">
                    <input type="radio" class="btn-check" name="pay-method" id="pay-cash" value="Cash" checked>
                    <label class="btn btn-outline-success px-4 py-3 d-flex align-items-center fw-bold" for="pay-cash">
                        <i class="bi bi-cash-stack me-2"></i> CASH
                    </label>

                    <input type="radio" class="btn-check" name="pay-method" id="pay-gcash" value="GCash">
                    <label class="btn btn-outline-info px-4 py-3 d-flex align-items-center fw-bold" for="pay-gcash" onclick="showGcashModal()">
                        <i class="bi bi-qr-code-scan me-2"></i> GCASH
                    </label>
                </div>
            </div>
        </div>

        <div class="col-md-4 bg-white border-start p-4 shadow-sm" style="min-height: 92vh;">
            <div class="d-flex justify-content-between align-items-center mb-4 text-end">
                <div class="w-100">
                    <small class="text-muted">Welcome, {{ Auth::user()->name ?? 'Admin' }}!</small><br>
                    <span class="fw-bold" id="live-clock">{{ date('h:i A') }} | {{ date('m/d/Y') }}</span>
                </div>
            </div>

            <div class="mb-3 d-flex gap-2">
                <button type="button" id="btn-reg" class="btn btn-dark flex-grow-1 fw-bold py-2 shadow-sm" onclick="applyDiscount(0)">REGULAR</button>
                <button type="button" id="btn-pwd" class="btn btn-outline-warning flex-grow-1 fw-bold py-2 shadow-sm" onclick="applyDiscount(20)">PWD/SENIOR</button>
            </div>

            <div class="p-3 rounded-3 mb-4" style="background: #f8f9fa; border: 1px solid #eee;">
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Gross Amount</span>
                    <span id="summary-gross" class="fw-bold">₱0.00</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted text-danger">VAT Exempt/Disc.</span>
                    <span id="summary-discount" class="fw-bold text-danger">- ₱0.00</span>
                </div>
                <hr>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted h5 fw-bold">Payment Due</span>
                    <span class="fw-bold h4 text-primary" id="summary-due">₱0.00</span>
                </div>
                <div class="d-flex justify-content-between mb-2 align-items-center pt-2">
                    <span class="text-muted">Cash Received</span>
                    <input type="number" id="cash-received" class="form-control form-control-lg w-50 text-end fw-bold text-success border-0 bg-white shadow-sm" value="0" oninput="calculateChange()">
                </div>
                <div class="d-flex justify-content-between mt-3">
                    <span class="fw-bold">Change</span>
                    <span class="fw-bold h4 text-info mb-0" id="summary-change">₱0.00</span>
                </div>
            </div>

            <div class="row g-2 text-center mb-4">
                @foreach([1,2,3,'C', 4,5,6,'DEL', 7,8,9,'ENT', 0, '00', '.', '000'] as $key)
                    <div class="col-3">
                        <button class="btn btn-light w-100 py-3 fw-bold shadow-sm border" onclick="handleNumpad('{{ $key }}')">{{ $key }}</button>
                    </div>
                @endforeach
            </div>

            <button class="btn btn-success w-100 py-3 fs-5 fw-bold shadow" style="border-radius: 12px;" onclick="processPayment()">
                COMPLETE SALE
            </button>
        </div>
    </div>
</div>

<div id="receipt-print-area" class="d-none">
    <div style="width: 80mm; font-family: 'Courier New', Courier, monospace; font-size: 12px; padding: 10px; color: black;">
        <div style="text-align: center; margin-bottom: 10px;">
            <h3 style="margin: 0;">SUPER CASHIER</h3>
            <p style="margin: 0;">Pasig City, Philippines</p>
            <p style="margin: 0;">{{ date('m/d/Y h:i A') }}</p>
        </div>
        <p>--------------------------------</p>
        <div id="receipt-items-list"></div>
        <p>--------------------------------</p>
        <div id="receipt-summary-details"></div>
        <p>--------------------------------</p>
        <div style="text-align: center; margin-top: 10px;">
            <p>Thank you for shopping!</p>
            <p style="font-size: 10px;">Cashier: {{ Auth::user()->name ?? 'Admin' }}</p>
        </div>
    </div>
</div>

<div class="modal fade" id="gcashModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content text-center p-4">
            <h5 class="fw-bold text-info">GCASH SCAN TO PAY</h5>
            <div class="py-3">
                <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=GCash-Payment" class="img-fluid border p-3 rounded">
            </div>
            <p>Amount Due: <span class="fw-bold h4 text-primary" id="modal-total-display">₱0.00</span></p>
            <button class="btn btn-info w-100 text-white fw-bold" onclick="confirmGCash()">CONFIRM PAYMENT</button>
        </div>
    </div>
</div>

<style>
    @media print {
        body * { visibility: hidden; }
        #receipt-print-area, #receipt-print-area * { visibility: visible; }
        #receipt-print-area { position: absolute; left: 0; top: 0; width: 80mm; display: block !important; }
    }
</style>

<script>
let cart = [];
let discountPercent = 0;
const vatRate = {{ $vatRate ?? 12 }};

const formatCur = (num) => '₱' + parseFloat(num).toLocaleString('en-US', {minimumFractionDigits: 2});

function addSelectedItem() {
    const sel = document.getElementById('product-selector');
    const opt = sel.options[sel.selectedIndex];
    if(!opt.value) return;

    let item = {
        id: opt.value,
        name: opt.getAttribute('data-name'),
        price: parseFloat(opt.getAttribute('data-price')),
        category: opt.getAttribute('data-category').toLowerCase(),
        stock: parseInt(opt.getAttribute('data-stock')),
        qty: 1
    };

    let found = cart.find(i => i.id === item.id);
    if(found) {
        if(found.qty < item.stock) found.qty++;
        else alert('No more stock!');
    } else {
        cart.push(item);
    }
    sel.selectedIndex = 0;
    renderCart();
}

function applyDiscount(p) {
    discountPercent = p;
    document.getElementById('btn-reg').className = p === 0 ? 'btn btn-dark flex-grow-1 fw-bold py-2' : 'btn btn-outline-dark flex-grow-1 fw-bold py-2';
    document.getElementById('btn-pwd').className = p === 20 ? 'btn btn-warning flex-grow-1 fw-bold py-2' : 'btn btn-outline-warning flex-grow-1 fw-bold py-2';
    renderCart();
}

function renderCart() {
    const tbody = document.getElementById('cart-items');
    tbody.innerHTML = cart.length ? '' : '<tr><td colspan="6" class="text-center py-5 text-muted">No items selected.</td></tr>';
    
    let grossTotal = 0;
    let totalDiscountVal = 0;

    cart.forEach((item, idx) => {
        let sub = item.price * item.qty;
        grossTotal += sub;

        let itemDisc = 0;
        if (discountPercent > 0) {
            let vatEx = sub / (1 + (vatRate/100));
            itemDisc = (sub - vatEx) + (vatEx * (discountPercent/100));
        }
        totalDiscountVal += itemDisc;

        tbody.innerHTML += `
            <tr class="border-bottom">
                <td class="ps-4 py-3 text-start"><b>${item.name.toUpperCase()}</b><br><small>${item.category}</small></td>
                <td>₱${item.price.toFixed(2)}</td>
                <td>
                    <button class="btn btn-sm btn-light border" onclick="updateQty(${idx},-1)">-</button>
                    <span class="mx-2 fw-bold">${item.qty}</span>
                    <button class="btn btn-sm btn-light border" onclick="updateQty(${idx},1)">+</button>
                </td>
                <td class="text-danger fw-bold">- ₱${itemDisc.toFixed(2)}</td>
                <td class="fw-bold text-primary">${formatCur(sub - itemDisc)}</td>
                <td><button class="btn btn-sm text-danger" onclick="removeItem(${idx})"><i class="bi bi-trash"></i></button></td>
            </tr>`;
    });

    updateDisplays(grossTotal, totalDiscountVal);
}

function updateDisplays(gross, discount) {
    const due = gross - discount;
    document.getElementById('summary-gross').innerText = formatCur(gross);
    document.getElementById('summary-discount').innerText = `- ₱${discount.toFixed(2)}`;
    document.getElementById('summary-due').innerText = formatCur(due);
    document.getElementById('btn-total-display').innerText = formatCur(due);
    calculateChange();
}

function printReceipt() {
    const list = document.getElementById('receipt-items-list');
    const summ = document.getElementById('receipt-summary-details');
    list.innerHTML = '';
    cart.forEach(i => {
        list.innerHTML += `<div style="display:flex;justify-content:space-between;"><span>${i.qty}x ${i.name}</span><span>${(i.price * i.qty).toFixed(2)}</span></div>`;
    });
    summ.innerHTML = `
        <div style="display:flex;justify-content:space-between;"><span>Gross:</span><span>${document.getElementById('summary-gross').innerText}</span></div>
        <div style="display:flex;justify-content:space-between;"><span>Disc:</span><span>${document.getElementById('summary-discount').innerText}</span></div>
        <div style="display:flex;justify-content:space-between;font-weight:bold;"><span>DUE:</span><span>${document.getElementById('summary-due').innerText}</span></div>
        <div style="display:flex;justify-content:space-between;margin-top:5px;"><span>Cash:</span><span>₱${parseFloat(document.getElementById('cash-received').value).toFixed(2)}</span></div>
        <div style="display:flex;justify-content:space-between;"><span>Change:</span><span>${document.getElementById('summary-change').innerText}</span></div>`;
    window.print();
}

function showGcashModal() {
    document.getElementById('modal-total-display').innerText = document.getElementById('summary-due').innerText;
    new bootstrap.Modal(document.getElementById('gcashModal')).show();
}

function confirmGCash() {
    bootstrap.Modal.getInstance(document.getElementById('gcashModal')).hide();
    alert('GCash Verified!');
}

function handleNumpad(key) {
    const inp = document.getElementById('cash-received');
    if(key === 'C') inp.value = '0';
    else if(key === 'DEL') inp.value = inp.value.slice(0,-1) || '0';
    else if(key === 'ENT') processPayment();
    else inp.value = inp.value === '0' ? key : inp.value + key;
    calculateChange();
}

function calculateChange() {
    let due = parseFloat(document.getElementById('summary-due').innerText.replace(/[₱,]/g, '')) || 0;
    let rec = parseFloat(document.getElementById('cash-received').value) || 0;
    document.getElementById('summary-change').innerText = formatCur(rec - due);
}

function updateQty(idx, c) {
    if(cart[idx].qty + c > 0 && cart[idx].qty + c <= cart[idx].stock) {
        cart[idx].qty += c;
        renderCart();
    }
}

function removeItem(idx) { cart.splice(idx,1); renderCart(); }
function clearCart() { if(confirm('Clear?')) { cart = []; renderCart(); } }

function processPayment() {
    if(!cart.length) return alert('No items!');
    if(confirm('Print Receipt and Complete Sale?')) {
        printReceipt();
        setTimeout(() => location.reload(), 2000);
    }
}
</script>
@endsection