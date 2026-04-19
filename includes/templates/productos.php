<?php
// Importar la conexión
require __DIR__ . '/../config/database.php';
$db = conectarDB();

$query = "SELECT * FROM categorias";
// obtener resultado
$resulCat = mysqli_query($db, $query);


// consultar
$query = "SELECT p.*, m.nombre AS marca_nombre 
            FROM productos p 
            LEFT JOIN marcas m ON p.marca_id = m.id";
// obtener resultado
$resultado = mysqli_query($db, $query);

// Detectar si hay filtro de categoría
$categoriaSeleccionada = $_POST['categoria_id'] ?? '';
$todas = $_POST['categoria_id'] ?? 'todas';

// Consulta base
$query = "SELECT p.*, m.nombre AS marca_nombre 
          FROM productos p 
          LEFT JOIN marcas m ON p.marca_id = m.id";

// Si se seleccionó una categoría, agregar el WHERE

if ($categoriaSeleccionada !== 'todas'  && $categoriaSeleccionada !== '') {
    // Escapar el dato para evitar SQL Injection
    $id = mysqli_real_escape_string($db, $categoriaSeleccionada);
    $query .= " WHERE p.categoria_id = ${id}";
}

$resultado = mysqli_query($db, $query);

// Contar cuántos se encontraron
$total = mysqli_num_rows($resultado);
?>

<?php
// ... Toda tu lógica de base de datos y consultas SQL igual que antes ...

// 1. DETERMINAR SI ES UNA PETICIÓN AJAX (FILTRO) O CARGA NORMAL
$esAjax = isset($_POST['categoria_id']);

// 2. SOLO MOSTRAR LOS FILTROS SI NO ES AJAX
if (!$esAjax):
?>
    <section class="filtros">
        <h3><i class="fa-solid fa-sliders"></i> Filtros</h3>
        <div class="categorias">
            <h4>Categoría</h4>
            <form action="" method="post">
                <button type="button" class="btn-filtro item" data-id="todas" name="categoria_id" value="todas">
                    Todas las categorias
                </button>
                <?php while ($categoria = mysqli_fetch_assoc($resulCat)): ?>

                    <input type="hidden" name="categoria_id" value="<?php echo $categoria['id'] ?>">
                    <button type="button" class="btn-filtro item" data-id="<?php echo $categoria['id']; ?>">
                        <?php echo $categoria['nombre']; ?>
                    </button>
                <?php endwhile; ?>
            </form>

        </div>
    </section>


    <section class="container-products">
        <h2 id="contador-productos"><?php echo $total; ?> productos encontrados</h2>
        <div class="products">
        <?php endif; ?>
        <?php
        if (isset($_POST['categoria_id'])) {
            echo "<span id='nuevo-total-ajax' style='display:none;'>{$total}</span>";
            // Si es AJAX, SOLO incluimos las tarjetas y cortamos la ejecución
            include 'lista_productos.php';
            mysqli_close($db);
            exit;
        }
        include 'lista_productos.php';
        ?>
        </div>
    </section>
    <script src="../../productos.js"></script>
    <?php

    // Cerrar la conexión
    mysqli_close($db);
    ?>