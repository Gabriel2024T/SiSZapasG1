<?php
$tallasDisponibles = '';
if (!empty($conAtributosFiltro) && $product->relationLoaded('sizes')) {
    $tallasDisponibles = $product->sizes
        ->where('stock', '>', 0)
        ->pluck('talla')
        ->implode(',');
}
$textoBoton = $textoBoton ?? 'Ver producto';
$iconoBoton = $iconoBoton ?? 'fa-plus';
?>
<article
    class="product-card"
    <?php if (!empty($conAtributosFiltro)): ?>
        data-id="{{ $product->id }}"
        data-nombre="{{ $product->nombre }}"
        data-sku="{{ $product->sku }}"
        data-marca="{{ $product->brand->nombre }}"
        data-categoria="{{ $product->category->nombre }}"
        data-tallas="{{ $tallasDisponibles }}"
        data-precio="{{ number_format((float) $product->precio, 2, '.', '') }}"
    <?php endif; ?>
>
    <a href="{{ route('tienda.producto', $product) }}" class="product-media">
        <?php if ($product->imagen): ?>
            <img src="{{ asset('storage/' . $product->imagen) }}" alt="{{ $product->nombre }}" loading="lazy">
        <?php else: ?>
            <div class="product-placeholder">
                <i class="fa-solid fa-shoe-prints"></i>
                <span>{{ $product->brand->nombre }}</span>
                <small>{{ $product->sku }}</small>
            </div>
        <?php endif; ?>

        <?php if ($product->tieneDescuento()): ?>
            <span class="product-badge oferta">-{{ $product->porcentajeDescuento() }}%</span>
        <?php elseif (!empty($etiquetaPersonalizada)): ?>
            <span class="product-badge nuevo">{{ $etiquetaPersonalizada }}</span>
        <?php elseif ($product->destacado): ?>
            <span class="product-badge">Destacada</span>
        <?php endif; ?>

        <span class="product-arrow"><i class="fa-solid fa-arrow-up-right-from-square"></i></span>
    </a>

    <div class="product-info">
        <div class="product-meta">
            <span class="product-brand">{{ $product->brand->nombre }}</span>
            <div class="product-prices">
                <?php if ($product->tieneDescuento()): ?>
                    <del class="price-old">S/ {{ number_format((float) $product->precio_anterior, 2) }}</del>
                <?php endif; ?>
                <span class="product-price">S/ {{ number_format((float) $product->precio, 2) }}</span>
            </div>
        </div>

        <h3 class="product-name">
            <a href="{{ route('tienda.producto', $product) }}">{{ $product->nombre }}</a>
        </h3>

        <?php if (!empty($mostrarAhorro) && $product->tieneDescuento()): ?>
            <div class="product-submeta">
                <span class="product-category">{{ $product->category->nombre }}</span>
                <span class="savings-tag">
                    Ahorras S/ {{ number_format((float) $product->precio_anterior - (float) $product->precio, 2) }}
                </span>
            </div>
        <?php elseif (!empty($mostrarStock)): ?>
            <div class="product-submeta">
                <span class="product-category">{{ $product->category->nombre }}</span>
                <span class="product-stock">
                    <span class="stock-dot"></span>
                    {{ (int) ($product->stock_total ?? 0) > 0 ? 'Disponible' : 'Agotado' }}
                </span>
            </div>
        <?php else: ?>
            <p class="product-category">{{ $product->category->nombre }}</p>
        <?php endif; ?>

        <a href="{{ route('tienda.producto', $product) }}" class="btn-producto">
            <span>{{ $textoBoton }}</span>
            <i class="fa-solid {{ $iconoBoton }}"></i>
        </a>
    </div>
</article>
