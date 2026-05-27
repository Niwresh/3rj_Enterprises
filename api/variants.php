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
$sql = "SELECT v.*, p.part_name, b.brand_name, c.name as category_name 
        FROM product_variants v
        LEFT JOIN parts p ON v.part_id = p.id
        LEFT JOIN brands b ON v.brand_id = b.id
        LEFT JOIN categories c ON p.category_id = c.id
        ORDER BY v.id DESC";
$result = $conn->query($sql);

$variants = [];
while ($row = $result->fetch_assoc()) {
    $variants[] = $row;
}

echo json_encode($variants);
$conn->close();
?>