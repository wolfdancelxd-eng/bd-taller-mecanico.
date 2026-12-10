<?php
ob_start();
require_once "../config/conexion.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

    $nombres   = trim($_POST["nombres"] ?? "");
    $apellidos = trim($_POST["apellidos"] ?? "");
    $telefono  = trim($_POST["telefono"] ?? "");
    $correo    = trim($_POST["correo"] ?? "");

    if (!$id || $nombres === "" || $apellidos === "") {
        die("Datos incorrectos.");
    }

    $sql = "UPDATE clientes
            SET nombres = ?,
                apellidos = ?,
                telefono = ?,
                correo = ?
            WHERE id_cliente = ?";

    $stmt = $conexion->prepare($sql);

    $stmt->execute([
        $nombres,
        $apellidos,
        $telefono !== "" ? $telefono : null,
        $correo !== "" ? $correo : null,
        $id
    ]);

    header("Location: index.php");
    exit;
}

header("Location: index.php");
exit;
