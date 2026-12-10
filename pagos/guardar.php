<?php
ob_start();
require_once "../config/conexion.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $id_orden    = filter_input(INPUT_POST, "id_orden", FILTER_VALIDATE_INT);
    $fecha_pago  = trim($_POST["fecha_pago"] ?? "");
    $monto       = filter_input(INPUT_POST, "monto", FILTER_VALIDATE_FLOAT);
    $metodo_pago = trim($_POST["metodo_pago"] ?? "");

    if (
        !$id_orden ||
        $fecha_pago === "" ||
        $monto === false ||
        $monto === null ||
        $monto <= 0 ||
        $metodo_pago === ""
    ) {
        die("Verifica los datos ingresados.");
    }

    $fecha_pago = str_replace("T", " ", $fecha_pago);

    $sql = "INSERT INTO pagos
            (id_orden, fecha_pago, monto, metodo_pago)
            VALUES (?, ?, ?, ?)";

    try {
        $stmt = $conexion->prepare($sql);

        $stmt->execute([
            $id_orden,
            $fecha_pago,
            $monto,
            $metodo_pago
        ]);

        header("Location: index.php");
        exit;

    } catch (PDOException $e) {
        error_log("Error al registrar el pago: " . $e->getMessage());
        die("Error al registrar el pago: " . $e->getMessage());
    }
}

header("Location: index.php");
exit;
