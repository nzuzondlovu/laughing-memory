<?php

$config = require __DIR__ . '/config.php';

// Create PDO instance
try {
    $pdo = new PDO(
        $config['db']['dsn'],
        $config['db']['user'],
        $config['db']['pass'],
        $config['db']['options']
    );
} catch (PDOException $e) {
    http_response_code(500);
    echo "Database connection error." . $e->getMessage();
    exit;
}

// My Little Helpers

// I like the way Laravel handles csrf tokens
// Generate and store CSRF token (session must be started)
function csrf_token()
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

// Check CSRF token validity
function csrf_check($token)
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], (string)$token);
}

// I like this as it prevents keeps the HTML clean
// Escape output for HTML
function e($value)
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

// This is also Laravel inspired.
// Basic pager helper
function pager($current, $totalPages, $baseUrl)
{
    $links = [];

    for ($i = 1; $i <= $totalPages; $i++) {
        $links[] = [
            'page' => $i,
            'url' => $baseUrl . '?page=' . $i,
            'active' => $i === $current,
        ];
    }

    return $links;
}
