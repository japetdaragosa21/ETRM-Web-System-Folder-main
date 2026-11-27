<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/config/db.php';

$moduleConfig = [
    'table' => 'task_updates',
    'primary' => 'update_id',
    'title' => 'Task Updates',
    'description' => 'Record employee progress and monitor task completion.',
    'user_field' => 'employee_id',

    'add_roles' => ['employee'],
    'own_only' => true,

    'fields' => [
        'task_id' => [
            'label' => 'Task ID',
            'type' => 'number',
            'required' => true
        ],
        'progress_description' => [
            'label' => 'Progress Description',
            'type' => 'textarea',
            'required' => true
        ]
    ]
];

require 'module_core.php';
