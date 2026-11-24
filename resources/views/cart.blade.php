<x-store-layout
    title="Tu carrito — Zapatillas"
    :styles="['carrito.css']"
    :scripts="['store-cart.js']"
    :nav="$nav"
>
        <section class="page-hero">
            <div class="container page-hero-inner">
                <div>
                    <p class="section-kicker">COMPRA SEGURA</p>
                    <h1 class="page-title">Tu carrito</h1>
                    <p class="page-subtitle">
                        Revisa tus zapatillas seleccionadas y confirma tu pedido en segundos.
                    </p>
                </div>
                <a href="{{ route('tienda') }}" class="btn btn-secundario">
                    <i class="fa-solid fa-arrow-left"></i> Seguir comprando
                </a>
            </div>
        </section>

        <section class="page-section">
            <div class="container">

                <?php if (session('pedido')): ?>
                    <div class="cart-alert-success">
                        <div class="cart-alert-success-title">¡Pedido registrado!</div>
                        <p>
                            El número de tu pedido es <strong>{{ session('pedido') }}</strong>.
                            Guárdalo para cualquier consulta.
                            <?php if (auth()->check()): ?>
                                <a href="{{ route('mis-pedidos') }}" class="inline-link">Ver mis pedidos</a>
                            <?php endif; ?>
                        </p>
                    </div>
                <?php endif; ?>

                <?php if ($errors->has('stock')): ?>
                    <div class="cart-alert-error">{{ $errors->first('stock') }}</div>
                <?php endif; ?>

                <?php if (count($items) === 0): ?>
                    <div class="empty-box">
                        <i class="fa-solid fa-bag-shopping"></i>
                        <h3>Tu carrito está vacío</h3>
                        <p>Agrega tus zapatillas favoritas desde el catálogo para continuar con tu compra.</p>
                        <a href="{{ route('tienda') }}" class="btn btn-primario">Explorar catálogo</a>
                    </div>
                <?php else: ?>
                    <!-- Lista de productos en el carrito -->
                    <div class="cart-list">
                        <?php foreach ($items as $item): ?>
                            <div class="cart-item">
                                <div class="cart-item-thumb">
                                    <?php if ($item['producto']->imagen): ?>
                                        <img src="{{ asset('storage/' . $item['producto']->imagen) }}" alt="{{ $item['producto']->nombre }}">
                                    <?php endif; ?>
                                </div>

                                <div class="cart-item-info">
                                    <div class="cart-item-name">{{ $item['producto']->nombre }}</div>
                                    <div class="cart-item-meta">
                                        {{ $item['producto']->brand->nombre }} · Talla {{ $item['talla'] }}
                                    </div>
                                    <div class="cart-item-unit">S/ {{ number_format((float) $item['producto']->precio, 2) }}</div>
                                </div>

                                <div class="cart-qty-controls">
                                    <form action="{{ route('carrito.actualizar') }}" method="POST">
                                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                        <input type="hidden" name="key" value="{{ $item['key'] }}">
                                        <input type="hidden" name="delta" value="-1">
                                        <button type="submit" class="cart-qty-btn" aria-label="Restar">−</button>
                                    </form>

                                    <span class="cart-qty-value">{{ $item['cantidad'] }}</span>

                                    <form action="{{ route('carrito.actualizar') }}" method="POST">
                                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                        <input type="hidden" name="key" value="{{ $item['key'] }}">
                                        <input type="hidden" name="delta" value="1">
                                        <button
                                            type="submit"
                                            class="cart-qty-btn"
                                            aria-label="Sumar"
                                            <?php echo $item['cantidad'] >= $item['stock'] ? 'disabled' : ''; ?>
                                        >+</button>
                                    </form>
                                </div>

                                <div class="cart-item-subtotal">
                                    S/ {{ number_format($item['subtotal'], 2) }}
                                </div>

                                <form action="{{ route('carrito.quitar') }}" method="POST">
                                    <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                    <input type="hidden" name="key" value="{{ $item['key'] }}">
                                    <button type="submit" class="btn-danger-sm">Quitar</button>
                                </form>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Resumen y vaciar -->
                    <div class="cart-summary-bar">
                        <form id="formVaciarCarrito" action="{{ route('carrito.vaciar') }}" method="POST">
                            <input type="hidden" name="_token" value="{{ csrf_token() }}">
                            <button type="submit" class="cart-clear-link">Vaciar carrito</button>
                        </form>

                        <div class="cart-total">Total: S/ {{ number_format($total, 2) }}</div>
                    </div>

                    <button
                        type="button"
                        id="btnMostrarCheckout"
                        class="btn btn-primario"
                        <?php echo $mostrarCheckout ? 'hidden' : ''; ?>
                    >
                        Finalizar compra <i class="fa-solid fa-arrow-right"></i>
                    </button>

                    <!-- Formulario de datos de entrega y comprobante -->
                    <form
                        id="formularioCheckout"
                        action="{{ route('carrito.confirmar') }}"
                        method="POST"
                        class="checkout-card contact-form"
                        <?php echo $mostrarCheckout ? '' : 'hidden'; ?>
                    >
                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                        <input type="hidden" name="_checkout" value="1">
                        <input type="hidden" name="checkout_token" value="{{ $checkoutToken }}">

                        <h2 class="checkout-title">Datos de entrega</h2>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="cliente">Nombre completo</label>
                                <input id="cliente" name="cliente" type="text" value="{{ $clienteInicial }}" required>
                                <?php if ($errors->has('cliente')): ?>
                                    <div class="field-error">{{ $errors->first('cliente') }}</div>
                                <?php endif; ?>
                            </div>

                            <div class="form-group">
                                <label for="email">Correo</label>
                                <input id="email" name="email" type="email" value="{{ $emailInicial }}" required>
                                <?php if ($errors->has('email')): ?>
                                    <div class="field-error">{{ $errors->first('email') }}</div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="telefono">Celular</label>
                                <input id="telefono" name="telefono" type="text" value="{{ old('telefono') }}" placeholder="9 dígitos" maxlength="9" inputmode="numeric" required>
                                <?php if ($errors->has('telefono')): ?>
                                    <div class="field-error">{{ $errors->first('telefono') }}</div>
                                <?php endif; ?>
                            </div>

                            <div class="form-group">
                                <label for="metodo_pago">Método de pago</label>
                                <?php $metodoActual = old('metodo_pago', 'efectivo'); ?>
                                <select id="metodo_pago" name="metodo_pago" required>
                                    <option value="efectivo" <?php echo $metodoActual === 'efectivo' ? 'selected' : ''; ?>>Efectivo contra entrega</option>
                                    <option value="yape" <?php echo $metodoActual === 'yape' ? 'selected' : ''; ?>>Yape / Plin</option>
                                    <option value="tarjeta" <?php echo $metodoActual === 'tarjeta' ? 'selected' : ''; ?>>Tarjeta</option>
                                </select>
                                <?php if ($errors->has('metodo_pago')): ?>
                                    <div class="field-error">{{ $errors->first('metodo_pago') }}</div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="direccion">Dirección de entrega</label>
                            <input id="direccion" name="direccion" type="text" value="{{ old('direccion') }}" required>
                            <?php if ($errors->has('direccion')): ?>
                                <div class="field-error">{{ $errors->first('direccion') }}</div>
                            <?php endif; ?>
                        </div>

                        <!-- Sección: Tipo de comprobante -->
                        <div class="comprobante-section">
                            <h3 class="comprobante-section-title">Tipo de comprobante</h3>

                            <div class="comprobante-options">
                                <label class="comprobante-option {{ $tipoComprobante === 'boleta' ? 'active' : '' }}" data-comprobante-label="boleta">
                                    <input
                                        type="radio"
                                        name="tipo_comprobante"
                                        value="boleta"
                                        <?php echo $tipoComprobante === 'boleta' ? 'checked' : ''; ?>
                                    >
                                    <span>
                                        <strong>Boleta</strong>
                                        <small>Persona natural (DNI)</small>
                                    </span>
                                </label>

                                <label class="comprobante-option {{ $tipoComprobante === 'factura' ? 'active' : '' }}" data-comprobante-label="factura">
                                    <input
                                        type="radio"
                                        name="tipo_comprobante"
                                        value="factura"
                                        <?php echo $tipoComprobante === 'factura' ? 'checked' : ''; ?>
                                    >
                                    <span>
                                        <strong>Factura</strong>
                                        <small>Empresa o negocio (RUC)</small>
                                    </span>
                                </label>
                            </div>

                            <?php if ($errors->has('tipo_comprobante')): ?>
                                <div class="field-error">{{ $errors->first('tipo_comprobante') }}</div>
                            <?php endif; ?>

                            <!-- Campos para BOLETA -->
                            <div id="camposBoleta" class="comprobante-fields" <?php echo $tipoComprobante === 'boleta' ? '' : 'hidden'; ?>>
                                <div class="form-row">
                                    <div class="form-group">
                                        <label for="dni">DNI</label>
                                        <input
                                            id="dni"
                                            name="dni"
                                            type="text"
                                            value="{{ old('dni') }}"
                                            placeholder="8 dígitos"
                                            maxlength="8"
                                            inputmode="numeric"
                                            <?php echo $tipoComprobante === 'boleta' ? 'required' : 'disabled'; ?>
                                        >
                                        <?php if ($errors->has('dni')): ?>
                                            <div class="field-error">{{ $errors->first('dni') }}</div>
                                        <?php endif; ?>
                                    </div>

                                    <div class="form-group">
                                        <label for="nombres_boleta">Nombres y apellidos</label>
                                        <input
                                            id="nombres_boleta"
                                            name="nombres_boleta"
                                            type="text"
                                            value="{{ $nombresBoletaInicial }}"
                                            placeholder="Nombres completos"
                                            <?php echo $tipoComprobante === 'boleta' ? 'required' : 'disabled'; ?>
                                        >
                                        <?php if ($errors->has('nombres_boleta')): ?>
                                            <div class="field-error">{{ $errors->first('nombres_boleta') }}</div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>

                            <!-- Campos para FACTURA -->
                            <div id="camposFactura" class="comprobante-fields" <?php echo $tipoComprobante === 'factura' ? '' : 'hidden'; ?>>
                                <div class="form-row">
                                    <div class="form-group">
                                        <label for="ruc">RUC</label>
                                        <input
                                            id="ruc"
                                            name="ruc"
                                            type="text"
                                            value="{{ old('ruc') }}"
                                            placeholder="11 dígitos"
                                            maxlength="11"
                                            inputmode="numeric"
                                            <?php echo $tipoComprobante === 'factura' ? 'required' : 'disabled'; ?>
                                        >
                                        <?php if ($errors->has('ruc')): ?>
                                            <div class="field-error">{{ $errors->first('ruc') }}</div>
                                        <?php endif; ?>
                                    </div>

                                    <div class="form-group">
                                        <label for="razon_social">Razón social</label>
                                        <input
                                            id="razon_social"
                                            name="razon_social"
                                            type="text"
                                            value="{{ old('razon_social') }}"
                                            placeholder="Nombre legal de la empresa"
                                            <?php echo $tipoComprobante === 'factura' ? 'required' : 'disabled'; ?>
                                        >
                                        <?php if ($errors->has('razon_social')): ?>
                                            <div class="field-error">{{ $errors->first('razon_social') }}</div>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="direccion_fiscal">Dirección fiscal</label>
                                    <input
                                        id="direccion_fiscal"
                                        name="direccion_fiscal"
                                        type="text"
                                        value="{{ old('direccion_fiscal') }}"
                                        placeholder="Dirección registrada ante SUNAT"
                                        <?php echo $tipoComprobante === 'factura' ? 'required' : 'disabled'; ?>
                                    >
                                    <?php if ($errors->has('direccion_fiscal')): ?>
                                        <div class="field-error">{{ $errors->first('direccion_fiscal') }}</div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <div class="checkout-actions">
                            <button type="button" id="btnCancelarCheckout" class="btn btn-secundario">Cancelar</button>
                            <button type="submit" id="btnConfirmarPedido" class="btn btn-primario">Confirmar pedido</button>
                        </div>
                    </form>
                <?php endif; ?>

            </div>
        </section>
</x-store-layout>
