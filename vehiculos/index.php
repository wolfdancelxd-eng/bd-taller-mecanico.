<?php
require_once "../config/conexion.php";

// Obtener clientes para el formulario
$sqlClientes = "SELECT id_cliente, nombres, apellidos
                FROM clientes ORDER BY nombres";
$clientes = $conexion->query($sqlClientes)->fetchAll();

// Obtener vehículos registrados
$sql = "SELECT v.*, c.nombres, c.apellidos
        FROM vehiculos v
        INNER JOIN clientes c ON v.id_cliente = c.id_cliente
        ORDER BY v.id_vehiculos DESC";

$vehiculos = $conexion->query($sql)->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Vehículos</title>
    <link rel="stylesheet" href="../css/estilos.css">
</head>
<body>

<header>
    <h1>Administración de Vehículos</h1>
    <p>Sistema de Taller Mecánico</p>
</header>

<main>

    <h2>Registrar vehículo</h2>

    <form action="guardar.php" method="POST">

        <select name="id_cliente" required>
            <option value="">Seleccionar cliente</option>

            <?php foreach ($clientes as $cliente): ?>
                <option value="<?= (int)$cliente['id_cliente'] ?>">
                    <?= htmlspecialchars((string)($cliente['nombres'] . " " . $cliente['apellidos']), ENT_QUOTES, 'UTF-8') ?>
                </option>
            <?php endforeach; ?>
        </select>

        <input type="text" name="placa"
               placeholder="Placa" maxlength="10" required>

        <input type="text" name="marca"
               placeholder="Marca" maxlength="50" required>

        <input type="text" name="modelo"
               placeholder="Modelo" maxlength="60" required>

        <input type="number" name="año"
               placeholder="Año" min="1900" max="2100">

        <button type="submit">Guardar vehículo</button>

    </form>

    <h2>Lista de vehículos</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Propietario</th>
            <th>Placa</th>
            <th>Marca</th>
            <th>Modelo</th>
            <th>Año</th>
            <th>Acciones</th>
        </tr>

        <?php foreach ($vehiculos as $vehiculo): ?>
        <tr>
            <td><?= htmlspecialchars((string)($vehiculo['id_vehiculos'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars((string)($vehiculo['nombres'] . " " . $vehiculo['apellidos']), ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars((string)($vehiculo['placa'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars((string)($vehiculo['marca'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars((string)($vehiculo['modelo'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars((string)($vehiculo['año'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>

            <td>
                <a href="editar.php?id=<?= (int)$vehiculo['id_vehiculos'] ?>">
                    Editar
                </a>

                <form action="eliminar.php" method="POST"
                      onsubmit="return confirm('¿Eliminar este vehículo?');">

                    <input type="hidden" name="id"
                           value="<?= (int)$vehiculo['id_vehiculos'] ?>">

                    <button type="submit">Eliminar</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>

    </table>

    <a href="../index.php">Volver al inicio</a>

</main>
</body>
</html>
