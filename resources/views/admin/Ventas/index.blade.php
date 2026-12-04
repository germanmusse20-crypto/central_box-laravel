@extends(auth()->user()->rol === 'Vendedor' ? 'layouts.empleado' : 'layouts.admin')

@section('titulo', 'Historial de Ventas - Central Box')

@section('contenido')
@php
    $esEmpleado = auth()->user()->rol === 'Vendedor';
@endphp

@if($esEmpleado)
<style>
    .emp-theme-masculino .emp-hist-surface {
        border-color: #d5e4fa !important;
        box-shadow: 0 10px 26px -9px rgba(15, 45, 95, 0.10) !important;
    }
    .emp-theme-masculino .emp-hist-thead {
        background: #eff6ff !important;
        color: #16345c !important;
        border-bottom: 1px solid #d5e4fa !important;
    }
    .emp-theme-masculino .emp-hist-row:hover {
        background: #f5f9ff !important;
    }
    .emp-theme-masculino .emp-hist-total {
        color: #0b61da !important;
    }
    .emp-theme-masculino .emp-hist-badge {
        background: #e8f3ff !important;
        color: #0b58ca !important;
        border-color: #bdd9fc !important;
    }
    .emp-theme-masculino .emp-hist-btn {
        background: #e8f1fe !important;
        color: #0b58ca !important;
    }
    .emp-theme-masculino .emp-hist-btn:hover {
        background: #0b61da !important;
        color: #ffffff !important;
    }
</style>
@endif

<div class="max-w-7xl mx-auto space-y-6">

    <!-- CABECERA -->
    @if($esEmpleado)
        <div class="emp-module-hero">
            <div class="emp-module-hero-left">
                <div class="emp-module-hero-icon" aria-hidden="true">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                </div>
                <div>
                    <div class="emp-module-kicker">
                        <i class="fa-solid fa-receipt"></i> Transacciones Comerciales
                    </div>
                    <h2 class="emp-module-title">
                        Historial de <span>Ventas</span>
                    </h2>
                    <p class="emp-module-subtitle">
                        Auditoría de ventas generadas, estados de orden y comprobantes fiscales.
                    </p>
                </div>
            </div>

            <div class="emp-module-actions">
                <a href="{{ route('empleado.dashboard') }}" class="emp-btn-glass">
                    <i class="fa-solid fa-arrow-left text-xs"></i> Volver al panel
                </a>
                <a href="{{ route('empleado.ventas.create') }}" class="emp-btn-primary">
                    <i class="fa-solid fa-circle-plus"></i> Nueva venta
                </a>
            </div>
        </div>
    @else
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
            <div>
                <div class="flex items-center gap-2 text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">
                    <i class="fa-solid fa-receipt text-[#00C897]"></i> Transacciones Comerciales
                </div>
                <h2 class="text-2xl font-black text-gray-900">Historial de Ventas</h2>
                <p class="text-xs text-gray-500 mt-0.5">Auditoría de ventas generadas, estados de orden y comprobantes fiscales</p>
            </div>
        </div>
    @endif

    <!-- TABLA DE VENTAS -->
    <div class="emp-hist-surface bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-gray-600">
                <thead class="emp-hist-thead bg-gray-50/70 text-gray-700 text-xs font-bold uppercase tracking-wider border-b border-gray-100">
                    <tr>
                        <th class="py-4 px-6">Factura</th>
                        <th class="py-4 px-6">Fecha & Hora</th>
                        <th class="py-4 px-6">Cliente</th>
                        <th class="py-4 px-6">Subtotal</th>
                        <th class="py-4 px-6">IVA (19%)</th>
                        <th class="py-4 px-6">Total</th>
                        <th class="py-4 px-6 text-center">Estado</th>
                        <th class="py-4 px-6 text-center">Acción</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($ventas as $vta)
                        <tr class="emp-hist-row hover:bg-gray-50/50 transition">
                            <td class="py-4 px-6 font-black text-gray-900">#{{ $vta->id_venta }}</td>
                            <td class="py-4 px-6 text-xs text-gray-400">{{ $vta->fecha }}</td>
                            <td class="py-4 px-6 font-semibold text-gray-800">{{ $vta->cliente->nombre ?? 'Consumidor Final' }}</td>
                            <td class="py-4 px-6 text-xs text-gray-500">$ {{ number_format($vta->subtotal, 0, ',', '.') }}</td>
                            <td class="py-4 px-6 text-xs text-gray-500">$ {{ number_format($vta->iva_monto, 0, ',', '.') }}</td>
                            <td class="emp-hist-total py-4 px-6 font-black text-emerald-600">$ {{ number_format($vta->total, 0, ',', '.') }}</td>
                            <td class="py-4 px-6 text-center">
                                <span class="emp-hist-badge px-2.5 py-1 text-[11px] font-bold rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 capitalize">
                                    {{ $vta->estado }}
                                </span>
                            </td>
                            <td class="py-4 px-6 text-center">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route($esEmpleado ? 'empleado.ventas.show' : 'admin.ventas.show', $vta->id_venta) }}" class="emp-hist-btn inline-flex items-center gap-1.5 px-3 py-1.5 bg-gray-100 hover:bg-emerald-50 hover:text-emerald-700 text-gray-700 rounded-lg text-xs font-bold transition">
                                        <i class="fa-solid fa-print"></i> Imprimir / Ver
                                    </a>
                                    <a href="{{ route($esEmpleado ? 'empleado.ventas.pdf' : 'admin.ventas.pdf', $vta->id_venta) }}" class="inline-flex items-center gap-1 px-2.5 py-1.5 bg-red-50 hover:bg-red-100 text-red-700 rounded-lg text-xs font-bold transition" title="Descargar factura digital en PDF">
                                        <i class="fa-solid fa-file-pdf"></i> PDF
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-12 text-center text-gray-400">No hay ventas registradas aún.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($ventas->hasPages())
            <div class="p-4 border-t border-gray-100">
                {{ $ventas->links() }}
            </div>
        @endif
    </div>

</div>
@endsection