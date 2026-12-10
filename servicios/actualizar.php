<?php
ob_start();
require_once "../config/conexion.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $id          = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);
    $nombre      = trim($_POST["nombre"] ?? "");
    $descripcion = trim($_POST["descripcion"] ?? "");
    $precio      = filter_input(INPUT_POST, "precio", FILTER_VALIDATE_FLOAT);

    if (
        !$id ||
        $nombre === "" ||
        $precio === false ||
        $precio === null ||
        $precio <= 0
    ) {
        die("Verifica los datos ingresados.");
    }

    $sql = "UPDATE servicios
            SET nombre = ?, descripcion = ?, precio = ?
            WHERE id_servicio = ?";

    try {
        $stmt = $conexion->prepare($sql);

        $stmt->execute([
            $nombre,
            $descripcion === "" ? null : $descripcion,
            $precio,
            $id
        ]);

        header("Location: index.php");
        exit;

    } catch (PDOException $e) {
        error_log("Error al actualizar servicio: " . $e->getMessage());
        die("Error al actualizar servicio: " . $e->getMessage());
    }
}

header("Location: index.php");
exit;
