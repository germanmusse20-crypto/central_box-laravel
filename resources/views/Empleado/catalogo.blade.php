@extends('layouts.empleado')

@section('titulo', 'Catálogo Disponible - Central Box')

@section('contenido')
<div class="w-full max-w-7xl mx-auto space-y-6">

    {{-- ============================================
         CABECERA DEL MÓDULO CATÁLOGO DISPONIBLE
         ============================================ --}}
    <div class="emp-module-hero">
        <div class="emp-module-hero-left">
            <div class="emp-module-hero-icon" aria-hidden="true">
                <i class="fa-solid fa-table-cells"></i>
            </div>
            <div>
                <div class="emp-module-kicker">
                    <i class="fa-solid fa-layer-group"></i> Catálogo Disponible
                </div>
                <h1 class="emp-module-title">
                    Productos disponibles <span>para la venta</span>
                </h1>
                <p class="emp-module-subtitle">
                    Consulta precios, categorías, promociones vigentes y unidades reales en stock.
                </p>
            </div>
        </div>

        <div class="emp-module-actions">
            <a href="{{ route('empleado.dashboard') }}" class="emp-btn-glass">
                <i class="fa-solid fa-arrow-left text-xs"></i> Volver al panel
            </a>

            <button type="button" onclick="abrirModalPos()" class="emp-btn-primary">
                <i class="fa-solid fa-cart-plus"></i> Nueva venta
            </button>
        </div>
    </div>

    @include('partials.catalogo-disponible-contenido')

</div>

@include('partials.modal-pos-venta')
@endsection