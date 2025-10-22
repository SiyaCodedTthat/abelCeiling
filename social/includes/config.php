<?php
// Application configuration
// Copy this file to config.local.php to override values locally without committing secrets

return [
    'app_name' => 'Social Platform',
    'base_url' => '', // e.g., http://localhost/social/public

    'db' => [
        'host' => '127.0.0.1',
        'port' => 3306,
        'name' => 'social_db',
        'user' => 'root',
        'pass' => '',
        'charset' => 'utf8mb4',
    ],

    // Security settings
    'security' => [
        'csrf_token_key' => 'csrf_token',
        'password_algo' => PASSWORD_DEFAULT,
        'password_cost' => 12,
        'allowed_image_types' => ['image/jpeg','image/png','image/gif'],
        'max_image_bytes' => 5 * 1024 * 1024, // 5MB
    ],
];
