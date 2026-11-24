<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ticket {{ $formato }}mm — {{ $order->numeroComprobanteVisible() }} — Zapatillas</title>

    <link rel="icon" href="/favicon.ico">
    <link rel="stylesheet" href="/css/ticket-pos.css">
    <link rel="stylesheet" href="/css/ticket-{{ $formato }}mm.css">
    <script src="/js/ticket-pos.js" defer></script>
</head>
<body data-auto-print="{{ $autoImprimir ? '1' : '0' }}">

    <!-- Barra de opciones (se oculta automáticamente al imprimir) -->
    <div class="ticket-toolbar no-print">
        <div class="ticket-toolbar-group">
            <span class="ticket-toolbar-label">Formato térmico:</span>
            <a
                href="{{ route('comprobante.ticket', ['order' => $order, 'formato' => '80']) }}"
                class="ticket-tool-btn {{ $formato === '80' ? 'active' : '' }}"
            >
                80 mm
            </a>
            <a
                href="{{ route('comprobante.ticket', ['order' => $order, 'formato' => '58']) }}"
                class="ticket-tool-btn {{ $formato === '58' ? 'active' : '' }}"
            >
                58 mm
            </a>
        </div>

        <div class="ticket-toolbar-group">
            <button type="button" id="btnImprimirTicket" class="ticket-tool-btn ticket-tool-btn-primary">
                Imprimir ticket ({{ $formato }} mm)
            </button>
            <a href="{{ route('comprobante.a4', ['order' => $order, 'auto' => 1]) }}" class="ticket-tool-btn">
                Imprimir A4
            </a>
            <a href="{{ route('comprobante.pdf', $order) }}" class="ticket-tool-btn">
                PDF convencional
            </a>
            <a href="{{ route('ventas') }}" class="ticket-tool-btn">
                Volver a Ventas
            </a>
        </div>
    </div>

    <p class="ticket-hint no-print">
        Impresión mediante el diálogo del navegador (Chrome / Edge). Elige tu impresora térmica de {{ $formato }} mm, escala 100% y sin encabezados ni pies de página.
    </p>

    <div class="ticket-stage">
        <article class="ticket-paper ticket-{{ $formato }}mm">

            <!-- Logo y datos de la tienda -->
            <header class="ticket-center">
                <svg class="ticket-logo-svg" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <rect x="2" y="2" width="60" height="60" rx="12" stroke="#000000" stroke-width="4" />
                    <path d="M14 40C14 35 19 31 25 31L33 23L41 29C45 31 50 32 50 37V42H14V40Z" fill="#000000" />
                    <line x1="14" y1="46" x2="50" y2="46" stroke="#000000" stroke-width="3" />
                </svg>
                <div class="ticket-brand-name">ZAPATILLAS.</div>
                <div class="ticket-brand-sub">Tienda de Zapatillas · Perú</div>
                <div class="ticket-brand-sub">hola@zapatillas.pe</div>
            </header>

            <hr class="ticket-sep">

            <!-- Tipo, número de comprobante, pedido y fecha -->
            <div class="ticket-center">
                <div class="ticket-doc-type">{{ strtoupper($order->etiquetaComprobante()) }}</div>
                <div class="ticket-doc-number">{{ $order->numeroComprobanteVisible() }}</div>
            </div>

            <div class="ticket-meta">
                <div class="ticket-meta-row">
                    <span>Pedido:</span>
                    <span><strong>{{ $order->codigo }}</strong></span>
                </div>
                <div class="ticket-meta-row">
                    <span>Fecha:</span>
                    <span>{{ $order->created_at->format('d/m/Y H:i') }}</span>
                </div>
            </div>

            <hr class="ticket-sep">

            <!-- Datos del cliente y documento -->
            <div class="ticket-section-title">Cliente</div>
            <div class="ticket-meta">
                <div class="ticket-meta-row">
                    <span>{{ $order->esFactura() ? 'Razón soc.:' : 'Nombre:' }}</span>
                    <span>{{ $order->documento_nombre ?: $order->cliente }}</span>
                </div>
                <div class="ticket-meta-row">
                    <span>{{ $order->esFactura() ? 'RUC:' : 'DNI:' }}</span>
                    <span>{{ $order->documento_numero ?: 'No registrado' }}</span>
                </div>
                <?php if ($order->esFactura() && $order->direccion_fiscal): ?>
                    <div class="ticket-meta-row">
                        <span>Dir. fiscal:</span>
                        <span>{{ $order->direccion_fiscal }}</span>
                    </div>
                <?php endif; ?>
                <div class="ticket-meta-row">
                    <span>Celular:</span>
                    <span>{{ $order->telefono }}</span>
                </div>
            </div>

            <hr class="ticket-sep">

            <!-- Productos comprados -->
            <table class="ticket-items">
                <thead>
                    <tr>
                        <th>Producto</th>
                        <th class="num">Importe</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($order->items as $item): ?>
                        <tr class="ticket-item-row">
                            <td colspan="2">
                                <div class="ticket-item-name">{{ $item->nombre }}</div>
                                <div class="ticket-item-detail">
                                    <span>Talla {{ $item->talla }} · {{ $item->cantidad }} × S/ {{ number_format((float) $item->precio, 2) }}</span>
                                    <span><strong>S/ {{ number_format($item->cantidad * (float) $item->precio, 2) }}</strong></span>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <hr class="ticket-sep">

            <!-- Desglose IGV y Total -->
            <table class="ticket-totals">
                <tr>
                    <td>Valor venta (sin IGV):</td>
                    <td class="num">S/ {{ number_format($order->valorVentaSinIgv(), 2) }}</td>
                </tr>
                <tr>
                    <td>IGV (18%):</td>
                    <td class="num">S/ {{ number_format($order->montoIgv(), 2) }}</td>
                </tr>
                <tr class="ticket-total-final">
                    <td>TOTAL A PAGAR:</td>
                    <td class="num">S/ {{ number_format((float) $order->total, 2) }}</td>
                </tr>
            </table>

            <hr class="ticket-sep">

            <!-- Método de pago -->
            <div class="ticket-meta">
                <div class="ticket-meta-row">
                    <span>Método de pago:</span>
                    <span><strong>{{ $order->etiquetaMetodoPago() }}</strong></span>
                </div>
            </div>

            <hr class="ticket-sep">

            <!-- Agradecimiento y nota legal honesta -->
            <footer class="ticket-center">
                <div class="ticket-thanks">¡Gracias por tu compra en ZAPATILLAS!</div>
                <p class="ticket-note">
                    Conserva este ticket para cambios o consultas.<br>
                    Representación de comprobante de compra.<br>
                    No corresponde a un comprobante electrónico validado por SUNAT.
                </p>
            </footer>

        </article>
    </div>

</body>
</html>
