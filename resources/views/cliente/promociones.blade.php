@extends('layouts.cliente')

@section('titulo', 'Promociones Vigentes')

@section('contenido')
@php
    $esFemenino = strtolower((string) (Auth::user()->sexo ?? '')) === 'femenino';
    $promoImg = $esFemenino ? 'cli-promo-bag.jpg' : 'cli-m-promo-bag.jpg';
@endphp
    <section class="cli-module-hero">
        <div class="relative" style="z-index: 2;">
            <div class="cli-hero-eyebrow">
                <i class="fa-solid fa-tag"></i> Ofertas Especiales
            </div>
            <h1 class="cli-hero-title">
                Promociones <span class="cli-hero-title-accent">Vigentes</span>
            </h1>
            <p class="cli-hero-sub">
                Aprovecha descuentos activos aprobados en Central Box y ahorra en tus productos favoritos.
            </p>
        </div>

        <a href="{{ url('/#promociones') }}" class="cli-btn-primary">
            <i class="fa-solid fa-bag-shopping"></i> Ir a Comprar
        </a>
    </section>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($promociones as $promocion)
            @php
                $precioOriginal = (float) $promocion->producto->precio;
                $precioConDescuento = $precioOriginal * (1 - ((float) $promocion->descuento / 100));
            @endphp

            <article class="cli-card-hover flex flex-col justify-between space-y-4" style="padding: 24px;">
                <div>
                    <div class="flex items-center justify-between gap-2 mb-3">
                        <span class="cli-badge-purple uppercase">
                            {{ $promocion->producto->categoria->nombre ?? 'General' }}
                        </span>
                        <span class="cli-badge-royal">
                            <span style="color:#fde047;">-{{ number_format($promocion->descuento, 0) }}%</span> DCTO
                        </span>
                    </div>

                    <h2 class="text-lg font-extrabold" style="color: var(--cli-text-dark);">{{ $promocion->nombre }}</h2>
                    <p class="text-xs font-bold mt-1" style="color: var(--cli-accent);">{{ $promocion->producto->nombre }}</p>

                    @if($promocion->descripcion)
                        <p class="text-xs mt-2 leading-relaxed" style="color: var(--cli-text-muted);">{{ $promocion->descripcion }}</p>
                    @endif
                </div>

                <div class="flex items-center justify-between text-xs" style="background: var(--cli-surface-soft); border: 1px solid var(--cli-border); border-radius: 14px; padding: 12px 15px;">
                    <div>
                        <span class="block" style="color: var(--cli-text-muted);">Antes: <s>$ {{ number_format($precioOriginal, 0, ',', '.') }}</s></span>
                        <span class="text-lg font-black" style="color:#059669;">$ {{ number_format($precioConDescuento, 0, ',', '.') }}</span>
                    </div>
                    <span class="text-right" style="font-size: 11px; color: var(--cli-text-muted);">
                        Válido hasta:<br><strong style="color: var(--cli-text-dark);">{{ $promocion->fecha_fin }}</strong>
                    </span>
                </div>
            </article>
        @empty
            <div class="col-span-full cli-promo-banner-strip">
                <div class="flex items-center gap-4">
                    <img src="{{ asset('images/' . $promoImg) }}"
                         alt="Promociones Central Box"
                         style="width: 72px; height: 72px; object-fit: cover; border-radius: 16px; box-shadow: 0 10px 20px -8px rgba(0, 0, 0, 0.4);">
                    <div>
                        <p class="text-base font-extrabold">No hay promociones vigentes por ahora</p>
                        <p class="text-xs" style="color: var(--cli-promo-sub);">Explora todo nuestro catálogo disponible y vuelve pronto para nuevas ofertas.</p>
                    </div>
                </div>
                <a href="{{ route('cliente.catalogo.index') }}" class="cli-btn-white">
                    <i class="fa-solid fa-table-cells"></i> Ver catálogo
                </a>
            </div>
        @endforelse
    </div>
@endsection
