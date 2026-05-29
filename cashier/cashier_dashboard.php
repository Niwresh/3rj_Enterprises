<?php
require_once '../includes/auth.php';
requireRole('cashier');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=yes">
    <title>POS System - 3RJ's Auto Trading</title>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; background: #f5f7fa; overflow-x: hidden; }
        
        /* Header */
        .header { background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); color: white; padding: 12px 20px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; position: sticky; top: 0; z-index: 100; }
        .logo h2 { font-family: 'Orbitron', monospace; font-size: 18px; }
        .header-info { display: flex; gap: 20px; font-size: 12px; }
        .header-info span { background: rgba(255,255,255,0.2); padding: 5px 12px; border-radius: 20px; }
        .logout-btn { background: rgba(255,255,255,0.2); padding: 6px 15px; border-radius: 8px; color: white; text-decoration: none; font-size: 14px; cursor: pointer; border: none; }
        
        /* Main Container */
        .container { max-width: 1400px; margin: 0 auto; padding: 15px; }
        
        /* POS Grid */
        .pos-grid { display: grid; grid-template-columns: 1fr 380px; gap: 15px; }
        
        /* Left Panel - Products */
        .left-panel { background: white; border-radius: 15px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .panel-header { padding: 15px; background: #f8f9fa; border-bottom: 1px solid #e0e0e0; }
        .panel-header h3 { font-size: 16px; }
        
        /* Search Section */
        .search-section { padding: 15px; border-bottom: 1px solid #e0e0e0; }
        .search-box { display: flex; gap: 10px; margin-bottom: 10px; }
        .search-box input { flex: 1; padding: 12px; border: 2px solid #e0e0e0; border-radius: 10px; font-size: 14px; }
        .search-box button { background: #11998e; color: white; border: none; padding: 12px 20px; border-radius: 10px; cursor: pointer; }
        
        /* Category Filters */
        .category-filters { display: flex; gap: 8px; overflow-x: auto; padding-bottom: 5px; }
        .cat-chip { background: #f0f0f0; padding: 6px 15px; border-radius: 20px; font-size: 12px; cursor: pointer; white-space: nowrap; border: none; }
        .cat-chip.active { background: #11998e; color: white; }
        
        /* Products Grid */
        .products-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(160px, 1fr)); gap: 10px; padding: 15px; max-height: calc(100vh - 250px); overflow-y: auto; }
        .product-card { background: #f8f9fa; border-radius: 12px; padding: 12px; cursor: pointer; border: 1px solid #e0e0e0; transition: 0.2s; text-align: center; }
        .product-card:hover { transform: translateY(-2px); border-color: #11998e; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
        .product-card.disabled { opacity: 0.5; cursor: not-allowed; }
        .product-card .product-name { font-size: 13px; font-weight: 600; margin-bottom: 5px; }
        .product-card .product-brand { font-size: 11px; color: #666; }
        .product-card .product-price { font-size: 16px; color: #f39c12; font-weight: bold; margin-top: 5px; }
        .product-card .product-stock { font-size: 10px; color: #999; }
        
        /* Right Panel - Cart */
        .right-panel { background: white; border-radius: 15px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.05); display: flex; flex-direction: column; }
        
        /* Cart Header */
        .cart-header { padding: 15px; background: #f8f9fa; border-bottom: 1px solid #e0e0e0; display: flex; justify-content: space-between; align-items: center; }
        .cart-header h3 { font-size: 16px; }
        .header-buttons { display: flex; gap: 8px; }
        .hold-btn { background: #ff9800; color: white; border: none; padding: 6px 12px; border-radius: 8px; cursor: pointer; font-size: 12px; }
        .service-header-btn { background: #9c27b0; color: white; border: none; padding: 6px 12px; border-radius: 8px; cursor: pointer; font-size: 12px; transition: 0.2s; }
        .service-header-btn:hover { background: #7b1fa2; transform: scale(1.02); }
        
        /* Cart Items */
        .cart-items { flex: 1; max-height: 350px; overflow-y: auto; padding: 10px; }
        .cart-item { display: grid; grid-template-columns: 2fr 0.8fr 1fr auto; gap: 8px; align-items: center; padding: 10px; border-bottom: 1px solid #e0e0e0; font-size: 13px; }
        .cart-item-name { font-weight: 500; }
        .cart-item-price { color: #f39c12; }
        .cart-item-qty { display: flex; align-items: center; gap: 5px; }
        .qty-btn { width: 24px; height: 24px; border: none; background: #e0e0e0; border-radius: 5px; cursor: pointer; font-weight: bold; }
        .cart-item-subtotal { font-weight: bold; text-align: right; }
        .cart-item-remove { color: red; cursor: pointer; background: none; border: none; font-size: 14px; }
        .service-badge { background: #9c27b0; color: white; font-size: 9px; padding: 2px 6px; border-radius: 10px; display: inline-block; margin-right: 5px; }
        
        /* Customer Info */
        .customer-section { padding: 15px; border-top: 1px solid #e0e0e0; border-bottom: 1px solid #e0e0e0; }
        .customer-section input { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 8px; font-size: 14px; margin-top: 5px; }
        
        /* Totals */
        .totals-section { padding: 15px; border-bottom: 1px solid #e0e0e0; }
        .total-row { display: flex; justify-content: space-between; margin-bottom: 8px; }
        .total-row.grand-total { font-size: 20px; font-weight: bold; color: #f39c12; margin-top: 10px; padding-top: 10px; border-top: 2px solid #e0e0e0; }
        
        /* Payment Section */
        .payment-section { padding: 15px; }
        .payment-input { width: 100%; padding: 12px; border: 2px solid #e0e0e0; border-radius: 10px; font-size: 16px; margin-bottom: 10px; text-align: right; }
        .change-display { background: #e8f5e9; padding: 10px; border-radius: 8px; text-align: center; font-weight: bold; margin-bottom: 10px; }
        .checkout-btn { width: 100%; padding: 14px; background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); color: white; border: none; border-radius: 10px; font-size: 16px; font-weight: bold; cursor: pointer; }
        .checkout-btn:disabled { opacity: 0.6; cursor: not-allowed; }
        
        /* Action Buttons */
        .action-buttons { display: flex; gap: 10px; margin-top: 10px; }
        .action-btn { flex: 1; padding: 10px; border: none; border-radius: 8px; cursor: pointer; font-size: 12px; }
        .action-btn.discount { background: #2196f3; color: white; }
        .action-btn.note { background: #9c27b0; color: white; }
        .action-btn.void { background: #f44336; color: white; }
        
        /* Modals */
        .modal { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); justify-content: center; align-items: center; z-index: 1000; }
        .modal-content { background: white; border-radius: 15px; width: 90%; max-width: 500px; max-height: 80vh; overflow-y: auto; }
        .modal-header { padding: 15px; border-bottom: 1px solid #e0e0e0; display: flex; justify-content: space-between; align-items: center; }
        .modal-body { padding: 15px; }
        .held-item { background: #f8f9fa; padding: 10px; margin-bottom: 10px; border-radius: 8px; cursor: pointer; transition: 0.2s; }
        .held-item:hover { background: #e8f5e9; transform: translateX(5px); }
        
        /* Receipt Modal */
        .receipt-content { font-family: monospace; font-size: 12px; padding: 15px; }
        .receipt-line { display: flex; justify-content: space-between; margin: 3px 0; }
        
        /* Quick Stats */
        .quick-stats { display: flex; gap: 15px; margin-bottom: 15px; padding: 10px 15px; background: #f8f9fa; border-radius: 10px; }
        .stat { text-align: center; flex: 1; }
        .stat-value { font-size: 18px; font-weight: bold; color: #11998e; }
        .stat-label { font-size: 11px; color: #666; }
        
        /* History Tab */
        .history-section { background: white; border-radius: 15px; padding: 20px; }
        .history-filters { display: flex; gap: 10px; margin-bottom: 20px; flex-wrap: wrap; }
        .history-filters input, .history-filters select { flex: 1; padding: 10px; border: 1px solid #ddd; border-radius: 8px; }
        .history-list { max-height: 500px; overflow-y: auto; }
        .history-item { background: #f8f9fa; border-radius: 10px; padding: 15px; margin-bottom: 10px; cursor: pointer; }
        .history-item:hover { background: #e8f5e9; }
        
        /* Scanner Modal */
        .scanner-container { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.9); z-index: 2000; justify-content: center; align-items: center; flex-direction: column; }
        .scanner-video { width: 100%; max-width: 400px; background: #000; border-radius: 10px; }
        
        /* Loading Spinner */
        .loading-spinner { display: inline-block; width: 20px; height: 20px; border: 3px solid rgba(255,255,255,.3); border-radius: 50%; border-top-color: white; animation: spin 1s ease-in-out infinite; }
        @keyframes spin { to { transform: rotate(360deg); } }
        
        /* Mobile Responsive */
        @media (max-width: 768px) {
            .pos-grid { grid-template-columns: 1fr; }
            .products-grid { grid-template-columns: repeat(auto-fill, minmax(140px, 1fr)); max-height: 350px; }
            .cart-items { max-height: 250px; }
            .header-info { display: none; }
            .quick-stats { flex-wrap: wrap; }
        }
    </style>
    <script src="https://cdn.jsdelivr.net/npm/quagga@0.12.1/dist/quagga.min.js"></script>
</head>
<body>
    <div class="header">
        <div class="logo"><h2><i class="fas fa-cash-register"></i> 3RJ's POS</h2></div>
        <div class="header-info">
            <span><i class="fas fa-user"></i> <?php echo htmlspecialchars($_SESSION['full_name']); ?></span>
            <span><i class="fas fa-calendar"></i> <span id="currentDate"></span></span>
            <span><i class="fas fa-clock"></i> <span id="currentTime"></span></span>
        </div>
        <div>
            <button class="logout-btn" onclick="showTab('history')" style="margin-right: 10px;"><i class="fas fa-history"></i> History</button>
            <button class="logout-btn" onclick="showHeldOrders()" style="margin-right: 10px;"><i class="fas fa-pause-circle"></i> Held (<span id="heldCount">0</span>)</button>
            <a href="../logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>
    
    <div class="container">
        <!-- POS Tab -->
        <div id="posTab">
            <div class="pos-grid">
                <!-- Left Panel - Products Only -->
                <div class="left-panel">
                    <div class="panel-header">
                        <h3><i class="fas fa-box"></i> Products</h3>
                    </div>
                    
                    <div class="search-section">
                        <div class="search-box">
                            <input type="text" id="searchInput" placeholder="Search products..." onkeyup="filterProducts()">
                            <button onclick="openScanner()"><i class="fas fa-camera"></i> Scan</button>
                        </div>
                        <div class="category-filters" id="categoryFilters">
                            <button class="cat-chip active" onclick="filterByCategory('')">All</button>
                        </div>
                    </div>
                    <div class="products-grid" id="productsList">
                        <div style="text-align:center; padding:40px;">Loading products...</div>
                    </div>
                </div>
                
                <!-- Right Panel - Cart -->
                <div class="right-panel">
                    <div class="cart-header">
                        <h3><i class="fas fa-shopping-cart"></i> Current Order</h3>
                        <div class="header-buttons">
                            <button class="service-header-btn" onclick="openServiceModal()"><i class="fas fa-plus-circle"></i> Add Service</button>
                            <button class="hold-btn" onclick="holdTransaction()"><i class="fas fa-pause"></i> Hold</button>
                        </div>
                    </div>
                    
                    <!-- Quick Stats -->
                    <div class="quick-stats">
                        <div class="stat"><div class="stat-value" id="itemCount">0</div><div class="stat-label">Items</div></div>
                        <div class="stat"><div class="stat-value" id="cartTotal">₱0</div><div class="stat-label">Total</div></div>
                        <div class="stat"><div class="stat-value" id="cashierName"><?php echo substr(htmlspecialchars($_SESSION['full_name']), 0, 10); ?></div><div class="stat-label">Cashier</div></div>
                    </div>
                    
                    <!-- Cart Items -->
                    <div class="cart-items" id="cartItems">
                        <div style="text-align:center; padding:40px; color:#666;">Cart is empty</div>
                    </div>
                    
                    <!-- Customer Info -->
                    <div class="customer-section">
                        <label><i class="fas fa-user"></i> Customer Name</label>
                        <input type="text" id="customerName" placeholder="Walk-in Customer">
                    </div>
                    
                    <!-- Totals -->
                    <div class="totals-section">
                        <div class="total-row"><span>Subtotal:</span><span>₱<span id="subtotal">0.00</span></span></div>
                        <div class="total-row"><span>Discount (<span id="discountPercent">0</span>%):</span><span>-₱<span id="discountAmount">0.00</span></span></div>
                        <div class="total-row grand-total"><span>Total:</span><span>₱<span id="grandTotal">0.00</span></span></div>
                    </div>
                    
                    <!-- Payment Section -->
                    <div class="payment-section">
                        <input type="number" class="payment-input" id="paymentAmount" placeholder="Enter payment amount" step="0.01">
                        <div class="change-display" id="changeDisplay">Change: ₱0.00</div>
                        <button class="checkout-btn" onclick="processPayment()"><i class="fas fa-credit-card"></i> Process Payment</button>
                        
                        <!-- Action Buttons -->
                        <div class="action-buttons">
                            <button class="action-btn discount" onclick="applyDiscount()"><i class="fas fa-percent"></i> Discount</button>
                            <button class="action-btn note" onclick="addNote()"><i class="fas fa-sticky-note"></i> Note</button>
                            <button class="action-btn void" onclick="voidTransaction()"><i class="fas fa-trash"></i> Void All</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- History Tab -->
        <div id="historyTab" style="display: none;">
            <div class="history-section">
                <h3><i class="fas fa-history"></i> Transaction History</h3>
                <div class="history-filters">
                    <input type="text" id="searchHistory" placeholder="Search by invoice or customer..." onkeyup="loadHistory()">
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
    
    <!-- Scanner Modal -->
    <div id="scannerModal" class="scanner-container">
        <div id="scannerVideo" class="scanner-video"></div>
        <button class="close-scanner" onclick="closeScanner()" style="margin-top:20px; padding:10px 30px; background:red; color:white; border:none; border-radius:8px; cursor:pointer;">Close Scanner</button>
        <p style="color: white; margin-top: 10px;">Position barcode in front of camera</p>
    </div>
    
    <!-- Discount Modal -->
    <div id="discountModal" class="modal">
        <div class="modal-content">
            <div class="modal-header"><h3>Apply Discount</h3><button onclick="closeDiscountModal()" style="background:none; border:none; font-size:20px; cursor:pointer;">&times;</button></div>
            <div class="modal-body">
                <label>Discount Type</label>
                <select id="discountType" style="width:100%; padding:10px; margin:10px 0; border-radius:8px;">
                    <option value="percent">Percentage (%)</option>
                    <option value="fixed">Fixed Amount (₱)</option>
                </select>
                <input type="number" id="discountValue" placeholder="Enter discount value" style="width:100%; padding:10px; margin:10px 0; border-radius:8px;">
                <button class="checkout-btn" onclick="applyDiscountValue()" style="margin-top:10px;">Apply</button>
            </div>
        </div>
    </div>
    
    <!-- Note Modal -->
    <div id="noteModal" class="modal">
        <div class="modal-content">
            <div class="modal-header"><h3>Add Note to Order</h3><button onclick="closeNoteModal()" style="background:none; border:none; font-size:20px; cursor:pointer;">&times;</button></div>
            <div class="modal-body">
                <textarea id="orderNote" rows="3" style="width:100%; padding:10px; border-radius:8px;" placeholder="Add special instructions or notes..."></textarea>
                <button class="checkout-btn" onclick="saveNote()" style="margin-top:10px;">Save Note</button>
            </div>
        </div>
    </div>
    
    <!-- Held Orders Modal - IMPROVED WITH BACK BUTTON -->
    <div id="heldModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3><i class="fas fa-pause-circle"></i> Held Orders</h3>
                <button onclick="closeHeldModal()" style="background:none; border:none; font-size:24px; cursor:pointer; color:#666; transition:0.2s;" onmouseover="this.style.color='red'" onmouseout="this.style.color='#666'">&times;</button>
            </div>
            <div class="modal-body" id="heldOrdersList">
                <p style="text-align:center; color:#999;">No held orders</p>
            </div>
            <div style="padding: 15px; border-top: 1px solid #e0e0e0; display: flex; gap: 10px;">
                <button onclick="closeHeldModal()" class="checkout-btn" style="background:#666; margin:0; flex:1;"><i class="fas fa-arrow-left"></i> Back to POS</button>
                <button onclick="clearAllHeldOrders()" class="checkout-btn" style="background:#f44336; margin:0; flex:1;"><i class="fas fa-trash"></i> Clear All</button>
            </div>
        </div>
    </div>
    
    <!-- Receipt Modal -->
    <div id="receiptModal" class="modal">
        <div class="modal-content" style="max-width: 400px;">
            <div class="modal-header"><h3>Receipt</h3><button onclick="closeReceiptModal()" style="background:none; border:none; font-size:20px; cursor:pointer;">&times;</button></div>
            <div id="receiptContent" class="receipt-content"></div>
            <div style="padding:15px; display:flex; gap:10px;">
                <button class="checkout-btn" onclick="printReceipt()" style="flex:1;">Print</button>
                <button class="checkout-btn" onclick="closeReceiptModal()" style="flex:1; background:#666;">Close</button>
            </div>
        </div>
    </div>
    
    <!-- Custom Service Modal -->
    <div id="customServiceModal" class="modal">
        <div class="modal-content">
            <div class="modal-header"><h3><i class="fas fa-plus-circle"></i> Add Custom Service</h3><button onclick="closeServiceModal()" style="background:none; border:none; font-size:20px; cursor:pointer;">&times;</button></div>
            <div class="modal-body">
                <label>Service Name:</label>
                <input type="text" id="serviceName" placeholder="e.g., Labor - Electrical Repair" style="width:100%; padding:10px; margin:10px 0; border-radius:8px; border:1px solid #ddd;">
                
                <label>Service Rate (₱):</label>
                <input type="number" id="servicePrice" placeholder="0.00" step="0.01" style="width:100%; padding:10px; margin:10px 0; border-radius:8px; border:1px solid #ddd;">
                
                <label>Quantity:</label>
                <input type="number" id="serviceQty" value="1" min="1" style="width:100%; padding:10px; margin:10px 0; border-radius:8px; border:1px solid #ddd;">
                
                <button class="checkout-btn" onclick="addCustomService()" style="margin-top:10px; background:#9c27b0;">Add to Cart</button>
            </div>
        </div>
    </div>
    
    <script>
        let products = [];
        let cart = [];
        let categories = [];
        let currentCategory = '';
        let discount = { type: 'percent', value: 0 };
        let orderNote = '';
        let heldOrders = JSON.parse(localStorage.getItem('heldOrders') || '[]');
        let scannerInitialized = false;
        let nextServiceId = -1; // For generating unique negative IDs for services
        
        // Update held orders count
        function updateHeldCount() {
            document.getElementById('heldCount').innerText = heldOrders.length;
        }
        
        // Date & Time
        function updateDateTime() {
            let now = new Date();
            document.getElementById('currentDate').innerText = now.toLocaleDateString();
            document.getElementById('currentTime').innerText = now.toLocaleTimeString();
        }
        setInterval(updateDateTime, 1000);
        updateDateTime();
        
        // Show Tab
        function showTab(tab) {
            document.getElementById('posTab').style.display = tab === 'pos' ? 'block' : 'none';
            document.getElementById('historyTab').style.display = tab === 'history' ? 'block' : 'none';
            if (tab === 'pos') loadProducts();
            else loadHistory();
        }
        
        // Load Products
        function loadProducts() {
            fetch('../api/cashier_products.php')
                .then(response => {
                    if (!response.ok) throw new Error('HTTP ' + response.status);
                    return response.json();
                })
                .then(data => {
                    products = data;
                    loadCategories();
                    filterProducts();
                })
                .catch(error => {
                    console.error('Error loading products:', error);
                    document.getElementById('productsList').innerHTML = '<div style="text-align:center; padding:40px; color:red;">Error loading products. Please refresh.</div>';
                });
        }
        
        function loadCategories() {
            fetch('../api/categories.php')
                .then(response => response.json())
                .then(data => {
                    categories = data;
                    let container = document.getElementById('categoryFilters');
                    container.innerHTML = '<button class="cat-chip active" onclick="filterByCategory(\'\')">All</button>';
                    categories.forEach(cat => {
                        if(cat.status === 'active') {
                            container.innerHTML += `<button class="cat-chip" onclick="filterByCategory(${cat.id})">${escapeHtml(cat.name)}</button>`;
                        }
                    });
                })
                .catch(error => console.error('Error loading categories:', error));
        }
        
        function filterByCategory(categoryId) {
            currentCategory = categoryId;
            document.querySelectorAll('.cat-chip').forEach(btn => btn.classList.remove('active'));
            event.target.classList.add('active');
            filterProducts();
        }
        
        function filterProducts() {
            let search = document.getElementById('searchInput').value.toLowerCase();
            let filtered = products.filter(p => 
                p.status === 'active' &&
                (!currentCategory || p.category_id == currentCategory) &&
                (p.name.toLowerCase().includes(search) || (p.category_name && p.category_name.toLowerCase().includes(search)))
            );
            filtered.sort((a, b) => a.stock - b.stock);
            
            let container = document.getElementById('productsList');
            if(filtered.length === 0) {
                container.innerHTML = '<div style="text-align:center; padding:40px;">No products found</div>';
                return;
            }
            container.innerHTML = filtered.map(p => `
                <div class="product-card ${p.stock <= 0 ? 'disabled' : ''}" onclick="${p.stock > 0 ? `addToCart(${p.id}, '${escapeHtml(p.name)}', ${p.price}, ${p.stock}, false)` : ''}">
                    <div class="product-name">${escapeHtml(p.name)}</div>
                    <div class="product-brand">${escapeHtml(p.category_name || 'Parts')}</div>
                    <div class="product-price">₱${parseFloat(p.price).toLocaleString()}</div>
                    <div class="product-stock">Stock: ${p.stock}</div>
                </div>
            `).join('');
        }
        
        // Service Functions
        function openServiceModal() {
            document.getElementById('customServiceModal').style.display = 'flex';
            document.getElementById('serviceName').value = '';
            document.getElementById('servicePrice').value = '';
            document.getElementById('serviceQty').value = '1';
        }
        
        function closeServiceModal() {
            document.getElementById('customServiceModal').style.display = 'none';
        }
        
        function addCustomService() {
            let name = document.getElementById('serviceName').value.trim();
            let price = parseFloat(document.getElementById('servicePrice').value);
            let qty = parseInt(document.getElementById('serviceQty').value);
            
            if (!name) {
                alert('Please enter service name');
                return;
            }
            if (isNaN(price) || price <= 0) {
                alert('Please enter valid rate/price');
                return;
            }
            if (isNaN(qty) || qty < 1) {
                alert('Quantity must be at least 1');
                return;
            }
            
            // Add multiple quantities if needed
            for (let i = 0; i < qty; i++) {
                addToCart(null, name, price, 999999, true);
            }
            
            closeServiceModal();
            alert(`Added ${qty}x "${name}" service at ₱${price.toFixed(2)} each!`);
        }
        
        // Cart Functions to support services
        function addToCart(id, name, price, stock, isService = false) {
            // Generate a unique ID for services (negative numbers to avoid conflict with product IDs)
            let itemId = isService ? nextServiceId-- : id;
            
            let existing = cart.find(item => item.id === itemId && item.isService === isService);
            if (existing) {
                if (!isService && existing.quantity < stock) existing.quantity++;
                else if (isService) existing.quantity++;
                else { alert('Not enough stock!'); return; }
            } else {
                cart.push({ 
                    id: itemId, 
                    originalId: id,
                    name: name, 
                    price: price, 
                    quantity: 1, 
                    maxStock: stock,
                    isService: isService
                });
            }
            renderCart();
        }
        
        function updateQuantity(itemId, delta, isService = false) {
            let item = cart.find(i => i.id === itemId);
            if (item) {
                let newQty = item.quantity + delta;
                if (newQty > 0 && (item.isService || newQty <= item.maxStock)) {
                    item.quantity = newQty;
                } else if (newQty <= 0) {
                    cart = cart.filter(i => i.id !== itemId);
                } else if (!item.isService) {
                    alert('Not enough stock!');
                }
            }
            renderCart();
        }
        
        function removeFromCart(itemId) { 
            cart = cart.filter(i => i.id !== itemId); 
            renderCart(); 
        }
        
        function renderCart() {
            let cartDiv = document.getElementById('cartItems');
            let subtotal = 0;
            
            if (cart.length === 0) {
                cartDiv.innerHTML = '<div style="text-align:center; padding:40px; color:#666;">Cart is empty</div>';
                document.getElementById('itemCount').innerText = '0';
                document.getElementById('subtotal').innerText = '0.00';
                document.getElementById('grandTotal').innerText = '0.00';
                document.getElementById('cartTotal').innerHTML = '₱0';
                document.getElementById('paymentAmount').value = '';
                document.getElementById('changeDisplay').innerHTML = 'Change: ₱0.00';
                return;
            }
            
            cartDiv.innerHTML = cart.map(item => {
                let itemTotal = item.price * item.quantity;
                subtotal += itemTotal;
                let serviceBadge = item.isService ? '<span class="service-badge"><i class="fas fa-tools"></i> Service</span> ' : '';
                return `
                    <div class="cart-item">
                        <div class="cart-item-name">
                            ${serviceBadge}${escapeHtml(item.name)}
                        </div>
                        <div class="cart-item-price">₱${item.price.toLocaleString()}</div>
                        <div class="cart-item-qty">
                            <button class="qty-btn" onclick="updateQuantity(${item.id}, -1, ${item.isService})">-</button>
                            <span>${item.quantity}</span>
                            <button class="qty-btn" onclick="updateQuantity(${item.id}, 1, ${item.isService})">+</button>
                        </div>
                        <div class="cart-item-subtotal">₱${itemTotal.toLocaleString()}</div>
                        <button class="cart-item-remove" onclick="removeFromCart(${item.id})">✖</button>
                    </div>
                `;
            }).join('');
            
            let discountAmount = 0;
            if (discount.type === 'percent') {
                discountAmount = subtotal * (discount.value / 100);
            } else {
                discountAmount = discount.value;
            }
            let grandTotal = subtotal - discountAmount;
            if (grandTotal < 0) grandTotal = 0;
            
            document.getElementById('itemCount').innerText = cart.reduce((sum, i) => sum + i.quantity, 0);
            document.getElementById('subtotal').innerText = subtotal.toFixed(2);
            document.getElementById('discountAmount').innerText = discountAmount.toFixed(2);
            document.getElementById('grandTotal').innerText = grandTotal.toFixed(2);
            document.getElementById('cartTotal').innerHTML = '₱' + grandTotal.toFixed(2);
            document.getElementById('discountPercent').innerText = discount.type === 'percent' ? discount.value : '0';
            
            calculateChange();
        }
        
        function calculateChange() {
            let grandTotal = parseFloat(document.getElementById('grandTotal').innerText);
            let payment = parseFloat(document.getElementById('paymentAmount').value) || 0;
            let change = payment - grandTotal;
            let cd = document.getElementById('changeDisplay');
            if (change >= 0) {
                cd.innerHTML = `Change: ₱${change.toFixed(2)}`;
                cd.style.background = '#e8f5e9';
            } else {
                cd.innerHTML = `Short: ₱${Math.abs(change).toFixed(2)}`;
                cd.style.background = '#ffebee';
            }
        }
        
        document.getElementById('paymentAmount').addEventListener('input', calculateChange);
        
        // Discount Functions
        function applyDiscount() {
            document.getElementById('discountModal').style.display = 'flex';
        }
        
        function applyDiscountValue() {
            let type = document.getElementById('discountType').value;
            let value = parseFloat(document.getElementById('discountValue').value);
            if (isNaN(value) || value < 0) { alert('Enter valid discount'); return; }
            discount = { type: type, value: value };
            closeDiscountModal();
            renderCart();
        }
        
        function closeDiscountModal() { document.getElementById('discountModal').style.display = 'none'; }
        
        // Note Functions
        function addNote() { document.getElementById('noteModal').style.display = 'flex'; }
        function saveNote() { orderNote = document.getElementById('orderNote').value; closeNoteModal(); alert('Note saved!'); }
        function closeNoteModal() { document.getElementById('noteModal').style.display = 'none'; }
        
        // Void Transaction
        function voidTransaction() {
            if (confirm('Void entire transaction? This will clear the cart.')) {
                cart = [];
                discount = { type: 'percent', value: 0 };
                orderNote = '';
                renderCart();
            }
        }
        
        // Hold Transaction
        function holdTransaction() {
            if (cart.length === 0) { alert('Cart is empty!'); return; }
            let customerName = document.getElementById('customerName').value || 'Walk-in Customer';
            let heldId = Date.now();
            heldOrders.push({
                id: heldId,
                cart: JSON.parse(JSON.stringify(cart)),
                discount: { ...discount },
                note: orderNote,
                customer: customerName,
                date: new Date().toLocaleString()
            });
            localStorage.setItem('heldOrders', JSON.stringify(heldOrders));
            cart = [];
            discount = { type: 'percent', value: 0 };
            orderNote = '';
            document.getElementById('customerName').value = '';
            renderCart();
            updateHeldCount();
            alert('Transaction held! You can resume it later.');
        }
        
        function showHeldOrders() {
            let listDiv = document.getElementById('heldOrdersList');
            if (heldOrders.length === 0) {
                listDiv.innerHTML = '<p style="text-align:center; color:#999;">No held orders found</p>';
            } else {
                listDiv.innerHTML = heldOrders.map(o => `
                    <div class="held-item" onclick="resumeOrder(${o.id})">
                        <strong><i class="fas fa-shopping-cart"></i> ${escapeHtml(o.customer)}</strong><br>
                        📦 Items: ${o.cart.reduce((s,i)=>s+i.quantity,0)} | 💰 Total: ₱${o.cart.reduce((s,i)=>s+(i.price*i.quantity),0).toFixed(2)}<br>
                        <small><i class="fas fa-clock"></i> ${o.date}</small>
                    </div>
                `).join('');
            }
            document.getElementById('heldModal').style.display = 'flex';
        }
        
        function resumeOrder(id) {
            let order = heldOrders.find(o => o.id === id);
            if (order) {
                cart = order.cart;
                discount = order.discount;
                orderNote = order.note;
                document.getElementById('customerName').value = order.customer;
                heldOrders = heldOrders.filter(o => o.id !== id);
                localStorage.setItem('heldOrders', JSON.stringify(heldOrders));
                renderCart();
                closeHeldModal();
                updateHeldCount();
                alert('Order resumed! You can continue adding items.');
            }
        }
        
        function closeHeldModal() { 
            document.getElementById('heldModal').style.display = 'none'; 
        }
        
        // Clear all held orders
        function clearAllHeldOrders() {
            if (confirm('⚠️ WARNING: This will permanently delete ALL held orders. Are you sure?')) {
                heldOrders = [];
                localStorage.setItem('heldOrders', JSON.stringify(heldOrders));
                updateHeldCount();
                showHeldOrders(); // Refresh the modal display
                alert('✅ All held orders have been cleared.');
            }
        }
        
        // Process Payment
        function processPayment() {
            if (cart.length === 0) { 
                alert('Cart is empty!'); 
                return; 
            }
            
            let grandTotal = parseFloat(document.getElementById('grandTotal').innerText);
            let payment = parseFloat(document.getElementById('paymentAmount').value) || 0;
            
            if (payment < grandTotal) { 
                alert('Insufficient payment!'); 
                return; 
            }
            
            let change = payment - grandTotal;
            let customerName = document.getElementById('customerName').value.trim();
            if (!customerName) customerName = 'Walk-in Customer';
            
            let saleData = {
                cashier_id: <?php echo $_SESSION['user_id']; ?>,
                cashier_name: "<?php echo $_SESSION['full_name']; ?>",
                customer_name: customerName,
                total_amount: grandTotal,
                payment_method: 'cash',
                payment_amount: payment,
                change_amount: change,
                discount: discount,
                note: orderNote,
                items: cart.map(item => ({
                    product_id: item.isService ? null : item.originalId,
                    product_name: item.name,
                    quantity: item.quantity,
                    price: item.price,
                    subtotal: item.price * item.quantity,
                    is_service: item.isService ? 1 : 0
                }))
            };
            
            // Show loading indicator
            let checkoutBtn = document.querySelector('.checkout-btn');
            let originalText = checkoutBtn.innerHTML;
            checkoutBtn.innerHTML = '<span class="loading-spinner"></span> Processing...';
            checkoutBtn.disabled = true;
            
            fetch('../api/process_sale.php', { 
                method: 'POST', 
                headers: { 'Content-Type': 'application/json' }, 
                body: JSON.stringify(saleData) 
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error(`HTTP ${response.status}: ${response.statusText}`);
                }
                return response.json();
            })
            .then(result => {
                if (result.success) {
                    showReceipt(saleData, result.invoice_no, change);
                    cart = [];
                    discount = { type: 'percent', value: 0 };
                    orderNote = '';
                    document.getElementById('customerName').value = '';
                    document.getElementById('paymentAmount').value = '';
                    renderCart();
                    loadProducts();
                    alert('✅ Payment processed successfully!');
                } else {
                    alert('❌ Error: ' + result.message);
                }
            })
            .catch(error => {
                console.error('Payment error:', error);
                alert('Failed to process payment.\nError: ' + error.message);
            })
            .finally(() => {
                checkoutBtn.innerHTML = originalText;
                checkoutBtn.disabled = false;
            });
        }
        
        function showReceipt(saleData, invoiceNo, change) {
            let itemsHtml = saleData.items.map(item => `<div class="receipt-line"><span>${item.quantity}x ${item.product_name}${item.is_service ? ' (Service)' : ''}</span><span>₱${item.subtotal.toLocaleString()}</span></div>`).join('');
            let discountAmount = 0;
            if (saleData.discount.type === 'percent') {
                discountAmount = saleData.total_amount * (saleData.discount.value / 100);
            } else {
                discountAmount = saleData.discount.value;
            }
            let discountHtml = saleData.discount.value > 0 ? `<div class="receipt-line"><span>Discount (${saleData.discount.value}${saleData.discount.type === 'percent' ? '%' : '₱'}):</span><span>-₱${discountAmount.toFixed(2)}</span></div>` : '';
            let noteHtml = saleData.note ? `<div class="receipt-line"><span colspan="2">Note: ${escapeHtml(saleData.note)}</span></div>` : '';
            
            document.getElementById('receiptContent').innerHTML = `
                <div style="text-align:center; margin-bottom:15px;">
                    <h3>3RJ's Auto Trading</h3>
                    <p>123 Auto Row, Manila<br>Tel: +63 912 345 6789</p>
                    <hr>
                    <p><strong>INVOICE: ${invoiceNo}</strong></p>
                    <p>${new Date().toLocaleString()}</p>
                    <p>Cashier: ${escapeHtml(saleData.cashier_name)}</p>
                    <p>Customer: ${escapeHtml(saleData.customer_name)}</p>
                    <hr>
                </div>
                ${itemsHtml}
                <hr>
                <div class="receipt-line"><strong>Subtotal:</strong><strong>₱${saleData.total_amount.toLocaleString()}</strong></div>
                ${discountHtml}
                ${noteHtml}
                <div class="receipt-line" style="font-size:16px; margin-top:10px;"><strong>TOTAL:</strong><strong>₱${saleData.total_amount.toLocaleString()}</strong></div>
                <div class="receipt-line">Payment: ₱${saleData.payment_amount.toLocaleString()}</div>
                <div class="receipt-line">Change: ₱${change.toLocaleString()}</div>
                <hr>
                <div style="text-align:center; font-size:11px; margin-top:15px;">
                    Thank you for shopping at 3RJ's Auto Trading!
                </div>
            `;
            document.getElementById('receiptModal').style.display = 'flex';
        }
        
        function printReceipt() {
            let printWindow = window.open('', '_blank');
            printWindow.document.write(`<html><head><title>Receipt</title><style>body{font-family:monospace;padding:20px;} .receipt-line{display:flex;justify-content:space-between;margin:3px 0;}</style></head><body>${document.getElementById('receiptContent').innerHTML}</body></html>`);
            printWindow.document.close();
            printWindow.print();
        }
        
        function closeReceiptModal() { document.getElementById('receiptModal').style.display = 'none'; }
        
        // Barcode Scanner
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
                    let product = products.find(p => p.id == code || p.name.toLowerCase().includes(code.toLowerCase()));
                    if (product && product.stock > 0) addToCart(product.id, product.name, product.price, product.stock, false);
                    else alert(product ? 'Out of stock!' : 'Product not found!');
                    closeScanner();
                });
            } else Quagga.start();
        }
        
        function closeScanner() { Quagga.stop(); document.getElementById('scannerModal').style.display = 'none'; }
        
        // History
        function loadHistory() {
            let search = document.getElementById('searchHistory')?.value || '';
            let filter = document.getElementById('historyFilter')?.value || 'today';
            fetch(`../api/cashier_history.php?search=${encodeURIComponent(search)}&filter=${filter}`)
                .then(response => response.json())
                .then(data => {
                    let div = document.getElementById('historyList');
                    if (data.length === 0) { div.innerHTML = '<div style="text-align:center;padding:40px;">No transactions found</div>'; return; }
                    div.innerHTML = data.map(s => `
                        <div class="history-item" onclick="viewSaleDetails(${s.id})">
                            <div><strong>${s.invoice_no}</strong> - ₱${parseFloat(s.total_amount).toLocaleString()}</div>
                            <div>Customer: ${s.customer_name || 'Walk-in'}</div>
                            <div>Items: ${s.items_count || 0} | Cashier: ${s.cashier_name}</div>
                            <div><small>${new Date(s.created_at).toLocaleString()}</small></div>
                        </div>
                    `).join('');
                })
                .catch(error => {
                    console.error('Error loading history:', error);
                    document.getElementById('historyList').innerHTML = '<div style="text-align:center;padding:40px;color:red;">Error loading history</div>';
                });
        }
        
        function viewSaleDetails(id) {
            fetch(`../api/sale_details.php?id=${id}`)
                .then(response => response.json())
                .then(data => {
                    if(data.success) {
                        let saleData = {
                            items: data.items,
                            cashier_name: data.sale.cashier_name,
                            customer_name: data.sale.customer_name,
                            total_amount: parseFloat(data.sale.total_amount),
                            payment_amount: parseFloat(data.sale.payment_amount),
                            discount: { type: 'percent', value: 0 },
                            note: data.sale.notes || ''
                        };
                        showReceipt(saleData, data.sale.invoice_no, parseFloat(data.sale.change_amount));
                    }
                });
        }
        
        function escapeHtml(t) { if(!t) return ''; let d=document.createElement('div'); d.textContent=t; return d.innerHTML; }
        
        // Initialize
        updateHeldCount();
        loadProducts();
    </script>
</body>
</html>