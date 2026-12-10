<?php
ob_start();
require_once "../config/conexion.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id         = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);
    $id_cliente = filter_input(INPUT_POST, "id_cliente", FILTER_VALIDATE_INT);
    $placa      = strtoupper(trim($_POST["placa"] ?? ""));
    $marca      = trim($_POST["marca"] ?? "");
    $modelo     = trim($_POST["modelo"] ?? "");
    $anio_raw   = trim($_POST["año"] ?? "");

    if (!$id || !$id_cliente || $placa === "" || $marca === "" || $modelo === "") {
        die("Completa todos los campos obligatorios.");
    }

    $anio = $anio_raw === "" ? null : (int)$anio_raw;

    $sql = "UPDATE vehiculos
            SET id_cliente = ?, placa = ?, marca = ?,
                modelo = ?, `año` = ?
            WHERE id_vehiculos = ?";

    try {
        $stmt = $conexion->prepare($sql);
        $stmt->execute([
            $id_cliente, $placa, $marca, $modelo, $anio, $id
        ]);

        header("Location: index.php");
        exit;
    } catch (PDOException $e) {
        error_log("Error al actualizar vehículo: " . $e->getMessage());
        if (isset($e->errorInfo[1]) && $e->errorInfo[1] == 1062) {
            die("Error: Ya existe otro vehículo registrado con esa placa.");
        }
        die("Error al actualizar vehículo: " . $e->getMessage());
    }
}

header("Location: index.php");
exit;
