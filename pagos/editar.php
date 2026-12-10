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

$fechaPagoFormateada = !empty($pago['fecha_pago'])
    ? date('Y-m-d\TH:i', strtotime((string)$pago['fecha_pago']))
    : '';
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
               value="<?= htmlspecialchars((string)($pago['id_pago'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">

        <select name="id_orden" required>
            <?php foreach ($ordenes as $orden): ?>
                <option value="<?= (int)$orden['id_orden'] ?>"
                    <?= $orden['id_orden'] == $pago['id_orden'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars(
                        (string)("Orden #" . $orden['id_orden'] .
                        " - Placa: " . $orden['placa'] .
                        " - " . $orden['estado']),
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Fecha del pago:</label>

        <input type="datetime-local" name="fecha_pago"
               value="<?= htmlspecialchars($fechaPagoFormateada, ENT_QUOTES, 'UTF-8') ?>"
               required>

        <input type="number" name="monto"
               value="<?= htmlspecialchars((string)($pago['monto'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
               placeholder="Monto" min="0.01" step="0.01" required>

        <select name="metodo_pago" required>
            <?php
            $metodos = [
                "Efectivo", "Tarjeta", "Transferencia", "Yape", "Plin"
            ];
            foreach ($metodos as $metodo):
            ?>
                <option value="<?= htmlspecialchars($metodo, ENT_QUOTES, 'UTF-8') ?>"
                    <?= ($pago['metodo_pago'] ?? '') === $metodo ? 'selected' : '' ?>>
                    <?= htmlspecialchars($metodo, ENT_QUOTES, 'UTF-8') ?>
                </option>
            <?php endforeach; ?>
        </select>

        <button type="submit">Actualizar pago</button>
    </form>

    <a href="index.php">Volver a pagos</a>
</main>

</body>
</html>
