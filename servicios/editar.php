<?php
require_once "../config/conexion.php";

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id) {
    die("ID de servicio no válido.");
}

$sql = "SELECT * FROM servicios WHERE id_servicio = ?";
$stmt = $conexion->prepare($sql);
$stmt->execute([$id]);

$servicio = $stmt->fetch();

if (!$servicio) {
    die("Servicio no encontrado.");
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar servicio</title>
    <link rel="stylesheet" href="../css/estilos.css">
</head>
<body>

<header>
    <h1>Editar servicio</h1>
    <p>Sistema de Taller Mecánico</p>
</header>

<main>
    <h2>Actualizar datos del servicio</h2>

    <form action="actualizar.php" method="POST">

        <input type="hidden" name="id"
               value="<?= htmlspecialchars((string)($servicio['id_servicio'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">

        <input type="text" name="nombre"
               value="<?= htmlspecialchars((string)($servicio['nombre'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
               placeholder="Nombre" maxlength="100" required>

        <textarea name="descripcion"
                  placeholder="Descripción"
                  maxlength="250"><?= htmlspecialchars((string)($servicio['descripcion'] ?? ''), ENT_QUOTES, 'UTF-8') ?></textarea>

        <input type="number" name="precio"
               value="<?= htmlspecialchars((string)($servicio['precio'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
               placeholder="Precio" min="0.01" step="0.01" required>

        <button type="submit">Actualizar servicio</button>
    </form>

    <a href="index.php">Volver a servicios</a>
</main>

</body>
</html>
