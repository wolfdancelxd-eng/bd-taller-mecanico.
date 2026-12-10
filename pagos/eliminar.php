<?php
ob_start();
require_once "../config/conexion.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

    if (!$id) {
        die("ID de pago no válido.");
    }

    try {
        $sql = "DELETE FROM pagos WHERE id_pago = ?";
        $stmt = $conexion->prepare($sql);
        $stmt->execute([$id]);

        header("Location: index.php");
        exit;

    } catch (PDOException $e) {
        error_log("Error al eliminar pago: " . $e->getMessage());
        http_response_code(409);
        die("No se pudo eliminar el pago: " . $e->getMessage());
    }
}

header("Location: index.php");
exit;
