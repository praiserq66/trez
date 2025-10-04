<?php
// bootstrap.php — load config, session, db
session_start();

// Load .env if using vlucas/phpdotenv (optional). For this scaffold we use getenv fallback.
$db_host = getenv('DB_HOST') ?: 'localhost';
$db_name = getenv('DB_NAME') ?: 'treznetwork';
$db_user = getenv('DB_USER') ?: 'trez_user';
$db_pass = getenv('DB_PASS') ?: '';

function pdo_connect() {
    global $db_host, $db_name, $db_user, $db_pass;
    $dsn = "mysql:host=$db_host;dbname=$db_name;charset=utf8mb4";
    $opts = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ];
    return new PDO($dsn, $db_user, $db_pass, $opts);
}

// Simple CSRF token helper
function csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_check($token) {
    return hash_equals($_SESSION['csrf_token'] ?? '', $token ?? '');
}

// Admin auth helpers
function is_admin() {
    return !empty($_SESSION['is_admin']);
}

function require_admin() {
    if (!is_admin()) {
        header('Location: /admin/login.php');
        exit;
    }
}
