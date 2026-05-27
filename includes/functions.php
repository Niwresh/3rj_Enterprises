<?php
require_once __DIR__ . '../../config/databse.php';

function getAllCashiers() {
    $conn = getConnection();
    if (!$conn) {
        return [];
    }
    
    $sql = "SELECT id, username, email, full_name, is_active, created_at FROM cashiers ORDER BY created_at DESC";
    $result = $conn->query($sql);
    
    if (!$result) {
        return [];
    }
    
    $cashiers = [];
    while ($row = $result->fetch_assoc()) {
        $cashiers[] = $row;
    }
    return $cashiers;
}

function addCashier($username, $email, $password, $full_name) {
    $conn = getConnection();
    if (!$conn) {
        return false;
    }
    
    // Check if username or email already exists
    $check_sql = "SELECT id FROM cashiers WHERE username = ? OR email = ?";
    $check_stmt = $conn->prepare($check_sql);
    $check_stmt->bind_param("ss", $username, $email);
    $check_stmt->execute();
    $check_stmt->store_result();
    
    if ($check_stmt->num_rows > 0) {
        $check_stmt->close();
        return false; // User already exists
    }
    $check_stmt->close();
    
    // Hash the password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    
    // Insert new cashier
    $insert_sql = "INSERT INTO cashiers (username, email, password, full_name, role, is_active) VALUES (?, ?, ?, ?, 'cashier', 1)";
    $insert_stmt = $conn->prepare($insert_sql);
    $insert_stmt->bind_param("ssss", $username, $email, $hashed_password, $full_name);
    
    $result = $insert_stmt->execute();
    $insert_stmt->close();
    
    return $result;
}

function deleteCashier($id) {
    $conn = getConnection();
    if (!$conn) {
        return false;
    }
    
    $sql = "DELETE FROM cashiers WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $result = $stmt->execute();
    $stmt->close();
    
    return $result;
}

function getCashierCount() {
    $conn = getConnection();
    if (!$conn) {
        return 0;
    }
    
    $result = $conn->query("SELECT COUNT(*) as count FROM cashiers");
    if (!$result) {
        return 0;
    }
    
    $row = $result->fetch_assoc();
    return $row['count'];
}
?>