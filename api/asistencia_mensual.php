<?php
/**
 * Endpoint GET /api/asistencia_mensual.php?categoria=...
 * Devuelve en JSON el total de asistentes por mes
 * Filtro opcional por categoria (Cardio, Fuerza, Cuerpo y Mente o "todas")
 */
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/db.php';

// Recogemos el filtro
$categoria = trim($_GET['categoria'] ?? 'todas');

try {
    $pdo = getDBConnection();

    $sql = "SELECT DATE_FORMAT(a.fecha, '%Y-%m') AS mes, SUM(a.num_asistentes) AS total
            FROM asistencias a
            INNER JOIN clases c ON c.id = a.clase_id";

    // Añadimos la condición con un parámetro (evita inyección SQL)
    if ($categoria !== 'todas') {
        $sql .= " WHERE c.categoria = :categoria";
    }
    $sql .= " GROUP BY mes ORDER BY mes";

    $stmt = $pdo->prepare($sql);
    if ($categoria !== 'todas') {
        $stmt->bindValue(':categoria', $categoria);
    }
    $stmt->execute();

    echo json_encode($stmt->fetchAll(), JSON_UNESCAPED_UNICODE);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'No se pudieron obtener los datos.'], JSON_UNESCAPED_UNICODE);
}
