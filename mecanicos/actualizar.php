<?php
ob_start();
require_once "../config/conexion.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $id           = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);
    $nombre       = trim($_POST["nombre"] ?? "");
    $apellido     = trim($_POST["apellido"] ?? "");
    $telefono     = trim($_POST["telefono"] ?? "");
    $especialidad = trim($_POST["especialidad"] ?? "");

    if (!$id || $nombre === "" || $apellido === "") {
        die("Completa los campos obligatorios.");
    }

    $sql = "UPDATE mecanicos
            SET nombre = ?, apellido = ?,
                telefono = ?, especialidad = ?
            WHERE id_mecanico = ?";

    try {
        $stmt = $conexion->prepare($sql);
        $stmt->execute([
            $nombre,
            $apellido,
            $telefono === "" ? null : $telefono,
            $especialidad === "" ? null : $especialidad,
            $id
        ]);

        header("Location: index.php");
        exit;

    } catch (PDOException $e) {
        error_log("Error al actualizar mecánico: " . $e->getMessage());
        die("Error al actualizar mecánico: " . $e->getMessage());
    }
}

header("Location: index.php");
exit;
