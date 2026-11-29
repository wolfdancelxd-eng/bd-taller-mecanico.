<?php

$host = getenv('DB_HOST') ?: 'localhost';
$puerto = getenv('DB_PORT') ?: '3306';
$basedatos = getenv('DB_NAME') ?: 'bd_taller_mecanico';
$usuario = getenv('DB_USER') ?: 'root';
$password = getenv('DB_PASSWORD') !== false ? getenv('DB_PASSWORD') : '';

try {
    $dsn = "mysql:host=$host;port=$puerto;dbname=$basedatos;charset=utf8mb4";

    $opciones = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];

    // Activar SSL cuando no sea localhost (requerido por TiDB Cloud)
    if ($host !== 'localhost' && $host !== '127.0.0.1') {
        $opciones[PDO::MYSQL_ATTR_SSL_CA] = '/etc/ssl/certs/ca-certificates.crt';
        $opciones[PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT] = false;
    }

    $conexion = new PDO($dsn, $usuario, $password, $opciones);

} catch (PDOException $e) {
    error_log("Error de conexión PDO: " . $e->getMessage());
    die("Error de conexión con la base de datos. Inténtalo más tarde.");
}