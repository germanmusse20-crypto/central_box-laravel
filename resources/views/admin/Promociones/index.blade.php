@extends('layouts.admin')

@section('titulo', 'Gestión de Promociones')

@section('contenido')
@php
    $totalPromos = $promociones->count();
    $pendientesCount = $promociones->where('estado', 'pendiente')->count();
    $activasCount = $promociones->where('estado', 'aprobada')->where('activa', true)->count();
    $inactivasCount = $promociones->filter(function ($p): bool {
        $estado = strtolower((string) $p->estado);
        return $estado === 'rechazada' || ($estado === 'aprobada' && ! $p->activa);
    })->count();
@endphp

<style>
    .adm-promo-hero {
        background: linear-gradient(135deg, #111827 0%, #1e293b 55%, #065f46 100%);
        border-radius: 20px;
        padding: 24px 28px;
        color: #ffffff;
        box-shadow: 0 16px 35px -16px rgba(15, 23, 42, 0.45);
    }
    .adm-promo-kpi {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 16px;
        padding: 18px 20px;
        box-shadow: 0 6px 18px -12px rgba(15, 23, 42, 0.12);
    }
    .adm-promo-card {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 20px;
        box-shadow: 0 12px 28px -18px rgba(15, 23, 42, 0.16);
        overflow: hidden;
    }
    .adm-promo-tab {
        padding: 8px 14px;
        border-radius: 9999px;
        font-size: 12px;
        font-weight: 700;
        border: 1px solid #e2e8f0;
        background: #f8fafc;
        color: #475569;
        cursor: pointer;
        transition: all 0.15s ease;
    }
    .adm-promo-tab:hover {
        border-color: #00C897;
        color: #065f46;
    }
    .adm-promo-tab--active {
        background: #111827;
        border-color: #111827;
        color: #ffffff !important;
    }
    .adm-promo-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 10px;
        border-radius: 9999px;
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.03em;
    }
    .adm-badge-pendiente {
        background: #fffbeb;
        color: #b45309;
        border: 1px solid #fde68a;
    }
    .adm-badge-aprobada {
        background: #ecfdf5;
        color: #047857;
        border: 1px solid #a7f3d0;
    }
    .adm-badge-desactivada {
        background: #f1f5f9;
        color: #475569;
        border: 1px solid #cbd5e1;
    }
    .adm-badge-rechazada {
        background: #fef2f2;
        color: #b91c1c;
        border: 1px solid #fecaca;
    }
    .adm-action-btn {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 6px 11px;
        border-radius: 10px;
        font-size: 11.5px;
        font-weight: 800;
        cursor: pointer;
        transition: all 0.15s ease;
        border: 1px solid transparent;
    }
    .adm-btn-aprobar {
        background: #ecfdf5;
        color: #047857;
        border-color: #a7f3d0;
    }
    .adm-btn-aprobar:hover {
        background: #00C897;
        color: #ffffff;
        border-color: #00C897;
    }
    .adm-btn-desactivar {
        background: #fffbeb;
        color: #b45309;
        border-color: #fde68a;
    }
    .adm-btn-desactivar:hover {
        background: #f59e0b;
        color: #ffffff;
        border-color: #f59e0b;
    }
    .adm-btn-cancelar {
        background: #fff7ed;
        color: #c2410c;
        border-color: #fed7aa;
    }
    .adm-btn-cancelar:hover {
        background: #ea580c;
        color: #ffffff;
        border-color: #ea580c;
    }
    .adm-btn-eliminar {
        background: #fef2f2;
        color: #b91c1c;
        border-color: #fecaca;
    }
    .adm-btn-eliminar:hover {
        background: #dc2626;
        color: #ffffff;
        border-color: #dc2626;
    }
    .adm-modal-backdrop {
        position: fixed;
        inset: 0;
        z-index: 60;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 16px;
        background: rgba(15, 23, 42, 0.58);
        backdrop-filter: blur(4px);
    }
    .adm-modal-box {
        width: 100%;
        max-width: 470px;
        margin: 0 auto;
        border-radius: 24px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        box-shadow: 0 25px 55px -12px rgba(15, 23, 42, 0.35);
        overflow: hidden;
    }
    @keyframes admCheckPop {
        0% { transform: scale(0.5); opacity: 0; }
        65% { transform: scale(1.12); opacity: 1; }
        100% { transform: scale(1); opacity: 1; }
    }
    .adm-check-pop {
        animation: admCheckPop 0.38s cubic-bezier(0.16, 1, 0.3, 1) both;
    }
    .adm-price-old {
        text-decoration: line-through;
        color: #94a3b8;
        font-size: 11px;
    }
