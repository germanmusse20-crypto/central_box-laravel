@extends('layouts.cliente')

@section('titulo', 'Catálogo de Productos')

@section('contenido')
    <section class="cli-module-hero">
        <div class="relative" style="z-index: 2;">
            <h1 class="cli-hero-title">
                Catálogo de <span class="cli-hero-title-accent">Productos Disponibles</span>
            </h1>
            <p class="cli-hero-sub">
                Explora los productos con existencias listas para tu pedido y aprovecha las ofertas vigentes.
            </p>
            @if(filled(request('q')))
                <div class="mt-3">
                    <span class="cli-badge-purple">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        Búsqueda reciente: "{{ request('q') }}"
                    </span>
                </div>
            @endif
        </div>

        <a href="{{ url('/#productos') }}" class="cli-btn-primary">
            <i class="fa-solid fa-cart-shopping"></i> Comprar en Tienda
        </a>
    </section>

    @include('partials.catalogo-disponible-contenido')
@endsection
