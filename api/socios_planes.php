<?php
/**
 * Endpoint GET /api/socios_planes.php
 * Devuelve en JSON info por plan plan: precio, número de socios e ingresos mensuales.
 */
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/db.php';

try {
    $pdo = getDBConnection();

    $stmt = $pdo->query("
        SELECT p.nombre, p.precio_mensual,
               COUNT(s.id) AS socios,
               COUNT(s.id) * p.precio_mensual AS ingresos
        FROM planes p
        LEFT JOIN socios s ON s.plan_id = p.id
        GROUP BY p.id, p.nombre, p.precio_mensual
        ORDER BY p.precio_mensual
    ");

    echo json_encode($stmt->fetchAll(), JSON_UNESCAPED_UNICODE);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'No se pudieron obtener los datos.'], JSON_UNESCAPED_UNICODE);
}
