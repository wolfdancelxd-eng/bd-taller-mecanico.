<?php
require_once "../config/conexion.php";

// Obtener repuestos registrados
$sql = "SELECT * FROM repuestos ORDER BY id_repuestos DESC";
$repuestos = $conexion->query($sql)->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Administración de Repuestos</title>
    <link rel="stylesheet" href="../css/estilos.css">
</head>
<body>

<header>
    <h1>Administración de Repuestos</h1>
    <p>Sistema de Taller Mecánico</p>
</header>

<main>

    <h2>Registrar repuesto</h2>

    <form action="guardar.php" method="POST">

        <input type="text" name="nombre"
               placeholder="Nombre del repuesto"
               maxlength="100" required>

        <input type="number" name="precio"
               placeholder="Precio"
               min="0.01" step="0.01" required>

        <input type="number" name="stock"
               placeholder="Cantidad en stock"
               min="0" step="1" required>

        <button type="submit">Guardar repuesto</button>

    </form>

    <h2>Lista de repuestos</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Precio</th>
            <th>Stock</th>
            <th>Acciones</th>
        </tr>

        <?php foreach ($repuestos as $repuesto): ?>
        <tr>
            <td><?= htmlspecialchars((string)($repuesto['id_repuestos'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>

            <td><?= htmlspecialchars((string)($repuesto['nombre'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>

            <td>S/ <?= number_format((float)($repuesto['precio'] ?? 0), 2) ?></td>

            <td><?= htmlspecialchars((string)($repuesto['stock'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>

            <td>
                <a href="editar.php?id=<?= (int)$repuesto['id_repuestos'] ?>">
                    Editar
                </a>

                <form action="eliminar.php" method="POST"
                      onsubmit="return confirm('¿Eliminar este repuesto?');">

                    <input type="hidden" name="id"
                           value="<?= (int)$repuesto['id_repuestos'] ?>">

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
