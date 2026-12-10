<?php
ob_start();
require_once "../config/conexion.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

    if (!$id) {
        die("ID de servicio no válido.");
    }

    try {
        $sql = "DELETE FROM servicios WHERE id_servicio = ?";
        $stmt = $conexion->prepare($sql);
        $stmt->execute([$id]);

        header("Location: index.php");
        exit;

    } catch (PDOException $e) {
        error_log("Error al eliminar servicio: " . $e->getMessage());
        http_response_code(409);
        die("No se puede eliminar este servicio porque puede tener registros relacionados.");
    }
}

header("Location: index.php");
exit;
