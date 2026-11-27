<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/config/db.php';

$moduleConfig = [
    'table' => 'tasks',
    'primary' => 'task_id',
    'title' => 'Task Management',
    'description' => 'Create, organize, and monitor employee tasks and deadlines.',
    'user_field' => 'posted_by',

    'add_roles' => ['admin', 'manager'],
    'status_field' => 'task_status',

    'fields' => [
        'task_title' => [
            'label' => 'Task Title',
            'type' => 'text',
            'required' => true
        ],
        'task_description' => [
            'label' => 'Task Description',
            'type' => 'textarea',
            'required' => true
        ],
        'required_skills' => [
            'label' => 'Required Skills',
            'type' => 'text',
            'required' => true
        ],
        'deadline' => [
            'label' => 'Deadline',
            'type' => 'date',
            'required' => true
        ],
        'task_status' => [
            'label' => 'Task Status',
            'type' => 'select',
            'options' => ['available', 'assigned', 'in_progress', 'completed', 'cancelled'],
            'required' => true
        ]
    ]
];

require 'module_core.php';
