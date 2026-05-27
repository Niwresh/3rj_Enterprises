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
    $response['message'] = 'Invalid variant ID';
    echo json_encode($response);
    exit();
}

$conn = getConnection();

// Delete image file
$img_sql = "SELECT image FROM product_variants WHERE id = ?";
$img_stmt = $conn->prepare($img_sql);
$img_stmt->bind_param("i", $id);
$img_stmt->execute();
$img_result = $img_stmt->get_result();
if ($img_row = $img_result->fetch_assoc()) {
    if ($img_row['image'] && file_exists('../' . $img_row['image'])) {
        unlink('../' . $img_row['image']);
    }
}

$sql = "DELETE FROM product_variants WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    $response['success'] = true;
    $response['message'] = 'Variant deleted successfully';
} else {
    $response['message'] = 'Database error: ' . $conn->error;
}

$stmt->close();
$conn->close();
echo json_encode($response);
?>