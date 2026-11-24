<x-store-layout
    title="Marcas — Zapatillas"
    :styles="['marcas.css']"
    :nav="$nav"
>
        <!-- ENCABEZADO DE MARCAS -->
        <section class="page-hero">
            <div class="container page-hero-inner">
                <div>
                    <p class="section-kicker">FIRMAS OFICIALES</p>
                    <h1 class="page-title">Nuestras marcas</h1>
                    <p class="page-subtitle">
                        Trabajamos con las marcas más reconocidas del mundo sneaker. Elige tu firma favorita y explora sus modelos disponibles.
                    </p>
                </div>
                <div class="page-stat-pill">
                    <span class="stat-dot"></span>
                    {{ $brands->count() }} {{ $brands->count() === 1 ? 'marca disponible' : 'marcas disponibles' }}
                </div>
            </div>
        </section>

        <!-- TARJETAS RESUMEN DE MARCAS -->
        <section class="page-section brands-overview">
            <div class="container">
                <div class="brand-carousel">
                    <button type="button" class="brand-carousel-btn brand-carousel-prev" aria-label="Marcas anteriores">
                        <i class="fa-solid fa-chevron-left"></i>
                    </button>

                    <div class="brand-showcase-grid brand-carousel-track">
                        <?php foreach ($brands as $indice => $brand): ?>
                            <div class="brand-showcase-card">
                                <div class="brand-showcase-top">
                                    <span class="brand-index">{{ str_pad((string) ($indice + 1), 2, '0', STR_PAD_LEFT) }}</span>
                                    <span class="brand-count-badge">
                                        {{ $brand->products->count() }} {{ $brand->products->count() === 1 ? 'modelo' : 'modelos' }}
                                    </span>
                                </div>

                                <h2 class="brand-showcase-name brand-title-logo">
                                    <?php if ($brand->logoUrl()): ?>
                                        <img src="{{ $brand->logoUrl() }}" alt="Logo {{ $brand->nombre }}" class="brand-logo-img">
                                    <?php endif; ?>
                                    <span>{{ $brand->nombre }}</span>
                                </h2>

                                <div class="brand-showcase-actions">
                                    <a href="#marca-{{ $brand->id }}" class="brand-jump-link">Ver modelos aquí</a>
                                    <a href="{{ route('tienda', ['marca' => $brand->nombre]) }}" class="btn btn-primario btn-sm">
                                        Filtrar catálogo <i class="fa-solid fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <button type="button" class="brand-carousel-btn brand-carousel-next" aria-label="Siguientes marcas">
                        <i class="fa-solid fa-chevron-right"></i>
                    </button>
                </div>
            </div>
        </section>

        <!-- PRODUCTOS AGRUPADOS POR MARCA -->
        <?php foreach ($brands as $brand): ?>
            <section class="brand-products-section" id="marca-{{ $brand->id }}">
                <div class="container">
                    <div class="section-header">
                        <div>
                            <p class="section-kicker">COLECCIÓN {{ strtoupper($brand->nombre) }}</p>
                            <h2 class="section-title brand-title-logo">
                                <?php if ($brand->logoUrl()): ?>
                                    <img src="{{ $brand->logoUrl() }}" alt="Logo {{ $brand->nombre }}" class="brand-logo-img brand-logo-lg">
                                <?php endif; ?>
                                <span>{{ $brand->nombre }}</span>
                            </h2>
                        </div>
                        <a href="{{ route('tienda', ['marca' => $brand->nombre]) }}" class="section-link">
                            Ver todo de {{ $brand->nombre }} <i class="fa-solid fa-arrow-up-right-from-square"></i>
                        </a>
                    </div>

                    <?php if ($brand->products->isEmpty()): ?>
                        <div class="empty-box">
                            <p>No hay zapatillas disponibles de {{ $brand->nombre }} por ahora.</p>
                        </div>
                    <?php else: ?>
                        <div class="product-grid">
                            <?php foreach ($brand->products as $product): ?>
                                @include('partials.product-card', ['product' => $product])
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </section>
        <?php endforeach; ?>
</x-store-layout>
