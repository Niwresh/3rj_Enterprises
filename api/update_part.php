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
$name = trim($data['name'] ?? '');
$category_id = $data['category_id'] ?? null;
$description = trim($data['description'] ?? '');
$status = $data['status'] ?? 'active';

if (empty($name) || $id <= 0) {
    $response['message'] = 'Invalid data';
    echo json_encode($response);
    exit();
}

$conn = getConnection();

$sql = "UPDATE parts SET part_name = ?, category_id = ?, description = ?, status = ? WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sissi", $name, $category_id, $description, $status, $id);

if ($stmt->execute()) {
    $response['success'] = true;
    $response['message'] = 'Part updated successfully';
} else {
    $response['message'] = 'Database error: ' . $conn->error;
}

$stmt->close();
$conn->close();
echo json_encode($response);
?>