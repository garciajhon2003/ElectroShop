<?php
require 'includes/funciones.php';

require __DIR__ . '/includes/config/database.php';
$db = conectarDB();

$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = mysqli_real_escape_string($db, $_POST['email']);
    $password = $_POST['password'];

    if (!$email) {
        $errores[] = "Debes añadir un email";
    }
    if (!$password) {
        $errores[] = "Falta la contraseña";
    }

    if (empty($errores)) {
        $query = "SELECT * FROM usuarios WHERE email = '${email}'";
        $resultado = mysqli_query($db, $query);

        if ($resultado->num_rows) {
            // Revisar si el password es correcto
            $usuario = mysqli_fetch_assoc($resultado);

            //var_dump($usuario['password']);

            // Verificar si el password es correcto o no
            $auth = password_verify($password, $usuario['password']);

            if ($auth) {
                // RECOMENDACIÓN: session_start() debe ir al inicio de tus archivos, 
                // pero si solo lo usas aquí, asegúrate de que no se haya llamado antes.
                if (session_status() === PHP_SESSION_NONE) {
                    session_start();
                }

                // Llenar el arreglo de la sesión
                $_SESSION['usuario'] = $usuario['email'];
                $_SESSION['nombre'] = $usuario['nombre'];
                $_SESSION['id'] = $usuario['id'];
                $_SESSION['login'] = true;
                $_SESSION['rol'] = $usuario['rol_id'];

                if ($usuario['rol_id'] == 1) {
                    header('Location: /admin');
                } else {
                    // Guardamos datos útiles del usuario
                    $_SESSION['id'] = $usuario['id'];
                    $_SESSION['nombre'] = $usuario['nombre'];
                    header('Location: /index.php ');
                }
                exit;
            } else {
                $errores[] = 'El password es incorrecto';
            }
        } else {
            $errores[] = "El Usuario no existe";
        }
    }
}
incluirTemplate('header');
?>

<?php foreach ($errores as $error): ?>
    <div class="alerta error">
        <?php echo $error; ?>
    </div>
<?php endforeach; ?>

<section class="section">
    <div class="sesion">
        <div class="img-perfil"><i class="fa-solid fa-user"></i></div>
        <h2>Iniciar Sesion</h2>
        <p>Accede a tu cuenta para continuar</p>
        <form action="/sesion.php" method="post">
            <label for="">Email</label>
            <input type="text" placeholder="Correo electronico" name="email">
            <label for="">Contraseña</label>
            <input type="password" placeholder="Contraseña" name="password">
            <a href="#">¿Olvidaste tu contraseña?</a>
            <button class="boton-carrito">Iniciar Sesión</button>
        </form>

        <div class="separador">
            <span class="circulo">o</span>
        </div>

        <div class="regis">
            <p>¿No tienes cuenta?</p>
            <a href="registro.php">Regístrate aquí</a>
        </div>
    </div>

</section>
</body>

</html>