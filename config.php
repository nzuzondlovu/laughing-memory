<?php

// Really like this simple setup structure from Magento 2
return [
    'db' => [
        'dsn' => 'mysql:host=localhost;dbname=weconnectu_app;charset=utf8mb4',
        'user' => 'homestead',
        'pass' => 'secret',
        // optional PDO options
        'options' => [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ],
    ],
    // App settings
    'app' => [
        'base_url' => '/', // adjust to the subfolder where public/ is served from
        'per_page' => 10,
    ],
];
