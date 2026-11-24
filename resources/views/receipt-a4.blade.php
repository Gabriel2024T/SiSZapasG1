<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Imprimir A4 — {{ $order->numeroComprobanteVisible() }} — Zapatillas</title>

    <link rel="icon" href="/favicon.ico">
    <link rel="stylesheet" href="/css/ticket-pos.css">
    <script src="/js/ticket-pos.js" defer></script>
    <style>
        @page {
            size: A4 portrait;
            margin: 12mm;
        }
        .a4-sheet {
            width: 100%;
            max-width: 780px;
            background: #ffffff;
            color: #141414;
            font-family: 'Segoe UI', Arial, sans-serif;
            padding: 36px;
            box-shadow: 0 8px 28px rgba(0, 0, 0, 0.12);
            font-size: 13px;
            line-height: 1.45;
        }
        .a4-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid #141414;
            padding-bottom: 16px;
            margin-bottom: 22px;
            gap: 20px;
        }
        .a4-brand {
            font-size: 26px;
            font-weight: 800;
            letter-spacing: -0.04em;
        }
        .a4-sub {
            font-size: 12px;
            color: #555555;
        }
        .a4-doc-box {
            border: 1.5px solid #141414;
            border-radius: 8px;
            padding: 12px 18px;
            text-align: center;
            min-width: 220px;
        }
        .a4-doc-type {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
        }
        .a4-doc-num {
            font-size: 18px;
            font-weight: 800;
            margin: 4px 0;
        }
        .a4-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
            margin-bottom: 22px;
        }
        .a4-box {
            border: 1px solid #dddddd;
            border-radius: 6px;
            padding: 14px;
        }
        .a4-box-title {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            color: #555555;
            border-bottom: 1px solid #e5e5e0;
            padding-bottom: 6px;
            margin-bottom: 8px;
        }
        .a4-line {
            margin: 4px 0;
        }
        .a4-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 18px;
        }
        .a4-table th {
            background: #141414;
            color: #ffffff;
            font-size: 11px;
            text-transform: uppercase;
            padding: 10px 12px;
            text-align: left;
        }
        .a4-table td {
            padding: 10px 12px;
            border-bottom: 1px solid #e5e5e0;
        }
        .a4-table .center { text-align: center; }
        .a4-table .right { text-align: right; }
        .a4-totals {
            width: 300px;
            margin-left: auto;
            border-collapse: collapse;
            margin-bottom: 22px;
        }
        .a4-totals td {
            padding: 6px 8px;
        }
        .a4-totals .right { text-align: right; }
        .a4-total-final td {
            border-top: 2px solid #141414;
            font-size: 16px;
            font-weight: 800;
            padding-top: 10px;
        }
        .a4-disclaimer {
            border-top: 1px solid #e5e5e0;
            padding-top: 12px;
            font-size: 11px;
            color: #666666;
            text-align: center;
        }
        @media print {
            .a4-sheet {
                max-width: none;
                box-shadow: none;
                padding: 0;
            }
        }
    </style>
