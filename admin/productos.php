<?php

require '../includes/funciones.php';
$auth = estaAutenticado();

require '../includes/config/database.php';
$db = conectarDB();

$query = "SELECT p.*, m.nombre AS marca_nombre 
            FROM productos p 
            LEFT JOIN marcas m ON p.marca_id = m.id";
$resultado = mysqli_query($db, $query);

if (!$auth) {
    header('Location: /');
}

$eleccion = 'productos electrodomésticos';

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
        <h2>Catálogo de productos</h2>
        <section class="crud-section">

            <table class="card-dash">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Imagen</th>
                        <th>Nombre</th>
                        <th>Precio</th>
                        <th>Stock</th>
                        <th>Descripcion</th>
                        <th>Marca</th>
                        <th>Categoria</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($productos = mysqli_fetch_assoc($resultado)): ?>
                        <tr>
                            <td><?php echo $productos['id']; ?></td>
                            <td><img src="../imagenes/<?php echo $productos['imagen']; ?>" alt="prod"></td>
                            <td><?php echo $productos['nombre']; ?></td>
                            <td>$<?php echo $productos['precio']; ?></td>
                            <td><?php echo $productos['stock']; ?> unidades</td>
                            <td><?php echo $productos['descripcion']; ?></td>
                            <td><?php echo $productos['marca_nombre']; ?></td>
                            <td><?php echo $productos['categoria_id']; ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </section>
    </main>
</div>
</body>

</html>