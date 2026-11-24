<x-store-layout
    title="Mis pedidos — Zapatillas"
    :styles="['carrito.css']"
    :nav="$nav"
>
        <section class="page-hero">
            <div class="container page-hero-inner">
                <div>
                    <p class="section-kicker">MI CUENTA</p>
                    <h1 class="page-title">Hola, {{ $user->name }}</h1>
                    <p class="page-subtitle">
                        {{ $user->email }} · Aquí puedes consultar el historial y estado de tus pedidos.
                    </p>
                </div>

                <div class="orders-actions">
                    <a href="{{ route('tienda') }}" class="btn btn-primario">
                        Ir al catálogo <i class="fa-solid fa-arrow-right"></i>
                    </a>

                    <form method="POST" action="{{ route('logout') }}">
                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                        <button type="submit" class="btn btn-secundario">
                            Cerrar sesión <i class="fa-solid fa-right-from-bracket"></i>
                        </button>
                    </form>
                </div>
            </div>
        </section>

        <section class="page-section">
            <div class="container">
                <div class="section-header">
                    <div>
                        <p class="section-kicker">HISTORIAL DE COMPRAS</p>
                        <h2 class="section-title">Mis pedidos ({{ $orders->count() }})</h2>
                    </div>
                    <a href="{{ route('carrito') }}" class="section-link">
                        Ver carrito <i class="fa-solid fa-bag-shopping"></i>
                    </a>
                </div>

                <?php if ($orders->isEmpty()): ?>
                    <div class="empty-box">
                        <i class="fa-solid fa-box-open"></i>
                        <h3>Aún no tienes pedidos</h3>
                        <p>Cuando realices una compra con tu cuenta, tus pedidos aparecerán aquí con su estado actualizado.</p>
                        <a href="{{ route('tienda') }}" class="btn btn-primario">Explorar catálogo</a>
                    </div>
                <?php else: ?>
                    <div class="orders-list">
                        <?php foreach ($orders as $order): ?>
                            <article class="order-card">
                                <div class="order-card-head">
                                    <div>
                                        <div class="order-code">{{ $order->codigo }}</div>
                                        <div class="order-date">{{ $order->created_at->format('d/m/Y H:i') }}</div>
                                    </div>
                                    <span class="order-status order-status-{{ $order->estado }}">
                                        {{ ucfirst($order->estado) }}
                                    </span>
                                </div>

                                <div class="order-meta">
                                    <div><strong>Comprobante:</strong> {{ $order->etiquetaComprobante() }} ({{ $order->numeroComprobanteVisible() }})</div>
                                    <div><strong>Método de pago:</strong> {{ $order->etiquetaMetodoPago() }}</div>
                                    <div><strong>Celular:</strong> {{ $order->telefono }}</div>
                                    <div><strong>Dirección:</strong> {{ $order->direccion }}</div>
                                </div>

                                <div class="order-items">
                                    <?php foreach ($order->items as $item): ?>
                                        <div class="order-item-row">
                                            <div>
                                                <div><strong>{{ $item->nombre }}</strong></div>
                                                <div class="order-item-sub">
                                                    Talla {{ $item->talla }} · {{ $item->cantidad }} × S/ {{ number_format((float) $item->precio, 2) }}
                                                </div>
                                            </div>
                                            <div><strong>S/ {{ number_format($item->cantidad * (float) $item->precio, 2) }}</strong></div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>

                                <div class="order-footer-actions">
                                    <div class="order-receipt-links">
                                        <a href="{{ route('comprobante.mostrar', $order) }}" class="btn btn-secundario btn-sm">
                                            <i class="fa-regular fa-file-lines"></i> Ver comprobante
                                        </a>
                                        <a href="{{ route('comprobante.pdf', $order) }}" class="btn btn-primario btn-sm">
                                            <i class="fa-solid fa-file-pdf"></i> Descargar PDF
                                        </a>
                                    </div>
                                    <div class="order-code">Total: S/ {{ number_format((float) $order->total, 2) }}</div>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </section>
</x-store-layout>
