<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$auth = $_SESSION['login'] ?? false;


$cantidad = $_SESSION['contador_carrito'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Electro Shop</title>
    <link rel="stylesheet" href="/build/css/app.css">
    <!-- Reemplaza la línea vacía por esta -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

    <script src="https://kit.fontawesome.com/a86cc3a842.js" crossorigin="anonymous"></script>
    <script src="carrito.js" defer></script>
</head>

<body>
    <header>
        <div class="container-header">
            <div class="logo">
                <a href="index.php">
                    <i class="fa-solid fa-shop"></i>
                    <h3>ElectroShop</h3>
                </a>
            </div>
            <div class="header-search">
                <div class="search-container">
                    <span class="search-icon"><i class="fa-solid fa-magnifying-glass"></i></span>
                    <input type="text" class="search-input" placeholder="Buscar electrodomésticos...">
                </div>
            </div>

            <div class="container-buttons">

                <div class="button">
                    <a href="carrito.php">
                        <i class="fa-solid fa-cart-shopping"></i>
                        <p>Carrito</p>
                        <span id="contador_carrito" class="<?php echo ($cantidad > 0) ? 'contador' : ''; ?>">
                            <?php echo ($cantidad > 0) ? $cantidad : ''; ?>
                        </span>
                    </a>
                </div>
                <?php if ($auth): ?>
                    <div class="button">
                        <a href="logout.php">
                            <i class="fa-solid fa-circle-user"></i>
                            <p>Cerrar Sesión</p>
                        </a>
                    </div>
                <?php else: ?>
                    <div class="button">
                        <a href="sesion.php">
                            <i class="fa-solid fa-circle-user"></i>
                            <p>Iniciar Sesión</p>
                        </a>
                    </div>
                <?php endif; ?>
            </div> <!-- Cierre de container-buttons -->
        </div> <!-- Cierre de container-header -->
    </header>