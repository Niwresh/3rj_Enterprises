<?php
header('Content-Type: application/json');
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once '../includes/auth.php';
requireRole('admin');

$response = ['success' => false, 'message' => ''];

// Create uploads directory - CORRECT PATH
$upload_dir = $_SERVER['DOCUMENT_ROOT'] . '/3rj/uploads/products/';
if (!file_exists($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}

$conn = getConnection();
if (!$conn) {
    $response['message'] = 'Database connection failed';
    echo json_encode($response);
    exit();
}

$name = trim($_POST['name'] ?? '');
$category_id = $_POST['category_id'] ?? null;
$price = floatval($_POST['price'] ?? 0);
$stock = intval($_POST['stock'] ?? 0);
$min_stock = intval($_POST['min_stock'] ?? 10);
$description = trim($_POST['description'] ?? '');

if (empty($name) || empty($category_id) || $price <= 0) {
    $response['message'] = 'Product name, category, and price are required';
    echo json_encode($response);
    exit();
}

// Insert product
$sql = "INSERT INTO products (name, category_id, description, price, stock, min_stock, status) 
        VALUES (?, ?, ?, ?, ?, ?, 'active')";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sisdii", $name, $category_id, $description, $price, $stock, $min_stock);

if ($stmt->execute()) {
    $product_id = $stmt->insert_id;
    $response['success'] = true;
    $response['message'] = 'Product added successfully';
    $response['id'] = $product_id;
    
    // Save image using product ID as filename
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $file_extension = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'jfif'];
        
        if (in_array($file_extension, $allowed)) {
            // Use product ID as the filename
            $filename = $product_id . '.' . $file_extension;
            $destination = $upload_dir . $filename;
            
            if (move_uploaded_file($_FILES['image']['tmp_name'], $destination)) {
                $response['message'] .= ' and image saved as ' . $filename;
            } else {
                $response['message'] .= ' but image upload failed';
            }
        } else {
            $response['message'] .= ' but invalid image type';
        }
    }
} else {
    $response['message'] = 'Database error: ' . $stmt->error;
}

$stmt->close();
$conn->close();
echo json_encode($response);
?>