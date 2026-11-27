<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/config/db.php';

$moduleConfig = [
    'table' => 'resources',
    'primary' => 'resource_id',
    'title' => 'Resource Management',
    'description' => 'Manage company equipment, materials, and available resources.',
    'user_field' => 'added_by',

    'add_roles' => ['admin', 'manager'],
    'status_field' => 'availability_status',

    'fields' => [
        'resource_name' => [
            'label' => 'Resource Name',
            'type' => 'text',
            'required' => true
        ],
        'resource_description' => [
            'label' => 'Resource Description',
            'type' => 'textarea',
            'required' => false
        ],
        'quantity' => [
            'label' => 'Quantity',
            'type' => 'number',
            'required' => true
        ],
        'availability_status' => [
            'label' => 'Availability Status',
            'type' => 'select',
            'options' => ['available', 'unavailable'],
            'required' => true
        ]
    ]
];

require 'module_core.php';
