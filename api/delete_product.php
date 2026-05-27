<?php
header('Content-Type: application/json');
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once '../includes/auth.php';
requireRole('admin');

$response = ['success' => false, 'message' => ''];

// Get the raw input
$input = file_get_contents('php://input');
$data = json_decode($input, true);

$id = $data['id'] ?? 0;

if ($id <= 0) {
    $response['message'] = 'Invalid product ID';
    echo json_encode($response);
    exit();
}

$conn = getConnection();
if (!$conn) {
    $response['message'] = 'Database connection failed';
    echo json_encode($response);
    exit();
}

// Delete image files for this product
$upload_dir = $_SERVER['DOCUMENT_ROOT'] . '/3rj/uploads/products/';
$image_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
foreach ($image_extensions as $ext) {
    $image_path = $upload_dir . $id . '.' . $ext;
    if (file_exists($image_path)) {
        unlink($image_path);
    }
}

// Delete the product from database
$sql = "DELETE FROM products WHERE id = ?";
$stmt = $conn->prepare($sql);
if (!$stmt) {
    $response['message'] = 'Prepare failed: ' . $conn->error;
    echo json_encode($response);
    exit();
}

$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    $response['success'] = true;
    $response['message'] = 'Product and its image deleted successfully';
} else {
    $response['message'] = 'Database error: ' . $stmt->error;
}

$stmt->close();
$conn->close();
echo json_encode($response);
?>