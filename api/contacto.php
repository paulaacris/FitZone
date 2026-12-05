<?php
/**
 * Endpoint POST /api/contacto.php
 * Valida y guarda los mensajes del formulario de contacto en MySQL con PDO.
 */
// Indicamos respuesta JSON
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/db.php';

// Solo aceptamos peticiones POST desde el formulario
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode([
        'ok'    => false,
        'error' => 'Método no permitido.'
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

// Recogemos y limpiamos espacios de los campos enviados
$nombre  = trim($_POST['nombre'] ?? '');
$email   = trim($_POST['email'] ?? '');
$asunto  = trim($_POST['asunto'] ?? '');
$mensaje = trim($_POST['mensaje'] ?? '');

// Validamos que no haya campos vacíos
if ($nombre === '' || $email === '' || $asunto === '' || $mensaje === '') {
    http_response_code(400);
    echo json_encode([
        'ok'    => false,
        'error' => 'Todos los campos son obligatorios.'
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

// Validamos formato de correo electrónico
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode([
        'ok'    => false,
        'error' => 'El correo electrónico introducido no es válido.'
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

try {
    // Insertamos el mensaje en MySQL usando sentencia preparada PDO
    $pdo = getDBConnection();
    $stmt = $pdo->prepare("
        INSERT INTO mensajes_contacto (nombre, email, asunto, mensaje)
        VALUES (:nombre, :email, :asunto, :mensaje)
    ");
    $stmt->execute([
        ':nombre'  => $nombre,
        ':email'   => $email,
        ':asunto'  => $asunto,
        ':mensaje' => $mensaje,
    ]);

    // Respuesta de éxito al cliente
    echo json_encode([
        'ok'      => true,
        'mensaje' => 'Tu mensaje ha sido enviado y registrado correctamente. ¡Te esperamos en FitZone!'
    ], JSON_UNESCAPED_UNICODE);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'ok'    => false,
        'error' => 'No se pudo guardar el mensaje en la base de datos.'
    ], JSON_UNESCAPED_UNICODE);
}
