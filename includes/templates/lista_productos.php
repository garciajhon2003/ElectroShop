  <?php while ($producto = mysqli_fetch_assoc($resultado)): ?>
      <div class="card">
          <div class="card-img">
              <a href="producto.php?id=<?php echo $producto['id']; ?>">
                  <img loading="lazy" src="imagenes/<?php echo $producto['imagen']; ?>" alt="producto">
              </a>
          </div>

          <div class="card-info">
              <p class="marca"><?php echo $producto['marca_nombre']; ?></p>
              <h2>
                  <a href="producto.php?id=<?php echo $producto['id']; ?>">
                      <?php echo $producto['nombre']; ?>
                  </a>
              </h2>
              <p class="calificacion"><i class="fa-solid fa-star"></i>4.7 <span>(445)</span></p>
              <div class="precio">
                  <span>599.99</span>
                  <p><?php echo $producto['precio']; ?></p>
              </div>
              <?php

                $stock = $producto['stock'];

                if ($stock == 0) {
                    $estado = "Agotado";
                    $clase = "rojo";
                } elseif ($stock <= 15) {
                    $estado = "Crítico";
                    $clase = "naranja";
                } elseif ($stock <= 50) {
                    $estado = "Medio";
                    $clase = "amarillo";
                } else {
                    $estado = "Alto";
                    $clase = "verde";
                }

                ?>
              <p class="stock <?php echo $clase ?>"><?php echo $estado ?></p>
              <button type="button" class="boton-carrito boton-fijo"
                  onclick="agregarAlCarrito(
                        '<?php echo $producto['id']; ?>',
                        '<?php echo $producto['imagen']; ?>', 
                        '<?php echo $producto['nombre']; ?>',
                        '<?php echo $producto['precio']; ?>',   
                        '<?php echo $producto['stock']; ?>', 
                        '<?php echo htmlspecialchars($producto['marca_nombre'], ENT_QUOTES); ?>')">
                  <i class="fa-solid fa-cart-shopping"></i> Agregar al carrito
              </button>
          </div>

      </div>

  <?php endwhile; ?>