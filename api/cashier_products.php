<?php
header('Content-Type: application/json');
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once '../includes/auth.php';
requireRole('cashier');

$conn = getConnection();

// Get all active products
$sql = "SELECT p.*, c.name as category_name 
        FROM products p 
        LEFT JOIN categories c ON p.category_id = c.id 
        WHERE p.status = 'active'
        ORDER BY p.name ASC";
$result = $conn->query($sql);

$products = [];
$upload_folder = $_SERVER['DOCUMENT_ROOT'] . '/3rj/uploads/products/';

while ($row = $result->fetch_assoc()) {
    $image_found = null;
    
    // Look for image with product ID as filename
    $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'jfif'];
    foreach ($allowed_extensions as $ext) {
        $image_path = $upload_folder . $row['id'] . '.' . $ext;
        if (file_exists($image_path)) {
            $image_found = 'uploads/products/' . $row['id'] . '.' . $ext;
            break;
        }
    }
    
    $row['image'] = $image_found;
    $products[] = $row;
}

echo json_encode($products);
$conn->close();
?>