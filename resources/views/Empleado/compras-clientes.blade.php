@extends('layouts.empleado')

@section('titulo', 'Compras de Clientes - Central Box')

@section('contenido')
@php
    $totalPedidos = $comprasClientes->count();
    $cancelados = $comprasClientes->filter(fn ($v): bool => $v->estado === 'cancelado' || $v->cancelado_en !== null)->count();
    $porAvisar = $comprasClientes->filter(fn ($v): bool => $v->estado !== 'cancelado' && $v->cancelado_en === null && ! $v->listo_recoger && $v->entregado_en === null)->count();
    $listosRecoger = $comprasClientes->filter(fn ($v): bool => $v->estado !== 'cancelado' && $v->cancelado_en === null && $v->listo_recoger && $v->entregado_en === null)->count();
    $entregados = $comprasClientes->filter(fn ($v): bool => $v->estado !== 'cancelado' && $v->cancelado_en === null && $v->entregado_en !== null)->count();
@endphp

<style>
    .emp-cc-kpis {
        display: grid;
        grid-template-columns: repeat(1, minmax(0, 1fr));
        gap: 16px;
    }
    @media (min-width: 640px) {
        .emp-cc-kpis {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }
    @media (min-width: 1024px) {
        .emp-cc-kpis {
            grid-template-columns: repeat(4, minmax(0, 1fr));
        }
    }
    .emp-cc-pill {
        padding: 7px 14px;
        border-radius: 9999px;
        font-size: 12px;
        font-weight: 700;
        border: 1px solid var(--emp-surface-border);
        background: var(--emp-modal-body);
        color: #475569;
        cursor: pointer;
        transition: all 0.16s ease;
    }
    .emp-cc-pill--active {
        background: var(--emp-cta-bg);
        border-color: transparent;
        color: #ffffff;
        box-shadow: 0 6px 14px -6px rgba(11, 97, 218, 0.45);
    }
    .emp-cc-badge-pendiente {
        background: #fffbeb;
        color: #b45309;
        border: 1px solid #fde68a;
    }
    .emp-cc-badge-listo {
        background: #eff6ff;
        color: #1d4ed8;
        border: 1px solid #bfdbfe;
    }
    .emp-cc-badge-entregado {
        background: #ecfdf5;
        color: #047857;
        border: 1px solid #a7f3d0;
    }
    .emp-cc-badge-cancelado {
        background: #fef2f2;
        color: #b91c1c;
        border: 1px solid #fecaca;
    }
    .emp-cc-btn-cancelar {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 7px 14px;
        border-radius: 9999px;
        background: #fef2f2;
        color: #dc2626;
        border: 1px solid #fecaca;
        font-size: 11.5px;
        font-weight: 800;
        cursor: pointer;
        transition: all 0.16s ease;
    }
    .emp-cc-btn-cancelar:hover {
        background: #dc2626;
        border-color: #dc2626;
        color: #ffffff;
    }
</style>

<div class="w-full max-w-7xl mx-auto space-y-6" x-data="comprasClientesVista()" @keydown.escape.window="cerrarModalCancelar()">

    {{-- CABECERA --}}
    <div class="emp-module-hero">
        <div class="emp-module-hero-left">
            <div class="emp-module-hero-icon" aria-hidden="true">
                <i class="fa-solid fa-bag-shopping"></i>
            </div>
            <div>
                <div class="emp-module-kicker">
                    <i class="fa-solid fa-store"></i> Pedidos Online para Recoger en Tienda
                </div>
                <h1 class="emp-module-title">
                    Compras de <span>clientes</span>
                </h1>
                <p class="emp-module-subtitle">
                    Revisa los pedidos pagados por los clientes y envíales un aviso cuando estén listos para recoger en tienda.
                </p>
            </div>
        </div>

        <div class="emp-module-actions">
            <a href="{{ route('empleado.dashboard') }}" class="emp-btn-glass">
                <i class="fa-solid fa-arrow-left text-xs"></i> Volver al panel
            </a>
            <a href="{{ route('empleado.ventas.index') }}" class="emp-btn-primary">
                <i class="fa-solid fa-clock-rotate-left text-xs"></i> Historial de ventas
            </a>
        </div>
    </div>

    {{-- MINI KPIS --}}
    <div class="emp-cc-kpis">
        <div class="emp-surface-card p-5 flex items-center justify-between">
            <div>
                <span class="block text-xs font-bold text-gray-400 uppercase tracking-wider">Total compras</span>
                <p class="text-2xl font-black text-gray-900 mt-1">{{ $totalPedidos }}</p>
            </div>
            <div class="w-11 h-11 rounded-xl emp-icon-box-blue flex items-center justify-center text-lg">
                <i class="fa-solid fa-receipt"></i>
            </div>
        </div>

        <div class="emp-surface-card p-5 flex items-center justify-between">
            <div>
                <span class="block text-xs font-bold text-gray-400 uppercase tracking-wider">Por avisar</span>
                <p class="text-2xl font-black mt-1" style="color: #d97706;">{{ $porAvisar }}</p>
            </div>
            <div class="w-11 h-11 rounded-xl flex items-center justify-center text-lg" style="background: #fffbeb; color: #d97706; border: 1px solid #fde68a;">
                <i class="fa-solid fa-hourglass-half"></i>
            </div>
        </div>

        <div class="emp-surface-card p-5 flex items-center justify-between">
            <div>
                <span class="block text-xs font-bold text-gray-400 uppercase tracking-wider">Listos para recoger</span>
                <p class="text-2xl font-black mt-1" style="color: var(--emp-accent-strong);">{{ $listosRecoger }}</p>
            </div>
            <div class="w-11 h-11 rounded-xl flex items-center justify-center text-lg" style="background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe;">
                <i class="fa-solid fa-bell"></i>
            </div>
        </div>

        <div class="emp-surface-card p-5 flex items-center justify-between">
            <div>
                <span class="block text-xs font-bold text-gray-400 uppercase tracking-wider">Entregados</span>
                <p class="text-2xl font-black mt-1" style="color: #059669;">{{ $entregados }}</p>
            </div>
            <div class="w-11 h-11 rounded-xl flex items-center justify-center text-lg" style="background: #ecfdf5; color: #059669; border: 1px solid #a7f3d0;">
                <i class="fa-solid fa-circle-check"></i>
            </div>
        </div>
    </div>

    {{-- BUSCADOR Y FILTROS --}}
    <div class="emp-surface-card p-5 space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex-1 flex items-center gap-3 rounded-xl px-4 py-2.5"
                 style="background: var(--emp-modal-body); border: 1px solid var(--emp-surface-border);">
                <i class="fa-solid fa-magnifying-glass text-gray-400 text-sm"></i>
                <input type="text"
                       x-model="busqueda"
                       placeholder="Buscar por # factura, nombre del cliente, teléfono o producto..."
                       class="w-full bg-transparent border-0 p-0 text-sm focus:ring-0 text-gray-800 placeholder-gray-400">
                <button type="button" x-show="busqueda.length > 0" @click="busqueda = ''"
                        class="text-xs font-bold text-gray-400 hover:text-gray-700 cursor-pointer">
                    Limpiar
                </button>
            </div>

            <div class="text-xs font-semibold text-gray-500">
                Mostrando <strong class="text-gray-900" x-text="totalVisibles()"></strong> de {{ $totalPedidos }} compras
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <button type="button" @click="filtroEstado = 'todos'"
                    :class="filtroEstado === 'todos' ? 'emp-cc-pill emp-cc-pill--active' : 'emp-cc-pill'">
                Todas ({{ $totalPedidos }})
            </button>
            <button type="button" @click="filtroEstado = 'pendiente'"
                    :class="filtroEstado === 'pendiente' ? 'emp-cc-pill emp-cc-pill--active' : 'emp-cc-pill'">
                Por avisar ({{ $porAvisar }})
            </button>
            <button type="button" @click="filtroEstado = 'listo'"
                    :class="filtroEstado === 'listo' ? 'emp-cc-pill emp-cc-pill--active' : 'emp-cc-pill'">
                Listas para recoger ({{ $listosRecoger }})
            </button>
            <button type="button" @click="filtroEstado = 'entregado'"
                    :class="filtroEstado === 'entregado' ? 'emp-cc-pill emp-cc-pill--active' : 'emp-cc-pill'">
                Entregadas ({{ $entregados }})
            </button>
            <button type="button" @click="filtroEstado = 'cancelado'"
                    :class="filtroEstado === 'cancelado' ? 'emp-cc-pill emp-cc-pill--active' : 'emp-cc-pill'">
                Canceladas ({{ $cancelados }})
            </button>
        </div>
    </div>

    {{-- LISTADO DE COMPRAS DE CLIENTES --}}
    <div class="emp-surface-card overflow-hidden">
        @if($comprasClientes->isEmpty())
            <div class="p-12 text-center">
                <div class="w-14 h-14 mx-auto rounded-2xl emp-icon-box-blue flex items-center justify-center text-2xl mb-3">
                    <i class="fa-solid fa-bag-shopping"></i>
                </div>
                <h2 class="text-base font-extrabold text-gray-900">Aún no hay compras de clientes registradas</h2>
                <p class="text-xs text-gray-500 mt-1">
                    Cuando los clientes realicen compras en línea, aparecerán aquí para prepararlas y avisarles.
                </p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-gray-600">
                    <thead class="emp-table-head uppercase font-extrabold">
                        <tr>
                            <th class="px-5 py-3.5">Factura / Fecha</th>
                            <th class="px-5 py-3.5">Cliente</th>
                            <th class="px-5 py-3.5">Productos comprados</th>
                            <th class="px-5 py-3.5">Total</th>
                            <th class="px-5 py-3.5">Estado de entrega</th>
                            <th class="px-5 py-3.5 text-center">Acción</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($comprasClientes as $venta)
                            <tr x-show="coincide({{ $venta->id_venta }})" class="hover:bg-gray-50/70 transition">
                                <td class="px-5 py-4 align-top whitespace-nowrap">
                                    <span class="font-black text-sm text-gray-900">#{{ $venta->id_venta }}</span>
                                    <p class="text-[11px] text-gray-400 mt-0.5">{{ $venta->fecha }}</p>
                                    @php
                                        $esCancelada = $venta->estado === 'cancelado' || $venta->cancelado_en !== null;
                                    @endphp
                                    <span class="inline-block mt-1 px-2 py-0.5 rounded-full text-[10px] font-extrabold uppercase {{ $esCancelada ? 'bg-red-50 text-red-700 border border-red-200' : 'bg-emerald-50 text-emerald-700 border border-emerald-200' }}">
                                        {{ $venta->estado }}
                                    </span>
                                </td>

                                <td class="px-5 py-4 align-top">
                                    <p class="font-extrabold text-gray-900 text-sm">{{ $venta->cliente->nombre ?? 'Cliente' }}</p>
                                    @if($venta->cliente?->telefono)
                                        <p class="text-[11px] text-gray-500 mt-0.5">
                                            <i class="fa-solid fa-phone mr-1 text-gray-400"></i>{{ $venta->cliente->telefono }}
                                        </p>
                                    @endif
                                    @if($venta->cliente?->email)
                                        <p class="text-[11px] text-gray-500">
                                            <i class="fa-regular fa-envelope mr-1 text-gray-400"></i>{{ $venta->cliente->email }}
                                        </p>
                                    @endif
                                </td>

                                <td class="px-5 py-4 align-top">
                                    <div class="space-y-1.5">
                                        @foreach($venta->detalles as $det)
                                            <div class="flex items-center justify-between gap-2 px-3 py-1.5 rounded-xl"
                                                 style="background: var(--emp-modal-body); border: 1px solid var(--emp-surface-border);">
                                                <span class="font-bold text-gray-800">
                                                    {{ $det->cantidad }} × {{ $det->producto->nombre ?? 'Producto' }}
                                                </span>
                                                <span class="text-[11px] font-bold text-gray-500">
                                                    $ {{ number_format($det->total_linea, 0, ',', '.') }}
                                                </span>
                                            </div>
                                        @endforeach
                                    </div>
                                </td>

                                <td class="px-5 py-4 align-top whitespace-nowrap">
                                    <span class="text-base font-black" style="color: #059669;">
                                        $ {{ number_format($venta->total, 0, ',', '.') }}
                                    </span>
                                    <p class="text-[11px] text-gray-400 mt-0.5">
                                        {{ $venta->detalles->sum('cantidad') }} {{ $venta->detalles->sum('cantidad') === 1 ? 'unidad' : 'unidades' }}
                                    </p>
                                </td>

                                <td class="px-5 py-4 align-top">
                                    @if($esCancelada)
                                        <span class="emp-cc-badge-cancelado inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-extrabold uppercase">
                                            <i class="fa-solid fa-ban"></i> Cancelado
                                        </span>
                                        @if($venta->motivo_cancelacion)
                                            <p class="text-[11px] text-red-700 mt-1.5 max-w-xs leading-snug">
                                                <strong>Motivo:</strong> {{ $venta->motivo_cancelacion }}
                                            </p>
                                        @endif
                                        <p class="text-[10px] text-gray-400 mt-0.5">
                                            Por: {{ $venta->empleadoCancelacion->nombre ?? 'Empleado' }}
                                            @if($venta->cancelado_en)
                                                · {{ $venta->cancelado_en }}
                                            @endif
                                        </p>
                                    @elseif($venta->entregado_en)
                                        <span class="emp-cc-badge-entregado inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-extrabold uppercase">
                                            <i class="fa-solid fa-circle-check"></i> Entregado
                                        </span>
                                        <p class="text-[11px] text-gray-400 mt-1">{{ $venta->entregado_en }}</p>
                                    @elseif($venta->listo_recoger)
                                        <span class="emp-cc-badge-listo inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-extrabold uppercase">
                                            <i class="fa-solid fa-bell"></i> Listo para recoger
                                        </span>
                                        <p class="text-[11px] text-gray-500 mt-1">
                                            Avisado por: <strong>{{ $venta->empleadoAviso->nombre ?? 'Empleado' }}</strong>
                                        </p>
                                        <p class="text-[10px] text-gray-400">{{ $venta->aviso_recogida_en }}</p>
                                    @else
                                        <span class="emp-cc-badge-pendiente inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-extrabold uppercase">
                                            <i class="fa-solid fa-clock"></i> Por preparar / avisar
                                        </span>
                                    @endif
                                </td>

                                <td class="px-5 py-4 align-top text-center">
                                    <div class="flex flex-col items-center gap-2">
                                        @if($esCancelada)
                                            <span class="text-xs font-bold text-red-600">
                                                <i class="fa-solid fa-circle-xmark"></i> Pedido cancelado
                                            </span>
                                        @elseif(!$venta->entregado_en && !$venta->listo_recoger)
                                            <form method="POST" action="{{ route('empleado.compras-clientes.avisar', $venta->id_venta) }}" class="m-0">
                                                @csrf
                                                <button type="submit" class="emp-btn-primary" style="padding: 8px 14px; font-size: 12px;">
                                                    <i class="fa-solid fa-bell"></i> Avisar listo para recoger
                                                </button>
                                            </form>

                                            <button type="button"
                                                    @click="abrirModalCancelar(@js([
                                                        'id'      => $venta->id_venta,
                                                        'cliente' => $venta->cliente->nombre ?? 'Cliente',
                                                        'total'   => number_format($venta->total, 0, ',', '.'),
                                                        'action'  => route('empleado.compras-clientes.cancelar', $venta->id_venta),
                                                    ]))"
                                                    class="emp-cc-btn-cancelar">
                                                <i class="fa-solid fa-ban"></i> Cancelar pedido
                                            </button>
                                        @elseif($venta->listo_recoger && !$venta->entregado_en)
                                            <form method="POST" action="{{ route('empleado.compras-clientes.entregado', $venta->id_venta) }}" class="m-0">
                                                @csrf
                                                <button type="submit"
                                                        class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-full text-xs font-extrabold text-white cursor-pointer shadow-sm"
                                                        style="background: linear-gradient(135deg, #10b981 0%, #059669 100%);">
                                                    <i class="fa-solid fa-box-open"></i> Marcar entregado
                                                </button>
                                            </form>
                                            <form method="POST" action="{{ route('empleado.compras-clientes.avisar', $venta->id_venta) }}" class="m-0">
                                                @csrf
                                                <button type="submit" class="emp-btn-soft" style="padding: 5px 11px; font-size: 11px;">
                                                    <i class="fa-solid fa-rotate-right"></i> Reenviar aviso
                                                </button>
                                            </form>
                                            <button type="button"
                                                    @click="abrirModalCancelar(@js([
                                                        'id'      => $venta->id_venta,
                                                        'cliente' => $venta->cliente->nombre ?? 'Cliente',
                                                        'total'   => number_format($venta->total, 0, ',', '.'),
                                                        'action'  => route('empleado.compras-clientes.cancelar', $venta->id_venta),
                                                    ]))"
                                                    class="emp-cc-btn-cancelar" style="padding: 5px 11px; font-size: 11px;">
                                                <i class="fa-solid fa-ban"></i> Cancelar pedido
                                            </button>
                                        @else
                                            <span class="text-xs font-bold text-emerald-700">
                                                <i class="fa-solid fa-check-double"></i> Completado
                                            </span>
                                        @endif

                                        <div class="flex flex-wrap items-center justify-center gap-1.5 pt-1">
                                            <a href="{{ route('empleado.ventas.show', [$venta->id_venta, 'origen' => 'clientes']) }}"
                                               class="emp-btn-soft"
                                               style="padding: 5px 10px; font-size: 11px;"
                                               title="Ver o imprimir factura física">
                                                <i class="fa-solid fa-print"></i> Factura
                                            </a>
                                            <a href="{{ route('empleado.ventas.pdf', $venta->id_venta) }}"
                                               class="inline-flex items-center gap-1 rounded-full font-bold transition"
                                               style="padding: 5px 10px; font-size: 11px; background: #fef2f2; color: #dc2626; border: 1px solid #fecaca;"
                                               title="Descargar factura digital en PDF">
                                                <i class="fa-solid fa-file-pdf"></i> PDF
                                            </a>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div x-show="totalVisibles() === 0" class="p-10 text-center text-gray-400">
                <i class="fa-solid fa-magnifying-glass text-2xl mb-2 opacity-40"></i>
                <p class="text-sm font-bold text-gray-700">No hay compras que coincidan con el filtro</p>
                <button type="button" @click="busqueda = ''; filtroEstado = 'todos'" class="emp-btn-soft mt-3">
                    Limpiar filtros
                </button>
            </div>
        @endif
    </div>

    {{-- MODAL PARA CANCELAR PEDIDO Y ENVIAR MOTIVO AL CLIENTE --}}
    <div x-show="modalCancelarAbierto"
         x-transition.opacity
         @click.self="cerrarModalCancelar()"
         class="fixed inset-0 z-50 flex items-center justify-center p-4"
         style="display: none; background: rgba(15, 23, 42, 0.60); backdrop-filter: blur(6px); -webkit-backdrop-filter: blur(6px);"
         role="dialog"
         aria-modal="true"
         aria-labelledby="modalCancelarTitulo">
        <div x-show="modalCancelarAbierto"
             x-transition
             class="bg-white overflow-hidden flex flex-col"
             style="width: 100%; max-width: 490px; margin: 0 auto; border-radius: 24px; border: 1px solid #fecaca; box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.38);">

            <!-- Cabecera del Modal -->
            <div class="px-6 py-5 flex items-center justify-between gap-3"
                 style="background: linear-gradient(135deg, #fff1f2 0%, #ffe4e6 100%); border-bottom: 1px solid #fecdd3;">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-11 h-11 rounded-2xl flex items-center justify-center text-white text-lg flex-shrink-0"
                         style="background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); box-shadow: 0 8px 18px -6px rgba(220, 38, 38, 0.45);">
                        <i class="fa-solid fa-ban"></i>
                    </div>
                    <div class="min-w-0">
                        <h3 id="modalCancelarTitulo" class="text-base font-extrabold text-gray-900">
                            Cancelar pedido #<span x-text="pedidoCancelar ? pedidoCancelar.id : ''"></span>
                        </h3>
                        <p class="text-xs text-red-700">
                            Describe el motivo para notificárselo al cliente
                        </p>
                    </div>
                </div>

                <button type="button"
                        @click="cerrarModalCancelar()"
                        class="w-8 h-8 rounded-full flex items-center justify-center cursor-pointer flex-shrink-0"
                        style="background: rgba(255, 255, 255, 0.85); color: #0f172a; border: 1px solid #fecdd3;"
                        aria-label="Cerrar">
                    <i class="fa-solid fa-xmark text-xs"></i>
                </button>
            </div>

            <!-- Formulario de Cancelación -->
            <template x-if="pedidoCancelar">
                <form method="POST" :action="pedidoCancelar.action" class="p-6 space-y-4">
                    @csrf

                    <div class="p-4 rounded-2xl flex items-center justify-between gap-3"
                         style="background: #f8fafc; border: 1px solid #e2e8f0;">
                        <div>
                            <span class="block text-[10px] font-bold uppercase text-gray-400">Cliente</span>
                            <span class="text-sm font-extrabold text-gray-900" x-text="pedidoCancelar.cliente"></span>
                        </div>
                        <div class="text-right">
                            <span class="block text-[10px] font-bold uppercase text-gray-400">Total pedido</span>
                            <span class="text-sm font-black text-red-600" x-text="'$ ' + pedidoCancelar.total"></span>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-extrabold text-gray-800 uppercase tracking-wider mb-2">
                            Motivo rápido (opcional)
                        </label>
                        <div class="flex flex-wrap gap-2">
                            <template x-for="motivoRapido in ['Producto agotado en tienda', 'Error en inventario disponible', 'Solicitud directa del cliente', 'Inconveniente con el pago']" :key="motivoRapido">
                                <button type="button"
                                        @click="motivoCancelacion = motivoRapido"
                                        class="px-3 py-1 rounded-full text-[11px] font-bold cursor-pointer transition"
                                        style="background: #fef2f2; color: #b91c1c; border: 1px solid #fecaca;"
                                        x-text="motivoRapido"></button>
                            </template>
                        </div>
                    </div>

                    <div>
                        <label for="motivo_cancelacion_input" class="block text-xs font-extrabold text-gray-800 uppercase tracking-wider mb-2">
                            Motivo de cancelación para el cliente *
                        </label>
                        <textarea id="motivo_cancelacion_input"
                                  name="motivo_cancelacion"
                                  x-model="motivoCancelacion"
                                  rows="3"
                                  required
                                  minlength="5"
                                  maxlength="500"
                                  placeholder="Escribe detalladamente por qué se cancela el pedido..."
                                  class="w-full rounded-2xl border-gray-200 focus:border-red-500 focus:ring-red-500 text-sm p-3"
                                  style="background: #f8fafc;"></textarea>
                        <p class="text-[11px] text-gray-500 mt-1">
                            Al enviar, se notificará al cliente con este mensaje y se restaurará el stock en inventario.
                        </p>
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-2">
                        <button type="button"
                                @click="cerrarModalCancelar()"
                                class="px-4 py-2 rounded-full text-xs font-bold cursor-pointer"
                                style="background: #ffffff; color: #334155; border: 1px solid #cbd5e1;">
                            Volver
                        </button>
                        <button type="submit"
                                class="inline-flex items-center gap-2 px-5 py-2 rounded-full text-xs font-extrabold text-white cursor-pointer shadow-md"
                                style="background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);">
                            <i class="fa-solid fa-paper-plane"></i> Enviar cancelación al cliente
                        </button>
                    </div>
                </form>
            </template>
        </div>
    </div>

</div>

@push('scripts')
<script>
    function comprasClientesVista() {
        return {
            busqueda: '',
            filtroEstado: 'todos',
            comprasMeta: @json($comprasMeta),
            modalCancelarAbierto: false,
            pedidoCancelar: null,
            motivoCancelacion: '',
            filtradosIds() {
                const termino = this.busqueda.trim().toLowerCase();
                return this.comprasMeta
                    .filter((item) => {
                        const coincideEstado = this.filtroEstado === 'todos' || item.estado === this.filtroEstado;
                        const coincideTexto = !termino || item.texto.includes(termino);
                        return coincideEstado && coincideTexto;
                    })
                    .map((item) => item.id);
            },
            coincide(id) {
                return this.filtradosIds().includes(id);
            },
            totalVisibles() {
                return this.filtradosIds().length;
            },
            abrirModalCancelar(pedido) {
                this.pedidoCancelar = pedido;
                this.motivoCancelacion = '';
                this.modalCancelarAbierto = true;
            },
            cerrarModalCancelar() {
                this.modalCancelarAbierto = false;
            },
        };
    }
</script>
@endpush
@endsection
