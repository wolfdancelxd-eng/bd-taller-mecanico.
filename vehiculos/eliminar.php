
<?php
require_once "../config/conexion.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

    if (!$id) {
        die("ID de vehículo no válido.");
    }

    try {
        $sql = "DELETE FROM vehiculos WHERE id_vehiculos = ?";
        $stmt = $conexion->prepare($sql);
        $stmt->execute([$id]);

        header("Location: index.php");
        exit;
    } catch (PDOException $e) {
        die("No se puede eliminar este vehículo. Puede estar relacionado con una orden de trabajo.");
    }
}

header("Location: index.php");
exit;
?>
