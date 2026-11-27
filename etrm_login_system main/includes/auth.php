
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Allow all authenticated users
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

// Available account information
$current_user_id = $_SESSION['user_id'];
$current_user_name = $_SESSION['full_name'] ?? 'User';
$current_user_email = $_SESSION['email'] ?? '';
$current_user_role = $_SESSION['role'] ?? 'employee';
?>