</style>

<div class="w-full max-w-7xl mx-auto space-y-6"
     x-data="adminPromocionesApp({{ Js::from($promosMeta) }})"
     @keydown.escape.window="cerrarModal()">

    {{-- Cabecera del módulo --}}
    <div class="adm-promo-hero flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div class="flex items-start gap-4">
            <div class="w-12 h-12 rounded-2xl flex items-center justify-center flex-shrink-0"
                 style="background: rgba(0, 200, 151, 0.18); border: 1px solid rgba(0, 200, 151, 0.35); color: #00C897;">
                <i class="fa-solid fa-tags text-xl"></i>
            </div>
            <div>
                <p class="text-[11px] font-extrabold uppercase tracking-wider" style="color: #6ee7b7;">
                    Control Comercial &amp; Descuentos
                </p>
                <h1 class="text-2xl font-extrabold tracking-tight text-white mt-0.5">
                    Gestión de Promociones de Vendedores
                </h1>
                <p class="text-xs text-gray-300 mt-1">
                    Supervisa todas las campañas enviadas por tus vendedores: aprueba, desactiva temporalmente, cancela o elimina promociones.
                </p>
            </div>
        </div>
        <div class="flex items-center gap-2 flex-shrink-0">
            <span class="px-3.5 py-2 rounded-xl text-xs font-extrabold text-white"
                  style="background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.18);">
                <i class="fa-solid fa-layer-group mr-1.5" style="color: #6ee7b7;"></i>
                {{ $totalPromos }} registradas
            </span>
        </div>
    </div>

    {{-- Tarjetas KPI --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="adm-promo-kpi flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-gray-400">Total Promociones</p>
                <p class="text-2xl font-extrabold text-gray-900 mt-1">{{ $totalPromos }}</p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-gray-100 text-gray-700 flex items-center justify-center">
                <i class="fa-solid fa-tags"></i>
            </div>
        </div>

        <div class="adm-promo-kpi flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-amber-600">Pendientes</p>
                <p class="text-2xl font-extrabold text-gray-900 mt-1">{{ $pendientesCount }}</p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                <i class="fa-solid fa-hourglass-half"></i>
            </div>
        </div>

        <div class="adm-promo-kpi flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-emerald-600">Activas en Tienda</p>
                <p class="text-2xl font-extrabold text-gray-900 mt-1">{{ $activasCount }}</p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                <i class="fa-solid fa-circle-check"></i>
            </div>
        </div>

        <div class="adm-promo-kpi flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider" style="color: #e11d48;">Desactivadas / Canceladas</p>
                <p class="text-2xl font-extrabold text-gray-900 mt-1">{{ $inactivasCount }}</p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-rose-50 flex items-center justify-center" style="color: #e11d48;">
                <i class="fa-solid fa-ban"></i>
            </div>
        </div>
    </div>

    {{-- Contenedor Principal: Filtros + Tabla --}}
    <div class="adm-promo-card">
        <div class="px-6 py-4 border-b border-gray-100 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 bg-gray-50/70">
            {{-- Tabs de estado --}}
            <div class="flex items-center gap-2 flex-wrap">
                <button type="button" @click="filtro = 'todas'"
                        :class="filtro === 'todas' ? 'adm-promo-tab adm-promo-tab--active' : 'adm-promo-tab'">
                    Todas ({{ $totalPromos }})
                </button>
                <button type="button" @click="filtro = 'pendiente'"
                        :class="filtro === 'pendiente' ? 'adm-promo-tab adm-promo-tab--active' : 'adm-promo-tab'">
                    Pendientes ({{ $pendientesCount }})
                </button>
                <button type="button" @click="filtro = 'aprobada'"
                        :class="filtro === 'aprobada' ? 'adm-promo-tab adm-promo-tab--active' : 'adm-promo-tab'">
                    Activas ({{ $activasCount }})
                </button>
                <button type="button" @click="filtro = 'desactivada'"
                        :class="filtro === 'desactivada' ? 'adm-promo-tab adm-promo-tab--active' : 'adm-promo-tab'">
                    Desactivadas
                </button>
                <button type="button" @click="filtro = 'rechazada'"
                        :class="filtro === 'rechazada' ? 'adm-promo-tab adm-promo-tab--active' : 'adm-promo-tab'">
                    Canceladas
                </button>
            </div>

            {{-- Buscador --}}
            <div class="relative w-full" style="max-width: 300px;">
                <i class="fa-solid fa-magnifying-glass text-gray-400 text-xs absolute top-1/2 -translate-y-1/2" style="left: 12px;"></i>
                <input type="text"
                       x-model.trim="busqueda"
                       placeholder="Buscar campaña, producto o vendedor..."
                       style="padding-left: 34px; padding-right: 12px;"
                       class="w-full py-2 rounded-xl border border-gray-200 bg-white text-xs text-gray-800 focus:outline-none focus:border-[#00C897]">
            </div>
        </div>

        @if($promociones->isEmpty())
            <div class="p-12 text-center">
                <div class="mx-auto rounded-2xl bg-gray-100 text-gray-400 flex items-center justify-center mb-3" style="width: 56px; height: 56px;">
                    <i class="fa-solid fa-tags text-2xl"></i>
                </div>
                <h2 class="text-sm font-extrabold text-gray-800">No hay promociones registradas aún</h2>
                <p class="text-xs text-gray-500 mt-1">
                    Cuando los vendedores envíen solicitudes de descuento, aparecerán aquí para que puedas gestionarlas.
                </p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-100 text-[11px] font-extrabold uppercase tracking-wider text-gray-500">
                            <th class="px-5 py-3">Promoción</th>
                            <th class="px-5 py-3">Producto</th>
                            <th class="px-5 py-3">Vendedor</th>
                            <th class="px-5 py-3 text-center">Descuento / Precio</th>
                            <th class="px-5 py-3">Vigencia</th>
                            <th class="px-5 py-3 text-center">Estado</th>
                            <th class="px-5 py-3 text-right">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-xs">
                        @foreach($promociones as $promo)
                            @php
                                $estadoLower = strtolower((string) $promo->estado);
                                $estaDesactivada = ($estadoLower === 'aprobada' && ! $promo->activa);
                                $estadoEfectivo = $estaDesactivada ? 'desactivada' : $estadoLower;

                                $precioNormal = (float) ($promo->producto->precio_venta ?? 0);
                                $precioPromo = $precioNormal > 0
                                    ? $precioNormal * (1 - ((float) $promo->descuento / 100))
                                    : 0;

                                $badgeClass = match ($estadoEfectivo) {
                                    'aprobada'    => 'adm-badge-aprobada',
                                    'desactivada' => 'adm-badge-desactivada',
                                    'rechazada'   => 'adm-badge-rechazada',
                                    default       => 'adm-badge-pendiente',
                                };

                                $badgeLabel = match ($estadoEfectivo) {
                                    'aprobada'    => 'Activa',
                                    'desactivada' => 'Desactivada',
                                    'rechazada'   => 'Cancelada',
                                    default       => 'Pendiente',
                                };
                            @endphp
                            <tr class="hover:bg-gray-50/80 transition"
                                x-show="coincideFila({{ $promo->id }})">
                                {{-- Promoción --}}
                                <td class="px-5 py-4 align-middle">
                                    <p class="font-extrabold text-gray-900">{{ $promo->nombre }}</p>
                                    @if($promo->descripcion)
                                        <p class="text-[11px] text-gray-500 mt-0.5 max-w-xs">{{ $promo->descripcion }}</p>
                                    @endif
                                </td>

                                {{-- Producto --}}
                                <td class="px-5 py-4 align-middle">
                                    <p class="font-bold text-gray-800">{{ $promo->producto->nombre ?? 'Producto eliminado' }}</p>
                                    <p class="text-[11px] text-gray-400 mt-0.5">
                                        {{ $promo->producto->categoria->nombre ?? 'General' }}
                                    </p>
                                </td>

                                {{-- Vendedor --}}
                                <td class="px-5 py-4 align-middle">
                                    <div class="flex items-center gap-2">
                                        <span class="w-7 h-7 rounded-full bg-emerald-50 text-emerald-700 font-extrabold text-[11px] flex items-center justify-center flex-shrink-0">
                                            {{ strtoupper(substr((string) ($promo->solicitante->nombre ?? 'V'), 0, 1)) }}
                                        </span>
                                        <div>
                                            <p class="font-bold text-gray-800">{{ $promo->solicitante->nombre ?? 'Vendedor' }}</p>
                                            <p class="text-[11px] text-gray-400">{{ $promo->solicitante->email ?? '' }}</p>
                                        </div>
                                    </div>
                                </td>

                                {{-- Descuento & Precio --}}
                                <td class="px-5 py-4 align-middle text-center">
                                    <span class="inline-block px-2.5 py-0.5 rounded-full text-[11px] font-extrabold text-white bg-gray-900">
                                        -{{ number_format($promo->descuento, 0) }}% OFF
                                    </span>
                                    @if($precioNormal > 0)
                                        <div class="mt-1 flex items-center justify-center gap-1.5">
                                            <span class="adm-price-old">${{ number_format($precioNormal, 0, ',', '.') }}</span>
                                            <span class="font-extrabold text-emerald-700">${{ number_format($precioPromo, 0, ',', '.') }}</span>
                                        </div>
                                    @endif
                                </td>

                                {{-- Vigencia --}}
                                <td class="px-5 py-4 align-middle text-gray-600 font-medium whitespace-nowrap">
                                    <i class="fa-regular fa-calendar text-gray-400 mr-1"></i>
                                    {{ $promo->fecha_inicio }} → {{ $promo->fecha_fin }}
                                </td>

                                {{-- Estado --}}
                                <td class="px-5 py-4 align-middle text-center">
                                    <span class="adm-promo-badge {{ $badgeClass }}">
                                        {{ $badgeLabel }}
                                    </span>
                                </td>

                                {{-- Acciones --}}
                                <td class="px-5 py-4 align-middle">
                                    <div class="flex items-center justify-end gap-2 flex-wrap">
                                        @if($estadoLower === 'pendiente' || $estadoLower === 'rechazada')
                                            <button type="button"
                                                    @click="abrirModal('aprobar', {{ $promo->id }})"
                                                    class="adm-action-btn adm-btn-aprobar"
                                                    title="Aprobar y activar promoción">
                                                <i class="fa-solid fa-check"></i>
                                                <span>Aprobar</span>
                                            </button>
                                        @endif

                                        @if($estadoLower === 'aprobada')
                                            <button type="button"
                                                    @click="abrirModal('{{ $promo->activa ? 'desactivar' : 'activar' }}', {{ $promo->id }})"
                                                    class="adm-action-btn {{ $promo->activa ? 'adm-btn-desactivar' : 'adm-btn-aprobar' }}"
                                                    title="{{ $promo->activa ? 'Desactivar temporalmente' : 'Reactivar promoción' }}">
                                                <i class="fa-solid fa-power-off"></i>
                                                <span>{{ $promo->activa ? 'Desactivar' : 'Reactivar' }}</span>
                                            </button>
                                        @endif

                                        @if($estadoLower !== 'rechazada')
                                            <button type="button"
                                                    @click="abrirModal('cancelar', {{ $promo->id }})"
                                                    class="adm-action-btn adm-btn-cancelar"
                                                    title="Cancelar promoción">
                                                <i class="fa-solid fa-ban"></i>
                                                <span>Cancelar</span>
                                            </button>
                                        @endif

                                        <button type="button"
                                                @click="abrirModal('eliminar', {{ $promo->id }})"
                                                class="adm-action-btn adm-btn-eliminar"
                                                title="Eliminar permanentemente">
                                            <i class="fa-solid fa-trash-can"></i>
                                            <span>Eliminar</span>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    {{-- Modal de Confirmación con Chulito de Éxito --}}
    <div x-show="modalAbierto"
         x-transition.opacity
         class="adm-modal-backdrop"
         style="display: none;"
         @click.self="cerrarModal()">

        <div class="adm-modal-box" @click.stop>
            {{-- Vista 1: Confirmación de acción --}}
            <template x-if="!exito">
                <div>
                    <div class="px-6 py-5 flex items-center justify-between border-b border-gray-100"
                         :style="headerStyle">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl flex items-center justify-center text-white"
                                 :style="iconBgStyle">
                                <i class="fa-solid" :class="modalConfig.icon"></i>
                            </div>
                            <div>
                                <h3 class="text-base font-extrabold text-gray-900" x-text="modalConfig.titulo"></h3>
                                <p class="text-[11px] font-semibold text-gray-500">Confirmación requerida del Administrador</p>
                            </div>
                        </div>
                        <button type="button" @click="cerrarModal()"
                                class="w-8 h-8 rounded-full text-gray-400 hover:text-gray-700 hover:bg-gray-100 flex items-center justify-center cursor-pointer">
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                    </div>

                    <div class="p-6 space-y-4">
                        <p class="text-xs text-gray-600 leading-relaxed" x-text="modalConfig.descripcion"></p>

                        <div class="p-4 rounded-2xl bg-gray-50 border border-gray-200 space-y-1.5 text-xs">
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-extrabold text-gray-900" x-text="promoActual.nombre"></span>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-gray-900 text-white"
                                      x-text="'-' + promoActual.descuento + '% OFF'"></span>
                            </div>
                            <p class="text-gray-600">
                                Producto: <strong x-text="promoActual.producto"></strong>
                            </p>
                            <p class="text-gray-500">
                                Solicitado por: <strong x-text="promoActual.vendedor"></strong>
                            </p>
                        </div>

                        <div x-show="errorMsg"
                             class="p-3 rounded-xl bg-red-50 border border-red-200 text-xs font-bold text-red-700"
                             x-text="errorMsg"></div>

                        <div class="flex items-center justify-end gap-2 pt-2">
                            <button type="button"
                                    @click="cerrarModal()"
                                    :disabled="cargando"
                                    class="px-4 py-2 rounded-xl text-xs font-bold text-gray-600 bg-gray-100 hover:bg-gray-200 cursor-pointer">
                                Volver
                            </button>
                            <button type="button"
                                    @click="confirmarAccion()"
                                    :disabled="cargando"
                                    class="px-5 py-2 rounded-xl text-xs font-extrabold text-white cursor-pointer flex items-center gap-2"
                                    :style="btnConfirmStyle">
                                <i class="fa-solid" :class="cargando ? 'fa-spinner fa-spin' : modalConfig.icon"></i>
                                <span x-text="cargando ? 'Procesando...' : modalConfig.botonTexto"></span>
                            </button>
                        </div>
                    </div>
                </div>
            </template>

            {{-- Vista 2: Chulito de confirmación exitosa --}}
            <template x-if="exito">
                <div class="p-8 text-center space-y-4">
                    <div class="mx-auto rounded-full flex items-center justify-center adm-check-pop"
                         style="width: 64px; height: 64px; background: #ecfdf5; border: 2px solid #00C897; color: #059669;">
                        <i class="fa-solid fa-check text-3xl"></i>
                    </div>
                    <div class="space-y-1">
                        <h3 class="text-lg font-extrabold text-gray-900" x-text="modalConfig.exitoTitulo"></h3>
                        <p class="text-xs text-gray-600" x-text="mensajeExito"></p>
                    </div>
                    <div class="pt-2">
                        <button type="button"
                                @click="finalizarYRecargar()"
                                class="px-6 py-2 rounded-xl text-xs font-extrabold text-white cursor-pointer"
                                style="background: #00C897;">
                            Aceptar
                        </button>
                    </div>
                </div>
            </template>
        </div>
    </div>
</div>

<script>
function adminPromocionesApp(promosMeta) {
    return {
        promos: promosMeta || {},
        filtro: 'todas',
        busqueda: '',
        modalAbierto: false,
        accionActual: '',
        promoIdActual: null,
        promoActual: { nombre: '', producto: '', vendedor: '', descuento: 0 },
        cargando: false,
        exito: false,
        mensajeExito: '',
        errorMsg: '',

        coincideFila(id) {
            const p = this.promos[id];
            if (!p) {
                return false;
            }
            if (this.filtro !== 'todas' && p.estado_efectivo !== this.filtro) {
                return false;
            }
            if (this.busqueda !== '') {
                const q = this.busqueda.toLowerCase();
                const texto = (p.nombre + ' ' + p.producto + ' ' + p.vendedor).toLowerCase();
                return texto.includes(q);
            }
            return true;
        },

        get modalConfig() {
            const configs = {
                aprobar: {
                    titulo: 'Aprobar Promoción',
                    descripcion: 'Esta promoción quedará aprobada y visible inmediatamente en la tienda y catálogos activos.',
                    botonTexto: 'Confirmar Aprobación',
                    exitoTitulo: '¡Aprobada exitosamente!',
                    icon: 'fa-check',
                    accent: '#059669',
                    softBg: '#ecfdf5',
                },
                desactivar: {
                    titulo: 'Desactivar Promoción',
                    descripcion: 'La promoción dejará de aplicarse y mostrarse a clientes y vendedores, pero permanecerá guardada por si deseas reactivarla luego.',
                    botonTexto: 'Confirmar Desactivación',
                    exitoTitulo: '¡Desactivada exitosamente!',
                    icon: 'fa-power-off',
                    accent: '#d97706',
                    softBg: '#fffbeb',
                },
                activar: {
                    titulo: 'Reactivar Promoción',
                    descripcion: 'La promoción volverá a estar activa y disponible para clientes y vendedores dentro de su vigencia.',
                    botonTexto: 'Confirmar Reactivación',
                    exitoTitulo: '¡Reactivada exitosamente!',
                    icon: 'fa-power-off',
                    accent: '#059669',
                    softBg: '#ecfdf5',
                },
                cancelar: {
                    titulo: 'Cancelar Promoción',
                    descripcion: 'La promoción pasará a estado Cancelada y se desactivará de inmediato en todo el sistema.',
                    botonTexto: 'Confirmar Cancelación',
                    exitoTitulo: '¡Cancelada exitosamente!',
                    icon: 'fa-ban',
                    accent: '#ea580c',
                    softBg: '#fff7ed',
                },
                eliminar: {
                    titulo: 'Eliminar Promoción',
                    descripcion: 'Esta acción eliminará permanentemente la promoción y su registro de solicitud de la base de datos. No se puede deshacer.',
                    botonTexto: 'Confirmar Eliminación',
                    exitoTitulo: '¡Eliminada exitosamente!',
                    icon: 'fa-trash-can',
                    accent: '#dc2626',
                    softBg: '#fef2f2',
                },
            };
            return configs[this.accionActual] || configs.cancelar;
        },

        get headerStyle() {
            return 'background: ' + this.modalConfig.softBg + ';';
        },

        get iconBgStyle() {
            return 'background: ' + this.modalConfig.accent + ';';
        },

        get btnConfirmStyle() {
            return 'background: ' + this.modalConfig.accent + ';';
        },

        abrirModal(accion, id) {
            this.accionActual = accion;
            this.promoIdActual = id;
            this.promoActual = this.promos[id] || { nombre: '', producto: '', vendedor: '', descuento: 0 };
            this.exito = false;
            this.mensajeExito = '';
            this.errorMsg = '';
            this.cargando = false;
            this.modalAbierto = true;
        },

        cerrarModal() {
            if (this.cargando) {
                return;
            }
            this.modalAbierto = false;
        },

        async confirmarAccion() {
            if (!this.promoIdActual || this.cargando) {
                return;
            }

            this.cargando = true;
            this.errorMsg = '';

            let url = '';
            let method = 'POST';

            if (this.accionActual === 'aprobar') {
                url = `/admin/promociones/${this.promoIdActual}/aprobar`;
            } else if (this.accionActual === 'desactivar' || this.accionActual === 'activar') {
                url = `/admin/promociones/${this.promoIdActual}/toggle-activa`;
            } else if (this.accionActual === 'cancelar') {
                url = `/admin/promociones/${this.promoIdActual}/rechazar`;
            } else if (this.accionActual === 'eliminar') {
                url = `/admin/promociones/${this.promoIdActual}`;
                method = 'DELETE';
            }

            const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';

            try {
                const response = await fetch(url, {
                    method: method,
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': token,
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                });

                const data = await response.json().catch(() => ({}));

                if (!response.ok || data.ok === false) {
                    this.errorMsg = data.message || 'No se pudo completar la operación. Intenta nuevamente.';
                    this.cargando = false;
                    return;
                }

                this.mensajeExito = data.message || 'Operación realizada correctamente.';
                this.cargando = false;
                this.exito = true;
            } catch (err) {
                this.errorMsg = 'Error de conexión al procesar la solicitud.';
                this.cargando = false;
            }
        },

        finalizarYRecargar() {
            window.location.reload();
        },
    };
}
</script>
@endsection
