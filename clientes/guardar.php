<?php
ob_start();
require_once "../config/conexion.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nombres   = trim($_POST["nombres"] ?? "");
    $apellidos = trim($_POST["apellidos"] ?? "");
    $telefono  = trim($_POST["telefono"] ?? "");
    $correo    = trim($_POST["correo"] ?? "");

    if ($nombres === "" || $apellidos === "") {
        die("Debes ingresar nombres y apellidos.");
    }

    $sql = "INSERT INTO clientes
            (nombres, apellidos, telefono, correo)
            VALUES (?, ?, ?, ?)";

    $stmt = $conexion->prepare($sql);

    $stmt->execute([
        $nombres,
        $apellidos,
        $telefono !== "" ? $telefono : null,
        $correo !== "" ? $correo : null
    ]);

    header("Location: index.php");
    exit;
}

header("Location: index.php");
exit;
