@extends('layouts.cliente')

@section('titulo', 'Mis Compras')

@section('contenido')
    <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">
                <i class="fa-solid fa-bag-shopping text-[#00C897]"></i> Compras
            </div>
            <h1 class="text-2xl font-black text-gray-900">Historial de Mis Compras</h1>
            <p class="text-xs text-gray-500 mt-0.5">Consulta tus pedidos realizados, su estado y descarga o imprime tu recibo.</p>
        </div>
        <div class="flex items-center gap-3">
            <div class="bg-gray-50 border border-gray-100 px-4 py-2 rounded-xl text-center">
                <span class="block text-[10px] font-bold text-gray-400 uppercase">Pedidos</span>
                <span class="text-lg font-black text-gray-900">{{ $conteoCompras }}</span>
            </div>
            <div class="bg-emerald-50 border border-emerald-200 px-4 py-2 rounded-xl text-center">
                <span class="block text-[10px] font-bold text-emerald-700 uppercase">Total Invertido</span>
                <span class="text-lg font-black text-emerald-700">$ {{ number_format($totalGastado ?? 0, 0, ',', '.') }}</span>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-gray-600">
                <thead class="bg-gray-50/70 text-gray-700 font-bold uppercase tracking-wider border-b border-gray-100">
                    <tr>
                        <th class="py-4 px-6">Factura</th>
                        <th class="py-4 px-6">Fecha</th>
                        <th class="py-4 px-6">Canal</th>
                        <th class="py-4 px-6 text-center">Ítems</th>
                        <th class="py-4 px-6">Total</th>
                        <th class="py-4 px-6 text-center">Estado</th>
                        <th class="py-4 px-6 text-center">Recibo</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($compras as $vta)
                        @php
                            $esPagado = in_array(strtolower((string) $vta->estado), ['pagado', 'completada']);
                        @endphp
                        <tr class="hover:bg-gray-50/50 transition">
                            <td class="py-4 px-6 font-black text-gray-900">#{{ $vta->id_venta }}</td>
                            <td class="py-4 px-6 text-gray-400">{{ $vta->fecha }}</td>
                            <td class="py-4 px-6 capitalize font-medium">{{ $vta->tipo_venta ?? 'online' }}</td>
                            <td class="py-4 px-6 text-center font-bold text-gray-700">{{ $vta->detalles_count ?? 0 }}</td>
                            <td class="py-4 px-6 font-black text-[#00C897]">$ {{ number_format($vta->total, 0, ',', '.') }}</td>
                            <td class="py-4 px-6 text-center">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase {{ $esPagado ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-amber-50 text-amber-600' }}">
                                    {{ $vta->estado }}
                                </span>
                            </td>
                            <td class="py-4 px-6 text-center">
                                <a href="{{ route('cliente.compras.show', $vta->id_venta) }}"
                                   class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-gray-100 hover:bg-emerald-50 hover:text-emerald-700 text-gray-700 rounded-lg text-xs font-bold transition">
                                    <i class="fa-solid fa-file-invoice"></i> Ver Recibo
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-gray-400">
                                <i class="fa-solid fa-basket-shopping text-3xl mb-2 text-gray-200 block"></i>
                                Todavía no tienes compras registradas.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($compras->hasPages())
            <div class="p-4 border-t border-gray-100">
                {{ $compras->links() }}
            </div>
        @endif
    </div>
@endsection