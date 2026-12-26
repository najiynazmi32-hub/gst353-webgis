<?php
ini_set('session.use_strict_mode', '1');
session_set_cookie_params([
    'httponly' => true,
    'samesite' => 'Lax',
    'secure' => getenv('APP_HTTPS') === '1'
]);
session_start();

$_SESSION['csrf'] ??= bin2hex(random_bytes(32));

function h($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function go($page) {
    header('Location: index.php?page=' . $page);
    exit;
}

function signed_in() {
    return isset($_SESSION['uid']);
}

function require_user($api = false) {
    if (signed_in()) return;
    if ($api) {
        http_response_code(401);
        exit;
    }
    go('login');
}

function csrf_field() {
    echo '<input type="hidden" name="csrf" value="' . h($_SESSION['csrf']) . '">';
}

function verify_post() {
    if (
        $_SERVER['REQUEST_METHOD'] !== 'POST' ||
        !hash_equals($_SESSION['csrf'], (string) ($_POST['csrf'] ?? ''))
    ) {
        http_response_code(403);
        exit('Invalid request. Reload the form.');
    }
}

function flash($message, $page) {
    $_SESSION['flash'] = $message;
    go($page);
}