// Evitar destello sin estilos (FOUC) al cambiar entre el panel y la tienda pública
document.addEventListener('livewire:navigate', function (event) {
    const destino = event.detail && event.detail.url ? event.detail.url : null;
    if (!destino) return;

    const ruta = destino.pathname;
    const esPaginaHtmlTienda = ['/', '/tienda', '/tienda/marcas', '/ofertas', '/contacto'].includes(ruta);
    const esCualquierRutaTienda = esPaginaHtmlTienda || ruta.startsWith('/tienda/') || ruta === '/carrito';
    const estaEnTienda = document.body.classList.contains('store-body');

    if (esPaginaHtmlTienda || (!estaEnTienda && esCualquierRutaTienda)) {
        event.preventDefault();
        window.location.assign(destino.href);
    }
});

// Manejo de vista previa y eliminación de imagen en el formulario de zapatillas
document.addEventListener('click', function (event) {
    const boton = event.target.closest('#btnEliminarFotoProducto');
    if (!boton) return;

    const seccion = document.getElementById('seccionFotoProducto');
    const bloque = document.getElementById('bloqueFotoProducto');
    const preview = document.getElementById('previewFotoProducto');
    const inputEliminar = document.getElementById('inputEliminarImagen');
    const aviso = document.getElementById('avisoImagenEliminada');
    const inputArchivo = seccion ? seccion.querySelector('input[type="file"]') : null;

    if (bloque) bloque.hidden = true;
    if (preview) preview.removeAttribute('src');
    if (inputArchivo) inputArchivo.value = '';
    if (aviso) aviso.hidden = false;

    if (inputEliminar) {
        inputEliminar.value = '1';
        inputEliminar.dispatchEvent(new Event('input', { bubbles: true }));
    }
});

document.addEventListener('change', function (event) {
    const seccion = event.target.closest('#seccionFotoProducto');
    if (!seccion || event.target.type !== 'file') return;

    const archivo = event.target.files[0];
    const bloque = document.getElementById('bloqueFotoProducto');
    const preview = document.getElementById('previewFotoProducto');
    const inputEliminar = document.getElementById('inputEliminarImagen');
    const aviso = document.getElementById('avisoImagenEliminada');

    if (archivo && preview && bloque) {
        preview.src = URL.createObjectURL(archivo);
        bloque.hidden = false;
    }

    if (aviso) aviso.hidden = true;

    if (inputEliminar) {
        inputEliminar.value = '0';
        inputEliminar.dispatchEvent(new Event('input', { bubbles: true }));
    }
});
