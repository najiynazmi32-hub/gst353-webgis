<?php
require __DIR__ . '/auth.php';
require_user();
verify_post();

$title = trim($_POST['title'] ?? '');
$description = trim($_POST['description'] ?? '');
$lat = filter_var($_POST['lat'] ?? '', FILTER_VALIDATE_FLOAT);
$lon = filter_var($_POST['lon'] ?? '', FILTER_VALIDATE_FLOAT);

if (
    $title === '' || strlen($title) > 100 ||
    $description === '' || strlen($description) > 1000 ||
    $lat === false || $lon === false ||
    abs($lat) > 90 || abs($lon) > 180
) {
    flash('Choose a valid location and enter report details.', 'report');
}

$file = $_FILES['photo'] ?? null;
if (
    !$file || $file['error'] !== UPLOAD_ERR_OK ||
    !is_uploaded_file($file['tmp_name']) ||
    $file['size'] < 1 || $file['size'] > 2097152
) {
    flash('Choose a JPEG/PNG image up to 2 MB.', 'report');
}

$mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
if (!in_array($mime, ['image/jpeg', 'image/png'], true) || !getimagesize($file['tmp_name'])) {
    flash('Only valid JPEG or PNG images are accepted.', 'report');
}

try {
    $bytes = file_get_contents($file['tmp_name']);
    if ($bytes === false) {
        throw new RuntimeException('Cannot read upload');
    }

    require __DIR__ . '/db.php';

    $stmt = $pdo->prepare(
        "INSERT INTO spatial_reports (user_id, title, description, geom, image_data, image_mime)
         VALUES (?, ?, ?, ST_SetSRID(ST_MakePoint(?, ?), 4326), decode(?, 'base64'), ?)"
    );
    $stmt->execute([
        $_SESSION['uid'],
        $title,
        $description,
        $lon,
        $lat,
        base64_encode($bytes),
        $mime
    ]);

    flash('Report saved. View your report on the map.', 'map');
} catch (Throwable $e) {
    error_log($e->getMessage());
    flash('Unable to save report. Check the server log.', 'report');
}