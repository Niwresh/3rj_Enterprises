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

// Get JSON input
$input = json_decode(file_get_contents('php://input'), true);

if (!$input) {
    echo json_encode(['success' => false, 'message' => 'Invalid input data']);
    exit;
}

// Validate required fields
if (empty($input['items']) || empty($input['cashier_id'])) {
    echo json_encode(['success' => false, 'message' => 'Missing required fields']);
    exit;
}

// Generate invoice number
$invoice_no = 'INV-' . date('Ymd') . '-' . str_pad(rand(0, 9999), 4, '0', STR_PAD_LEFT);

// Calculate items count
$items_count = 0;
foreach ($input['items'] as $item) {
    $items_count += $item['quantity'];
}

// Calculate discount amount
$discount_amount = 0;
if (isset($input['discount'])) {
    if ($input['discount']['type'] === 'percent') {
        $discount_amount = $input['total_amount'] * ($input['discount']['value'] / 100);
    } else {
        $discount_amount = $input['discount']['value'];
    }
}

// Start transaction
$conn->begin_transaction();

try {
    // Insert sale record (matching your exact table structure)
    $sql = "INSERT INTO sales (invoice_no, cashier_id, cashier_name, customer_name, total_amount, 
            payment_method, payment_amount, change_amount, items_count, created_at) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "sisssdddi",
        $invoice_no,
        $input['cashier_id'],
        $input['cashier_name'],
        $input['customer_name'],
        $input['total_amount'],
        $input['payment_method'],
        $input['payment_amount'],
        $input['change_amount'],
        $items_count
    );
    $stmt->execute();
    $sale_id = $conn->insert_id;
    
    // Insert sale items and update stock
    foreach ($input['items'] as $item) {
        // Determine if this is a service (has is_service flag or no product_id)
        $is_service = isset($item['is_service']) && $item['is_service'] == 1;
        $product_id = null;
        
        // Only set product_id if it's not a service and product_id exists
        if (!$is_service && isset($item['product_id']) && $item['product_id'] && $item['product_id'] > 0) {
            $product_id = $item['product_id'];
            
            // Update product stock (deduct quantity sold) - ONLY for physical products
            $sql = "UPDATE products SET stock = stock - ? WHERE id = ? AND stock >= ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("iii", $item['quantity'], $product_id, $item['quantity']);
            $stmt->execute();
            
            // Check if stock was updated successfully
            if ($stmt->affected_rows === 0) {
                throw new Exception("Insufficient stock for product: " . $item['product_name']);
            }
        }
        
        // For services, product_id remains NULL (perfect for your table structure)
        // Insert sale item (product_id can be NULL for services)
        $sql = "INSERT INTO sale_items (sale_id, product_id, product_name, quantity, price, subtotal) 
                VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        
        // Add "(Service)" label to service items for easy identification in reports
        $product_name = $item['product_name'];
        if ($is_service) {
            $product_name = $item['product_name'] . ' (Service)';
        }
        
        $stmt->bind_param("iisidd", $sale_id, $product_id, $product_name, 
                         $item['quantity'], $item['price'], $item['subtotal']);
        $stmt->execute();
    }
    
    $conn->commit();
    
    echo json_encode([
        'success' => true,
        'invoice_no' => $invoice_no,
        'sale_id' => $sale_id,
        'message' => 'Sale completed successfully'
    ]);
    
} catch (Exception $e) {
    $conn->rollback();
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}

$conn->close();
?>