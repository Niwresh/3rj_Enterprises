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
$name = trim($data['name'] ?? '');
$category_id = $data['category_id'] ?? null;
$description = trim($data['description'] ?? '');
$status = $data['status'] ?? 'active';

if (empty($name)) {
    $response['message'] = 'Part name is required';
    echo json_encode($response);
    exit();
}

$conn = getConnection();

$sql = "INSERT INTO parts (part_name, category_id, description, status) VALUES (?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("siss", $name, $category_id, $description, $status);

if ($stmt->execute()) {
    $response['success'] = true;
    $response['message'] = 'Part added successfully';
} else {
    $response['message'] = 'Database error: ' . $conn->error;
}

$stmt->close();
$conn->close();
echo json_encode($response);
?>