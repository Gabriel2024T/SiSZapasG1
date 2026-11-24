document.addEventListener('DOMContentLoaded', function () {
    const grid = document.getElementById('catalogGrid');
    if (!grid) return;

    const inputBuscar = document.getElementById('filtroBuscar');
    const selectMarca = document.getElementById('filtroMarca');
    const selectCategoria = document.getElementById('filtroCategoria');
    const selectTalla = document.getElementById('filtroTalla');
    const selectOrden = document.getElementById('filtroOrden');
    const btnLimpiar = document.getElementById('btnLimpiarFiltros');
    const btnResetVacio = document.getElementById('btnResetVacio');
    const textoContador = document.getElementById('catalogCount');
    const textoTotal = document.getElementById('catalogTotal');
    const cajaVacia = document.getElementById('catalogEmpty');

    const tarjetas = Array.from(grid.querySelectorAll('.product-card'));

    // Leer parámetros de la URL (ej: /tienda?marca=Nike o /tienda?search=Samba)
    const params = new URLSearchParams(window.location.search);
    if (params.get('search') && inputBuscar) inputBuscar.value = params.get('search');
    if (params.get('marca') && selectMarca) selectMarca.value = params.get('marca');
    if (params.get('categoria') && selectCategoria) selectCategoria.value = params.get('categoria');
    if (params.get('talla') && selectTalla) selectTalla.value = params.get('talla');
    if (params.get('orden') && selectOrden) selectOrden.value = params.get('orden');

    function aplicarFiltros() {
        const texto = inputBuscar ? inputBuscar.value.trim().toLowerCase() : '';
        const marca = selectMarca ? selectMarca.value : '';
        const categoria = selectCategoria ? selectCategoria.value : '';
        const talla = selectTalla ? selectTalla.value : '';
        const orden = selectOrden ? selectOrden.value : 'nuevos';

        tarjetas.sort(function (a, b) {
            const precioA = parseFloat(a.dataset.precio);
            const precioB = parseFloat(b.dataset.precio);
            const nombreA = a.dataset.nombre.toLowerCase();
            const nombreB = b.dataset.nombre.toLowerCase();
            const idA = parseInt(a.dataset.id, 10);
            const idB = parseInt(b.dataset.id, 10);

            if (orden === 'precio_asc') return precioA - precioB;
            if (orden === 'precio_desc') return precioB - precioA;
            if (orden === 'nombre_asc') return nombreA.localeCompare(nombreB);
            if (orden === 'nombre_desc') return nombreB.localeCompare(nombreA);
            return idB - idA;
        });

        let visibles = 0;

        tarjetas.forEach(function (card) {
            const nombre = card.dataset.nombre.toLowerCase();
            const sku = (card.dataset.sku || '').toLowerCase();
            const tallas = (card.dataset.tallas || '').split(',');

            const coincideTexto = texto === '' || nombre.includes(texto) || sku.includes(texto);
            const coincideMarca = marca === '' || card.dataset.marca === marca;
            const coincideCategoria = categoria === '' || card.dataset.categoria === categoria;
            const coincideTalla = talla === '' || tallas.includes(talla);

            const mostrar = coincideTexto && coincideMarca && coincideCategoria && coincideTalla;
            card.hidden = !mostrar;
            grid.appendChild(card);

            if (mostrar) visibles++;
        });

        if (textoContador) {
            textoContador.textContent = 'Mostrando ' + visibles + ' de ' + tarjetas.length + ' zapatillas';
        }
        if (textoTotal) {
            textoTotal.textContent = visibles + (visibles === 1 ? ' modelo disponible' : ' modelos disponibles');
        }
        if (cajaVacia) {
            cajaVacia.hidden = visibles > 0;
        }
    }

    function limpiarFiltros() {
        if (inputBuscar) inputBuscar.value = '';
        if (selectMarca) selectMarca.value = '';
        if (selectCategoria) selectCategoria.value = '';
        if (selectTalla) selectTalla.value = '';
        if (selectOrden) selectOrden.value = 'nuevos';
        aplicarFiltros();
    }

    if (inputBuscar) inputBuscar.addEventListener('input', aplicarFiltros);
    if (selectMarca) selectMarca.addEventListener('change', aplicarFiltros);
    if (selectCategoria) selectCategoria.addEventListener('change', aplicarFiltros);
    if (selectTalla) selectTalla.addEventListener('change', aplicarFiltros);
    if (selectOrden) selectOrden.addEventListener('change', aplicarFiltros);

    if (btnLimpiar) btnLimpiar.addEventListener('click', limpiarFiltros);
    if (btnResetVacio) btnResetVacio.addEventListener('click', limpiarFiltros);

    aplicarFiltros();
});
