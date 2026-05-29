<?php
header('Content-Type: application/json');
error_reporting(0);
ini_set('display_errors', 0);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once '../includes/auth.php';
requireRole('admin');

$response = ['success' => false, 'message' => ''];
$data = json_decode(file_get_contents('php://input'), true);
$id = $data['id'] ?? 0;

if ($id <= 0) {
    $response['message'] = 'Invalid sale ID';
    echo json_encode($response);
    exit();
}

$conn = getConnection();

// Start transaction
$conn->begin_transaction();

try {
    // First delete the sale items (to avoid orphaned records)
    $delete_items = $conn->prepare("DELETE FROM sale_items WHERE sale_id = ?");
    $delete_items->bind_param("i", $id);
    $delete_items->execute();
    $delete_items->close();
    
    // Then delete the sale record
    $delete_sale = $conn->prepare("DELETE FROM sales WHERE id = ?");
    $delete_sale->bind_param("i", $id);
    $delete_sale->execute();
    
    if ($delete_sale->affected_rows === 0) {
        throw new Exception('Sale record not found');
    }
    
    $delete_sale->close();
    
    // Commit transaction
    $conn->commit();
    
    $response['success'] = true;
    $response['message'] = 'Sale and all items deleted successfully';
    
} catch (Exception $e) {
    // Rollback on error
    $conn->rollback();
    $response['message'] = 'Error: ' . $e->getMessage();
}

$conn->close();
echo json_encode($response);
?>