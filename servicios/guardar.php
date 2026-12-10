<?php
ob_start();
require_once "../config/conexion.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nombre      = trim($_POST["nombre"] ?? "");
    $descripcion = trim($_POST["descripcion"] ?? "");
    $precio      = filter_input(INPUT_POST, "precio", FILTER_VALIDATE_FLOAT);

    if (
        $nombre === "" ||
        $precio === false ||
        $precio === null ||
        $precio <= 0
    ) {
        die("Verifica los datos ingresados.");
    }

    $sql = "INSERT INTO servicios
            (nombre, descripcion, precio)
            VALUES (?, ?, ?)";

    try {
        $stmt = $conexion->prepare($sql);

        $stmt->execute([
            $nombre,
            $descripcion === "" ? null : $descripcion,
            $precio
        ]);

        header("Location: index.php");
        exit;

    } catch (PDOException $e) {
        error_log("Error al registrar servicio: " . $e->getMessage());
        die("Error al registrar servicio: " . $e->getMessage());
    }
}

header("Location: index.php");
exit;
