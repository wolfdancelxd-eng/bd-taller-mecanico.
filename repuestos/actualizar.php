<?php
ob_start();
require_once "../config/conexion.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $id     = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);
    $nombre = trim($_POST["nombre"] ?? "");
    $precio = filter_input(INPUT_POST, "precio", FILTER_VALIDATE_FLOAT);
    $stock  = filter_input(INPUT_POST, "stock", FILTER_VALIDATE_INT);

    if (
        !$id ||
        $nombre === "" ||
        $precio === false || $precio === null || $precio <= 0 ||
        $stock === false || $stock === null || $stock < 0
    ) {
        die("Verifica los datos ingresados.");
    }

    $sql = "UPDATE repuestos
            SET nombre = ?, precio = ?, stock = ?
            WHERE id_repuestos = ?";

    try {
        $stmt = $conexion->prepare($sql);
        $stmt->execute([$nombre, $precio, $stock, $id]);

        header("Location: index.php");
        exit;

    } catch (PDOException $e) {
        error_log("Error al actualizar repuesto: " . $e->getMessage());
        die("Error al actualizar repuesto: " . $e->getMessage());
    }
}

header("Location: index.php");
exit;
