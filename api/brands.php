<?php
header('Content-Type: application/json');
error_reporting(0);
ini_set('display_errors', 0);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once '../includes/auth.php';
requireRole('admin');

$conn = getConnection();
$sql = "SELECT * FROM brands ORDER BY brand_name";
$result = $conn->query($sql);

$brands = [];
while ($row = $result->fetch_assoc()) {
    $brands[] = $row;
}

echo json_encode($brands);
$conn->close();
?>