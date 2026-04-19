<?php
// Si no es POST, cargamos el Header para mostrar la página
require 'includes/funciones.php';
incluirTemplate('header');

include 'includes/templates/cart.php';

?>

<?php if (isset($_SESSION['carrito']) && !empty($_SESSION['carrito'])) :
    reset($_SESSION['carrito']); // Volvemos al inicio del array
?>

    <div class="back">
        <a href="index.php">Seguir comprando</a>
    </div>

    <div class="container-car">
        <h1>Carrito de compras</h1>
        <div class="containers">

            <section class="productos-car">
                <div class="dos">
                    <h2>Productos</h2>
                    <input type="button" onclick="vaciarCarrito()" value="Vaciar carrito">
                </div>
                <?php while ($producto = current($_SESSION['carrito'])) : ?>
                    <div class="content-produc">
                        <img src="imagenes/<?php echo $producto['imagen']; ?>" alt="">
                        <div class="content-info">
                            <h3><a href="producto.php"><?php echo $producto['nombre']; ?></a></h3>
                            <p><?php echo $producto['marca_nombre']; ?></p>

                            <div class="selector-cantidad">
                                <!-- Botón de disminuir -->
                                <div class="container-selector">
                                    <!-- Pasamos el ID del producto a la función -->
                                    <button type="button" class="btn-menos"
                                        onclick="cambiar(<?php echo $producto['id']; ?>, 'restar'
                                        )">-</button>

                                    <input type="number"
                                        id="cant-<?php echo $producto['id']; ?>"
                                        value="<?php echo $producto['cantidad']; ?>"
                                        min="1"
                                        max="<?php echo $producto['stock'] ?? 10; ?>"
                                        readonly>

                                    <button type="button" class="btn-mas" onclick="cambiar(<?php echo $producto['id']; ?>, 'sumar')">+</button>
                                </div>

                                <!-- El icono de basura fuera del contenedor gris -->

                            </div>
                            <div class="precio-uni">
                                <p id="subtotal-<?php echo $producto['id']; ?>">$<?php echo (isset($producto['precio']) ? $producto['precio'] * $producto['cantidad'] : 0); ?></p>
                                <span>$<?php echo $producto['precio']; ?> c/u</span>
                            </div>

                        </div>
                    </div>
                <?php next($_SESSION['carrito']);
                endwhile; ?>
            </section>
            <section class="factura">
                <div class="dos">
                    <h2>Resumen del pedido</h2>
                </div>
                <div class="dos separacion">
                    <p>Subtotal</p>
                    <p id="resumen-subtotal">$<?php echo number_format($granTotal, 2); ?></p>
                </div>
                <div class="dos">
                    <p>Envio</p>
                    <span>GRATIS</span>
                </div>

                <div class="linea"></div>

                <div class="dos">
                    <h1>Total</h1>
                    <h1 id="resumen-total">$<?php echo number_format($granTotal, 2); ?></h1>
                </div>

                <button class="green boton-carrito"><a href="formularioPedido.php">Proceder al pago</a></button>

                <div class="box-t">
                    <ul>
                        <li><span>Envio gratis en pedidos mas $50</span></li>
                        <li><span>Devolución gratuita en 30 días</span></li>
                        <li><span>Garantía oficial del fabricante</span></li>
                    </ul>
                </div>
            </section>
        </div>
    </div>

<?php else: ?>
    <div class="carrito-vacio">
        <i class="fa-solid fa-bag-shopping"></i>
        <h1>Tu carrito está vacío</h1>
        <p>Añade algunos productos para comenzar tu compra</p>
        <div class="btn-cari">
            <button class="boton-carrito cen"><a href="index.php">Ir a la tienda</a></button>
        </div>

    </div>
<?php endif; ?>
<script src="carrito.js"></script>
</body>

</html>