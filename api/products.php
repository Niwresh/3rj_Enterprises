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
        FROM products p 
        LEFT JOIN categories c ON p.category_id = c.id 
        ORDER BY p.id DESC";
$result = $conn->query($sql);

$products = [];
while ($row = $result->fetch_assoc()) {
    // Make sure image path is correct for display
    if ($row['image'] && !empty($row['image'])) {
        // Remove any duplicate paths
        $image = $row['image'];
        // If image path starts with '../', remove it for display
        $image = str_replace('../', '', $image);
        // If image path doesn't start with 'uploads/', add it
        if (strpos($image, 'uploads/') !== 0) {
            $image = 'uploads/products/' . basename($image);
        }
        $row['image'] = $image;
    }
    $products[] = $row;
}

echo json_encode($products);
$conn->close();
?>