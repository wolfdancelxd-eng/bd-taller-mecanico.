<?php
require_once "../config/conexion.php";

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id) {
    die("ID de repuesto no válido.");
}

$sql = "SELECT * FROM repuestos WHERE id_repuestos = ?";
$stmt = $conexion->prepare($sql);
$stmt->execute([$id]);

$repuesto = $stmt->fetch();

if (!$repuesto) {
    die("Repuesto no encontrado.");
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar repuesto</title>
    <link rel="stylesheet" href="../css/estilos.css">
</head>
<body>

<header>
    <h1>Editar repuesto</h1>
    <p>Sistema de Taller Mecánico</p>
</header>

<main>
    <h2>Actualizar datos del repuesto</h2>

    <form action="actualizar.php" method="POST">

        <input type="hidden" name="id"
               value="<?= htmlspecialchars((string)($repuesto['id_repuestos'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">

        <input type="text" name="nombre"
               value="<?= htmlspecialchars((string)($repuesto['nombre'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
               placeholder="Nombre" maxlength="100" required>

        <input type="number" name="precio"
               value="<?= htmlspecialchars((string)($repuesto['precio'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
               placeholder="Precio" min="0.01" step="0.01" required>

        <input type="number" name="stock"
               value="<?= htmlspecialchars((string)($repuesto['stock'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
               placeholder="Stock" min="0" step="1" required>

        <button type="submit">Actualizar repuesto</button>
    </form>

    <a href="index.php">Volver a repuestos</a>
</main>

</body>
</html>
