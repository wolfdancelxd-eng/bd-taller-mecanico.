
<?php
require_once "../config/conexion.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);
    $id_vehiculos = filter_input(
        INPUT_POST, "id_vehiculos", FILTER_VALIDATE_INT
    );

    $fecha = trim($_POST["fecha"] ?? "");
    $estado = trim($_POST["estado"] ?? "");
    $descripcion = trim($_POST["descripcion"] ?? "");

    if (!$id || !$id_vehiculos || $fecha === "" || $estado === "") {
        die("Completa los campos obligatorios.");
    }

    $fecha = str_replace("T", " ", $fecha);

    $sql = "UPDATE ordenes_trabajo
            SET id_vehiculos = ?, fecha = ?,
                estado = ?, descripcion = ?
            WHERE id_orden = ?";

    try {
        $stmt = $conexion->prepare($sql);

        $stmt->execute([
            $id_vehiculos,
            $fecha,
            $estado,
            $descripcion === "" ? null : $descripcion,
            $id
        ]);

        header("Location: index.php");
        exit;

    } catch (PDOException $e) {
        die("Error al actualizar orden: " . $e->getMessage());
    }
}

header("Location: index.php");
exit;
?>
