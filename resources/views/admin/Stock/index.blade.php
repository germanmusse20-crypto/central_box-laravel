@extends(auth()->user()->rol === 'Vendedor' ? 'layouts.empleado' : 'layouts.admin')

@section('titulo', 'Kardex y Gestión de Stock - Central Box')

@section('contenido')
@php
    $esEmpleado = auth()->user()->rol === 'Vendedor';
@endphp

@if($esEmpleado)
<style>
    .emp-theme-masculino .emp-stock-surface {
        border-color: #d5e4fa !important;
        box-shadow: 0 10px 26px -9px rgba(15, 45, 95, 0.10) !important;
    }
    .emp-theme-masculino .emp-stock-card-ok {
        background: linear-gradient(135deg, #f7fbff 0%, #edf5ff 100%) !important;
        border-color: #cde0fa !important;
    }
    .emp-theme-masculino .emp-stock-badge-ok {
        background: #e1efff !important;
        color: #0b58ca !important;
        border: 1px solid #bfdafa;
    }
    .emp-theme-masculino .emp-stock-thead {
        background: #eff6ff !important;
        color: #16345c !important;
        border-bottom: 1px solid #d5e4fa !important;
    }
    .emp-theme-masculino .emp-stock-row:hover {
        background: #f5f9ff !important;
    }
</style>
@endif

<div class="max-w-7xl mx-auto space-y-6">

    <!-- CABECERA -->
    @if($esEmpleado)
        <div class="emp-module-hero">
            <div class="emp-module-hero-left">
                <div class="emp-module-hero-icon" aria-hidden="true">
                    <i class="fa-solid fa-boxes-stacked"></i>
                </div>
                <div>
                    <div class="emp-module-kicker">
                        <i class="fa-solid fa-warehouse"></i> Control de Existencias
                    </div>
                    <h2 class="emp-module-title">
                        Consulta de <span>inventario</span>
                    </h2>
                    <p class="emp-module-subtitle">
                        Consulta las existencias y los movimientos recientes de productos.
                    </p>
                </div>
            </div>

            <div class="emp-module-actions">
                <a href="{{ route('empleado.dashboard') }}" class="emp-btn-glass">
                    <i class="fa-solid fa-arrow-left text-xs"></i> Volver al panel
                </a>
                <a href="{{ route('empleado.catalogo.index') }}" class="emp-btn-primary">
                    <i class="fa-solid fa-table-cells"></i> Ver catálogo
                </a>
            </div>
        </div>
    @else
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
            <div>
                <div class="flex items-center gap-1 text-xs font-bold text-gray-400 uppercase tracking-wider mb-5">
                    <i class="fa-solid fa-boxes-stacked text-[#00C897]"></i> Control de Existencias
                </div>
                <h2 class="text-2xl font-black text-gray-900">Gestión de Stock</h2>
                <p class="text-xs text-gray-500 mt-0.5">Realiza ajustes directos de inventario.</p>
            </div>
        </div>
    @endif

    <!-- CUADRÍCULA DE EXISTENCIAS / AJUSTE RÁPIDO POR PRODUCTO -->
    <div class="emp-stock-surface bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
        <h3 class="text-sm font-bold text-gray-800 uppercase tracking-wider mb-4">
            {{ $esEmpleado ? 'Existencias por Producto' : 'Ajustar Stock de Productos' }}
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($productos as $prod)
                <div class="p-5 rounded-2xl border {{ $prod->stock <= $prod->stock_minimo ? 'border-red-200 bg-red-50/20' : 'emp-stock-card-ok border-gray-100 bg-gray-50/50' }} flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-xs font-bold uppercase {{ $esEmpleado ? 'text-blue-700' : 'text-gray-400' }}">{{ $prod->categoria->nombre ?? 'General' }}</span>
                            <span class="px-2.5 py-0.5 text-xs font-extrabold rounded-full {{ $prod->stock <= $prod->stock_minimo ? 'bg-red-100 text-red-700' : 'emp-stock-badge-ok bg-emerald-100 text-emerald-700' }}">
                                {{ $prod->stock }} en stock
                            </span>
                        </div>
                        <h4 class="font-bold text-gray-900 text-sm leading-tight">{{ $prod->nombre }}</h4>
                        <p class="text-[11px] text-gray-500 mt-1">Mínimo sugerido: {{ $prod->stock_minimo }} unidades</p>
                    </div>

                    @if(!$esEmpleado)
                        <!-- FORMULARIO DE AJUSTE RÁPIDO (SOLO ADMIN) -->
                        <form action="{{ route('admin.stock.ajustar', $prod->id) }}" method="POST" class="mt-4 pt-3 border-t border-gray-200/60 space-y-3">
                            @csrf
                            <div class="grid grid-cols-2 gap-2">
                                <select name="tipo" required class="rounded-xl border-gray-200 text-xs py-1.5 focus:border-[#00C897] focus:ring-[#00C897]">
                                    <option value="entrada">+ Entrada</option>
                                    <option value="salida">- Salida</option>
                                    <option value="ajuste">Ajuste Fijo</option>
                                </select>
                                <input type="number" name="cantidad" min="1" placeholder="Cant." required
                                    class="rounded-xl border-gray-200 text-xs py-1.5 focus:border-[#00C897] focus:ring-[#00C897]">
                            </div>
                            <input type="text" name="motivo" placeholder="Motivo (ej: Compra factura #12)" required
                                class="w-full rounded-xl border-gray-200 text-xs py-1.5 focus:border-[#00C897] focus:ring-[#00C897]">

                            <button type="submit" class="w-full bg-gray-900 hover:bg-[#00C897] text-white text-xs font-bold py-2 rounded-xl transition cursor-pointer">
                                Registrar Movimiento
                            </button>
                        </form>
                    @else
                        <div class="mt-4 pt-3 flex items-center justify-between text-xs text-gray-500" style="border-top: 1px solid #d5e4fa;">
                            <span>Solo consulta de inventario</span>
                            <span class="font-bold {{ $prod->stock <= $prod->stock_minimo ? 'text-red-600' : 'text-blue-700' }}">
                                {{ $prod->stock <= $prod->stock_minimo ? 'Requiere reposición' : 'Stock óptimo' }}
                            </span>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>

        @if($productos->hasPages())
            <div class="mt-6 pt-4 border-t border-gray-100">
                {{ $productos->links() }}
            </div>
        @endif
    </div>

    <!-- TABLA DE MOVIMIENTOS RECIENTES (KARDEX AUDITORÍA) -->
    <div class="emp-stock-surface bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-gray-100">
            <h3 class="font-bold text-gray-900 text-base">Auditoría de Movimientos</h3>
            <p class="text-xs text-gray-500">Historial de entradas, salidas y motivos registrados en el sistema</p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-gray-600">
                <thead class="emp-stock-thead bg-gray-50/70 text-gray-700 text-xs font-bold uppercase tracking-wider border-b border-gray-100">
                    <tr>
                        <th class="py-3.5 px-6">Fecha & Hora</th>
                        <th class="py-3.5 px-6">Producto</th>
                        <th class="py-3.5 px-6">Tipo</th>
                        <th class="py-3.5 px-6 text-center">Cantidad</th>
                        <th class="py-3.5 px-6 text-center">Stock Anterior → Nuevo</th>
                        <th class="py-3.5 px-6">Motivo</th>
                        <th class="py-3.5 px-6">Responsable</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($movimientos as $mov)
                        <tr class="emp-stock-row hover:bg-gray-50/50 transition">
                            <td class="py-3.5 px-6 text-xs text-gray-400">{{ $mov->created_at }}</td>
                            <td class="py-3.5 px-6 font-bold text-gray-800">{{ $mov->producto->nombre ?? 'Producto eliminado' }}</td>
                            <td class="py-3.5 px-6">
                                @if($mov->tipo === 'entrada')
                                    <span class="px-2 py-0.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-700">Entrada</span>
                                @elseif($mov->tipo === 'salida')
                                    <span class="px-2 py-0.5 rounded-full text-xs font-bold bg-red-100 text-red-700">Salida</span>
                                @else
                                    <span class="px-2 py-0.5 rounded-full text-xs font-bold bg-blue-100 text-blue-700">Ajuste</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-6 text-center font-black text-gray-900">{{ $mov->cantidad }}</td>
                            <td class="py-3.5 px-6 text-center text-xs font-semibold text-gray-500">
                                {{ $mov->stock_anterior }} → <strong class="text-gray-900">{{ $mov->stock_nuevo }}</strong>
                            </td>
                            <td class="py-3.5 px-6 text-xs text-gray-600">{{ $mov->motivo ?? 'Sin motivo especificado' }}</td>
                            <td class="py-3.5 px-6 text-xs font-medium text-gray-800">{{ $mov->usuario->nombre ?? 'Sistema' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-gray-400">No hay movimientos registrados.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection