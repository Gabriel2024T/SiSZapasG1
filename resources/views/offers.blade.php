<x-store-layout
    title="Ofertas — Zapatillas"
    :styles="['ofertas.css']"
    :nav="$nav"
>
        <!-- ENCABEZADO DE OFERTAS -->
        <section class="page-hero page-hero-dark">
            <div class="container page-hero-inner">
                <div>
                    <p class="section-kicker kicker-lima">PROMOCIONES REALES</p>
                    <h1 class="page-title">Ofertas de temporada</h1>
                    <p class="page-subtitle">
                        Zapatillas seleccionadas con descuento real en tienda. Stock limitado por talla hasta agotar existencias.
                    </p>
                </div>

                <?php if ($products->isNotEmpty()): ?>
                    <div class="offer-highlight-box">
                        <span class="offer-highlight-label">HASTA</span>
                        <strong class="offer-highlight-value">-{{ $maxDiscount }}%</strong>
                        <span class="offer-highlight-meta">
                            {{ $products->count() }} {{ $products->count() === 1 ? 'modelo en oferta' : 'modelos en oferta' }}
                        </span>
                    </div>
                <?php endif; ?>
            </div>
        </section>

        <!-- PRODUCTOS EN OFERTA -->
        <section class="page-section">
            <div class="container">
                <div class="section-header">
                    <div>
                        <p class="section-kicker">PRECIOS REBAJADOS</p>
                        <h2 class="section-title">Ahorra en tus próximos pares</h2>
                    </div>
                    <a href="{{ route('tienda') }}" class="section-link">
                        Ver todo el catálogo <i class="fa-solid fa-arrow-up-right-from-square"></i>
                    </a>
                </div>

                <?php if ($products->isEmpty()): ?>
                    <div class="empty-box">
                        <i class="fa-solid fa-tag"></i>
                        <h3>Por ahora no hay promociones activas</h3>
                        <p>Vuelve pronto o explora todos nuestros modelos disponibles en el catálogo.</p>
                        <a href="{{ route('tienda') }}" class="btn btn-primario">Ir al catálogo</a>
                    </div>
                <?php else: ?>
                    <div class="product-grid">
                        <?php foreach ($products as $product): ?>
                            @include('partials.product-card', [
                                'product' => $product,
                                'mostrarAhorro' => true,
                                'textoBoton' => 'Aprovechar oferta',
                                'iconoBoton' => 'fa-arrow-right',
                            ])
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </section>
</x-store-layout>
