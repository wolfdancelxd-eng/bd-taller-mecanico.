
<?php
require_once "../config/conexion.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

    if (!$id) {
        die("ID de repuesto no válido.");
    }

    try {
        $sql = "DELETE FROM repuestos WHERE id_repuestos = ?";
        $stmt = $conexion->prepare($sql);
        $stmt->execute([$id]);

        header("Location: index.php");
        exit;

    } catch (PDOException $e) {
        die("No se puede eliminar el repuesto porque puede tener registros relacionados.");
    }
}

header("Location: index.php");
exit;
?>
