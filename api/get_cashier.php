<?php
header('Content-Type: application/json');
error_reporting(0);
ini_set('display_errors', 0);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once '../includes/auth.php';
requireRole('admin');

$id = $_GET['id'] ?? 0;

if ($id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid ID']);
    exit();
}

$conn = getConnection();
$stmt = $conn->prepare("SELECT id, username, email, full_name, is_active, created_at FROM cashiers WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$cashier = $result->fetch_assoc();

if ($cashier) {
    echo json_encode(['success' => true, 'cashier' => $cashier]);
} else {
    echo json_encode(['success' => false, 'message' => 'Cashier not found']);
}

$stmt->close();
$conn->close();
?>