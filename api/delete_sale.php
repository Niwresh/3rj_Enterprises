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
$data = json_decode(file_get_contents('php://input'), true);
$id = $data['id'] ?? 0;

if ($id <= 0) {
    $response['message'] = 'Invalid sale ID';
    echo json_encode($response);
    exit();
}

$conn = getConnection();

// Check if sale is older than 30 days (can be deleted)
$check = $conn->prepare("SELECT created_at FROM sales WHERE id = ?");
$check->bind_param("i", $id);
$check->execute();
$result = $check->get_result();
$row = $result->fetch_assoc();

if ($row) {
    $created = strtotime($row['created_at']);
    $daysOld = floor((time() - $created) / 86400);
    
    if ($daysOld > 30) {
        $response['message'] = 'This record is already scheduled for auto-deletion';
        echo json_encode($response);
        exit();
    }
}

$sql = "DELETE FROM sales WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    $response['success'] = true;
    $response['message'] = 'Sale deleted successfully';
} else {
    $response['message'] = 'Database error: ' . $conn->error;
}

$stmt->close();
$conn->close();
echo json_encode($response);
?>