<?php
ob_start();
require_once "../config/conexion.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

    if (!$id) {
        die("ID de cliente no válido.");
    }

    $sql = "DELETE FROM clientes WHERE id_cliente = ?";
    $stmt = $conexion->prepare($sql);

    try {
        $stmt->execute([$id]);
        header("Location: index.php");
        exit;
    } catch (PDOException $e) {
        error_log("Error al eliminar cliente: " . $e->getMessage());
        http_response_code(409);
        die("No se puede eliminar este cliente porque tiene vehículos u otros registros relacionados.");
    }
}

header("Location: index.php");
exit;
