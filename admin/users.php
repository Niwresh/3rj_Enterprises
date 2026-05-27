<?php
require_once '../includes/auth.php';
requireRole('admin');

// Handle Add/Edit/Delete operations
$message = '';
$messageType = '';

// Add Cashier
if (isset($_POST['action']) && $_POST['action'] == 'add') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $full_name = trim($_POST['full_name']);
    $password = $_POST['password'];
    $is_active = isset($_POST['is_active']) ? 1 : 1;
    
    if (empty($username) || empty($email) || empty($full_name) || empty($password)) {
        $message = 'All fields are required!';
        $messageType = 'error';
    } else {
        $conn = getConnection();
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        $check = $conn->prepare("SELECT id FROM cashiers WHERE username = ? OR email = ?");
        $check->bind_param("ss", $username, $email);
        $check->execute();
        $check->store_result();
        
        if ($check->num_rows > 0) {
            $message = 'Username or email already exists!';
            $messageType = 'error';
        } else {
            $stmt = $conn->prepare("INSERT INTO cashiers (username, email, password, full_name, is_active) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssi", $username, $email, $hashed_password, $full_name, $is_active);
            if ($stmt->execute()) {
                $message = 'Cashier added successfully!';
                $messageType = 'success';
            } else {
                $message = 'Error adding cashier!';
                $messageType = 'error';
            }
            $stmt->close();
        }
        $check->close();
        $conn->close();
    }
}

// Edit Cashier
if (isset($_POST['action']) && $_POST['action'] == 'edit') {
    $id = $_POST['id'];
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $full_name = trim($_POST['full_name']);
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    $password = $_POST['password'];
    
    $conn = getConnection();
    
    if (!empty($password)) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE cashiers SET username = ?, email = ?, password = ?, full_name = ?, is_active = ? WHERE id = ?");
        $stmt->bind_param("ssssii", $username, $email, $hashed_password, $full_name, $is_active, $id);
    } else {
        $stmt = $conn->prepare("UPDATE cashiers SET username = ?, email = ?, full_name = ?, is_active = ? WHERE id = ?");
        $stmt->bind_param("sssii", $username, $email, $full_name, $is_active, $id);
    }
    
    if ($stmt->execute()) {
        $message = 'Cashier updated successfully!';
        $messageType = 'success';
    } else {
        $message = 'Error updating cashier!';
        $messageType = 'error';
    }
    $stmt->close();
    $conn->close();
}

// Delete Cashier
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn = getConnection();
    $stmt = $conn->prepare("DELETE FROM cashiers WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        $message = 'Cashier deleted successfully!';
        $messageType = 'success';
    } else {
        $message = 'Error deleting cashier!';
        $messageType = 'error';
    }
    $stmt->close();
    $conn->close();
}

// Get Cashier for Edit
$editCashier = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $conn = getConnection();
    $stmt = $conn->prepare("SELECT * FROM cashiers WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $editCashier = $result->fetch_assoc();
    $stmt->close();
    $conn->close();
}

// Get all cashiers
$conn = getConnection();
$result = $conn->query("SELECT * FROM cashiers ORDER BY id DESC");
$cashiers = [];
while ($row = $result->fetch_assoc()) {
    $cashiers[] = $row;
}
$conn->close();

