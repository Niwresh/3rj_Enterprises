<?php
require_once '../includes/auth.php';
requireRole('admin');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sales Management - 3RJ's Auto Trading</title>
    <link rel="stylesheet" href="../assests/css/sales.css">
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
                <!-- Filter Section with Dropdown -->
                <div class="filter-section">
                    <div class="filter-group">
                        <label><i class="fas fa-calendar-alt"></i> Period</label>
                        <select id="periodSelect">
                            <option value="today">Today</option>
                            <option value="yesterday">Yesterday</option>
                            <option value="week">This Week</option>
                            <option value="month" selected>This Month</option>
                            <option value="last_month">Last Month</option>
                            <option value="year">This Year</option>
                            <option value="last_year">Last Year</option>
                            <option value="custom">Custom Range</option>
                        </select>
                    </div>
                    <div class="filter-group" id="dateRangeGroup" style="display: none;">
                        <label><i class="fas fa-calendar"></i> Date Range</label>
                        <div style="display: flex; gap: 10px;">
                            <input type="date" id="startDate" placeholder="Start Date">
                            <span>to</span>
                            <input type="date" id="endDate" placeholder="End Date">
                        </div>
                    </div>
                    <div class="filter-group">
                        <label><i class="fas fa-search"></i> Search</label>
                        <input type="text" id="searchInput" placeholder="Search by Invoice #, Cashier, or Customer...">
                    </div>
                    <button class="search-btn" onclick="loadSales()"><i class="fas fa-search"></i> Search</button>
                    <button class="reset-btn" onclick="resetFilters()"><i class="fas fa-sync-alt"></i> Reset</button>
                </div>
                
                <!-- Statistics Cards -->
                <div class="stats-grid" id="statsGrid">
                    <div class="stat-card"><i class="fas fa-chart-line"></i><h3 id="totalSales">₱0</h3><p>Total Sales</p></div>
                    <div class="stat-card"><i class="fas fa-receipt"></i><h3 id="totalTransactions">0</h3><p>Transactions</p></div>
                    <div class="stat-card"><i class="fas fa-chart-simple"></i><h3 id="averageSale">₱0</h3><p>Average Sale</p></div>
                    <div class="stat-card"><i class="fas fa-users"></i><h3 id="activeCashiers">0</h3><p>Active Cashiers</p></div>
                </div>
                
                <!-- Sales Table -->
                <div class="section">
                    <h2><i class="fas fa-receipt"></i> Sales Transactions</h2>
                    <div style="overflow-x: auto;">
                        <table id="salesTable">
                            <thead>
                                <tr>
                                    <th>Invoice #</th>
                                    <th>Cashier</th>
                                    <th>Customer</th>
                                    <th>Items</th>
                                    <th>Total</th>
                                    <th>Payment</th>
                                    <th>Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="salesTableBody"></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Invoice Modal -->
    <div id="invoiceModal" class="modal">
        <div class="modal-content">
            <h3 id="invoiceTitle">Sales Invoice</h3>
            <div id="invoiceContent"></div>
            <div style="margin-top: 20px; text-align: center;">
                <button class="btn" onclick="printInvoice()"><i class="fas fa-print"></i> Print</button>
                <button class="btn btn-danger" onclick="deleteInvoice()"><i class="fas fa-trash"></i> Delete</button>
                <button class="btn" onclick="closeInvoiceModal()">Close</button>
            </div>
        </div>
    </div>
    
    <script>
        let currentSales = [];
        let currentPeriod = 'month';
        
        // Show/hide custom date range
        document.getElementById('periodSelect').addEventListener('change', function() {
            const dateRangeGroup = document.getElementById('dateRangeGroup');
            if (this.value === 'custom') {
                dateRangeGroup.style.display = 'block';
            } else {
                dateRangeGroup.style.display = 'none';
            }
            loadSales();
        });
        
        function getDateRange() {
            const period = document.getElementById('periodSelect').value;
            const today = new Date();
            const startDateInput = document.getElementById('startDate');
            const endDateInput = document.getElementById('endDate');
            
            if (period === 'custom') {
                if (startDateInput.value && endDateInput.value) {
                    return { start: startDateInput.value, end: endDateInput.value };
                }
                return { start: '', end: '' };
            }
            
            let start = new Date();
            let end = new Date();
            
            switch(period) {
                case 'today':
                    start = new Date(today.getFullYear(), today.getMonth(), today.getDate());
                    end = new Date(today.getFullYear(), today.getMonth(), today.getDate(), 23, 59, 59);
                    break;
                case 'yesterday':
                    start = new Date(today.getFullYear(), today.getMonth(), today.getDate() - 1);
                    end = new Date(today.getFullYear(), today.getMonth(), today.getDate() - 1, 23, 59, 59);
                    break;
                case 'week':
                    const firstDay = today.getDate() - today.getDay();
                    start = new Date(today.getFullYear(), today.getMonth(), firstDay);
                    end = new Date(today.getFullYear(), today.getMonth(), firstDay + 6, 23, 59, 59);
                    break;
                case 'month':
                    start = new Date(today.getFullYear(), today.getMonth(), 1);
                    end = new Date(today.getFullYear(), today.getMonth() + 1, 0, 23, 59, 59);
                    break;
                case 'last_month':
                    start = new Date(today.getFullYear(), today.getMonth() - 1, 1);
                    end = new Date(today.getFullYear(), today.getMonth(), 0, 23, 59, 59);
                    break;
                case 'year':
                    start = new Date(today.getFullYear(), 0, 1);
                    end = new Date(today.getFullYear(), 11, 31, 23, 59, 59);
                    break;
                case 'last_year':
                    start = new Date(today.getFullYear() - 1, 0, 1);
                    end = new Date(today.getFullYear() - 1, 11, 31, 23, 59, 59);
                    break;
            }
            
            return {
                start: start.toISOString().split('T')[0],
                end: end.toISOString().split('T')[0]
            };
        }
        
        function loadSales() {
            const dateRange = getDateRange();
            const searchTerm = document.getElementById('searchInput').value;
            const period = document.getElementById('periodSelect').value;
            
            let url = `../api/sales.php?period=${period}`;
            if (dateRange.start && dateRange.end) {
                url += `&start_date=${dateRange.start}&end_date=${dateRange.end}`;
            }
            if (searchTerm) {
                url += `&search=${encodeURIComponent(searchTerm)}`;
            }
            
            fetch(url)
                .then(res => res.json())
                .then(data => {
                    currentSales = data.sales || [];
                    document.getElementById('totalSales').innerHTML = '₱' + parseFloat(data.summary?.total_sales || 0).toLocaleString();
                    document.getElementById('totalTransactions').innerText = data.summary?.total_transactions || 0;
                    document.getElementById('averageSale').innerHTML = '₱' + parseFloat(data.summary?.average_sale || 0).toLocaleString();
                    document.getElementById('activeCashiers').innerText = data.summary?.active_cashiers || 0;
                    
                    const tbody = document.getElementById('salesTableBody');
                    if (currentSales.length === 0) {
                        tbody.innerHTML = '<tr><td colspan="8" class="no-data"><i class="fas fa-inbox"></i> No sales records found</td></tr>';
                    } else {
                        tbody.innerHTML = currentSales.map(s => `
                            <tr>
                                <td>${s.invoice_no || 'N/A'}
                                <td>${s.cashier_name || 'System'}
                                <td>${s.customer_name || 'Walk-in Customer'}
                                <td>${s.items_count || s.items?.length || 0}
                                <td>₱${parseFloat(s.total_amount).toLocaleString()}
                                <td>${(s.payment_method || 'cash').toUpperCase()}
                                <td>${new Date(s.created_at).toLocaleString()}
                                <td><button class="btn btn-sm" onclick="viewInvoice(${s.id})"><i class="fas fa-eye"></i> View</button>
                            </tr>
                        `).join('');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    document.getElementById('salesTableBody').innerHTML = '<tr><td colspan="8" class="no-data"><i class="fas fa-exclamation-triangle"></i> Error loading sales data</td></tr>';
                });
        }
        
        function resetFilters() {
            document.getElementById('periodSelect').value = 'month';
            document.getElementById('searchInput').value = '';
            document.getElementById('startDate').value = '';
            document.getElementById('endDate').value = '';
            document.getElementById('dateRangeGroup').style.display = 'none';
            loadSales();
        }
        
        let currentInvoiceId = null;
        
        function viewInvoice(id) {
            currentInvoiceId = id;
            const sale = currentSales.find(s => s.id == id);
            if (sale) {
                const itemsHtml = sale.items && sale.items.length ? sale.items.map(item => `
                    <tr>
                        <td>${item.product_name || 'Product'}
                        <td>${item.quantity}
                        <td>₱${parseFloat(item.price).toLocaleString()}
                        <td>₱${parseFloat(item.subtotal).toLocaleString()}
                    </tr>
                `).join('') : '<tr><td colspan="4">No items found</td></tr>';
                
                document.getElementById('invoiceContent').innerHTML = `
                    <div class="invoice-card">
                        <div class="invoice-header">
                            <div>
                                <strong>3RJ's Auto Trading</strong><br>
                                123 Auto Row, Manila<br>
                                Tel: +63 912 345 6789<br>
                                Email: admin@3rjs.com
                            </div>
                            <div>
                                <strong>SALES INVOICE</strong><br>
                                #${sale.invoice_no}<br>
                                Date: ${new Date(sale.created_at).toLocaleString()}
                            </div>
                        </div>
                        <div style="margin-top: 15px;">
                            <strong>Cashier:</strong> ${sale.cashier_name || 'System'}<br>
                            <strong>Customer:</strong> ${sale.customer_name || 'Walk-in Customer'}
                        </div>
                        <div class="invoice-items">
                            <table style="width:100%; margin-top:15px; border-collapse: collapse;">
                                <thead>
                                    <tr style="background: #e0e0e0;">
                                        <th style="padding: 8px; text-align: left;">Item</th>
                                        <th style="padding: 8px; text-align: center;">Qty</th>
                                        <th style="padding: 8px; text-align: right;">Price</th>
                                        <th style="padding: 8px; text-align: right;">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>${itemsHtml}</tbody>
                            </table>
                        </div>
                        <div class="invoice-total">
                            <strong>Total Amount: ₱${parseFloat(sale.total_amount).toLocaleString()}</strong><br>
                            Payment Method: ${(sale.payment_method || 'Cash').toUpperCase()}<br>
                            Amount Paid: ₱${parseFloat(sale.payment_amount || sale.total_amount).toLocaleString()}<br>
                            Change: ₱${parseFloat(sale.change_amount || 0).toLocaleString()}
                        </div>
                        <div style="text-align: center; margin-top: 20px; font-size: 12px; color: #666;">
                            Thank you for shopping at 3RJ's Auto Trading!<br>
                            No return/refund after 7 days
                        </div>
                    </div>
                `;
                document.getElementById('invoiceModal').style.display = 'flex';
            }
        }
        
        function printInvoice() {
            const printContent = document.getElementById('invoiceContent').innerHTML;
            const printWindow = window.open('', '_blank');
            printWindow.document.write(`
                <html>
                <head>
                    <title>Invoice</title>
                    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
                    <style>
                        body { font-family: 'Poppins', sans-serif; padding: 20px; }
                        @media print {
                            .no-print { display: none; }
                            body { padding: 0; }
                        }
                        table { width: 100%; border-collapse: collapse; }
                        th, td { padding: 8px; text-align: left; border-bottom: 1px solid #ddd; }
                        th { background: #f5f5f5; }
                    </style>
                </head>
                <body>${printContent}<div class="no-print" style="text-align:center; margin-top:20px;"><button onclick="window.print()">Print</button></div>
                </body>
                </html>
            `);
            printWindow.document.close();
        }
        
        function deleteInvoice() {
            if (confirm('Are you sure you want to delete this invoice? This action cannot be undone.')) {
                fetch('../api/delete/delete_sale.php', {
                    method: 'POST',
                    body: JSON.stringify({id: currentInvoiceId}),
                    headers: {'Content-Type': 'application/json'}
                })
                .then(res => res.json())
                .then(result => {
                    if (result.success) {
                        alert('Invoice deleted successfully');
                        closeInvoiceModal();
                        loadSales();
                    } else {
                        alert('Error: ' + result.message);
                    }
                })
                .catch(error => {
                    alert('Error deleting invoice');
                });
            }
        }
        
        function closeInvoiceModal() { 
            document.getElementById('invoiceModal').style.display = 'none'; 
        }
        
        // Load sales on page load
        loadSales();
        
        // Allow Enter key to search
        document.getElementById('searchInput').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                loadSales();
            }
        });
    </script>
</body>
</html>