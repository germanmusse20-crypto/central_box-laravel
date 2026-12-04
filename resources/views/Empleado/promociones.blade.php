@extends('layouts.empleado')

@section('titulo', 'Promociones - Central Box')

@section('contenido')
<div class="w-full max-w-7xl mx-auto space-y-6">

    {{-- ============================================
         CABECERA DEL MÓDULO PROMOCIONES
         ============================================ --}}
    <div class="emp-module-hero">
        <div class="emp-module-hero-left">
            <div class="emp-module-hero-icon" aria-hidden="true">
                <i class="fa-solid fa-tags"></i>
            </div>
            <div>
                <div class="emp-module-kicker">
                    <i class="fa-solid fa-percent"></i> Ofertas Activas
                </div>
                <h1 class="emp-module-title">
                    Promociones <span>vigentes</span>
                </h1>
                <p class="emp-module-subtitle">
                    Consulta las ofertas aprobadas disponibles para los productos activos.
                </p>
            </div>
        </div>

        <div class="emp-module-actions">
            <a href="{{ route('empleado.dashboard') }}" class="emp-btn-glass">
                <i class="fa-solid fa-arrow-left text-xs"></i> Volver al panel
            </a>

            <a href="{{ route('empleado.catalogo.index') }}" class="emp-btn-primary">
                <i class="fa-solid fa-boxes-stacked text-xs"></i> Ver catálogo
            </a>
        </div>
    </div>

    {{-- ============================================
         LISTADO DE PROMOCIONES VIGENTES
         ============================================ --}}
    @if ($promociones->isEmpty())
        <div class="emp-surface-card p-12 text-center">
            <div class="w-14 h-14 mx-auto rounded-2xl emp-icon-box-blue flex items-center justify-center text-2xl mb-3">
                <i class="fa-solid fa-tag"></i>
            </div>
            <h2 class="text-base font-extrabold text-gray-900">No hay promociones vigentes para mostrar</h2>
            <p class="text-xs text-gray-500 mt-1">
                Cuando existan campañas aprobadas y activas, aparecerán aquí automáticamente.
            </p>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach ($promociones as $promocion)
                @php
                    $precioOriginal = $promocion->producto->precio;
                    $precioConDescuento = $precioOriginal * (1 - ($promocion->descuento / 100));
                @endphp

                <article class="emp-surface-card emp-surface-hover p-6 flex flex-col justify-between">
                    <div>
                        <div class="flex items-start justify-between gap-3">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="w-11 h-11 rounded-2xl emp-icon-box-blue flex items-center justify-center text-lg flex-shrink-0">
                                    <i class="fa-solid fa-tag"></i>
                                </div>
                                <div class="min-w-0">
                                    @if ($promocion->producto->categoria)
                                        <span class="emp-cat-tag inline-block text-[10px] font-extrabold uppercase tracking-wider px-2.5 py-0.5 rounded-full mb-1" style="background: #e8f1fe; color: #0b58ca;">
                                            {{ $promocion->producto->categoria->nombre }}
                                        </span>
                                    @endif
                                    <h2 class="text-base font-extrabold text-gray-900 leading-snug">
                                        {{ $promocion->nombre }}
                                    </h2>
                                </div>
                            </div>

                            <span class="flex-shrink-0 rounded-full px-3 py-1 text-xs font-extrabold text-white shadow-sm" style="background: var(--emp-cta-bg);">
                                -{{ number_format($promocion->descuento, 0) }}% OFF
                            </span>
                        </div>

                        <p class="mt-3 text-sm font-semibold text-gray-700">
                            <span class="text-xs font-bold uppercase tracking-wider text-gray-400 mr-1">Producto:</span>
                            {{ $promocion->producto->nombre }}
                        </p>

                        @if ($promocion->descripcion)
                            <p class="mt-2 text-xs text-gray-500 leading-relaxed">
                                {{ $promocion->descripcion }}
                            </p>
                        @endif
                    </div>

                    <div class="mt-5 space-y-3">
                        <div class="p-3.5 rounded-2xl flex items-center justify-between gap-3" style="background: var(--emp-modal-body); border: 1px solid var(--emp-surface-border);">
                            <div>
                                <span class="block text-[10px] font-bold uppercase text-gray-400">Precio normal</span>
                                <span class="text-xs font-bold text-gray-500 line-through">
                                    ${{ number_format($precioOriginal, 0, ',', '.') }}
                                </span>
                            </div>

                            <div class="text-right">
                                <span class="block text-[10px] font-bold uppercase" style="color: var(--emp-accent-strong);">Con promoción</span>
                                <span class="text-lg font-black" style="color: var(--emp-accent-strong);">
                                    ${{ number_format($precioConDescuento, 0, ',', '.') }}
                                </span>
                            </div>
                        </div>

                        <div class="flex items-center gap-2 text-xs text-gray-500 pt-1">
                            <i class="fa-regular fa-calendar-check" style="color: var(--emp-accent);"></i>
                            <span>Vigencia: <strong class="text-gray-700">{{ $promocion->fecha_inicio }}</strong> a <strong class="text-gray-700">{{ $promocion->fecha_fin }}</strong></span>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    @endif

</div>
@endsection