<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/config/db.php';

$role = strtolower((string)($_SESSION['role'] ?? 'employee'));
$canViewContactDetails = in_array($role, ['admin', 'manager'], true);
$name = (string)($_SESSION['full_name'] ?? 'User');
$users = [];
$loadError = '';

$columns = 'user_id, full_name, role, created_at';
if ($canViewContactDetails) {
    $columns .= ', email, contact_number';
}

try {
    $stmt = $pdo->query("SELECT $columns FROM users ORDER BY full_name ASC");
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $exception) {
    error_log($exception->getMessage());
    http_response_code(500);
    $loadError = 'Unable to load user accounts right now. Please try again later.';
}

$roleCounts = ['admin' => 0, 'manager' => 0, 'employee' => 0];
foreach ($users as $user) {
    $userRole = strtolower((string)($user['role'] ?? ''));
    if (isset($roleCounts[$userRole])) {
        $roleCounts[$userRole]++;
    }
}

function users_escape($value): string
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Users | ETRM Platform</title>
    <link rel="stylesheet" href="assets/users.css">
</head>
<body>
<header class="topbar">
    <a class="brand" href="dashboard.php" aria-label="ETRM Platform dashboard">
        <span class="brand-icon">E</span>
        <span><small>database: etrm_db</small><strong>ETRM Platform</strong></span>
    </a>
    <div class="profile">
        <span class="avatar"><?= users_escape(strtoupper(substr($name, 0, 1))) ?></span>
        <span><strong><?= users_escape($name) ?></strong><small><?= users_escape(ucfirst($role)) ?></small></span>
        <a class="logout" href="logout.php">Logout</a>
    </div>
</header>

<aside class="sidebar" aria-label="Main navigation">
    <div class="nav-heading">NAVIGATION</div>
    <a class="nav-link" href="dashboard.php"><span>◉</span> Dashboard</a>
    <div class="nav-heading">ETRM MANAGEMENT MODULES</div>
    <a class="nav-link active" href="users.php" aria-current="page"><span>♟</span> Users</a>
    <a class="nav-link" href="tasks.php"><span>☷</span> Tasks</a>
    <a class="nav-link" href="task_applications.php"><span>▤</span> Task Applications</a>
    <a class="nav-link" href="task_updates.php"><span>↻</span> Task Updates</a>
    <a class="nav-link" href="resources.php"><span>♧</span> Resources</a>
    <a class="nav-link" href="resource_requests.php"><span>▣</span> Resource Requests</a>
    <div class="nav-heading">DATABASE TOOLS</div>
    <a class="nav-link" href="schema_diagram.php"><span>⌘</span> Schema Diagram</a>
</aside>

<main class="main">
    <section class="welcome">
        <div>
            <span class="eyebrow">● ETRM MANAGEMENT SYSTEM</span>
            <h1>User Directory</h1>
            <p>View team members and their account roles.</p>
        </div>
    </section>

    <?php if ($loadError !== ''): ?>
        <div class="alert error" role="alert"><?= users_escape($loadError) ?></div>
    <?php else: ?>
        <section class="stats" aria-label="User account totals">
            <article class="stat-card">
                <span>Total Users</span>
                <h2><?= count($users) ?></h2>
                <small>Registered accounts</small>
            </article>
            <article class="stat-card">
                <span>Administrators</span>
                <h2><?= $roleCounts['admin'] ?></h2>
                <small>System administrators</small>
            </article>
            <article class="stat-card">
                <span>Task Managers</span>
                <h2><?= $roleCounts['manager'] ?></h2>
                <small>Management accounts</small>
            </article>
            <article class="stat-card">
                <span>Employees</span>
                <h2><?= $roleCounts['employee'] ?></h2>
                <small>Employee accounts</small>
            </article>
        </section>

        <section class="panel" aria-labelledby="directory-title">
            <div class="panel-heading">
                <div>
                    <h2 id="directory-title">Registered Users</h2>
                    <p class="muted">Search the directory or filter by account role.</p>
                </div>
                <p class="count">Total Users: <?= count($users) ?></p>
            </div>

            <div class="filters">
                <label class="search-field">
                    <span class="visually-hidden">Search users</span>
                    <span aria-hidden="true">⌕</span>
                    <input id="user-search" type="search" placeholder="Search by name, email, or role" autocomplete="off">
                </label>
                <label class="role-filter">
                    <span class="visually-hidden">Filter by role</span>
                    <select id="role-filter">
                        <option value="">All roles</option>
                        <option value="admin">System Administrator</option>
                        <option value="manager">Task Manager</option>
                        <option value="employee">Employee User</option>
                    </select>
                </label>
            </div>

            <p class="visible-count" id="visible-count" aria-live="polite">
                Showing <?= count($users) ?> of <?= count($users) ?> users
            </p>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th scope="col">ID</th>
                            <th scope="col">Full Name</th>
                            <?php if ($canViewContactDetails): ?>
                                <th scope="col">Email</th>
                                <th scope="col">Contact Number</th>
                            <?php endif; ?>
                            <th scope="col">Role</th>
                            <th scope="col">Joined</th>
                        </tr>
                    </thead>
                    <tbody id="users-table">
                    <?php if (!$users): ?>
                        <tr><td class="empty-state" colspan="<?= $canViewContactDetails ? 6 : 4 ?>">No user accounts found.</td></tr>
                    <?php else: ?>
                        <?php foreach ($users as $user): ?>
                            <tr data-user-row data-role="<?= users_escape(strtolower($user['role'] ?? '')) ?>">
                                <td>#<?= users_escape($user['user_id']) ?></td>
                                <td><strong><?= users_escape($user['full_name']) ?></strong></td>
                                <?php if ($canViewContactDetails): ?>
                                    <td><?= users_escape($user['email']) ?></td>
                                    <td><?= users_escape($user['contact_number'] ?: '—') ?></td>
                                <?php endif; ?>
                                <td><span class="role-badge role-<?= users_escape(strtolower($user['role'] ?? 'other')) ?>"><?= users_escape(ucwords(str_replace('_', ' ', $user['role'] ?? 'Unknown'))) ?></span></td>
                                <td><?= users_escape($user['created_at'] ? date('M j, Y', strtotime($user['created_at'])) : '—') ?></td>
                            </tr>
                        <?php endforeach; ?>
                        <tr id="no-matches" hidden>
                            <td class="empty-state" colspan="<?= $canViewContactDetails ? 6 : 4 ?>">No users match your search.</td>
                        </tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    <?php endif; ?>

    <footer class="footer">ETRM Platform © <?= date('Y') ?> | Employee Task &amp; Resource Management</footer>
</main>
<script src="assets/animations.js"></script>
<script src="assets/users.js"></script>
</body>
</html>
