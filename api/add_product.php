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

// Create uploads directory with absolute path
$upload_dir = $_SERVER['DOCUMENT_ROOT'] . '/3rj/uploads/products/';
if (!file_exists($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}

$image_path = null;
if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
    // Get file info
    $file_name = $_FILES['image']['name'];
    $file_tmp = $_FILES['image']['tmp_name'];
    $file_size = $_FILES['image']['size'];
    
    // Get file extension
    $file_extension = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
    
    // Also check MIME type
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime_type = finfo_file($finfo, $file_tmp);
    finfo_close($finfo);
    
    // Allowed extensions and MIME types
    $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'jfif', 'bmp', 'svg'];
    $allowed_mimes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp', 'image/bmp', 'image/svg+xml'];
    
    // Check if file size is too large (5MB max)
    if ($file_size > 5 * 1024 * 1024) {
        $response['message'] = 'Image file is too large. Maximum size is 5MB.';
        echo json_encode($response);
        exit();
    }
    
    // Check if extension or MIME type is allowed
    if (in_array($file_extension, $allowed_extensions) || in_array($mime_type, $allowed_mimes)) {
        // Generate unique filename
        $filename = time() . '_' . uniqid() . '.' . $file_extension;
        $destination = $upload_dir . $filename;
        
        if (move_uploaded_file($file_tmp, $destination)) {
            $image_path = 'uploads/products/' . $filename;
        } else {
            $response['message'] = 'Failed to move uploaded file';
            echo json_encode($response);
            exit();
        }
    } else {
        $response['message'] = 'Invalid image type. Allowed: JPG, JPEG, PNG, GIF, WEBP';
        echo json_encode($response);
        exit();
    }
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

$sql = "INSERT INTO products (name, category_id, description, price, stock, min_stock, image, status) 
        VALUES (?, ?, ?, ?, ?, ?, ?, 'active')";
$stmt = $conn->prepare($sql);
if (!$stmt) {
    $response['message'] = 'Prepare failed: ' . $conn->error;
    echo json_encode($response);
    exit();
}

$stmt->bind_param("sisdiii", $name, $category_id, $description, $price, $stock, $min_stock, $image_path);

if ($stmt->execute()) {
    $response['success'] = true;
    $response['message'] = 'Product added successfully';
    $response['id'] = $stmt->insert_id;
} else {
    $response['message'] = 'Database error: ' . $stmt->error;
}

$stmt->close();
$conn->close();
echo json_encode($response);
?>