<?php
require __DIR__ . '/auth.php';
require_user(true);

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    http_response_code(404);
    exit;
}

try {
    require __DIR__ . '/db.php';

    $stmt = $pdo->prepare(
        "SELECT image_mime, encode(image_data, 'base64') AS image64
         FROM spatial_reports
         WHERE id = ? AND user_id = ?"
    );
    $stmt->execute([$id, $_SESSION['uid']]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$row) {
        http_response_code(404);
        exit;
    }

    header('Content-Type: ' . $row['image_mime']);
    header('X-Content-Type-Options: nosniff');
    header('Cache-Control: private, no-store');
    echo base64_decode($row['image64']);
} catch (Throwable $e) {
    error_log($e->getMessage());
    http_response_code(500);
}