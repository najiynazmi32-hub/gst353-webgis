<?php
require __DIR__ . '/auth.php';
header('Content-Type: application/json');
header('Cache-Control: no-store');
require_user(true);

try {
    require __DIR__ . '/db.php';

    $stmt = $pdo->prepare(
        'SELECT id, title, description, ST_AsGeoJSON(geom) AS geometry
         FROM spatial_reports
         WHERE user_id = ?
         ORDER BY id'
    );
    $stmt->execute([$_SESSION['uid']]);

    $features = [];
    foreach ($stmt as $row) {
        $features[] = [
            'type' => 'Feature',
            'geometry' => json_decode($row['geometry'], true),
            'properties' => [
                'id' => $row['id'],
                'title' => $row['title'],
                'description' => $row['description'],
                'photo' => 'photo.php?id=' . $row['id']
            ]
        ];
    }

    echo json_encode([
        'type' => 'FeatureCollection',
        'features' => $features
    ], JSON_THROW_ON_ERROR);
} catch (Throwable $e) {
    http_response_code(500);
    error_log($e->getMessage());
    echo json_encode(['error' => 'Unable to retrieve reports']);
}