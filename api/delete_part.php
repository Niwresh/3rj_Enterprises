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
    $response['message'] = 'Invalid part ID';
    echo json_encode($response);
    exit();
}

$conn = getConnection();

// Delete all variants and their images first
$variants_sql = "SELECT image FROM product_variants WHERE part_id = ?";
$variants_stmt = $conn->prepare($variants_sql);
$variants_stmt->bind_param("i", $id);
$variants_stmt->execute();
$variants_result = $variants_stmt->get_result();
while ($variant = $variants_result->fetch_assoc()) {
    if ($variant['image'] && file_exists('../' . $variant['image'])) {
        unlink('../' . $variant['image']);
    }
}

$delete_variants = $conn->prepare("DELETE FROM product_variants WHERE part_id = ?");
$delete_variants->bind_param("i", $id);
$delete_variants->execute();

$sql = "DELETE FROM parts WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    $response['success'] = true;
    $response['message'] = 'Part and all its variants deleted successfully';
} else {
    $response['message'] = 'Database error: ' . $conn->error;
}

$stmt->close();
$conn->close();
echo json_encode($response);
?>