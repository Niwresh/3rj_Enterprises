<?php
header('Content-Type: application/json');
error_reporting(0);
ini_set('display_errors', 0);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once '../includes/auth.php';
requireRole('admin');

$response = ['success' => false, 'message' => ''];

$image_path = null;
if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
    $upload_dir = '../uploads/products/';
    if (!file_exists($upload_dir)) mkdir($upload_dir, 0777, true);
    
    $file_extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
    $filename = time() . '_' . uniqid() . '.' . $file_extension;
    $destination = $upload_dir . $filename;
    
    if (move_uploaded_file($_FILES['image']['tmp_name'], $destination)) {
        $image_path = 'uploads/products/' . $filename;
    }
}

$conn = getConnection();

$part_id = $_POST['part_id'] ?? 0;
$brand_id = $_POST['brand_id'] ?? null;
$sku = trim($_POST['sku'] ?? '');
$barcode = trim($_POST['barcode'] ?? '');
$price = $_POST['price'] ?? 0;
$stock = $_POST['stock'] ?? 0;
$min_stock = $_POST['min_stock'] ?? 10;
$status = $_POST['status'] ?? 'active';

if (empty($part_id) || empty($sku) || $price <= 0) {
    $response['message'] = 'Part, SKU, and price are required';
    echo json_encode($response);
    exit();
}

// Check SKU uniqueness
$check = $conn->prepare("SELECT id FROM product_variants WHERE sku = ?");
$check->bind_param("s", $sku);
$check->execute();
$check->store_result();
if ($check->num_rows > 0) {
    $response['message'] = 'SKU already exists';
    echo json_encode($response);
    exit();
}

$sql = "INSERT INTO product_variants (part_id, brand_id, sku, barcode, price, stock, min_stock, image, status) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("iissdiiss", $part_id, $brand_id, $sku, $barcode, $price, $stock, $min_stock, $image_path, $status);

if ($stmt->execute()) {
    $response['success'] = true;
    $response['message'] = 'Variant added successfully';
} else {
    $response['message'] = 'Database error: ' . $conn->error;
}

$stmt->close();
$conn->close();
echo json_encode($response);
?>