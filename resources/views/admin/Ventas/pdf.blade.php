<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Factura #{{ $venta->id_venta }} - Central Box</title>
    <style>
        body {
            font-family: DejaVu Sans, Arial, sans-serif;
            font-size: 11px;
            color: #1e293b;
            margin: 24px;
        }
        .header-table {
            width: 100%;
            border-bottom: 2px solid #00C897;
            padding-bottom: 12px;
            margin-bottom: 18px;
        }
        .brand {
            font-size: 22px;
            font-weight: bold;
            color: #0f172a;
        }
        .brand span {
            color: #00C897;
        }
        .muted {
            color: #64748b;
            font-size: 10px;
        }
        .invoice-title {
            font-size: 18px;
            font-weight: bold;
            color: #0f172a;
            text-align: right;
        }
        .badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 12px;
            font-size: 9px;
            font-weight: bold;
            text-transform: uppercase;
            background: #ecfdf5;
            color: #047857;
            border: 1px solid #a7f3d0;
            margin-bottom: 4px;
        }
        .badge-cancelado {
            background: #fef2f2;
            color: #b91c1c;
            border-color: #fecaca;
        }
        .cancel-box {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #991b1b;
            padding: 10px 12px;
            border-radius: 8px;
            margin-bottom: 16px;
            font-size: 10px;
        }
        .info-table {
            width: 100%;
            margin-bottom: 18px;
            border-bottom: 1px solid #e2e8f0;
            padding-bottom: 12px;
        }
        .section-label {
            font-size: 9px;
            font-weight: bold;
            text-transform: uppercase;
            color: #94a3b8;
            margin-bottom: 3px;
        }
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
            margin-bottom: 18px;
        }
        .items-table th {
            background: #f1f5f9;
            color: #334155;
            font-size: 9px;
            font-weight: bold;
            text-transform: uppercase;
            text-align: left;
            padding: 8px 8px;
            border-bottom: 1px solid #cbd5e1;
        }
        .items-table td {
            padding: 8px 8px;
            border-bottom: 1px solid #e2e8f0;
            font-size: 10.5px;
        }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .totals-wrap {
            width: 240px;
            margin-left: auto;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 10px 14px;
        }
        .totals-table {
            width: 100%;
            border-collapse: collapse;
        }
        .totals-table td {
            padding: 4px 0;
            font-size: 10.5px;
        }
        .total-final {
            border-top: 1px solid #cbd5e1;
            font-size: 13px;
            font-weight: bold;
            color: #059669;
            padding-top: 6px;
        }
        .footer {
            margin-top: 32px;
            padding-top: 10px;
            border-top: 1px solid #e2e8f0;
            text-align: center;
            font-size: 9.5px;
            color: #94a3b8;
        }
    </style>
</head>
<body>
    @php
        $esCancelado = $venta->estado === 'cancelado' || $venta->cancelado_en !== null;
    @endphp

    <table class="header-table" cellpadding="0" cellspacing="0">
        <tr>
            <td style="vertical-align: top;">
                <div class="brand">Central <span>Box</span></div>
                <div class="muted">Tu tienda virtual de confianza</div>
                <div class="muted">NIT: 900.123.456-7 • Colombia</div>
            </td>
            <td style="vertical-align: top; text-align: right;">
                <span class="badge {{ $esCancelado ? 'badge-cancelado' : '' }}">
                    {{ $venta->estado }}
                </span>
                <div class="invoice-title">FACTURA #{{ $venta->id_venta }}</div>
                <div class="muted">Fecha: {{ $venta->fecha }}</div>
            </td>
        </tr>
    </table>

    @if($esCancelado)
        <div class="cancel-box">
            <strong>PEDIDO CANCELADO:</strong>
            {{ $venta->motivo_cancelacion ?: 'Esta orden fue cancelada.' }}
        </div>
    @endif

    <table class="info-table" cellpadding="0" cellspacing="0">
        <tr>
            <td style="width: 55%; vertical-align: top;">
                <div class="section-label">Cliente</div>
                <div style="font-weight: bold; font-size: 12px;">{{ $venta->cliente->nombre ?? 'Consumidor Final' }}</div>
                @if($venta->cliente?->email)
                    <div class="muted">{{ $venta->cliente->email }}</div>
                @endif
                <div class="muted">Tel: {{ $venta->cliente->telefono ?? 'N/A' }}</div>
            </td>
            <td style="width: 45%; vertical-align: top; text-align: right;">
                @php
                    $esCompraDirectaClientePdf = $venta->tipo_venta === 'online' && $venta->id_usuario === $venta->id_cliente;
                    $atendidoPorPdf = $esCompraDirectaClientePdf
                        ? (auth()->user()?->rol === 'Vendedor'
                            ? auth()->user()->nombre
                            : ($venta->empleadoAviso->nombre ?? $venta->empleadoCancelacion->nombre ?? auth()->user()?->nombre ?? 'Tienda Online Central Box'))
                        : ($venta->vendedor->nombre ?? auth()->user()?->nombre ?? 'Sistema');
                @endphp
                <div class="section-label">Detalles de emisión</div>
                <div style="font-weight: bold;">Atendido por: {{ $atendidoPorPdf }}</div>
                <div class="muted">Canal: <span style="text-transform: capitalize;">{{ $venta->tipo_venta }}</span></div>
                @if($venta->pago?->metodo)
                    <div class="muted">Método de pago: {{ $venta->pago->metodo->nombre }}</div>
                @endif
            </td>
        </tr>
    </table>

    <table class="items-table">
        <thead>
            <tr>
                <th>Descripción</th>
                <th class="text-center">Cant.</th>
                <th class="text-right">Precio Unit.</th>
                <th class="text-right">IVA</th>
                <th class="text-right">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($venta->detalles as $det)
                <tr>
                    <td style="font-weight: bold;">{{ $det->producto->nombre ?? 'Producto' }}</td>
                    <td class="text-center">{{ $det->cantidad }}</td>
                    <td class="text-right">$ {{ number_format($det->precio_unitario, 0, ',', '.') }}</td>
                    <td class="text-right">{{ $det->iva }}%</td>
                    <td class="text-right" style="font-weight: bold;">$ {{ number_format($det->total_linea, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="totals-wrap">
        <table class="totals-table">
            <tr>
                <td class="muted">Subtotal:</td>
                <td class="text-right" style="font-weight: bold;">$ {{ number_format($venta->subtotal, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td class="muted">IVA Total:</td>
                <td class="text-right" style="font-weight: bold;">$ {{ number_format($venta->iva_monto, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td class="total-final" style="color: #0f172a;">TOTAL:</td>
                <td class="total-final text-right">$ {{ number_format($venta->total, 0, ',', '.') }}</td>
            </tr>
        </table>
    </div>

    <div class="footer">
        ¡Gracias por comprar en Central Box! • Comprobante digital generado el {{ now()->format('d/m/Y H:i') }}.
    </div>
</body>
</html>