// Calculate stats
$totalCashiers = count($cashiers);
$activeCashiers = count(array_filter($cashiers, function($c) { return $c['is_active'] == 1; }));
$inactiveCashiers = $totalCashiers - $activeCashiers;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Users Management - 3RJ's Auto Trading</title>
    <link rel="stylesheet" href="../assests/css/users.css">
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
                <!-- Alert Messages -->
                <?php if ($message): ?>
                <div class="alert alert-<?php echo $messageType; ?>">
                    <span><i class="fas <?php echo $messageType == 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'; ?>"></i> <?php echo $message; ?></span>
                    <span class="close" onclick="this.parentElement.style.display='none'">&times;</span>
                </div>
                <?php endif; ?>
                
                <!-- Statistics Cards -->
                <div class="stats-grid">
                    <div class="stat-card">
                        <i class="fas fa-users"></i>
                        <h3><?php echo $totalCashiers; ?></h3>
                        <p>Total Cashiers</p>
                    </div>
                    <div class="stat-card">
                        <i class="fas fa-user-check"></i>
                        <h3><?php echo $activeCashiers; ?></h3>
                        <p>Active Cashiers</p>
                    </div>
                    <div class="stat-card">
                        <i class="fas fa-user-slash"></i>
                        <h3><?php echo $inactiveCashiers; ?></h3>
                        <p>Inactive Cashiers</p>
                    </div>
                </div>
                
                <div class="section">
                    <h2><i class="fas fa-users"></i> Cashier Management</h2>
                    
                    <div class="search-bar">
                        <input type="text" id="searchInput" placeholder="Search by name, username, or email..." onkeyup="searchCashiers()">
                        <a href="?add=1" class="btn btn-success" onclick="openAddModal(); return false;">
                            <i class="fas fa-plus"></i> Add Cashier
                        </a>
                    </div>
                    
                    <div style="overflow-x: auto;">
                        <table id="cashierTable">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Username</th>
                                    <th>Email</th>
                                    <th>Full Name</th>
                                    <th>Status</th>
                                    <th>Created Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="cashierList">
                                <?php foreach ($cashiers as $cashier): ?>
                                <tr class="cashier-row" data-name="<?php echo strtolower($cashier['username'] . ' ' . $cashier['full_name'] . ' ' . $cashier['email']); ?>">
                                    <td><?php echo $cashier['id']; ?></td>
                                    <td><strong><?php echo htmlspecialchars($cashier['username']); ?></strong></td>
                                    <td><?php echo htmlspecialchars($cashier['email']); ?></td>
                                    <td><?php echo htmlspecialchars($cashier['full_name']); ?></td>
                                    <td>
                                        <span class="status-badge <?php echo $cashier['is_active'] ? 'status-active' : 'status-inactive'; ?>">
                                            <?php echo $cashier['is_active'] ? '✓ Active' : '✗ Inactive'; ?>
                                        </span>
                                    </td>
                                    <td><?php echo date('Y-m-d', strtotime($cashier['created_at'])); ?></td>
                                    <td>
                                        <a href="?edit=<?php echo $cashier['id']; ?>" class="btn btn-warning" style="padding: 5px 10px;" onclick="openEditModal(<?php echo $cashier['id']; ?>); return false;">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <a href="?delete=<?php echo $cashier['id']; ?>" class="btn btn-danger" style="padding: 5px 10px;" onclick="return confirmDelete(<?php echo $cashier['id']; ?>, '<?php echo htmlspecialchars($cashier['username']); ?>')">
                                            <i class="fas fa-trash"></i> Delete
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                                <?php if (empty($cashiers)): ?>
                                <tr>
                                    <td colspan="7" style="text-align: center; padding: 40px;">
                                        <i class="fas fa-users" style="font-size: 48px; color: #ccc;"></i>
                                        <p style="margin-top: 10px;">No cashiers found. Click "Add Cashier" to create one.</p>
                                    </td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Add/Edit Cashier Modal -->
    <div id="cashierModal" class="modal">
        <div class="modal-content">
            <h3 id="modalTitle">Add New Cashier</h3>
            <form method="POST" action="">
                <input type="hidden" name="action" id="formAction" value="add">
                <input type="hidden" name="id" id="cashierId">
                
                <div class="form-group">
                    <label>Username *</label>
                    <input type="text" name="username" id="username" required placeholder="Enter username">
                </div>
                <div class="form-group">
                    <label>Email *</label>
                    <input type="email" name="email" id="email" required placeholder="Enter email">
                </div>
                <div class="form-group">
                    <label>Full Name *</label>
                    <input type="text" name="full_name" id="full_name" required placeholder="Enter full name">
                </div>
                <div class="form-group" id="passwordGroup">
                    <label>Password <span id="passwordRequired">*</span></label>
                    <input type="password" name="password" id="password" placeholder="Enter password">
                    <small id="passwordHint" style="color: #666; font-size: 12px; display: none;">Leave blank to keep current password when editing</small>
                </div>
                <div class="form-group">
                    <label>Status</label>
                    <select name="is_active" id="status">
                        <option value="1">Active</option>
                        <option value="0">Inactive</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-success">Save Cashier</button>
                <button type="button" class="btn" onclick="closeModal()">Cancel</button>
            </form>
        </div>
    </div>
    
    <script>
        // Search functionality
        function searchCashiers() {
            const searchTerm = document.getElementById('searchInput').value.toLowerCase();
            const rows = document.querySelectorAll('.cashier-row');
            
            rows.forEach(row => {
                const text = row.getAttribute('data-name');
                if (text.includes(searchTerm)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        }
        
        // Open Add Modal
        function openAddModal() {
            document.getElementById('modalTitle').innerText = 'Add New Cashier';
            document.getElementById('formAction').value = 'add';
            document.getElementById('cashierId').value = '';
            document.getElementById('username').value = '';
            document.getElementById('email').value = '';
            document.getElementById('full_name').value = '';
            document.getElementById('password').value = '';
            document.getElementById('password').required = true;
            document.getElementById('passwordRequired').innerHTML = '*';
            document.getElementById('passwordHint').style.display = 'none';
            document.getElementById('status').value = '1';
            document.getElementById('cashierModal').style.display = 'flex';
        }
        
        // Open Edit Modal
        function openEditModal(id) {
            // Fetch cashier data via AJAX
            fetch(`../api/get_cashier.php?id=${id}`)
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        document.getElementById('modalTitle').innerText = 'Edit Cashier';
                        document.getElementById('formAction').value = 'edit';
                        document.getElementById('cashierId').value = data.cashier.id;
                        document.getElementById('username').value = data.cashier.username;
                        document.getElementById('email').value = data.cashier.email;
                        document.getElementById('full_name').value = data.cashier.full_name;
                        document.getElementById('password').value = '';
                        document.getElementById('password').required = false;
                        document.getElementById('passwordRequired').innerHTML = ' (leave blank to keep current)';
                        document.getElementById('passwordHint').style.display = 'block';
                        document.getElementById('status').value = data.cashier.is_active;
                        document.getElementById('cashierModal').style.display = 'flex';
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error loading cashier data');
                });
        }
        
        // Confirm Delete
        function confirmDelete(id, username) {
            if (confirm(`Are you sure you want to delete cashier "${username}"? This action cannot be undone.`)) {
                window.location.href = `?delete=${id}`;
            }
            return false;
        }
        
        function closeModal() {
            document.getElementById('cashierModal').style.display = 'none';
        }
        
        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('cashierModal');
            if (event.target === modal) {
                closeModal();
            }
        }
        
        // Check if we should open add modal on page load
        <?php if (isset($_GET['add'])): ?>
        window.onload = function() {
            openAddModal();
        };
        <?php endif; ?>
        
        <?php if (isset($_GET['edit'])): ?>
        window.onload = function() {
            openEditModal(<?php echo $_GET['edit']; ?>);
        };
        <?php endif; ?>
        
        // Hamburger menu function
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('mobile-open');
        }
    </script>
</body>
</html>