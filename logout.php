<?php
session_start(); // 1. Localizar la sesión actual

$_SESSION = array(); // 2. Limpiar todas las variables de sesión

// 3. Si se desea destruir la cookie de sesión también (opcional pero recomendado)
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );
}

session_destroy(); // 4. Destruir la sesión en el servidor

// 5. Redirigir al inicio o al login
header("Location: index.php");
exit;
