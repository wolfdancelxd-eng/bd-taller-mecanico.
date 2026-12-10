<?php
ob_start();
require_once "../config/conexion.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

    if (!$id) {
        die("ID de mecánico no válido.");
    }

    try {
        $sql = "DELETE FROM mecanicos WHERE id_mecanico = ?";
        $stmt = $conexion->prepare($sql);
        $stmt->execute([$id]);

        header("Location: index.php");
        exit;

    } catch (PDOException $e) {
        error_log("Error al eliminar mecánico: " . $e->getMessage());
        http_response_code(409);
        die("No se puede eliminar el mecánico. Puede tener registros relacionados.");
    }
}

header("Location: index.php");
exit;
