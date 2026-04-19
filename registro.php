<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require 'includes/funciones.php';
incluirTemplate('header');


require __DIR__ . '/includes/config/database.php';
$db = conectarDB();

// Arreglo con mensajes de errores
$errores = [];

$nombre = '';
$apellido = '';
$email = '';
$password = '';
$confipassword = '';
$telefono = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nombre = mysqli_real_escape_string($db,  $_POST['nombre']);
    $apellido = mysqli_real_escape_string($db,  $_POST['apellido']);
    $email = mysqli_real_escape_string($db,  $_POST['email']);
    $password = $_POST['password'];
    $confipassword = $_POST['confipassword'];
    $telefono = mysqli_real_escape_string($db,  $_POST['telefono']);
    $creado = date('Y/m/d');

    if (!$nombre) {
        $errores[] = "Debes añadir un nombre";
    }

    if (!$apellido) {
        $errores[] = "Debes añadir un apellido";
    }
    if (!$email) {
        $errores[] = "Debes añadir un email";
    }
    if (!$password) {
        $errores[] = "Falta la contraseña";
    }
    if (!$confipassword) {
        $errores[] = "Falta confirmar la contraseña";
    }
    if (!$telefono) {
        $errores[] = "Debes añadir un numero de telefono";
    }

    if ($password != $confipassword) {
        $errores[] = "No son iguales";
    }

    if (empty($errores)) {

        $passwordHash = password_hash($password, PASSWORD_BCRYPT);
        // Insertar en la base de datos
        $query = " INSERT INTO usuarios (rol_id, nombre, apellido, email, password, telefono, creado) VALUES (2, '$nombre', '$apellido', '$email', '$passwordHash', '$telefono', '$creado') ";

        //echo $query;

        $resultado = mysqli_query($db, $query);

        if ($resultado) {
            // Redireccionar al usuario.
            header('Location: /index.php');
        }
    }
}

?>

<?php foreach ($errores as $error): ?>
    <div class="alerta error">
        <?php echo $error; ?>
    </div>
<?php endforeach; ?>

<section class="section">
    <div class="sesion">
        <div class="img-perfil"><i class="fa-solid fa-user"></i></div>
        <h2>Crear cuenta</h2>
        <p>Únete y disfruta de beneficios exclusivos</p>
        <form class="regis-form" method="post">
            <div class="dos">
                <div>
                    <label for="">Nombre</label>
                    <input type="text" placeholder="Nombre" name="nombre" value="<?php echo $nombre; ?>">
                </div>
                <div>
                    <label for="">Apellido</label>
                    <input type="text" placeholder="Apellido" name="apellido" value="<?php echo $apellido; ?>">
                </div>
            </div>
            <label for="">Email</label>
            <input type="text" placeholder="Correo electronico" name="email" value="<?php echo $email; ?>">
            <label for="">Teléfono</label>
            <input type="text" placeholder="Telefono" name="telefono" value="<?php echo $telefono; ?>">
            <label for="">Contraseña</label>
            <input type="text" placeholder="Contraseña" name="password" value="<?php echo $password; ?>">
            <label for="">Confirmar contraseña</label>
            <input type="text" placeholder="Confirmar contraseña" name="confipassword" value="<?php echo $confipassword; ?>">

            <button class="boton-carrito">Crear cuenta</button>
        </form>

        <div class="separador">
            <span class="circulo">o</span>
        </div>

        <div class="regis">
            <p>¿Ya tienes cuenta?</p>
            <a href="sesion.php">Inicia sesion aquí</a>
        </div>
    </div>
</section>

</body>

</html>