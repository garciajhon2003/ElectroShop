<?php

require '../includes/funciones.php';
$auth = estaAutenticado();

if (!$auth) {
    header('Location: /');
}

// Base de datos
require '../includes/config/database.php';
$db = conectarDB();

$eleccion = 'categorias';

$query = "SELECT * FROM categorias";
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
    <main class="content  dash-content">
        <h2>Categorías de Productos</h2>
        <div class="content-card-dash">
            <?php while ($categoria = mysqli_fetch_assoc($resultado)): ?>
                <div class="card-dash cate-card">
                    <i class="fa-solid fa-layer-group"></i>
                    <h3><?php echo $categoria['nombre']; ?></h3>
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