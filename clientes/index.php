
<?php
require_once "../config/conexion.php";

$sql = "SELECT * FROM clientes ORDER BY id_cliente DESC";
$stmt = $conexion->query($sql);
$clientes = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Clientes</title>
    <link rel="stylesheet" href="../css/estilos.css">
</head>
<body>

<header>
    <h1>Administración de Clientes</h1>
    <p>Sistema de Taller Mecánico</p>
</header>

<main>
    <h2>Registrar cliente</h2>

    <form action="guardar.php" method="POST">
        <input type="text" name="nombres"
               placeholder="Nombres" required>

        <input type="text" name="apellidos"
               placeholder="Apellidos" required>

        <input type="text" name="telefono"
               placeholder="Teléfono">

        <input type="email" name="correo"
               placeholder="Correo electrónico">

        <button type="submit">Guardar cliente</button>
    </form>

    <h2>Lista de clientes</h2>

    <table border="1" cellpadding="10">
        <tr>
            <th>ID</th>
            <th>Nombres</th>
            <th>Apellidos</th>
            <th>Teléfono</th>
            <th>Correo</th>
        </tr>

        <?php foreach ($clientes as $cliente): ?>
        <tr>
            <td><?= htmlspecialchars($cliente['id_cliente']) ?></td>
            <td><?= htmlspecialchars($cliente['nombres']) ?></td>
            <td><?= htmlspecialchars($cliente['apellidos']) ?></td>
            <td><?= htmlspecialchars($cliente['telefono'] ?? '') ?></td>
            <td><?= htmlspecialchars($cliente['correo'] ?? '') ?></td>
             <td><?= htmlspecialchars($cliente['acciones'] ?? '') ?></td>
             <td>
    <a href="editar.php?id=<?= $cliente['id_cliente'] ?>">
        Editar
    </a>

    <form action="eliminar.php" method="POST"
          style="display:inline;"
          onsubmit="return confirm('¿Estas seguro de eliminar este cliente?');">

        <input type="hidden" name="id"
               value="<?= $cliente['id_cliente'] ?>">

        <button type="submit">Eliminar</button>
    </form>
</td>
        </tr>
        <?php endforeach; ?>
    </table>

    <p><a href="../index.php">Volver al inicio</a></p>
</main>

</body>
</html>
