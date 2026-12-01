@extends('layouts.cliente')

@section('titulo', 'Catálogo de Productos')

@section('contenido')
    <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">
                <i class="fa-solid fa-table-cells text-[#00C897]"></i> Tienda Central Box
            </div>
            <h1 class="text-2xl font-black text-gray-900">Catálogo de Productos Disponibles</h1>
            <p class="text-xs text-gray-500 mt-0.5">Explora los productos con existencias listas para tu pedido.</p>
        </div>

        <a href="{{ url('/#productos') }}"
           class="inline-flex items-center gap-2 bg-[#00C897] hover:bg-[#009e77] text-white text-sm font-bold py-2.5 px-5 rounded-xl transition shadow-md">
            <i class="fa-solid fa-cart-shopping"></i> Comprar en Tienda
        </a>
    </div>

    @include('partials.catalogo-disponible-contenido')
@endsection