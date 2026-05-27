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
        echo json_encode(['error' => 'Not logged in']);
        exit();
    }
    
    // Check if user is admin
    if ($_SESSION['role'] !== 'admin') {
        echo json_encode(['error' => 'Unauthorized - Admin only']);
        exit();
    }
    
    // Include functions
    require_once '../includes/functions.php';
    
    // Get cashiers
    $cashiers = getAllCashiers();
    echo json_encode($cashiers);
    
} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>