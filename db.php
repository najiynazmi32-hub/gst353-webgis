<?php
$databaseUrl = getenv('DATABASE_URL');

if ($databaseUrl !== false && $databaseUrl !== '') {
    $parts = parse_url($databaseUrl);
    $host = $parts['host'] ?? '';
    $port = isset($parts['port']) ? (string)$parts['port'] : '5432';
    $dbname = ltrim($parts['path'] ?? '', '/');
    $user = isset($parts['user']) ? rawurldecode($parts['user']) : '';
    $password = isset($parts['pass']) ? rawurldecode($parts['pass']) : '';
    $sslmode = 'prefer';
} elseif (getenv('DB_HOST') !== false) {
    $host = getenv('DB_HOST');
    $port = getenv('DB_PORT') ?: '5432';
    $dbname = getenv('DB_NAME');
    $user = getenv('DB_USER');
    $password = getenv('DB_PASSWORD');
    $sslmode = getenv('DB_SSLMODE') ?: 'prefer';
} else {
    $c = require __DIR__ . '/config.local.php';
    $host = $c['host'];
    $port = $c['port'];
    $dbname = $c['dbname'];
    $user = $c['user'];
    $password = $c['password'];
    $sslmode = 'prefer';
}

$pdo = new PDO(
    "pgsql:host=$host;port=$port;dbname=$dbname;sslmode=$sslmode",
    $user,
    $password
);

$pdo->setAttribute(
    PDO::ATTR_ERRMODE,
    PDO::ERRMODE_EXCEPTION
);