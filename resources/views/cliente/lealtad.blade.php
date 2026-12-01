@extends('layouts.cliente')

@section('titulo', 'Puntos de Lealtad')

@section('contenido')
    <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
        <div class="flex items-center gap-2 text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">
            <i class="fa-solid fa-star text-[#00C897]"></i> Programa de Fidelidad
        </div>
        <h1 class="text-2xl font-black text-gray-900">Mis Puntos de Lealtad</h1>
        <p class="text-xs text-gray-500 mt-0.5">Ganas <strong>1 punto por cada $ 1.000</strong> en compras completadas en Central Box.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-xs flex items-center justify-between">
            <div>
                <span class="text-xs font-bold text-gray-400 uppercase">Puntos Acumulados</span>
                <h3 class="text-3xl font-black text-[#00C897] mt-1">{{ $puntosTotales }} pts</h3>
            </div>
            <div class="w-12 h-12 rounded-xl bg-emerald-50 text-[#00C897] flex items-center justify-center text-xl">
                <i class="fa-solid fa-star"></i>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-xs flex items-center justify-between">
            <div>
                <span class="text-xs font-bold text-gray-400 uppercase">Nivel Actual</span>
                <h3 class="text-2xl font-black text-gray-900 mt-1">{{ $nivel }}</h3>
                <p class="text-[11px] text-gray-400 mt-0.5">
                    {{ $siguienteMeta ? 'Te faltan ' . max(0, $siguienteMeta - $puntosTotales) . ' pts para subir' : '¡Nivel máximo alcanzado!' }}
                </p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-xl">
                <i class="fa-solid fa-award"></i>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-xs flex items-center justify-between">
            <div>
                <span class="text-xs font-bold text-gray-400 uppercase">Compras Válidas</span>
                <h3 class="text-2xl font-black text-gray-900 mt-1">{{ $comprasValidas->count() }}</h3>
                <p class="text-[11px] text-gray-400 mt-0.5">Total: $ {{ number_format($totalInvertido, 0, ',', '.') }}</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-xl">
                <i class="fa-solid fa-bag-shopping"></i>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-gray-100">
            <h3 class="text-base font-black text-gray-900">Detalle de Puntos por Compra</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-gray-600">
                <thead class="bg-gray-50/70 text-gray-700 font-bold uppercase border-b border-gray-100">
                    <tr>
                        <th class="py-4 px-6">Factura</th>
                        <th class="py-4 px-6">Fecha</th>
                        <th class="py-4 px-6">Valor Compra</th>
                        <th class="py-4 px-6 text-right">Puntos Ganados</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($comprasValidas as $vta)
                        <tr class="hover:bg-gray-50/50 transition">
                            <td class="py-4 px-6 font-black text-gray-900">#{{ $vta->id_venta }}</td>
                            <td class="py-4 px-6 text-gray-400">{{ $vta->fecha }}</td>
                            <td class="py-4 px-6 font-semibold text-gray-800">$ {{ number_format($vta->total, 0, ',', '.') }}</td>
                            <td class="py-4 px-6 text-right font-black text-[#00C897]">+{{ (int) floor($vta->total / 1000) }} pts</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-10 text-center text-gray-400">Realiza tu primera compra para empezar a sumar puntos.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection