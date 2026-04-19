function agregarAlCarrito(id, imagen, nombre, precio, stock, marca_nombre) {
    const datos = new FormData();
    datos.append('id', id);
    datos.append('imagen', imagen);
    datos.append('nombre', nombre);
    datos.append('precio', precio);
    datos.append('stock', stock);
    datos.append('marca_nombre', marca_nombre);

    fetch('includes/templates/cart.php', { method: 'POST', body: datos })
        .then(response => response.json()) // Cambiado a .json()
        .then(resultado => {
            if (resultado.status === 'success') {

                // 1. Actualizamos el número en el header
                actualizarContadorVisual(resultado.nuevoConteo);
            }
        })
        .catch(err => console.error("Error al agregar:", err));
}

function cambiar(id, accion) {
    const datos = new FormData();
    datos.append('id', id);
    datos.append('accion', accion);

    fetch('includes/templates/cart.php', {
        method: 'POST',
        body: datos
    })
        .then(response => response.json()) // Esperamos un JSON de vuelta
        .then(data => {
            // 1. Actualiza cantidad
            document.getElementById('cant-' + id).value = data.nuevaCantidad;

            // 2. Actualiza subtotal del producto
            document.getElementById('subtotal-' + id).innerText = '$' + data.subtotal.toFixed(2);

            // 3. ACTUALIZAR RESUMEN TOTAL (Factura)
            actualizarTotalFactura();

            // 4. Actualizar el contador visual
            actualizarContadorVisual(data.nuevoConteo)
        })
        .catch(error => console.error('Error:', error));
}

function vaciarCarrito() {
    const datos = new FormData();
    datos.append('accion', 'vaciar');
    fetch('includes/templates/cart.php', { method: 'POST', body: datos })
        .then(() => location.reload()); // Aquí sí recargamos para limpiar toda la vista
}

function actualizarTotalFactura() {
    let nuevoTotal = 0;
    // Buscamos todos los subtotales que tengan el ID que empieza con 'subtotal-'
    document.querySelectorAll('[id^="subtotal-"]').forEach(el => {
        nuevoTotal += parseFloat(el.innerText.replace('$', ''));
    });

    document.getElementById('resumen-subtotal').innerText = '$' + nuevoTotal.toFixed(2);
    document.getElementById('resumen-total').innerText = '$' + nuevoTotal.toFixed(2);
}

function actualizarContadorVisual(cantidad) {
    const contador = document.getElementById('contador_carrito');

    if (contador) {
        // 1. Si la cantidad es 0 o menos, limpiamos y ocultamos
        if (cantidad <= 0) {
            contador.textContent = "";
        } else {
            // 2. Si hay productos, mostramos y animamos
            contador.classList.add('contador');
            contador.textContent = cantidad;
            contador.classList.add('animar-bounce');
            setTimeout(() => contador.classList.remove('animar-bounce'), 300);
        }

        // 3. Sincronización con PHP (dentro del if para asegurar que el fetch ocurra)
        const datos = new FormData();
        datos.append('total', cantidad);

        fetch('includes/templates/cart.php', {
            method: 'POST',
            body: datos
        }).catch(err => console.error("Error al sincronizar sesión:", err));
    }
}

