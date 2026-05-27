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
$name = $data['name'] ?? '';
$description = $data['description'] ?? '';
$status = $data['status'] ?? 'active';

if (empty($name)) {
    $response['message'] = 'Category name is required';
    echo json_encode($response);
    exit();
}

$conn = getConnection();

// Check if category exists
$check = $conn->prepare("SELECT id FROM categories WHERE name = ?");
$check->bind_param("s", $name);
$check->execute();
$check->store_result();

if ($check->num_rows > 0) {
    $response['message'] = 'Category name already exists';
    echo json_encode($response);
    exit();
}

$sql = "INSERT INTO categories (name, description, status) VALUES (?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sss", $name, $description, $status);

if ($stmt->execute()) {
    $response['success'] = true;
    $response['message'] = 'Category added successfully';
} else {
    $response['message'] = 'Database error: ' . $conn->error;
}

$stmt->close();
$conn->close();
echo json_encode($response);
?>