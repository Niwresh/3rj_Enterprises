<?php
header('Content-Type: application/json');
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check authentication first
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

// For cashiers, only show active products
if ($_SESSION['role'] === 'cashier') {
    $sql = "SELECT p.*, c.name as category_name 
            FROM products p 
            LEFT JOIN categories c ON p.category_id = c.id 
            WHERE p.status = 'active'
            ORDER BY p.name ASC";
} else {
    $sql = "SELECT p.*, c.name as category_name 
            FROM products p 
            LEFT JOIN categories c ON p.category_id = c.id 
            ORDER BY p.id DESC";
}

$result = $conn->query($sql);

if (!$result) {
    echo json_encode(['error' => 'Database error: ' . $conn->error]);
    exit;
}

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