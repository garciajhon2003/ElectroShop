<?php

require '../includes/funciones.php';
$auth = estaAutenticado();

if (!$auth) {
    header('Location: /');
}

require '../includes/config/database.php';
$db = conectarDB();

$query =  "SELECT p.*, e.nombre AS estado_nombre 
            FROM pedidos p 
            LEFT JOIN cat_estados e ON p.estado_id = e.id";
$resultado = mysqli_query($db, $query);

$eleccion = 'pedidos';
$eleSql = "pedidos";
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
        <h2>Tabla de usuarios</h2>
        <section class="crud-section">

            <table class="card-dash">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Cliente</th>
                        <th>Estado</th>
                        <th>Fecha del pedido</th>
                        <th>Total del pedido</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <?php while ($pedido = mysqli_fetch_assoc($resultado)): ?>
                    <tr>
                        <td><?php echo $pedido['id']; ?></td>
                        <td><?php echo $pedido['nombre']; ?></td>
                        <td><?php echo $pedido['estado_nombre']; ?></td>
                        <td><?php echo $pedido['fecha_pedido']; ?>s</td>
                        <td><?php echo $pedido['total_final']; ?></td>
                    </tr>
                <?php endwhile; ?>
                </tr>
                </tbody>
            </table>
        </section>
    </main>
</div>
</body>

</html>