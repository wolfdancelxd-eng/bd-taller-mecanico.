<?php
ob_start();
require_once "../config/conexion.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nombre       = trim($_POST["nombre"] ?? "");
    $apellido     = trim($_POST["apellido"] ?? "");
    $telefono     = trim($_POST["telefono"] ?? "");
    $especialidad = trim($_POST["especialidad"] ?? "");

    if ($nombre === "" || $apellido === "") {
        die("El nombre y apellido son obligatorios.");
    }

    $sql = "INSERT INTO mecanicos
            (nombre, apellido, telefono, especialidad)
            VALUES (?, ?, ?, ?)";

    try {
        $stmt = $conexion->prepare($sql);
        $stmt->execute([
            $nombre,
            $apellido,
            $telefono === "" ? null : $telefono,
            $especialidad === "" ? null : $especialidad
        ]);

        header("Location: index.php");
        exit;

    } catch (PDOException $e) {
        error_log("Error al registrar mecánico: " . $e->getMessage());
        die("Error al registrar mecánico: " . $e->getMessage());
    }
}

header("Location: index.php");
exit;
