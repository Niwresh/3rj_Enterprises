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

$id = $_POST['id'] ?? 0;
$image_path = null;

if ($id <= 0) {
    $response['message'] = 'Invalid variant ID';
    echo json_encode($response);
    exit();
}

$conn = getConnection();

// Handle image upload
if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
    $upload_dir = '../uploads/products/';
    if (!file_exists($upload_dir)) mkdir($upload_dir, 0777, true);
    
    // Delete old image
    $old_img = $conn->prepare("SELECT image FROM product_variants WHERE id = ?");
    $old_img->bind_param("i", $id);
    $old_img->execute();
    $old_result = $old_img->get_result();
    if ($old_row = $old_result->fetch_assoc()) {
        if ($old_row['image'] && file_exists('../' . $old_row['image'])) {
            unlink('../' . $old_row['image']);
        }
    }
    
    $file_extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
    $filename = time() . '_' . uniqid() . '.' . $file_extension;
    $destination = $upload_dir . $filename;
    
    if (move_uploaded_file($_FILES['image']['tmp_name'], $destination)) {
        $image_path = 'uploads/products/' . $filename;
    }
}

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

// Check SKU uniqueness (excluding current)
$check = $conn->prepare("SELECT id FROM product_variants WHERE sku = ? AND id != ?");
$check->bind_param("si", $sku, $id);
$check->execute();
$check->store_result();
if ($check->num_rows > 0) {
    $response['message'] = 'SKU already exists';
    echo json_encode($response);
    exit();
}

if ($image_path) {
    $sql = "UPDATE product_variants SET part_id=?, brand_id=?, sku=?, barcode=?, price=?, stock=?, min_stock=?, image=?, status=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iissdiissi", $part_id, $brand_id, $sku, $barcode, $price, $stock, $min_stock, $image_path, $status, $id);
} else {
    $sql = "UPDATE product_variants SET part_id=?, brand_id=?, sku=?, barcode=?, price=?, stock=?, min_stock=?, status=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iissdiisi", $part_id, $brand_id, $sku, $barcode, $price, $stock, $min_stock, $status, $id);
}

if ($stmt->execute()) {
    $response['success'] = true;
    $response['message'] = 'Variant updated successfully';
} else {
    $response['message'] = 'Database error: ' . $conn->error;
}

$stmt->close();
$conn->close();
echo json_encode($response);
?>