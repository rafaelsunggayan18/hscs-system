<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HSCS POS - Real-time Categories</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { background-color: #f8f9fa; font-family: 'Segoe UI', sans-serif; overflow: hidden; }
        .pos-header { background: #fff; padding: 10px 20px; border-bottom: 1px solid #ddd; display: flex; justify-content: space-between; align-items: center; }
        .wrapper { display: grid; grid-template-columns: 1fr 380px; height: calc(100vh - 62px); position: relative; }
        .main-panel { padding: 20px; background: #fff; display: flex; flex-direction: column; gap: 15px; }
        .side-panel { padding: 20px; background: #fff; border-left: 1px solid #eee; overflow-y: auto; }
        
        /* CATEGORY TABS STYLE */
        .category-nav { display: flex; gap: 10px; overflow-x: auto; padding-bottom: 10px; border-bottom: 2px solid #f1f1f1; }
        .cat-btn { 
            padding: 8px 20px; border-radius: 30px; border: 1px solid #ddd; 
            background: #fff; font-weight: bold; cursor: pointer; transition: 0.3s;
            white-space: nowrap; font-size: 0.9rem;
        }
        .cat-btn.active { background: #0d6efd; color: white; border-color: #0d6efd; box-shadow: 0 4px 10px rgba(13,110,253,0.3); }

        /* RESTORED COMPLETE SALE BUTTON DESIGN */
        .btn-complete {
            background: #198754; 
            color: white;
            width: 100%;
            padding: 15px;
            border: none;
            border-radius: 8px;
            font-weight: bold;
            font-size: 1.2rem;
            transition: 0.3s;
            margin-top: 10px;
        }
        .btn-complete:hover { background: #157347; box-shadow: 0 4px 12px rgba(0,0,0,0.15); }

        #receipt-overlay {
            display: none; position: absolute; top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0,0,0,0.5); z-index: 1000; justify-content: center; align-items: center;
        }
        .receipt-card { background: white; width: 350px; padding: 20px; border-radius: 10px; font-family: 'Courier New', monospace; }
        .qty-btn { padding: 2px 10px; font-weight: bold; border: 1px solid #ddd; background: #f8f9fa; border-radius: 4px; }
    </style>
</head>
<body>

<div class="pos-header">
    <div class="d-flex align-items-center">
        <a href="{{ route('dashboard') }}" class="btn btn-primary fw-bold me-3">Back to Dashboard</a>
        <h5 class="fw-bold text-primary mb-0">HSCS SYSTEM</h5>
    </div>
    <div class="text-muted fw-bold small">01:16 PM | 02/09/2026</div>
</div>

<div class="wrapper">
    <div id="receipt-overlay">
        <div class="receipt-card">
            <div id="receipt-content"></div>
            <button class="btn btn-primary w-100 mt-3 fw-bold" onclick="closeReceipt()">DONE / NEW SALE</button>
        </div>
    </div>

    <div class="main-panel">
        <div class="category-nav" id="category-nav">
            <button class="cat-btn active" onclick="filterByCategory('all', this)">ALL ITEMS</button>
            @foreach($categories as $category)
                <button class="cat-btn" onclick="filterByCategory('{{ $category->id }}', this)">
                    {{ strtoupper($category->name) }}
                </button>
            @endforeach
        </div>

        <div class="input-group border border-primary rounded p-1">
            <span class="input-group-text bg-white border-0"><i class="bi bi-search text-primary"></i></span>
            <select id="item-selector" class="form-select border-0 fw-bold" onchange="addItemToCart()">
                <option value="">-- SELECT ITEM (VCUT, BOY BAWANG, ETC.) --</option>
                @foreach($products as $product)
                    <option value="{{ $product->id }}" 
                            data-category="{{ $product->product->category_id }}" 
                            data-name="{{ $product->product->name }}" 
                            data-price="{{ $product->selling_price }}">
                        {{ strtoupper($product->product->name) }} - ₱{{ number_format($product->selling_price, 2) }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="table-responsive flex-grow-1">
            <table class="table text-center align-middle">
                <thead>
                    <tr><th class="text-start">PRODUCT</th><th>QTY</th><th class="text-danger">DISCOUNT</th><th class="text-end">SUBTOTAL</th></tr>
                </thead>
                <tbody id="cart-table-body">
                    <tr id="empty-msg"><td colspan="4" class="py-5 text-muted">No items selected.</td></tr>
                </tbody>
            </table>
        </div>

        <div class="d-flex gap-2 mt-3 pt-3 border-top">
            <button class="btn btn-outline-danger px-4 fw-bold" onclick="clearCart()">Clear</button>
            <div class="ms-auto d-flex gap-2">
                <button id="pay-cash" class="btn btn-success px-5 fw-bold" onclick="setPaymentMethod('CASH')">CASH</button>
                <button id="pay-gcash" class="btn btn-outline-info px-5 fw-bold" onclick="setPaymentMethod('GCASH')">GCASH</button>
            </div>
        </div>
    </div>

    <div class="side-panel">
        <div class="mb-4">
            <label class="small fw-bold text-muted">DISCOUNT TYPE</label>
            <select id="discount-selector" class="form-select fw-bold border-2" onchange="updateDiscount()">
                <option value="0">REGULAR (NO DISCOUNT)</option>
                @foreach($discounts as $disc)
                    <option value="{{ $disc->rate }}">{{ strtoupper($disc->name) }} ({{ $disc->rate }}%)</option>
                @endforeach
            </select>
        </div>

        <div class="bg-light p-3 rounded border mb-4">
            <div class="d-flex justify-content-between mb-2"><span>Gross</span><span id="gross-total" class="fw-bold">₱0.00</span></div>
            <div class="d-flex justify-content-between mb-4 text-danger"><span>VAT/Disc.</span><span id="vat-disc" class="fw-bold">- ₱0.00</span></div>
            <div class="d-flex justify-content-between align-items-end mb-3">
                <span class="h5 fw-bold text-primary">TOTAL DUE</span>
                <span id="payment-due" class="h2 fw-bold text-primary">₱0.00</span>
            </div>
            <input type="number" id="cash-input" class="form-control text-end fw-bold text-success h4 mb-2" value="0" oninput="calculateChange()">
            <div class="d-flex justify-content-between border-top pt-2">
                <span>Change</span><span id="change-amount" class="h4 fw-bold text-info">₱0.00</span>
            </div>
        </div>

        <div class="row g-1 mb-4">
            @foreach([1,2,3,'C',4,5,6,'DEL',7,8,9,'ENT',0,'00','.', '000'] as $key)
                <div class="col-3"><button class="btn btn-light border w-100 fw-bold py-3" onclick="numpadClick('{{ $key }}')">{{ $key }}</button></div>
            @endforeach
        </div>
        <button class="btn-complete shadow" onclick="processCompleteSale()">COMPLETE SALE</button>
    </div>
</div>

<script>
    let cart = [];
    let discountPercent = 0;
    let paymentMethod = 'CASH';
    const systemVatRate = {{ $vatRate ?? 12.00 }}; 

    function filterByCategory(catId, btn) {
        document.querySelectorAll('.cat-btn').forEach(el => el.classList.remove('active'));
        btn.classList.add('active');

        const selector = document.getElementById('item-selector');
        const options = selector.options;

        for (let i = 1; i < options.length; i++) {
            const itemCat = options[i].getAttribute('data-category');
            if (catId === 'all' || itemCat == catId) {
                options[i].style.display = "block";
            } else {
                options[i].style.display = "none";
            }
        }
        selector.selectedIndex = 0; 
    }

    function setPaymentMethod(method) {
        paymentMethod = method;
        document.getElementById('pay-cash').className = method === 'CASH' ? 'btn btn-success px-5 fw-bold' : 'btn btn-outline-success px-5 fw-bold';
        document.getElementById('pay-gcash').className = method === 'GCASH' ? 'btn btn-info px-5 fw-bold text-white' : 'btn btn-outline-info px-5 fw-bold';
    }

    function addItemToCart() {
        const selector = document.getElementById('item-selector');
        const opt = selector.options[selector.selectedIndex];
        if (!opt.value) return;
        const id = opt.value, name = opt.getAttribute('data-name'), price = parseFloat(opt.getAttribute('data-price'));
        const found = cart.find(i => i.id === id);
        if (found) found.qty += 1; else cart.push({ id, name, price, qty: 1 });
        selector.selectedIndex = 0;
        updateTable();
    }

    function updateQty(id, delta) {
        const found = cart.find(i => i.id === id);
        if (found) {
            found.qty += delta;
            if (found.qty <= 0) cart = cart.filter(i => i.id !== id);
        }
        updateTable();
    }

    function updateTable() {
        const tbody = document.getElementById('cart-table-body');
        tbody.innerHTML = cart.length ? '' : '<tr><td colspan="4" class="py-5 text-muted">No items selected.</td></tr>';
        let gross = 0, totalDisc = 0;
        cart.forEach(item => {
            let sub = item.price * item.qty; gross += sub;
            let itemDisc = 0;
            if (discountPercent > 0) {
                let vatMultiplier = 1 + (systemVatRate / 100);
                let vatExempt = sub / vatMultiplier;
                itemDisc = (sub - vatExempt) + (vatExempt * (discountPercent / 100));
            }
            totalDisc += itemDisc;
            tbody.innerHTML += `
                <tr>
                    <td class="text-start fw-bold">${item.name}</td>
                    <td>
                        <button class="qty-btn" onclick="updateQty('${item.id}', -1)">-</button>
                        <span class="mx-2 fw-bold">${item.qty}</span>
                        <button class="qty-btn" onclick="updateQty('${item.id}', 1)">+</button>
                    </td>
                    <td class="text-danger">₱${itemDisc.toFixed(2)}</td>
                    <td class="text-end fw-bold">₱${(sub - itemDisc).toFixed(2)}</td>
                </tr>`;
        });
        document.getElementById('gross-total').innerText = '₱' + gross.toFixed(2);
        document.getElementById('vat-disc').innerText = '- ₱' + totalDisc.toFixed(2);
        document.getElementById('payment-due').innerText = '₱' + (gross - totalDisc).toFixed(2);
        calculateChange();
    }

    function calculateChange() {
        const due = parseFloat(document.getElementById('payment-due').innerText.replace('₱', ''));
        const cash = parseFloat(document.getElementById('cash-input').value) || 0;
        document.getElementById('change-amount').innerText = '₱' + Math.max(0, cash - due).toFixed(2);
    }

    function processCompleteSale() {
        const due = parseFloat(document.getElementById('payment-due').innerText.replace('₱', ''));
        const cash = parseFloat(document.getElementById('cash-input').value) || 0;
        if (cart.length === 0) return alert("Select items first!");
        if (cash < due) return alert("Kulang ang bayad!");

        let receiptHTML = `
            <center><h4 style="margin:0;">HSCS SYSTEM</h4><small>${new Date().toLocaleString()}</small></center>
            <hr style="border-top: 1px dashed #000; margin: 10px 0;">
            ${cart.map(i => `<div style="display:flex; justify-content:space-between; font-size: 13px;"><span>${i.name} x${i.qty}</span><span>₱${(i.price * i.qty).toFixed(2)}</span></div>`).join('')}
            <hr style="border-top: 1px dashed #000; margin: 10px 0;">
            <div style="display:flex; justify-content:space-between; font-weight:bold;"><span>TOTAL:</span><span>₱${due.toFixed(2)}</span></div>
            <div style="display:flex; justify-content:space-between;"><span>METHOD:</span><span>${paymentMethod}</span></div>
            <div style="display:flex; justify-content:space-between; font-weight:bold; color: #0d6efd;"><span>CHANGE:</span><span>₱${(cash - due).toFixed(2)}</span></div>
        `;
        document.getElementById('receipt-content').innerHTML = receiptHTML;
        document.getElementById('receipt-overlay').style.display = 'flex';
        window.print(); 
    }

    function closeReceipt() { document.getElementById('receipt-overlay').style.display = 'none'; clearCart(); }
    function clearCart() { cart = []; document.getElementById('cash-input').value = 0; updateTable(); }
    function numpadClick(val) {
        const input = document.getElementById('cash-input');
        if (val === 'C') input.value = 0;
        else if (val === 'DEL') input.value = input.value.slice(0, -1) || 0;
        else if (val === 'ENT') processCompleteSale();
        else input.value = input.value == 0 ? val : input.value + val;
        calculateChange();
    }
    function updateDiscount() { discountPercent = parseFloat(document.getElementById('discount-selector').value); updateTable(); }
</script>
</body>
</html>