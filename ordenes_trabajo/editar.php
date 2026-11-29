
<?php
require_once "../config/conexion.php";

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id) {
    die("ID de orden no válido.");
}

$sql = "SELECT * FROM ordenes_trabajo WHERE id_orden = ?";
$stmt = $conexion->prepare($sql);
$stmt->execute([$id]);

$orden = $stmt->fetch();

if (!$orden) {
    die("Orden de trabajo no encontrada.");
}

$sqlVehiculos = "SELECT id_vehiculos, placa, marca, modelo
                 FROM vehiculos ORDER BY placa";
$vehiculos = $conexion->query($sqlVehiculos)->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar orden</title>
    <link rel="stylesheet" href="../css/estilos.css">
</head>
<body>

<header>
    <h1>Editar orden de trabajo</h1>
    <p>Sistema de Taller Mecánico</p>
</header>

<main>
    <h2>Actualizar datos</h2>

    <form action="actualizar.php" method="POST">

        <input type="hidden" name="id"
               value="<?= htmlspecialchars($orden['id_orden']) ?>">

        <select name="id_vehiculos" required>
            <option value="">Seleccionar vehículo</option>

            <?php foreach ($vehiculos as $vehiculo): ?>
                <option value="<?= $vehiculo['id_vehiculos'] ?>"
                    <?= $vehiculo['id_vehiculos'] == $orden['id_vehiculos'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars(
                        $vehiculo['placa'] . " - " .
                        $vehiculo['marca'] . " " .
                        $vehiculo['modelo']
                    ) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Fecha del trabajo:</label>
        <input type="datetime-local" name="fecha"
               value="<?= date('Y-m-d\TH:i', strtotime($orden['fecha'])) ?>"
               required>

        <select name="estado" required>
            <option value="Pendiente"
                <?= $orden['estado'] == 'Pendiente' ? 'selected' : '' ?>>
                Pendiente
            </option>

            <option value="En proceso"
                <?= $orden['estado'] == 'En proceso' ? 'selected' : '' ?>>
                En proceso
            </option>

            <option value="Finalizada"
                <?= $orden['estado'] == 'Finalizada' ? 'selected' : '' ?>>
                Finalizada
            </option>
        </select>

        <textarea name="descripcion"
                  placeholder="Descripción del trabajo"
                  maxlength="250"><?= htmlspecialchars($orden['descripcion'] ?? '') ?></textarea>

        <button type="submit">Actualizar orden</button>
    </form>

    <a href="index.php">Volver a órdenes</a>
</main>

</body>
</html>
