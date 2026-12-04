@extends('layouts.empleado')

@section('titulo', 'Promociones - Central Box')

@section('contenido')
@php
    $productosFormMeta = $productos->map(function ($prod): array {
        return [
            'id'        => (int) $prod->id,
            'nombre'    => $prod->nombre,
            'categoria' => $prod->categoria->nombre ?? 'General',
            'precio'    => (float) $prod->precio,
            'stock'     => (int) $prod->stock,
        ];
    })->values();
@endphp

<style>
    .emp-promo-layout {
        display: grid;
        grid-template-columns: 1fr;
        gap: 24px;
    }
    @media (min-width: 1024px) {
        .emp-promo-layout {
            grid-template-columns: 1.35fr 0.95fr;
            align-items: start;
        }
    }
    .emp-promo-fields-2 {
        display: grid;
        grid-template-columns: 1fr;
        gap: 16px;
    }
    @media (min-width: 640px) {
        .emp-promo-fields-2 {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }
    .emp-promo-form-head {
        background: var(--emp-hero-gradient);
        color: #ffffff;
        padding: 20px 26px;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
    }
    .emp-promo-label {
        display: block;
        font-size: 12px;
        font-weight: 800;
        color: #1e293b;
        margin-bottom: 6px;
        letter-spacing: 0.02em;
    }
    .emp-promo-input {
        width: 100%;
        border: 1.5px solid var(--emp-surface-border);
        background: var(--emp-modal-body);
        border-radius: 14px;
        padding: 10px 14px;
        font-size: 13.5px;
        font-weight: 600;
        color: #0f172a;
        transition: border-color 0.18s ease, box-shadow 0.18s ease, background-color 0.18s ease;
    }
    .emp-promo-input:focus {
        background: #ffffff;
        border-color: var(--emp-accent);
        box-shadow: 0 0 0 3px rgba(27, 142, 255, 0.15);
        outline: none;
    }
    body.emp-theme-femenino .emp-promo-input:focus {
        box-shadow: 0 0 0 3px rgba(255, 122, 112, 0.18);
    }
    .emp-promo-chip {
        padding: 5px 12px;
        border-radius: 9999px;
        font-size: 11.5px;
        font-weight: 800;
        border: 1px solid var(--emp-surface-border);
        background: var(--emp-modal-body);
        color: #334155;
        cursor: pointer;
        transition: all 0.15s ease;
    }
    .emp-promo-chip:hover {
        border-color: var(--emp-accent);
        color: var(--emp-accent-strong);
    }
    .emp-promo-chip--active {
        background: var(--emp-cta-bg);
        border-color: transparent;
        color: #ffffff !important;
        box-shadow: 0 6px 14px -6px rgba(11, 97, 218, 0.45);
    }
    .emp-promo-status-pendiente {
        background: #fffbeb;
        color: #b45309;
        border: 1px solid #fde68a;
    }
    .emp-promo-status-aprobada {
        background: #ecfdf5;
        color: #047857;
        border: 1px solid #a7f3d0;
    }
    .emp-promo-status-rechazada {
        background: #fef2f2;
        color: #b91c1c;
        border: 1px solid #fecaca;
    }
    .emp-promo-status-desactivada {
        background: #f1f5f9;
        color: #475569;
        border: 1px solid #cbd5e1;
    }
    @keyframes empPopCheck {
        0% { transform: scale(0.55); opacity: 0; }
        65% { transform: scale(1.12); opacity: 1; }
        100% { transform: scale(1); opacity: 1; }
    }
    .emp-check-pop {
        animation: empPopCheck 0.38s cubic-bezier(0.16, 1, 0.3, 1) both;
    }
</style>

<div class="w-full max-w-7xl mx-auto space-y-6" x-data="solicitudPromocionForm()" @keydown.escape.window="cerrarModalConfirmacion(); cerrarModalCancelarSolicitud();">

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
                    <i class="fa-solid fa-percent"></i> Gestión y Solicitud de Ofertas
                </div>
                <h1 class="emp-module-title">
                    Promociones <span>y Solicitudes</span>
                </h1>
                <p class="emp-module-subtitle">
                    Propón nuevas promociones para aprobación del Administrador y consulta las campañas activas.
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
         FORMULARIO PARA SOLICITAR PROMOCIÓN AL ADMIN
         ============================================ --}}
    <section class="emp-surface-card overflow-hidden">
        <div class="emp-promo-form-head">
            <div class="flex items-center gap-3 min-w-0">
                <div class="w-11 h-11 rounded-2xl emp-icon-box-blue flex items-center justify-center text-lg flex-shrink-0">
                    <i class="fa-solid fa-bullhorn"></i>
                </div>
                <div class="min-w-0">
                    <span class="inline-flex items-center gap-1.5 text-[11px] font-extrabold uppercase tracking-wider"
                          style="color: var(--emp-modal-sub);">
                        <i class="fa-solid fa-shield-halved"></i> Solicitud al Administrador
                    </span>
                    <h2 class="text-lg font-extrabold text-white leading-tight">
                        Proponer nueva promoción para aprobación
                    </h2>
                    <p class="text-xs mt-0.5" style="color: rgba(229, 240, 255, 0.85);">
                        Completa los datos de la campaña. Cuando el Administrador la apruebe, se activará automáticamente en la tienda.
                    </p>
                </div>
            </div>

            <span class="inline-flex items-center gap-2 rounded-full px-3.5 py-1.5 text-xs font-extrabold"
                  style="background: rgba(255, 255, 255, 0.14); color: #ffffff; border: 1px solid rgba(255, 255, 255, 0.25);">
                <i class="fa-solid fa-clock"></i> Requiere aprobación
            </span>
        </div>

        <div class="p-6">
            @if($productos->isEmpty())
                <div class="p-6 rounded-2xl text-center"
                     style="background: var(--emp-modal-body); border: 1px solid var(--emp-surface-border);">
                    <i class="fa-solid fa-box-open text-2xl mb-2" style="color: var(--emp-accent);"></i>
                    <p class="text-sm font-bold text-gray-800">No hay productos activos disponibles para promocionar.</p>
                    <p class="text-xs text-gray-500 mt-1">Activa o registra un producto en el inventario antes de enviar una solicitud.</p>
                </div>
            @else
                <form x-ref="formPromocion"
                      method="POST"
                      action="{{ route('empleado.promociones.store') }}"
                      @submit.prevent="abrirModalConfirmacion()"
                      class="emp-promo-layout">
                    @csrf

                    {{-- COLUMNA IZQUIERDA: CAMPOS DEL FORMULARIO --}}
                    <div class="space-y-4">
                        <div class="emp-promo-fields-2">
                            <div>
                                <label for="promo_producto_id" class="emp-promo-label">
                                    <i class="fa-solid fa-box mr-1" style="color: var(--emp-accent);"></i> Producto a promocionar *
                                </label>
                                <select id="promo_producto_id"
                                        name="producto_id"
                                        x-model="productoId"
                                        required
                                        class="emp-promo-input">
                                    @foreach($productos as $prod)
                                        <option value="{{ $prod->id }}" @selected(old('producto_id', $productos->first()->id) == $prod->id)>
                                            {{ $prod->nombre }} (${{ number_format($prod->precio, 0, ',', '.') }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label for="promo_nombre" class="emp-promo-label">
                                    <i class="fa-solid fa-tag mr-1" style="color: var(--emp-accent);"></i> Nombre de la promoción *
                                </label>
                                <input id="promo_nombre"
                                       type="text"
                                       name="nombre"
                                       x-model="nombre"
                                       value="{{ old('nombre') }}"
                                       placeholder="Ej: Oferta Flash Tecnología"
                                       required
                                       maxlength="255"
                                       class="emp-promo-input">
                            </div>
                        </div>

                        <div class="emp-promo-fields-2">
                            <div>
                                <label for="promo_descuento" class="emp-promo-label">
                                    <i class="fa-solid fa-percent mr-1" style="color: var(--emp-accent);"></i> Descuento propuesto (%) *
                                </label>
                                <input id="promo_descuento"
                                       type="number"
                                       name="descuento"
                                       x-model="descuento"
                                       value="{{ old('descuento', 15) }}"
                                       min="1"
                                       max="90"
                                       step="1"
                                       required
                                       class="emp-promo-input">
                                <div class="flex flex-wrap items-center gap-2 mt-2">
                                    <template x-for="pct in [10, 15, 20, 30, 50]" :key="pct">
                                        <button type="button"
                                                @click="descuento = pct"
                                                :class="Number(descuento) === pct ? 'emp-promo-chip emp-promo-chip--active' : 'emp-promo-chip'"
                                                x-text="pct + '%'"></button>
                                    </template>
                                </div>
                            </div>

                            <div class="emp-promo-fields-2">
                                <div>
                                    <label for="promo_inicio" class="emp-promo-label">
                                        <i class="fa-regular fa-calendar mr-1" style="color: var(--emp-accent);"></i> Fecha inicio *
                                    </label>
                                    <input id="promo_inicio"
                                           type="date"
                                           name="fecha_inicio"
                                           x-model="fechaInicio"
                                           min="{{ now()->toDateString() }}"
                                           required
                                           class="emp-promo-input">
                                </div>

                                <div>
                                    <label for="promo_fin" class="emp-promo-label">
                                        <i class="fa-regular fa-calendar-check mr-1" style="color: var(--emp-accent);"></i> Fecha fin *
                                    </label>
                                    <input id="promo_fin"
                                           type="date"
                                           name="fecha_fin"
                                           x-model="fechaFin"
                                           :min="fechaInicio || '{{ now()->toDateString() }}'"
                                           required
                                           class="emp-promo-input">
                                </div>
                            </div>
                        </div>

                        <div>
                            <label for="promo_descripcion" class="emp-promo-label">
                                <i class="fa-solid fa-align-left mr-1" style="color: var(--emp-accent);"></i> Descripción o motivo para el Administrador
                            </label>
                            <textarea id="promo_descripcion"
                                      name="descripcion"
                                      x-model="descripcion"
                                      rows="3"
                                      maxlength="500"
                                      placeholder="Explica brevemente el objetivo de la promoción (ej: impulsar rotación de inventario o campaña de temporada)..."
                                      class="emp-promo-input">{{ old('descripcion') }}</textarea>
                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-3 pt-2">
                            <span class="text-xs font-semibold text-gray-500">
                                <i class="fa-solid fa-circle-info mr-1" style="color: var(--emp-accent);"></i>
                                Se enviará en estado <strong class="text-gray-800">Pendiente</strong> hasta que el Admin la revise.
                            </span>

                            <button type="submit" class="emp-btn-primary">
                                <i class="fa-solid fa-paper-plane"></i>
                                <span>Enviar solicitud al Administrador</span>
                            </button>
                        </div>
                    </div>

                    {{-- COLUMNA DERECHA: VISTA PREVIA EN VIVO --}}
                    <div class="rounded-2xl p-5 space-y-4"
                         style="background: var(--emp-modal-body); border: 1px solid var(--emp-surface-border);">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-[11px] font-extrabold uppercase tracking-wider text-gray-500">
                                <i class="fa-solid fa-eye mr-1" style="color: var(--emp-accent);"></i> Vista previa de la propuesta
                            </span>
                            <span class="emp-promo-status-pendiente rounded-full px-2.5 py-1 text-[10px] font-extrabold uppercase">
                                Pendiente
                            </span>
                        </div>

                        <div class="bg-white rounded-2xl p-5 space-y-4"
                             style="border: 1px solid var(--emp-surface-border); box-shadow: var(--emp-surface-shadow);">
                            <div class="flex items-start justify-between gap-3">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div class="w-11 h-11 rounded-2xl emp-icon-box-blue flex items-center justify-center text-lg flex-shrink-0">
                                        <i class="fa-solid fa-tag"></i>
                                    </div>
                                    <div class="min-w-0">
                                        <span class="emp-cat-tag inline-block text-[10px] font-extrabold uppercase tracking-wider px-2.5 py-0.5 rounded-full mb-1"
                                              style="background: #e8f1fe; color: #0b58ca;"
                                              x-text="productoActual().categoria"></span>
                                        <h3 class="text-base font-extrabold text-gray-900 leading-snug"
                                            x-text="nombre.trim() ? nombre : 'Nombre de tu promoción'"></h3>
                                    </div>
                                </div>

                                <span class="flex-shrink-0 rounded-full px-3 py-1 text-xs font-extrabold text-white shadow-sm"
                                      style="background: var(--emp-cta-bg);"
                                      x-text="'-' + descuentoSeguro() + '% OFF'"></span>
                            </div>

                            <p class="text-sm font-semibold text-gray-700">
                                <span class="text-xs font-bold uppercase tracking-wider text-gray-400 mr-1">Producto:</span>
                                <span x-text="productoActual().nombre"></span>
                            </p>

                            <p class="text-xs text-gray-500 leading-relaxed"
                               x-show="descripcion.trim().length > 0"
                               x-text="descripcion"></p>

                            <div class="p-3.5 rounded-2xl flex items-center justify-between gap-3"
                                 style="background: var(--emp-modal-body); border: 1px solid var(--emp-surface-border);">
                                <div>
                                    <span class="block text-[10px] font-bold uppercase text-gray-400">Precio normal</span>
                                    <span class="text-xs font-bold text-gray-500"
                                          style="text-decoration: line-through;"
                                          x-text="'$' + formatearPeso(productoActual().precio)"></span>
                                </div>

                                <div class="text-right">
                                    <span class="block text-[10px] font-bold uppercase" style="color: var(--emp-accent-strong);">Con promoción</span>
                                    <span class="text-lg font-black" style="color: var(--emp-accent-strong);"
                                          x-text="'$' + formatearPeso(precioFinal())"></span>
                                </div>
                            </div>

                            <div class="flex items-center justify-between gap-2 text-xs text-gray-500 pt-1">
                                <span>
                                    <i class="fa-regular fa-calendar-check mr-1" style="color: var(--emp-accent);"></i>
                                    Vigencia: <strong class="text-gray-700" x-text="fechaInicio"></strong> a <strong class="text-gray-700" x-text="fechaFin"></strong>
                                </span>
                                <span class="text-[11px] font-bold text-gray-500"
                                      x-text="productoActual().stock + ' en stock'"></span>
                            </div>
                        </div>
                    </div>
                </form>
            @endif
        </div>
    </section>

    {{-- ============================================
         HISTORIAL DE SOLICITUDES DEL VENDEDOR
         ============================================ --}}
    <section class="emp-surface-card overflow-hidden">
        <div class="px-6 py-4 flex flex-wrap items-center justify-between gap-3"
             style="border-bottom: 1px solid var(--emp-surface-border);">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl emp-icon-box-blue flex items-center justify-center text-base flex-shrink-0">
                    <i class="fa-solid fa-clipboard-list"></i>
                </div>
                <div>
                    <h2 class="text-base font-extrabold text-gray-900">Mis solicitudes enviadas</h2>
                    <p class="text-xs text-gray-500">Seguimiento de aprobación por parte del Administrador</p>
                </div>
            </div>

            <span class="rounded-full px-3 py-1 text-xs font-extrabold"
                  style="background: var(--emp-modal-body); color: var(--emp-accent-strong); border: 1px solid var(--emp-surface-border);">
                {{ $misSolicitudes->count() }} {{ $misSolicitudes->count() === 1 ? 'solicitud' : 'solicitudes' }}
            </span>
        </div>

        @if($misSolicitudes->isEmpty())
            <div class="p-8 text-center">
                <p class="text-sm font-bold text-gray-700">Aún no has enviado solicitudes de promoción.</p>
                <p class="text-xs text-gray-500 mt-1">Usa el formulario superior para proponer tu primera oferta al Administrador.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="emp-table-head uppercase font-extrabold">
                        <tr>
                            <th class="px-6 py-3">Promoción</th>
                            <th class="px-6 py-3">Producto</th>
                            <th class="px-6 py-3 text-center">Descuento</th>
                            <th class="px-6 py-3">Vigencia</th>
                            <th class="px-6 py-3 text-center">Estado</th>
                            <th class="px-6 py-3 text-center">Acción</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($misSolicitudes as $solicitud)
                            @php
                                $estadoLower = strtolower((string) $solicitud->estado);
                                $estaDesactivada = ($estadoLower === 'aprobada' && ! $solicitud->activa);
                                $estadoTexto = $estaDesactivada ? 'DESACTIVADA' : $solicitud->estado;
                                $badgeClass = match (true) {
                                    $estaDesactivada             => 'emp-promo-status-desactivada',
                                    $estadoLower === 'aprobada'  => 'emp-promo-status-aprobada',
                                    $estadoLower === 'rechazada' => 'emp-promo-status-rechazada',
                                    default                      => 'emp-promo-status-pendiente',
                                };
                            @endphp
                            <tr class="hover:bg-gray-50/70 transition">
                                <td class="px-6 py-4">
                                    <p class="font-extrabold text-gray-900 text-sm">{{ $solicitud->nombre }}</p>
                                    @if($solicitud->descripcion)
                                        <p class="text-gray-500 mt-0.5">{{ $solicitud->descripcion }}</p>
                                    @endif
                                </td>
                                <td class="px-6 py-4 font-semibold text-gray-700">
                                    {{ $solicitud->producto->nombre ?? 'Producto' }}
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="inline-block rounded-full px-2.5 py-1 font-extrabold text-white"
                                          style="background: var(--emp-cta-bg);">
                                        -{{ number_format($solicitud->descuento, 0) }}%
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-gray-600 font-semibold">
                                    {{ $solicitud->fecha_inicio }} → {{ $solicitud->fecha_fin }}
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="{{ $badgeClass }} inline-block rounded-full px-3 py-1 text-[11px] font-extrabold uppercase">
                                        {{ $estadoTexto }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    @if($estadoLower === 'pendiente')
                                        <button type="button"
                                                @click="abrirModalCancelarSolicitud(@js([
                                                    'id'        => $solicitud->id,
                                                    'nombre'    => $solicitud->nombre,
                                                    'producto'  => $solicitud->producto->nombre ?? 'Producto',
                                                    'descuento' => (int) $solicitud->descuento,
                                                    'vigencia'  => $solicitud->fecha_inicio . ' → ' . $solicitud->fecha_fin,
                                                    'action'    => route('empleado.promociones.destroy', $solicitud->id),
                                                ]))"
                                                class="inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 text-[11px] font-extrabold cursor-pointer transition"
                                                style="background: #fef2f2; color: #dc2626; border: 1px solid #fecaca;">
                                            <i class="fa-solid fa-ban"></i> Cancelar solicitud
                                        </button>
                                    @else
                                        <span class="text-xs font-semibold text-gray-400">Procesada</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>

    {{-- ============================================
         LISTADO DE PROMOCIONES VIGENTES APROBADAS
         ============================================ --}}
    <section class="space-y-4">
        <div class="flex items-center justify-between gap-3">
            <div>
                <h2 class="text-base font-extrabold text-gray-900">Campañas vigentes aprobadas</h2>
                <p class="text-xs text-gray-500">Promociones actualmente activas y visibles para los clientes.</p>
            </div>
            <span class="rounded-full px-3 py-1 text-xs font-extrabold"
                  style="background: var(--emp-modal-body); color: var(--emp-accent-strong); border: 1px solid var(--emp-surface-border);">
                {{ $promociones->count() }} activas
            </span>
        </div>

        @if ($promociones->isEmpty())
            <div class="emp-surface-card p-8 text-center">
                <div class="w-12 h-12 mx-auto rounded-2xl emp-icon-box-blue flex items-center justify-center text-xl mb-3">
                    <i class="fa-solid fa-tag"></i>
                </div>
                <h3 class="text-sm font-extrabold text-gray-900">Aún no hay campañas aprobadas activas</h3>
                <p class="text-xs text-gray-500 mt-1">
                    Cuando el Administrador apruebe alguna de tus solicitudes y esté dentro de su fecha de vigencia, aparecerá aquí automáticamente.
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
                                        <h3 class="text-base font-extrabold text-gray-900 leading-snug">
                                            {{ $promocion->nombre }}
                                        </h3>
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
    </section>

    {{-- MODAL DE CONFIRMACIÓN PARA ENVIAR SOLICITUD AL ADMIN --}}
    <div x-show="modalConfirmarSolicitud"
         x-transition.opacity
         @click.self="cerrarModalConfirmacion()"
         class="fixed inset-0 z-50 flex items-center justify-center p-4"
         style="display: none; background: rgba(15, 23, 42, 0.60); backdrop-filter: blur(6px); -webkit-backdrop-filter: blur(6px);"
         role="dialog"
         aria-modal="true"
         aria-labelledby="modalConfirmarPromoTitulo">
        <div x-show="modalConfirmarSolicitud"
             x-transition
             class="bg-white overflow-hidden flex flex-col"
             style="width: 100%; max-width: 480px; margin: 0 auto; border-radius: 26px; border: 1px solid var(--emp-surface-border); box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.38);">

            <!-- Estado 1: Pregunta de confirmación -->
            <template x-if="!solicitudEnviadaExito">
                <div>
                    <div class="px-6 py-5 flex items-center justify-between gap-3"
                         style="background: var(--emp-hero-gradient); color: #ffffff;">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="w-11 h-11 rounded-2xl emp-icon-box-blue flex items-center justify-center text-lg flex-shrink-0">
                                <i class="fa-solid fa-paper-plane"></i>
                            </div>
                            <div class="min-w-0">
                                <h3 id="modalConfirmarPromoTitulo" class="text-base font-extrabold text-white">
                                    Confirmar solicitud al Admin
                                </h3>
                                <p class="text-xs" style="color: rgba(229, 240, 255, 0.85);">
                                    Revisa los datos antes de enviar la promoción
                                </p>
                            </div>
                        </div>

                        <button type="button"
                                @click="cerrarModalConfirmacion()"
                                class="w-8 h-8 rounded-full flex items-center justify-center cursor-pointer flex-shrink-0"
                                style="background: rgba(255, 255, 255, 0.16); color: #ffffff; border: 1px solid rgba(255, 255, 255, 0.28);"
                                aria-label="Cerrar">
                            <i class="fa-solid fa-xmark text-xs"></i>
                        </button>
                    </div>

                    <div class="p-6 space-y-4">
                        <div class="p-4 rounded-2xl space-y-2.5"
                             style="background: var(--emp-modal-body); border: 1px solid var(--emp-surface-border);">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-xs font-extrabold uppercase text-gray-500">Campaña</span>
                                <span class="rounded-full px-2.5 py-0.5 text-[11px] font-extrabold text-white"
                                      style="background: var(--emp-cta-bg);"
                                      x-text="'-' + descuentoSeguro() + '% OFF'"></span>
                            </div>
                            <p class="text-sm font-extrabold text-gray-900" x-text="nombre"></p>
                            <p class="text-xs font-semibold text-gray-600">
                                Producto: <strong class="text-gray-900" x-text="productoActual().nombre"></strong>
                            </p>
                            <div class="pt-2 flex items-center justify-between text-xs border-t border-gray-200/70">
                                <span class="text-gray-500">
                                    Vigencia: <strong class="text-gray-800" x-text="fechaInicio"></strong> a <strong class="text-gray-800" x-text="fechaFin"></strong>
                                </span>
                                <span class="font-black" style="color: var(--emp-accent-strong);" x-text="'$' + formatearPeso(precioFinal())"></span>
                            </div>
                        </div>

                        <p x-show="errorEnvio"
                           class="p-3 rounded-xl text-xs font-bold bg-red-50 text-red-700 border border-red-200"
                           x-text="errorEnvio"></p>

                        <div class="flex items-center justify-end gap-3 pt-1">
                            <button type="button"
                                    @click="cerrarModalConfirmacion()"
                                    :disabled="enviandoSolicitud"
                                    class="px-4 py-2 rounded-full text-xs font-bold cursor-pointer"
                                    style="background: #ffffff; color: #334155; border: 1px solid #cbd5e1;">
                                Cancelar
                            </button>
                            <button type="button"
                                    @click="confirmarEnvioSolicitud()"
                                    :disabled="enviandoSolicitud"
                                    class="emp-btn-primary"
                                    style="padding: 9px 18px; font-size: 12.5px;">
                                <i class="fa-solid" :class="enviandoSolicitud ? 'fa-spinner fa-spin' : 'fa-check'"></i>
                                <span x-text="enviandoSolicitud ? 'Enviando...' : 'Confirmar envío'"></span>
                            </button>
                        </div>
                    </div>
                </div>
            </template>

            <!-- Estado 2: Éxito con chulito ✓ -->
            <template x-if="solicitudEnviadaExito">
                <div class="text-center flex flex-col items-center justify-center space-y-4" style="padding: 32px 26px;">
                    <div class="emp-check-pop flex items-center justify-center shadow-lg"
                         style="width: 72px; height: 72px; border-radius: 9999px; background: linear-gradient(135deg, #22c55e 0%, #059669 100%); color: #ffffff; font-size: 32px; box-shadow: 0 14px 28px -8px rgba(5, 150, 105, 0.45);">
                        <i class="fa-solid fa-check"></i>
                    </div>

                    <div class="space-y-1">
                        <span class="emp-promo-status-aprobada inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-[11px] font-extrabold uppercase">
                            <i class="fa-solid fa-circle-check"></i> Enviada correctamente
                        </span>
                        <h3 class="text-lg font-extrabold text-gray-900 pt-1">
                            ¡Solicitud enviada al Administrador!
                        </h3>
                        <p class="text-xs text-gray-500 leading-relaxed max-w-sm">
                            La promoción <strong class="text-gray-800" x-text="nombre"></strong> fue enviada exitosamente y quedó en estado <strong>Pendiente</strong> para aprobación del Admin.
                        </p>
                    </div>

                    <button type="button"
                            @click="finalizarConfirmacion()"
                            class="emp-btn-primary"
                            style="padding: 10px 24px;">
                        <i class="fa-solid fa-check"></i> Aceptar
                    </button>
                </div>
            </template>
        </div>
    </div>

    {{-- MODAL DE CONFIRMACIÓN PARA CANCELAR SOLICITUD DE PROMOCIÓN --}}
    <div x-show="modalCancelarSolicitud"
         x-transition.opacity
         @click.self="cerrarModalCancelarSolicitud()"
         class="fixed inset-0 z-50 flex items-center justify-center p-4"
         style="display: none; background: rgba(15, 23, 42, 0.60); backdrop-filter: blur(6px); -webkit-backdrop-filter: blur(6px);"
         role="dialog"
         aria-modal="true"
         aria-labelledby="modalCancelarSolicitudTitulo">
        <div x-show="modalCancelarSolicitud"
             x-transition
             class="bg-white overflow-hidden flex flex-col"
             style="width: 100%; max-width: 460px; margin: 0 auto; border-radius: 26px; border: 1px solid #fecaca; box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.38);">

            <!-- Estado 1: Pregunta de confirmación -->
            <template x-if="!cancelacionExito && solicitudACancelar">
                <div>
                    <div class="px-6 py-5 flex items-center justify-between gap-3"
                         style="background: linear-gradient(135deg, #fff1f2 0%, #ffe4e6 100%); border-bottom: 1px solid #fecdd3;">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="w-11 h-11 rounded-2xl flex items-center justify-center text-white text-lg flex-shrink-0"
                                 style="background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); box-shadow: 0 8px 18px -6px rgba(220, 38, 38, 0.45);">
                                <i class="fa-solid fa-ban"></i>
                            </div>
                            <div class="min-w-0">
                                <h3 id="modalCancelarSolicitudTitulo" class="text-base font-extrabold text-gray-900">
                                    Cancelar solicitud
                                </h3>
                                <p class="text-xs text-red-700">
                                    ¿Seguro que deseas retirar esta promoción?
                                </p>
                            </div>
                        </div>

                        <button type="button"
                                @click="cerrarModalCancelarSolicitud()"
                                class="w-8 h-8 rounded-full flex items-center justify-center cursor-pointer flex-shrink-0"
                                style="background: rgba(255, 255, 255, 0.85); color: #0f172a; border: 1px solid #fecdd3;"
                                aria-label="Cerrar">
                            <i class="fa-solid fa-xmark text-xs"></i>
                        </button>
                    </div>

                    <div class="p-6 space-y-4">
                        <div class="p-4 rounded-2xl space-y-2"
                             style="background: #f8fafc; border: 1px solid #e2e8f0;">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-xs font-extrabold uppercase text-gray-500">Promoción</span>
                                <span class="rounded-full px-2.5 py-0.5 text-[11px] font-extrabold text-white"
                                      style="background: var(--emp-cta-bg);"
                                      x-text="'-' + solicitudACancelar.descuento + '% OFF'"></span>
                            </div>
                            <p class="text-sm font-extrabold text-gray-900" x-text="solicitudACancelar.nombre"></p>
                            <p class="text-xs text-gray-600">
                                Producto: <strong class="text-gray-900" x-text="solicitudACancelar.producto"></strong>
                            </p>
                            <p class="text-[11px] text-gray-500">
                                Vigencia: <strong class="text-gray-700" x-text="solicitudACancelar.vigencia"></strong>
                            </p>
                        </div>

                        <p x-show="errorCancelacion"
                           class="p-3 rounded-xl text-xs font-bold bg-red-50 text-red-700 border border-red-200"
                           x-text="errorCancelacion"></p>

                        <div class="flex items-center justify-end gap-3 pt-1">
                            <button type="button"
                                    @click="cerrarModalCancelarSolicitud()"
                                    :disabled="cancelandoSolicitud"
                                    class="px-4 py-2 rounded-full text-xs font-bold cursor-pointer"
                                    style="background: #ffffff; color: #334155; border: 1px solid #cbd5e1;">
                                Volver
                            </button>
                            <button type="button"
                                    @click="confirmarCancelarSolicitud()"
                                    :disabled="cancelandoSolicitud"
                                    class="inline-flex items-center gap-2 px-5 py-2 rounded-full text-xs font-extrabold text-white cursor-pointer shadow-md"
                                    style="background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);">
                                <i class="fa-solid" :class="cancelandoSolicitud ? 'fa-spinner fa-spin' : 'fa-check'"></i>
                                <span x-text="cancelandoSolicitud ? 'Cancelando...' : 'Confirmar cancelación'"></span>
                            </button>
                        </div>
                    </div>
                </div>
            </template>

            <!-- Estado 2: Cancelada exitosamente con chulito ✓ -->
            <template x-if="cancelacionExito && solicitudACancelar">
                <div class="text-center flex flex-col items-center justify-center space-y-4" style="padding: 32px 26px;">
                    <div class="emp-check-pop flex items-center justify-center shadow-lg"
                         style="width: 72px; height: 72px; border-radius: 9999px; background: linear-gradient(135deg, #22c55e 0%, #059669 100%); color: #ffffff; font-size: 32px; box-shadow: 0 14px 28px -8px rgba(5, 150, 105, 0.45);">
                        <i class="fa-solid fa-check"></i>
                    </div>

                    <div class="space-y-1">
                        <span class="emp-promo-status-aprobada inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-[11px] font-extrabold uppercase">
                            <i class="fa-solid fa-circle-check"></i> Cancelado exitosamente
                        </span>
                        <h3 class="text-lg font-extrabold text-gray-900 pt-1">
                            ¡Solicitud cancelada exitosamente!
                        </h3>
                        <p class="text-xs text-gray-500 leading-relaxed max-w-sm">
                            La solicitud <strong class="text-gray-800" x-text="solicitudACancelar.nombre"></strong> fue cancelada y retirada de la cola de aprobación.
                        </p>
                    </div>

                    <button type="button"
                            @click="finalizarCancelacion()"
                            class="emp-btn-primary"
                            style="padding: 10px 24px;">
                        <i class="fa-solid fa-check"></i> Aceptar
                    </button>
                </div>
            </template>
        </div>
    </div>

