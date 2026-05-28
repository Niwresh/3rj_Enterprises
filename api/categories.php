<?php
header('Content-Type: application/json');
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check authentication
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Not authenticated']);
    exit;
}

require_once '../includes/auth.php';

// Allow both admin and cashier
if ($_SESSION['role'] !== 'admin' && $_SESSION['role'] !== 'cashier') {
    http_response_code(403);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$conn = getConnection();

// For cashiers, only show active categories
if ($_SESSION['role'] === 'cashier') {
    $sql = "SELECT * FROM categories WHERE status = 'active' ORDER BY name";
} else {
    $sql = "SELECT * FROM categories ORDER BY name";
}

$result = $conn->query($sql);

if (!$result) {
    echo json_encode(['error' => 'Database error: ' . $conn->error]);
    exit;
}

$categories = [];
while ($row = $result->fetch_assoc()) {
    $categories[] = $row;
}

echo json_encode($categories);
$conn->close();
?>