    <?php
    session_start();

    require 'includes/funciones.php';

    require 'includes/config/database.php';
    $db = conectarDB();

    // 1. Obtener el ID de la URL
    $id_pedido = $_GET['id'] ?? null;

    // 2. Validar que el ID sea un número para evitar errores
    $id_pedido = filter_var($id_pedido, FILTER_VALIDATE_INT);

    if (!$id_pedido) {
        header('Location: /'); // Si no hay ID, mandarlo al inicio
        exit;
    }

    // 3. Consultar la base de datos para traer la información del pedido
    $query = "SELECT p.*, e.nombre AS nombre_estado 
    FROM pedidos p 
    LEFT JOIN cat_estados e ON p.estado_id = e.id WHERE p.id = ${id_pedido}";

    $resultado = mysqli_query($db, $query);
    $pedido = mysqli_fetch_assoc($resultado);

    // 4. Consultar los productos de ese pedido (detalle_pedido)
    $query_productos = "SELECT d.*, p.nombre 
                    FROM detalle_pedido d 
                    JOIN productos p ON d.producto_id = p.id 
                    WHERE d.pedido_id = ${id_pedido}";
    $resultado_detalle = mysqli_query($db, $query_productos);

    $subtotalfinal = 0;
    $iva = $pedido['total_final'] * 0.21;
    $iva_formateado = number_format($iva, 2, ',', '.');
    incluirTemplate('header');
    ?>


    <div class="factura-card" id="factura">
        <!-- Encabezado con Logo e Info Tienda -->
        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 30px;">
            <div class="logo-factura" style="margin: 0;">
                <i class="fa-solid fa-shop"></i>
                <p>ElectroShop</p>
            </div>
            <div class="info-tienda">
                <p><strong>ElectroShop S.A.</strong></p>
                <p>RUC: 20123456789</p>
                <p>Av. Principal 123, Ciudad</p>
                <p>contacto@electroshop.com</p>
            </div>
        </div>

        <div style="display: flex; gap: 20px; margin-bottom: 20px;">
            <!-- Bloque 1: Datos de la Factura -->
            <section class="contenedor-cliente" style="flex: 1;">
                <div class="encabezado">
                    <h2>DETALLES DE FACTURA</h2>
                </div>
                <div class="info-grid" style="display: block;"> <!-- Block para que sea lista vertical -->
                    <div class="dato">
                        <span class="etiqueta">N° Factura:</span>
                        <span class="valor">#<?php echo $pedido['id']; ?></span>
                    </div>
                    <div class="dato">
                        <span class="etiqueta">Fecha:</span>
                        <span class="valor"><?php echo $pedido['fecha_pedido']; ?></span>
                    </div>
                    <div class="dato">
                        <span class="etiqueta">Estado:</span>
                        <span class="valor" style="color: green; font-weight: bold;"><?php echo $pedido['nombre_estado']; ?></span>
                    </div>
                </div>
            </section>

            <!-- Bloque 2: Datos del Cliente -->
            <section class="contenedor-cliente" style="flex: 1;">
                <div class="encabezado">
                    <h2>CLIENTE</h2>
                </div>
                <div class="info-grid" style="display: block;">
                    <div class="dato">
                        <span class="etiqueta">Nombre:</span>
                        <span class="valor"><?php echo $pedido['nombre'] . " " . $pedido['apellido']; ?></span>
                    </div>
                    <div class="dato">
                        <span class="etiqueta">Teléfono:</span>
                        <span class="valor"><?php echo $pedido['telefono']; ?></span>
                    </div>
                    <div class="dato">
                        <span class="etiqueta">Dirección:</span>
                        <span class="valor"><?php echo $pedido['direccion']; ?></span>
                    </div>
                </div>
            </section>
        </div>

        <!-- Tabla de Productos -->
        <section class="cliente-p">
            <table>
                <thead>
                    <tr>
                        <th>Producto</th>
                        <th style="text-align: center;">Cant.</th>
                        <th style="text-align: right;">Precio Unit.</th>
                        <th style="text-align: right;">Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($item = mysqli_fetch_assoc($resultado_detalle)):
                        $subtotal = $item['precio_unitario'] * $item['cantidad'];
                        $subtotalfinal += $subtotal;
                    ?>
                        <tr>
                            <td><?php echo $item['nombre']; ?></td>
                            <td align="center"><?php echo $item['cantidad']; ?></td>
                            <td align="right">$<?php echo number_format($item['precio_unitario'], 2, ',', '.'); ?></td>
                            <td align="right">$<?php echo number_format($subtotal, 2, ',', '.'); ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
                <tfoot>
                    <tr class="fila-total">
                        <td colspan="2"></td>
                        <td class="totales" align="right">Subtotal</td>
                        <td class="totales" align="right">$<?php echo number_format($subtotalfinal, 2, ',', '.'); ?></td>
                    </tr>
                    <tr class="fila-total">
                        <td colspan="2"></td>
                        <td class="totales" align="right">IVA (21%)</td>
                        <td class="totales" align="right">$<?php echo $iva_formateado; ?></td>
                    </tr>
                    <tr class="fila-total">
                        <td colspan="2"></td>
                        <td class="totales" align="right" style="font-size: 1.2em;">TOTAL</td>
                        <td class="totales total-final" align="right" style="font-size: 1.2em;">
                            <strong>$<?php echo number_format($pedido['total_final'], 2, ',', '.'); ?></strong>
                        </td>
                    </tr>
                </tfoot>
            </table>


            <!-- Pie de página de la factura -->
            <div style="margin-top: 50px; text-align: center; font-size: 0.8em; color: #777; border-top: 1px solid #eee; padding-top: 10px;">
                <p>Gracias por su compra en ElectroShop. Si tiene dudas, contáctenos.</p>
            </div>
        </section>


    </div>
    <div class="btn-container">
        <button type="button" class="btn-descargar" onclick="generarPDF()">
            <i class="fa-solid fa-file-pdf"></i> Descargar Factura en PDF
        </button>
    </div>



    <script>
        function generarPDF() {
            const elemento = document.getElementById('factura');
            const botonContainer = document.querySelector('.btn-container');

            if (botonContainer) botonContainer.style.display = 'none';

            const opciones = {
                // [Arriba, Izquierda, Abajo, Derecha] - Ponemos 0 o 5 en el primero
                margin: [5, 10, 10, 10],
                filename: 'Factura_<?php echo $pedido['id']; ?>.pdf',
                image: {
                    type: 'jpeg',
                    quality: 0.98
                },
                html2canvas: {
                    scale: 3,
                    useCORS: true,
                    scrollY: 0, // Fuerza a que empiece desde el inicio del eje Y
                    windowHeight: elemento.scrollHeight // Ajusta la ventana al tamaño real del contenido
                },
                jsPDF: {
                    unit: 'mm',
                    format: 'a4',
                    orientation: 'portrait',
                    putOnlyUsedFonts: true
                }
            };

            html2pdf().set(opciones).from(elemento).save().then(() => {
                if (botonContainer) botonContainer.style.display = 'block';
            });
        }
    </script>