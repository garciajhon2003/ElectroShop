<?php
session_start();
require 'includes/funciones.php';
incluirTemplate('header');


$totalPagar = $_SESSION['totales']['total'] ?? 0;
$totalPagarIva = $totalPagar + ($totalPagar * 0.21);
$totalFormateado = number_format($totalPagarIva, 2, '.', '');


// 1. El Total General y Cantidad Total
$cantidadItems = $_SESSION['totales']['cantidad_total'];

?>



<section class="factura">
    <div class="dos dos-h2">
        <h2>Resumen del Pedido</h2>
    </div>
    <?php foreach ($_SESSION['carrito'] as $id => $item) {
        // Extraemos los datos de CADA producto
        $idProducto = $item['id'];
        $nombre_producto = $item['nombre'];
        $precioUnitario = $item['precio'];
        $cantidad = $item['cantidad'];
        $imagen = $item['imagen'];

        // Calculamos el subtotal de este producto específico
        $subtotalProducto = $cantidad * $precioUnitario;
    ?>
        <div class="content-produc resumen">
            <img src="imagenes/<?php echo $imagen; ?>" alt="">
            <div class="content-info">
                <h3><?php echo $nombre_producto; ?></h3>
                <p>Cantidad: <?php echo $cantidad; ?></p>
            </div>
            <div class="precio-uni">
                <p>$<?php echo $subtotalProducto ?></p>
            </div>
        </div>
    <?php
    } ?>
    <div class="linea"></div>
    <div class="dos separacion">
        <p>Subtotal</p>
        <p id="resumen-subtotal">$<?php echo $totalPagar; ?></p>
    </div>
    <div class="dos">
        <p>Envio</p>
        <span>GRATIS</span>
    </div>
    <div class="dos">
        <p>IVA (21%)</p>
        <p><?php echo $totalPagar * 0.21; ?></p>
    </div>
    <div class="linea"></div>
    <div class="total dos">
        <h2>Total</h2>
        <h2 class="total-pay"> <?php echo $totalFormateado ?></h2>
    </div>
    <div id="paypal-button-container"></div>
</section>
</section>

</div>
</div>

<script src="carrito.js"></script>
<script src="https://www.paypal.com/sdk/js?client-id=AVBJOgn_UnbeDTp3C0NtdQxUvDGnXpKNGoNVsSRUZa2k-qhNkBokl-Fsv_do5KV_9l477eKAOl1rF5M9&currency=USD"></script>
<script>
    var Total = "<?php echo $totalFormateado ?>";
    paypal.Buttons({
        style: {
            layout: 'vertical',
            color: 'blue',
            shape: 'rect',
            label: 'paypal',
            disableMaxWidth: true
        },
        createOrder: function(data, actions) {
            return actions.order.create({
                purchase_units: [{

                    amount: {
                        value: Total
                    }
                }]
            })
        },
        onCancel: function(data_cancel) {
            console.log(data_cancel);
        },
        onApprove: function(data, actions) {
            return actions.order.capture().then(function(orderData) {

                // Creamos un objeto con la información que queremos enviar
                // (El ID de PayPal es lo único que nos falta, el resto está en la SESSION)
                const datos = {
                    id_paypal: orderData.id,
                    status: orderData.status
                };

                // Enviamos por POST usando fetch
                fetch('pedido.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify(datos)
                    })
                    .then(response => response.json())
                    .then(resultado => {
                        if (resultado.success) {
                            // Si todo salió bien en la DB, redirigimos
                            window.location.href = 'factura.php?id=' + resultado.id;
                        } else {
                            alert('Error al guardar el pedido: ' + resultado.error);
                        }
                    })
                    .catch(error => console.error('Error:', error));
            });
        }
    }).render('#paypal-button-container');
</script>
</body>

</html>