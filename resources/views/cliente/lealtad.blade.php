@extends('layouts.cliente')

@section('titulo', 'Puntos de Lealtad')

@section('contenido')
    <section class="cli-module-hero">
        <div class="relative" style="z-index: 2;">
            <div class="cli-hero-eyebrow">
                <i class="fa-solid fa-star"></i> Programa de Fidelidad
            </div>
            <h1 class="cli-hero-title">
                Mis <span class="cli-hero-title-accent">Puntos de Lealtad</span>
            </h1>
            <p class="cli-hero-sub">
                Ganas <strong>1 punto por cada $ 1.000</strong> en compras completadas en Central Box.
            </p>
        </div>

        <div class="cli-hero-stats">
            <div class="cli-hero-stat-pill">
                <span class="cli-hero-stat-label">Nivel Actual</span>
                <span class="cli-hero-stat-value cli-hero-stat-value--purple">{{ $nivel }}</span>
            </div>
        </div>
    </section>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="cli-kpi-box cli-kpi-box--purple">
            <div>
                <span class="text-xs font-bold uppercase" style="color: var(--cli-thead-text);">Puntos Acumulados</span>
                <h3 class="text-3xl font-black mt-1" style="color: var(--cli-accent-strong);">{{ $puntosTotales }} pts</h3>
                <p class="text-xs mt-0.5" style="color: var(--cli-text-muted);">Acumulado histórico</p>
            </div>
            <div class="cli-icon-box cli-icon-box--purple" style="width: 50px; height: 50px; border-radius: 15px; font-size: 20px;">
                <i class="fa-solid fa-star"></i>
            </div>
        </div>

        <div class="cli-kpi-box cli-kpi-box--mint">
            <div>
                <span class="text-xs font-bold uppercase" style="color:#065f46;">Nivel Actual</span>
                <h3 class="text-2xl font-black mt-1" style="color:#047857;">{{ $nivel }}</h3>
                <p class="text-xs mt-0.5" style="color:#047857;">
                    {{ $siguienteMeta ? 'Te faltan ' . max(0, $siguienteMeta - $puntosTotales) . ' pts para subir' : '¡Nivel máximo alcanzado!' }}
                </p>
            </div>
            <div class="cli-icon-box cli-icon-box--mint" style="width: 50px; height: 50px; border-radius: 15px; font-size: 20px;">
                <i class="fa-solid fa-award"></i>
            </div>
        </div>

        <div class="cli-kpi-box cli-kpi-box--indigo">
            <div>
                <span class="text-xs font-bold uppercase" style="color:#3730a3;">Compras Válidas</span>
                <h3 class="text-2xl font-black mt-1" style="color:#15133c;">{{ $comprasValidas->count() }}</h3>
                <p class="text-xs mt-0.5" style="color:#4f4b75;">Total: $ {{ number_format($totalInvertido, 0, ',', '.') }}</p>
            </div>
            <div class="cli-icon-box cli-icon-box--indigo" style="width: 50px; height: 50px; border-radius: 15px; font-size: 20px;">
                <i class="fa-solid fa-bag-shopping"></i>
            </div>
        </div>
    </div>

    <div class="cli-table-wrap">
        <div class="cli-card-header">
            <div class="flex items-center gap-3">
                <span class="cli-icon-box cli-icon-box--soft-purple">
                    <i class="fa-solid fa-coins"></i>
                </span>
                <div>
                    <h3 class="text-base font-extrabold" style="color: var(--cli-text-dark);">Detalle de Puntos por Compra</h3>
                    <p class="text-xs" style="color: var(--cli-text-muted);">Historial de puntos acreditados por factura pagada</p>
                </div>
            </div>
            <span class="cli-badge-purple">1 pt / $ 1.000</span>
        </div>

        <div class="overflow-x-auto">
            <table class="cli-table">
                <thead>
                    <tr>
                        <th>Factura</th>
                        <th>Fecha</th>
                        <th>Valor Compra</th>
                        <th class="text-right">Puntos Ganados</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($comprasValidas as $vta)
                        <tr>
                            <td class="font-extrabold" style="color: var(--cli-text-dark);">#{{ $vta->id_venta }}</td>
                            <td style="color: var(--cli-text-muted);">{{ $vta->fecha }}</td>
                            <td class="font-bold" style="color: var(--cli-text-dark);">$ {{ number_format($vta->total, 0, ',', '.') }}</td>
                            <td class="text-right">
                                <span class="cli-badge-mint">+{{ (int) floor($vta->total / 1000) }} pts</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center" style="padding: 40px 24px; color:#6b6796;">
                                Realiza tu primera compra para empezar a sumar puntos en Central Box.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
