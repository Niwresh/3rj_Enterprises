<?php
require_once '../includes/auth.php';
requireRole('admin');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Categories Management - 3RJ's Auto Trading</title>
    <link rel="stylesheet" href="../assests/css/categories.css">
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
</head>
<body>
    <!-- Include Sidebar -->
    <?php include_once 'includes/sidebar.php'; ?>
    
    <!-- Main Content -->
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
                <!-- Statistics Cards -->
                <div class="stats-grid">
                    <div class="stat-card">
                        <i class="fas fa-tags"></i>
                        <h3 id="totalCategories">0</h3>
                        <p>Total Categories</p>
                    </div>
                    <div class="stat-card">
                        <i class="fas fa-boxes"></i>
                        <h3 id="totalProducts">0</h3>
                        <p>Total Products</p>
                    </div>
                    <div class="stat-card">
                        <i class="fas fa-chart-line"></i>
                        <h3 id="avgProducts">0</h3>
                        <p>Avg Products/Category</p>
                    </div>
                </div>
                
                <div class="section">
                    <h2><i class="fas fa-tags"></i> Categories Management</h2>
                    
                    <div class="search-bar">
                        <input type="text" id="searchInput" placeholder="Search categories by name or description..." onkeyup="searchCategories()">
                        <button class="btn btn-success" onclick="openAddCategoryModal()">
                            <i class="fas fa-plus"></i> Add New Category
                        </button>
                    </div>
                    
                    <div style="overflow-x: auto;">
                        <table id="categoriesTable">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Category Name</th>
                                    <th>Description</th>
                                    <th>Products Count</th>
                                    <th>Status</th>
                                    <th>Created Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="categoriesTableBody"></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Add/Edit Category Modal -->
    <div id="categoryModal" class="modal">
        <div class="modal-content">
            <h3 id="modalTitle">Add New Category</h3>
            <form id="categoryForm">
                <input type="hidden" id="categoryId">
                <div class="form-group">
                    <label>Category Name *</label>
                    <input type="text" id="categoryName" required placeholder="Enter category name">
                </div>
                <div class="form-group">
                    <label>Description</label>
                    <textarea id="categoryDescription" rows="3" placeholder="Enter category description"></textarea>
                </div>
                <div class="form-group">
                    <label>Status</label>
                    <select id="categoryStatus">
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-success">Save Category</button>
                <button type="button" class="btn" onclick="closeModal()">Cancel</button>
            </form>
        </div>
    </div>
    
    <!-- View Products in Category Modal -->
    <div id="productsModal" class="modal">
        <div class="modal-content" style="max-width: 700px;">
            <h3 id="productsModalTitle">Products in Category</h3>
            <div id="categoryProductsList" style="margin-top: 20px;"></div>
            <button type="button" class="btn" onclick="closeProductsModal()">Close</button>
        </div>
    </div>
    
    <script>
        // Categories array
        let categories = [];
        let products = [];
        
        // Sample initial categories
        const sampleCategories = [
            { id: 1, name: 'Engine Parts', description: 'Engine components, oils, and related parts', status: 'active', created_at: '2024-01-15', products_count: 0 },
            { id: 2, name: 'Brake System', description: 'Brake pads, rotors, calipers, and fluids', status: 'active', created_at: '2024-01-15', products_count: 0 },
            { id: 3, name: 'Filters', description: 'Air, oil, fuel, and cabin filters', status: 'active', created_at: '2024-01-15', products_count: 0 },
            { id: 4, name: 'Electrical', description: 'Spark plugs, batteries, wiring, and lighting', status: 'active', created_at: '2024-01-15', products_count: 0 },
            { id: 5, name: 'Suspension', description: 'Shocks, struts, springs, and control arms', status: 'active', created_at: '2024-01-15', products_count: 0 },
            { id: 6, name: 'Cooling System', description: 'Radiators, coolant, hoses, and thermostats', status: 'active', created_at: '2024-01-15', products_count: 0 },
            { id: 7, name: 'Exhaust System', description: 'Mufflers, catalytic converters, and pipes', status: 'active', created_at: '2024-01-15', products_count: 0 }
        ];
        
        // Sample products with categories
        const sampleProducts = [
            { id: 1, name: 'Synthetic Engine Oil', category_id: 1, price: 2500, stock: 45 },
            { id: 2, name: 'Ceramic Brake Pads', category_id: 2, price: 1200, stock: 120 },
            { id: 3, name: 'High Flow Air Filter', category_id: 3, price: 450, stock: 200 },
            { id: 4, name: 'Iridium Spark Plugs', category_id: 4, price: 600, stock: 8 },
            { id: 5, name: 'Shock Absorbers', category_id: 5, price: 3500, stock: 15 },
            { id: 6, name: 'Radiator Coolant', category_id: 6, price: 550, stock: 30 },
            { id: 7, name: 'Performance Exhaust', category_id: 7, price: 4200, stock: 5 }
        ];
        
        // Load data from localStorage
        function loadData() {
            const storedCategories = localStorage.getItem('categories');
            const storedProducts = localStorage.getItem('products');
            
            if (storedCategories) {
                categories = JSON.parse(storedCategories);
            } else {
                categories = sampleCategories;
                saveCategories();
            }
            
            if (storedProducts) {
                products = JSON.parse(storedProducts);
            } else {
                products = sampleProducts;
                saveProducts();
            }
            
            updateProductsCount();
            renderCategories();
            updateStats();
        }
        
        // Save categories to localStorage
        function saveCategories() {
            localStorage.setItem('categories', JSON.stringify(categories));
        }
        
        // Save products to localStorage
        function saveProducts() {
            localStorage.setItem('products', JSON.stringify(products));
        }
        
        // Update products count for each category
        function updateProductsCount() {
            categories.forEach(category => {
                category.products_count = products.filter(p => p.category_id === category.id).length;
            });
            saveCategories();
        }
        
        // Update statistics
        function updateStats() {
            document.getElementById('totalCategories').innerText = categories.length;
            document.getElementById('totalProducts').innerText = products.length;
            const avgProducts = products.length > 0 ? (products.length / categories.length).toFixed(1) : 0;
            document.getElementById('avgProducts').innerText = avgProducts;
        }
        
        // Render categories table
        function renderCategories() {
            const searchTerm = document.getElementById('searchInput').value.toLowerCase();
            let filtered = categories.filter(c => 
                c.name.toLowerCase().includes(searchTerm) || 
                (c.description && c.description.toLowerCase().includes(searchTerm))
            );
            
            const tableBody = document.getElementById('categoriesTableBody');
            tableBody.innerHTML = filtered.map(c => `
                <tr>
                    <td>${c.id}${escapeHtml(c.name)}
                    <td>${escapeHtml(c.description || '-')}
                    <td>${c.products_count}
                    <td><span class="status-badge ${c.status === 'active' ? 'status-active' : 'status-inactive'}">
                        ${c.status === 'active' ? '✓ Active' : '✗ Inactive'}
                    </span>
                    <td>${c.created_at || 'N/A'}
                    <td>
                        <button class="btn btn-info" onclick="viewCategoryProducts(${c.id})" style="padding: 5px 10px; font-size: 12px;" title="View Products">
                            <i class="fas fa-eye"></i> View Products
                        </button>
                        <button class="btn btn-warning" onclick="editCategory(${c.id})" style="padding: 5px 10px; font-size: 12px;" title="Edit">
                            <i class="fas fa-edit"></i> Edit
                        </button>
                        <button class="btn btn-danger" onclick="deleteCategory(${c.id})" style="padding: 5px 10px; font-size: 12px;" title="Delete">
                            <i class="fas fa-trash"></i> Delete
                        </button>
                     
                 
            `).join('');
        }
        
        function escapeHtml(text) {
            if (!text) return '';
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }
        
        function searchCategories() {
            renderCategories();
        }
        
        function openAddCategoryModal() {
            document.getElementById('modalTitle').innerText = 'Add New Category';
            document.getElementById('categoryForm').reset();
            document.getElementById('categoryId').value = '';
            document.getElementById('categoryStatus').value = 'active';
            document.getElementById('categoryModal').style.display = 'flex';
        }
        
        function editCategory(id) {
            const category = categories.find(c => c.id === id);
            if (category) {
                document.getElementById('modalTitle').innerText = 'Edit Category';
                document.getElementById('categoryId').value = category.id;
                document.getElementById('categoryName').value = category.name;
                document.getElementById('categoryDescription').value = category.description || '';
                document.getElementById('categoryStatus').value = category.status;
                document.getElementById('categoryModal').style.display = 'flex';
            }
        }
        
        function deleteCategory(id) {
            const category = categories.find(c => c.id === id);
            const productCount = products.filter(p => p.category_id === id).length;
            
            if (productCount > 0) {
                alert(`Cannot delete "${category.name}" because it has ${productCount} product(s) associated with it. Please reassign or delete those products first.`);
                return;
            }
            
            if (confirm(`Are you sure you want to delete category "${category.name}"? This action cannot be undone.`)) {
                categories = categories.filter(c => c.id !== id);
                saveCategories();
                renderCategories();
                updateStats();
                alert('Category deleted successfully!');
            }
        }
        
        function viewCategoryProducts(categoryId) {
            const category = categories.find(c => c.id === categoryId);
            const categoryProducts = products.filter(p => p.category_id === categoryId);
            
            document.getElementById('productsModalTitle').innerHTML = `<i class="fas fa-box"></i> Products in "${category.name}"`;
            
            if (categoryProducts.length === 0) {
                document.getElementById('categoryProductsList').innerHTML = `
                    <div style="text-align: center; padding: 30px; color: #666;">
                        <i class="fas fa-inbox" style="font-size: 48px;"></i>
                        <p>No products found in this category.</p>
                        <button class="btn btn-success" onclick="closeProductsModal(); window.location.href='products.php'">
                            <i class="fas fa-plus"></i> Add Products
                        </button>
                    </div>
                `;
            } else {
                document.getElementById('categoryProductsList').innerHTML = `
                    <table style="width: 100%;">
                        <thead>
                            <tr>
                                <th>Product Name</th>
                                <th>Price</th>
                                <th>Stock</th>
                            </tr>
                        </thead>
                        <tbody>
                            ${categoryProducts.map(p => `
                                <table>
                                    <td>${escapeHtml(p.name)}</td>
                                    <td>₱${p.price.toLocaleString()}</td>
                                    <td>${p.stock}</td>
                                </tr>
                            `).join('')}
                        </tbody>
                    </table>
                    <div style="margin-top: 20px; text-align: center;">
                        <button class="btn btn-warning" onclick="closeProductsModal(); window.location.href='products.php'">
                            <i class="fas fa-arrow-right"></i> Manage Products
                        </button>
                    </div>
                `;
            }
            
            document.getElementById('productsModal').style.display = 'flex';
        }
        
        // Handle form submission
        document.getElementById('categoryForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const id = document.getElementById('categoryId').value;
            const categoryData = {
                name: document.getElementById('categoryName').value,
                description: document.getElementById('categoryDescription').value,
                status: document.getElementById('categoryStatus').value,
                created_at: new Date().toISOString().split('T')[0]
            };
            
            if (!categoryData.name) {
                alert('Please enter category name');
                return;
            }
            
            // Check for duplicate category name
            const existingCategory = categories.find(c => 
                c.name.toLowerCase() === categoryData.name.toLowerCase() && 
                c.id != id
            );
            
            if (existingCategory) {
                alert('A category with this name already exists!');
                return;
            }
            
            if (id) {
                // Update existing category
                const index = categories.findIndex(c => c.id == id);
                if (index !== -1) {
                    categories[index] = { ...categories[index], ...categoryData };
                }
                alert('Category updated successfully!');
            } else {
                // Add new category
                const newId = Math.max(...categories.map(c => c.id), 0) + 1;
                categories.push({ 
                    id: newId, 
                    ...categoryData,
                    products_count: 0
                });
                alert('Category added successfully!');
            }
            
            saveCategories();
            renderCategories();
            updateStats();
            closeModal();
        });
        
        function closeModal() {
            document.getElementById('categoryModal').style.display = 'none';
        }
        
        function closeProductsModal() {
            document.getElementById('productsModal').style.display = 'none';
        }
        
        // Close modals when clicking outside
        window.onclick = function(event) {
            const categoryModal = document.getElementById('categoryModal');
            const productsModal = document.getElementById('productsModal');
            if (event.target === categoryModal) {
                closeModal();
            }
            if (event.target === productsModal) {
                closeProductsModal();
            }
        }
        
        // Initialize
        loadData();
    </script>
</body>
</html>