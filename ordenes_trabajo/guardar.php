<?php
ob_start();
require_once "../config/conexion.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $id_vehiculos = filter_input(INPUT_POST, "id_vehiculos", FILTER_VALIDATE_INT);
    $fecha        = trim($_POST["fecha"] ?? "");
    $estado       = trim($_POST["estado"] ?? "");
    $descripcion  = trim($_POST["descripcion"] ?? "");

    if (!$id_vehiculos || $fecha === "" || $estado === "") {
        die("Completa los campos obligatorios.");
    }

    // Convertir fecha para TiDB / MySQL
    $fecha = str_replace("T", " ", $fecha);

    $sql = "INSERT INTO ordenes_trabajo
            (id_vehiculos, fecha, estado, descripcion)
            VALUES (?, ?, ?, ?)";

    try {
        $stmt = $conexion->prepare($sql);

        $stmt->execute([
            $id_vehiculos,
            $fecha,
            $estado,
            $descripcion === "" ? null : $descripcion
        ]);

        header("Location: index.php");
        exit;

    } catch (PDOException $e) {
        error_log("Error al registrar la orden: " . $e->getMessage());
        die("Error al registrar la orden: " . $e->getMessage());
    }
}

header("Location: index.php");
exit;
