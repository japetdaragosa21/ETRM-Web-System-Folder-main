<?php
session_start();
require_once __DIR__ . '/config/db.php';

// Protect dashboard: user must be logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

// Logged-in user information
$userId = $_SESSION['user_id'];
$fullName = $_SESSION['full_name'] ?? 'User';
$email = $_SESSION['email'] ?? '';
$role = strtolower($_SESSION['role'] ?? 'employee');

$roleNames = [
    'admin' => 'System Administrator',
    'manager' => 'Task Manager',
    'employee' => 'Employee User'
];

$roleName = $roleNames[$role] ?? ucfirst($role);

function countTable($pdo, $sql) {
    try {
        return (int) $pdo->query($sql)->fetchColumn();
    } catch (PDOException $e) {
        return 0;
    }
}

// Dashboard statistics
$totalUsers = countTable($pdo, "SELECT COUNT(*) FROM users");
$totalTasks = countTable($pdo, "SELECT COUNT(*) FROM tasks");

$activeTasks = countTable(
    $pdo,
    "SELECT COUNT(*) FROM tasks
     WHERE task_status IN ('available', 'assigned', 'in_progress')"
);

$pendingApplications = countTable(
    $pdo,
    "SELECT COUNT(*) FROM task_applications
     WHERE application_status = 'pending'"
);

$pendingRequests = countTable(
    $pdo,
    "SELECT COUNT(*) FROM resource_requests
     WHERE request_status = 'pending'"
);

$totalResources = countTable($pdo, "SELECT COUNT(*) FROM resources");

if ($role === 'employee') {
    $own = " AND employee_id = " . (int)$userId;
    $pendingApplications = countTable($pdo, "SELECT COUNT(*) FROM task_applications WHERE application_status = 'pending'" . $own);
    $pendingRequests = countTable($pdo, "SELECT COUNT(*) FROM resource_requests WHERE request_status = 'pending'" . $own);
}

// Recent tasks
$recentTasks = [];

try {
    $stmt = $pdo->query(
        "SELECT t.task_id, t.task_title, u.full_name AS posted_by_name,
                t.deadline, t.task_status
         FROM tasks t
         LEFT JOIN users u ON u.user_id = t.posted_by
         ORDER BY t.task_id DESC
         LIMIT 5"
    );

    $recentTasks = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    $recentTasks = [];
}

