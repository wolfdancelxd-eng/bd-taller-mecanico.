
<?php
require_once "config/conexion.php";
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Taller Mecánico</title>
    <link rel="stylesheet" href="css/estilos2.css">
</head>
<body>

    <header>
        <h1>Sistema de Taller Mecánico</h1>
        <p>Panel de administración</p>
    </header>

    <main>
        <h2>Bienvenido al sistema</h2>
        <p>Selecciona el módulo que deseas administrar.</p>

        <section class="contenedor">

            <div class="tarjeta">
                <h3>Clientes</h3>
                <p>Administrar clientes del taller.</p>
                <a href="clientes/index.php" class="btn">Administrar</a>
            </div>

            <div class="tarjeta">
                <h3>Vehículos</h3>
                <p>Registrar vehículos.</p>
                <a href="vehiculos/index.php" class="btn">Administrar</a>
            </div>

            <div class="tarjeta">
                <h3>Mecánicos</h3>
                <p>Administrar mecánicos.</p>
                <a href="mecanicos/index.php" class="btn">Administrar</a>
            </div>

            <div class="tarjeta">
                <h3>Servicios</h3>
                <p>Administrar servicios.</p>
               <a href="servicios/index.php" class="btn">Administrar</a>
            </div>

            <div class="tarjeta">
                <h3>Órdenes de trabajo</h3>
                <p>Registrar trabajos del taller.</p>
                 <a href="ordenes_trabajo/index.php" class="btn">Administrar</a>
            </div>

            <div class="tarjeta">
                <h3>Repuestos</h3>
                <p>Controlar repuestos y stock.</p>
                <a href="repuestos/index.php" class="btn">Administrar</a>
            </div>

            <div class="tarjeta">
                <h3>Pagos</h3>
                <p>Registrar pagos.</p>
                <a href="pagos/index.php" class="btn">Administrar</a>
            </div>

        </section>
    </main>

    <footer>
        <p>© 2026 - Sistema de Taller Mecánico</p>
    </footer>

</body>
</html>
