
<?php
session_start();
require_once __DIR__ . '/config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$email = trim($_POST['identity'] ?? '');
$password = $_POST['password'] ?? '';
$role = strtolower(trim($_POST['role'] ?? ''));

if (
    $email === '' ||
    $password === '' ||
    !in_array($role, ['admin', 'manager', 'employee'], true)
) {
    $_SESSION['login_error'] = 'Please complete all fields and choose a valid role.';
    header('Location: index.php');
    exit;
}

try {
    $stmt = $pdo->prepare(
        "SELECT user_id, full_name, email, password, role
         FROM users
         WHERE email = :email
         LIMIT 1"
    );

    $stmt->execute([':email' => $email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    $authenticated = false;

    if ($user) {

        // Check hashed password first
        if (password_verify($password, $user['password'])) {
            $authenticated = true;
        }

        // Support existing plain-text passwords
        elseif (hash_equals((string)$user['password'], $password)) {

            $authenticated = true;

            // Automatically convert password to secure hash
            $newHash = password_hash($password, PASSWORD_DEFAULT);

            $update = $pdo->prepare(
                "UPDATE users
                 SET password = :password
                 WHERE user_id = :user_id"
            );

            $update->execute([
                ':password' => $newHash,
                ':user_id' => $user['user_id']
            ]);
        }
    }

    // Verify account role
    if (
        !$authenticated ||
        strtolower(trim($user['role'] ?? '')) !== $role
    ) {
        $_SESSION['login_error'] = 'Invalid email, password, or role.';
        header('Location: index.php');
        exit;
    }

    // Create secure session
    session_regenerate_id(true);

    $_SESSION['user_id'] = $user['user_id'];
    $_SESSION['full_name'] = $user['full_name'];
    $_SESSION['email'] = $user['email'];
    $_SESSION['role'] = strtolower($user['role']);

    header('Location: dashboard.php');
    exit;

} catch (PDOException $e) {
    error_log($e->getMessage());

    $_SESSION['login_error'] = 'Database error. Please try again.';
    header('Location: index.php');
    exit;
}
