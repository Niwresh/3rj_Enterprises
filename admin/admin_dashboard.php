<?php
require_once '../includes/auth.php';
requireRole('admin');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - 3RJ's Auto Trading</title>
    <link rel="stylesheet" href="../assests/css/admin.css">
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
</head>
<body>
    <?php include_once 'includes/sidebar.php'; ?>
    
    <div class="main-content">
        <div class="top-navbar">
            <button class="hamburger" onclick="toggleSidebar()">
                <i class="fas fa-bars"></i>
            </button>
            <div class="user-info">
                <span><i class="fas fa-user-shield"></i> <?php echo htmlspecialchars($_SESSION['full_name']); ?></span>
                <a href="../logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>
        
        <div class="content-area">
            <div class="container">
                <!-- Welcome Card -->
                <div class="welcome-card">
                    <h1>Welcome to Admin Dashboard</h1>
                    <p>Inventory Monitoring & Stock Management System</p>
                </div>
                
                <!-- Alert Banner for Low Stock -->
                <div id="alertBanner" class="alert-banner">
                    <i class="fas fa-exclamation-triangle"></i> 
                    <span id="alertMessage"></span>
                </div>
                
                <!-- Statistics Cards -->
                <div class="stats-grid">
                    <div class="stat-card">
                        <i class="fas fa-boxes"></i>
                        <h3 id="totalProducts">0</h3>
                        <p>Total Products</p>
                    </div>
                    <div class="stat-card">
                        <i class="fas fa-chart-line"></i>
                        <h3 id="totalStockValue">₱0</h3>
                        <p>Inventory Value</p>
                    </div>
                    <div class="stat-card">
                        <i class="fas fa-exclamation-triangle"></i>
                        <h3 id="lowStockCount">0</h3>
                        <p>Low Stock Items</p>
                    </div>
                    <div class="stat-card">
                        <i class="fas fa-chart-simple"></i>
                        <h3 id="todaySales">₱0</h3>
                        <p>Today's Sales</p>
                    </div>
                </div>
                
                <!-- Products Grid Section -->
                <h2 class="section-title"><i class="fas fa-box"></i> Products Inventory</h2>
                
                <div class="search-bar">
                    <input type="text" id="searchInput" placeholder="Search products..." onkeyup="loadProducts()">
                    <select id="categoryFilter" onchange="loadProducts()">
                        <option value="">All Categories</option>
                    </select>
                </div>
                
                <div id="productsGrid" class="products-grid">
                    <div style="text-align: center; padding: 40px;">Loading products...</div>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        let allProducts = [];
        const LOW_STOCK_THRESHOLD = 3; // FIXED: Set threshold to 3 units
        
        // Load categories for filter
        function loadCategories() {
            fetch('../api/categories.php')
                .then(response => {
                    if (!response.ok) throw new Error('HTTP ' + response.status);
                    return response.json();
                })
                .then(data => {
                    const filter = document.getElementById('categoryFilter');
                    filter.innerHTML = '<option value="">All Categories</option>';
                    if (Array.isArray(data)) {
                        data.forEach(cat => {
                            if(cat.status === 'active') {
                                filter.innerHTML += `<option value="${cat.id}">${escapeHtml(cat.name)}</option>`;
                            }
                        });
                    }
                })
                .catch(error => {
                    console.error('Error loading categories:', error);
                });
        }
        
        // Load products and sort by stock (lowest first)
        function loadProducts() {
            const searchTerm = document.getElementById('searchInput').value.toLowerCase();
            const categoryId = document.getElementById('categoryFilter').value;
            
            fetch('../api/products.php')
                .then(response => {
                    if (!response.ok) throw new Error('HTTP ' + response.status);
                    return response.json();
                })
                .then(data => {
                    if (data.error) {
                        console.error('API Error:', data.error);
                        document.getElementById('productsGrid').innerHTML = '<div style="text-align:center; padding:40px; color:red;">Error: ' + data.error + '</div>';
                        return;
                    }
                    
                    // Filter products (only show active products)
                    let filtered = data.filter(p => 
                        p.status === 'active' &&
                        p.name?.toLowerCase().includes(searchTerm) &&
                        (!categoryId || p.category_id == categoryId)
                    );
                    
                    // Sort by stock quantity (lowest first)
                    filtered.sort((a, b) => {
                        if (a.stock !== b.stock) {
                            return a.stock - b.stock;
                        }
                        return (a.name || '').localeCompare(b.name || '');
                    });
                    
                    allProducts = filtered;
                    
                    // Update stats
                    updateStats(filtered);
                    
                    // Render products grid
                    renderProductsGrid(filtered);
                })
                .catch(error => {
                    console.error('Error loading products:', error);
                    document.getElementById('productsGrid').innerHTML = '<div style="text-align:center; padding:40px; color:red;">Error loading products. Please refresh the page.</div>';
                });
        }
        
        function updateStats(products) {
            // Total products count
            document.getElementById('totalProducts').innerText = products.length;
            
            // Total inventory value (sum of price * stock)
            const totalValue = products.reduce((sum, p) => sum + (parseFloat(p.price) * parseInt(p.stock)), 0);
            document.getElementById('totalStockValue').innerHTML = '₱' + totalValue.toLocaleString();
            
            // FIXED: Low stock count using threshold of 3 (not min_stock from database)
            const lowStockItems = products.filter(p => {
                return p.stock <= LOW_STOCK_THRESHOLD && p.stock > 0;
            });
            const outOfStockCount = products.filter(p => p.stock <= 0).length;
            const totalLowStock = lowStockItems.length + outOfStockCount;
            document.getElementById('lowStockCount').innerText = totalLowStock;
            
            // Show alert banner if there are low stock items
            if (totalLowStock > 0) {
                const alertBanner = document.getElementById('alertBanner');
                const alertMessage = document.getElementById('alertMessage');
                if (lowStockItems.length > 0) {
                    alertMessage.innerHTML = `${lowStockItems.length} product(s) are running low on stock (${LOW_STOCK_THRESHOLD} units or below)! Please reorder soon.`;
                } else if (outOfStockCount > 0) {
                    alertMessage.innerHTML = `${outOfStockCount} product(s) are out of stock! Please restock immediately.`;
                }
                alertBanner.classList.add('show');
            } else {
                document.getElementById('alertBanner').classList.remove('show');
            }
        }
        
        function renderProductsGrid(products) {
            const grid = document.getElementById('productsGrid');
            
            if(products.length === 0) {
                grid.innerHTML = '<div style="text-align:center; padding:40px;">No products found</div>';
                return;
            }
            
            grid.innerHTML = products.map(p => {
                // FIXED: Use threshold of 3 for low stock detection
                const isLowStock = p.stock <= LOW_STOCK_THRESHOLD && p.stock > 0;
                const isCritical = p.stock <= 0;
                
                let stockClass = 'stock-high';
                let stockText = 'In Stock';
                
                if(p.stock <= 0) {
                    stockClass = 'stock-critical';
                    stockText = 'Out of Stock';
                } else if(p.stock <= LOW_STOCK_THRESHOLD) {
                    stockClass = 'stock-low';
                    stockText = `LOW STOCK (${p.stock} left)`;
                } else {
                    stockText = `In Stock (${p.stock} units)`;
                }
                
                // Get image URL
                let imageHtml = '';
                if (p.image && p.image !== '') {
                    imageHtml = `<img src="../${p.image}" alt="${escapeHtml(p.name)}" onerror="this.style.display='none'; this.parentElement.innerHTML='<i class=\'fas fa-box\'></i>';">`;
                } else {
                    imageHtml = '<i class="fas fa-box"></i>';
                }
                
                let cardClass = '';
                let tagHtml = '';
                if(isCritical) {
                    cardClass = 'critical-stock';
                    tagHtml = '<div class="low-stock-tag critical-tag"><i class="fas fa-times-circle"></i> OUT OF STOCK</div>';
                } else if(isLowStock) {
                    cardClass = 'low-stock';
                    tagHtml = '<div class="low-stock-tag"><i class="fas fa-exclamation-triangle"></i> LOW STOCK</div>';
                }
                
                return `
                    <div class="product-card ${cardClass}">
                        ${tagHtml}
                        <div class="product-image">
                            ${imageHtml}
                        </div>
                        <div class="product-info">
                            <div class="product-name">${escapeHtml(p.name || '-')}</div>
                            <div class="product-category"><i class="fas fa-tag"></i> ${escapeHtml(p.category_name || 'Uncategorized')}</div>
                            <div class="product-price">₱${parseFloat(p.price).toLocaleString()}</div>
                            <div class="product-stock">
                                <span>Stock: ${p.stock} units</span>
                                <span class="stock-badge ${stockClass}">${stockText}</span>
                            </div>
                            <div style="font-size: 11px; color: #666; margin-top: 5px;">
                                ⚠️ Alert: Stock is low when it reaches ${LOW_STOCK_THRESHOLD} units or below
                            </div>
                        </div>
                    </div>
                `;
            }).join('');
        }
        
        // Load Today's Sales
        function loadTodaySales() {
            fetch('../api/sales.php?period=today')
                .then(response => {
                    if (!response.ok) throw new Error('HTTP ' + response.status);
                    return response.json();
                })
                .then(data => {
                    if (data.success && data.summary) {
                        const totalSales = data.summary.total_sales || 0;
                        document.getElementById('todaySales').innerHTML = '₱' + parseFloat(totalSales).toLocaleString();
                    } else {
                        document.getElementById('todaySales').innerHTML = '₱0';
                    }
                })
                .catch(error => {
                    console.error('Error loading sales:', error);
                    document.getElementById('todaySales').innerHTML = '₱0';
                });
        }
        
        function escapeHtml(text) {
            if(!text) return '';
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }
        
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('mobile-open');
        }
        
        // Initialize dashboard
        loadCategories();
        loadProducts();
        loadTodaySales();
        
        // Auto-refresh every 30 seconds to sync with POS
        setInterval(() => {
            loadProducts();
            loadTodaySales();
        }, 30000);
    </script>
</body>
</html>