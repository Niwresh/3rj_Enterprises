<?php
header('Content-Type: application/json');
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once '../includes/auth.php';
requireRole('admin');

$conn = getConnection();
$period = $_GET['period'] ?? 'month';
$start_date = $_GET['start_date'] ?? '';
$end_date = $_GET['end_date'] ?? '';
$search = $_GET['search'] ?? '';

// Build date filter
if ($period === 'custom' && $start_date && $end_date) {
    $date_filter = "DATE(s.created_at) BETWEEN '$start_date' AND '$end_date'";
} else {
    switch($period) {
        case 'today':
            $date_filter = "DATE(s.created_at) = CURDATE()";
            break;
        case 'yesterday':
            $date_filter = "DATE(s.created_at) = DATE_SUB(CURDATE(), INTERVAL 1 DAY)";
            break;
        case 'week':
            $date_filter = "YEARWEEK(s.created_at) = YEARWEEK(CURDATE())";
            break;
        case 'month':
            $date_filter = "MONTH(s.created_at) = MONTH(CURDATE()) AND YEAR(s.created_at) = YEAR(CURDATE())";
            break;
        case 'last_month':
            $date_filter = "MONTH(s.created_at) = MONTH(DATE_SUB(CURDATE(), INTERVAL 1 MONTH)) AND YEAR(s.created_at) = YEAR(DATE_SUB(CURDATE(), INTERVAL 1 MONTH))";
            break;
        case 'year':
            $date_filter = "YEAR(s.created_at) = YEAR(CURDATE())";
            break;
        case 'last_year':
            $date_filter = "YEAR(s.created_at) = YEAR(DATE_SUB(CURDATE(), INTERVAL 1 YEAR))";
            break;
        default:
            $date_filter = "MONTH(s.created_at) = MONTH(CURDATE()) AND YEAR(s.created_at) = YEAR(CURDATE())";
    }
}

// Build search filter
$search_filter = "";
if (!empty($search)) {
    $search_filter = " AND (s.invoice_no LIKE '%$search%' OR s.cashier_name LIKE '%$search%' OR s.customer_name LIKE '%$search%')";
}

// Get sales summary
$summary_sql = "SELECT 
                    COUNT(*) as total_transactions,
                    COALESCE(SUM(total_amount), 0) as total_sales,
                    COALESCE(AVG(total_amount), 0) as average_sale,
                    COUNT(DISTINCT cashier_id) as active_cashiers
                FROM sales s 
                WHERE $date_filter $search_filter";
$summary_result = $conn->query($summary_sql);
$summary = $summary_result->fetch_assoc();

// Get all sales with items
$sales_sql = "SELECT s.*, 
                     (SELECT COUNT(*) FROM sale_items WHERE sale_id = s.id) as item_count 
              FROM sales s 
              WHERE $date_filter $search_filter
              ORDER BY s.created_at DESC";
$sales_result = $conn->query($sales_sql);
$sales = [];
while ($row = $sales_result->fetch_assoc()) {
    // Get items for this sale - FIXED: use sale_items not sales_items
    $items_sql = "SELECT * FROM sale_items WHERE sale_id = " . $row['id'];
    $items_result = $conn->query($items_sql);
    $items = [];
    while ($item = $items_result->fetch_assoc()) {
        $items[] = $item;
    }
    $row['items'] = $items;
    $sales[] = $row;
}

echo json_encode([
    'success' => true,
    'summary' => $summary,
    'sales' => $sales,
    'filters' => ['period' => $period, 'search' => $search]
]);
$conn->close();
?>