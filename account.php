<?php
require __DIR__ . '/auth.php';
verify_post();

$action = $_POST['action'] ?? '';

if ($action === 'logout') {
    $_SESSION = [];
    $p = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 3600,
        $p['path'],
        $p['domain'],
        $p['secure'],
        $p['httponly']
    );
    session_destroy();
    go('home');
}

if (!in_array($action, ['signup', 'login'], true)) {
    http_response_code(400);
    exit('Unknown action');
}

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

try {
    require __DIR__ . '/db.php';

    if ($action === 'signup') {
        if (
            !preg_match('/^[A-Za-z0-9_]{3,50}$/', $username) ||
            strlen($password) < 8 ||
            strlen($password) > 72
        ) {
            flash('Username must be 3-50 letters, numbers, or underscores, and password 8-72 characters.', 'signup');
        }

        $stmt = $pdo->prepare('INSERT INTO app_users (username, password_hash) VALUES (?, ?)');
        $stmt->execute([$username, password_hash($password, PASSWORD_DEFAULT)]);
        flash('Account created. Please log in.', 'login');
    }

    $stmt = $pdo->prepare('SELECT id, username, password_hash FROM app_users WHERE username = ?');
    $stmt->execute([$username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user || !password_verify($password, $user['password_hash'])) {
        flash('Invalid username or password.', 'login');
    }

    session_regenerate_id(true);
    $_SESSION['uid'] = $user['id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
    go('dashboard');
} catch (Throwable $e) {
    error_log($e->getMessage());
    flash('Unable to complete request. Check the username or server log.', $action);
}