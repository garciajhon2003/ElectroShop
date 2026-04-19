<?php

require 'includes/funciones.php';
incluirTemplate('header');

// Validar la URL por ID válido
$id = $_GET['id'];
$id = filter_var($id, FILTER_VALIDATE_INT);

require __DIR__ . '/includes/config/database.php';
$db = conectarDB();

//Consulta sql para obtener la tabla de productos y el nombre de la marca
$sqlProd = "SELECT p.*, m.nombre AS marca_nombre 
            FROM productos p 
            LEFT JOIN marcas m ON p.marca_id = m.id 
            WHERE p.id = $id LIMIT 1";
$resProd = mysqli_query($db, $sqlProd);
$producto = mysqli_fetch_assoc($resProd);

// 2. Obtener TODAS las características (Relación 1 a muchos)
$sqlCarac = "SELECT * FROM caracteristicas WHERE producto_id = $id";
$resCarac = mysqli_query($db, $sqlCarac);
$caracteristicas = mysqli_fetch_all($resCarac, MYSQLI_ASSOC);

// 3. Obtener TODAS las especificaciones (Relación 1 a muchos)
$sqlEsp = "SELECT * FROM especificaciones WHERE producto_id = $id";
$resEsp = mysqli_query($db, $sqlEsp);
$especificaciones = mysqli_fetch_all($resEsp, MYSQLI_ASSOC);


//Calculadora


?>


<div class="back">
    <a href="index.html">Volver a la tienda</a>
</div>

<main class="containers">
    <section class="imagen">
        <img src="/imagenes/<?php echo $producto['imagen']; ?>" alt="">
    </section>
    <section>
        <div class="tarje-info">
            <p class="m"><?php echo $producto['marca_nombre']; ?></p>
            <h2><?php echo $producto['nombre']; ?></h2>
            <p><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                    class="fa-solid fa-star"></i>4.7 <span>(445 valoraciones)</span></p>
            <div class="line"></div>
            <div class="precios">
                <div class="precio-info">
                    <p>$599.99<span>Ahorra $300.00</span></p>
                </div>
                <p><?php echo $producto['precio']; ?></p>
                <p class="iva">IVA incluido</p>
            </div>

            <div class="box">
                <p><?php echo $producto['descripcion']; ?></p>
            </div>
            <p class="stocks">En stock (<?php echo $producto['stock']; ?>) disponibles</p>

            <label class="cantidad" for="cantidad">Cantidad</label>
            <div class="selector-cantidad">
                <!-- Botón de disminuir -->
                <div class="container-selector">
                    <button type="button" class="btn-menos">-</button>
                    <!-- Campo de número -->
                    <input type="number" id="cantidad" name="cantidad_producto" value="1" min="1" max="<?php echo $producto['stock']; ?>" step="1">
                    <!-- Botón de aumentar -->
                    <button type="button" class="btn-mas">+</button>
                </div>

                <!-- Elemento Javascript -->
                <script>
                    // Seleccionamos los elementos
                    const btnMenos = document.querySelector('.btn-menos');
                    const btnMas = document.querySelector('.btn-mas');
                    const inputCantidad = document.getElementById('cantidad');

                    // Función para el botón Más
                    btnMas.addEventListener('click', () => {
                        const maximo = parseInt(inputCantidad.max); // Lee el stock desde PHP
                        const valorActual = parseInt(inputCantidad.value);

                        if (valorActual < maximo) {
                            inputCantidad.value = valorActual + 1;
                        } else {
                            alert("No hay más stock disponible"); // Opcional
                        }
                    });

                    // Función para el botón Menos
                    btnMenos.addEventListener('click', () => {
                        const minimo = parseInt(inputCantidad.min);
                        const valorActual = parseInt(inputCantidad.value);

                        if (valorActual > minimo) {
                            inputCantidad.value = valorActual - 1;
                        }
                    });

                    // EXTRA: Evita que escriban a mano un número mayor al stock
                    inputCantidad.addEventListener('input', () => {
                        const maximo = parseInt(inputCantidad.max);
                        if (parseInt(inputCantidad.value) > maximo) {
                            inputCantidad.value = maximo;
                        }
                        if (parseInt(inputCantidad.value) < 1) {
                            inputCantidad.value = 1;
                        }
                    });
                </script>


                <!-- Texto del Total -->
                <span class="total-texto">Total: €799.99</span>
            </div>

            <div class="buttons">
                <button class="btn boton-carrito"><i class="fa-solid fa-cart-shopping"></i> Agregar al carrito</button>
                <button class="green btn boton-carrito">Comprar ahora</button>
            </div>

            <div class="box-charter">
                <h3>Características Principales</h3>
                <ul>
                    <?php foreach ($caracteristicas as $c): ?>
                        <li><span><?php echo $c['nombre']; ?></span></li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div class="box-charter">
                <h3>Especificaciones Técnicas</h3>
                <dl class="specs-list">
                    <?php foreach ($especificaciones as $e): ?>
                        <div class="row">
                            <dt><?php echo $e['clave']; ?></dt>
                            <dd><?php echo $e['valor']; ?></dd>
                        </div>
                    <?php endforeach; ?>
                </dl>
            </div>

    </section>
</main>
</body>

</html>