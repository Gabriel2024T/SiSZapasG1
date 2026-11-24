<x-store-layout
    :title="$product->nombre . ' — Zapatillas'"
    :styles="['catalogo.css']"
    :scripts="['store-product.js']"
    :nav="$nav"
>
        <section class="page-section">
            <div class="container">
                <a href="{{ route('tienda') }}" class="detail-back-link">
                    <i class="fa-solid fa-arrow-left"></i> Volver al catálogo
                </a>

                <div class="product-detail-grid">
                    <!-- Imagen del producto -->
                    <div class="product-detail-media">
                        <?php if ($product->imagen): ?>
                            <img src="{{ asset('storage/' . $product->imagen) }}" alt="{{ $product->nombre }}">
                        <?php else: ?>
                            <div class="product-placeholder">
                                <i class="fa-solid fa-shoe-prints"></i>
                                <span>{{ $product->brand->nombre }}</span>
                                <small>{{ $product->sku }}</small>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Información y control de stock -->
                    <div class="product-detail-info">
                        <div>
                            <div class="detail-kicker">
                                {{ $product->brand->nombre }} · {{ $product->category->nombre }}
                            </div>
                            <h1 class="detail-title">{{ $product->nombre }}</h1>

                            <div class="detail-price-row">
                                <span class="detail-price">S/ {{ number_format((float) $product->precio, 2) }}</span>
                                <?php if ($product->tieneDescuento()): ?>
                                    <del class="detail-price-old">S/ {{ number_format((float) $product->precio_anterior, 2) }}</del>
                                <?php endif; ?>
                            </div>
                        </div>

                        <?php if (! $hayStock): ?>
                            <div class="detail-unavailable-banner" role="alert">
                                <i class="fa-solid fa-circle-xmark"></i>
                                <span>PRODUCTO NO DISPONIBLE</span>
                            </div>
                        <?php endif; ?>

                        <?php if ($errors->has('stock')): ?>
                            <div class="cart-alert-error">{{ $errors->first('stock') }}</div>
                        <?php endif; ?>

                        <?php if ($product->descripcion): ?>
                            <p class="detail-description">{{ $product->descripcion }}</p>
                        <?php endif; ?>

                        <form action="{{ route('carrito.agregar') }}" method="POST" class="detail-form" id="formAgregarCarrito">
                            <input type="hidden" name="_token" value="{{ csrf_token() }}">
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <input type="hidden" name="talla" id="inputTalla" value="{{ $tallaSeleccionada }}">

                            <div>
                                <span class="detail-label">Talla</span>
                                <div class="size-grid">
                                    <?php foreach ($tallas as $size): ?>
                                        <?php if ((int) $size->stock > 0): ?>
                                            <button
                                                type="button"
                                                class="size-option-btn {{ $tallaSeleccionada === (string) $size->talla ? 'active' : '' }}"
                                                data-talla="{{ $size->talla }}"
                                                data-stock="{{ (int) $size->stock }}"
                                            >
                                                {{ $size->talla }}
                                            </button>
                                        <?php else: ?>
                                            <button
                                                type="button"
                                                class="size-option-disabled"
                                                disabled
                                                aria-disabled="true"
                                                title="Talla sin stock"
                                            >
                                                {{ $size->talla }}
                                            </button>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                </div>

                                <?php if ($errors->has('talla')): ?>
                                    <div class="field-error">{{ $errors->first('talla') }}</div>
                                <?php endif; ?>

                                <div id="infoStockTalla" class="detail-stock-info" hidden></div>
                                <div id="avisoStockBajo" class="detail-low-stock" hidden></div>
                            </div>

                            <div>
                                <label for="inputCantidad" class="detail-label">Cantidad</label>
                                <input
                                    id="inputCantidad"
                                    name="cantidad"
                                    type="number"
                                    min="1"
                                    value="{{ $hayStock ? $cantidadInicial : 0 }}"
                                    class="detail-qty-input"
                                    <?php echo $hayStock ? 'required' : 'disabled'; ?>
                                >
                                <div id="avisoExcesoStock" class="field-error" hidden></div>
                                <?php if ($errors->has('cantidad')): ?>
                                    <div class="field-error">{{ $errors->first('cantidad') }}</div>
                                <?php endif; ?>
                            </div>

                            <div>
                                <?php if ($hayStock): ?>
                                    <button type="submit" id="btnAgregarCarrito" class="btn btn-primario">
                                        Agregar al carrito <i class="fa-solid fa-bag-shopping"></i>
                                    </button>
                                <?php else: ?>
                                    <button type="button" id="btnAgregarCarrito" class="btn btn-agotado" disabled>
                                        Agregar al carrito <i class="fa-solid fa-ban"></i>
                                    </button>
                                <?php endif; ?>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </section>
</x-store-layout>
