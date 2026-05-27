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

// Handle image upload
$image_path = null;
if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
    $file_name = $_FILES['image']['name'];
    $file_tmp = $_FILES['image']['tmp_name'];
    $file_size = $_FILES['image']['size'];
    
    $file_extension = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
    
    // Check MIME type
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime_type = finfo_file($finfo, $file_tmp);
    finfo_close($finfo);
    
    $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'jfif', 'bmp', 'svg'];
    $allowed_mimes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp', 'image/bmp', 'image/svg+xml'];
    
    if ($file_size > 5 * 1024 * 1024) {
        $response['message'] = 'Image file is too large. Maximum size is 5MB.';
        echo json_encode($response);
        exit();
    }
    
    if (in_array($file_extension, $allowed_extensions) || in_array($mime_type, $allowed_mimes)) {
        // Delete old image
        $old_img = $conn->prepare("SELECT image FROM products WHERE id = ?");
        if ($old_img) {
            $old_img->bind_param("i", $id);
            $old_img->execute();
            $old_result = $old_img->get_result();
            if ($old_row = $old_result->fetch_assoc()) {
                if ($old_row['image']) {
                    $old_path = $_SERVER['DOCUMENT_ROOT'] . '/3rj/' . $old_row['image'];
                    if (file_exists($old_path)) {
                        unlink($old_path);
                    }
                }
            }
            $old_img->close();
        }
        
        $filename = time() . '_' . uniqid() . '.' . $file_extension;
        $destination = $upload_dir . $filename;
        
        if (move_uploaded_file($file_tmp, $destination)) {
            $image_path = 'uploads/products/' . $filename;
        }
    } else {
        $response['message'] = 'Invalid image type. Allowed: JPG, JPEG, PNG, GIF, WEBP';
        echo json_encode($response);
        exit();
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

if ($image_path) {
    $sql = "UPDATE products SET name = ?, category_id = ?, description = ?, price = ?, stock = ?, min_stock = ?, image = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    if ($stmt) {
        $stmt->bind_param("sisdiii", $name, $category_id, $description, $price, $stock, $min_stock, $image_path, $id);
    }
} else {
    $sql = "UPDATE products SET name = ?, category_id = ?, description = ?, price = ?, stock = ?, min_stock = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    if ($stmt) {
        $stmt->bind_param("sisdiii", $name, $category_id, $description, $price, $stock, $min_stock, $id);
    }
}

if (!$stmt) {
    $response['message'] = 'Prepare failed: ' . $conn->error;
    echo json_encode($response);
    exit();
}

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