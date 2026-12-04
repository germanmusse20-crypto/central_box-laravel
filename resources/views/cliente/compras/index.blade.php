@extends('layouts.cliente')

@section('titulo', 'Mis Compras')

@section('contenido')
@php
    $esFemenino = strtolower((string) (Auth::user()->sexo ?? '')) === 'femenino';
    $emptyImg = $esFemenino ? 'cli-empty-boxes.jpg' : 'cli-m-empty-boxes.jpg';
@endphp
    <section class="cli-module-hero">
        <div class="relative" style="z-index: 2;">
            <div class="cli-hero-eyebrow">
                <i class="fa-solid fa-bag-shopping"></i> Compras y Pedidos
            </div>
            <h1 class="cli-hero-title">
                Historial de <span class="cli-hero-title-accent">Mis Compras</span>
            </h1>
            <p class="cli-hero-sub">
                Consulta tus pedidos realizados, su estado y descarga o imprime tu recibo.
            </p>
        </div>

        <div class="cli-hero-stats">
            <div class="cli-hero-stat-pill">
                <span class="cli-hero-stat-label">Pedidos</span>
                <span class="cli-hero-stat-value cli-hero-stat-value--purple">{{ $conteoCompras }}</span>
            </div>
            <div class="cli-hero-stat-pill">
                <span class="cli-hero-stat-label">Total Invertido</span>
                <span class="cli-hero-stat-value cli-hero-stat-value--mint">$ {{ number_format($totalGastado ?? 0, 0, ',', '.') }}</span>
            </div>
        </div>
    </section>

    <div class="cli-table-wrap">
        <div class="cli-card-header">
            <div class="flex items-center gap-3">
                <span class="cli-icon-box cli-icon-box--soft-purple">
                    <i class="fa-solid fa-receipt"></i>
                </span>
                <div>
                    <h2 class="text-base font-extrabold" style="color: var(--cli-text-dark);">Pedidos Realizados</h2>
                    <p class="text-xs" style="color: var(--cli-text-muted);">Listado completo de compras asociadas a tu cuenta</p>
                </div>
            </div>
            <a href="{{ route('cliente.catalogo.index') }}" class="cli-btn-outline">
                <i class="fa-solid fa-cart-plus"></i> Seguir comprando
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="cli-table">
                <thead>
                    <tr>
                        <th>Factura</th>
                        <th>Fecha</th>
                        <th>Canal</th>
                        <th class="text-center">Ítems</th>
                        <th>Total</th>
                        <th class="text-center">Estado</th>
                        <th class="text-center">Entrega en tienda</th>
                        <th class="text-center">Recibo</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($compras as $vta)
                        @php
                            $esCancelado = $vta->estado === 'cancelado' || $vta->cancelado_en !== null;
                            $esPagado = in_array(strtolower((string) $vta->estado), ['pagado', 'completada']);
                        @endphp
                        <tr>
                            <td class="font-extrabold" style="color: var(--cli-text-dark);">#{{ $vta->id_venta }}</td>
                            <td style="color: var(--cli-text-muted);">{{ $vta->fecha }}</td>
                            <td class="capitalize font-semibold">{{ $vta->tipo_venta ?? 'online' }}</td>
                            <td class="text-center font-bold" style="color: var(--cli-thead-text);">{{ $vta->detalles_count ?? 0 }}</td>
                            <td class="font-extrabold" style="color:{{ $esCancelado ? '#dc2626' : '#059669' }};">$ {{ number_format($vta->total, 0, ',', '.') }}</td>
                            <td class="text-center">
                                @if($esCancelado)
                                    <span class="px-2.5 py-1 rounded-full text-[11px] font-extrabold uppercase"
                                          style="background: #fef2f2; color: #b91c1c; border: 1px solid #fecaca;">
                                        cancelado
                                    </span>
                                @else
                                    <span class="{{ $esPagado ? 'cli-badge-mint' : 'cli-badge-amber' }} uppercase">
                                        {{ $vta->estado }}
                                    </span>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($esCancelado)
                                    <span class="px-2.5 py-1 rounded-full text-[11px] font-extrabold uppercase"
                                          style="background: #fef2f2; color: #b91c1c; border: 1px solid #fecaca;">
                                        <i class="fa-solid fa-ban"></i> Cancelado
                                    </span>
                                    @if($vta->motivo_cancelacion)
                                        <p class="text-[11px] mt-1 max-w-xs mx-auto" style="color: #991b1b;">
                                            {{ $vta->motivo_cancelacion }}
                                        </p>
                                    @endif
                                @elseif($vta->entregado_en)
                                    <span class="cli-badge-mint uppercase">
                                        <i class="fa-solid fa-check-double"></i> Entregado
                                    </span>
                                @elseif($vta->listo_recoger)
                                    <span class="cli-badge-purple uppercase">
                                        <i class="fa-solid fa-store"></i> Listo para recoger
                                    </span>
                                @else
                                    <span class="cli-badge-amber uppercase">
                                        <i class="fa-solid fa-clock"></i> En preparación
                                    </span>
                                @endif
                            </td>
                            <td class="text-center">
                                <a href="{{ route('cliente.compras.show', $vta->id_venta) }}" class="cli-btn-outline">
                                    <i class="fa-solid fa-file-invoice"></i> Ver Recibo
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center" style="padding: 46px 24px;">
                                <img src="{{ asset('images/' . $emptyImg) }}"
                                     alt="Sin compras registradas"
                                     style="width: 108px; height: 76px; object-fit: contain; margin: 0 auto 12px; display: block;">
                                <p class="text-sm font-bold mb-1" style="color: var(--cli-thead-text);">Todavía no tienes compras registradas.</p>
                                <p class="text-xs mb-4" style="color: var(--cli-text-muted);">Explora el catálogo para realizar tu primer pedido en Central Box.</p>
                                <a href="{{ route('cliente.catalogo.index') }}" class="cli-btn-primary">
                                    <i class="fa-solid fa-cart-shopping"></i> Explorar productos
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($compras->hasPages())
            <div style="padding: 16px 24px; border-top: 1px solid var(--cli-border-divider);">
                {{ $compras->links() }}
            </div>
        @endif
    </div>
@endsection
