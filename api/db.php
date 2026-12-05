<?php
/**
 * Conexión centralizada a MySQL mediante PDO.
 * Reutilizada por todos los endpoints de la carpeta api/.
 */
function getDBConnection(): PDO
{
    // Datos de conexión por defecto en XAMPP
    $host = 'localhost';
    $dbname = 'fitzone_db';
    $username = 'root';
    $password = '';

    // Cadena DSN con codificación utf8mb4
    $dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";

    // Opciones de PDO: lanzar excepciones y usar sentencias preparadas reales
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];

    return new PDO($dsn, $username, $password, $options);
}
