
<?php
require_once __DIR__ . '/config/db.php';

try {
    $pdo->beginTransaction();

    // Get all existing user accounts
    $stmt = $pdo->query(
        "SELECT user_id, password FROM users"
    );

    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $update = $pdo->prepare(
        "UPDATE users SET password = :password
         WHERE user_id = :user_id"
    );

    $count = 0;

    foreach ($users as $user) {

        $currentPassword = $user['password'];
        $info = password_get_info($currentPassword);

        // Hash only passwords that are still plain text
        if ($info['algoName'] === 'unknown') {

            $hashedPassword = password_hash(
                $currentPassword,
                PASSWORD_DEFAULT
            );

            $update->execute([
                ':password' => $hashedPassword,
                ':user_id' => $user['user_id']
            ]);

            $count++;
        }
    }

    $pdo->commit();

    echo "<h2>Password Update Successful!</h2>";
    echo "<p>Accounts processed: " . count($users) . "</p>";
    echo "<p>Passwords converted: " . $count . "</p>";
    echo "<p>You can now log in using your existing credentials.</p>";

} catch (Exception $e) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    echo "Error: " . htmlspecialchars($e->getMessage());
}
?>
