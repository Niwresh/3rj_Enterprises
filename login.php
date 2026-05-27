<?php
// Start fresh - destroy any existing session first
session_start();
session_destroy();

// Start a new clean session
session_start();

$error = '';

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once 'includes/auth.php';
    $result = loginUser($_POST['username_email'], $_POST['password']);
    if ($result['success']) {
        if ($result['role'] === 'admin') {
            header('Location: admin/admin_dashboard.php');
        } else {
            header('Location: cashier/cashier_dashboard.php');
        }
        exit();
    } else {
        $error = $result['message'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Login - 3RJ's Auto Trading</title>
    <link rel="stylesheet" href="./assests/css/login.css">
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;500;600;700;800;900&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

</head>
<body>
    <div class="login-container">
        <div class="login-header">
            <h1><i class="fas fa-chart-line"></i> 3RJ's Auto Trading</h1>
            <p>Staff Login Portal</p>
            <a href="index.php" class="back-link"><i class="fas fa-arrow-left"></i> Back to Homepage</a>
        </div>
        <div class="login-body">
            <?php if ($error): ?>
                <div class="error-message">
                    <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label><i class="fas fa-user"></i> Username or Email</label>
                    <input type="text" name="username_email" required placeholder="Enter username or email" autocomplete="off">
                </div>
                <div class="form-group">
                    <label><i class="fas fa-lock"></i> Password</label>
                    <input type="password" name="password" required placeholder="Enter password" autocomplete="off">
                </div>
                <button type="submit" class="login-btn">
                    <i class="fas fa-sign-in-alt"></i> Login to Dashboard
                </button>
            </form> 
            <div class="clear-session">
                <a href="logout.php">← Click here to logout if you're stuck in dashboard</a>
            </div>
        </div>
    </div>
</body>
</html>