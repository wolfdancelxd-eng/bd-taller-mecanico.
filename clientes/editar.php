
<?php
require_once "../config/conexion.php";

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id) {
    die("ID de cliente no valido.");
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
               value="<?= htmlspecialchars($cliente['id_cliente']) ?>">

        <input type="text" name="nombres"
               value="<?= htmlspecialchars($cliente['nombres']) ?>"
               placeholder="Nombres" required>

        <input type="text" name="apellidos"
               value="<?= htmlspecialchars($cliente['apellidos']) ?>"
               placeholder="Apellidos" required>

        <input type="text" name="telefono"
               value="<?= htmlspecialchars($cliente['telefono'] ?? '') ?>"
               placeholder="Teléfono">

        <input type="email" name="correo"
               value="<?= htmlspecialchars($cliente['correo'] ?? '') ?>"
               placeholder="Correo">

        <button type="submit">Actualizar cliente</button>

    </form>

    <p><a href="index.php">Volver a clientes</a></p>
</main>

</body>
</html>
