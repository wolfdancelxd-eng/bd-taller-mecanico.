
<?php
require_once "../config/conexion.php";

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id) {
    die("ID de pago no válido.");
}

$sql = "SELECT * FROM pagos WHERE id_pago = ?";
$stmt = $conexion->prepare($sql);
$stmt->execute([$id]);

$pago = $stmt->fetch();

if (!$pago) {
    die("Pago no encontrado.");
}

$sqlOrdenes = "SELECT o.id_orden, o.estado, v.placa
               FROM ordenes_trabajo o
               INNER JOIN vehiculos v
               ON o.id_vehiculos = v.id_vehiculos
               ORDER BY o.id_orden DESC";

$ordenes = $conexion->query($sqlOrdenes)->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar pago</title>
    <link rel="stylesheet" href="../css/estilos.css">
</head>
<body>

<header>
    <h1>Editar pago</h1>
    <p>Sistema de Taller Mecánico</p>
</header>

<main>
    <h2>Actualizar datos del pago</h2>

    <form action="actualizar.php" method="POST">

        <input type="hidden" name="id"
               value="<?= htmlspecialchars($pago['id_pago']) ?>">

        <select name="id_orden" required>
            <?php foreach ($ordenes as $orden): ?>
                <option value="<?= $orden['id_orden'] ?>"
                    <?= $orden['id_orden'] == $pago['id_orden'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars(
                        "Orden #" . $orden['id_orden'] .
                        " - Placa: " . $orden['placa'] .
                        " - " . $orden['estado']
                    ) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Fecha del pago:</label>

        <input type="datetime-local" name="fecha_pago"
               value="<?= date('Y-m-d\TH:i', strtotime($pago['fecha_pago'])) ?>"
               required>

        <input type="number" name="monto"
               value="<?= htmlspecialchars($pago['monto']) ?>"
               placeholder="Monto" min="0.01" step="0.01" required>

        <select name="metodo_pago" required>
            <?php
            $metodos = [
                "Efectivo", "Tarjeta", "Transferencia", "Yape", "Plin"
            ];
            foreach ($metodos as $metodo):
            ?>
                <option value="<?= $metodo ?>"
                    <?= $pago['metodo_pago'] === $metodo ? 'selected' : '' ?>>
                    <?= $metodo ?>
                </option>
            <?php endforeach; ?>
        </select>

        <button type="submit">Actualizar pago</button>
    </form>

    <a href="index.php">Volver a pagos</a>
</main>

</body>
</html>
