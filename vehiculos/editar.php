
<?php
require_once "../config/conexion.php";

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id) {
    die("ID de vehículo no válido.");
}

$sql = "SELECT * FROM vehiculos WHERE id_vehiculos = ?";
$stmt = $conexion->prepare($sql);
$stmt->execute([$id]);
$vehiculo = $stmt->fetch();

if (!$vehiculo) {
    die("Vehículo no encontrado.");
}

$sqlClientes = "SELECT id_cliente, nombres, apellidos
                FROM clientes ORDER BY nombres";
$clientes = $conexion->query($sqlClientes)->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar vehículo</title>
    <link rel="stylesheet" href="../css/estilos.css">
</head>
<body>

<header>
    <h1>Editar vehículo</h1>
    <p>Sistema de Taller Mecánico</p>
</header>

<main>
    <h2>Actualizar datos del vehículo</h2>

    <form action="actualizar.php" method="POST">
        <input type="hidden" name="id"
               value="<?= htmlspecialchars((string)($vehiculo['id_vehiculos'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">

        <select name="id_cliente" required>
            <option value="">Seleccionar cliente</option>
            <?php foreach ($clientes as $cliente): ?>
                <option value="<?= (int)$cliente['id_cliente'] ?>"
                    <?= $cliente['id_cliente'] == $vehiculo['id_cliente'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars((string)($cliente['nombres'] . " " . $cliente['apellidos']), ENT_QUOTES, 'UTF-8') ?>
                </option>
            <?php endforeach; ?>
        </select>

        <input type="text" name="placa"
               value="<?= htmlspecialchars((string)($vehiculo['placa'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
               placeholder="Placa" maxlength="10" required>

        <input type="text" name="marca"
               value="<?= htmlspecialchars((string)($vehiculo['marca'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
               placeholder="Marca" maxlength="50" required>

        <input type="text" name="modelo"
               value="<?= htmlspecialchars((string)($vehiculo['modelo'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
               placeholder="Modelo" maxlength="60" required>

        <input type="number" name="año"
               value="<?= htmlspecialchars((string)($vehiculo['año'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
               placeholder="Año" min="1900" max="2100">

        <button type="submit">Actualizar vehículo</button>
    </form>

    <a href="index.php">Volver a vehículos</a>
</main>

</body>
</html>
