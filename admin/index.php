<?php

require '../includes/funciones.php';
$auth = estaAutenticado();

if (!$auth) {
    header('Location: /');
}

// Base de datos
require '../includes/config/database.php';
$db = conectarDB();

$query = "SELECT * FROM usuarios WHERE rol_id = 2";
$resultado = mysqli_query($db, $query);


$eleccion = 'usuarios';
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
                        <th>Nombre</th>
                        <th>Apellido</th>
                        <th>Email</th>
                        <th>Telefono</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($usuario = mysqli_fetch_assoc($resultado)): ?>
                        <tr>
                            <td><?php echo $usuario['id']; ?></td>
                            <td><?php echo $usuario['nombre']; ?></td>
                            <td><?php echo $usuario['apellido']; ?></td>
                            <td><?php echo $usuario['email']; ?></td>
                            <td><?php echo $usuario['telefono']; ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </section>
    </main>
</div>
</body>

</html>