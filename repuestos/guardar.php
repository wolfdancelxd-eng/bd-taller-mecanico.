<?php
ob_start();
require_once "../config/conexion.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nombre = trim($_POST["nombre"] ?? "");
    $precio = filter_input(INPUT_POST, "precio", FILTER_VALIDATE_FLOAT);
    $stock  = filter_input(INPUT_POST, "stock", FILTER_VALIDATE_INT);

    if (
        $nombre === "" ||
        $precio === false || $precio === null || $precio <= 0 ||
        $stock === false || $stock === null || $stock < 0
    ) {
        die("Verifica los datos ingresados.");
    }

    $sql = "INSERT INTO repuestos (nombre, precio, stock)
            VALUES (?, ?, ?)";

    try {
        $stmt = $conexion->prepare($sql);
        $stmt->execute([$nombre, $precio, $stock]);

        header("Location: index.php");
        exit;

    } catch (PDOException $e) {
        error_log("Error al registrar repuesto: " . $e->getMessage());
        die("Error al registrar repuesto: " . $e->getMessage());
    }
}

header("Location: index.php");
exit;
