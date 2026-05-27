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

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $response['message'] = 'Invalid request method';
    echo json_encode($response);
    exit();
}

$id = $_POST['id'] ?? 0;

if ($id <= 0) {
    $response['message'] = 'Invalid product ID';
    echo json_encode($response);
    exit();
}

$conn = getConnection();
if (!$conn) {
    $response['message'] = 'Database connection failed';
    echo json_encode($response);
    exit();
}

// Create uploads directory
$upload_dir = $_SERVER['DOCUMENT_ROOT'] . '/3rj/uploads/products/';
if (!file_exists($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}

// Handle image upload - delete old and save new
if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
    $file_extension = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
    $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'jfif'];
    
    if (in_array($file_extension, $allowed)) {
        // Delete old image files for this product
        $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'jfif'];
        foreach ($allowed_extensions as $ext) {
            $old_path = $upload_dir . $id . '.' . $ext;
            if (file_exists($old_path)) {
                unlink($old_path);
            }
        }
        
        // Save new image with product ID as filename
        $filename = $id . '.' . $file_extension;
        $destination = $upload_dir . $filename;
        
        if (move_uploaded_file($_FILES['image']['tmp_name'], $destination)) {
            $response['message'] = 'Image updated successfully';
        }
    }
}

$name = trim($_POST['name'] ?? '');
$category_id = $_POST['category_id'] ?? null;
$price = floatval($_POST['price'] ?? 0);
$stock = intval($_POST['stock'] ?? 0);
$min_stock = intval($_POST['min_stock'] ?? 10);
$description = trim($_POST['description'] ?? '');

if (empty($name) || $price <= 0) {
    $response['message'] = 'Product name and price are required';
    echo json_encode($response);
    exit();
}

$sql = "UPDATE products SET name = ?, category_id = ?, description = ?, price = ?, stock = ?, min_stock = ? WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sisdiii", $name, $category_id, $description, $price, $stock, $min_stock, $id);

if ($stmt->execute()) {
    $response['success'] = true;
    $response['message'] = 'Product updated successfully';
} else {
    $response['message'] = 'Database error: ' . $stmt->error;
}

$stmt->close();
$conn->close();
echo json_encode($response);
?>