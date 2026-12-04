@extends('layouts.cliente')

@section('titulo', 'Métodos de Pago')

@section('contenido')
    <section class="cli-module-hero">
        <div class="relative" style="z-index: 2;">
            <div class="cli-hero-eyebrow">
                <i class="fa-solid fa-credit-card"></i> Cuentas de Pago
            </div>
            <h1 class="cli-hero-title">
                Métodos de <span class="cli-hero-title-accent">Pago Disponibles</span>
            </h1>
            <p class="cli-hero-sub">
                Estos son los canales habilitados en Central Box para cancelar tus pedidos de forma segura.
            </p>
        </div>

        <div class="cli-hero-stats">
            <div class="cli-hero-stat-pill">
                <span class="cli-hero-stat-label">Canales Activos</span>
                <span class="cli-hero-stat-value cli-hero-stat-value--purple">{{ $metodos->count() }}</span>
            </div>
        </div>
    </section>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($metodos as $metodo)
            @php
                $nombreUpper = strtoupper($metodo->nombre);
                if (str_contains($nombreUpper, 'EFECTIVO')) {
                    $icono = 'fa-money-bill-wave';
                    $iconBoxClass = 'cli-icon-box--mint';
                } elseif (str_contains($nombreUpper, 'NEQUI')) {
                    $icono = 'fa-mobile-screen-button';
                    $iconBoxClass = 'cli-icon-box--purple';
                } elseif (str_contains($nombreUpper, 'DAVIPLATA')) {
                    $icono = 'fa-wallet';
                    $iconBoxClass = 'cli-icon-box--amber';
                } elseif (str_contains($nombreUpper, 'TRANSFERENCIA')) {
                    $icono = 'fa-building-columns';
                    $iconBoxClass = 'cli-icon-box--indigo';
                } else {
                    $icono = 'fa-credit-card';
                    $iconBoxClass = 'cli-icon-box--purple';
                }
            @endphp

            <div class="cli-card-hover space-y-3" style="padding: 24px;">
                <div class="flex items-center justify-between">
                    <div class="cli-icon-box {{ $iconBoxClass }}" style="width: 48px; height: 48px; border-radius: 15px; font-size: 18px;">
                        <i class="fa-solid {{ $icono }}"></i>
                    </div>
                    <span class="cli-badge-mint">
                        <i class="fa-solid fa-circle-check"></i> Disponible
                    </span>
                </div>
                <h2 class="text-lg font-extrabold" style="color: var(--cli-text-dark);">{{ $metodo->nombre }}</h2>
                <p class="text-xs leading-relaxed" style="color: var(--cli-text-muted);">
                    {{ $metodo->descripcion ?: 'Canal habilitado para tus compras en Central Box.' }}
                </p>
            </div>
        @empty
            <div class="col-span-full cli-empty-state">
                <i class="fa-solid fa-credit-card text-3xl mb-2" style="color: var(--cli-watermark-light);"></i>
                <p class="text-sm font-bold" style="color: var(--cli-thead-text);">No hay métodos de pago activos en este momento.</p>
            </div>
        @endforelse
    </div>
@endsection
