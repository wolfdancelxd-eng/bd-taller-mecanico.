<?php
require_once "../config/conexion.php";

// Obtener vehículos para el formulario
$sqlVehiculos = "SELECT id_vehiculos, placa, marca, modelo
                 FROM vehiculos ORDER BY placa";
$vehiculos = $conexion->query($sqlVehiculos)->fetchAll();

// Obtener órdenes de trabajo
$sql = "SELECT o.*, v.placa, v.marca, v.modelo
        FROM ordenes_trabajo o
        INNER JOIN vehiculos v
        ON o.id_vehiculos = v.id_vehiculos
        ORDER BY o.id_orden DESC";

$ordenes = $conexion->query($sql)->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Órdenes de trabajo</title>
    <link rel="stylesheet" href="../css/estilos.css">
</head>
<body>

<header>
    <h1>Administración de Órdenes de Trabajo</h1>
    <p>Sistema de Taller Mecánico</p>
</header>

<main>

    <h2>Registrar orden de trabajo</h2>

    <form action="guardar.php" method="POST">

        <select name="id_vehiculos" required>
            <option value="">Seleccionar vehículo</option>

            <?php foreach ($vehiculos as $vehiculo): ?>
                <option value="<?= (int)$vehiculo['id_vehiculos'] ?>">
                    <?= htmlspecialchars(
                        (string)($vehiculo['placa'] . " - " .
                        $vehiculo['marca'] . " " .
                        $vehiculo['modelo']),
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Fecha del trabajo:</label>
        <input type="datetime-local" name="fecha" required>

        <select name="estado" required>
            <option value="">Seleccionar estado</option>
            <option value="Pendiente">Pendiente</option>
            <option value="En proceso">En proceso</option>
            <option value="Finalizada">Finalizada</option>
        </select>

        <textarea name="descripcion"
                  placeholder="Descripción del trabajo"
                  maxlength="250"></textarea>

        <button type="submit">Guardar orden</button>

    </form>

    <h2>Lista de órdenes de trabajo</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Vehículo</th>
            <th>Fecha</th>
            <th>Estado</th>
            <th>Descripción</th>
            <th>Acciones</th>
        </tr>

        <?php foreach ($ordenes as $orden): ?>
        <tr>
            <td><?= htmlspecialchars((string)($orden['id_orden'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>

            <td>
                <?= htmlspecialchars(
                    (string)($orden['placa'] . " - " .
                    $orden['marca'] . " " .
                    $orden['modelo']),
                    ENT_QUOTES,
                    'UTF-8'
                ) ?>
            </td>

            <td><?= htmlspecialchars((string)($orden['fecha'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>

            <td><?= htmlspecialchars((string)($orden['estado'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>

            <td><?= htmlspecialchars((string)($orden['descripcion'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>

            <td>
                <a href="editar.php?id=<?= (int)$orden['id_orden'] ?>">
                    Editar
                </a>

                <form action="eliminar.php" method="POST"
                      onsubmit="return confirm('¿Eliminar esta orden?');">

                    <input type="hidden" name="id"
                           value="<?= (int)$orden['id_orden'] ?>">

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
