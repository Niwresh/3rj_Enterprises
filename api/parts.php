<?php
header('Content-Type: application/json');
error_reporting(0);
ini_set('display_errors', 0);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once '../includes/auth.php';
requireRole('admin');

$conn = getConnection();
$sql = "SELECT p.*, c.name as category_name 
        FROM parts p 
        LEFT JOIN categories c ON p.category_id = c.id 
        ORDER BY p.id DESC";
$result = $conn->query($sql);

$parts = [];
while ($row = $result->fetch_assoc()) {
    $parts[] = $row;
}

echo json_encode($parts);
$conn->close();
?>