// Format text safely
function clean($value) {
    return htmlspecialchars((string)($value ?? 'N/A'), ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>ETRM Platform | Dashboard</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Inter', sans-serif;
    background:
        radial-gradient(ellipse at 12% 12%, rgba(8, 118, 173, .16), transparent 36%),
        radial-gradient(ellipse at 88% 82%, rgba(70, 56, 150, .17), transparent 40%),
        linear-gradient(135deg, #0b1427 0%, #0c1930 55%, #11162e 100%);
    background-attachment: fixed;
    color: #f1f5ff;
    min-height: 100vh;
}

a {
    text-decoration: none;
    color: inherit;
}

/* TOP NAVIGATION */

.topbar {
    height: 75px;
    background: #101a30;
    border-bottom: 1px solid #26334a;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 25px;
    position: sticky;
    top: 0;
    z-index: 10;
}

.brand {
    display: flex;
    align-items: center;
    gap: 13px;
}

.brand-icon {
    width: 43px;
    height: 43px;
    border-radius: 11px;
    background: linear-gradient(135deg,#06b6e8,#2563eb);
    display: grid;
    place-items: center;
    font-size: 21px;
    font-weight: 800;
}

.brand small {
    display: block;
    color: #42c8f0;
    font-size: 11px;
}

.brand strong {
    font-size: 17px;
}

.top-right {
    display: flex;
    align-items: center;
    gap: 20px;
}

.role-label {
    padding: 10px 15px;
    border: 1px solid #33435c;
    border-radius: 9px;
    color: #52c9f2;
    font-size: 12px;
}

.profile {
    display: flex;
    align-items: center;
    gap: 10px;
}

.avatar {
    background: #1c344d;
    border: 1px solid #36516d;
    width: 38px;
    height: 38px;
    border-radius: 50%;
    display: grid;
    place-items: center;
    color: #48c9f5;
    font-weight: 700;
}

.profile small {
    display: block;
    color: #8ba3c0;
    font-size: 11px;
    margin-top: 4px;
}

.logout {
    color: #a8b7ca;
    font-size: 20px;
    margin-left: 10px;
}

.logout:hover {
    color: #ff6478;
}

/* SIDEBAR */

.sidebar {
    width: 250px;
    position: fixed;
    top: 75px;
    bottom: 0;
    left: 0;
    background: #080f20;
    border-right: 1px solid #243047;
    padding: 25px 15px;
    overflow-y: auto;
}

.nav-heading {
    font-size: 12px;
    font-weight: 700;
    color: #8ca4c1;
    letter-spacing: 1px;
    margin: 0 5px 20px;
}

.nav-label {
    color: #657e9e;
    font-size: 10px;
    margin: 27px 12px 12px;
    letter-spacing: 1px;
}

.nav-link {
    display: flex;
    align-items: center;
    gap: 13px;
    padding: 13px 14px;
    margin-bottom: 6px;
    border-radius: 9px;
    font-size: 13px;
    color: #c4d2e4;
    transition: .2s;
}

.nav-link:hover,
.nav-link.active {
    background: #062542;
    color: #43c7f4;
    border-left: 4px solid #08b9ed;
}

.nav-icon {
    width: 20px;
    font-size: 17px;
}

/* MAIN CONTENT */

.main {
    margin-left: 250px;
    padding: 27px;
}

/* WELCOME BANNER */

.welcome {
    padding: 29px;
    min-height: 170px;
    border: 1px solid #18476c;
    border-radius: 17px;
    background: linear-gradient(115deg,#102d43,#111e39,#20204b);
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    margin-bottom: 27px;
}

.tag {
    display: inline-block;
    color: #4acafa;
    background: #103451;
    border: 1px solid #15527b;
    padding: 7px 13px;
    border-radius: 20px;
    font-size: 12px;
    margin-bottom: 14px;
}

.welcome h1 {
    font-size: 25px;
    margin-bottom: 9px;
}

.welcome p {
    color: #9db2ce;
    font-size: 13px;
    line-height: 1.6;
}

.actions {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}

.btn {
    padding: 12px 18px;
    border-radius: 10px;
    font-size: 12px;
    font-weight: 700;
    cursor: pointer;
    border: 1px solid #34465f;
    background: #202d43;
    color: white;
}

.btn-primary {
    background: linear-gradient(120deg,#08a8d9,#2563eb);
    border: none;
    box-shadow: 0 5px 18px #0876c044;
}

.btn:hover {
    opacity: .85;
}

/* STATISTICS */

.stats {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 17px;
    margin-bottom: 27px;
}

.stat-card {
    background: #101a2e;
    border: 1px solid #233149;
    border-radius: 14px;
    padding: 22px;
    min-height: 150px;
    transition: transform .25s ease, border-color .25s ease, box-shadow .25s ease;
}

.stat-card:hover {
    transform: translateY(-4px);
    border-color: #3b82f655;
    box-shadow: 0 12px 28px #0003;
}

.stat-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    color: #9db5d3;
    font-size: 12px;
}

.stat-icon {
    width: 40px;
    height: 40px;
    display: grid;
    place-items: center;
    background: #142c50;
    color: #53a7ff;
    border-radius: 10px;
    font-size: 19px;
}

.stat-card h2 {
    font-size: 28px;
    margin-top: 15px;
}

.stat-card p {
    color: #718cae;
    font-size: 11px;
    margin-top: 8px;
}

/* LOWER CONTENT */

.content-grid {
    display: grid;
    grid-template-columns: 1.7fr 1fr;
    gap: 20px;
}

.panel {
    background: #101a2e;
    border: 1px solid #233149;
    border-radius: 14px;
    padding: 22px;
    min-width: 0;
    transition: border-color .25s ease, box-shadow .25s ease;
}

.panel:hover {
    border-color: #3b82f644;
    box-shadow: 0 12px 28px #0002;
}

.panel h3 {
    font-size: 16px;
    margin-bottom: 7px;
}

.panel-subtitle {
    color: #7e9aba;
    font-size: 11px;
    margin-bottom: 22px;
}

.panel-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
}

.view-all {
    color: #36c5fa;
    font-size: 12px;
}

/* TABLE */

.table-wrap {
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 550px;
}

th {
    text-align: left;
    color: #8ca9ca;
    font-size: 11px;
    font-weight: 500;
    padding: 13px 8px;
    border-bottom: 1px solid #26344a;
}

td {
    padding: 16px 8px;
    border-bottom: 1px solid #202d42;
    font-size: 12px;
    color: #dce8f8;
}

.task-id {
    color: #32c9f7;
}

.badge {
    display: inline-block;
    padding: 5px 10px;
    border-radius: 20px;
    font-size: 10px;
    background: #202f49;
    color: #c4d8f0;
}

.status {
    color: #40d7ac;
    background: #10352f;
}

.empty {
    text-align: center;
    padding: 30px;
    color: #8297b2;
}

/* DATABASE ACTIVITY */

.activity {
    display: flex;
    gap: 13px;
    margin: 20px 0;
}

.activity-icon {
    width: 34px;
    height: 34px;
    border-radius: 50%;
    background: #1b3150;
    display: grid;
    place-items: center;
    color: #48c8f5;
}

.activity strong {
    font-size: 12px;
}

.activity p {
    color: #8199b7;
    font-size: 11px;
    margin-top: 5px;
}

/* FOOTER */

.footer {
    color: #667f9e;
    text-align: center;
    font-size: 10px;
    margin-top: 30px;
}

/* RESPONSIVE */

@media(max-width:1100px) {
    .stats {
        grid-template-columns: repeat(2,1fr);
    }

    .content-grid {
        grid-template-columns: 1fr;
    }
}

@media(max-width:750px) {
    .sidebar {
        position: static;
        width: 100%;
        padding: 12px;
        display: flex;
        flex-wrap: wrap;
        gap: 5px;
    }

    .nav-heading,
    .nav-label {
        display: none;
    }

    .nav-link {
        margin: 0;
        padding: 10px;
    }

    .main {
        margin-left: 0;
        padding: 15px;
    }

    .topbar {
        padding: 0 12px;
    }

    .top-right .role-label {
        display: none;
    }

    .welcome {
        flex-direction: column;
        align-items: flex-start;
    }

    .welcome h1 {
        font-size: 21px;
    }
}

@media(max-width:480px) {
    .stats {
        grid-template-columns: 1fr;
    }

    .profile > div:last-child {
        display: none;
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

<!-- TOPBAR -->
<header class="topbar">

    <div class="brand">
        <div class="brand-icon">E</div>
        <div>
            <small>database: etrm_db</small>
            <strong>ETRM Platform</strong>
        </div>
    </div>

    <div class="top-right">

        <div class="role-label">
            ↻ &nbsp; <?= clean($roleName) ?>
        </div>

        <div class="profile">
            <div class="avatar">
                <?= strtoupper(substr($fullName, 0, 1)) ?>
            </div>

            <div>
                <strong><?= clean($fullName) ?></strong>
                <small><?= clean($roleName) ?></small>
            </div>
        </div>

        <a href="logout.php" class="logout" title="Logout">⇥</a>

    </div>
</header>


<!-- SIDEBAR -->
<aside class="sidebar">

    <div class="nav-heading">NAVIGATION</div>

    <a href="dashboard.php" class="nav-link active">
        <span class="nav-icon">◉</span> Dashboard
    </a>

    <div class="nav-label">ETRM MANAGEMENT MODULES</div>

    <a href="users.php" class="nav-link">
        <span class="nav-icon">♟</span> Users
    </a>

    <a href="tasks.php" class="nav-link">
        <span class="nav-icon">☷</span> Tasks
    </a>

    <a href="task_applications.php" class="nav-link">
        <span class="nav-icon">📝</span> Task Applications
    </a>

    <a href="task_updates.php" class="nav-link">
        <span class="nav-icon">↻</span> Task Updates
    </a>

    <a href="resources.php" class="nav-link">
        <span class="nav-icon">♧</span> Resources
    </a>

    <a href="resource_requests.php" class="nav-link">
        <span class="nav-icon">▣</span> Resource Requests
    </a>

    <div class="nav-label">DATABASE TOOLS</div>

    <a href="schema_diagram.php" class="nav-link">
        <span class="nav-icon">⌘</span> Schema Diagram
    </a>

</aside>


<!-- MAIN DASHBOARD -->
<main class="main">

    <section class="welcome">

        <div>
            <div class="tag">● ETRM Operational Overview</div>

            <h1>Welcome back, <?= clean($fullName) ?></h1>

            <p>
                Active session:
                <strong style="color:#4acafa">
                    <?= clean($roleName) ?>
                </strong>
                • Manage tasks, resources, and team activities.
            </p>
        </div>

        <div class="actions">
            <?php if ($role !== 'employee'): ?>
            <a href="tasks.php" class="btn btn-primary">
                + Create Task
            </a>
            <?php endif; ?>

            <a href="resource_requests.php" class="btn">
                Request Resource
            </a>
        </div>

    </section>

    <!-- STATISTICS -->
    <section class="stats">

        <div class="stat-card">
            <div class="stat-top">
                Total Users
                <span class="stat-icon">♟</span>
            </div>
            <h2><?= $totalUsers ?></h2>
            <p>Database: users</p>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                Active Tasks
                <span class="stat-icon">☷</span>
            </div>
            <h2><?= $activeTasks ?></h2>
            <p><?= $totalTasks ?> total tasks recorded</p>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                Pending Applications
                <span class="stat-icon">📝</span>
            </div>
            <h2><?= $pendingApplications ?></h2>
            <p>Requires review</p>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                Pending Resource Requests
                <span class="stat-icon">▣</span>
            </div>
            <h2><?= $pendingRequests ?></h2>
            <p><?= $totalResources ?> resources available</p>
        </div>

    </section>

    <!-- LOWER CONTENT -->
    <section class="content-grid">

        <div class="panel">

            <div class="panel-header">
                <h3>Recent System Tasks</h3>
                <a href="tasks.php" class="view-all">
                    View All →
                </a>
            </div>

            <p class="panel-subtitle">
                Latest tasks recorded in etrm_db
            </p>

            <div class="table-wrap">

                <table>

                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Task Title</th>
                            <th>Posted By</th>
                            <th>Deadline</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if (!empty($recentTasks)): ?>

                        <?php foreach ($recentTasks as $task): ?>

                        <tr>
                            <td class="task-id">
                                #<?= clean($task['task_id']) ?>
                            </td>

                            <td>
                                <strong>
                                    <?= clean($task['task_title']) ?>
                                </strong>
                            </td>

                            <td>
                                <?= clean($task['posted_by_name']) ?>
                            </td>

                            <td>
                                <span class="badge">
                                    <?= clean($task['deadline']) ?>
                                </span>
                            </td>

                            <td>
                                <span class="badge status">
                                    <?= clean($task['task_status']) ?>
                                </span>
                            </td>
                        </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="5" class="empty">
                                No task records found.
                            </td>
                        </tr>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </div>

        <!-- ACTIVITY PANEL -->
        <div class="panel">

            <h3>Database Activity Stream</h3>

            <p class="panel-subtitle">
                ETRM system overview
            </p>

            <div class="activity">
                <div class="activity-icon">✓</div>
                <div>
                    <strong>Database Connected</strong>
                    <p>ETRM database statistics loaded.</p>
                </div>
            </div>

            <div class="activity">
                <div class="activity-icon">♟</div>
                <div>
                    <strong>Account Verified</strong>
                    <p><?= clean($fullName) ?> successfully signed in.</p>
                </div>
            </div>

            <div class="activity">
                <div class="activity-icon">☷</div>
                <div>
                    <strong>Task Overview</strong>
                    <p><?= $totalTasks ?> tasks recorded in the database.</p>
                </div>
            </div>

            <div class="activity">
                <div class="activity-icon">▣</div>
                <div>
                    <strong>Resource Overview</strong>
                    <p><?= $totalResources ?> resources recorded.</p>
                </div>
            </div>

        </div>

    </section>

    <div class="footer">
        ETRM Platform © 2026 | Employee Task & Resource Management
    </div>

</main>

<script src="assets/animations.js"></script>
</body>
</html>
