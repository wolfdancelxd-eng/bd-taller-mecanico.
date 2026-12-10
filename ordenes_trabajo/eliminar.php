<?php
ob_start();
require_once "../config/conexion.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

    if (!$id) {
        die("ID de orden no válido.");
    }

    try {
        $sql = "DELETE FROM ordenes_trabajo WHERE id_orden = ?";
        $stmt = $conexion->prepare($sql);
        $stmt->execute([$id]);

        header("Location: index.php");
        exit;

    } catch (PDOException $e) {
        error_log("Error al eliminar orden de trabajo: " . $e->getMessage());
        http_response_code(409);
        die("No se puede eliminar esta orden porque puede tener pagos o detalles relacionados.");
    }
}

header("Location: index.php");
exit;
