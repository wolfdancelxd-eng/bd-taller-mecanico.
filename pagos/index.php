
<?php
require_once "../config/conexion.php";

// Obtener órdenes de trabajo
$sqlOrdenes = "SELECT o.id_orden, o.estado, v.placa
               FROM ordenes_trabajo o
               INNER JOIN vehiculos v
               ON o.id_vehiculos = v.id_vehiculos
               ORDER BY o.id_orden DESC";

$ordenes = $conexion->query($sqlOrdenes)->fetchAll();

// Obtener pagos registrados
$sql = "SELECT p.*, o.estado, v.placa
        FROM pagos p
        INNER JOIN ordenes_trabajo o ON p.id_orden = o.id_orden
        INNER JOIN vehiculos v ON o.id_vehiculos = v.id_vehiculos
        ORDER BY p.id_pago DESC";

$pagos = $conexion->query($sql)->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Administración de Pagos</title>
    <link rel="stylesheet" href="../css/estilos.css">
</head>
<body>

<header>
    <h1>Administración de Pagos</h1>
    <p>Sistema de Taller Mecánico</p>
</header>

<main>

    <h2>Registrar pago</h2>

    <form action="guardar.php" method="POST">

        <select name="id_orden" required>
            <option value="">Seleccionar orden de trabajo</option>

            <?php foreach ($ordenes as $orden): ?>
                <option value="<?= $orden['id_orden'] ?>">
                    <?= htmlspecialchars(
                        "Orden #" . $orden['id_orden'] .
                        " - Placa: " . $orden['placa'] .
                        " - " . $orden['estado']
                    ) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Fecha del pago:</label>
        <input type="datetime-local" name="fecha_pago" required>

        <input type="number" name="monto"
               placeholder="Monto del pago"
               min="0.01" step="0.01" required>

        <select name="metodo_pago" required>
            <option value="">Seleccionar método de pago</option>
            <option value="Efectivo">Efectivo</option>
            <option value="Tarjeta">Tarjeta</option>
            <option value="Transferencia">Transferencia</option>
            <option value="Yape">Yape</option>
            <option value="Plin">Plin</option>
        </select>

        <button type="submit">Guardar pago</button>

    </form>

    <h2>Lista de pagos</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Orden</th>
            <th>Vehículo</th>
            <th>Fecha</th>
            <th>Monto</th>
            <th>Método de pago</th>
            <th>Acciones</th>
        </tr>

        <?php foreach ($pagos as $pago): ?>
        <tr>
            <td><?= htmlspecialchars($pago['id_pago']) ?></td>
            <td><?= htmlspecialchars($pago['id_orden']) ?></td>
            <td><?= htmlspecialchars($pago['placa']) ?></td>
            <td><?= htmlspecialchars($pago['fecha_pago']) ?></td>
            <td>S/ <?= number_format((float)$pago['monto'], 2) ?></td>
            <td><?= htmlspecialchars($pago['metodo_pago']) ?></td>

            <td>
                <a href="editar.php?id=<?= $pago['id_pago'] ?>">
                    Editar
                </a>

                <form action="eliminar.php" method="POST"
                      onsubmit="return confirm('¿Eliminar este pago?');">

                    <input type="hidden" name="id"
                           value="<?= $pago['id_pago'] ?>">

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
