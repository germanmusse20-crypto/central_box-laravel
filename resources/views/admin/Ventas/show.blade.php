@extends(auth()->user()->rol === 'Vendedor' ? 'layouts.empleado' : 'layouts.admin')

@section('titulo', 'Factura #' . $venta->id_venta . ' - Central Box')

@section('contenido')
@php
    $esEmpleado = auth()->user()->rol === 'Vendedor';
@endphp

@if($esEmpleado)
<style>
    .emp-theme-masculino .emp-invoice-card {
        border-color: #d5e4fa !important;
        box-shadow: 0 18px 40px -12px rgba(11, 45, 95, 0.16) !important;
    }
    .emp-theme-masculino .emp-invoice-accent {
        color: #0b61da !important;
    }
    .emp-theme-masculino .emp-invoice-badge {
        background: #e8f3ff !important;
        color: #0b58ca !important;
        border: 1px solid #bdd9fc;
    }
</style>
@endif

<div class="max-w-3xl mx-auto space-y-6">

    <!-- BOTONES DE ACCIÓN -->
    @php
        $rutaVolver = $esEmpleado
            ? (request('origen') === 'clientes' ? route('empleado.compras-clientes.index') : route('empleado.ventas.index'))
            : route('admin.ventas.index');
        $rutaPdf = route($esEmpleado ? 'empleado.ventas.pdf' : 'admin.ventas.pdf', $venta->id_venta);
    @endphp
    <div class="flex flex-wrap items-center justify-between gap-3 no-print">
        <a href="{{ $rutaVolver }}"
           class="{{ $esEmpleado ? 'emp-btn-soft' : 'text-xs font-bold text-gray-600 hover:text-gray-900 flex items-center gap-1' }}">
            <i class="fa-solid fa-arrow-left"></i> {{ request('origen') === 'clientes' ? 'Volver a Compras de clientes' : 'Volver al historial' }}
        </a>
        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ $rutaPdf }}"
               class="{{ $esEmpleado ? 'emp-btn-soft' : 'bg-emerald-50 hover:bg-emerald-100 text-emerald-700 text-xs font-bold py-2.5 px-4 rounded-xl transition flex items-center gap-2 border border-emerald-200' }}">
                <i class="fa-solid fa-file-pdf"></i> Descargar PDF (Digital)
            </a>
            <button type="button" onclick="window.print()"
                    class="{{ $esEmpleado ? 'emp-btn-primary' : 'bg-gray-900 hover:bg-black text-white text-xs font-bold py-2.5 px-5 rounded-xl transition flex items-center gap-2 shadow-sm cursor-pointer' }}">
                <i class="fa-solid fa-print"></i> Imprimir Factura (Física)
            </button>
        </div>
    </div>

    @if($venta->estado === 'cancelado' || $venta->cancelado_en)
        <div class="p-4 rounded-2xl bg-red-50 border border-red-200 text-red-800 text-xs flex items-center gap-3 no-print">
            <i class="fa-solid fa-ban text-red-600 text-lg"></i>
            <div>
                <p class="font-extrabold uppercase">Factura / Pedido Cancelado</p>
                @if($venta->motivo_cancelacion)
                    <p class="mt-0.5"><strong>Motivo:</strong> {{ $venta->motivo_cancelacion }}</p>
                @endif
            </div>
        </div>
    @endif

    <!-- DOCUMENTO FACTURA / COMPROBANTE -->
    <div class="emp-invoice-card bg-white p-10 rounded-2xl border border-gray-100 shadow-lg text-gray-800 printable-area">
        <!-- Encabezado de la Factura -->
        <div class="flex justify-between items-start pb-8 border-b border-gray-200">
            <div>
                <h1 class="text-2xl font-black text-gray-900 leading-tight">Central <span class="emp-invoice-accent text-[#00C897]">Box</span></h1>
                <p class="text-xs text-gray-500 mt-1">Tu tienda virtual de confianza</p>
                <p class="text-xs text-gray-500">NIT: 900.123.456-7 • Colombia</p>
            </div>
            <div class="text-right">
                <span class="emp-invoice-badge inline-block px-3 py-1 rounded-full text-xs font-extrabold bg-emerald-100 text-emerald-800 uppercase mb-1">
                    {{ $venta->estado }}
                </span>
                <h3 class="text-xl font-black text-gray-900">FACTURA #{{ $venta->id_venta }}</h3>
                <p class="text-xs text-gray-400">Fecha: {{ $venta->fecha }}</p>
            </div>
        </div>

        <!-- Datos del Cliente y Vendedor -->
        <div class="grid grid-cols-2 gap-6 py-6 border-b border-gray-100 text-xs">
            <div>
                <p class="font-bold text-gray-400 uppercase tracking-wider mb-1">Cliente:</p>
                <p class="font-bold text-sm text-gray-900">{{ $venta->cliente->nombre ?? 'Consumidor Final' }}</p>
                <p class="text-gray-500">{{ $venta->cliente->email ?? '' }}</p>
                <p class="text-gray-500">Tel: {{ $venta->cliente->telefono ?? 'N/A' }}</p>
            </div>
            <div class="text-right">
                @php
                    $esCompraDirectaCliente = $venta->tipo_venta === 'online' && $venta->id_usuario === $venta->id_cliente;
                    $atendidoPor = $esCompraDirectaCliente
                        ? (auth()->user()?->rol === 'Vendedor'
                            ? auth()->user()->nombre
                            : ($venta->empleadoAviso->nombre ?? $venta->empleadoCancelacion->nombre ?? auth()->user()?->nombre ?? 'Tienda Online Central Box'))
                        : ($venta->vendedor->nombre ?? auth()->user()?->nombre ?? 'Sistema');
                @endphp
                <p class="font-bold text-gray-400 uppercase tracking-wider mb-1">Atendido Por:</p>
                <p class="font-bold text-sm text-gray-900">{{ $atendidoPor }}</p>
                <p class="text-gray-500">Canal: <strong class="capitalize">{{ $venta->tipo_venta }}</strong></p>
                @if($venta->pago?->metodo)
                    <p class="text-gray-500">Pago: <strong>{{ $venta->pago->metodo->nombre }}</strong></p>
                @endif
            </div>
        </div>

        <!-- Tabla de Artículos Facturados -->
        <table class="w-full text-left text-xs my-6">
            <thead class="border-b-2 border-gray-200 text-gray-400 uppercase tracking-wider">
                <tr>
                    <th class="py-3">Descripción</th>
                    <th class="py-3 text-center">Cant.</th>
                    <th class="py-3 text-right">Precio Unit.</th>
                    <th class="py-3 text-right">IVA</th>
                    <th class="py-3 text-right">Total</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($venta->detalles as $det)
                    <tr>
                        <td class="py-3.5 font-bold text-gray-800">{{ $det->producto->nombre ?? 'Producto' }}</td>
                        <td class="py-3.5 text-center font-bold">{{ $det->cantidad }}</td>
                        <td class="py-3.5 text-right">$ {{ number_format($det->precio_unitario, 0, ',', '.') }}</td>
                        <td class="py-3.5 text-right">{{ $det->iva }}%</td>
                        <td class="py-3.5 text-right font-black text-gray-900">$ {{ number_format($det->total_linea, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Liquidación Final -->
        <div class="pt-4 border-t-2 border-gray-200 flex justify-end">
            <div class="w-64 space-y-2 text-xs">
                <div class="flex justify-between text-gray-600">
                    <span>Subtotal:</span>
                    <strong class="text-gray-900">$ {{ number_format($venta->subtotal, 0, ',', '.') }}</strong>
                </div>
                <div class="flex justify-between text-gray-600">
                    <span>IVA Total (19%):</span>
                    <strong class="text-gray-900">$ {{ number_format($venta->iva_monto, 0, ',', '.') }}</strong>
                </div>
                <div class="flex justify-between text-base font-black text-gray-900 pt-2 border-t border-gray-200">
                    <span>TOTAL FACTURADO:</span>
                    <span class="emp-invoice-accent text-[#00C897]">$ {{ number_format($venta->total, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        <div class="text-center text-[10px] text-gray-400 mt-12 pt-6 border-t border-gray-100">
            ¡Gracias por comprar en Central Box! • Documento oficial de venta.
        </div>
    </div>

</div>

<style>
    @media print {
        @page {
            size: letter portrait;
            margin: 14mm;
        }
        body {
            background: #ffffff !important;
            display: block !important;
            margin: 0 !important;
            padding: 0 !important;
        }
        .sidebar,
        .sidebar-empleado,
        .emp-bottom-wave,
        .cli-topbar,
        .no-print {
            display: none !important;
        }
        .emp-main-shell,
        .emp-main-body,
        .max-w-3xl {
            margin: 0 !important;
            padding: 0 !important;
            max-width: 100% !important;
            width: 100% !important;
            min-height: auto !important;
            position: static !important;
        }
        .printable-area {
            position: static !important;
            width: 100% !important;
            max-width: 100% !important;
            border: none !important;
            box-shadow: none !important;
            border-radius: 0 !important;
            padding: 0 !important;
            margin: 0 !important;
        }
    }
</style>
@endsection