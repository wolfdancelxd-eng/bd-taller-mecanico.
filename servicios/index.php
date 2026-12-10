<?php
require_once "../config/conexion.php";

$sql = "SELECT * FROM servicios ORDER BY id_servicio DESC";
$servicios = $conexion->query($sql)->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Administración de Servicios</title>
    <link rel="stylesheet" href="../css/estilos.css">
</head>
<body>

<header>
    <h1>Administración de Servicios</h1>
    <p>Sistema de Taller Mecánico</p>
</header>

<main>

    <h2>Registrar servicio</h2>

    <form action="guardar.php" method="POST">

        <input type="text" name="nombre"
               placeholder="Nombre del servicio"
               maxlength="100" required>

        <textarea name="descripcion"
                  placeholder="Descripción del servicio"
                  maxlength="250"></textarea>

        <input type="number" name="precio"
               placeholder="Precio del servicio"
               min="0.01" step="0.01" required>

        <button type="submit">Guardar servicio</button>

    </form>

    <h2>Lista de servicios</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Descripción</th>
            <th>Precio</th>
            <th>Acciones</th>
        </tr>

        <?php foreach ($servicios as $servicio): ?>
        <tr>
            <td><?= htmlspecialchars((string)($servicio['id_servicio'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars((string)($servicio['nombre'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars((string)($servicio['descripcion'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
            <td>S/ <?= number_format((float)($servicio['precio'] ?? 0), 2) ?></td>

            <td>
                <a href="editar.php?id=<?= (int)$servicio['id_servicio'] ?>">
                    Editar
                </a>

                <form action="eliminar.php" method="POST"
                      onsubmit="return confirm('¿Eliminar este servicio?');">

                    <input type="hidden" name="id"
                           value="<?= (int)$servicio['id_servicio'] ?>">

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
