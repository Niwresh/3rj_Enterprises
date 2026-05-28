<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
error_reporting(E_ALL);
ini_set('display_errors', 1);

// No authentication required for public catalog
require_once '../config/databse.php';

$conn = getConnection();

if (!$conn) {
    echo json_encode(['error' => 'Database connection failed']);
    exit;
}

// Only show active products with stock > 0 for public view
$sql = "SELECT p.*, c.name as category_name 
        FROM products p 
        LEFT JOIN categories c ON p.category_id = c.id 
        WHERE p.status = 'active' AND p.stock > 0
        ORDER BY p.name ASC";

$result = $conn->query($sql);

if (!$result) {
    echo json_encode(['error' => 'Database error: ' . $conn->error]);
    $conn->close();
    exit;
}

$products = [];

// Correct path for images - adjust based on your structure
$upload_folder = $_SERVER['DOCUMENT_ROOT'] . '/3rj/uploads/products/';

while ($row = $result->fetch_assoc()) {
    $image_found = null;
    
    // Look for image with product ID as filename
    $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'jfif'];
    foreach ($allowed_extensions as $ext) {
        $image_path = $upload_folder . $row['id'] . '.' . $ext;
        if (file_exists($image_path)) {
            $image_found = '/3rj/uploads/products/' . $row['id'] . '.' . $ext;
            break;
        }
    }
    
    $row['image'] = $image_found;
    $products[] = $row;
}

echo json_encode($products);
$conn->close();
?>