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

// Get image path to delete file
$img_sql = "SELECT image FROM products WHERE id = ?";
$img_stmt = $conn->prepare($img_sql);
if ($img_stmt) {
    $img_stmt->bind_param("i", $id);
    $img_stmt->execute();
    $img_result = $img_stmt->get_result();
    if ($img_row = $img_result->fetch_assoc()) {
        if ($img_row['image'] && file_exists('../' . $img_row['image'])) {
            unlink('../' . $img_row['image']);
        }
    }
    $img_stmt->close();
}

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
    $response['message'] = 'Product deleted successfully';
} else {
    $response['message'] = 'Database error: ' . $stmt->error;
}

$stmt->close();
$conn->close();
echo json_encode($response);
?>