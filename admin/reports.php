<?php
require_once '../includes/auth.php';
requireRole('admin');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports - 3RJ's Auto Trading</title>
    <link rel="stylesheet" href="../assests/css/reports.css">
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
                <div class="report-type">
                    <div class="report-btn active" onclick="showReport('inventory', event)">
                        <i class="fas fa-boxes"></i> Inventory Report
                    </div>
                    <div class="report-btn" onclick="showReport('products', event)">
                        <i class="fas fa-box"></i> Products List
                    </div>
                    <div class="report-btn" onclick="showReport('categories', event)">
                        <i class="fas fa-tags"></i> Categories
                    </div>
                    <div class="report-btn" onclick="showReport('lowstock', event)">
                        <i class="fas fa-exclamation-triangle"></i> Low Stock Alert
                    </div>
                </div>
                
                <div id="reportContent" class="section">
                    <h2><i class="fas fa-boxes"></i> Inventory Report</h2>
                    <div id="reportStats" class="stats-grid"></div>
                    <div style="overflow-x: auto;">
                        <table id="reportTable">
                            <thead><tr><th>Product</th><th>Category</th><th>Price</th><th>Stock</th><th>Total Value</th><th>Status</th></tr></thead>
                            <tbody id="reportTableBody"></tbody>
                        </table>
                    </div>
                    <div style="margin-top: 20px; text-align: center;">
                        <button class="btn" onclick="exportToCSV()"><i class="fas fa-file-excel"></i> Export to CSV</button>
                        <button class="btn" onclick="window.print()"><i class="fas fa-print"></i> Print Report</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        let currentReportData = [];
        
        // FIXED: Properly handle event parameter
        function showReport(type, event) {
            // Safely handle the active button styling
            const btns = document.querySelectorAll('.report-btn');
            btns.forEach(btn => btn.classList.remove('active'));
            
            // Find the clicked button and add active class
            if (event && event.currentTarget) {
                event.currentTarget.classList.add('active');
            } else {
                // Fallback: find button with matching data or text
                btns.forEach(btn => {
                    if (btn.textContent.includes(type) || 
                        (type === 'inventory' && btn.textContent.includes('Inventory')) ||
                        (type === 'products' && btn.textContent.includes('Products')) ||
                        (type === 'categories' && btn.textContent.includes('Categories')) ||
                        (type === 'lowstock' && btn.textContent.includes('Low Stock'))) {
                        btn.classList.add('active');
                    }
                });
            }
            
            fetch(`../api/reports.php?type=${type}`)
                .then(res => res.json())
                .then(data => {
                    currentReportData = data.data;
                    
                    if (type === 'inventory') {
                        document.querySelector('#reportContent h2').innerHTML = '<i class="fas fa-boxes"></i> Inventory Report';
                        const totalValue = data.data.reduce((sum, p) => sum + (p.price * p.stock), 0);
                        const totalProducts = data.data.length;
                        const lowStock = data.data.filter(p => p.stock <= p.min_stock).length;
                        document.getElementById('reportStats').innerHTML = `
                            <div class="stat-card"><i class="fas fa-boxes"></i><h3>${totalProducts}</h3><p>Total Products</p></div>
                            <div class="stat-card"><i class="fas fa-chart-line"></i><h3>₱${totalValue.toLocaleString()}</h3><p>Total Value</p></div>
                            <div class="stat-card"><i class="fas fa-exclamation-triangle"></i><h3>${lowStock}</h3><p>Low Stock Items</p></div>
                        `;
                        document.getElementById('reportTable').innerHTML = `
                            <thead><tr><th>Product</th><th>Category</th><th>Price</th><th>Stock</th><th>Total Value</th><th>Status</th></tr></thead>
                            <tbody id="reportTableBody"></tbody>
                        `;
                        document.getElementById('reportTableBody').innerHTML = data.data.map(p => `
                            <tr>
                                <td>${escapeHtml(p.name)}</td>
                                <td>${escapeHtml(p.category_name || '-')}</td>
                                <td>₱${parseFloat(p.price).toLocaleString()}</td>
                                <td>${p.stock}</td>
                                <td>₱${(p.price * p.stock).toLocaleString()}</td>
                                <td>${p.stock <= p.min_stock ? '<span style="color:orange;">⚠ Low Stock</span>' : '<span style="color:green;">✓ In Stock</span>'}</td>
                            </tr>
                        `).join('');
                    } 
                    else if (type === 'products') {
                        document.querySelector('#reportContent h2').innerHTML = '<i class="fas fa-box"></i> Products List';
                        document.getElementById('reportStats').innerHTML = `<div class="stat-card"><i class="fas fa-boxes"></i><h3>${data.data.length}</h3><p>Total Products</p></div>`;
                        document.getElementById('reportTable').innerHTML = `
                            <thead><tr><th>ID</th><th>Product Name</th><th>Category</th><th>Price</th><th>Stock</th></thead>
                            <tbody id="reportTableBody"></tbody>
                        `;
                        document.getElementById('reportTableBody').innerHTML = data.data.map(p => `
                            <tr>
                                <td>${p.id}</td>
                                <td>${escapeHtml(p.name)}</td>
                                <td>${escapeHtml(p.category_name || '-')}</td>
                                <td>₱${parseFloat(p.price).toLocaleString()}</td>
                                <td>${p.stock}</td>
                            </tr>
                        `).join('');
                    }
                    else if (type === 'categories') {
                        document.querySelector('#reportContent h2').innerHTML = '<i class="fas fa-tags"></i> Categories List';
                        document.getElementById('reportStats').innerHTML = `<div class="stat-card"><i class="fas fa-tags"></i><h3>${data.data.length}</h3><p>Total Categories</p></div>`;
                        document.getElementById('reportTable').innerHTML = `
                            <thead><tr><th>ID</th><th>Category Name</th><th>Description</th><th>Status</th><th>Created</th></thead>
                            <tbody id="reportTableBody"></tbody>
                        `;
                        document.getElementById('reportTableBody').innerHTML = data.data.map(c => `
                            <tr>
                                <td>${c.id}</td>
                                <td>${escapeHtml(c.name)}</td>
                                <td>${escapeHtml(c.description || '-')}</td>
                                <td>${c.status}</td>
                                <td>${c.created_at || '-'}</td>
                            </tr>
                        `).join('');
                    }
                    else if (type === 'lowstock') {
                        document.querySelector('#reportContent h2').innerHTML = '<i class="fas fa-exclamation-triangle"></i> Low Stock Alert Report';
                        document.getElementById('reportStats').innerHTML = `<div class="stat-card"><i class="fas fa-exclamation-triangle"></i><h3>${data.data.length}</h3><p>Items Low on Stock</p></div>`;
                        document.getElementById('reportTable').innerHTML = `
                            <thead><tr><th>Product</th><th>Category</th><th>Current Stock</th><th>Min Stock</th><th>Need to Order</th></thead>
                            <tbody id="reportTableBody"></tbody>
                        `;
                        document.getElementById('reportTableBody').innerHTML = data.data.map(p => `
                            <tr>
                                <td>${escapeHtml(p.name)}</td>
                                <td>${escapeHtml(p.category_name || '-')}</td>
                                <td>${p.stock}</td>
                                <td>${p.min_stock}</td>
                                <td>${Math.max(0, p.min_stock - p.stock)} units</td>
                            </tr>
                        `).join('');
                    }
                })
                .catch(error => {
                    console.error('Error loading report:', error);
                    document.getElementById('reportTableBody').innerHTML = '<tr><td colspan="10" style="text-align:center; padding:40px;">Error loading report. Please try again.</td></tr>';
                });
        }
        
        function exportToCSV() {
            if (!currentReportData || currentReportData.length === 0) {
                alert('No data to export');
                return;
            }
            
            try {
                // Get headers from first object
                const headers = Object.keys(currentReportData[0]);
                let csv = headers.join(',') + '\n';
                
                // Add rows
                currentReportData.forEach(row => {
                    const values = headers.map(header => {
                        let value = row[header] || '';
                        // Wrap in quotes if contains comma
                        if (String(value).includes(',')) {
                            value = `"${value}"`;
                        }
                        return value;
                    });
                    csv += values.join(',') + '\n';
                });
                
                // Download file
                const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
                const url = URL.createObjectURL(blob);
                const a = document.createElement('a');
                a.href = url;
                a.download = `report_${new Date().toISOString().slice(0,19)}.csv`;
                document.body.appendChild(a);
                a.click();
                document.body.removeChild(a);
                URL.revokeObjectURL(url);
            } catch (error) {
                console.error('Error exporting CSV:', error);
                alert('Error exporting data');
            }
        }
        
        function escapeHtml(text) {
            if (!text) return '';
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }
        
        // Initialize with inventory report
        showReport('inventory', null);
    </script>
</body>
</html>