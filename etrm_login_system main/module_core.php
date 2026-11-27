<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

$table = $moduleConfig['table'];
$title = $moduleConfig['title'];
$description = $moduleConfig['description'];
$primary = $moduleConfig['primary'];
$fields = $moduleConfig['fields'];
$userField = $moduleConfig['user_field'] ?? null;

$message = "";
$error = "";

// ROLE RULES
$currentRole = strtolower(trim($_SESSION['role'] ?? ''));
if (!in_array($currentRole, ['admin', 'manager', 'employee'], true)) {
    http_response_code(403);
    exit('Access denied.');
}
$isStaff = $currentRole !== 'employee';
$canAdd = in_array($currentRole, $moduleConfig['add_roles'], true);
$ownOnly = !$isStaff && !empty($moduleConfig['own_only']);
$statusField = $moduleConfig['status_field'] ?? null;
$employeeDefault = $moduleConfig['employee_default'] ?? null;
$employeeCancel = $moduleConfig['employee_cancel'] ?? null;
$approverField = $moduleConfig['approver_field'] ?? null;

// Employees cannot choose their own approval status
if (!$isStaff && $statusField) {
    unset($fields[$statusField]);
}

if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if (!hash_equals($_SESSION['csrf'], (string)($_POST['csrf'] ?? ''))) {
            throw new Exception("Invalid form. Refresh the page and try again.");
        }

        $action = $_POST['action'] ?? 'add';

        if ($action === 'status' && $isStaff && $statusField) {
            // ADMIN / MANAGER: change status
            $newStatus = $_POST['new_status'] ?? '';
            if (!in_array($newStatus, $moduleConfig['fields'][$statusField]['options'], true)) {
                throw new Exception("Invalid status.");
            }
            $set = "`$statusField` = ?";
            $params = [$newStatus];
            if ($approverField) {
                if (in_array($newStatus, ['approved', 'rejected'], true)) {
                    $set .= ", `$approverField` = ?";
                    $params[] = $_SESSION['user_id'];
                } elseif ($newStatus === 'pending') {
                    $set .= ", `$approverField` = NULL";
                }
            }
            $params[] = (int)($_POST['record_id'] ?? 0);
            $pdo->prepare("UPDATE `$table` SET $set WHERE `$primary` = ?")->execute($params);

        } elseif ($action === 'cancel' && !$isStaff && $employeeCancel) {
            // EMPLOYEE: cancel own pending record only
            $pdo->prepare(
                "UPDATE `$table` SET `$statusField` = ?
                 WHERE `$primary` = ? AND `$userField` = ? AND `$statusField` = 'pending'"
            )->execute([$employeeCancel, (int)($_POST['record_id'] ?? 0), $_SESSION['user_id']]);

        } elseif ($action === 'add' && $canAdd) {
            $columns = [];
            $values = [];
            $params = [];

            foreach ($fields as $field => $settings) {
                $value = trim($_POST[$field] ?? '');

                if ($settings['required'] && $value === '') {
                    throw new Exception("Please complete all required fields.");
                }
                if ($settings['type'] === 'select' && !in_array($value, $settings['options'], true)) {
                    throw new Exception("Invalid " . $settings['label'] . ".");
                }
                if ($settings['type'] === 'number' &&
                    filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => $field === 'quantity' ? 0 : 1]]) === false) {
                    throw new Exception("Enter a valid number for " . $settings['label'] . ".");
                }

                $columns[] = "`$field`";
                $values[] = "?";
                $params[] = $value;
            }

            if (!$isStaff && $employeeDefault) {
                $columns[] = "`$statusField`";
                $values[] = "?";
                $params[] = $employeeDefault;
            }

            // Automatically assign the logged-in user
            if ($userField) {
                $columns[] = "`$userField`";
                $values[] = "?";
                $params[] = $_SESSION['user_id'];
            }

            $sql = "INSERT INTO `$table` (" . implode(',', $columns) .
                ") VALUES (" . implode(',', $values) . ")";
            $pdo->prepare($sql)->execute($params);

        } else {
            http_response_code(403);
            throw new Exception("Your role is not allowed to do this.");
        }

        header("Location: " . basename($_SERVER['PHP_SELF']) . "?success=1");
        exit;

    } catch (PDOException $ex) {
        error_log($ex->getMessage());
        $error = $ex->getCode() === '23000'
            ? "Cannot save. Check that the ID exists, and that you have not already applied for this task."
            : "Database error. Please check your input.";
    } catch (Throwable $ex) {
        $error = $ex->getMessage();
    }
}

