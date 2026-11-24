<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Comprobante {{ $order->numeroComprobanteVisible() }}</title>
    <style>
        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            color: #141414;
            font-size: 12px;
            margin: 0;
            padding: 24px;
            line-height: 1.45;
        }
        .header-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 22px;
            border-bottom: 2px solid #141414;
            padding-bottom: 14px;
        }
        .brand-logo {
            font-size: 24px;
            font-weight: bold;
            letter-spacing: -1px;
        }
        .brand-dot {
            color: #6ea000;
        }
        .brand-sub {
            font-size: 11px;
            color: #555555;
            margin-top: 2px;
        }
        .doc-box {
            border: 1.5px solid #141414;
            border-radius: 6px;
            padding: 10px 14px;
            text-align: center;
            background: #f5f5f2;
        }
        .doc-type {
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .doc-num {
            font-size: 16px;
            font-weight: bold;
            margin: 4px 0;
        }
        .doc-order {
            font-size: 11px;
            color: #444444;
        }
        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 22px;
        }
        .info-cell {
            width: 50%;
            vertical-align: top;
            padding: 12px;
            border: 1px solid #dddddd;
            background: #fafafa;
        }
        .block-title {
            font-size: 11px;
            font-weight: bold;
            text-transform: uppercase;
            color: #555555;
            margin: 0 0 8px;
            border-bottom: 1px solid #e5e5e0;
            padding-bottom: 4px;
        }
        .info-line {
            margin: 4px 0;
        }
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 18px;
        }
        .items-table th {
            background: #141414;
            color: #ffffff;
            padding: 9px 10px;
            font-size: 11px;
            text-transform: uppercase;
            text-align: left;
        }
        .items-table td {
            padding: 9px 10px;
            border-bottom: 1px solid #e5e5e0;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .totals-table {
            width: 300px;
            margin-left: auto;
            border-collapse: collapse;
            margin-bottom: 24px;
        }
        .totals-table td {
            padding: 6px 8px;
        }
        .total-final td {
            border-top: 2px solid #141414;
            font-size: 15px;
            font-weight: bold;
            padding-top: 10px;
        }
        .disclaimer {
            border-top: 1px solid #e5e5e0;
            padding-top: 12px;
            font-size: 10px;
            color: #666666;
            text-align: center;
        }
    </style>
</head>
<body>

    <table class="header-table">
        <tr>
            <td style="vertical-align: middle; padding-bottom: 12px;">
                <div class="brand-logo">ZAPATILLAS<span class="brand-dot">.</span></div>
                <div class="brand-sub">Tienda Online de Zapatillas · Perú</div>
                <div class="brand-sub">hola@zapatillas.pe</div>
            </td>
            <td style="width: 230px; vertical-align: middle; padding-bottom: 12px;">
                <div class="doc-box">
                    <div class="doc-type">{{ strtoupper($order->etiquetaComprobante()) }}</div>
                    <div class="doc-num">{{ $order->numeroComprobanteVisible() }}</div>
                    <div class="doc-order">Pedido: {{ $order->codigo }}</div>
                </div>
            </td>
        </tr>
    </table>

    <table class="info-table">
        <tr>
            <td class="info-cell">
                <div class="block-title">Datos del comprobante</div>
                <div class="info-line"><strong>Tipo:</strong> {{ $order->etiquetaComprobante() }}</div>
                <div class="info-line"><strong>{{ $order->esFactura() ? 'RUC' : 'DNI' }}:</strong> {{ $order->documento_numero ?: 'No registrado' }}</div>
                <div class="info-line"><strong>{{ $order->esFactura() ? 'Razón social' : 'Nombres y apellidos' }}:</strong> {{ $order->documento_nombre ?: $order->cliente }}</div>
                <?php if ($order->esFactura() && $order->direccion_fiscal): ?>
                    <div class="info-line"><strong>Dirección fiscal:</strong> {{ $order->direccion_fiscal }}</div>
                <?php endif; ?>
            </td>
            <td class="info-cell">
                <div class="block-title">Datos del cliente y entrega</div>
                <div class="info-line"><strong>Fecha:</strong> {{ $order->created_at->format('d/m/Y H:i') }}</div>
                <div class="info-line"><strong>Cliente:</strong> {{ $order->cliente }}</div>
                <div class="info-line"><strong>Correo:</strong> {{ $order->email }}</div>
                <div class="info-line"><strong>Celular:</strong> {{ $order->telefono }}</div>
                <div class="info-line"><strong>Dirección:</strong> {{ $order->direccion }}</div>
                <div class="info-line"><strong>Método de pago:</strong> {{ $order->etiquetaMetodoPago() }}</div>
            </td>
        </tr>
    </table>

    <table class="items-table">
        <thead>
            <tr>
                <th>Producto</th>
                <th class="text-center" style="width: 65px;">Talla</th>
                <th class="text-center" style="width: 75px;">Cant.</th>
                <th class="text-right" style="width: 100px;">Precio unit.</th>
                <th class="text-right" style="width: 105px;">Importe</th>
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

    <table class="totals-table">
        <tr>
            <td>Valor de venta (sin IGV)</td>
            <td class="text-right">S/ {{ number_format($order->valorVentaSinIgv(), 2) }}</td>
        </tr>
        <tr>
            <td>IGV (18%)</td>
            <td class="text-right">S/ {{ number_format($order->montoIgv(), 2) }}</td>
        </tr>
        <tr class="total-final">
            <td>TOTAL A PAGAR</td>
            <td class="text-right">S/ {{ number_format((float) $order->total, 2) }}</td>
        </tr>
    </table>

    <div class="disclaimer">
        Representación del comprobante de compra emitido por la tienda Zapatillas para constancia del pedido.<br>
        No constituye un comprobante de pago electrónico autorizado por SUNAT.
    </div>

</body>
</html>
