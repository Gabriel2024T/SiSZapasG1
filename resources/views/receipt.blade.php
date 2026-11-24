<x-store-layout
    :title="'Comprobante de compra ' . $order->numeroComprobanteVisible() . ' — Zapatillas'"
    :styles="['carrito.css']"
    :nav="$nav"
>
        <section class="page-hero">
            <div class="container page-hero-inner">
                <div>
                    <p class="section-kicker">
                        {{ $compraRecienConfirmada ? 'COMPRA EXITOSA' : 'COMPROBANTE DE COMPRA' }}
                    </p>
                    <h1 class="page-title">
                        {{ $compraRecienConfirmada ? '¡Gracias por tu compra!' : 'Comprobante de compra' }}
                    </h1>
                    <p class="page-subtitle">
                        <?php if ($compraRecienConfirmada): ?>
                            Tu pedido <strong>{{ $order->codigo }}</strong> fue registrado con éxito. Ya puedes descargar tu comprobante en formato PDF.
                        <?php else: ?>
                            Resumen del pedido <strong>{{ $order->codigo }}</strong> y descarga de tu comprobante en formato PDF.
                        <?php endif; ?>
                    </p>
                </div>

                <div class="receipt-top-actions">
                    <a href="{{ route('comprobante.pdf', $order) }}" class="btn btn-primario">
                        <i class="fa-solid fa-file-pdf"></i>
                        Descargar {{ $order->esFactura() ? 'factura' : 'boleta' }} PDF
                    </a>
                    <a href="{{ route('tienda') }}" class="btn btn-secundario">
                        Volver a la tienda
                    </a>
                </div>
            </div>
        </section>

        <section class="page-section">
            <div class="container">
                <article class="receipt-sheet">

                    <!-- Encabezado del comprobante -->
                    <header class="receipt-header">
                        <div class="receipt-brand">
                            <span class="receipt-logo-mark"><i class="fa-solid fa-shoe-prints"></i></span>
                            <div>
                                <div class="receipt-brand-name">ZAPATILLAS<span>.</span></div>
                                <div class="receipt-brand-sub">Tienda de Zapatillas · Perú</div>
                            </div>
                        </div>

                        <div class="receipt-doc-box">
                            <div class="receipt-doc-type">{{ strtoupper($order->etiquetaComprobante()) }}</div>
                            <div class="receipt-doc-number">{{ $order->numeroComprobanteVisible() }}</div>
                            <div class="receipt-doc-order">Pedido: <strong>{{ $order->codigo }}</strong></div>
                        </div>
                    </header>

                    <!-- Datos del cliente y del comprobante -->
                    <div class="receipt-info-grid">
                        <div class="receipt-info-block">
                            <h2 class="receipt-block-title">Datos del comprobante</h2>
                            <div class="receipt-row">
                                <span>Tipo de comprobante:</span>
                                <strong>{{ $order->etiquetaComprobante() }}</strong>
                            </div>
                            <div class="receipt-row">
                                <span>{{ $order->esFactura() ? 'RUC:' : 'DNI:' }}</span>
                                <strong>{{ $order->documento_numero ?: 'No registrado' }}</strong>
                            </div>
                            <div class="receipt-row">
                                <span>{{ $order->esFactura() ? 'Razón social:' : 'Nombres y apellidos:' }}</span>
                                <strong>{{ $order->documento_nombre ?: $order->cliente }}</strong>
                            </div>
                            <?php if ($order->esFactura() && $order->direccion_fiscal): ?>
                                <div class="receipt-row">
                                    <span>Dirección fiscal:</span>
                                    <strong>{{ $order->direccion_fiscal }}</strong>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="receipt-info-block">
                            <h2 class="receipt-block-title">Datos del pedido</h2>
                            <div class="receipt-row">
                                <span>Código de pedido:</span>
                                <strong>{{ $order->codigo }}</strong>
                            </div>
                            <div class="receipt-row">
                                <span>Fecha de compra:</span>
                                <strong>{{ $order->created_at->format('d/m/Y H:i') }}</strong>
                            </div>
                            <div class="receipt-row">
                                <span>Cliente:</span>
                                <strong>{{ $order->cliente }}</strong>
                            </div>
                            <div class="receipt-row">
                                <span>Correo:</span>
                                <strong>{{ $order->email }}</strong>
                            </div>
                            <div class="receipt-row">
                                <span>Dirección de entrega:</span>
                                <strong>{{ $order->direccion }}</strong>
                            </div>
                            <div class="receipt-row">
                                <span>Método de pago:</span>
                                <strong>{{ $order->etiquetaMetodoPago() }}</strong>
                            </div>
                        </div>
                    </div>

                    <!-- Resumen de productos comprados -->
                    <div class="receipt-table-wrap">
                        <table class="receipt-table">
                            <thead>
                                <tr>
                                    <th>Producto</th>
                                    <th class="text-center">Talla</th>
                                    <th class="text-center">Cantidad</th>
                                    <th class="text-right">Precio unit.</th>
                                    <th class="text-right">Importe</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($order->items as $item): ?>
                                    <tr>
                                        <td><strong>{{ $item->nombre }}</strong></td>
                                        <td class="text-center">{{ $item->talla }}</td>
                                        <td class="text-center">{{ $item->cantidad }}</td>
                                        <td class="text-right">S/ {{ number_format((float) $item->precio, 2) }}</td>
                                        <td class="text-right"><strong>S/ {{ number_format($item->cantidad * (float) $item->precio, 2) }}</strong></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- Totales con desglose de IGV incluido -->
                    <div class="receipt-totals">
                        <div class="receipt-total-row">
                            <span>Valor de venta (sin IGV)</span>
                            <span>S/ {{ number_format($order->valorVentaSinIgv(), 2) }}</span>
                        </div>
                        <div class="receipt-total-row">
                            <span>IGV (18%)</span>
                            <span>S/ {{ number_format($order->montoIgv(), 2) }}</span>
                        </div>
                        <div class="receipt-total-row receipt-total-final">
                            <span>Total pagado</span>
                            <span>S/ {{ number_format((float) $order->total, 2) }}</span>
                        </div>
                    </div>

                    <!-- Aviso informativo -->
                    <p class="receipt-disclaimer">
                        Representación digital del comprobante de compra emitido por la tienda Zapatillas para constancia de tu pedido. No corresponde a un comprobante de pago electrónico autorizado por SUNAT.
                    </p>

                    <!-- Botones del cliente -->
                    <div class="receipt-bottom-actions">
                        <a href="{{ route('comprobante.pdf', $order) }}" class="btn btn-primario">
                            <i class="fa-solid fa-file-pdf"></i>
                            Descargar {{ $order->esFactura() ? 'factura' : 'boleta' }} PDF
                        </a>
                        <a href="{{ route('tienda') }}" class="btn btn-secundario">
                            Volver a la tienda
                        </a>
                    </div>

                </article>
            </div>
        </section>
</x-store-layout>
