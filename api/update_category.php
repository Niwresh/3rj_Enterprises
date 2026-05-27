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
$name = $data['name'] ?? '';
$description = $data['description'] ?? '';
$status = $data['status'] ?? 'active';

if (empty($name) || $id <= 0) {
    $response['message'] = 'Invalid data';
    echo json_encode($response);
    exit();
}

$conn = getConnection();

// Check if category exists (excluding current)
$check = $conn->prepare("SELECT id FROM categories WHERE name = ? AND id != ?");
$check->bind_param("si", $name, $id);
$check->execute();
$check->store_result();

if ($check->num_rows > 0) {
    $response['message'] = 'Category name already exists';
    echo json_encode($response);
    exit();
}

$sql = "UPDATE categories SET name = ?, description = ?, status = ? WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sssi", $name, $description, $status, $id);

if ($stmt->execute()) {
    $response['success'] = true;
    $response['message'] = 'Category updated successfully';
} else {
    $response['message'] = 'Database error: ' . $conn->error;
}

$stmt->close();
$conn->close();
echo json_encode($response);
?>