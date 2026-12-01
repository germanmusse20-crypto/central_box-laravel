@extends('layouts.cliente')

@section('titulo', 'Mi Resumen')

@section('contenido')
    <!-- BANNER DE BIENVENIDA -->
    <div class="relative overflow-hidden p-8 bg-white border border-gray-100 shadow-sm" style="border-radius: 24px;">
        <div class="relative z-10 flex flex-col sm:flex-row sm:items-center justify-between gap-6">
            <div>
                <h1 class="font-black tracking-tight text-gray-900" style="font-size: 34px; line-height: 1.15;">
                    {{ $saludo }}, <span class="text-[#00C897]">{{ Auth::user()->nombre }}</span>
                </h1>
                <p class="text-gray-600 mt-2 leading-relaxed" style="font-size: 15px;">
                    Desde aquí puedes revisar tus pedidos recientes, verificar tus comprobantes, mantenerte al día tu información de entrega y las promociones mas increibles.
                </p>
            </div>
            <a href="{{ url('/') }}" class="inline-flex items-center gap-2 bg-[#00C897] hover:bg-[#009e77] text-white font-bold py-3.5 px-6 rounded-xl shadow-md transition transform hover:-translate-y-0.5 flex-shrink-0" style="font-size: 14px;">
                <i class="fa-solid fa-bag-shopping"></i> Seguir Comprando
            </a>
        </div>
    </div>

    <!-- FILA DE 3 KPIS PARA EL CLIENTE -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- KPI 1 -->
        <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-xs flex items-center justify-between">
            <div>
                <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">Compras Realizadas</span>
                <h3 class="text-2xl font-black text-gray-900 mt-1">{{ $misCompras->count() }} pedidos</h3>
            </div>
            <div class="w-12 h-12 rounded-xl bg-emerald-50 text-[#00C897] flex items-center justify-center text-xl">
                <i class="fa-solid fa-receipt"></i>
            </div>
        </div>

        <!-- KPI 2 -->
        <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-xs flex items-center justify-between">
            <div>
                <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">Total Comprado</span>
                <h3 class="text-2xl font-black text-emerald-600 mt-1">$ {{ number_format($totalGastado ?? 0, 0, ',', '.') }}</h3>
            </div>
            <div class="w-12 h-12 rounded-xl bg-emerald-50 text-[#00C897] flex items-center justify-center text-xl">
                <i class="fa-solid fa-wallet"></i>
            </div>
        </div>

        <!-- KPI 3: Dirección -->
        <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-xs flex items-center justify-between">
            <div class="truncate mr-2">
                <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">Dirección de Entrega</span>
                <h3 class="text-xs font-bold text-gray-800 mt-1 truncate">{{ Auth::user()->direccion ?? 'Sin dirección guardada' }}</h3>
                <p class="text-[11px] text-gray-400">Tel: {{ Auth::user()->telefono ?? 'N/A' }}</p>
            </div>
            <a href="{{ route('cliente.perfil.index') }}" class="w-10 h-10 rounded-xl bg-gray-50 hover:bg-emerald-50 text-gray-500 hover:text-emerald-600 flex items-center justify-center text-sm transition" title="Editar Dirección">
                <i class="fa-solid fa-pen-to-square"></i>
            </a>
        </div>
    </div>

    <!-- TABLA DE HISTORIAL DE COMPRAS RECIENTES -->
    <div class="bg-white rounded-2xl border border-gray-100 shadow-xs overflow-hidden">
        <div class="p-6 border-b border-gray-100 flex items-center justify-between">
            <div>
                <h3 class="text-base font-black text-gray-900">Mis Pedidos Recientes</h3>
                <p class="text-xs text-gray-400 mt-0.5">Historial y estado de tus compras en Central Box</p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-gray-600">
                <thead class="bg-gray-50/70 text-gray-700 font-bold uppercase tracking-wider border-b border-gray-100">
                    <tr>
                        <th class="py-4 px-6">Factura</th>
                        <th class="py-4 px-6">Fecha</th>
                        <th class="py-4 px-6">Tipo</th>
                        <th class="py-4 px-6">Ítems</th>
                        <th class="py-4 px-6">Total</th>
                        <th class="py-4 px-6 text-center">Estado</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($misCompras as $vta)
                        @php
                            $esPagado = in_array(strtolower((string) $vta->estado), ['pagado', 'completada']);
                        @endphp
                        <tr class="hover:bg-gray-50/50 transition">
                            <td class="py-4 px-6 font-black text-gray-900">#{{ $vta->id_venta }}</td>
                            <td class="py-4 px-6 text-gray-400">{{ $vta->fecha }}</td>
                            <td class="py-4 px-6 capitalize font-medium">{{ $vta->tipo_venta }}</td>
                            <td class="py-4 px-6 font-bold text-gray-700">{{ $vta->detalles_count ?? 0 }}</td>
                            <td class="py-4 px-6 font-black text-gray-900">$ {{ number_format($vta->total, 0, ',', '.') }}</td>
                            <td class="py-4 px-6 text-center">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase {{ $esPagado ? 'bg-emerald-50 text-emerald-600 border border-emerald-200' : 'bg-amber-50 text-amber-600 border border-amber-200' }}">
                                    {{ $vta->estado }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-gray-400">
                                <i class="fa-solid fa-basket-shopping text-3xl mb-2 text-gray-200 block"></i>
                                Aún no has realizado ninguna compra en Central Box.<br>
                                
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection