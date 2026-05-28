<?php
header('Content-Type: application/json');
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once '../includes/auth.php';
requireRole('cashier');

$conn = getConnection();

$search = isset($_GET['search']) ? $_GET['search'] : '';
$filter = isset($_GET['filter']) ? $_GET['filter'] : 'today';

// Build date filter
$date_condition = "";
switch ($filter) {
    case 'today':
        $date_condition = "DATE(s.created_at) = CURDATE()";
        break;
    case 'week':
        $date_condition = "YEARWEEK(s.created_at) = YEARWEEK(CURDATE())";
        break;
    case 'month':
        $date_condition = "MONTH(s.created_at) = MONTH(CURDATE()) AND YEAR(s.created_at) = YEAR(CURDATE())";
        break;
    default:
        $date_condition = "1=1";
}

// Get sales with search
$sql = "SELECT s.*, 
        (SELECT COUNT(*) FROM sale_items WHERE sale_id = s.id) as item_count 
        FROM sales s 
        WHERE $date_condition 
        AND (s.invoice_no LIKE ? OR s.customer_name LIKE ?) 
        ORDER BY s.created_at DESC";

$search_term = "%$search%";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $search_term, $search_term);
$stmt->execute();
$result = $stmt->get_result();

$sales = [];
while ($row = $result->fetch_assoc()) {
    $sales[] = $row;
}

echo json_encode($sales);
$conn->close();
?>