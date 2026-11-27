<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/config/db.php';

$moduleConfig = [
    'table' => 'task_applications',
    'primary' => 'application_id',
    'title' => 'Task Applications',
    'description' => 'View and submit employee applications for available tasks.',
    'user_field' => 'employee_id',

    'add_roles' => ['employee'],
    'own_only' => true,
    'status_field' => 'application_status',
    'employee_default' => 'pending',
    'employee_cancel' => 'withdrawn',

    'fields' => [
        'task_id' => [
            'label' => 'Task ID',
            'type' => 'number',
            'required' => true
        ],
        'application_status' => [
            'label' => 'Application Status',
            'type' => 'select',
            'options' => ['pending', 'approved', 'rejected', 'withdrawn'],
            'required' => true
        ]
    ]
];

require 'module_core.php';
