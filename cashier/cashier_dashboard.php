<?php
require_once '../includes/auth.php';
requireRole('cashier');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cashier POS - 3RJ's Auto Trading</title>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; background: #f5f7fa; }
        
        .navbar { background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); color: white; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; }
        .logo h2 { font-family: 'Orbitron', monospace; font-size: 20px; }
        .nav-tabs { display: flex; gap: 20px; }
        .nav-tab { background: none; border: none; color: white; font-size: 16px; cursor: pointer; padding: 8px 20px; border-radius: 8px; }
        .nav-tab.active { background: rgba(255,255,255,0.2); }
        .user-info { display: flex; align-items: center; gap: 20px; }
        .logout-btn { background: rgba(255,255,255,0.2); padding: 8px 15px; border-radius: 8px; color: white; text-decoration: none; }
        .container { max-width: 1400px; margin: 20px auto; padding: 0 20px; }
        
        .pos-grid { display: grid; grid-template-columns: 1fr 450px; gap: 20px; }
        .products-section, .cart-section, .history-section { background: white; border-radius: 15px; padding: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .products-section h3, .cart-section h3, .history-section h3 { margin-bottom: 15px; border-left: 4px solid #11998e; padding-left: 15px; }
        
        .barcode-input { display: flex; gap: 10px; margin-bottom: 10px; }
        .barcode-input input { flex: 1; padding: 12px; border: 2px solid #11998e; border-radius: 8px; font-size: 16px; font-family: monospace; }
        .scan-btn { background: #11998e; color: white; border: none; padding: 12px 20px; border-radius: 8px; cursor: pointer; }
        .search-products { width: 100%; padding: 10px; margin-bottom: 15px; border: 1px solid #ddd; border-radius: 8px; }
        
        .products-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 10px; max-height: 500px; overflow-y: auto; }
        .product-item { background: #f8f9fa; border-radius: 10px; padding: 15px; cursor: pointer; border: 1px solid #e0e0e0; transition: 0.3s; }
        .product-item:hover { transform: translateY(-3px); border-color: #11998e; }
        .product-item.disabled { opacity: 0.5; cursor: not-allowed; }
        .product-name { font-weight: 600; font-size: 14px; }
        .product-brand { font-size: 12px; color: #666; }
        .product-price { color: #f39c12; font-weight: bold; margin-top: 5px; }
        .product-stock { font-size: 11px; color: #666; margin-top: 5px; }
        
        .cart-items { max-height: 350px; overflow-y: auto; }
        .cart-item { display: grid; grid-template-columns: 2fr 1fr 1fr auto; gap: 10px; align-items: center; padding: 10px; border-bottom: 1px solid #e0e0e0; }
        .cart-item-qty { display: flex; align-items: center; gap: 5px; }
        .qty-btn { width: 25px; height: 25px; border: none; background: #e0e0e0; border-radius: 5px; cursor: pointer; }
        .cart-item-remove { color: red; cursor: pointer; background: none; border: none; font-size: 16px; }
        .total { margin-top: 20px; padding: 15px; font-size: 24px; font-weight: bold; text-align: right; border-top: 2px solid #e0e0e0; }
        .payment-section { margin-top: 15px; display: flex; gap: 10px; flex-wrap: wrap; }
        .payment-input { flex: 1; padding: 12px; border: 1px solid #ddd; border-radius: 8px; font-size: 16px; }
        .change-display { padding: 12px; background: #e8f5e9; border-radius: 8px; text-align: center; font-weight: bold; }
        .checkout-btn { width: 100%; padding: 15px; background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); color: white; border: none; border-radius: 10px; font-size: 18px; cursor: pointer; margin-top: 15px; }
        
        .history-filters { display: flex; gap: 10px; margin-bottom: 15px; flex-wrap: wrap; }
        .history-filters input, .history-filters select { flex: 1; padding: 8px; border: 1px solid #ddd; border-radius: 8px; }
        .history-list { max-height: 500px; overflow-y: auto; }
        .history-item { background: #f8f9fa; border-radius: 10px; padding: 15px; margin-bottom: 10px; cursor: pointer; }
        .history-item:hover { background: #e8f5e9; }
        .history-header { display: flex; justify-content: space-between; margin-bottom: 10px; }
        .history-invoice { font-weight: bold; color: #11998e; }
        .history-amount { font-weight: bold; color: #f39c12; }
        
        .modal { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); justify-content: center; align-items: center; z-index: 2000; }
        .modal-content { background: white; padding: 30px; border-radius: 15px; width: 90%; max-width: 400px; }
        .scanner-container { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.9); z-index: 3000; justify-content: center; align-items: center; flex-direction: column; }
        .scanner-video { width: 100%; max-width: 640px; background: #000; border-radius: 10px; }
        .close-scanner { margin-top: 20px; padding: 10px 30px; background: red; color: white; border: none; border-radius: 8px; cursor: pointer; }
        
        @media (max-width: 768px) { .pos-grid { grid-template-columns: 1fr; } .navbar { flex-direction: column; text-align: center; } }
    </style>
    <script src="https://cdn.jsdelivr.net/npm/quagga@0.12.1/dist/quagga.min.js"></script>
</head>
<body>
    <div class="navbar">
        <div class="logo"><h2><i class="fas fa-cash-register"></i> 3RJ's POS System</h2></div>
        <div class="nav-tabs">
            <button class="nav-tab active" onclick="showTab('pos')">POS</button>
            <button class="nav-tab" onclick="showTab('history')">Transaction History</button>
        </div>
        <div class="user-info">
            <span><i class="fas fa-user"></i> <?php echo htmlspecialchars($_SESSION['full_name']); ?></span>
            <a href="../logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>
    
    <div class="container">
        <div id="posTab">
            <div class="pos-grid">
                <div class="products-section">
                    <h3><i class="fas fa-box"></i> Products</h3>
                    <div class="barcode-input">
                        <input type="text" id="barcodeInput" placeholder="Scan or type barcode/SKU..." autofocus>
                        <button class="scan-btn" onclick="openScanner()"><i class="fas fa-camera"></i> Scan</button>
                    </div>
                    <input type="text" class="search-products" id="searchProduct" placeholder="Search by part, brand, or SKU..." onkeyup="filterProducts()">
                    <div class="products-grid" id="productsList"><p>Loading products...</p></div>
                </div>
                <div class="cart-section">
                    <h3><i class="fas fa-shopping-cart"></i> Current Order</h3>
                    <div class="cart-items" id="cartItems"></div>
                    <div class="total">Total: ₱<span id="totalAmount">0.00</span></div>
                    <div class="payment-section">
                        <input type="number" class="payment-input" id="paymentAmount" placeholder="Enter payment amount" step="0.01">
                        <div class="change-display" id="changeDisplay">Change: ₱0.00</div>
                    </div>
                    <button class="checkout-btn" onclick="processPayment()"><i class="fas fa-credit-card"></i> Process Payment</button>
                </div>
            </div>
        </div>
        <div id="historyTab" style="display: none;">
            <div class="history-section">
                <h3><i class="fas fa-history"></i> Transaction History</h3>
                <div class="history-filters">
                    <input type="text" id="searchHistory" placeholder="Search by invoice # or customer..." onkeyup="loadHistory()">
                    <select id="historyFilter" onchange="loadHistory()">
                        <option value="today">Today</option>
                        <option value="week">This Week</option>
                        <option value="month">This Month</option>
                        <option value="all">All Time</option>
                    </select>
                </div>
                <div class="history-list" id="historyList"><p>Loading transactions...</p></div>
            </div>
        </div>
    </div>
    
    <div id="scannerModal" class="scanner-container">
        <div id="scannerVideo" class="scanner-video"></div>
        <button class="close-scanner" onclick="closeScanner()">Close Scanner</button>
        <p style="color: white; margin-top: 10px;">Position barcode in front of camera</p>
    </div>
    
    <div id="receiptModal" class="modal">
        <div class="modal-content" style="max-width: 400px;">
            <h3><i class="fas fa-receipt"></i> Payment Receipt</h3>
            <div id="receiptContent"></div>
            <div style="margin-top: 20px; display: flex; gap: 10px;">
                <button class="checkout-btn" onclick="printReceipt()" style="margin-top: 0;">Print Receipt</button>
                <button class="checkout-btn" onclick="closeReceiptModal()" style="margin-top: 0; background: #666;">Close</button>
            </div>
        </div>
    </div>
    
    <script>
        let variants = [], cart = [];
        let scannerInitialized = false;
        
        function showTab(tab) {
            document.getElementById('posTab').style.display = tab === 'pos' ? 'block' : 'none';
            document.getElementById('historyTab').style.display = tab === 'history' ? 'block' : 'none';
            document.querySelectorAll('.nav-tab').forEach(t => t.classList.remove('active'));
            event.target.classList.add('active');
            if (tab === 'pos') loadVariants();
            else loadHistory();
        }
        
        function loadVariants() {
            fetch('../api/variants.php').then(r=>r.json()).then(data=>{ variants=data; filterProducts(); });
        }
        
        function filterProducts() {
            let search = document.getElementById('searchProduct').value.toLowerCase();
            let filtered = variants.filter(v => 
                v.status === 'active' && v.stock > 0 &&
                (v.part_name.toLowerCase().includes(search) || 
                 v.brand_name.toLowerCase().includes(search) || 
                 v.sku.toLowerCase().includes(search))
            );
            let container = document.getElementById('productsList');
            if(filtered.length===0){ container.innerHTML='<p style="text-align:center;padding:20px;">No products found</p>'; return; }
            container.innerHTML = filtered.map(v => `
                <div class="product-item" onclick="addToCart(${v.id}, '${escapeHtml(v.part_name)}', '${escapeHtml(v.brand_name)}', ${v.price}, ${v.stock}, '${v.sku}')">
                    <div class="product-name">${escapeHtml(v.part_name)}</div>
                    <div class="product-brand">${escapeHtml(v.brand_name)} | ${v.sku}</div>
                    <div class="product-price">₱${parseFloat(v.price).toLocaleString()}</div>
                    <div class="product-stock">Stock: ${v.stock}</div>
                </div>
            `).join('');
        }
        
        function addToCart(id, partName, brandName, price, stock, sku) {
            let existing = cart.find(item => item.id === id);
            if (existing) {
                if (existing.quantity < stock) existing.quantity++;
                else { alert('Not enough stock!'); return; }
            } else {
                cart.push({ id, partName, brandName, price, quantity: 1, maxStock: stock, sku });
            }
            renderCart();
        }
        
        function updateQuantity(id, delta) {
            let item = cart.find(i => i.id === id);
            if (item) {
                let newQty = item.quantity + delta;
                if (newQty > 0 && newQty <= item.maxStock) item.quantity = newQty;
                else if (newQty <= 0) cart = cart.filter(i => i.id !== id);
                else alert('Not enough stock!');
            }
            renderCart();
        }
        
        function removeFromCart(id) { cart = cart.filter(i => i.id !== id); renderCart(); }
        
        function renderCart() {
            let cartDiv = document.getElementById('cartItems');
            let total = 0;
            if (cart.length === 0) { cartDiv.innerHTML = '<div style="text-align:center;padding:40px;color:#666;">Cart is empty</div>'; document.getElementById('totalAmount').innerText = '0.00'; document.getElementById('paymentAmount').value = ''; document.getElementById('changeDisplay').innerHTML = 'Change: ₱0.00'; return; }
            cartDiv.innerHTML = cart.map(item => {
                let subtotal = item.price * item.quantity;
                total += subtotal;
                return `<div class="cart-item">
                    <div>${escapeHtml(item.partName)}<br><small>${escapeHtml(item.brandName)} | ${item.sku}</small></div>
                    <div>₱${item.price.toLocaleString()}</div>
                    <div class="cart-item-qty"><button class="qty-btn" onclick="updateQuantity(${item.id}, -1)">-</button><span>${item.quantity}</span><button class="qty-btn" onclick="updateQuantity(${item.id}, 1)">+</button></div>
                    <div>₱${subtotal.toLocaleString()}</div>
                    <button class="cart-item-remove" onclick="removeFromCart(${item.id})">✖</button>
                </div>`;
            }).join('');
            document.getElementById('totalAmount').innerText = total.toFixed(2);
            calculateChange();
        }
        
        function calculateChange() {
            let total = parseFloat(document.getElementById('totalAmount').innerText);
            let payment = parseFloat(document.getElementById('paymentAmount').value) || 0;
            let change = payment - total;
            let cd = document.getElementById('changeDisplay');
            if (change >= 0) { cd.innerHTML = `Change: ₱${change.toFixed(2)}`; cd.style.background = '#e8f5e9'; }
            else { cd.innerHTML = `Short: ₱${Math.abs(change).toFixed(2)}`; cd.style.background = '#ffebee'; }
        }
        document.getElementById('paymentAmount').addEventListener('input', calculateChange);
        
        document.getElementById('barcodeInput').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                let code = this.value.trim();
                let variant = variants.find(v => v.sku === code || v.barcode === code);
                if (variant && variant.stock > 0) addToCart(variant.id, variant.part_name, variant.brand_name, variant.price, variant.stock, variant.sku);
                else alert(variant ? 'Out of stock!' : 'Product not found!');
                this.value = '';
            }
        });
        
        function openScanner() {
            let modal = document.getElementById('scannerModal');
            modal.style.display = 'flex';
            if (!scannerInitialized) {
                Quagga.init({ inputStream: { name: "Live", type: "LiveStream", target: document.querySelector("#scannerVideo"), constraints: { facingMode: "environment" } }, decoder: { readers: ["code_128_reader", "ean_reader", "ean_8_reader", "upc_reader"] } }, function(err) {
                    if (err) { alert("Could not initialize scanner"); closeScanner(); return; }
                    Quagga.start();
                    scannerInitialized = true;
                });
                Quagga.onDetected(function(result) {
                    let code = result.codeResult.code;
                    document.getElementById('barcodeInput').value = code;
                    let variant = variants.find(v => v.sku === code || v.barcode === code);
                    if (variant && variant.stock > 0) addToCart(variant.id, variant.part_name, variant.brand_name, variant.price, variant.stock, variant.sku);
                    else alert(variant ? 'Out of stock!' : 'Product not found!');
                    closeScanner();
                });
            } else Quagga.start();
        }
        
        function closeScanner() { Quagga.stop(); document.getElementById('scannerModal').style.display = 'none'; document.getElementById('barcodeInput').focus(); }
        
        function processPayment() {
            if (cart.length === 0) { alert('Cart is empty!'); return; }
            let total = parseFloat(document.getElementById('totalAmount').innerText);
            let payment = parseFloat(document.getElementById('paymentAmount').value) || 0;
            if (payment < total) { alert('Insufficient payment!'); return; }
            let change = payment - total;
            let customerName = prompt("Enter customer name:", "Walk-in Customer") || "Walk-in Customer";
            if (!customerName) return;
            
            let saleData = {
                cashier_id: <?php echo $_SESSION['user_id']; ?>,
                cashier_name: "<?php echo $_SESSION['full_name']; ?>",
                customer_name: customerName,
                total_amount: total,
                payment_method: 'cash',
                payment_amount: payment,
                change_amount: change,
                items: cart.map(item => ({ variant_id: item.id, product_name: `${item.partName} - ${item.brandName}`, quantity: item.quantity, price: item.price, subtotal: item.price * item.quantity }))
            };
            
            fetch('../api/process_sale.php', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(saleData) })
                .then(r=>r.json()).then(result => {
                    if (result.success) { showReceipt(saleData, result.invoice_no, change); cart = []; renderCart(); loadVariants(); }
                    else alert('Error: ' + result.message);
                });
        }
        
        function showReceipt(saleData, invoiceNo, change) {
            let itemsHtml = saleData.items.map(item => `<div style="display:flex;justify-content:space-between;margin:5px 0;"><span>${item.quantity}x ${item.product_name}</span><span>₱${item.subtotal.toLocaleString()}</span></div>`).join('');
            document.getElementById('receiptContent').innerHTML = `<div style="text-align:center;margin-bottom:15px;"><h3>3RJ's Auto Trading</h3><p>123 Auto Row, Manila<br>Tel: +63 912 345 6789</p><hr><p><strong>INVOICE #: ${invoiceNo}</strong></p><p>Date: ${new Date().toLocaleString()}</p><p>Cashier: ${saleData.cashier_name}</p><p>Customer: ${saleData.customer_name}</p><hr></div>${itemsHtml}<hr><div style="text-align:right;"><strong>Total: ₱${saleData.total_amount.toLocaleString()}</strong><br>Payment: ₱${saleData.payment_amount.toLocaleString()}<br>Change: ₱${change.toLocaleString()}</div><hr><div style="text-align:center;font-size:12px;margin-top:15px;">Thank you for shopping at 3RJ's Auto Trading!</div>`;
            document.getElementById('receiptModal').style.display = 'flex';
        }
        
        function printReceipt() { let w = window.open('', '_blank'); w.document.write(`<html><head><title>Receipt</title><link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet"><style>body{font-family:'Poppins',sans-serif;padding:20px;}@media print{.no-print{display:none;}}</style></head><body>${document.getElementById('receiptContent').innerHTML}<div class="no-print" style="text-align:center;margin-top:20px;"><button onclick="window.print()">Print</button></div></body></html>`); w.document.close(); }
        
        function closeReceiptModal() { document.getElementById('receiptModal').style.display = 'none'; document.getElementById('barcodeInput').focus(); }
        
        function loadHistory() {
            let search = document.getElementById('searchHistory')?.value || '';
            let filter = document.getElementById('historyFilter')?.value || 'today';
            fetch(`../api/cashier_history.php?search=${encodeURIComponent(search)}&filter=${filter}`).then(r=>r.json()).then(data => {
                let div = document.getElementById('historyList');
                if (data.length === 0) { div.innerHTML = '<div style="text-align:center;padding:40px;color:#666;">No transactions found</div>'; return; }
                div.innerHTML = data.map(s => `<div class="history-item" onclick="viewSaleDetails(${s.id})"><div class="history-header"><span class="history-invoice">${s.invoice_no}</span><span class="history-amount">₱${parseFloat(s.total_amount).toLocaleString()}</span></div><div>Customer: ${s.customer_name || 'Walk-in'}</div><div>Items: ${s.item_count || 0} | Cashier: ${s.cashier_name}</div><div>${new Date(s.created_at).toLocaleString()}</div></div>`).join('');
            });
        }
        
        function viewSaleDetails(id) { fetch(`../api/sale_details.php?id=${id}`).then(r=>r.json()).then(data => { if(data.success){ showReceipt(data.sale, data.sale.invoice_no, data.sale.change_amount); } }); }
        
        function escapeHtml(t) { if(!t) return ''; let d=document.createElement('div'); d.textContent=t; return d.innerHTML; }
        
        loadVariants();
        setInterval(() => { if(document.getElementById('posTab').style.display !== 'none') loadVariants(); }, 30000);
    </script>
</body>
</html>