<?php
require __DIR__ . '/auth.php';
header('Content-Type: application/json');
header('Cache-Control: no-store');
require_user(true);

try {
    require __DIR__ . '/db.php';

    $sql = "SELECT gid AS id,
                   CONCAT(name_2, ', ', name_1) AS name,
                   ST_AsGeoJSON(ST_Transform(geom, 4326)) AS geometry
            FROM public.districtwgs
            WHERE geom IS NOT NULL";

    $features = [];
    foreach ($pdo->query($sql) as $row) {
        $features[] = [
            'type' => 'Feature',
            'geometry' => json_decode($row['geometry'], true),
            'properties' => [
                'id' => $row['id'],
                'name' => $row['name']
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
    echo json_encode(['error' => 'Unable to retrieve spatial data']);
}