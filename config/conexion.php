<?php
$host = getenv('DB_HOST') ?: '127.0.0.1';
$port = getenv('DB_PORT') ?: '4000';
$db   = getenv('DB_NAME') ?: 'bd_taller_mecanico';
$user = getenv('DB_USER') ?: 'root';
$pass = getenv('DB_PASS') ?: '';

$dsn = "mysql:host=$host;port=$port;dbname=$db;charset=utf8mb4";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
    PDO::MYSQL_ATTR_SSL_CA       => '/etc/ssl/certs/ca-certificates.crt',
];

try {
    $conexion = new PDO($dsn, $user, $pass, $options);
    $pdo = $conexion;
} catch (PDOException $e) {
    error_log("Error BD: " . $e->getMessage());
    die("Error de conexión con la base de datos. Inténtalo más tarde.");
}
