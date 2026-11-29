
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
               value="<?= htmlspecialchars($vehiculo['id_vehiculos']) ?>">

        <select name="id_cliente" required>
            <option value="">Seleccionar cliente</option>
            <?php foreach ($clientes as $cliente): ?>
                <option value="<?= $cliente['id_cliente'] ?>"
                    <?= $cliente['id_cliente'] == $vehiculo['id_cliente'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($cliente['nombres'] . " " . $cliente['apellidos']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <input type="text" name="placa"
               value="<?= htmlspecialchars($vehiculo['placa']) ?>"
               placeholder="Placa" maxlength="10" required>

        <input type="text" name="marca"
               value="<?= htmlspecialchars($vehiculo['marca']) ?>"
               placeholder="Marca" maxlength="50" required>

        <input type="text" name="modelo"
               value="<?= htmlspecialchars($vehiculo['modelo']) ?>"
               placeholder="Modelo" maxlength="60" required>

        <input type="number" name="año"
               value="<?= htmlspecialchars($vehiculo['año'] ?? '') ?>"
               placeholder="Año" min="1900" max="2100">

        <button type="submit">Actualizar vehículo</button>
    </form>

    <a href="index.php">Volver a vehículos</a>
</main>

</body>
</html>
