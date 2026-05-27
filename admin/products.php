<?php
require_once '../includes/auth.php';
requireRole('admin');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products Management - 3RJ's Auto Trading</title>
    <link rel="stylesheet" href="../assests/css/products.css">
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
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
                    <div class="stat-card">
                        <i class="fas fa-boxes"></i>
                        <h3 id="totalProducts">0</h3>
                        <p>Total Products</p>
                    </div>
                    <div class="stat-card">
                        <i class="fas fa-chart-line"></i>
                        <h3 id="totalValue">₱0</h3>
                        <p>Total Inventory Value</p>
                    </div>
                    <div class="stat-card">
                        <i class="fas fa-exclamation-triangle"></i>
                        <h3 id="lowStockCount">0</h3>
                        <p>Low Stock Items</p>
                    </div>
                </div>
                
                <div class="section">
                    <h2><i class="fas fa-box"></i> Products Inventory</h2>
                    
                    <!-- View Toggle Buttons -->
                    <div class="view-toggle">
                        <button class="toggle-btn active" onclick="toggleView('table')">
                            <i class="fas fa-table"></i> Table View
                        </button>
                        <button class="toggle-btn" onclick="toggleView('grid')">
                            <i class="fas fa-th-large"></i> Grid View
                        </button>
                    </div>
                    
                    <div class="search-bar">
                        <input type="text" id="searchInput" placeholder="Search products..." onkeyup="searchProducts()">
                        <button class="btn btn-success" onclick="openAddProductModal()">
                            <i class="fas fa-plus"></i> Add New Product
                        </button>
                    </div>
                    
                    <!-- Table View -->
                    <div id="tableView" class="table-view" style="overflow-x: auto;">
                        <table id="productsTable">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Image</th>
                                    <th>Name</th>
                                    <th>Category</th>
                                    <th>Price</th>
                                    <th>Stock</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="productsTableBody"></tbody>
                        </table>
                    </div>
                    
                    <!-- Grid View -->
                    <div id="gridView" class="grid-view">
                        <div id="productsGridBody" class="products-grid"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Product Modal -->
    <div id="productModal" class="modal">
        <div class="modal-content">
            <h3 id="modalTitle">Add New Product</h3>
            <form id="productForm" enctype="multipart/form-data">
                <input type="hidden" id="productId" name="id">
                <div class="form-group">
                    <label>Product Name *</label>
                    <input type="text" id="productName" name="name" required>
                </div>
                <div class="form-group">
                    <label>Category *</label>
                    <select id="productCategory" name="category_id" required>
                        <option value="">Select Category</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Description</label>
                    <textarea id="productDescription" name="description" rows="3"></textarea>
                </div>
                <div class="form-group">
                    <label>Price (₱) *</label>
                    <input type="number" id="productPrice" name="price" step="0.01" required>
                </div>
                <div class="form-group">
                    <label>Stock Quantity *</label>
                    <input type="number" id="productStock" name="stock" required>
                </div>
                <div class="form-group">
                    <label>Minimum Stock Alert</label>
                    <input type="number" id="productMinStock" name="min_stock" value="10">
                </div>
                <div class="form-group">
                    <label>Product Image</label>
                    <input type="file" id="productImage" name="product_image" accept="image/*" capture="environment">
                    <small style="color: #666;">Take a photo or select from gallery</small>
                    <div id="imagePreview"></div>
                </div>
                <button type="submit" class="btn btn-success">Save Product</button>
                <button type="button" class="btn" onclick="closeModal()">Cancel</button>
            </form>
        </div>
    </div>
    
    <script>
        let categories = [];
        let products = [];
        let currentView = 'table';
        
        // Load categories
        function loadCategories() {
            fetch('../api/categories.php')
                .then(res => res.json())
                .then(data => {
                    categories = data;
                    const select = document.getElementById('productCategory');
                    select.innerHTML = '<option value="">Select Category</option>';
                    categories.forEach(cat => {
                        if (cat.status === 'active') {
                            select.innerHTML += `<option value="${cat.id}">${escapeHtml(cat.name)}</option>`;
                        }
                    });
                })
                .catch(error => console.error('Error loading categories:', error));
        }
        
        // Load products
        function loadProducts() {
            fetch('../api/products.php')
                .then(res => res.json())
                .then(data => {
                    products = data;
                    updateStats();
                    renderTableView();
                    renderGridView();
                })
                .catch(error => console.error('Error loading products:', error));
        }
        
        function searchProducts() {
            const searchTerm = document.getElementById('searchInput').value.toLowerCase();
            const filtered = products.filter(p => 
                p.name.toLowerCase().includes(searchTerm) || 
                (p.category_name && p.category_name.toLowerCase().includes(searchTerm))
            );
            
            renderTableView(filtered);
            renderGridView(filtered);
        }
        
        function updateStats() {
            document.getElementById('totalProducts').innerText = products.length;
            const totalValue = products.reduce((sum, p) => sum + (parseFloat(p.price) * parseInt(p.stock)), 0);
            document.getElementById('totalValue').innerText = '₱' + totalValue.toLocaleString();
            const lowStock = products.filter(p => p.stock <= p.min_stock).length;
            document.getElementById('lowStockCount').innerText = lowStock;
        }
        
        function renderTableView(filteredProducts = null) {
            const data = filteredProducts || products;
            const tbody = document.getElementById('productsTableBody');
            tbody.innerHTML = data.map(p => `
                <tr>
                    <td>${p.id}</td>
                    <td>${p.image ? `<img src="../${p.image}" style="width: 50px; height: 50px; object-fit: cover; border-radius: 5px;">` : '<i class="fas fa-image" style="font-size: 30px; color: #ccc;"></i>'}
                    <td><strong>${escapeHtml(p.name)}</strong></td>
                    <td>${escapeHtml(p.category_name || 'Uncategorized')}</td>
                    <td>₱${parseFloat(p.price).toLocaleString()}</td>
                    <td>${p.stock}</td>
                    <td>${getStockBadge(p.stock, p.min_stock)}</td>
                    <td>
                        <button class="btn btn-warning" onclick="editProduct(${p.id})" style="padding: 5px 10px;">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="btn btn-danger" onclick="deleteProduct(${p.id})" style="padding: 5px 10px;">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
            `).join('');
        }
        
        function renderGridView(filteredProducts = null) {
            const data = filteredProducts || products;
            const gridBody = document.getElementById('productsGridBody');
            gridBody.innerHTML = data.map(p => `
                <div class="product-card">
                    <div class="product-image">
                        ${p.image ? `<img src="../${p.image}" alt="${escapeHtml(p.name)}">` : '<i class="fas fa-box"></i>'}
                    </div>
                    <h3>${escapeHtml(p.name)}</h3>
                    <div class="product-category"><i class="fas fa-tag"></i> ${escapeHtml(p.category_name || 'Uncategorized')}</div>
                    <div class="product-price">₱${parseFloat(p.price).toLocaleString()}</div>
                    <div>Stock: ${p.stock} units</div>
                    ${getStockBadge(p.stock, p.min_stock)}
                    <div class="product-actions">
                        <button class="btn btn-warning" onclick="editProduct(${p.id})" style="flex: 1;">
                            <i class="fas fa-edit"></i> Edit
                        </button>
                        <button class="btn btn-danger" onclick="deleteProduct(${p.id})" style="flex: 1;">
                            <i class="fas fa-trash"></i> Delete
                        </button>
                    </div>
                </div>
            `).join('');
        }
        
        function getStockBadge(stock, minStock) {
            if (stock <= 0) return '<span class="product-stock stock-out">❌ Out of Stock</span>';
            if (stock <= minStock) return '<span class="product-stock stock-low">⚠ Low Stock (' + stock + ' left)</span>';
            return '<span class="product-stock stock-high">✓ In Stock</span>';
        }
        
        function toggleView(view) {
            currentView = view;
            const tableView = document.getElementById('tableView');
            const gridView = document.getElementById('gridView');
            const toggleBtns = document.querySelectorAll('.toggle-btn');
            
            if (view === 'table') {
                tableView.style.display = 'block';
                gridView.style.display = 'none';
                toggleBtns[0].classList.add('active');
                toggleBtns[1].classList.remove('active');
            } else {
                tableView.style.display = 'none';
                gridView.style.display = 'block';
                toggleBtns[0].classList.remove('active');
                toggleBtns[1].classList.add('active');
            }
        }
        
        // Image preview
        document.getElementById('productImage').addEventListener('change', function(e) {
            const preview = document.getElementById('imagePreview');
            preview.innerHTML = '';
            if (this.files && this.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.innerHTML = `<img src="${e.target.result}" class="preview-image">`;
                };
                reader.readAsDataURL(this.files[0]);
            }
        });
        
        function openAddProductModal() {
            document.getElementById('modalTitle').innerText = 'Add New Product';
            document.getElementById('productForm').reset();
            document.getElementById('productId').value = '';
            document.getElementById('imagePreview').innerHTML = '';
            document.getElementById('productModal').style.display = 'flex';
        }
        
        function editProduct(id) {
            const product = products.find(p => p.id == id);
            if (product) {
                document.getElementById('modalTitle').innerText = 'Edit Product';
                document.getElementById('productId').value = product.id;
                document.getElementById('productName').value = product.name;
                document.getElementById('productCategory').value = product.category_id;
                document.getElementById('productDescription').value = product.description || '';
                document.getElementById('productPrice').value = product.price;
                document.getElementById('productStock').value = product.stock;
                document.getElementById('productMinStock').value = product.min_stock;
                if (product.image) {
                    document.getElementById('imagePreview').innerHTML = `<img src="../${product.image}" class="preview-image">`;
                }
                document.getElementById('productModal').style.display = 'flex';
            }
        }
        
        function deleteProduct(id) {
            if (confirm('Are you sure you want to delete this product?')) {
                fetch('../api/delete/delete_product.php', {
                    method: 'POST',
                    body: JSON.stringify({id: id}),
                    headers: {'Content-Type': 'application/json'}
                })
                .then(res => res.json())
                .then(result => {
                    if (result.success) {
                        loadProducts();
                        alert('Product deleted successfully!');
                    } else {
                        alert('Error: ' + result.message);
                    }
                })
                .catch(error => {
                    alert('Error deleting product');
                });
            }
        }
        
        document.getElementById('productForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            const id = document.getElementById('productId').value;
            const url = id ? '../api/update/update_product.php' : '../api/add/add_product.php';
            
            fetch(url, {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(result => {
                if (result.success) {
                    closeModal();
                    loadProducts();
                    alert(result.message);
                } else {
                    alert('Error: ' + result.message);
                }
            })
            .catch(error => {
                alert('Error saving product: ' + error);
            });
        });
        
        function closeModal() {
            document.getElementById('productModal').style.display = 'none';
        }
        
        function escapeHtml(text) {
            if (!text) return '';
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }
        
        // Initialize
        loadCategories();
        loadProducts();
        
        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('productModal');
            if (event.target === modal) {
                closeModal();
            }
        }
    </script>
</body>
</html>