</div>

@push('scripts')
<script>
    function solicitudPromocionForm() {
        const productos = @json($productosFormMeta);

        return {
            productos,
            productoId: '{{ old('producto_id', $productos->first()->id ?? '') }}',
            nombre: @json(old('nombre', '')),
            descuento: {{ (float) old('descuento', 15) }},
            fechaInicio: '{{ old('fecha_inicio', now()->toDateString()) }}',
            fechaFin: '{{ old('fecha_fin', now()->addDays(7)->toDateString()) }}',
            descripcion: @json(old('descripcion', '')),
            modalConfirmarSolicitud: false,
            solicitudEnviadaExito: false,
            enviandoSolicitud: false,
            errorEnvio: '',
            modalCancelarSolicitud: false,
            solicitudACancelar: null,
            cancelacionExito: false,
            cancelandoSolicitud: false,
            errorCancelacion: '',
            productoActual() {
                return this.productos.find((p) => String(p.id) === String(this.productoId)) || {
                    id: 0,
                    nombre: 'Selecciona un producto',
                    categoria: 'General',
                    precio: 0,
                    stock: 0,
                };
            },
            descuentoSeguro() {
                const val = Number(this.descuento) || 0;
                return Math.min(90, Math.max(0, Math.round(val)));
            },
            precioFinal() {
                const base = Number(this.productoActual().precio) || 0;
                return base * (1 - (this.descuentoSeguro() / 100));
            },
            formatearPeso(valor) {
                return Math.round(Number(valor) || 0).toLocaleString('es-CO');
            },
            abrirModalConfirmacion() {
                const form = this.$refs.formPromocion;
                if (form && !form.reportValidity()) {
                    return;
                }
                this.errorEnvio = '';
                this.solicitudEnviadaExito = false;
                this.enviandoSolicitud = false;
                this.modalConfirmarSolicitud = true;
            },
            cerrarModalConfirmacion() {
                if (this.solicitudEnviadaExito) {
                    this.finalizarConfirmacion();
                    return;
                }
                if (!this.enviandoSolicitud) {
                    this.modalConfirmarSolicitud = false;
                }
            },
            async confirmarEnvioSolicitud() {
                if (this.enviandoSolicitud) {
                    return;
                }
                this.enviandoSolicitud = true;
                this.errorEnvio = '';

                try {
                    const form = this.$refs.formPromocion;
                    const response = await fetch(form.action, {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                        },
                        body: new FormData(form),
                    });

                    const payload = await response.json().catch(() => ({}));

                    if (!response.ok) {
                        const firstError = payload.errors ? Object.values(payload.errors).flat()[0] : null;
                        this.errorEnvio = firstError || payload.message || 'No se pudo enviar la solicitud. Verifica los datos.';
                        this.enviandoSolicitud = false;
                        return;
                    }

                    this.solicitudEnviadaExito = true;
                } catch (e) {
                    this.errorEnvio = 'Ocurrió un error de conexión al enviar la solicitud.';
                } finally {
                    this.enviandoSolicitud = false;
                }
            },
            finalizarConfirmacion() {
                this.modalConfirmarSolicitud = false;
                window.location.reload();
            },
            abrirModalCancelarSolicitud(solicitud) {
                this.solicitudACancelar = solicitud;
                this.errorCancelacion = '';
                this.cancelacionExito = false;
                this.cancelandoSolicitud = false;
                this.modalCancelarSolicitud = true;
            },
            cerrarModalCancelarSolicitud() {
                if (this.cancelacionExito) {
                    this.finalizarCancelacion();
                    return;
                }
                if (!this.cancelandoSolicitud) {
                    this.modalCancelarSolicitud = false;
                }
            },
            async confirmarCancelarSolicitud() {
                if (this.cancelandoSolicitud || !this.solicitudACancelar) {
                    return;
                }
                this.cancelandoSolicitud = true;
                this.errorCancelacion = '';

                try {
                    const response = await fetch(this.solicitudACancelar.action, {
                        method: 'DELETE',
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        },
                    });

                    const payload = await response.json().catch(() => ({}));

                    if (!response.ok) {
                        this.errorCancelacion = payload.message || 'No se pudo cancelar la solicitud.';
                        this.cancelandoSolicitud = false;
                        return;
                    }

                    this.cancelacionExito = true;
                } catch (e) {
                    this.errorCancelacion = 'Ocurrió un error de conexión al cancelar la solicitud.';
                } finally {
                    this.cancelandoSolicitud = false;
                }
            },
            finalizarCancelacion() {
                this.modalCancelarSolicitud = false;
                window.location.reload();
            },
        };
    }
</script>
@endpush
@endsection