if (isset($_GET['success'])) {
    $message = "Saved successfully!";
}

// GET RECORDS
if ($ownOnly) {
    $stmt = $pdo->prepare("SELECT * FROM `$table` WHERE `$userField` = ? ORDER BY `$primary` DESC");
    $stmt->execute([$_SESSION['user_id']]);
} else {
    $stmt = $pdo->query("SELECT * FROM `$table` ORDER BY `$primary` DESC");
}
$records = $stmt->fetchAll(PDO::FETCH_ASSOC);
$showActions = $statusField && ($isStaff || $employeeCancel);

$role = ucfirst($_SESSION['role'] ?? 'User');
$name = $_SESSION['full_name'] ?? 'User';
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($title) ?> | ETRM Platform</title>

<style>
* {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
}

body {
    font-family: Arial, sans-serif;
    background:
        radial-gradient(ellipse at 12% 12%, rgba(8, 118, 173, .16), transparent 36%),
        radial-gradient(ellipse at 88% 82%, rgba(70, 56, 150, .17), transparent 40%),
        linear-gradient(135deg, #0b1427 0%, #0c1930 55%, #11162e 100%);
    background-attachment: fixed;
    color: #f1f5ff;
}

.topbar {
    height: 84px;
    background: #101b30;
    border-bottom: 1px solid #24344f;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 28px;
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    z-index: 10;
}

.brand {
    display: flex;
    align-items: center;
    gap: 12px;
}

.logo {
    width: 48px;
    height: 48px;
    background: linear-gradient(135deg,#05b5e8,#2864ed);
    border-radius: 12px;
    display: grid;
    place-items: center;
    font-size: 25px;
    font-weight: bold;
}

.brand small {
    display: block;
    color: #34c9ef;
    margin-bottom: 3px;
}

.sidebar {
    position: fixed;
    top: 84px;
    bottom: 0;
    left: 0;
    width: 265px;
    background: #080f20;
    border-right: 1px solid #24344f;
    padding: 25px 17px;
}

.sidebar h4 {
    color: #91a9c9;
    font-size: 13px;
    margin: 10px 8px 20px;
    letter-spacing: 1px;
}

.sidebar a {
    display: block;
    color: #d6e4f8;
    text-decoration: none;
    padding: 15px;
    margin-bottom: 7px;
    border-radius: 9px;
    font-size: 14px;
}

.sidebar a:hover,
.sidebar a.active {
    background: #082744;
    color: #27c9f5;
    border-left: 4px solid #08bce9;
}

.main {
    margin-left: 265px;
    padding: 120px 30px 40px;
}

.welcome {
    background: linear-gradient(110deg,#103047,#20204b);
    border: 1px solid #155078;
    padding: 28px;
    border-radius: 17px;
    margin-bottom: 25px;
}

.welcome small {
    color: #34c8f5;
}

.welcome h1 {
    margin: 13px 0;
    font-size: 27px;
}

.welcome p {
    color: #9eb5d4;
    line-height: 1.6;
}

.panel {
    background: #111c31;
    border: 1px solid #263650;
    border-radius: 14px;
    padding: 24px;
    margin-bottom: 24px;
    transition: transform .25s ease, border-color .25s ease, box-shadow .25s ease;
}

.panel:hover {
    transform: translateY(-2px);
    border-color: #3b82f655;
    box-shadow: 0 12px 28px #0002;
}

.panel h2 {
    font-size: 19px;
    margin-bottom: 18px;
}

.form-grid {
    display: grid;
    grid-template-columns: repeat(2,1fr);
    gap: 16px;
}

.form-group label {
    display: block;
    margin-bottom: 9px;
    color: #b8c9e2;
    font-size: 13px;
}

.form-group input,
.form-group textarea,
.form-group select {
    width: 100%;
    padding: 13px;
    background: #0b172a;
    color: white;
    border: 1px solid #30445f;
    border-radius: 8px;
    outline: none;
}

.form-group textarea {
    resize: vertical;
    min-height: 90px;
}

.full {
    grid-column: 1 / -1;
}

.btn {
    background: linear-gradient(90deg,#079ed0,#2864ed);
    color: white;
    padding: 13px 22px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-weight: bold;
    transition: transform .2s ease, box-shadow .2s ease, opacity .2s ease;
}

.btn:hover {
    opacity: .92;
    transform: translateY(-2px);
    box-shadow: 0 8px 20px #079ed044;
}

.table-wrap {
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 650px;
}

th, td {
    text-align: left;
    padding: 15px 12px;
    border-bottom: 1px solid #263650;
    font-size: 13px;
}

th {
    color: #51bdf5;
    background: #14223a;
}

td {
    color: #d6e2f4;
    max-width: 280px;
    overflow-wrap: anywhere;
}

.success {
    color: #48e0a3;
    padding: 12px;
    background: #10372f;
    border-radius: 8px;
    margin-bottom: 15px;
}

.error {
    color: #ff8d8d;
    padding: 12px;
    background: #421f2b;
    border-radius: 8px;
    margin-bottom: 15px;
}

.count {
    color: #42cafa;
    margin-bottom: 15px;
}

.sidebar a {
    transition: background-color .2s ease, color .2s ease, transform .2s ease;
}

.sidebar a:hover {
    transform: translateX(3px);
}

.form-group input,
.form-group textarea,
.form-group select {
    transition: border-color .2s ease, box-shadow .2s ease;
}

.form-group input:focus,
.form-group textarea:focus,
.form-group select:focus {
    border-color: #38bdf8;
    box-shadow: 0 0 0 3px #38bdf81f;
}

@media(max-width:850px) {
    .sidebar {
        width: 190px;
    }
    .main {
        margin-left: 190px;
        padding: 110px 15px 30px;
    }
    .form-grid {
        grid-template-columns: 1fr;
    }
}

@media(max-width:600px) {
    .sidebar {
        position: static;
        width: 100%;
        margin-top: 84px;
    }
    .main {
        margin-left: 0;
        padding-top: 20px;
    }
    .topbar {
        padding: 0 12px;
    }
}

@media(prefers-reduced-motion:reduce) {
    *, *::before, *::after {
        scroll-behavior: auto !important;
        transition: none !important;
    }
}
</style>
</head>

<body>

<header class="topbar">
    <div class="brand">
        <div class="logo">E</div>
        <div>
            <small>database: etrm_db</small>
            <strong>ETRM Platform</strong>
        </div>
    </div>

    <div>
        <strong><?= e($name) ?></strong>
        <small style="display:block;color:#42cafa;text-align:right">
            <?= e($role) ?>
        </small>
    </div>
</header>

<aside class="sidebar">
    <h4>NAVIGATION</h4>

    <a href="dashboard.php">◉ Dashboard</a>

    <h4>ETRM DATABASE TABLES</h4>

    <a href="users.php">♟ Users</a>

    <a href="tasks.php" class="<?= $table === 'tasks' ? 'active' : '' ?>">☷ Tasks</a>

    <a href="task_applications.php" class="<?= $table === 'task_applications' ? 'active' : '' ?>">▤ Task Applications</a>

    <a href="task_updates.php" class="<?= $table === 'task_updates' ? 'active' : '' ?>">↻ Task Updates</a>

    <a href="resources.php" class="<?= $table === 'resources' ? 'active' : '' ?>">♧ Resources</a>

    <a href="resource_requests.php" class="<?= $table === 'resource_requests' ? 'active' : '' ?>">▣ Resource Requests</a>

    <h4>ACCOUNT</h4>
    <a href="logout.php">↪ Logout</a>
</aside>

<main class="main">

    <section class="welcome">
        <small>● ETRM MANAGEMENT SYSTEM</small>
        <h1><?= e($title) ?></h1>
        <p><?= e($description) ?></p>
    </section>

    <?php if ($message): ?>
        <div class="success"><?= e($message) ?></div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="error"><?= e($error) ?></div>
    <?php endif; ?>

    <?php if ($canAdd): ?>
    <section class="panel">
        <h2>＋ Add New <?= e($title) ?></h2>

        <form method="POST">
            <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
            <div class="form-grid">

                <?php foreach ($fields as $field => $settings): ?>
                    <div class="form-group">
                        <label><?= e($settings['label']) ?></label>

                        <?php if ($settings['type'] === 'textarea'): ?>

                            <textarea name="<?= e($field) ?>"
                                <?= $settings['required'] ? 'required' : '' ?>></textarea>

                        <?php elseif ($settings['type'] === 'select'): ?>

                            <select name="<?= e($field) ?>"
                                <?= $settings['required'] ? 'required' : '' ?>>
                                <option value="">Select <?= e($settings['label']) ?></option>

                                <?php foreach ($settings['options'] as $option): ?>
                                    <option value="<?= e($option) ?>">
                                        <?= e(ucwords(str_replace('_', ' ', $option))) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>

                        <?php else: ?>

                            <input
                                type="<?= e($settings['type']) ?>"
                                name="<?= e($field) ?>"
                                <?= $settings['required'] ? 'required' : '' ?>
                            >

                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>

                <div class="full">
                    <button class="btn" type="submit">
                        Save Record →
                    </button>
                </div>

            </div>
        </form>
    </section>
    <?php endif; ?>

    <section class="panel">
        <h2>Recent <?= e($title) ?> Records</h2>

        <p class="count">
            Total Records: <?= count($records) ?>
        </p>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <?php foreach (array_keys($records[0] ?? array_fill_keys(array_merge([$primary], array_keys($fields), $userField ? [$userField] : []), '')) as $column): ?>
                            <th><?= e(ucwords(str_replace('_', ' ', $column))) ?></th>
                        <?php endforeach; ?>
                        <?php if ($showActions): ?><th>Action</th><?php endif; ?>
                    </tr>
                </thead>

                <tbody>
                    <?php if (!$records): ?>
                        <tr>
                            <td colspan="20">No records found.</td>
                        </tr>
                    <?php else: ?>

                        <?php foreach ($records as $record): ?>
                            <tr>
                                <?php foreach ($record as $value): ?>
                                    <td><?= e($value ?? '—') ?></td>
                                <?php endforeach; ?>

                                <?php if ($showActions): ?>
                                <td>
                                    <?php if ($isStaff): ?>
                                        <form method="POST">
                                            <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
                                            <input type="hidden" name="action" value="status">
                                            <input type="hidden" name="record_id" value="<?= e($record[$primary]) ?>">
                                            <select name="new_status">
                                                <?php foreach ($moduleConfig['fields'][$statusField]['options'] as $option): ?>
                                                    <option value="<?= e($option) ?>" <?= $record[$statusField] === $option ? 'selected' : '' ?>><?= e(ucwords(str_replace('_', ' ', $option))) ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                            <button class="btn" type="submit">Update</button>
                                        </form>
                                    <?php elseif ($record[$statusField] === 'pending'): ?>
                                        <form method="POST">
                                            <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
                                            <input type="hidden" name="action" value="cancel">
                                            <input type="hidden" name="record_id" value="<?= e($record[$primary]) ?>">
                                            <button class="btn" type="submit">Cancel</button>
                                        </form>
                                    <?php endif; ?>
                                </td>
                                <?php endif; ?>
                            </tr>
                        <?php endforeach; ?>

                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

    <footer style="text-align:center;color:#6884aa;padding:20px">
        ETRM Platform © 2026 | Employee Task & Resource Management
    </footer>

</main>
<script src="assets/animations.js"></script>
</body>
</html>
