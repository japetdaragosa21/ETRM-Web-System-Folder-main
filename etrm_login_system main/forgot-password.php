<?php
session_start();
require_once __DIR__ . '/config/db.php';

$message = '';
$message_type = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email'] ?? '');
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if ($email === '' || $new_password === '' || $confirm_password === '') {
        $message = 'Please complete all fields.';
        $message_type = 'error';

    } elseif ($new_password !== $confirm_password) {
        $message = 'Passwords do not match.';
        $message_type = 'error';

    } elseif (strlen($new_password) < 8) {
        $message = 'Password must be at least 8 characters.';
        $message_type = 'error';

    } else {
        $stmt = $pdo->prepare(
            "SELECT user_id FROM users WHERE email = :email LIMIT 1"
        );

        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user) {
            $message = 'Email address not found.';
            $message_type = 'error';

        } else {
            // Current demo database stores passwords as plain text.
            $update = $pdo->prepare(
                "UPDATE users SET password = :password WHERE email = :email"
            );

            $update->execute([
                ':password' => $new_password,
                ':email' => $email
            ]);

            $message = 'Password updated successfully! You can now log in.';
            $message_type = 'success';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Forgot Password | ETRM Platform</title>

<style>
* {
    box-sizing: border-box;
}

body {
    margin: 0;
    min-height: 100vh;
    font-family: Arial, sans-serif;
    background: linear-gradient(135deg, #071c32, #102c49, #1d2148);
    display: flex;
    align-items: center;
    justify-content: center;
    color: #f1f5f9;
    padding: 20px;
}

.card {
    width: 100%;
    max-width: 450px;
    background: rgba(15, 30, 50, 0.96);
    padding: 40px;
    border-radius: 20px;
    border: 1px solid #33465e;
    box-shadow: 0 15px 40px rgba(0,0,0,0.3);
}

.brand {
    color: #38bdf8;
    font-size: 14px;
    font-weight: bold;
    letter-spacing: 2px;
    margin-bottom: 25px;
}

h1 {
    font-size: 28px;
    margin-bottom: 10px;
}

p {
    color: #94a3b8;
    line-height: 1.6;
}

label {
    display: block;
    margin-top: 20px;
    margin-bottom: 8px;
    font-weight: bold;
    font-size: 14px;
}

input {
    width: 100%;
    padding: 14px;
    border: 1px solid #33465e;
    border-radius: 10px;
    background: #0b1c30;
    color: white;
    outline: none;
}

input:focus {
    border-color: #38bdf8;
}

button {
    width: 100%;
    padding: 15px;
    margin-top: 25px;
    border: none;
    border-radius: 10px;
    color: white;
    font-weight: bold;
    font-size: 16px;
    background: linear-gradient(90deg, #06a6d5, #2563eb);
    cursor: pointer;
}

button.is-loading {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    opacity: 0.9;
    cursor: wait;
}

.loading-spinner {
    width: 16px;
    height: 16px;
    flex: 0 0 16px;
    border: 2px solid #ffffff66;
    border-top-color: #fff;
    border-radius: 50%;
    animation: button-spin 0.7s linear infinite;
}

@keyframes button-spin {
    to { transform: rotate(360deg); }
}

@media (prefers-reduced-motion: reduce) {
    .loading-spinner { animation: none; }
}

button:hover {
    opacity: 0.9;
}

.message {
    padding: 12px;
    border-radius: 8px;
    margin: 15px 0;
    font-size: 14px;
}

.error {
    background: #3b2028;
    color: #fca5a5;
}

.success {
    background: #14372d;
    color: #86efac;
}

.back {
    display: block;
    text-align: center;
    margin-top: 25px;
    color: #38bdf8;
    text-decoration: none;
}

.back:hover {
    text-decoration: underline;
}
</style>
</head>

<body>

<div class="card">

    <div class="brand">ETRM PLATFORM</div>

    <h1>Reset your password</h1>

    <p>Enter your registered email and create a new password.</p>

    <?php if ($message !== ''): ?>
        <div class="message <?= htmlspecialchars($message_type) ?>">
            <?= htmlspecialchars($message) ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="forgot-password.php">

        <label for="email">Email address</label>
        <input
            type="email"
            name="email"
            id="email"
            placeholder="Enter your registered email"
            required
        >

        <label for="new_password">New password</label>
        <input
            type="password"
            name="new_password"
            id="new_password"
            placeholder="Enter new password"
            minlength="8"
            required
        >

        <label for="confirm_password">Confirm new password</label>
        <input
            type="password"
            name="confirm_password"
            id="confirm_password"
            placeholder="Confirm new password"
            minlength="8"
            required
        >

        <button type="submit" data-loading-text="Updating password...">Update Password</button>

    </form>

    <a href="index.php" class="back">← Back to Login</a>

</div>

<script src="assets/animations.js"></script>
</body>
</html>