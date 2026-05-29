<?php
/**
 * AUTO-DELETE SCRIPT - Run this via cron job daily
 * This will automatically delete sales older than 30 days
 * 
 * To set up cron job (run daily at 2 AM):
 * 0 2 * * * php /path/to/your/api/auto_delete_old_sales.php
 */

header('Content-Type: application/json');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once '../includes/auth.php';
requireRole('admin');

$conn = getConnection();

// Calculate date 30 days ago
$thirty_days_ago = date('Y-m-d H:i:s', strtotime('-30 days'));

// Start transaction
$conn->begin_transaction();

try {
    // Get all sales older than 30 days
    $find_sales = $conn->prepare("SELECT id FROM sales WHERE created_at < ?");
    $find_sales->bind_param("s", $thirty_days_ago);
    $find_sales->execute();
    $result = $find_sales->get_result();
    
    $old_sales = [];
    while ($row = $result->fetch_assoc()) {
        $old_sales[] = $row['id'];
    }
    $find_sales->close();
    
    if (count($old_sales) > 0) {
        // Delete sale_items for old sales
        $ids_string = implode(',', $old_sales);
        $delete_items = $conn->prepare("DELETE FROM sale_items WHERE sale_id IN ($ids_string)");
        $delete_items->execute();
        $delete_items->close();
        
        // Delete old sales
        $delete_sales = $conn->prepare("DELETE FROM sales WHERE id IN ($ids_string)");
        $delete_sales->execute();
        $deleted_count = $delete_sales->affected_rows;
        $delete_sales->close();
        
        $conn->commit();
        
        echo json_encode([
            'success' => true,
            'message' => "Auto-deleted $deleted_count sales older than 30 days",
            'deleted_count' => $deleted_count
        ]);
    } else {
        echo json_encode([
            'success' => true,
            'message' => 'No sales older than 30 days found'
        ]);
    }
    
} catch (Exception $e) {
    $conn->rollback();
    echo json_encode([
        'success' => false,
        'message' => 'Error: ' . $e->getMessage()
    ]);
}

$conn->close();
?>