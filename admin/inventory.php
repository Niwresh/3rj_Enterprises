<?php
require_once '../includes/auth.php';
requireRole('admin');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory Management - 3RJ's Auto Trading</title>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; background: #f5f7fa; overflow-x: hidden; }
        
        .main-content { margin-left: 280px; transition: all 0.3s ease; min-height: 100vh; }
        .top-navbar { background: white; padding: 15px 30px; display: flex; justify-content: flex-end; align-items: center; box-shadow: 0 2px 10px rgba(0,0,0,0.05); position: sticky; top: 0; z-index: 999; }
        .user-info { display: flex; align-items: center; gap: 20px; }
        .user-info span { color: #333; font-weight: 500; }
        .logout-btn { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 8px 20px; border-radius: 8px; color: white; text-decoration: none; transition: 0.3s; }
        .content-area { padding: 30px; }
        .container { max-width: 1400px; margin: 0 auto; }
        
        .action-bar { display: flex; gap: 15px; margin-bottom: 20px; flex-wrap: wrap; }
        .action-btn { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border: none; padding: 10px 20px; border-radius: 8px; cursor: pointer; font-size: 14px; font-weight: 500; transition: 0.3s; }
        .action-btn:hover { transform: translateY(-2px); }
        
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 30px; }
        .stat-card { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 20px; border-radius: 15px; text-align: center; }
        .stat-card i { font-size: 30px; margin-bottom: 10px; }
        .stat-card h3 { font-size: 28px; margin: 10px 0; }
        
        .add-product-btn { background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); color: white; border: none; padding: 12px 25px; border-radius: 8px; cursor: pointer; font-size: 16px; font-weight: 600; margin-bottom: 20px; transition: 0.3s; }
        .add-product-btn:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(17, 153, 142, 0.4); }
        
        .form-section { background: white; border-radius: 15px; padding: 25px; margin-bottom: 30px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); display: none; }
        .form-section.show { display: block; }
        .form-section h2 { margin-bottom: 20px; color: #333; border-left: 4px solid #11998e; padding-left: 15px; }
        .form-row { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-bottom: 20px; }
        .form-group { margin-bottom: 15px; }
        .form-group label { font-weight: 500; display: block; margin-bottom: 5px; color: #333; }
        .form-group input, .form-group select, .form-group textarea { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; font-family: 'Poppins', sans-serif; font-size: 14px; }
        .form-group input:focus, .form-group select:focus { outline: none; border-color: #11998e; }
        
        .btn { background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); color: white; border: none; padding: 12px 25px; border-radius: 8px; cursor: pointer; font-size: 14px; font-weight: 600; transition: 0.3s; }
        .btn-danger { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); }
        .btn-warning { background: linear-gradient(135deg, #f39c12 0%, #e74c3c 100%); }
        .btn-secondary { background: #666; }
        .btn-sm { padding: 5px 10px; font-size: 12px; }
        .close-form { background: #999; margin-left: 10px; }
        
        .view-toggle { margin-bottom: 20px; display: flex; gap: 10px; }
        .toggle-btn { padding: 8px 20px; background: #e0e0e0; border: none; border-radius: 8px; cursor: pointer; transition: 0.3s; }
        .toggle-btn.active { background: #667eea; color: white; }
        
        .products-section { background: white; border-radius: 15px; padding: 25px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .products-section h2 { margin-bottom: 20px; color: #333; border-left: 4px solid #667eea; padding-left: 15px; }
        
        .search-bar { margin-bottom: 20px; display: flex; gap: 10px; flex-wrap: wrap; }
        .search-bar input { flex: 1; padding: 12px; border: 1px solid #ddd; border-radius: 8px; font-size: 14px; }
        
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #e0e0e0; }
        th { background: #f8f9fa; font-weight: 600; color: #555; }
        
        /* STOCK ALERT STYLES - ADDED */
        .stock-critical-row { background-color: #ffebee !important; border-left: 4px solid #f44336; }
        .stock-critical-row td { background-color: #ffebee; }
        
        .stock-low-row { background-color: #fff8e1 !important; border-left: 4px solid #ff9800; }
        .stock-low-row td { background-color: #fff8e1; }
        
        .stock-badge-critical { background: #f44336; color: white; padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: bold; display: inline-block; }
        .stock-badge-low { background: #ff9800; color: white; padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: bold; display: inline-block; }
        .stock-badge-normal { background: #4caf50; color: white; padding: 4px 10px; border-radius: 20px; font-size: 12px; display: inline-block; }
        /* END STOCK ALERT STYLES */
        
        .products-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 20px; margin-top: 20px; }
        .product-card { background: #f8f9fa; border-radius: 10px; padding: 15px; transition: 0.3s; border: 1px solid #e0e0e0; position: relative; }
        .product-card:hover { transform: translateY(-3px); box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        
        /* STOCK ALERT CARD STYLES - ADDED */
        .product-card.stock-critical-card { background: #ffebee; border: 2px solid #f44336; }
        .product-card.stock-low-card { background: #fff8e1; border: 2px solid #ff9800; }
        
        .stock-alert-ribbon { position: absolute; top: 10px; right: 10px; padding: 4px 10px; border-radius: 20px; font-size: 11px; font-weight: bold; color: white; }
        .stock-alert-ribbon.critical { background: #f44336; }
        .stock-alert-ribbon.low { background: #ff9800; }
        /* END STOCK ALERT CARD STYLES */
        
        .product-card .product-image { width: 100%; height: 150px; object-fit: cover; border-radius: 8px; margin-bottom: 10px; background: #e0e0e0; display: flex; align-items: center; justify-content: center; }
        .product-card .product-image i { font-size: 48px; color: #999; }
        .product-card h3 { font-size: 16px; margin-bottom: 5px; }
        .product-card .product-price { font-size: 20px; color: #f39c12; font-weight: bold; }
        .product-card .product-stock { font-size: 12px; color: #666; margin-top: 5px; }
        
        .modal { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); justify-content: center; align-items: center; z-index: 2000; }
        .modal-content { background: white; padding: 30px; border-radius: 15px; width: 90%; max-width: 600px; max-height: 80vh; overflow-y: auto; }
        
        .status-badge { display: inline-block; padding: 3px 10px; border-radius: 20px; font-size: 12px; }
        .status-active { background: #d4edda; color: #155724; }
        
        .table-view { display: block; }
        .grid-view { display: none; }
        
        .quick-add-row { display: flex; gap: 10px; margin-top: 5px; }
        .quick-add-btn { background: #11998e; color: white; border: none; padding: 8px 15px; border-radius: 5px; cursor: pointer; font-size: 12px; }
        
        @media (max-width: 768px) { .main-content { margin-left: 0; } .form-row { grid-template-columns: 1fr; } th, td { padding: 8px; font-size: 12px; } }
    </style>
</head>
<body>
    <?php include_once 'includes/sidebar.php'; ?>
    
    <div class="main-content">
        <div class="top-navbar">
            <div></div>
            <div class="user-info">
                <span><i class="fas fa-user-shield"></i> <?php echo htmlspecialchars($_SESSION['full_name']); ?></span>
                <a href="../logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>
        
        <div class="content-area">
            <div class="container">
                <div class="stats-grid">
                    <div class="stat-card"><i class="fas fa-boxes"></i><h3 id="totalProducts">0</h3><p>Total Products</p></div>
                    <div class="stat-card"><i class="fas fa-chart-line"></i><h3 id="totalValue">₱0</h3><p>Inventory Value</p></div>
                    <div class="stat-card"><i class="fas fa-exclamation-triangle"></i><h3 id="lowStockCount">0</h3><p>Low Stock</p></div>
                </div>
                
                <div class="action-bar">
                    <button class="action-btn" onclick="openCategoryModal()"><i class="fas fa-tags"></i> Manage Categories</button>
                </div>
                
                <button class="add-product-btn" onclick="toggleForm()">
                    <i class="fas fa-plus"></i> Add New Product
                </button>
                
                <div id="addProductForm" class="form-section">
                    <h2><i class="fas fa-plus-circle"></i> Add New Product</h2>
                    <form id="productForm" enctype="multipart/form-data">
                        <div class="form-row">
                            <div class="form-group">
                                <label>Product Name *</label>
                                <input type="text" id="productName" name="name" required placeholder="e.g., Brake Pad">
                            </div>
                            <div class="form-group">
                                <label>Category *</label>
                                <div class="quick-add-row">
                                    <select id="categoryId" name="category_id" required style="flex:1">
                                        <option value="">Select Category</option>
                                    </select>
                                    <button type="button" class="quick-add-btn" onclick="quickAddCategory()">+ Add</button>
                                </div>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Price (₱) *</label>
                                <input type="number" id="price" name="price" step="0.01" required placeholder="Selling price">
                            </div>
                            <div class="form-group">
                                <label>Stock *</label>
                                <input type="number" id="stock" name="stock" required placeholder="Quantity">
                            </div>
                            <div class="form-group">
                                <label>Minimum Stock Alert</label>
                                <input type="number" id="minStock" name="min_stock" value="10" placeholder="Low stock threshold">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Description</label>
                                <textarea id="description" name="description" rows="2" placeholder="Product description (optional)"></textarea>
                            </div>
                            <div class="form-group">
                                <label>Product Image</label>
                                <input type="file" id="productImage" name="image" accept="image/*">
                                <div id="imagePreview" style="margin-top: 10px;"></div>
                            </div>
                        </div>
                        <button type="submit" class="btn"><i class="fas fa-save"></i> Save Product</button>
                        <button type="button" class="btn close-form" onclick="toggleForm()"><i class="fas fa-times"></i> Cancel</button>
                    </form>
                </div>
                
                <div class="products-section">
                    <h2><i class="fas fa-boxes"></i> Products Inventory</h2>
                    
                    <div class="view-toggle">
                        <button class="toggle-btn active" onclick="toggleView('table')"><i class="fas fa-table"></i> Table View</button>
                        <button class="toggle-btn" onclick="toggleView('grid')"><i class="fas fa-th-large"></i> Grid View</button>
                    </div>
                    
                    <div class="search-bar">
                        <input type="text" id="searchInput" placeholder="Search by product name or category..." onkeyup="loadProducts()">
                    </div>
                    
                    <div id="tableView" class="table-view">
                        <div style="overflow-x: auto;">
                            <table>
                                <thead>
                                    <tr><th>Image</th><th>Product</th><th>Category</th><th>Price</th><th>Stock</th><th>Status</th><th>Actions</th></tr>
                                </thead>
                                <tbody id="productsTableBody"></tbody>
                             </table>
                        </div>
                    </div>
                    
                    <div id="gridView" class="grid-view">
                        <div id="productsGridBody" class="products-grid"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div id="editModal" class="modal">
        <div class="modal-content">
            <h3>Edit Product</h3>
            <form id="editForm" enctype="multipart/form-data">
                <input type="hidden" id="editId">
                <div class="form-group"><label>Product Name</label><input type="text" id="editName" required></div>
                <div class="form-group"><label>Category</label><select id="editCategoryId" required></select></div>
                <div class="form-group"><label>Price</label><input type="number" id="editPrice" step="0.01" required></div>
                <div class="form-group"><label>Stock</label><input type="number" id="editStock" required></div>
                <div class="form-group"><label>Min Stock</label><input type="number" id="editMinStock" required></div>
                <div class="form-group"><label>Description</label><textarea id="editDescription" rows="2"></textarea></div>
                <div class="form-group"><label>New Image</label><input type="file" id="editImage" accept="image/*"></div>
                <button type="submit" class="btn">Update</button>
                <button type="button" class="btn-secondary" onclick="closeEditModal()">Cancel</button>
            </form>
        </div>
    </div>
    
    <div id="categoryListModal" class="modal">
        <div class="modal-content" style="max-width: 500px;">
            <h3><i class="fas fa-tags"></i> Manage Categories</h3>
            <div style="margin-bottom: 15px; display: flex; gap: 10px;">
                <input type="text" id="newCategoryName" placeholder="New category name" style="flex:1; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
                <button class="btn-success" onclick="addNewCategory()" style="padding: 10px 20px;">Add</button>
            </div>
            <div style="overflow-x: auto; max-height: 400px; overflow-y: auto;">
                <table style="width:100%">
                    <thead><tr><th>ID</th><th>Category Name</th><th>Actions</th></tr></thead>
                    <tbody id="categoryListBody"></tbody>
                </table>
            </div>
            <button class="btn-secondary" onclick="closeCategoryModal()" style="margin-top:15px;">Close</button>
        </div>
    </div>
    
    <script>
        let allProducts = [];
        let currentView = 'table';
        const LOW_STOCK_THRESHOLD = 3; // ADDED: Fixed threshold for stock alerts
        
        function toggleForm() {
            let form = document.getElementById('addProductForm');
            form.classList.toggle('show');
            if(!form.classList.contains('show')) {
                document.getElementById('productForm').reset();
                document.getElementById('imagePreview').innerHTML = '';
            }
        }
        
        function loadDropdowns() {
            fetch('../api/categories.php')
                .then(r => r.json())
                .then(data => {
                    let select = document.getElementById('categoryId');
                    select.innerHTML = '<option value="">Select Category</option>';
                    data.forEach(c => { if(c.status === 'active') select.innerHTML += `<option value="${c.id}">${escapeHtml(c.name)}</option>`; });
                    
                    let editSelect = document.getElementById('editCategoryId');
                    editSelect.innerHTML = '';
                    data.forEach(c => { editSelect.innerHTML += `<option value="${c.id}">${escapeHtml(c.name)}</option>`; });
                })
                .catch(error => console.error('Error loading categories:', error));
        }
        
        function loadProducts() {
            let search = document.getElementById('searchInput').value.toLowerCase();
            fetch('../api/products.php')
                .then(r => r.json())
                .then(data => {
                    allProducts = data;
                    let filtered = data.filter(p => 
                        p.name?.toLowerCase().includes(search) || 
                        p.category_name?.toLowerCase().includes(search)
                    );
                    
                    document.getElementById('totalProducts').innerText = filtered.length;
                    let totalValue = filtered.reduce((s, p) => s + (parseFloat(p.price) * parseInt(p.stock)), 0);
                    document.getElementById('totalValue').innerHTML = '₱' + totalValue.toLocaleString();
                    
                    // MODIFIED: Use fixed threshold of 3 for low stock count
                    let lowStock = filtered.filter(p => p.stock <= LOW_STOCK_THRESHOLD && p.stock > 0).length;
                    let outOfStock = filtered.filter(p => p.stock <= 0).length;
                    document.getElementById('lowStockCount').innerText = lowStock + outOfStock;
                    
                    renderTableView(filtered);
                    renderGridView(filtered);
                })
                .catch(error => {
                    console.error('Error loading products:', error);
                    document.getElementById('productsTableBody').innerHTML = '<tr><td colspan="7" style="text-align:center; padding:40px;">Error loading products. Please check the API.</td></tr>';
                });
        }
        
        // MODIFIED: Added stock alert classes to table rows
        function renderTableView(products) {
            let tbody = document.getElementById('productsTableBody');
            if(products.length === 0) {
                tbody.innerHTML = '<tr><td colspan="7" style="text-align:center; padding:40px;">No products found. Click "Add New Product" to get started!</td></tr>';
                return;
            }
            tbody.innerHTML = products.map(p => {
                let imageHtml = '';
                if (p.image && p.image !== '') {
                    imageHtml = `<img src="../${p.image}" style="width:50px;height:50px;object-fit:cover;border-radius:5px;" 
                         onerror="this.style.display='none'; this.parentElement.innerHTML='<i class=\'fas fa-box\' style=\'font-size:24px;color:#ccc;\'></i>';">`;
                } else {
                    imageHtml = '<i class="fas fa-box" style="font-size:24px;color:#ccc;"></i>';
                }
                
                // ADDED: Determine stock alert class and badge
                let isOutOfStock = p.stock <= 0;
                let isLowStock = p.stock <= LOW_STOCK_THRESHOLD && p.stock > 0;
                let rowClass = '';
                let stockBadgeHtml = '';
                
                if(isOutOfStock) {
                    rowClass = 'stock-critical-row';
                    stockBadgeHtml = '<span class="stock-badge-critical"><i class="fas fa-times-circle"></i> OUT OF STOCK</span>';
                } else if(isLowStock) {
                    rowClass = 'stock-low-row';
                    stockBadgeHtml = `<span class="stock-badge-low"><i class="fas fa-exclamation-triangle"></i> LOW STOCK (${p.stock} left)</span>`;
                } else {
                    stockBadgeHtml = `<span class="stock-badge-normal"><i class="fas fa-check-circle"></i> In Stock</span>`;
                }
                
                return `
                    <tr class="${rowClass}">
                        <td><div style="width:50px;height:50px;display:flex;align-items:center;justify-content:center;background:#f0f0f0;border-radius:8px;">${imageHtml}</div></td>
                        <td><strong>${escapeHtml(p.name || '-')}</strong></td>
                        <td>${escapeHtml(p.category_name || '-')}</td>
                        <td>₱${parseFloat(p.price).toLocaleString()}</td>
                        <td>${p.stock}</td>
                        <td>${stockBadgeHtml}</td>
                        <td>
                            <button class="btn-warning btn-sm" onclick="editProduct(${p.id})"><i class="fas fa-edit"></i></button>
                            <button class="btn-danger btn-sm" onclick="deleteProduct(${p.id})"><i class="fas fa-trash"></i></button>
                        </td>
                    </tr>
                `;
            }).join('');
        }
        
        // MODIFIED: Added stock alert classes to grid cards
        function renderGridView(products) {
            let grid = document.getElementById('productsGridBody');
            if(products.length === 0) {
                grid.innerHTML = '<div style="text-align:center; padding:40px;">No products found. Click "Add New Product" to get started!</div>';
                return;
            }
            grid.innerHTML = products.map(p => {
                let imageHtml = '';
                if (p.image && p.image !== '') {
                    let imgPath = p.image;
                    if (imgPath.startsWith('../')) {
                        imgPath = imgPath.substring(3);
                    }
                    if (!imgPath.startsWith('uploads/') && !imgPath.startsWith('/uploads/')) {
                        imgPath = 'uploads/products/' + imgPath.split('/').pop();
                    }
                    imageHtml = `<img src="../${imgPath}" style="width:100%;height:100%;object-fit:cover;" onerror="this.src='../uploads/products/placeholder.png'; this.parentElement.innerHTML='<i class=\'fas fa-box\'></i>';">`;
                } else {
                    imageHtml = '<i class="fas fa-box"></i>';
                }
                
                // ADDED: Determine stock alert classes for cards
                let isOutOfStock = p.stock <= 0;
                let isLowStock = p.stock <= LOW_STOCK_THRESHOLD && p.stock > 0;
                let cardClass = '';
                let ribbonHtml = '';
                
                if(isOutOfStock) {
                    cardClass = 'stock-critical-card';
                    ribbonHtml = '<div class="stock-alert-ribbon critical"><i class="fas fa-times-circle"></i> OUT OF STOCK</div>';
                } else if(isLowStock) {
                    cardClass = 'stock-low-card';
                    ribbonHtml = `<div class="stock-alert-ribbon low"><i class="fas fa-exclamation-triangle"></i> LOW STOCK</div>`;
                }
                
                // ADDED: Stock text color indicator
                let stockTextColor = isOutOfStock ? 'color: #f44336; font-weight: bold;' : (isLowStock ? 'color: #ff9800; font-weight: bold;' : 'color: #666;');
                
                return `
                    <div class="product-card ${cardClass}">
                        ${ribbonHtml}
                        <div class="product-image">
                            ${imageHtml}
                        </div>
                        <h3>${escapeHtml(p.name || '-')}</h3>
                        <div><small>${escapeHtml(p.category_name || '-')}</small></div>
                        <div class="product-price">₱${parseFloat(p.price).toLocaleString()}</div>
                        <div class="product-stock" style="${stockTextColor}">Stock: ${p.stock} units ${isLowStock ? '- RUNNING LOW!' : ''} ${isOutOfStock ? '- OUT OF STOCK!' : ''}</div>
                        <div style="margin-top:10px; display:flex; gap:5px;">
                            <button class="btn-warning btn-sm" onclick="editProduct(${p.id})" style="flex:1;"><i class="fas fa-edit"></i> Edit</button>
                            <button class="btn-danger btn-sm" onclick="deleteProduct(${p.id})" style="flex:1;"><i class="fas fa-trash"></i> Delete</button>
                        </div>
                    </div>
                `;
            }).join('');
        }
        
        function toggleView(view) {
            currentView = view;
            let tableView = document.getElementById('tableView');
            let gridView = document.getElementById('gridView');
            let btns = document.querySelectorAll('.toggle-btn');
            
            if(view === 'table') {
                tableView.style.display = 'block';
                gridView.style.display = 'none';
                btns[0].classList.add('active');
                btns[1].classList.remove('active');
            } else {
                tableView.style.display = 'none';
                gridView.style.display = 'block';
                btns[0].classList.remove('active');
                btns[1].classList.add('active');
            }
        }
        
        document.getElementById('productImage').addEventListener('change', function(e) {
            let preview = document.getElementById('imagePreview');
            preview.innerHTML = '';
            if(this.files && this.files[0]) {
                let reader = new FileReader();
                reader.onload = function(e) { preview.innerHTML = '<img src="' + e.target.result + '" style="max-width: 100px; border-radius: 8px;">'; };
                reader.readAsDataURL(this.files[0]);
            }
        });
        
        document.getElementById('productForm').addEventListener('submit', function(e) {
            e.preventDefault();
            let formData = new FormData(this);
            
            fetch('../api/add_product.php', { method: 'POST', body: formData })
                .then(r => r.json())
                .then(result => {
                    if(result.success) {
                        alert('Product added successfully!');
                        document.getElementById('productForm').reset();
                        document.getElementById('imagePreview').innerHTML = '';
                        toggleForm();
                        loadProducts();
                        loadDropdowns();
                    } else {
                        alert('Error: ' + result.message);
                    }
                })
                .catch(error => alert('Error: ' + error));
        });
        
        function editProduct(id) {
            let product = allProducts.find(p => p.id == id);
            if(product) {
                document.getElementById('editId').value = product.id;
                document.getElementById('editName').value = product.name;
                document.getElementById('editPrice').value = product.price;
                document.getElementById('editStock').value = product.stock;
                document.getElementById('editMinStock').value = product.min_stock || 10;
                document.getElementById('editDescription').value = product.description || '';
                document.getElementById('editCategoryId').value = product.category_id;
                document.getElementById('editModal').style.display = 'flex';
            }
        }
        
        document.getElementById('editForm').addEventListener('submit', function(e) {
            e.preventDefault();
            let formData = new FormData();
            formData.append('id', document.getElementById('editId').value);
            formData.append('name', document.getElementById('editName').value);
            formData.append('category_id', document.getElementById('editCategoryId').value);
            formData.append('price', document.getElementById('editPrice').value);
            formData.append('stock', document.getElementById('editStock').value);
            formData.append('min_stock', document.getElementById('editMinStock').value);
            formData.append('description', document.getElementById('editDescription').value);
            
            let imageFile = document.getElementById('editImage').files[0];
            if(imageFile) formData.append('image', imageFile);
            
            fetch('../api/update_product.php', { method: 'POST', body: formData })
                .then(r => r.json())
                .then(result => {
                    if(result.success) {
                        alert('Product updated!');
                        closeEditModal();
                        loadProducts();
                    } else {
                        alert('Error: ' + result.message);
                    }
                });
        });
        
        function deleteProduct(id) {
            if(confirm('Are you sure you want to delete this product?')) {
                fetch('../api/delete_product.php', {
                    method: 'POST',
                    body: JSON.stringify({id: id}),
                    headers: { 'Content-Type': 'application/json' }
                })
                .then(r => r.json())
                .then(result => {
                    if(result.success) {
                        alert('Product deleted!');
                        loadProducts();
                    } else {
                        alert('Error: ' + result.message);
                    }
                });
            }
        }
        
        // Category Management
        function openCategoryModal() {
            loadCategoryList();
            document.getElementById('categoryListModal').style.display = 'flex';
        }
        
        function loadCategoryList() {
            fetch('../api/categories.php')
                .then(r => r.json())
                .then(data => {
                    let tbody = document.getElementById('categoryListBody');
                    if(data.length === 0) {
                        tbody.innerHTML = '<tr><td colspan="3" style="text-align:center">No categories found.</td></tr>';
                        return;
                    }
                    tbody.innerHTML = data.map(c => `
                        <tr>
                            <td>${c.id}</td>
                            <td><strong>${escapeHtml(c.name)}</strong></td>
                            <td>
                                <button class="btn-warning btn-sm" onclick="editCategoryItem(${c.id}, '${escapeHtml(c.name)}')"><i class="fas fa-edit"></i></button>
                                <button class="btn-danger btn-sm" onclick="deleteCategoryItem(${c.id})"><i class="fas fa-trash"></i></button>
                            </td>
                        </tr>
                    `).join('');
                });
        }
        
        function addNewCategory() {
            let name = document.getElementById('newCategoryName').value.trim();
            if(!name) { alert('Enter category name'); return; }
            
            fetch('../api/add_category.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ name: name, description: '', status: 'active' })
            })
            .then(r => r.json())
            .then(result => {
                if(result.success) {
                    alert('Category added!');
                    document.getElementById('newCategoryName').value = '';
                    loadCategoryList();
                    loadDropdowns();
                } else {
                    alert('Error: ' + result.message);
                }
            });
        }
        
        function editCategoryItem(id, currentName) {
            let newName = prompt('Enter new category name:', currentName);
            if(newName && newName.trim()) {
                fetch('../api/update_category.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ id: id, name: newName.trim(), description: '', status: 'active' })
                })
                .then(r => r.json())
                .then(result => {
                    if(result.success) {
                        alert('Category updated!');
                        loadCategoryList();
                        loadDropdowns();
                    } else {
                        alert('Error: ' + result.message);
                    }
                });
            }
        }
        
        function deleteCategoryItem(id) {
            if(confirm('Delete this category? Products in this category will be affected.')) {
                fetch('../api/delete_category.php', {
                    method: 'POST',
                    body: JSON.stringify({ id: id }),
                    headers: { 'Content-Type': 'application/json' }
                })
                .then(r => r.json())
                .then(result => {
                    if(result.success) {
                        alert('Category deleted!');
                        loadCategoryList();
                        loadDropdowns();
                        loadProducts();
                    } else {
                        alert('Error: ' + result.message);
                    }
                });
            }
        }
        
        function quickAddCategory() {
            let name = prompt('Enter new category name:');
            if(name && name.trim()) {
                fetch('../api/add_category.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ name: name.trim(), description: '', status: 'active' })
                })
                .then(r => r.json())
                .then(result => {
                    if(result.success) {
                        alert('Category added! You can now select it from the dropdown.');
                        loadDropdowns();
                    } else {
                        alert('Error: ' + result.message);
                    }
                });
            }
        }
        
        function closeEditModal() { document.getElementById('editModal').style.display = 'none'; }
        function closeCategoryModal() { document.getElementById('categoryListModal').style.display = 'none'; }
        
        function escapeHtml(t) { if(!t) return ''; let d = document.createElement('div'); d.textContent = t; return d.innerHTML; }
        
        loadDropdowns();
        loadProducts();
        
        window.onclick = function(event) { 
            if(event.target === document.getElementById('editModal')) closeEditModal();
            if(event.target === document.getElementById('categoryListModal')) closeCategoryModal();
        }
    </script>
</body> 
</html>