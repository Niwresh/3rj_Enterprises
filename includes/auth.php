<?php
// Start session only if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Fix the typo in database path
require_once __DIR__ . '/../config/databse.php';
require_once __DIR__ . '/functions.php';

function loginUser($usernameOrEmail, $password) {
    // Check for hard-coded admin first
    if (($usernameOrEmail === ADMIN_USERNAME || $usernameOrEmail === ADMIN_EMAIL) && 
        $password === ADMIN_PASSWORD) {
        $_SESSION['user_id'] = 'admin_001';
        $_SESSION['username'] = ADMIN_USERNAME;
        $_SESSION['email'] = ADMIN_EMAIL;
        $_SESSION['role'] = 'admin';
        $_SESSION['full_name'] = 'System Administrator';
        return ['success' => true, 'role' => 'admin'];
    }
    
    // Check cashier in database
    $conn = getConnection();
    if (!$conn) {
        return ['success' => false, 'message' => 'Database connection failed'];
    }
    
    $stmt = $conn->prepare("SELECT id, username, email, password, full_name, role, is_active FROM cashiers WHERE (username = ? OR email = ?) AND is_active = 1");
    $stmt->bind_param("ss", $usernameOrEmail, $usernameOrEmail);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['full_name'] = $user['full_name'];
            $stmt->close();
            $conn->close();
            return ['success' => true, 'role' => $user['role']];
        }
    }
    
    $stmt->close();
    $conn->close();
    return ['success' => false, 'message' => 'Invalid credentials or account inactive'];
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit();
    }
}

function requireRole($role) {
    if (!isLoggedIn()) {
        header('Location: ../login.php');
        exit();
    }
    
    if ($_SESSION['role'] !== $role) {
        if ($_SESSION['role'] === 'admin') {
            header('Location: ../admin/admin_dashboard.php');
        } else {
            header('Location: ../cashier/cashier_dashboard.php');
        }
        exit();
    }
}

function getCurrentUser() {
    if (isLoggedIn()) {
        return [
            'id' => $_SESSION['user_id'],
            'username' => $_SESSION['username'],
            'full_name' => $_SESSION['full_name'],
            'role' => $_SESSION['role']
        ];
    }
    return null;
}

function logout() {
    // Clear all session variables
    $_SESSION = array();
    
    // Destroy the session cookie
    if (isset($_COOKIE[session_name()])) {
        setcookie(session_name(), '', time()-3600, '/');
    }
    
    // Destroy the session
    session_destroy();
    
    header('Location: login.php');
    exit();
}
?>