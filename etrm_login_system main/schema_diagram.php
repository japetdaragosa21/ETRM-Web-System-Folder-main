
<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/config/db.php';

$tables = [
    'users' => [
        'PK user_id',
        'full_name',
        'email',
        'password',
        'role',
        'contact_number',
        'created_at'
    ],
    'tasks' => [
        'PK task_id',
        'task_title',
        'task_description',
        'required_skills',
        'deadline',
        'task_status',
        'FK posted_by',
        'created_at'
    ],
    'task_applications' => [
        'PK application_id',
        'FK task_id',
        'FK employee_id',
        'application_status',
        'application_date'
    ],
    'task_updates' => [
        'PK update_id',
        'FK task_id',
        'FK employee_id',
        'progress_description',
        'update_date'
    ],
    'resources' => [
        'PK resource_id',
        'resource_name',
        'resource_description',
        'quantity',
        'availability_status',
        'FK added_by'
    ],
    'resource_requests' => [
        'PK request_id',
        'FK resource_id',
        'FK employee_id',
        'quantity_requested',
        'request_status',
        'request_date',
        'FK approved_by'
    ]
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ETRM Database Schema</title>

<style>
* {
    box-sizing: border-box;
}

body {
    margin: 0;
    padding: 30px;
    background: #0b1428;
    color: #eaf2ff;
    font-family: Arial, sans-serif;
}

.header {
    margin-bottom: 30px;
}

.header h1 {
    color: #38c9f5;
    margin-bottom: 8px;
}

.header p {
    color: #91a8c8;
}

.back {
    display: inline-block;
    padding: 12px 18px;
    background: #087fbd;
    color: white;
    text-decoration: none;
    border-radius: 8px;
    margin-bottom: 20px;
}

.schema {
    display: grid;
    grid-template-columns: repeat(3, minmax(220px, 1fr));
    gap: 20px;
}

.table-card {
    background: #111e34;
    border: 1px solid #29415f;
    border-radius: 12px;
    overflow: hidden;
    min-width: 0;
}

.table-title {
    background: #123b60;
    padding: 16px;
    color: #43d4ff;
    font-weight: bold;
    font-size: 17px;
}

.field {
    padding: 10px 15px;
    border-top: 1px solid #243650;
    color: #c9d8ef;
    font-size: 14px;
}

.pk {
    color: #f7ca65;
}

.fk {
    color: #42d8bb;
}

.legend {
    margin-top: 25px;
    color: #a8bad3;
    line-height: 2;
}

.relations {
    margin-top: 35px;
    padding: 20px;
    background: #111e34;
    border: 1px solid #29415f;
    border-radius: 12px;
}

.relations h2 {
    color: #43d4ff;
}

.relations li {
    margin: 12px 0;
    color: #c9d8ef;
}

@media(max-width: 850px) {
    .schema {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media(max-width: 550px) {
    body {
        padding: 15px;
    }

    .schema {
        grid-template-columns: 1fr;
    }
}
</style>
</head>

<body>

<a href="dashboard.php" class="back">← Back to Dashboard</a>

<div class="header">
    <h1>ETRM Database Schema</h1>
    <p>Employee Task and Resource Management System</p>
    <p>Database: <strong>etrm_db</strong></p>
</div>

<div class="schema">

<?php foreach ($tables as $table => $fields): ?>

<div class="table-card">
    <div class="table-title">
        ▦ <?= htmlspecialchars($table) ?>
    </div>

    <?php foreach ($fields as $field): ?>

        <?php
        $class = '';

        if (str_starts_with($field, 'PK')) {
            $class = 'pk';
        } elseif (str_starts_with($field, 'FK')) {
            $class = 'fk';
        }
        ?>

        <div class="field <?= $class ?>">
            <?= htmlspecialchars($field) ?>
        </div>

    <?php endforeach; ?>
</div>

<?php endforeach; ?>

</div>

<div class="legend">
    <strong>Legend:</strong><br>
    <span class="pk">PK = Primary Key</span><br>
    <span class="fk">FK = Foreign Key / Relationship Field</span>
</div>

<div class="relations">
    <h2>Database Relationships</h2>
    <ul>
        <li>Users → Tasks (posted_by)</li>
        <li>Tasks → Task Applications (task_id)</li>
        <li>Users → Task Applications (employee_id)</li>
        <li>Tasks → Task Updates (task_id)</li>
        <li>Users → Task Updates (employee_id)</li>
        <li>Users → Resources (added_by)</li>
        <li>Resources → Resource Requests (resource_id)</li>
        <li>Users → Resource Requests (employee_id)</li>
        <li>Users → Resource Requests (approved_by)</li>
    </ul>
    <p style="color:#91a8c8;font-size:13px;">
        Note: These are logical relationships based on your table
        columns. Actual foreign key constraints must also be
        configured in phpMyAdmin.
    </p>
</div>

</body>
</html>
