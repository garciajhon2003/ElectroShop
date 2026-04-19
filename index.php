<?php

require 'includes/funciones.php';
incluirTemplate('header');

?>
<main>
    <section class="container-cover cover-img">
        <div class="cover-text">
            <h1>Los mejores electrodomésticos</h1>
            <p>Encuentra las mejores ofertas en electrodomésticos de las marcas más reconocidas. Calidad garantizada
                y envío gratis en pedidos superiores a €50.</p>
        </div>
    </section>

    <div class="containers">
        <?php
        include 'includes/templates/productos.php';
        ?>
    </div>
</main>

</body>

</html>