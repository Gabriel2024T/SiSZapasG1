<x-store-layout
    title="Zapatillas — Inicio"
    :styles="['inicio.css', 'marcas.css', 'categorias.css']"
    :nav="$nav"
>

        <!-- C. HERO PRINCIPAL (CARRUSEL PUBLICITARIO DINÁMICO) -->
        <section class="seccion-principal">
            <div class="container">
                <?php if ($banners->isNotEmpty()): ?>
                    <div class="hero-carousel" id="heroCarousel" aria-roledescription="carrusel" aria-label="Banners publicitarios">
                        <div class="hero-slides">
                            <?php foreach ($banners as $indice => $banner): ?>
                                <?php $destino = $banner->destinoUrl(); ?>
                                <article
                                    class="hero-slide {{ $indice === 0 ? 'active' : '' }}"
                                    data-duration="{{ $banner->duracion_segundos }}"
                                    aria-hidden="{{ $indice === 0 ? 'false' : 'true' }}"
                                >
                                    <a href="{{ $destino }}" class="hero-slide-media" aria-label="{{ $banner->titulo }}">
                                        <img
                                            src="{{ $banner->imagenUrl() }}"
                                            alt="{{ $banner->titulo }}"
                                            class="hero-slide-img"
                                            <?php echo $indice === 0 ? '' : 'loading="lazy"'; ?>
                                        >
                                    </a>

                                    <div class="hero-slide-overlay">
                                        <div class="hero-slide-content">
                                            <p class="hero-slide-kicker">ZAPATILLAS · CAMPAÑA DESTACADA</p>
                                            <h1 class="hero-slide-title">{{ $banner->titulo }}</h1>

                                            <?php if ($banner->subtitulo): ?>
                                                <p class="hero-slide-desc">{{ $banner->subtitulo }}</p>
                                            <?php endif; ?>

                                            <?php if ($banner->texto_boton): ?>
                                                <div class="hero-slide-actions">
                                                    <a href="{{ $destino }}" class="btn btn-banner-cta">
                                                        {{ $banner->texto_boton }} <i class="fa-solid fa-arrow-right"></i>
                                                    </a>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </article>
                            <?php endforeach; ?>
                        </div>

                        <?php if ($banners->count() > 1): ?>
                            <button type="button" class="hero-nav-btn hero-nav-prev" id="heroPrev" aria-label="Banner anterior">
                                <i class="fa-solid fa-chevron-left"></i>
                            </button>
                            <button type="button" class="hero-nav-btn hero-nav-next" id="heroNext" aria-label="Siguiente banner">
                                <i class="fa-solid fa-chevron-right"></i>
                            </button>

                            <div class="hero-dots" id="heroDots" role="tablist" aria-label="Seleccionar banner">
                                <?php foreach ($banners as $indice => $banner): ?>
                                    <button
                                        type="button"
                                        class="hero-dot {{ $indice === 0 ? 'active' : '' }}"
                                        data-slide="{{ $indice }}"
                                        aria-label="Ver banner {{ $indice + 1 }}: {{ $banner->titulo }}"
                                        aria-selected="{{ $indice === 0 ? 'true' : 'false' }}"
                                    ></button>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php else: ?>
                    <!-- Presentación alternativa cuando no hay banners activos -->
                    <div class="hero-fallback">
                        <p class="hero-eyebrow">COLECCIÓN 2026 · TIENDA OFICIAL</p>
                        <h1 class="hero-titulo">Muévete a tu manera.</h1>
                        <p class="hero-descripcion">
                            Encuentra las siluetas más buscadas de Nike, Jordan, Adidas, Puma y New Balance.
                            Stock real por talla, pago seguro y despacho rápido a todo el Perú.
                        </p>
                        <div class="hero-acciones">
                            <a href="{{ route('tienda') }}" class="btn btn-primario">
                                Explorar catálogo <i class="fa-solid fa-arrow-right"></i>
                            </a>
                            <a href="{{ route('ofertas') }}" class="btn btn-secundario">Ver ofertas</a>
                        </div>
                    </div>
                <?php endif; ?>

                <ul class="hero-beneficios hero-beneficios-strip">
                    <li>
                        <strong>100% Originales</strong>
                        <span>Garantía oficial</span>
                    </li>
                    <li>
                        <strong>Tallas 36 – 45</strong>
                        <span>Stock en tiempo real</span>
                    </li>
                    <li>
                        <strong>Yape / Tarjeta</strong>
                        <span>O pago contra entrega</span>
                    </li>
                </ul>
            </div>
        </section>

        <!-- D. SECCIÓN DE MARCAS -->
        <section class="seccion-marcas" id="marcas">
            <div class="container">
                <div class="section-header">
                    <div>
                        <p class="section-kicker">MARCAS OFICIALES</p>
                        <h2 class="section-title">Las firmas que marcan el ritmo</h2>
                    </div>
                    <a href="{{ route('tienda.marcas') }}" class="section-link">
                        Ver todas <i class="fa-solid fa-arrow-up-right-from-square"></i>
                    </a>
                </div>

                <div class="brand-carousel">
                    <button type="button" class="brand-carousel-btn brand-carousel-prev" id="brandPrev" aria-label="Marcas anteriores">
                        <i class="fa-solid fa-chevron-left"></i>
                    </button>

                    <div class="brand-grid brand-carousel-track" id="brandCarouselTrack">
                        <?php foreach ($brands as $brand): ?>
                            <a href="{{ route('tienda', ['marca' => $brand->nombre]) }}" class="brand-card">
                                <span class="brand-name">
                                    <?php if ($brand->logoUrl()): ?>
                                        <img src="{{ $brand->logoUrl() }}" alt="Logo {{ $brand->nombre }}" class="brand-card-logo">
                                    <?php endif; ?>
                                    <span>{{ $brand->nombre }}</span>
                                </span>
                                <span class="brand-meta">
                                    {{ $brand->products_count }} {{ $brand->products_count === 1 ? 'modelo' : 'modelos' }}
                                    <i class="fa-solid fa-arrow-right"></i>
                                </span>
                            </a>
                        <?php endforeach; ?>
                    </div>

                    <button type="button" class="brand-carousel-btn brand-carousel-next" id="brandNext" aria-label="Siguientes marcas">
                        <i class="fa-solid fa-chevron-right"></i>
                    </button>
                </div>
            </div>
        </section>

        <!-- E. PRODUCTOS DESTACADOS -->
        <section class="seccion-destacados" id="destacados">
            <div class="container">
                <div class="section-header">
                    <div>
                        <p class="section-kicker">SELECCIÓN ZAPATILLAS</p>
                        <h2 class="section-title">Favoritos de la temporada</h2>
                    </div>
                    <a href="{{ route('tienda') }}" class="section-link">
                        Explorar todos <i class="fa-solid fa-arrow-up-right-from-square"></i>
                    </a>
                </div>

                <div class="product-grid">
                    <?php foreach ($featuredProducts as $product): ?>
                        @include('partials.product-card', ['product' => $product])
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- F. SECCIÓN DE CATEGORÍAS (CARRUSEL HORIZONTAL) -->
        <section class="seccion-categorias" id="categorias">
            <div class="container">
                <div class="section-header">
                    <div>
                        <p class="section-kicker">ENCUENTRA TU RITMO</p>
                        <h2 class="section-title">Hechas para moverse</h2>
                    </div>
                    <a href="{{ route('tienda') }}" class="section-link">
                        Ver categorías <i class="fa-solid fa-arrow-up-right-from-square"></i>
                    </a>
                </div>

                <div class="brand-carousel">
                    <button type="button" class="brand-carousel-btn brand-carousel-prev" aria-label="Categorías anteriores">
                        <i class="fa-solid fa-chevron-left"></i>
                    </button>

                    <div class="category-grid brand-carousel-track">
                        <?php foreach ($categories as $category): ?>
                            <a href="{{ route('tienda', ['categoria' => $category->nombre]) }}" class="category-card">
                                <div class="category-media">
                                    <img
                                        src="{{ $category->imagen_portada }}"
                                        alt="Categoría {{ $category->nombre }}"
                                        class="category-img"
                                        loading="lazy"
                                    >
                                </div>

                                <div class="category-body">
                                    <div>
                                        <h3 class="category-name">{{ $category->nombre }}</h3>
                                        <span class="category-count {{ $category->products_count === 0 ? 'category-count-empty' : '' }}">
                                            <?php if ($category->products_count > 0): ?>
                                                {{ $category->products_count }} {{ $category->products_count === 1 ? 'producto disponible' : 'productos disponibles' }}
                                            <?php else: ?>
                                                Sin productos disponibles
                                            <?php endif; ?>
                                        </span>
                                    </div>
                                    <span class="category-arrow" aria-hidden="true">
                                        <i class="fa-solid fa-arrow-right"></i>
                                    </span>
                                </div>
                            </a>
                        <?php endforeach; ?>
                    </div>

                    <button type="button" class="brand-carousel-btn brand-carousel-next" aria-label="Siguientes categorías">
                        <i class="fa-solid fa-chevron-right"></i>
                    </button>
                </div>
            </div>
        </section>

        <!-- G. BANNER PROMOCIONAL -->
        <section class="promo-banner">
            <div class="promo-grid">
                <div class="promo-media">
                    <img src="/images/banner-calle.jpg" alt="Zapatillas urbanas en cancha" loading="lazy">
                </div>

                <div class="promo-contenido" id="promoSlider">
                    <div class="promo-slide active">
                        <p class="section-kicker">NOVEDADES · 01 / 03</p>
                        <h2 class="promo-titulo">La calle es tu escenario.</h2>
                        <p class="promo-texto">Una silueta nueva. La misma libertad de moverte como quieras todos los días.</p>
                        <a href="{{ route('tienda') }}" class="btn btn-primario">
                            Conoce lo nuevo <i class="fa-solid fa-arrow-up-right-from-square"></i>
                        </a>
                    </div>

                    <div class="promo-slide">
                        <p class="section-kicker">RENDIMIENTO · 02 / 03</p>
                        <h2 class="promo-titulo">Ligereza en cada paso.</h2>
                        <p class="promo-texto">Amortiguación reactiva y agarre firme diseñados para correr y entrenar sin pausas.</p>
                        <a href="{{ route('tienda', ['categoria' => 'Running']) }}" class="btn btn-primario">
                            Explorar running <i class="fa-solid fa-arrow-up-right-from-square"></i>
                        </a>
                    </div>

                    <div class="promo-slide">
                        <p class="section-kicker">PROMOCIONES · 03 / 03</p>
                        <h2 class="promo-titulo">Descuentos de temporada.</h2>
                        <p class="promo-texto">Modelos seleccionados con rebajas reales y stock listo para envío inmediato.</p>
                        <a href="{{ route('ofertas') }}" class="btn btn-primario">
                            Ver ofertas <i class="fa-solid fa-arrow-up-right-from-square"></i>
                        </a>
                    </div>

                    <div class="promo-controls">
                        <div class="promo-buttons">
                            <button type="button" class="promo-nav-btn" id="promoPrev" aria-label="Anterior">
                                <i class="fa-solid fa-arrow-left"></i>
                            </button>
                            <button type="button" class="promo-nav-btn" id="promoNext" aria-label="Siguiente">
                                <i class="fa-solid fa-arrow-right"></i>
                            </button>
                        </div>
                        <span class="promo-counter" id="promoCounter">01 — 03</span>
                    </div>
                </div>
            </div>
        </section>

        <!-- H. NOVEDADES -->
        <section class="seccion-novedades" id="novedades">
            <div class="container">
                <div class="section-header">
                    <div>
                        <p class="section-kicker">RECIÉN LLEGADOS</p>
                        <h2 class="section-title">Novedades en tienda</h2>
                    </div>
                    <a href="{{ route('tienda') }}" class="section-link">
                        Ver novedades <i class="fa-solid fa-arrow-up-right-from-square"></i>
                    </a>
                </div>

                <div class="product-grid">
                    <?php foreach ($newProducts as $product): ?>
                        @include('partials.product-card', [
                            'product' => $product,
                            'etiquetaPersonalizada' => 'Nuevo',
                        ])
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- CONTACTO Y BENEFICIOS -->
        <section class="seccion-contacto">
            <div class="container">
                <div class="contacto-grid">
                    <div class="contacto-item">
                        <i class="fa-solid fa-truck-fast"></i>
                        <h3>Envíos a todo el Perú</h3>
                        <p>Entregas en 24–48 horas en Lima Metropolitana y envíos seguros a provincias.</p>
                    </div>
                    <div class="contacto-item">
                        <i class="fa-solid fa-arrows-rotate"></i>
                        <h3>Cambios sin complicaciones</h3>
                        <p>Si la talla no te queda perfecta, gestionamos el cambio dentro de los 30 días.</p>
                    </div>
                    <div class="contacto-item">
                        <i class="fa-regular fa-comments"></i>
                        <h3>Atención directa</h3>
                        <p>Escríbenos desde nuestra <a href="{{ route('contacto') }}" class="inline-link">página de contacto</a> o a <strong>{{ $contacto['correo'] }}</strong>.</p>
                    </div>
                </div>
            </div>
        </section>

</x-store-layout>
