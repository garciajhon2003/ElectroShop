<?php

require '../includes/funciones.php';
$auth = estaAutenticado();

if (!$auth) {
    header('Location: /');
}

$eleccion = 'ingresos de ventas';
?>

<?php
include '../includes/dashboard/header.php';
?>
<div class="content-dash">


    <?php
    include '../includes/dashboard/sidebar.php';
    ?>

    <!-- Contenido Principal -->
    <main class="content dash-content">
        <h2>Ingresos Totales</h2>
        <div class="total-dash">
            <i class="fa-solid fa-dollar-sign"></i>
            <span>$0.00</span>
            <p>Ingresos generados por 0 pedidos</p>
        </div>
    </main>
</div>
</body>

</html>