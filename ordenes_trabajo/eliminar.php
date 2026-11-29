
<?php
require_once "../config/conexion.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

    if (!$id) {
        die("ID de orden no válido.");
    }

    try {
        $sql = "DELETE FROM ordenes_trabajo WHERE id_orden = ?";
        $stmt = $conexion->prepare($sql);
        $stmt->execute([$id]);

        header("Location: index.php");
        exit;

    } catch (PDOException $e) {
        die("No se puede eliminar esta orden porque puede tener pagos relacionados.");
    }
}

header("Location: index.php");
exit;
?>
