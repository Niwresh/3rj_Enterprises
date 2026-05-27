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
    $response['message'] = 'Invalid brand ID';
    echo json_encode($response);
    exit();
}

$conn = getConnection();

// Check if brand has variants
$check = $conn->prepare("SELECT id FROM product_variants WHERE brand_id = ? LIMIT 1");
$check->bind_param("i", $id);
$check->execute();
$check->store_result();

if ($check->num_rows > 0) {
    $response['message'] = 'Cannot delete brand with existing product variants';
    echo json_encode($response);
    exit();
}

$sql = "DELETE FROM brands WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    $response['success'] = true;
    $response['message'] = 'Brand deleted successfully';
} else {
    $response['message'] = 'Database error: ' . $conn->error;
}

$stmt->close();
$conn->close();
echo json_encode($response);
?>