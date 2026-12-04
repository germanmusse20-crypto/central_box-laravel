@extends('layouts.cliente')

@section('titulo', 'Promociones Vigentes')

@section('contenido')
@php
    $esFemenino = strtolower((string) (Auth::user()->sexo ?? '')) === 'femenino';
    $promoImg = $esFemenino ? 'cli-promo-bag.jpg' : 'cli-m-promo-bag.jpg';
    $metodosPagoPromos = $metodosPagoCliente
        ?? \App\Models\MetodoPago::whereIn('estado', ['activo', 'active'])->orderBy('nombre')->get();
@endphp

<style>
    @keyframes cliPromoCheckPop {
        0% { transform: scale(0.55); opacity: 0; }
        65% { transform: scale(1.12); opacity: 1; }
        100% { transform: scale(1); opacity: 1; }
    }
    .cli-promo-check-pop {
        animation: cliPromoCheckPop 0.38s cubic-bezier(0.16, 1, 0.3, 1) both;
    }
    .cli-promo-actions-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
        width: 100%;
    }
    .cli-promo-btn-cart {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 10px 12px;
        border-radius: 14px;
        background: var(--cli-surface-tint);
        border: 1px solid var(--cli-border-strong);
        color: var(--cli-accent-strong);
        font-size: 12px;
        font-weight: 800;
        cursor: pointer;
        transition: all 0.16s ease;
    }
    .cli-promo-btn-cart:hover {
        background: #ffffff;
        border-color: var(--cli-accent);
        box-shadow: 0 6px 14px -8px var(--cli-shadow-accent);
    }
    .cli-promo-btn-cart--added {
        background: #ecfdf5 !important;
        border-color: #6ee7b7 !important;
        color: #047857 !important;
    }
    .cli-promo-btn-buy {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 10px 12px;
        border-radius: 14px;
        background: var(--cli-accent-gradient);
        border: 1px solid transparent;
        color: #ffffff;
        font-size: 12px;
        font-weight: 800;
        cursor: pointer;
        box-shadow: 0 8px 18px -8px var(--cli-shadow-accent);
        transition: transform 0.15s ease, box-shadow 0.15s ease;
    }
    .cli-promo-btn-buy:hover {
        transform: translateY(-1px);
        box-shadow: 0 12px 22px -8px var(--cli-shadow-accent);
    }
</style>

