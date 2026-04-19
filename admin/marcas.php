<?php

require '../includes/funciones.php';
$auth = estaAutenticado();

if (!$auth) {
    header('Location: /');
}
require '../includes/config/database.php';
$db = conectarDB();

$eleccion = 'marcas';

$query = "SELECT * FROM marcas";
// obtener resultado
$resultado = mysqli_query($db, $query);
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
        <h2>Marcas de electrodomesticos</h2>
        <div class="content-card-dash">
            <?php while ($marcas = mysqli_fetch_assoc($resultado)): ?>
                <div class="card-dash cate-card">
                    <i class="fa-solid fa-layer-group"></i>
                    <h3><?php echo $marcas['nombre']; ?></h3>
                    <p>1 productos</p>
                    <div class="line-dash"></div>
                    <span>Rango de precio</span>
                    <p class="range-precio">$120.00-400.00$</p>
                </div>
            <?php endwhile; ?>
        </div>
    </main>
</div>
</body>

</html>