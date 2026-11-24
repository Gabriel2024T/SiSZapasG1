<x-store-layout
    title="Catálogo — Zapatillas"
    :styles="['catalogo.css']"
    :scripts="['store-catalog.js']"
    :nav="$nav"
>
        <!-- ENCABEZADO DEL CATÁLOGO -->
        <section class="page-hero">
            <div class="container page-hero-inner">
                <div>
                    <p class="section-kicker">TIENDA OFICIAL</p>
                    <h1 class="page-title">Catálogo de zapatillas</h1>
                    <p class="page-subtitle">
                        Explora nuestra colección completa de Nike, Jordan, Adidas, Puma y New Balance con stock real por talla.
                    </p>
                </div>
                <div class="page-stat-pill">
                    <span class="stat-dot"></span>
                    <span id="catalogTotal">
                        {{ $products->count() }} {{ $products->count() === 1 ? 'modelo disponible' : 'modelos disponibles' }}
                    </span>
                </div>
            </div>
        </section>

        <!-- FILTROS Y CUADRÍCULA DE PRODUCTOS -->
        <section class="page-section">
            <div class="container">

                <!-- Barra de filtros (controlada por public/js/store-catalog.js) -->
                <div class="catalog-filters">
                    <div class="filter-field filter-search">
                        <label for="filtroBuscar">Buscar</label>
                        <div class="filter-input-wrap">
                            <i class="fa-solid fa-magnifying-glass"></i>
                            <input id="filtroBuscar" type="search" placeholder="Buscar por nombre o código...">
                        </div>
                    </div>

                    <div class="filter-field">
                        <label for="filtroMarca">Marca</label>
                        <select id="filtroMarca">
                            <option value="">Todas las marcas</option>
                            <?php foreach ($brands as $brand): ?>
                                <option value="{{ $brand->nombre }}">{{ $brand->nombre }}</option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="filter-field">
                        <label for="filtroCategoria">Categoría</label>
                        <select id="filtroCategoria">
                            <option value="">Todas las categorías</option>
                            <?php foreach ($categories as $category): ?>
                                <option value="{{ $category->nombre }}">{{ $category->nombre }}</option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="filter-field">
                        <label for="filtroTalla">Talla</label>
                        <select id="filtroTalla">
                            <option value="">Cualquier talla</option>
                            <?php foreach ($tallas as $talla): ?>
                                <option value="{{ $talla }}">Talla {{ $talla }}</option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="filter-field">
                        <label for="filtroOrden">Ordenar por</label>
                        <select id="filtroOrden">
                            <option value="nuevos">Más recientes</option>
                            <option value="precio_asc">Precio: menor a mayor</option>
                            <option value="precio_desc">Precio: mayor a menor</option>
                            <option value="nombre_asc">Nombre: A – Z</option>
                            <option value="nombre_desc">Nombre: Z – A</option>
                        </select>
                    </div>
                </div>

                <div class="catalog-toolbar">
                    <span class="catalog-count" id="catalogCount">Mostrando {{ $products->count() }} zapatillas</span>
                    <button type="button" id="btnLimpiarFiltros" class="btn-limpiar">
                        <i class="fa-solid fa-rotate-left"></i> Limpiar filtros
                    </button>
                </div>

                <!-- CUADRÍCULA DE PRODUCTOS (usa partials/product-card.blade.php) -->
                <div class="product-grid" id="catalogGrid">
                    <?php foreach ($products as $product): ?>
                        @include('partials.product-card', [
                            'product' => $product,
                            'conAtributosFiltro' => true,
                            'mostrarStock' => true,
                            'textoBoton' => 'Ver detalle y comprar',
                            'iconoBoton' => 'fa-arrow-right',
                        ])
                    <?php endforeach; ?>
                </div>

                <!-- Mensaje cuando no hay coincidencias -->
                <div class="empty-box" id="catalogEmpty" <?php echo $products->isNotEmpty() ? 'hidden' : ''; ?>>
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <h3>No encontramos zapatillas con esos filtros</h3>
                    <p>Prueba cambiando la marca, categoría o búsqueda.</p>
                    <button type="button" id="btnResetVacio" class="btn btn-primario">Ver todo el catálogo</button>
                </div>

            </div>
        </section>
</x-store-layout>