<div class="space-y-6"
     x-data="promocionesCliente()"
     @keydown.escape.window="cerrarModalesPromos()">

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

        <a href="{{ route('cliente.catalogo.index') }}" class="cli-btn-primary">
            <i class="fa-solid fa-table-cells"></i> Ver Catálogo
        </a>
    </section>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($promociones as $promocion)
            @php
                $producto = $promocion->producto;
                $precioOriginal = (float) $producto->precio;
                $precioConDescuento = $precioOriginal * (1 - ((float) $promocion->descuento / 100));
                $precioFinalConIva = $precioConDescuento * (1 + ((float) $producto->iva / 100));
                $imagenPromoUrl = $producto->imagenUrlOpcional() ?? '';
                $promoModalData = [
                    'id'              => (int) $producto->id,
                    'promocion_id'    => (int) $promocion->id,
                    'promocionNombre' => $promocion->nombre,
                    'nombre'          => $producto->nombre,
                    'categoria'       => $producto->categoria->nombre ?? 'General',
                    'descuento'       => (int) $promocion->descuento,
                    'precioOriginal'  => round($precioOriginal, 2),
                    'precioPromoSinIva' => round($precioConDescuento, 2),
                    'precio'          => round($precioFinalConIva, 2),
                    'iva'             => (float) $producto->iva,
                    'stock'           => (int) $producto->stock,
                    'imagen'          => $imagenPromoUrl,
                    'fechaFin'        => $promocion->fecha_fin,
                ];
            @endphp

            <article class="cli-card-hover flex flex-col justify-between space-y-4" style="padding: 24px;">
                <div>
                    <div class="flex items-center justify-between gap-2 mb-3">
                        <span class="cli-badge-purple uppercase">
                            {{ $producto->categoria->nombre ?? 'General' }}
                        </span>
                        <span class="cli-badge-royal">
                            <span style="color:#fde047;">-{{ number_format($promocion->descuento, 0) }}%</span> DCTO
                        </span>
                    </div>

                    <h2 class="text-lg font-extrabold" style="color: var(--cli-text-dark);">{{ $promocion->nombre }}</h2>
                    <p class="text-xs font-bold mt-1" style="color: var(--cli-accent);">{{ $producto->nombre }}</p>

                    @if($promocion->descripcion)
                        <p class="text-xs mt-2 leading-relaxed" style="color: var(--cli-text-muted);">{{ $promocion->descripcion }}</p>
                    @endif
                </div>

                <div class="space-y-3">
                    <div class="flex items-center justify-between text-xs" style="background: var(--cli-surface-soft); border: 1px solid var(--cli-border); border-radius: 14px; padding: 12px 15px;">
                        <div>
                            <span class="block" style="color: var(--cli-text-muted);">Antes: <s>$ {{ number_format($precioOriginal, 0, ',', '.') }}</s></span>
                            <span class="text-lg font-black" style="color:#059669;">$ {{ number_format($precioConDescuento, 0, ',', '.') }}</span>
                            @if((float) $producto->iva > 0)
                                <span class="block text-[10px]" style="color: var(--cli-text-muted);">
                                    Total con IVA ({{ number_format($producto->iva, 0) }}%): $ {{ number_format($precioFinalConIva, 0, ',', '.') }}
                                </span>
                            @endif
                        </div>
                        <span class="text-right" style="font-size: 11px; color: var(--cli-text-muted);">
                            Válido hasta:<br><strong style="color: var(--cli-text-dark);">{{ $promocion->fecha_fin }}</strong>
                        </span>
                    </div>

                    <div class="cli-promo-actions-grid">
                        <button type="button"
                                @click="abrirModalAgregarPromo(@js($promoModalData))"
                                :class="fueAgregadaPromo({{ $producto->id }}) ? 'cli-promo-btn-cart cli-promo-btn-cart--added' : 'cli-promo-btn-cart'">
                            <i class="fa-solid" :class="fueAgregadaPromo({{ $producto->id }}) ? 'fa-circle-check' : 'fa-cart-plus'"></i>
                            <span x-text="fueAgregadaPromo({{ $producto->id }}) ? 'Agregado' : 'Agregar al carrito'"></span>
                        </button>

                        <button type="button"
                                @click="abrirModalCompraPromo(@js($promoModalData))"
                                class="cli-promo-btn-buy">
                            <i class="fa-solid fa-credit-card"></i>
                            <span>Comprar ahora</span>
                        </button>
                    </div>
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

    {{-- MODAL 1: CONFIRMACIÓN PARA AGREGAR PROMOCIÓN AL CARRITO --}}
    <div x-show="modalAgregarPromo"
         x-transition.opacity
         @click.self="cerrarModalAgregarPromo()"
         class="cli-no-print fixed inset-0 z-50 flex items-center justify-center p-4"
         style="display: none; background: rgba(15, 23, 42, 0.58); backdrop-filter: blur(6px); -webkit-backdrop-filter: blur(6px);"
         role="dialog"
         aria-modal="true"
         aria-labelledby="modalAgregarPromoTitulo">
        <div x-show="modalAgregarPromo"
             x-transition
             class="bg-white overflow-hidden flex flex-col"
             style="width: 100%; max-width: 460px; margin: 0 auto; border-radius: 26px; border: 1px solid var(--cli-border-strong); box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.35);">

            <template x-if="!agregadoExitoPromo && promoSeleccionada">
                <div>
                    <!-- Cabecera -->
                    <div class="px-6 py-5 flex items-center justify-between gap-3"
                         style="background: var(--cli-hero-bg); border-bottom: 1px solid var(--cli-border);">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="cli-icon-box cli-icon-box--purple">
                                <i class="fa-solid fa-cart-plus"></i>
                            </div>
                            <div class="min-w-0">
                                <h3 id="modalAgregarPromoTitulo" class="text-base font-extrabold" style="color: var(--cli-text-dark);">
                                    Confirmar promoción
                                </h3>
                                <p class="text-xs" style="color: var(--cli-text-muted);">
                                    ¿Deseas agregar esta oferta a tu carrito?
                                </p>
                            </div>
                        </div>

                        <button type="button"
                                @click="cerrarModalAgregarPromo()"
                                class="w-8 h-8 rounded-full flex items-center justify-center cursor-pointer flex-shrink-0"
                                style="background: rgba(255, 255, 255, 0.85); color: var(--cli-text-dark); border: 1px solid var(--cli-border-strong);"
                                aria-label="Cerrar">
                            <i class="fa-solid fa-xmark text-xs"></i>
                        </button>
                    </div>

                    <div class="p-6 space-y-4">
                        <div class="p-4 flex items-center gap-4"
                             style="background: var(--cli-surface-soft); border: 1px solid var(--cli-border); border-radius: 18px;">
                            <div class="flex items-center justify-center overflow-hidden flex-shrink-0"
                                 style="width: 64px; height: 64px; border-radius: 14px; background: #ffffff; border: 1px solid var(--cli-border);">
                                <template x-if="promoSeleccionada.imagen">
                                    <img :src="promoSeleccionada.imagen" :alt="promoSeleccionada.nombre" class="w-full h-full object-cover">
                                </template>
                                <template x-if="!promoSeleccionada.imagen">
                                    <i class="fa-solid fa-tag text-2xl" style="color: var(--cli-accent);"></i>
                                </template>
                            </div>

                            <div class="min-w-0 flex-1">
                                <div class="flex items-center gap-2 flex-wrap">
                                    <span class="cli-badge-purple uppercase" x-text="promoSeleccionada.categoria"></span>
                                    <span class="cli-badge-royal" x-text="'-' + promoSeleccionada.descuento + '% DCTO'"></span>
                                </div>
                                <h4 class="text-sm font-extrabold mt-1" style="color: var(--cli-text-dark);" x-text="promoSeleccionada.promocionNombre"></h4>
                                <p class="text-xs font-bold" style="color: var(--cli-accent);" x-text="promoSeleccionada.nombre"></p>
                                <div class="flex items-center justify-between gap-2 mt-1">
                                    <span class="text-sm font-black" style="color: #059669;" x-text="'$ ' + formatearPeso(promoSeleccionada.precio)"></span>
                                    <span class="text-[11px] font-bold" style="color: #047857;" x-text="promoSeleccionada.stock + ' disponibles'"></span>
                                </div>
                            </div>
                        </div>

                        <div class="p-4 flex items-center justify-between gap-3"
                             style="background: #ffffff; border: 1px solid var(--cli-border-strong); border-radius: 18px;">
                            <div>
                                <span class="block text-xs font-extrabold uppercase" style="color: var(--cli-text-dark);">Cantidad</span>
                                <span class="text-xs font-bold" style="color: var(--cli-text-muted);"
                                      x-text="'Subtotal: $ ' + formatearPeso(promoSeleccionada.precio * cantidadAgregar)"></span>
                            </div>

                            <div class="flex items-center overflow-hidden"
                                 style="border: 1px solid var(--cli-border-strong); border-radius: 9999px; background: var(--cli-surface-soft);">
                                <button type="button"
                                        @click="if (cantidadAgregar > 1) cantidadAgregar--"
                                        class="px-3 py-2 text-sm font-extrabold cursor-pointer"
                                        style="color: var(--cli-text-dark);">−</button>
                                <span class="px-3 text-sm font-black" style="color: var(--cli-text-dark);" x-text="cantidadAgregar"></span>
                                <button type="button"
                                        @click="if (cantidadAgregar < promoSeleccionada.stock) cantidadAgregar++"
                                        class="px-3 py-2 text-sm font-extrabold cursor-pointer"
                                        style="color: var(--cli-text-dark);">+</button>
                            </div>
                        </div>

                        <div class="flex items-center justify-end gap-3 pt-1">
                            <button type="button"
                                    @click="cerrarModalAgregarPromo()"
                                    class="px-4 py-2 rounded-full text-xs font-bold cursor-pointer"
                                    style="background: #ffffff; color: var(--cli-text-dark); border: 1px solid var(--cli-border-strong);">
                                Cancelar
                            </button>
                            <button type="button"
                                    @click="confirmarAgregarPromo()"
                                    class="cli-btn-primary">
                                <i class="fa-solid fa-check"></i> Confirmar
                            </button>
                        </div>
                    </div>
                </div>
            </template>

            <!-- Éxito con chulito ✓ -->
            <template x-if="agregadoExitoPromo && promoSeleccionada">
                <div class="text-center flex flex-col items-center justify-center space-y-4" style="padding: 32px 26px;">
                    <div class="cli-promo-check-pop flex items-center justify-center shadow-lg"
                         style="width: 72px; height: 72px; border-radius: 9999px; background: linear-gradient(135deg, #22c55e 0%, #059669 100%); color: #ffffff; font-size: 32px; box-shadow: 0 14px 28px -8px rgba(5, 150, 105, 0.45);">
                        <i class="fa-solid fa-check"></i>
                    </div>

                    <div class="space-y-1">
                        <span class="cli-badge-mint">
                            <i class="fa-solid fa-circle-check"></i> Agregado exitosamente
                        </span>
                        <h3 class="text-lg font-extrabold pt-1" style="color: var(--cli-text-dark);">
                            ¡Promoción agregada exitosamente!
                        </h3>
                        <p class="text-xs leading-relaxed" style="color: var(--cli-text-muted);">
                            Se añadió <strong style="color: var(--cli-text-dark);" x-text="cantidadAgregar + ' × ' + promoSeleccionada.nombre"></strong> con el <strong style="color: #059669;" x-text="'-' + promoSeleccionada.descuento + '%'"></strong> de descuento a tu carrito.
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center justify-center gap-3 pt-2 w-full">
                        <button type="button"
                                @click="cerrarModalAgregarPromo()"
                                class="cli-btn-outline">
                            Seguir viendo ofertas
                        </button>
                        <button type="button"
                                @click="cerrarModalAgregarPromo(); window.dispatchEvent(new CustomEvent('cb-abrir-carrito'));"
                                class="cli-btn-primary">
                            <i class="fa-solid fa-cart-shopping"></i> Ver carrito y pagar
                        </button>
                    </div>
                </div>
            </template>
        </div>
    </div>

    {{-- MODAL 2: COMPRA DIRECTA DE PROMOCIÓN --}}
    <div x-show="modalCompraPromo"
         x-transition.opacity
         @click.self="cerrarModalCompraPromo()"
         class="cli-no-print fixed inset-0 z-50 flex items-center justify-center p-4"
         style="display: none; background: rgba(15, 23, 42, 0.58); backdrop-filter: blur(6px); -webkit-backdrop-filter: blur(6px);"
         role="dialog"
         aria-modal="true"
         aria-labelledby="modalCompraPromoTitulo">
        <div x-show="modalCompraPromo"
             x-transition
             class="bg-white overflow-hidden flex flex-col"
             style="width: 100%; max-width: 520px; margin: 0 auto; max-height: 90vh; border-radius: 26px; border: 1px solid var(--cli-border-strong); box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.35);">

            <template x-if="promoSeleccionada">
                <div class="flex flex-col overflow-hidden">
                    <div class="px-6 py-5 flex items-center justify-between gap-3"
                         style="background: var(--cli-hero-bg); border-bottom: 1px solid var(--cli-border);">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="cli-icon-box cli-icon-box--purple">
                                <i class="fa-solid fa-credit-card"></i>
                            </div>
                            <div class="min-w-0">
                                <h3 id="modalCompraPromoTitulo" class="text-base font-extrabold" style="color: var(--cli-text-dark);">
                                    Comprar Promoción
                                </h3>
                                <p class="text-xs" style="color: var(--cli-text-muted);">
                                    Descuento aplicado automáticamente al finalizar el pago
                                </p>
                            </div>
                        </div>

                        <button type="button"
                                @click="cerrarModalCompraPromo()"
                                class="w-8 h-8 rounded-full flex items-center justify-center cursor-pointer flex-shrink-0"
                                style="background: rgba(255, 255, 255, 0.85); color: var(--cli-text-dark); border: 1px solid var(--cli-border-strong);"
                                aria-label="Cerrar">
                            <i class="fa-solid fa-xmark text-xs"></i>
                        </button>
                    </div>

                    <form method="POST" action="{{ route('cliente.compras.store') }}" class="p-6 overflow-y-auto space-y-4">
                        @csrf
                        <input type="hidden" name="origen" value="directo">
                        <input type="hidden" name="productos[0][id]" :value="promoSeleccionada.id">
                        <input type="hidden" name="productos[0][cantidad]" :value="cantidadCompra">

                        <div class="p-4 flex items-center gap-4"
                             style="background: var(--cli-surface-soft); border: 1px solid var(--cli-border); border-radius: 18px;">
                            <div class="flex items-center justify-center overflow-hidden flex-shrink-0"
                                 style="width: 60px; height: 60px; border-radius: 14px; background: #ffffff; border: 1px solid var(--cli-border);">
                                <template x-if="promoSeleccionada.imagen">
                                    <img :src="promoSeleccionada.imagen" :alt="promoSeleccionada.nombre" class="w-full h-full object-cover">
                                </template>
                                <template x-if="!promoSeleccionada.imagen">
                                    <i class="fa-solid fa-tag text-2xl" style="color: var(--cli-accent);"></i>
                                </template>
                            </div>

                            <div class="min-w-0 flex-1">
                                <div class="flex items-center gap-2 flex-wrap">
                                    <span class="cli-badge-purple uppercase" x-text="promoSeleccionada.categoria"></span>
                                    <span class="cli-badge-royal" x-text="'-' + promoSeleccionada.descuento + '% DCTO'"></span>
                                </div>
                                <h4 class="text-sm font-extrabold mt-1" style="color: var(--cli-text-dark);" x-text="promoSeleccionada.nombre"></h4>
                                <p class="text-xs font-bold mt-0.5" style="color: #059669;"
                                   x-text="'$ ' + formatearPeso(promoSeleccionada.precio) + ' c/u (IVA inc.) · ' + promoSeleccionada.stock + ' disponibles'"></p>
                            </div>
                        </div>

                        <div class="p-4 flex items-center justify-between gap-3"
                             style="background: #ffffff; border: 1px solid var(--cli-border-strong); border-radius: 18px;">
                            <span class="text-xs font-extrabold uppercase" style="color: var(--cli-text-dark);">Cantidad a comprar</span>

                            <div class="flex items-center overflow-hidden"
                                 style="border: 1px solid var(--cli-border-strong); border-radius: 9999px; background: var(--cli-surface-soft);">
                                <button type="button"
                                        @click="if (cantidadCompra > 1) cantidadCompra--"
                                        class="px-3 py-2 text-sm font-extrabold cursor-pointer"
                                        style="color: var(--cli-text-dark);">−</button>
                                <span class="px-3 text-sm font-black" style="color: var(--cli-text-dark);" x-text="cantidadCompra"></span>
                                <button type="button"
                                        @click="if (cantidadCompra < promoSeleccionada.stock) cantidadCompra++"
                                        class="px-3 py-2 text-sm font-extrabold cursor-pointer"
                                        style="color: var(--cli-text-dark);">+</button>
                            </div>
                        </div>

                        <div class="p-4 space-y-3"
                             style="background: #ffffff; border: 1px solid var(--cli-border-strong); border-radius: 18px;">
                            <label class="block text-xs font-extrabold uppercase tracking-wider" style="color: var(--cli-text-dark);">
                                <i class="fa-solid fa-wallet mr-1" style="color: var(--cli-accent);"></i> Método de pago
                            </label>

                            @if($metodosPagoPromos->isNotEmpty())
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    @foreach($metodosPagoPromos as $metodo)
                                        <label class="flex items-center gap-3 p-3 rounded-2xl cursor-pointer transition"
                                               style="border: 1px solid var(--cli-border-strong); background: var(--cli-surface-soft);">
                                            <input type="radio"
                                                   name="id_metodo_pago"
                                                   value="{{ $metodo->id }}"
                                                   x-model="metodoPagoPromo"
                                                   required
                                                   style="accent-color: var(--cli-accent);">
                                            <span class="text-xs font-bold" style="color: var(--cli-text-dark);">{{ $metodo->nombre }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            @else
                                <p class="text-xs font-semibold" style="color: #dc2626;">
                                    No hay métodos de pago activos disponibles en este momento.
                                </p>
                            @endif
                        </div>

                        <div class="p-4 flex flex-wrap items-center justify-between gap-3"
                             style="background: var(--cli-kpi-primary-bg); border: 1px solid var(--cli-kpi-primary-border); border-radius: 18px;">
                            <div>
                                <span class="block text-[11px] font-bold uppercase" style="color: var(--cli-text-muted);">Total con descuento e IVA</span>
                                <span class="text-2xl font-black" style="color: #059669;"
                                      x-text="'$ ' + formatearPeso(promoSeleccionada.precio * cantidadCompra)"></span>
                            </div>

                            <div class="flex items-center gap-2">
                                <button type="button"
                                        @click="cerrarModalCompraPromo()"
                                        class="px-4 py-2 rounded-full text-xs font-bold cursor-pointer"
                                        style="background: #ffffff; color: var(--cli-text-dark); border: 1px solid var(--cli-border-strong);">
                                    Cancelar
                                </button>

                                @if($metodosPagoPromos->isNotEmpty())
                                    <button type="submit" class="cli-btn-primary">
                                        <i class="fa-solid fa-lock"></i> Proceder a pagar
                                    </button>
                                @endif
                            </div>
                        </div>
                    </form>
                </div>
            </template>
        </div>
    </div>

</div>

@push('scripts')
<script>
    function promocionesCliente() {
        return {
            modalAgregarPromo: false,
            modalCompraPromo: false,
            agregadoExitoPromo: false,
            promoSeleccionada: null,
            cantidadAgregar: 1,
            cantidadCompra: 1,
            promosAgregadas: [],
            metodoPagoPromo: '{{ $metodosPagoPromos->first()->id ?? '' }}',
            abrirModalAgregarPromo(promo) {
                this.promoSeleccionada = promo;
                this.cantidadAgregar = 1;
                this.agregadoExitoPromo = false;
                this.modalCompraPromo = false;
                this.modalAgregarPromo = true;
            },
            confirmarAgregarPromo() {
                if (!this.promoSeleccionada) {
                    return;
                }
                window.dispatchEvent(new CustomEvent('cb-agregar-carrito', {
                    detail: {
                        producto: this.promoSeleccionada,
                        cantidad: this.cantidadAgregar,
                    },
                }));
                if (!this.promosAgregadas.includes(this.promoSeleccionada.id)) {
                    this.promosAgregadas.push(this.promoSeleccionada.id);
                }
                this.agregadoExitoPromo = true;
            },
            cerrarModalAgregarPromo() {
                this.modalAgregarPromo = false;
            },
            fueAgregadaPromo(id) {
                return this.promosAgregadas.includes(id);
            },
            abrirModalCompraPromo(promo) {
                this.promoSeleccionada = promo;
                this.cantidadCompra = 1;
                this.modalAgregarPromo = false;
                this.modalCompraPromo = true;
            },
            cerrarModalCompraPromo() {
                this.modalCompraPromo = false;
            },
            cerrarModalesPromos() {
                this.modalAgregarPromo = false;
                this.modalCompraPromo = false;
            },
            formatearPeso(valor) {
                return Math.round(Number(valor) || 0).toLocaleString('es-CO');
            },
        };
    }
</script>
@endpush
@endsection
