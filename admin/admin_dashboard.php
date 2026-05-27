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
            <div class="welcome-card">
                <h1>Welcome to Admin Dashboard</h1>
                <p>Inventory Monitoring & Cashier Management System</p>
            </div>
            
            <div class="stats-grid">
                <div class="stat-card">
                    <i class="fas fa-users"></i>
                    <h3 id="cashierCount">0</h3>
                    <p>Total Cashiers</p>
                </div>
                <div class="stat-card">
                    <i class="fas fa-boxes"></i>
                    <h3 id="totalProducts">0</h3>
                    <p>Total Products</p>
                </div>
                <div class="stat-card">
                    <i class="fas fa-chart-line"></i>
                    <h3 id="todaySales">₱0</h3>
                    <p>Today's Sales</p>
                </div>
            </div>
            
            <div class="section">
                <h2><i class="fas fa-user-plus"></i> Cashier Management</h2>
                <button class="btn" onclick="openModal()"><i class="fas fa-plus"></i> Add New Cashier</button>
                <div style="overflow-x: auto; margin-top: 20px;">
                    <table id="cashierTable">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Username</th>
                                <th>Email</th>
                                <th>Full Name</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="cashierList"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <div id="addModal" class="modal">
        <div class="modal-content">
            <h3>Add New Cashier</h3>
            <form id="addCashierForm">
                <input type="text" id="username" placeholder="Username" required>
                <input type="email" id="email" placeholder="Email" required>
                <input type="text" id="full_name" placeholder="Full Name" required>
                <input type="password" id="password" placeholder="Password" required>
                <button type="submit" class="btn">Add Cashier</button>
                <button type="button" class="btn" onclick="closeModal()">Cancel</button>
            </form>
        </div>
    </div>
    
    <script>
        // Load Cashiers
        function loadCashiers() {
            fetch('../api/cashiers.php')
                .then(res => res.json())
                .then(data => {
                    document.getElementById('cashierCount').innerText = data.length;
                    const tbody = document.getElementById('cashierList');
                    tbody.innerHTML = data.map(c => `
                        <tr>
                            <td>${c.id}${c.username}${c.email}
                            <td>${c.full_name}${c.is_active ? '✅ Active' : '❌ Inactive'}
                            <td><button class="btn btn-danger" onclick="deleteCashier(${c.id})">Delete</button>
                        </tr>
                    `).join('');
                })
                .catch(error => console.error('Error loading cashiers:', error));
        }
        
        // Load Total Products from database
        function loadTotalProducts() {
            fetch('../api/products.php')
                .then(res => res.json())
                .then(data => {
                    // Count total products (sum of all stock quantities)
                    const totalStock = data.reduce((sum, product) => sum + parseInt(product.stock), 0);
                    document.getElementById('totalProducts').innerText = totalStock;
                })
                .catch(error => {
                    console.error('Error loading products:', error);
                    document.getElementById('totalProducts').innerText = '0';
                });
        }
        
        // Load Today's Sales from database
        function loadTodaySales() {
            fetch('../api/sales.php?period=today')
                .then(res => res.json())
                .then(data => {
                    const totalSales = data.summary?.total_sales || 0;
                    document.getElementById('todaySales').innerHTML = '₱' + parseFloat(totalSales).toLocaleString();
                })
                .catch(error => {
                    console.error('Error loading sales:', error);
                    document.getElementById('todaySales').innerHTML = '₱0';
                });
        }
        
        // Add Cashier
        document.getElementById('addCashierForm').addEventListener('submit', function(e) {
            e.preventDefault();
            fetch('../api/add/add_cashier.php', {
                method: 'POST',
                body: JSON.stringify({
                    username: document.getElementById('username').value,
                    email: document.getElementById('email').value,
                    full_name: document.getElementById('full_name').value,
                    password: document.getElementById('password').value
                }),
                headers: {'Content-Type': 'application/json'}
            }).then(() => {
                closeModal();
                loadCashiers();
                document.getElementById('addCashierForm').reset();
            }).catch(error => console.error('Error adding cashier:', error));
        });
        
        // Delete Cashier
        function deleteCashier(id) {
            if(confirm('Delete this cashier?')) {
                fetch('../api/delete/delete_cashier.php', {
                    method: 'POST',
                    body: JSON.stringify({id: id}),
                    headers: {'Content-Type': 'application/json'}
                }).then(() => loadCashiers())
                .catch(error => console.error('Error deleting cashier:', error));
            }
        }
        
        function openModal() { 
            document.getElementById('addModal').style.display = 'flex'; 
        }
        
        function closeModal() { 
            document.getElementById('addModal').style.display = 'none'; 
        }
        
        // Initialize all dashboard data
        loadCashiers();
        loadTotalProducts();
        loadTodaySales();
    </script>
</body>
</html>