</head>
<body data-auto-print="{{ $autoImprimir ? '1' : '0' }}">

    <div class="ticket-toolbar no-print">
        <div class="ticket-toolbar-group">
            <span class="ticket-toolbar-label">Impresión administrativa A4 · {{ $order->numeroComprobanteVisible() }}</span>
        </div>
        <div class="ticket-toolbar-group">
            <button type="button" id="btnImprimirTicket" class="ticket-tool-btn ticket-tool-btn-primary">
                Imprimir en A4
            </button>
            <a href="{{ route('comprobante.ticket', ['order' => $order, 'formato' => '80']) }}" class="ticket-tool-btn">
                Ticket 80 mm
            </a>
            <a href="{{ route('comprobante.ticket', ['order' => $order, 'formato' => '58']) }}" class="ticket-tool-btn">
                Ticket 58 mm
            </a>
            <a href="{{ route('comprobante.pdf', $order) }}" class="ticket-tool-btn">
                Descargar PDF
            </a>
            <a href="{{ route('ventas') }}" class="ticket-tool-btn">
                Volver a Ventas
            </a>
        </div>
    </div>

    <div class="ticket-stage">
        <article class="a4-sheet">
            <header class="a4-header">
                <div>
                    <div class="a4-brand">ZAPATILLAS.</div>
                    <div class="a4-sub">Tienda Online de Zapatillas · Perú</div>
                    <div class="a4-sub">hola@zapatillas.pe</div>
                </div>
                <div class="a4-doc-box">
                    <div class="a4-doc-type">{{ strtoupper($order->etiquetaComprobante()) }}</div>
                    <div class="a4-doc-num">{{ $order->numeroComprobanteVisible() }}</div>
                    <div class="a4-sub">Pedido: <strong>{{ $order->codigo }}</strong></div>
                </div>
            </header>

            <div class="a4-grid">
                <div class="a4-box">
                    <div class="a4-box-title">Datos del comprobante</div>
                    <div class="a4-line"><strong>Tipo:</strong> {{ $order->etiquetaComprobante() }}</div>
                    <div class="a4-line"><strong>{{ $order->esFactura() ? 'RUC' : 'DNI' }}:</strong> {{ $order->documento_numero ?: 'No registrado' }}</div>
                    <div class="a4-line"><strong>{{ $order->esFactura() ? 'Razón social' : 'Nombres y apellidos' }}:</strong> {{ $order->documento_nombre ?: $order->cliente }}</div>
                    <?php if ($order->esFactura() && $order->direccion_fiscal): ?>
                        <div class="a4-line"><strong>Dirección fiscal:</strong> {{ $order->direccion_fiscal }}</div>
                    <?php endif; ?>
                </div>
                <div class="a4-box">
                    <div class="a4-box-title">Datos del pedido</div>
                    <div class="a4-line"><strong>Fecha:</strong> {{ $order->created_at->format('d/m/Y H:i') }}</div>
                    <div class="a4-line"><strong>Cliente:</strong> {{ $order->cliente }}</div>
                    <div class="a4-line"><strong>Correo:</strong> {{ $order->email }}</div>
                    <div class="a4-line"><strong>Celular:</strong> {{ $order->telefono }}</div>
                    <div class="a4-line"><strong>Dirección:</strong> {{ $order->direccion }}</div>
                    <div class="a4-line"><strong>Método de pago:</strong> {{ $order->etiquetaMetodoPago() }}</div>
                </div>
            </div>

            <table class="a4-table">
                <thead>
                    <tr>
                        <th>Producto</th>
                        <th class="center">Talla</th>
                        <th class="center">Cant.</th>
                        <th class="right">Precio unit.</th>
                        <th class="right">Importe</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($order->items as $item): ?>
                        <tr>
                            <td><strong>{{ $item->nombre }}</strong></td>
                            <td class="center">{{ $item->talla }}</td>
                            <td class="center">{{ $item->cantidad }}</td>
                            <td class="right">S/ {{ number_format((float) $item->precio, 2) }}</td>
                            <td class="right"><strong>S/ {{ number_format($item->cantidad * (float) $item->precio, 2) }}</strong></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <table class="a4-totals">
                <tr>
                    <td>Valor de venta (sin IGV)</td>
                    <td class="right">S/ {{ number_format($order->valorVentaSinIgv(), 2) }}</td>
                </tr>
                <tr>
                    <td>IGV (18%)</td>
                    <td class="right">S/ {{ number_format($order->montoIgv(), 2) }}</td>
                </tr>
                <tr class="a4-total-final">
                    <td>TOTAL A PAGAR</td>
                    <td class="right">S/ {{ number_format((float) $order->total, 2) }}</td>
                </tr>
            </table>

            <div class="a4-disclaimer">
                Representación del comprobante de compra emitido por la tienda Zapatillas para constancia del pedido. No corresponde a un comprobante electrónico validado por SUNAT.
            </div>
        </article>
    </div>

</body>
</html>
