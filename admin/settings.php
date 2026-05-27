<?php
require_once '../includes/auth.php';
requireRole('admin');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings - 3RJ's Auto Trading</title>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; background: #f5f7fa; }
        .main-content { margin-left: 280px; min-height: 100vh; }
        .top-navbar { background: white; padding: 15px 30px; display: flex; justify-content: flex-end; align-items: center; }
        .user-info { display: flex; align-items: center; gap: 20px; }
        .logout-btn { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 8px 20px; border-radius: 8px; color: white; text-decoration: none; }
        .content-area { padding: 30px; }
        .section { background: white; border-radius: 15px; padding: 25px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); margin-bottom: 20px; }
        .section h2 { margin-bottom: 20px; border-left: 4px solid #667eea; padding-left: 15px; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: 500; }
        .form-group input, .form-group textarea { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 8px; }
        .btn { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border: none; padding: 10px 20px; border-radius: 8px; cursor: pointer; }
        @media (max-width: 768px) { .main-content { margin-left: 0; } }
    </style>
</head>
<body>
    <?php include_once 'includes/sidebar.php'; ?>
    <div class="main-content">
        <div class="top-navbar"><div></div><div class="user-info"><span><i class="fas fa-user-shield"></i> <?php echo htmlspecialchars($_SESSION['full_name']); ?></span><a href="../logout.php" class="logout-btn">Logout</a></div></div>
        <div class="content-area">
            <div class="section"><h2><i class="fas fa-building"></i> Company Information</h2><form id="companyForm"><div class="form-group"><label>Company Name</label><input type="text" id="company_name" value="3RJ's Auto Trading"></div><div class="form-group"><label>Email</label><input type="email" id="company_email" value="admin@3rjs.com"></div><div class="form-group"><label>Phone</label><input type="text" id="company_phone" value="+63 912 345 6789"></div><div class="form-group"><label>Address</label><textarea id="company_address" rows="2">123 Auto Row, Manila, Philippines</textarea></div><button type="submit" class="btn">Save Settings</button></form></div>
            <div class="section"><h2><i class="fas fa-database"></i> Data Management</h2><div class="form-group"><label>Auto-delete sales after (days)</label><input type="number" id="auto_delete_days" value="30"></div><button class="btn" onclick="saveDataSettings()">Save Data Settings</button><hr style="margin: 20px 0;"><button class="btn" style="background:#dc3545;" onclick="if(confirm('Are you sure? This will permanently delete ALL sales records older than 30 days.')){ fetch('../api/cleanup_sales.php').then(()=>alert('Cleanup completed!')); }">Clean Up Old Sales (30+ days)</button></div>
        </div>
    </div>
    <script>
        function saveDataSettings() { alert('Settings saved (demo)'); }
        document.getElementById('companyForm').addEventListener('submit', function(e) { e.preventDefault(); alert('Company settings saved!'); });
    </script>
</body>
</html>