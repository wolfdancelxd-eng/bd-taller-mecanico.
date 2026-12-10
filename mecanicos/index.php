<?php
require_once "../config/conexion.php";

// Obtener mecánicos registrados
$sql = "SELECT * FROM mecanicos ORDER BY id_mecanico DESC";
$mecanicos = $conexion->query($sql)->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Administración de Mecánicos</title>
    <link rel="stylesheet" href="../css/estilos.css">
</head>
<body>

<header>
    <h1>Administración de Mecánicos</h1>
    <p>Sistema de Taller Mecánico</p>
</header>

<main>
    <h2>Registrar mecánico</h2>

    <form action="guardar.php" method="POST">
        <input type="text" name="nombre"
               placeholder="Nombre" maxlength="100" required>

        <input type="text" name="apellido"
               placeholder="Apellido" maxlength="100" required>

        <input type="text" name="telefono"
               placeholder="Teléfono" maxlength="15">

        <input type="text" name="especialidad"
               placeholder="Especialidad" maxlength="100">

        <button type="submit">Guardar mecánico</button>
    </form>

    <h2>Lista de mecánicos</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Apellido</th>
            <th>Teléfono</th>
            <th>Especialidad</th>
            <th>Acciones</th>
        </tr>

        <?php foreach ($mecanicos as $mecanico): ?>
        <tr>
            <td><?= htmlspecialchars((string)($mecanico['id_mecanico'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars((string)($mecanico['nombre'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars((string)($mecanico['apellido'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars((string)($mecanico['telefono'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars((string)($mecanico['especialidad'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
            <td>
                <a href="editar.php?id=<?= (int)$mecanico['id_mecanico'] ?>">Editar</a>

                <form action="eliminar.php" method="POST"
                      onsubmit="return confirm('¿Eliminar este mecánico?');">
                    <input type="hidden" name="id"
                           value="<?= (int)$mecanico['id_mecanico'] ?>">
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
