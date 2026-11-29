
<?php
require_once "../config/conexion.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $id_cliente = filter_input(
        INPUT_POST, "id_cliente", FILTER_VALIDATE_INT
    );

    $placa = strtoupper(trim($_POST["placa"] ?? ""));
    $marca = trim($_POST["marca"] ?? "");
    $modelo = trim($_POST["modelo"] ?? "");
    $año = trim($_POST["año"] ?? "");

    if (!$id_cliente || $placa === "" ||
        $marca === "" || $modelo === "") {
        die("Completa los campos obligatorios.");
    }

    $año = $año === "" ? null : (int)$año;

    $sql = "INSERT INTO vehiculos
            (id_cliente, placa, marca, modelo, año)
            VALUES (?, ?, ?, ?, ?)";

    try {
        $stmt = $conexion->prepare($sql);
        $stmt->execute([
            $id_cliente, $placa, $marca, $modelo, $año
        ]);

        header("Location: index.php");
        exit;

    } catch (PDOException $e) {
    die("ERROR DE BASE DE DATOS: " . $e->getMessage());
}
}

header("Location: index.php");
exit;
?>
