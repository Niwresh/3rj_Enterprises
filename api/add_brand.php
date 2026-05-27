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
$description = trim($data['description'] ?? '');
$status = $data['status'] ?? 'active';

if (empty($name)) {
    $response['message'] = 'Brand name is required';
    echo json_encode($response);
    exit();
}

$conn = getConnection();

$check = $conn->prepare("SELECT id FROM brands WHERE brand_name = ?");
$check->bind_param("s", $name);
$check->execute();
$check->store_result();

if ($check->num_rows > 0) {
    $response['message'] = 'Brand name already exists';
    echo json_encode($response);
    exit();
}

$sql = "INSERT INTO brands (brand_name, description, status) VALUES (?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sss", $name, $description, $status);

if ($stmt->execute()) {
    $response['success'] = true;
    $response['message'] = 'Brand added successfully';
} else {
    $response['message'] = 'Database error: ' . $conn->error;
}

$stmt->close();
$conn->close();
echo json_encode($response);
?>