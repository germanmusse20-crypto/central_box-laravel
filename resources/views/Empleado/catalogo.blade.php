@extends('layouts.empleado')

@section('titulo', 'Catálogo Disponible - Central Box')

@section('contenido')
<div class="w-full max-w-7xl mx-auto space-y-6">

    {{-- ============================================
         CABECERA DEL MÓDULO CATÁLOGO DISPONIBLE
         ============================================ --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
        <div>
            <div class="flex items-center gap-2 text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">
                <i class="fa-solid fa-table-cells text-[#00C897]"></i> Catálogo Disponible
            </div>
            <h1 class="text-2xl font-black text-gray-900">Productos disponibles para la venta</h1>
            <p class="text-xs text-gray-500 mt-0.5">
                Consulta precios, categorías, promociones vigentes y unidades reales en stock.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <a href="{{ route('empleado.dashboard') }}"
               class="inline-flex items-center gap-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-bold py-2.5 px-4 rounded-xl transition">
                <i class="fa-solid fa-arrow-left text-xs"></i> Volver al panel
            </a>

            <button type="button" onclick="abrirModalPos()"
                    class="inline-flex items-center gap-2 bg-[#00C897] hover:bg-[#009e77] text-white text-sm font-bold py-2.5 px-5 rounded-xl transition shadow-md shadow-emerald-500/20 cursor-pointer">
                <i class="fa-solid fa-cart-plus"></i> Nueva venta
            </button>
        </div>
    </div>

    @include('partials.catalogo-disponible-contenido')

</div>

@include('partials.modal-pos-venta')
@endsection
