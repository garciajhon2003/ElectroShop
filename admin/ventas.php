<?php

require '../includes/funciones.php';
$auth = estaAutenticado();

if (!$auth) {
    header('Location: /');
}

$eleccion = 'ventas'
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
        <h2>Productos Vendidos</h2>
        <div class="content-card-dash">
            <div class="total-dash">
                <i class="fa-solid fa-arrow-trend-up"></i>
                <h2>0</h2>
                <p>Total de productos vendidos</p>
            </div>
        </div>
    </main>
</div>
</body>

</html>