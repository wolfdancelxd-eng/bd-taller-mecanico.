<?php
ob_start();
require_once "../config/conexion.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $id_cliente = filter_input(INPUT_POST, "id_cliente", FILTER_VALIDATE_INT);
    $placa      = strtoupper(trim($_POST["placa"] ?? ""));
    $marca      = trim($_POST["marca"] ?? "");
    $modelo     = trim($_POST["modelo"] ?? "");
    $anio_raw   = trim($_POST["año"] ?? "");

    if (!$id_cliente || $placa === "" || $marca === "" || $modelo === "") {
        die("Completa los campos obligatorios.");
    }

    $anio = $anio_raw === "" ? null : (int)$anio_raw;

    $sql = "INSERT INTO vehiculos
            (id_cliente, placa, marca, modelo, `año`)
            VALUES (?, ?, ?, ?, ?)";

    try {
        $stmt = $conexion->prepare($sql);
        $stmt->execute([
            $id_cliente, $placa, $marca, $modelo, $anio
        ]);

        header("Location: index.php");
        exit;

    } catch (PDOException $e) {
        error_log("Error al guardar vehículo: " . $e->getMessage());
        if (isset($e->errorInfo[1]) && $e->errorInfo[1] == 1062) {
            die("Error: Ya existe un vehículo registrado con esa placa.");
        }
        die("Error al guardar vehículo: " . $e->getMessage());
    }
}

header("Location: index.php");
exit;
