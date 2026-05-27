<?php
// Enable error reporting temporarily for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Set JSON header
header('Content-Type: application/json');

try {
    // Start session
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    
    // Check if user is logged in
    if (!isset($_SESSION['user_id'])) {
        echo json_encode(['success' => false, 'message' => 'Not logged in']);
        exit();
    }
    
    // Check if user is admin
    if ($_SESSION['role'] !== 'admin') {
        echo json_encode(['success' => false, 'message' => 'Unauthorized - Admin only']);
        exit();
    }
    
    // Include functions
    require_once '../includes/functions.php';
    
    // Get the JSON input
    $input = file_get_contents('php://input');
    
    if (empty($input)) {
        echo json_encode(['success' => false, 'message' => 'No input received']);
        exit();
    }
    
    $data = json_decode($input, true);
    
    if (!$data) {
        echo json_encode(['success' => false, 'message' => 'Invalid JSON data']);
        exit();
    }
    
    // Validate input
    if (empty($data['username'])) {
        echo json_encode(['success' => false, 'message' => 'Username is required']);
        exit();
    }
    
    if (empty($data['email'])) {
        echo json_encode(['success' => false, 'message' => 'Email is required']);
        exit();
    }
    
    if (empty($data['password'])) {
        echo json_encode(['success' => false, 'message' => 'Password is required']);
        exit();
    }
    
    if (empty($data['full_name'])) {
        echo json_encode(['success' => false, 'message' => 'Full name is required']);
        exit();
    }
    
    // Add cashier
    $result = addCashier($data['username'], $data['email'], $data['password'], $data['full_name']);
    
    if ($result) {
        echo json_encode(['success' => true, 'message' => 'Cashier added successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Username or email already exists']);
    }
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Server error: ' . $e->getMessage()]);
}
?>