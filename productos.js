document.querySelectorAll('.btn-filtro').forEach(boton => {
    boton.addEventListener('click', function () {
        const categoriaId = this.getAttribute('data-id');
        const contenedor = document.querySelector('.products');

        // Mostramos un mensaje de carga opcional
        contenedor.style.opacity = '0.5';

        const datos = new FormData();
        datos.append('categoria_id', categoriaId);

        fetch('includes/templates/productos.php', {
            method: 'POST',
            body: datos
        })
            .then(response => response.text())
            .then(html => {
                contenedor.innerHTML = html;
                // Buscamos el nuevo total que vino de la base de datos
                const nuevoTotalElemento = contenedor.querySelector('#nuevo-total-ajax');
                const tituloContador = document.getElementById('contador-productos');

                if (nuevoTotalElemento && tituloContador) {
                    const cantidad = nuevoTotalElemento.textContent;
                    tituloContador.textContent = `${cantidad} productos encontrados`;
                    // Opcional: Borrar el span para que no ensucie el HTML
                    nuevoTotalElemento.remove();
                }
                contenedor.style.opacity = '1';
            })
            .catch(error => console.error('Error:', error));
    });
});