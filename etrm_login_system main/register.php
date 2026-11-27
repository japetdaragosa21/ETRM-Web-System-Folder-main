
<?php
session_start();
require_once __DIR__ . '/config/db.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $full_name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $contact_number = trim($_POST['contact_number'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if (
        $full_name === '' ||
        $email === '' ||
        $password === '' ||
        $confirm_password === ''
    ) {
        $error = 'Please complete all required fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Invalid email address.';
    } elseif ($password !== $confirm_password) {
        $error = 'Passwords do not match.';
    } elseif (strlen($password) < 8) {
        $error = 'Password must be at least 8 characters.';
    } else {

        $stmt = $pdo->prepare("SELECT user_id FROM users WHERE email = ?");
        $stmt->execute([$email]);

        if ($stmt->fetch()) {
            $error = 'Email already registered.';
        } else {

            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $pdo->prepare(
                "INSERT INTO users
                (full_name, email, password, role, contact_number)
                VALUES (?, ?, ?, 'employee', ?)"
            );

            $stmt->execute([
                $full_name,
                $email,
                $hashed_password,
                $contact_number
            ]);

            $success = 'Account created successfully! You may now login.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account - ETRM</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<main class="simple">
    <section class="card">
        <div class="mobile-brand"><b class="logo">E</b><strong>ETRM PLATFORM</strong></div>
        <span class="eyebrow">GET STARTED</span>
        <h2>Create your account</h2>
        <p class="sub">Register to access Employee Task &amp; Resource Management.</p>

            <?php if ($error !== ''): ?>
                <div class="alert" role="alert">
                    <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
                </div>
            <?php endif; ?>

            <?php if ($success !== ''): ?>
                <div class="alert success" role="status">
                    <?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?>
                </div>
                <a class="submit" href="index.php">Go to Login</a>
            <?php else: ?>

            <form id="register-form" action="register.php" method="post">

                <label for="full_name">Full Name</label>
                <div class="field">
                    <input type="text" id="full_name"
                        name="full_name"
                        placeholder="Enter your full name"
                        value="<?= htmlspecialchars($full_name ?? '', ENT_QUOTES, 'UTF-8') ?>"
                        autocomplete="name"
                        required>
                </div>

                <label for="email">Email</label>
                <div class="field">
                    <input type="email" id="email"
                        name="email"
                        placeholder="Enter your email"
                        value="<?= htmlspecialchars($email ?? '', ENT_QUOTES, 'UTF-8') ?>"
                        autocomplete="email"
                        required>
                </div>

                <label for="contact_number">Contact Number</label>
                <div class="field">
                    <input type="tel" id="contact_number"
                        name="contact_number"
                        placeholder="Enter your contact number"
                        autocomplete="tel"
                        value="<?= htmlspecialchars($contact_number ?? '') ?>">
                </div>

                <label for="password">Password</label>
                <div class="field">
                    <input type="password" id="password"
                        name="password"
                        placeholder="Minimum 8 characters"
                        minlength="8"
                        autocomplete="new-password"
                        required>
                </div>

                <label for="confirm_password">Confirm Password</label>
                <div class="field">
                    <input type="password" id="confirm_password"
                        name="confirm_password"
                        placeholder="Confirm your password"
                        minlength="8"
                        autocomplete="new-password"
                        required>
                </div>

                <button class="submit" type="submit" data-loading-text="Creating account...">Create Account <b>→</b></button>

            </form>

            <div class="register">
                Already have an account?
                <a href="index.php">Login here</a>
            </div>
            <div class="secure">▣ &nbsp; Your information is protected</div>

            <?php endif; ?>

    </section>
</main>

<script src="assets/animations.js"></script>
<script>
(() => {
    const passwordInput = document.getElementById('password');
    const confirmPasswordInput = document.getElementById('confirm_password');

    if (passwordInput && confirmPasswordInput) {
        const validatePasswordMatch = () => {
            confirmPasswordInput.setCustomValidity(
                passwordInput.value === confirmPasswordInput.value
                    ? ''
                    : 'Passwords do not match.'
            );
        };

        passwordInput.addEventListener('input', validatePasswordMatch);
        confirmPasswordInput.addEventListener('input', validatePasswordMatch);
    }
})();
</script>

</body>
</html>
