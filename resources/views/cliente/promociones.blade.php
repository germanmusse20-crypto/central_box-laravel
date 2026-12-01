@extends('layouts.cliente')

@section('titulo', 'Promociones Vigentes')

@section('contenido')
    <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">
                <i class="fa-solid fa-tag text-[#00C897]"></i> Ofertas Especiales
            </div>
            <h1 class="text-2xl font-black text-gray-900">Promociones Vigentes</h1>
            <p class="text-xs text-gray-500 mt-0.5">Aprovecha descuentos activos aprobados en Central Box.</p>
        </div>
        <a href="{{ url('/#promociones') }}" class="inline-flex items-center gap-2 bg-[#00C897] hover:bg-[#009e77] text-white text-xs font-bold py-2.5 px-5 rounded-xl transition">
            <i class="fa-solid fa-bag-shopping"></i> Ir a Comprar
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($promociones as $promocion)
            @php
                $precioOriginal = (float) $promocion->producto->precio;
                $precioConDescuento = $precioOriginal * (1 - ((float) $promocion->descuento / 100));
            @endphp

            <article class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm flex flex-col justify-between space-y-4">
                <div>
                    <div class="flex items-center justify-between gap-2 mb-3">
                        <span class="text-[10px] font-bold text-gray-400 uppercase">
                            {{ $promocion->producto->categoria->nombre ?? 'General' }}
                        </span>
                        <span class="px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-xs font-extrabold">
                            -{{ number_format($promocion->descuento, 0) }}% DCTO
                        </span>
                    </div>

                    <h2 class="text-lg font-extrabold text-gray-900">{{ $promocion->nombre }}</h2>
                    <p class="text-xs font-semibold text-[#00C897] mt-1">{{ $promocion->producto->nombre }}</p>

                    @if($promocion->descripcion)
                        <p class="text-xs text-gray-500 mt-2 leading-relaxed">{{ $promocion->descripcion }}</p>
                    @endif
                </div>

                <div class="pt-4 border-t border-gray-100 flex items-center justify-between text-xs">
                    <div>
                        <span class="block text-gray-400">Antes: <s>$ {{ number_format($precioOriginal, 0, ',', '.') }}</s></span>
                        <span class="text-lg font-black text-[#00C897]">$ {{ number_format($precioConDescuento, 0, ',', '.') }}</span>
                    </div>
                    <span class="text-[11px] text-gray-400 text-right">
                        Hasta:<br><strong class="text-gray-700">{{ $promocion->fecha_fin }}</strong>
                    </span>
                </div>
            </article>
        @empty
            <div class="col-span-full bg-white p-12 rounded-2xl border border-gray-100 text-center text-gray-400">
                <i class="fa-solid fa-tag text-3xl mb-2 opacity-40"></i>
                <p class="text-sm font-bold text-gray-700">No hay promociones vigentes por ahora</p>
            </div>
        @endforelse
    </div>
@endsection