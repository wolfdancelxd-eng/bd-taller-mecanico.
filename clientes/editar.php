<?php
require_once "../config/conexion.php";

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id) {
    die("ID de cliente no válido.");
}

$sql = "SELECT * FROM clientes WHERE id_cliente = ?";
$stmt = $conexion->prepare($sql);
$stmt->execute([$id]);

$cliente = $stmt->fetch();

if (!$cliente) {
    die("Cliente no encontrado.");
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar cliente</title>
    <link rel="stylesheet" href="../css/estilos.css">
</head>
<body>

<header>
    <h1>Editar cliente</h1>
</header>

<main>
    <form action="actualizar.php" method="POST">

        <input type="hidden" name="id"
               value="<?= htmlspecialchars((string)($cliente['id_cliente'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">

        <input type="text" name="nombres"
               value="<?= htmlspecialchars((string)($cliente['nombres'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
               placeholder="Nombres" required>

        <input type="text" name="apellidos"
               value="<?= htmlspecialchars((string)($cliente['apellidos'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
               placeholder="Apellidos" required>

        <input type="text" name="telefono"
               value="<?= htmlspecialchars((string)($cliente['telefono'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
               placeholder="Teléfono">

        <input type="email" name="correo"
               value="<?= htmlspecialchars((string)($cliente['correo'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
               placeholder="Correo">

        <button type="submit">Actualizar cliente</button>

    </form>

    <p><a href="index.php">Volver a clientes</a></p>
</main>

</body>
</html>
