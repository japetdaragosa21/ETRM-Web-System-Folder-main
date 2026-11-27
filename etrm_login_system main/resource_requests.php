<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/config/db.php';

$moduleConfig = [
    'table' => 'resource_requests',
    'primary' => 'request_id',
    'title' => 'Resource Requests',
    'description' => 'Submit and monitor employee requests for company resources.',
    'user_field' => 'employee_id',

    'add_roles' => ['employee'],
    'own_only' => true,
    'status_field' => 'request_status',
    'employee_default' => 'pending',
    'employee_cancel' => 'cancelled',
    'approver_field' => 'approved_by',

    'fields' => [
        'resource_id' => [
            'label' => 'Resource ID',
            'type' => 'number',
            'required' => true
        ],
        'quantity_requested' => [
            'label' => 'Quantity Requested',
            'type' => 'number',
            'required' => true
        ],
        'request_status' => [
            'label' => 'Request Status',
            'type' => 'select',
            'options' => ['pending', 'approved', 'rejected', 'cancelled', 'returned'],
            'required' => true
        ]
    ]
];

require 'module_core.php';
