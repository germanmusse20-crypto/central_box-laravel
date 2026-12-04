@extends('layouts.cliente')

@section('titulo', 'Mi Resumen')

@section('contenido')
@php
    $esFemenino = strtolower((string) (Auth::user()->sexo ?? '')) === 'femenino';
    $heroImg = $esFemenino ? 'cli-hero-cart.jpg' : 'cli-m-hero-cart.jpg';
    $emptyImg = $esFemenino ? 'cli-empty-boxes.jpg' : 'cli-m-empty-boxes.jpg';
    $promoImg = $esFemenino ? 'cli-promo-bag.jpg' : 'cli-m-promo-bag.jpg';
@endphp
<style>
    .cli-dashboard-wrap {
        width: 100%;
        display: flex;
        flex-direction: column;
        gap: 1.15rem;
    }

    /* 1. BANNER DE BIENVENIDA */
    .cli-hero {
        position: relative;
        overflow: hidden;
        border-radius: 22px;
        background: var(--cli-hero-bg);
        border: 1px solid var(--cli-hero-border);
        box-shadow: var(--cli-hero-shadow);
        padding: 1.65rem 1.85rem;
        min-height: 148px;
        display: flex;
        align-items: center;
    }
    .cli-hero-content {
        position: relative;
        z-index: 5;
        max-width: 100%;
    }
    @media (min-width: 768px) {
        .cli-hero {
            padding: 1.75rem 2.15rem;
            min-height: 156px;
        }
        .cli-hero-content {
            max-width: 58%;
        }
    }
    .cli-hero-title {
        font-size: clamp(1.5rem, 2.35vw, 2.08rem);
        font-weight: 900;
        line-height: 1.13;
        letter-spacing: -0.025em;
        color: var(--cli-text-dark);
        margin: 0;
    }
    .cli-hero-name {
        color: var(--cli-accent);
    }
    .cli-hero-sub {
        font-size: 0.88rem;
        color: var(--cli-text-muted);
        line-height: 1.48;
        margin: 0.55rem 0 0 0;
        max-width: 34rem;
    }
    .cli-hero-art {
        display: none;
    }
    @media (min-width: 768px) {
        .cli-hero-art {
            display: block;
            position: absolute;
            top: 0;
            right: 0;
            bottom: 0;
            width: 47%;
            z-index: 2;
            pointer-events: none;
            overflow: hidden;
        }
        .cli-hero-art img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: right center;
            display: block;
            -webkit-mask-image: linear-gradient(90deg, transparent 0%, rgba(0, 0, 0, 0.92) 20%, #000 100%);
            mask-image: linear-gradient(90deg, transparent 0%, rgba(0, 0, 0, 0.92) 20%, #000 100%);
        }
    }

    /* 2. KPIS DEL CLIENTE */
    .cli-kpi-card {
        position: relative;
        overflow: hidden;
        border-radius: 18px;
        padding: 1.05rem 1.35rem;
        display: flex;
        align-items: center;
        gap: 1rem;
        box-shadow: 0 8px 20px -10px rgba(30, 27, 75, 0.10);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .cli-kpi-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 24px -10px rgba(91, 33, 182, 0.16);
    }
    .cli-kpi-purple {
        background: var(--cli-kpi-primary-bg);
        border: 1px solid var(--cli-kpi-primary-border);
    }
    .cli-kpi-mint {
        background: linear-gradient(135deg, #effdf6 0%, #d2fae6 100%);
        border: 1px solid #b5eed2;
    }
    .cli-kpi-icon-purple {
        width: 52px;
        height: 52px;
        border-radius: 15px;
        background: var(--cli-accent-gradient);
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        box-shadow: 0 8px 16px -4px var(--cli-shadow-accent), inset 0 1px 1px rgba(255, 255, 255, 0.45);
    }
    .cli-kpi-icon-mint {
        width: 52px;
        height: 52px;
        border-radius: 15px;
        background: linear-gradient(145deg, #22c55e 0%, #059669 65%, #047857 100%);
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        box-shadow: 0 8px 16px -4px rgba(5, 150, 105, 0.36), inset 0 1px 1px rgba(255, 255, 255, 0.45);
    }
    .cli-kpi-watermark {
        position: absolute;
        right: 1.15rem;
        bottom: 0.45rem;
        pointer-events: none;
        opacity: 0.52;
    }

    /* 3. BARRAS DE ACCIÓN RÁPIDA */
    .cli-strip-btn {
        border-radius: 16px;
        padding: 0.9rem 1.35rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .cli-strip-btn:hover {
        transform: translateY(-2px);
    }
    .cli-strip-purple {
        background: linear-gradient(90deg, #ffffff 0%, var(--cli-surface-tint) 100%);
        border: 1px solid var(--cli-border-strong);
        box-shadow: 0 8px 18px -10px rgba(30, 27, 75, 0.12);
    }
    .cli-strip-purple:hover {
        box-shadow: 0 12px 24px -10px var(--cli-shadow-accent);
    }
    .cli-strip-blue {
        background: linear-gradient(90deg, #ffffff 0%, #e1edff 100%);
        border: 1px solid #cbe0fc;
        box-shadow: 0 8px 18px -10px rgba(37, 99, 235, 0.14);
    }
    .cli-strip-blue:hover {
        box-shadow: 0 12px 24px -10px rgba(37, 99, 235, 0.24);
    }

    /* 4. PEDIDOS RECIENTES + TARJETA PROMOCIONES */
    .cli-bottom-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 1.25rem;
        align-items: stretch;
    }
    @media (min-width: 1024px) {
        .cli-bottom-grid {
            grid-template-columns: 1.85fr 1fr;
        }
    }
    .cli-orders-card {
        background: #ffffff;
        border-radius: 22px;
        border: 1px solid var(--cli-border);
        box-shadow: 0 10px 26px -12px rgba(24, 21, 58, 0.10);
        display: flex;
        flex-direction: column;
        overflow: hidden;
    }
    .cli-outline-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        padding: 0.45rem 0.95rem;
        border-radius: 9999px;
        border: 1px solid var(--cli-border-strong);
        background: var(--cli-surface-soft);
        color: var(--cli-accent-deep);
        font-size: 0.75rem;
        font-weight: 700;
        transition: background-color 0.2s ease, color 0.2s ease, border-color 0.2s ease;
    }
    .cli-outline-pill:hover {
        background: var(--cli-accent);
        border-color: var(--cli-accent);
        color: #ffffff;
    }
    .cli-orders-thead {
        background: var(--cli-thead-bg);
        color: var(--cli-thead-text);
    }
    .cli-cta-purple {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        background: var(--cli-accent-gradient);
        color: #ffffff;
        font-size: 0.84rem;
        font-weight: 700;
        padding: 0.65rem 1.45rem;
        border-radius: 9999px;
        box-shadow: 0 10px 22px -6px var(--cli-shadow-accent);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .cli-cta-purple:hover {
        transform: translateY(-2px);
        box-shadow: 0 14px 26px -6px var(--cli-shadow-accent);
        color: #ffffff;
    }

    .cli-promo-card {
        position: relative;
        overflow: hidden;
        border-radius: 22px;
        background: var(--cli-promo-bg);
        color: #ffffff;
        padding: 1.5rem;
        min-height: 250px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        box-shadow: 0 14px 30px -10px rgba(15, 23, 42, 0.38);
    }
    .cli-promo-bag-bg {
        position: absolute;
        top: 0;
        right: -6px;
        bottom: 0;
        width: 58%;
        pointer-events: none;
        z-index: 1;
    }
    .cli-promo-bag-bg img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: 60% 52%;
        display: block;
        -webkit-mask-image: linear-gradient(90deg, transparent 0%, rgba(0, 0, 0, 0.88) 28%, #000 50%);
        mask-image: linear-gradient(90deg, transparent 0%, rgba(0, 0, 0, 0.88) 28%, #000 50%);
    }
    .cli-promo-content {
        position: relative;
        z-index: 5;
        max-width: 60%;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        gap: 0.9rem;
    }
    .cli-promo-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        width: fit-content;
        background: #ffffff;
        color: var(--cli-accent-deep);
        font-size: 0.78rem;
        font-weight: 800;
        padding: 0.55rem 1.05rem;
        border-radius: 9999px;
        box-shadow: 0 8px 18px -6px rgba(20, 10, 50, 0.45);
        transition: transform 0.2s ease, background-color 0.2s ease;
    }
    .cli-promo-btn:hover {
        transform: translateY(-2px);
        background: var(--cli-btn-white-hover);
    }
</style>

<div class="cli-dashboard-wrap">

    {{-- 1. BANNER DE BIENVENIDA --}}
    <div class="cli-hero">
        <div class="cli-hero-art" aria-hidden="true">
            <img src="{{ asset('images/' . $heroImg) }}" alt="Compras en Central Box">
        </div>

        <div class="cli-hero-content">
            <h1 class="cli-hero-title">
                {{ $saludo }},<br>
                <span class="cli-hero-name">{{ Auth::user()->nombre }}</span> 👋
            </h1>
            <p class="cli-hero-sub">
                Desde aquí puedes revisar tus pedidos, verificar tus comprobantes, mantenerte al día con tus entregas y descubrir promociones increíbles.
            </p>
        </div>
    </div>

    {{-- 2. FILA DE 2 KPIS PRINCIPALES --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        {{-- KPI 1: Compras realizadas --}}
        <div class="cli-kpi-card cli-kpi-purple">
            <div class="cli-kpi-icon-purple" aria-hidden="true">
                <svg width="25" height="25" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 3l7.5 4.2v9.6L12 21l-7.5-4.2V7.2L12 3z"/>
                    <path d="M4.5 7.2L12 11.4l7.5-4.2"/>
                    <path d="M12 11.4V21"/>
                </svg>
            </div>
            <div class="relative z-10">
                <span class="block text-xs font-semibold text-gray-600">Compras realizadas</span>
                <h3 class="text-2xl font-black text-gray-900 mt-0.5">
                    {{ $misCompras->count() }} {{ $misCompras->count() === 1 ? 'pedido' : 'pedidos' }}
                </h3>
            </div>
            <svg class="cli-kpi-watermark" width="52" height="52" viewBox="0 0 48 48" fill="none" aria-hidden="true">
                <path d="M10 15L8 39C7.8 41.2 9.5 43 11.7 43H36.3C38.5 43 40.2 41.2 40 39L38 15H10Z" style="fill: var(--cli-watermark-light);"/>
                <path d="M17 15V11C17 7.1 20.1 4 24 4C27.9 4 31 7.1 31 11V15" stroke-width="3" stroke-linecap="round" style="stroke: var(--cli-watermark-dark);"/>
            </svg>
        </div>

        {{-- KPI 2: Total comprado --}}
        <div class="cli-kpi-card cli-kpi-mint">
            <div class="cli-kpi-icon-mint" aria-hidden="true">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="6" width="18" height="13" rx="2.5"/>
                    <path d="M16 12.5h5"/>
                    <circle cx="17.5" cy="12.5" r="0.8" fill="currentColor" stroke="none"/>
                    <path d="M6 6V4.8A1.8 1.8 0 0 1 7.8 3H18"/>
                </svg>
            </div>
            <div class="relative z-10">
                <span class="block text-xs font-semibold text-gray-600">Total comprado</span>
                <h3 class="text-2xl font-black mt-0.5" style="color: #059669;">
                    $ {{ number_format($totalGastado ?? 0, 0, ',', '.') }}
                </h3>
            </div>
            <svg class="cli-kpi-watermark" width="52" height="46" viewBox="0 0 52 46" fill="none" aria-hidden="true">
                <rect x="6" y="24" width="10" height="18" rx="3" fill="#86efac"/>
                <rect x="21" y="15" width="10" height="27" rx="3" fill="#6ee7b7"/>
                <rect x="36" y="6" width="10" height="36" rx="3" fill="#6ee7b7"/>
            </svg>
        </div>
    </div>

    {{-- 3. FILA DE 2 ACCESOS RÁPIDOS --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <a href="{{ route('cliente.catalogo.index') }}" class="cli-strip-btn cli-strip-purple">
            <div class="flex items-center gap-3">
                <span class="text-lg" style="color: var(--cli-accent);">
                    <i class="fa-solid fa-cart-shopping"></i>
                </span>
                <span class="text-sm font-extrabold text-gray-900">Seguir comprando</span>
            </div>
            <span class="text-sm font-bold" style="color: var(--cli-accent-strong);">
                <i class="fa-solid fa-chevron-right"></i>
            </span>
        </a>

        <a href="{{ route('cliente.compras.index') }}" class="cli-strip-btn cli-strip-blue">
            <div class="flex items-center gap-3">
                <span class="text-lg" style="color: #0284c7;">
                    <i class="fa-solid fa-cube"></i>
                </span>
                <span class="text-sm font-extrabold text-gray-900">Ver mis pedidos</span>
            </div>
            <span class="text-sm font-bold" style="color: #0369a1;">
                <i class="fa-solid fa-chevron-right"></i>
            </span>
        </a>
    </div>

    {{-- 4. PEDIDOS RECIENTES (IZQUIERDA) + PROMOCIONES DESTACADAS (DERECHA) --}}
    <div class="cli-bottom-grid">

        {{-- Tabla de Pedidos Recientes --}}
        <div class="cli-orders-card">
            <div class="p-5 flex flex-wrap items-center justify-between gap-3">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center text-base flex-shrink-0" style="background: var(--cli-surface-tint); color: var(--cli-accent);">
                        <i class="fa-solid fa-cube"></i>
                    </div>
                    <div>
                        <h3 class="text-base font-black text-gray-900 leading-tight">Mis Pedidos Recientes</h3>
                        <p class="text-xs text-gray-500 mt-0.5">Historial y estado de tus compras en Central Box</p>
                    </div>
                </div>

                <a href="{{ route('cliente.compras.index') }}" class="cli-outline-pill">
                    <span>Ver todos los pedidos</span>
                    <i class="fa-solid fa-chevron-right text-[10px]"></i>
                </a>
            </div>

            <div class="px-5 pb-5 flex-1 flex flex-col">
                <div class="overflow-x-auto rounded-xl border border-gray-100 flex-1">
                    <table class="w-full text-left text-xs text-gray-600">
                        <thead class="cli-orders-thead font-bold">
                            <tr>
                                <th class="py-3 px-4">Factura</th>
                                <th class="py-3 px-4">Fecha</th>
                                <th class="py-3 px-4">Tipo</th>
                                <th class="py-3 px-4">Ítems</th>
                                <th class="py-3 px-4">Total</th>
                                <th class="py-3 px-4 text-center">Estado</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($misCompras as $vta)
                                @php
                                    $esPagado = in_array(strtolower((string) $vta->estado), ['pagado', 'completada']);
                                @endphp
                                <tr class="hover:bg-gray-50/50 transition">
                                    <td class="py-3.5 px-4 font-black text-gray-900">#{{ $vta->id_venta }}</td>
                                    <td class="py-3.5 px-4 text-gray-500">{{ $vta->fecha }}</td>
                                    <td class="py-3.5 px-4 capitalize font-medium">{{ $vta->tipo_venta }}</td>
                                    <td class="py-3.5 px-4 font-bold text-gray-700">{{ $vta->detalles_count ?? 0 }}</td>
                                    <td class="py-3.5 px-4 font-black text-gray-900">$ {{ number_format($vta->total, 0, ',', '.') }}</td>
                                    <td class="py-3.5 px-4 text-center">
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase {{ $esPagado ? 'bg-emerald-50 text-emerald-600 border border-emerald-200' : 'bg-amber-50 text-amber-600 border border-amber-200' }}">
                                            {{ $vta->estado }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-8 px-4 text-center">
                                        <img src="{{ asset('images/' . $emptyImg) }}" alt="Sin compras aún" class="mx-auto mb-3" style="width: 112px; height: auto;">
                                        <p class="text-xs font-medium text-gray-600 mb-4">
                                            Aún no has realizado ninguna compra en Central Box.
                                        </p>
                                        <a href="{{ route('cliente.catalogo.index') }}" class="cli-cta-purple">
                                            <i class="fa-solid fa-cart-shopping"></i>
                                            <span>Explorar productos</span>
                                        </a>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Tarjeta Destacada: Descubre nuestras Promociones --}}
        <div class="cli-promo-card">
            <div class="cli-promo-bag-bg" aria-hidden="true">
                <img src="{{ asset('images/' . $promoImg) }}" alt="Promociones Central Box">
            </div>

            <div class="cli-promo-content">
                <div>
                    <div class="flex items-center gap-2 mb-1">
                        <span class="w-7 h-7 rounded-full flex items-center justify-center text-xs font-black flex-shrink-0" style="width: 28px; height: 28px; min-width: 28px; flex-shrink: 0; background: rgba(255, 255, 255, 0.22); color: #ffffff;">
                            %
                        </span>
                        <span class="text-base font-extrabold leading-tight">Descubre nuestras</span>
                    </div>
                    <h3 class="text-2xl font-black leading-tight" style="color: #fbbf24;">
                        Promociones
                    </h3>
                    <p class="text-xs mt-2.5 leading-relaxed" style="color: var(--cli-promo-sub);">
                        Aprovecha descuentos especiales en productos seleccionados.
                    </p>
                </div>

                <a href="{{ route('cliente.promociones.index') }}" class="cli-promo-btn">
                    <span>Ver promociones</span>
                    <i class="fa-solid fa-chevron-right text-[10px]"></i>
                </a>
            </div>
        </div>

    </div>

</div>
@endsection