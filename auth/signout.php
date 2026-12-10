<?php

require_once __DIR__ . '/../config/config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$user_id = $_SESSION['user_id'] ?? null;
$username = $_SESSION['username'] ?? 'unknown';

if (isset($pdo) && function_exists('logActivity')) {
    logActivity(
        $pdo,
        $user_id,
        $username,
        'logout',
        'success'
    );
}

$_SESSION = [];

if (session_status() === PHP_SESSION_ACTIVE) {
    session_destroy();
}

// Adjust the path to your index.php file as needed
header('Location: ../index.php');
exit;
