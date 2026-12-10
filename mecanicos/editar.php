
<?php
require_once "../config/conexion.php";

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id) {
    die("ID de mecánico no válido.");<?php
require_once "../config/conexion.php";

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id) {
    die("ID de mecánico no válido.");
}

$sql = "SELECT * FROM mecanicos WHERE id_mecanico = ?";
$stmt = $conexion->prepare($sql);
$stmt->execute([$id]);

$mecanico = $stmt->fetch();

if (!$mecanico) {
    die("Mecánico no encontrado.");
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar mecánico</title>
    <link rel="stylesheet" href="../css/estilos.css">
</head>
<body>

<header>
    <h1>Editar mecánico</h1>
    <p>Sistema de Taller Mecánico</p>
</header>

<main>
    <h2>Actualizar datos</h2>

    <form action="actualizar.php" method="POST">

        <input type="hidden" name="id"
               value="<?= htmlspecialchars((string)($mecanico['id_mecanico'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">

        <input type="text" name="nombre"
               value="<?= htmlspecialchars((string)($mecanico['nombre'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
               placeholder="Nombre" maxlength="100" required>

        <input type="text" name="apellido"
               value="<?= htmlspecialchars((string)($mecanico['apellido'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
               placeholder="Apellido" maxlength="100" required>

        <input type="text" name="telefono"
               value="<?= htmlspecialchars((string)($mecanico['telefono'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
               placeholder="Teléfono" maxlength="15">

        <input type="text" name="especialidad"
               value="<?= htmlspecialchars((string)($mecanico['especialidad'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
               placeholder="Especialidad" maxlength="100">

        <button type="submit">Actualizar mecánico</button>
    </form>

    <a href="index.php">Volver a mecánicos</a>
</main>

</body>
</html>
}

$sql = "SELECT * FROM mecanicos WHERE id_mecanico = ?";
$stmt = $conexion->prepare($sql);
$stmt->execute([$id]);

$mecanico = $stmt->fetch();

if (!$mecanico) {
    die("Mecánico no encontrado.");
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar mecánico</title>
    <link rel="stylesheet" href="../css/estilos.css">
</head>
<body>

<header>
    <h1>Editar mecánico</h1>
    <p>Sistema de Taller Mecánico</p>
</header>

<main>
    <h2>Actualizar datos</h2>

    <form action="actualizar.php" method="POST">

        <input type="hidden" name="id"
               value="<?= htmlspecialchars($mecanico['id_mecanico']) ?>">

        <input type="text" name="nombre"
               value="<?= htmlspecialchars($mecanico['nombre']) ?>"
               placeholder="Nombre" maxlength="100" required>

        <input type="text" name="apellido"
               value="<?= htmlspecialchars($mecanico['apellido']) ?>"
               placeholder="Apellido" maxlength="100" required>

        <input type="text" name="telefono"
               value="<?= htmlspecialchars($mecanico['telefono'] ?? '') ?>"
               placeholder="Teléfono" maxlength="15">

        <input type="text" name="especialidad"
               value="<?= htmlspecialchars($mecanico['especialidad'] ?? '') ?>"
               placeholder="Especialidad" maxlength="100">

        <button type="submit">Actualizar mecánico</button>
    </form>

    <a href="index.php">Volver a mecánicos</a>
</main>

</body>
</html>
