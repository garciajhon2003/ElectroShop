<?php
session_start();
require 'includes/funciones.php';
incluirTemplate('header');

// Base de datos
require 'includes/config/database.php';
$db = conectarDB();

// Arreglo con mensajes de errores
$errores = [];

$nombre = '';
$apellido = '';
$email = '';
$telefono = '';
$direccion = '';
$ciudad = '';
$codigo_postal = '';
$estado = '';



// Ejecutar el código después de que el usuario envia el formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. Datos del cliente (Sanitizados)
    $nombre        = mysqli_real_escape_string($db, $_POST['nombre']);
    $apellido      = mysqli_real_escape_string($db, $_POST['apellido']);
    $email        = mysqli_real_escape_string($db, $_POST['email']); // En el form es 'email', en DB es 'correo'
    $telefono      = mysqli_real_escape_string($db, $_POST['telefono']);
    $ciudad        = mysqli_real_escape_string($db, $_POST['ciudad']);
    $direccion     = mysqli_real_escape_string($db, $_POST['direccion']);
    $codigo_postal = (int)$_POST['codigo_postal'];
    $fecha_pedido = date('Y-m-d H:i:s');

    // Verificamos si es invitado o registrado
    $usuario_id    = (isset($_POST['usuario_id']) && $_POST['usuario_id'] !== 'NULL')
        ? (int)$_POST['usuario_id']
        : "NULL";

    $estado_id     = 2;

    if (!$nombre) {
        $errores[] = "Debes añadir un nombre";
    }
    if (!$apellido) {
        $errores[] = "Debes añadir un apellido";
    }
    if (!$email) {
        $errores[] = "Debes añadir un email";
    }
    if (!$telefono) {
        $errores[] = "Debes añadir un telefono";
    }
    if (!$ciudad) {
        $errores[] = "Debes añadir tu ciudad";
    }
    if (!$direccion) {
        $errores[] = "Debes añadir tu dirección";
    }
    if (!$codigo_postal) {
        $errores[] = "Debes añadir tu codigo postal";
    }

    if (empty($errores)) {
        $_SESSION['datos_envio'] = [
            'nombre' => $nombre,
            'apellido' => $apellido,
            'email' => $email,
            'telefono' => $telefono,
            'ciudad' => $ciudad,
            'direccion' => $direccion,
            'codigo_postal' => $codigo_postal,
            'usuario_id' => $usuario_id
        ];
        // Redirigimos a la página de pago
        header("Location: pagos.php");
        exit;
    }
}
?>

<div class="back">
    <a href="carrito.php">Volver al carrito</a>
</div>

<div class="container-car">
    <h1>Carrito de compras</h1>
    <?php foreach ($errores as $error): ?>
        <div class="alerta error">
            <?php echo $error; ?>
        </div>
    <?php endforeach; ?>
    <div class="containers content-pagos">

        <section class="productos-car form-content">
            <div class="dos">
                <div class="car-i">
                    <h2><i class="fa-solid fa-truck-arrow-right"></i>Información del envio</h2>
                </div>

            </div>
            <form class="formulario" method="POST" enctype="multipart/form-data">
                <div class="dos dos-form">
                    <div class="input-text">
                        <label for="nombre">Nombre:</label>
                        <input type="text" id="nombre" name="nombre" value="<?php echo $nombre; ?>">

                    </div>
                    <div class="input-text">
                        <label for="apellido">Apellido:</label>
                        <input type="text" id="apellido" name="apellido" value="<?php echo $apellido; ?>">
                    </div>
                </div>


                <div class="dos dos-form">
                    <div class="input-text">
                        <label for="email">Email:</label>
                        <input type="text" id="email" name="email" value="<?php echo $email; ?>">
                    </div>
                    <div class="input-text">
                        <label for="telefono">Telefono:</label>
                        <input type="text" id="telefono" name="telefono" value="<?php echo $telefono; ?>">
                    </div>

                </div>

                <div class="uno-form input-text">
                    <label for="direccion">Dirección:</label>
                    <input type="text" id="direccion" name="direccion" value="<?php echo $direccion; ?>">
                </div>

                <div class="dos dos-form">
                    <div class="input-text">
                        <label for="ciudad">Ciudad:</label>
                        <input type="text" id="ciudad" name="ciudad" value="<?php echo $ciudad; ?>">
                    </div>

                    <div class="input-text">
                        <label for="codigo_postal">Codigo Postal:</label>
                        <input type="number" id="codigo_postal" name="codigo_postal" value="<?php echo $codigo_postal; ?>">
                    </div>

                </div>

                <div class="uno-form input-text">
                    <label for="direccion">Estado:</label>
                    <input type="text" id="estado" name="estado" value="<?php echo $estado; ?>">
                </div>

                <input class="boton-carrito" type="submit" value="Submit">


                <!-- Campos ocultos necesarios para la DB -->
                <input type="hidden" name="usuario_id" value="<?php echo $_SESSION['id'] ?? 'NULL'; ?>">



            </form>