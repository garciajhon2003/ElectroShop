<?php
session_start();
require 'includes/config/database.php';
$db = conectarDB();

// 1. Evitar errores de "Undefined key" con ?? 
$envio = $_SESSION['datos_envio'] ?? [];
$carrito = $_SESSION['carrito'] ?? [];
$totales = $_SESSION['totales'] ?? ['total' => 0];

// Leer el cuerpo del POST (JSON)
$json = file_get_contents('php://input');
$datos_post = json_decode($json, true);

if ($datos_post && !empty($envio)) {
    $id_paypal = mysqli_real_escape_string($db, $datos_post['id_paypal']);
    $total = number_format($totales['total'] * 1.21, 2, '.', '');

    // Corregido: Verificamos si existe antes de usarlo
    $u_id = (isset($envio['usuario_id']) && $envio['usuario_id'] !== 'NULL' && $envio['usuario_id'] != "")
        ? (int)$envio['usuario_id']
        : "NULL";

    $cp = (int)($envio['codigo_postal'] ?? 0);

    // ... (Tu query de INSERT pedidos queda igual) ...
    $query = "INSERT INTO pedidos (usuario_id, estado_id, fecha_pedido, total_final, nombre, apellido, email, telefono, ciudad, estado, direccion, codigo_postal, id_paypal) 
              VALUES ($u_id, 2, NOW(), '$total', '{$envio['nombre']}', '{$envio['apellido']}', '{$envio['email']}', '{$envio['telefono']}', '{$envio['ciudad']}', '{$envio['estado']}', '{$envio['direccion']}', $cp, '$id_paypal')";

    if (mysqli_query($db, $query)) {
        $pedido_id = mysqli_insert_id($db);

        foreach ($carrito as $item) {
            $idProducto = $item['id'];
            $precioUnitario = $item['precio'];
            $cantidad = $item['cantidad'];


            $query_factura = "INSERT INTO detalle_pedido (pedido_id, producto_id, cantidad, precio_unitario) 
                          VALUES ($pedido_id, $idProducto, $cantidad, '$precioUnitario')";

            if (mysqli_query($db, $query_factura)) {
                $query = "UPDATE productos SET stock = stock - $cantidad WHERE id = $idProducto";
                $resultado = mysqli_query($db, $query);
            }
        }

        unset($_SESSION['carrito'], $_SESSION['totales'], $_SESSION['datos_envio'], $_SESSION['contador_carrito']);

        // --- BLOQUE DE RESPUESTA LIMPIA ---
        ob_clean(); // Borra cualquier error o espacio previo
        header('Content-Type: application/json');
        echo json_encode([
            'success' => true,
            'id' => $pedido_id // Enviamos el ID al JavaScript
        ]);
        exit; // Detiene todo para que no se filtre HTML después
    } else {
        ob_clean();
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'error' => mysqli_error($db)]);
        exit;
    }
} else {
    ob_clean();
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'error' => 'Datos insuficientes']);
    exit;
}
