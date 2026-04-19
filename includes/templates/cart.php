<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
//echo "<pre>";
//print_r($_SESSION['carrito']);
//echo "</pre>";
function obtenerConteoGlobal()
{
    $conteo = 0;
    if (!empty($_SESSION['carrito'])) {
        foreach ($_SESSION['carrito'] as $item) {
            $conteo += (int)$item['cantidad'] ?? 0;
        }
    }
    return $conteo;
}
// --- PROCESADOR DE PETICIONES FETCH (AJAX) ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json'); // Obligatorio para que JS lo entienda

    // Acción: AGREGAR
    if (isset($_POST['id']) && !isset($_POST['accion'])) {
        $id = $_POST['id'];
        if (!isset($_SESSION['carrito'][$id])) {
            $_SESSION['carrito'][$id] = [
                "id" => $id,
                "imagen" => $_POST['imagen'],
                "nombre" => $_POST['nombre'],
                "precio" => $_POST['precio'],
                "stock" => $_POST['stock'],
                "marca_nombre" => $_POST['marca_nombre'],
                "cantidad" => 1
            ];
        } else {
            $_SESSION['carrito'][$id]['cantidad']++;
        }
        echo json_encode([
            'status' => 'success',
            'nuevoConteo' => obtenerConteoGlobal()
        ]);
    }

    if (isset($_POST['total'])) {
        // Guardamos en la sesión lo que mandó el IF de Javascript
        $_SESSION['contador_carrito'] = $_POST['total'];
    }


    // Acción: SUMAR / RESTAR / VACIAR
    if (isset($_POST['accion'])) {
        $accion = $_POST['accion'];

        if ($accion === 'vaciar') {
            unset($_SESSION['carrito']);
            unset($_SESSION['contador_carrito']);
            echo json_encode([
                'status' => 'vaciado',
                'nuevoConteo' => ''
            ]);
            exit;
        }

        $id = $_POST['id'] ?? null;
        if ($id && isset($_SESSION['carrito'][$id])) {
            if ($accion === 'sumar' && $_SESSION['carrito'][$id]['cantidad'] < $_SESSION['carrito'][$id]['stock']) {
                $_SESSION['carrito'][$id]['cantidad']++;
            } elseif ($accion === 'restar' && $_SESSION['carrito'][$id]['cantidad'] > 1) {
                $_SESSION['carrito'][$id]['cantidad']--;
            }

            echo json_encode([
                'status' => 'success',
                'nuevaCantidad' => $_SESSION['carrito'][$id]['cantidad'],
                'subtotal' => (float)($_SESSION['carrito'][$id]['cantidad'] * $_SESSION['carrito'][$id]['precio']),
                'nuevoConteo' => obtenerConteoGlobal()
            ]);
            exit;
        }
    }
}
// --- CALCULO DE TOTALES PARA LA SESIÓN ---
$granTotal = 0;
$cantidadTotalItems = 0;

if (isset($_SESSION['carrito'])) {
    foreach ($_SESSION['carrito'] as $item) {
        $granTotal += ($item['precio'] * $item['cantidad']);
        $cantidadTotalItems += $item['cantidad'];
    }
}

// Guardamos estos valores "nuevos" para que pagos.php los vea
$_SESSION['totales'] = [
    'subtotal' => $granTotal,
    'total' => $granTotal,
    'cantidad_total' => $cantidadTotalItems
];

/*$total = 0;
if (isset($_SESSION['carrito'])) {
    foreach ($_SESSION['carrito'] as $item) {
        $total += $item['cantidad'];
    }
}*/
