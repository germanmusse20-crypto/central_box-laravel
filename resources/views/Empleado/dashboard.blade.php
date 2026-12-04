@extends('layouts.empleado')

@section('titulo', 'Centro de Operaciones - Central Box')

@section('contenido')
@php
    $esNoche = \Illuminate\Support\Str::contains(\Illuminate\Support\Str::lower($saludo ?? ''), 'noche');
    $esFemenino = strtolower((string) (Auth::user()->sexo ?? '')) === 'femenino';
    $temaEmpleado = $esFemenino ? 'emp-theme-femenino' : 'emp-theme-masculino';
    $prefijoImg = $esFemenino ? 'emp-f' : 'emp-m';
    $heroImg = $esFemenino ? 'emp-f-hero-empleada.jpg' : 'emp-m-hero-empleado.jpg';
@endphp

<style>
    /* Variables y estilos propios de la portada del dashboard */
    .emp-theme-masculino {
        --emp-hero-name: #59c9ff;
        --emp-hero-subtitle: rgba(229, 240, 255, 0.90);
        --emp-action-chevron-bg: #e8f1fe;
        --emp-action-chevron-color: #0b58ca;
        --emp-card-border: rgba(216, 230, 250, 0.95);
        --emp-card-hover-border: #7cc0ff;
    }

    .emp-theme-femenino {
        --emp-hero-name: #ffffff;
        --emp-hero-subtitle: rgba(242, 252, 248, 0.92);
        --emp-action-chevron-bg: #fdeaea;
        --emp-action-chevron-color: #d64e58;
        --emp-card-border: #f4dada;
        --emp-card-hover-border: #f3a1a8;
    }

    .emp-dashboard-root {
        position: relative;
        width: 100%;
    }

    .emp-dashboard-main {
        position: relative;
        z-index: 2;
        width: 100%;
        max-width: 1280px;
        margin: 0 auto;
        display: flex;
        flex-direction: column;
        gap: 1.35rem;
    }

    /* Hojas decorativas del tema femenino detrás del banner hero */
    .emp-fem-leaf-left {
        position: absolute;
        top: -16px;
        left: -24px;
        width: 92px;
        height: 92px;
        pointer-events: none;
        z-index: 1;
        opacity: 0.92;
    }
    .emp-fem-leaf-right {
        position: absolute;
        top: -14px;
        right: -24px;
        width: 96px;
        height: 96px;
        pointer-events: none;
        z-index: 1;
        opacity: 0.92;
    }

    /* ============================================
       1. BANNER HERO: PORTADA DEL EMPLEADO
       ============================================ */
    .emp-hero-card {
        position: relative;
        z-index: 2;
        overflow: hidden;
        border-radius: 26px;
        background: var(--emp-hero-gradient);
        box-shadow: var(--emp-hero-shadow);
        color: #ffffff;
        min-height: 158px;
        display: flex;
        align-items: center;
    }

    .emp-hero-ambient {
        position: absolute;
        inset: 0;
        background:
            radial-gradient(circle at 12% 35%, rgba(56, 189, 248, 0.14) 0%, transparent 42%),
            radial-gradient(circle at 52% 85%, rgba(30, 136, 229, 0.22) 0%, transparent 48%);
        pointer-events: none;
        z-index: 1;
    }

    .emp-theme-femenino .emp-hero-ambient {
        background:
            radial-gradient(circle at 12% 35%, rgba(167, 243, 208, 0.14) 0%, transparent 44%),
            radial-gradient(circle at 52% 85%, rgba(52, 211, 153, 0.16) 0%, transparent 48%);
    }

    .emp-hero-photo {
        display: none;
    }

    .emp-hero-wave {
        display: none;
    }

    .emp-hero-content {
        position: relative;
        z-index: 10;
        width: 100%;
        padding: 1.5rem 1.75rem;
        display: flex;
        flex-direction: column;
        gap: 1.25rem;
    }

    .emp-hero-left {
        display: flex;
        align-items: center;
        gap: 1.15rem;
        min-width: 0;
    }

    .emp-hero-time-icon {
        flex-shrink: 0;
        width: 54px;
        height: 54px;
        display: flex;
        align-items: center;
        justify-content: center;
        filter: drop-shadow(0 0 12px rgba(186, 230, 253, 0.42));
    }

    .emp-theme-femenino .emp-hero-time-icon {
        filter: drop-shadow(0 0 12px rgba(255, 240, 230, 0.45));
    }

    .emp-hero-text {
        min-width: 0;
    }

    .emp-hero-title {
        font-size: clamp(1.3rem, 1.95vw, 1.88rem);
        font-weight: 800;
        line-height: 1.16;
        letter-spacing: -0.02em;
        color: #ffffff;
        margin: 0 0 0.32rem 0;
    }

    .emp-hero-name {
        color: var(--emp-hero-name);
    }

    .emp-hero-subtitle {
        font-size: 0.9rem;
        font-weight: 400;
        line-height: 1.4;
        color: var(--emp-hero-subtitle);
        margin: 0;
        max-width: 34rem;
    }

    .emp-hero-swoosh {
        display: block;
        width: 106px;
        height: 7px;
        margin-top: 0.25rem;
    }

    .emp-hero-cta-wrap {
        flex-shrink: 0;
        display: flex;
        align-items: center;
        gap: 0.45rem;
    }

    .emp-cta-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.72rem;
        background: var(--emp-cta-bg);
        color: #ffffff;
        font-size: 0.96rem;
        font-weight: 700;
        padding: 0.62rem 1.35rem 0.62rem 0.78rem;
        border-radius: 9999px;
        border: 1px solid var(--emp-cta-border);
        box-shadow:
            0 12px 26px -5px rgba(4, 28, 74, 0.68),
            inset 0 1px 0 rgba(255, 255, 255, 0.36);
        cursor: pointer;
        transition: transform 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
    }

    .emp-theme-femenino .emp-cta-btn {
        box-shadow:
            0 12px 26px -5px rgba(135, 32, 32, 0.45),
            inset 0 1px 0 rgba(255, 255, 255, 0.42);
    }

    .emp-cta-btn:hover {
        background: var(--emp-cta-hover);
        transform: translateY(-2px);
        box-shadow:
            0 16px 30px -5px rgba(8, 56, 140, 0.72),
            inset 0 1px 0 rgba(255, 255, 255, 0.48);
    }

    .emp-theme-femenino .emp-cta-btn:hover {
        box-shadow:
            0 16px 30px -5px rgba(185, 50, 50, 0.55),
            inset 0 1px 0 rgba(255, 255, 255, 0.52);
    }

    .emp-cta-btn:active {
        transform: scale(0.97);
    }

    .emp-cta-plus {
        width: 28px;
        height: 28px;
        border-radius: 9999px;
        background: #ffffff;
        color: #0b61da;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        box-shadow: 0 2px 6px rgba(6, 40, 100, 0.28);
    }

    .emp-theme-femenino .emp-cta-plus {
        color: #ef5852;
        box-shadow: 0 2px 6px rgba(175, 48, 48, 0.25);
    }

    .emp-cta-arrow {
        transition: transform 0.2s ease;
    }

    .emp-cta-btn:hover .emp-cta-arrow {
        transform: translateX(3px);
    }

    @media (min-width: 768px) {
        .emp-hero-card {
            min-height: 164px;
        }

        .emp-theme-femenino .emp-hero-card {
            min-height: 184px;
        }

        .emp-hero-content {
            padding: 1.65rem 2.1rem;
            flex-direction: row;
            align-items: center;
            justify-content: space-between;
            gap: 1.5rem;
        }

        .emp-hero-left {
            max-width: 53%;
        }

        .emp-hero-photo {
            display: block;
            position: absolute;
            top: 0;
            right: 0;
            bottom: 0;
            width: 52%;
            z-index: 2;
            overflow: hidden;
            pointer-events: none;
        }

        .emp-hero-photo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: 35% 15%;
            display: block;
        }

        .emp-theme-femenino .emp-hero-photo img {
            object-position: 50% 34%;
        }

        .emp-hero-photo::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(90deg, rgba(6, 24, 58, 0) 48%, rgba(4, 18, 46, 0.36) 100%);
        }

        .emp-theme-femenino .emp-hero-photo::after {
            background: linear-gradient(90deg, rgba(6, 60, 48, 0) 52%, rgba(8, 52, 42, 0.22) 100%);
        }

        .emp-hero-wave {
            display: block;
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            z-index: 3;
            pointer-events: none;
        }
    }

    /* ============================================
       2. FILA DE 3 KPIS OPERATIVOS
       ============================================ */
    .emp-kpi-card {
        position: relative;
        overflow: hidden;
        border-radius: 20px;
        padding: 1.05rem 1.3rem;
        display: flex;
        align-items: center;
        gap: 1rem;
        box-shadow: 0 8px 20px -7px rgba(15, 45, 95, 0.10);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .emp-theme-femenino .emp-kpi-card {
        box-shadow: 0 8px 20px -7px rgba(155, 75, 85, 0.10);
    }

    .emp-kpi-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 26px -8px rgba(15, 45, 95, 0.15);
    }

    /* Tema Masculino KPIs */
    .emp-kpi-blue {
        background: linear-gradient(135deg, #f8fbff 0%, #edf5ff 65%, #e2efff 100%);
        border: 1px solid #cce0fa;
    }

    .emp-kpi-green {
        background: linear-gradient(135deg, #f6fdf9 0%, #eaf9f0 65%, #dcf5e6 100%);
        border: 1px solid #bce8ce;
    }

    .emp-kpi-amber {
        background: linear-gradient(135deg, #fffcf6 0%, #fef5e5 65%, #fcecd2 100%);
        border: 1px solid #f5dab0;
    }

    /* Tema Femenino KPIs (Menta, Rosa Pastel, Lavanda) */
    .emp-theme-femenino .emp-kpi-blue {
        background: linear-gradient(135deg, #f5fcf8 0%, #e7f8ef 65%, #d9f3e5 100%);
        border: 1px solid #bfe6d1;
    }

    .emp-theme-femenino .emp-kpi-green {
        background: linear-gradient(135deg, #fff8f8 0%, #fdebec 65%, #fbdce0 100%);
        border: 1px solid #f5c7ce;
    }

    .emp-theme-femenino .emp-kpi-amber {
        background: linear-gradient(135deg, #faf8ff 0%, #f1eafd 65%, #e6dbfb 100%);
        border: 1px solid #d9c5f7;
    }

    .emp-kpi-icon {
        position: relative;
        z-index: 2;
        width: 56px;
        height: 56px;
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .emp-kpi-blue .emp-kpi-icon {
        background: #dfeeff;
        border: 1px solid #c5dffc;
        color: #0e3a80;
    }

    .emp-kpi-green .emp-kpi-icon {
        background: #d7f3e3;
        border: 1px solid #b4e6c9;
        color: #0b5d37;
    }

    .emp-kpi-amber .emp-kpi-icon {
        background: #fcebd0;
        border: 1px solid #f2cf9a;
        color: #964700;
    }

    .emp-theme-femenino .emp-kpi-blue .emp-kpi-icon {
        background: #d5f1e2;
        border-color: #b5e4ca;
        color: #0b5d3f;
    }

    .emp-theme-femenino .emp-kpi-green .emp-kpi-icon {
        background: #fce0e4;
        border-color: #f4bfc7;
        color: #b93848;
    }

    .emp-theme-femenino .emp-kpi-amber .emp-kpi-icon {
        background: #ebe0fc;
        border-color: #d1b9f6;
        color: #6b3fa0;
    }

    .emp-kpi-body {
        position: relative;
        z-index: 2;
        min-width: 0;
    }

    .emp-kpi-label {
        display: block;
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        color: #1e3758;
        margin-bottom: 0.18rem;
    }

    .emp-theme-femenino .emp-kpi-label {
        color: #3e3a42;
    }

    .emp-kpi-value-row {
        display: flex;
        align-items: center;
        gap: 0.55rem;
    }

    .emp-kpi-value {
        font-size: 1.72rem;
        font-weight: 800;
        line-height: 1.08;
        letter-spacing: -0.02em;
    }

    .emp-kpi-blue .emp-kpi-value {
        color: #09254f;
    }

    .emp-kpi-green .emp-kpi-value {
        color: #064d2c;
    }

    .emp-kpi-amber .emp-kpi-value {
        color: #9a3900;
    }

    .emp-theme-femenino .emp-kpi-blue .emp-kpi-value {
        color: #0b4631;
    }

    .emp-theme-femenino .emp-kpi-green .emp-kpi-value {
        color: #2c1e24;
    }

    .emp-theme-femenino .emp-kpi-amber .emp-kpi-value {
        color: #2f2042;
    }

    .emp-kpi-amber .emp-kpi-value.emp-kpi-alert {
        color: #dc2626;
    }

    .emp-kpi-sparkline {
        position: absolute;
        right: 0;
        bottom: 0;
        width: 48%;
        height: 68%;
        pointer-events: none;
        z-index: 1;
    }

    /* ============================================
       3. CUADRÍCULA DE 4 ACCIONES RÁPIDAS
       ============================================ */
    .emp-action-card {
        background: #ffffff;
        border-radius: 22px;
        padding: 1rem;
        border: 1px solid var(--emp-card-border);
        box-shadow: 0 10px 26px -9px rgba(15, 45, 95, 0.11);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        text-align: left;
        width: 100%;
        cursor: pointer;
        transition: transform 0.22s ease, box-shadow 0.22s ease, border-color 0.22s ease;
    }

    .emp-theme-femenino .emp-action-card {
        box-shadow: 0 10px 26px -9px rgba(160, 80, 90, 0.11);
    }

    .emp-action-card:hover {
        transform: translateY(-4px);
        border-color: var(--emp-card-hover-border);
        box-shadow: 0 18px 34px -10px rgba(12, 84, 198, 0.22);
    }

    .emp-theme-femenino .emp-action-card:hover {
        box-shadow: 0 18px 34px -10px rgba(215, 88, 96, 0.20);
    }

    .emp-action-header {
        display: flex;
        align-items: center;
        gap: 0.72rem;
        margin-bottom: 0.85rem;
    }

    .emp-action-icon-box {
        width: 46px;
        height: 46px;
        border-radius: 13px;
        background: var(--emp-action-icon-bg);
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        box-shadow:
            0 6px 14px -3px rgba(12, 101, 228, 0.42),
            inset 0 1px 1px rgba(255, 255, 255, 0.45);
    }

    .emp-theme-femenino .emp-action-icon-pos {
        background: linear-gradient(145deg, #169882 0%, #096856 60%, #05473b 100%);
        box-shadow:
            0 6px 14px -3px rgba(9, 104, 86, 0.38),
            inset 0 1px 1px rgba(255, 255, 255, 0.40);
    }

    .emp-theme-femenino .emp-action-icon-cat {
        background: linear-gradient(145deg, #ff9991 0%, #ef5a54 60%, #d43f3a 100%);
        box-shadow:
            0 6px 14px -3px rgba(239, 90, 84, 0.38),
            inset 0 1px 1px rgba(255, 255, 255, 0.45);
    }

    .emp-theme-femenino .emp-action-icon-stock {
        background: linear-gradient(145deg, #b898f6 0%, #8c62de 60%, #6d43c0 100%);
        box-shadow:
            0 6px 14px -3px rgba(140, 98, 222, 0.36),
            inset 0 1px 1px rgba(255, 255, 255, 0.45);
    }

    .emp-theme-femenino .emp-action-icon-hist {
        background: linear-gradient(145deg, #ff8f85 0%, #f15854 60%, #d43c38 100%);
        box-shadow:
            0 6px 14px -3px rgba(241, 88, 84, 0.38),
            inset 0 1px 1px rgba(255, 255, 255, 0.45);
    }

    .emp-action-meta {
        flex: 1;
        min-width: 0;
    }

    .emp-action-title {
        font-size: 0.98rem;
        font-weight: 800;
        color: #091d3e;
        line-height: 1.2;
        margin: 0 0 0.15rem 0;
        transition: color 0.2s ease;
    }

    .emp-theme-femenino .emp-action-title {
        color: #1c1d24;
    }

    .emp-action-card:hover .emp-action-title {
        color: #0b5ed7;
    }

    .emp-theme-femenino .emp-action-card:hover .emp-action-title {
        color: #d64751;
    }

    .emp-action-desc {
        font-size: 0.72rem;
        color: #4b5d77;
        line-height: 1.3;
        margin: 0;
    }

    .emp-theme-femenino .emp-action-desc {
        color: #5f5961;
    }

    .emp-action-chevron {
        width: 24px;
        height: 24px;
        border-radius: 9999px;
        background: var(--emp-action-chevron-bg);
        color: var(--emp-action-chevron-color);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        transition: transform 0.2s ease, background-color 0.2s ease, color 0.2s ease;
    }

    .emp-action-card:hover .emp-action-chevron {
        transform: translateX(2px);
        background: #0b61da;
        color: #ffffff;
    }

    .emp-theme-femenino .emp-action-card:hover .emp-action-chevron {
        background: #ef5852;
        color: #ffffff;
    }

    .emp-action-media {
        width: 100%;
        aspect-ratio: 4 / 3;
        border-radius: 15px;
        overflow: hidden;
        background: #e5eefb;
        border: 1px solid rgba(215, 228, 248, 0.7);
    }

    .emp-theme-femenino .emp-action-media {
        background: #fdf0f0;
        border-color: rgba(244, 210, 214, 0.78);
    }

    .emp-action-media img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transform: scale(1.035);
        transition: transform 0.35s ease;
        display: block;
    }

    .emp-action-card:hover .emp-action-media img {
        transform: scale(1.08);
    }
</style>

<div class="emp-dashboard-root {{ $temaEmpleado }}">
    <div class="emp-dashboard-main">

        @if($esFemenino)
            {{-- Hojas botánicas decorativas en las esquinas superiores del hero --}}
            <svg class="emp-fem-leaf-left hidden md:block" viewBox="0 0 110 110" fill="none" aria-hidden="true">
                <path d="M8 6 C28 16, 46 32, 58 52" stroke="#9ab5a3" stroke-width="2" stroke-linecap="round"/>
                <path d="M18 14 C8 22, 6 34, 16 40 C26 34, 28 22, 18 14 Z" fill="#c7ddd0" stroke="#96b2a0" stroke-width="1.4"/>
                <path d="M32 24 C22 32, 20 44, 30 48 C40 42, 42 30, 32 24 Z" fill="#b7d2c2" stroke="#8aa896" stroke-width="1.4"/>
                <path d="M26 10 C38 8, 48 16, 46 26 C36 26, 26 20, 26 10 Z" fill="#f3d8d4" stroke="#d9aba5" stroke-width="1.3"/>
            </svg>

            <svg class="emp-fem-leaf-right hidden md:block" viewBox="0 0 110 110" fill="none" aria-hidden="true">
                <path d="M100 10 C82 22, 66 36, 52 54" stroke="#d5a6a2" stroke-width="2" stroke-linecap="round"/>
                <path d="M90 18 C98 28, 96 40, 84 42 C76 34, 78 24, 90 18 Z" fill="#f5dcd8" stroke="#d5a6a2" stroke-width="1.4"/>
                <path d="M74 28 C82 38, 78 50, 68 50 C60 42, 62 32, 74 28 Z" fill="#f8e5e2" stroke="#d5a6a2" stroke-width="1.4"/>
                <path d="M78 12 C66 10, 56 18, 60 28 C70 28, 78 22, 78 12 Z" fill="#cfe2d6" stroke="#97b3a1" stroke-width="1.3"/>
            </svg>
        @endif

        {{-- ============================================
             1. BANNER HERO: CENTRO DE OPERACIONES
             ============================================ --}}
        <div class="emp-hero-card">
            <div class="emp-hero-ambient"></div>

            {{-- Fotografía limpia del colaborador en la mitad derecha --}}
            <div class="emp-hero-photo">
                <img src="{{ asset('images/' . $heroImg) }}" alt="Colaborador Central Box">
            </div>

            {{-- Ola SVG curva que divide el saludo de la fotografía --}}
            <svg class="emp-hero-wave" viewBox="0 0 1000 170" preserveAspectRatio="none" aria-hidden="true">
                @if($esFemenino)
                    <defs>
                        <linearGradient id="empHeroFemFill" x1="0%" y1="0%" x2="100%" y2="25%">
                            <stop offset="0%" stop-color="#03372e"/>
                            <stop offset="68%" stop-color="#06594b"/>
                            <stop offset="100%" stop-color="#0c806a"/>
                        </linearGradient>
                        <linearGradient id="empHeroFemRibbon" x1="0%" y1="0%" x2="0%" y2="100%">
                            <stop offset="0%" stop-color="#8de2cf"/>
                            <stop offset="55%" stop-color="#5ec2ad"/>
                            <stop offset="100%" stop-color="#87decb"/>
                        </linearGradient>
                    </defs>
                    <path d="M 0 0 L 602 0 C 578 46, 560 112, 526 170 L 0 170 Z" fill="url(#empHeroFemRibbon)"/>
                    <path d="M 0 0 L 591 0 C 566 48, 548 112, 511 170 L 0 170 Z" fill="url(#empHeroFemFill)"/>
                @else
                    <defs>
                        <linearGradient id="empHeroNavyFill" x1="0%" y1="0%" x2="100%" y2="25%">
                            <stop offset="0%" stop-color="#041534"/>
                            <stop offset="68%" stop-color="#082a5f"/>
                            <stop offset="100%" stop-color="#0d4a9e"/>
                        </linearGradient>
                        <linearGradient id="empHeroCyanRibbon" x1="0%" y1="0%" x2="0%" y2="100%">
                            <stop offset="0%" stop-color="#2bb2ff"/>
                            <stop offset="55%" stop-color="#1486f5"/>
                            <stop offset="100%" stop-color="#2eb8ff"/>
                        </linearGradient>
                    </defs>
                    <path d="M 0 0 L 602 0 C 578 46, 560 112, 526 170 L 0 170 Z" fill="url(#empHeroCyanRibbon)"/>
                    <path d="M 0 0 L 591 0 C 566 48, 548 112, 511 170 L 0 170 Z" fill="url(#empHeroNavyFill)"/>
                @endif
            </svg>

            <div class="emp-hero-content">
                <div class="emp-hero-left">
                    {{-- Icono dinámico según la hora del día (luna con estrellas de noche / sol de día) --}}
                    <div class="emp-hero-time-icon" aria-hidden="true">
                        @if($esNoche)
                            <svg width="52" height="52" viewBox="0 0 64 64" fill="none">
                                <path d="M35.2 10.6C24.8 11.4 16.6 20.1 16.6 30.8C16.6 42 25.7 51 36.9 51C43.5 51 49.4 47.8 53 42.9C48.8 44.3 44.1 44.1 39.7 42C31.7 38.2 28.3 28.6 32.1 20.6C33.3 18 35.1 15.8 37.2 14.1C36.6 12.8 35.9 11.6 35.2 10.6Z" fill="{{ $esFemenino ? '#FFF7F2' : '#FFFFFF' }}"/>
                                <path d="M44 19L45.4 23.2L49.6 24.6L45.4 26L44 30.2L42.6 26L38.4 24.6L42.6 23.2L44 19Z" fill="{{ $esFemenino ? '#FFE4DC' : '#FFFFFF' }}"/>
                                <path d="M13 38.5L13.9 41.2L16.6 42.1L13.9 43L13 45.7L12.1 43L9.4 42.1L12.1 41.2L13 38.5Z" fill="{{ $esFemenino ? '#FFE4DC' : '#DDF3FF' }}"/>
                            </svg>
                        @else
                            <svg width="52" height="52" viewBox="0 0 64 64" fill="none">
                                <circle cx="32" cy="32" r="13" fill="#FFFFFF"/>
                                <path d="M32 8V14M32 50V56M8 32H14M50 32H56M15 15L19.5 19.5M44.5 44.5L49 49M49 15L44.5 19.5M19.5 44.5L15 49" stroke="{{ $esFemenino ? '#FFD7CE' : '#BCE6FF' }}" stroke-width="3.6" stroke-linecap="round"/>
                            </svg>
                        @endif
                    </div>

                    <div class="emp-hero-text">
                        <h1 class="emp-hero-title">
                            {{ $saludo }}, <span class="emp-hero-name">{{ Auth::user()->nombre }}</span>
                        </h1>

                        <p class="emp-hero-subtitle">
                            Gestiona ventas, cobros, existencias y comprobantes desde un solo lugar.
                        </p>

                        <svg class="emp-hero-swoosh" viewBox="0 0 120 8" fill="none" aria-hidden="true">
                            <defs>
                                <linearGradient id="empSwooshGrad" x1="0%" y1="0%" x2="100%" y2="0%">
                                    @if($esFemenino)
                                        <stop offset="0%" stop-color="#f79f93"/>
                                        <stop offset="60%" stop-color="#fbcac3"/>
                                        <stop offset="100%" stop-color="#fbcac3" stop-opacity="0"/>
                                    @else
                                        <stop offset="0%" stop-color="#0ea5e9"/>
                                        <stop offset="60%" stop-color="#38bdf8"/>
                                        <stop offset="100%" stop-color="#38bdf8" stop-opacity="0"/>
                                    @endif
                                </linearGradient>
                            </defs>
                            <path d="M 2 5.2 Q 46 1.2 114 3.8" stroke="url(#empSwooshGrad)" stroke-width="2.6" stroke-linecap="round"/>
                        </svg>
                    </div>
                </div>

                {{-- Botón CTA brillante: Nueva venta (abre modal POS) --}}
                <div class="emp-hero-cta-wrap">
                    @if($esFemenino)
                        <svg width="20" height="28" viewBox="0 0 20 28" fill="none" aria-hidden="true">
                            <path d="M16 6 L7 2 M15 14 L4 14 M16 22 L7 26" stroke="#FFF4F0" stroke-width="2" stroke-linecap="round" opacity="0.88"/>
                        </svg>
                    @endif
                    <button type="button" onclick="abrirModalPos()" class="emp-cta-btn">
                        <span class="emp-cta-plus" aria-hidden="true">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.2" stroke-linecap="round">
                                <path d="M12 5v14M5 12h14"/>
                            </svg>
                        </span>
                        <span>Nueva venta</span>
                        <svg class="emp-cta-arrow" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M4 12h15M13 6l6 6-6 6"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        {{-- ============================================
             2. FILA DE 3 KPIS OPERATIVOS
             ============================================ --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">

            {{-- KPI 1: Ventas del mes --}}
            <div class="emp-kpi-card emp-kpi-blue">
                <div class="emp-kpi-icon" aria-hidden="true">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 4h2l2.2 10.2a1.5 1.5 0 0 0 1.47 1.18h8.7a1.5 1.5 0 0 0 1.46-1.15L20.5 7.5H6"/>
                        <circle cx="9.5" cy="19.5" r="1.4" fill="currentColor" stroke="none"/>
                        <circle cx="17" cy="19.5" r="1.4" fill="currentColor" stroke="none"/>
                    </svg>
                </div>
                <div class="emp-kpi-body">
                    <span class="emp-kpi-label">Ventas del mes</span>
                    <div class="emp-kpi-value">
                        $ {{ number_format($ventasMes, 0, ',', '.') }}
                    </div>
                </div>
                <svg class="emp-kpi-sparkline" viewBox="0 0 160 65" preserveAspectRatio="none" aria-hidden="true">
                    <defs>
                        <linearGradient id="empSpark1" x1="0%" y1="0%" x2="100%" y2="0%">
                            @if($esFemenino)
                                <stop offset="0%" stop-color="#a7f3d0" stop-opacity="0.08"/>
                                <stop offset="55%" stop-color="#6ee7b7" stop-opacity="0.34"/>
                                <stop offset="100%" stop-color="#34d399" stop-opacity="0.58"/>
                            @else
                                <stop offset="0%" stop-color="#93c5fd" stop-opacity="0.06"/>
                                <stop offset="55%" stop-color="#60a5fa" stop-opacity="0.32"/>
                                <stop offset="100%" stop-color="#2563eb" stop-opacity="0.62"/>
                            @endif
                        </linearGradient>
                    </defs>
                    <path d="M 4 65 C 22 61, 34 49, 52 50 C 70 51, 80 35, 98 37 C 118 39, 132 18, 152 10 L 160 12 L 160 65 Z" fill="url(#empSpark1)"/>
                </svg>
            </div>

            {{-- KPI 2: Pedidos confirmados --}}
            <div class="emp-kpi-card emp-kpi-green">
                <div class="emp-kpi-icon" aria-hidden="true">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="6" y="4" width="12" height="17" rx="2.5"/>
                        <path d="M9.5 4V3a1 1 0 0 1 1-1h3a1 1 0 0 1 1 1v1"/>
                        <path d="M9 11l1.5 1.5L13 10"/>
                        <path d="M9 15.5l1.5 1.5L13 14.5"/>
                        <path d="M14.5 11.5h2M14.5 16h2"/>
                    </svg>
                </div>
                <div class="emp-kpi-body">
                    <span class="emp-kpi-label">Pedidos confirmados</span>
                    <div class="emp-kpi-value">
                        {{ $pedidosConfirmados }}
                    </div>
                </div>
                <svg class="emp-kpi-sparkline" viewBox="0 0 160 65" preserveAspectRatio="none" aria-hidden="true">
                    <defs>
                        <linearGradient id="empSpark2" x1="0%" y1="0%" x2="100%" y2="0%">
                            @if($esFemenino)
                                <stop offset="0%" stop-color="#fecdd3" stop-opacity="0.08"/>
                                <stop offset="55%" stop-color="#fda4af" stop-opacity="0.34"/>
                                <stop offset="100%" stop-color="#fb7185" stop-opacity="0.56"/>
                            @else
                                <stop offset="0%" stop-color="#86efac" stop-opacity="0.06"/>
                                <stop offset="55%" stop-color="#4ade80" stop-opacity="0.30"/>
                                <stop offset="100%" stop-color="#16a34a" stop-opacity="0.54"/>
                            @endif
                        </linearGradient>
                    </defs>
                    <path d="M 6 65 C 24 58, 36 53, 55 51 C 74 49, 86 35, 106 39 C 122 42, 136 16, 154 11 L 160 12 L 160 65 Z" fill="url(#empSpark2)"/>
                </svg>
            </div>

            {{-- KPI 3: Productos sin stock --}}
            <div class="emp-kpi-card emp-kpi-amber">
                <div class="emp-kpi-icon" aria-hidden="true">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="8.2" y="3.5" width="7.6" height="7.6" rx="1.2"/>
                        <path d="M11 3.5v2.4h2V3.5"/>
                        <rect x="3.5" y="12.5" width="7.8" height="7.8" rx="1.2"/>
                        <path d="M6.4 12.5v2.4h2v-2.4"/>
                        <rect x="12.7" y="12.5" width="7.8" height="7.8" rx="1.2"/>
                        <path d="M15.6 12.5v2.4h2v-2.4"/>
                    </svg>
                </div>
                <div class="emp-kpi-body">
                    <span class="emp-kpi-label">Productos sin stock</span>
                    <div class="emp-kpi-value-row">
                        <span class="emp-kpi-value {{ $productosSinStock > 0 ? 'emp-kpi-alert' : '' }}">
                            {{ $productosSinStock }}
                        </span>
                        @if($productosSinStock > 0)
                            <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-red-100 text-red-600">Revisar</span>
                        @endif
                    </div>
                </div>
                <svg class="emp-kpi-sparkline" viewBox="0 0 160 65" preserveAspectRatio="none" aria-hidden="true">
                    <defs>
                        <linearGradient id="empSpark3" x1="0%" y1="0%" x2="100%" y2="0%">
                            @if($esFemenino)
                                <stop offset="0%" stop-color="#ddd6fe" stop-opacity="0.08"/>
                                <stop offset="55%" stop-color="#c4b5fd" stop-opacity="0.34"/>
                                <stop offset="100%" stop-color="#a78bfa" stop-opacity="0.56"/>
                            @else
                                <stop offset="0%" stop-color="#fde68a" stop-opacity="0.08"/>
                                <stop offset="55%" stop-color="#fbbf24" stop-opacity="0.32"/>
                                <stop offset="100%" stop-color="#d97706" stop-opacity="0.54"/>
                            @endif
                        </linearGradient>
                    </defs>
                    <path d="M 6 65 C 24 61, 36 52, 54 54 C 72 56, 86 38, 104 41 C 122 44, 136 18, 154 11 L 160 12 L 160 65 Z" fill="url(#empSpark3)"/>
                </svg>
            </div>

        </div>

        {{-- ============================================
             3. CUADRÍCULA DE 4 ACCIONES RÁPIDAS
             ============================================ --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">

            {{-- Acción 1: Crear venta --}}
            <button type="button" onclick="abrirModalPos()" class="emp-action-card">
                <div class="emp-action-header">
                    <div class="emp-action-icon-box emp-action-icon-pos" aria-hidden="true">
                        <svg width="23" height="23" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 4h2l2.2 10.2a1.5 1.5 0 0 0 1.47 1.18h8.7a1.5 1.5 0 0 0 1.46-1.15L20.5 7.5H6"/>
                            <circle cx="9.5" cy="19.5" r="1.4" fill="currentColor" stroke="none"/>
                            <circle cx="17" cy="19.5" r="1.4" fill="currentColor" stroke="none"/>
                        </svg>
                    </div>
                    <div class="emp-action-meta">
                        <h3 class="emp-action-title">Crear venta</h3>
                        <p class="emp-action-desc">Selecciona productos y cliente.</p>
                    </div>
                    <span class="emp-action-chevron" aria-hidden="true">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M9 6l6 6-6 6"/>
                        </svg>
                    </span>
                </div>
                <div class="emp-action-media">
                    <img src="{{ asset("images/{$prefijoImg}-crear-venta.jpg") }}" alt="Crear venta">
                </div>
            </button>

            {{-- Acción 2: Consultar catálogo --}}
            <button type="button" onclick="abrirModalCatalogo()" class="emp-action-card">
                <div class="emp-action-header">
                    <div class="emp-action-icon-box emp-action-icon-cat" aria-hidden="true">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="4" y="4" width="6.5" height="6.5" rx="1.5"/>
                            <rect x="13.5" y="4" width="6.5" height="6.5" rx="1.5"/>
                            <rect x="4" y="13.5" width="6.5" height="6.5" rx="1.5"/>
                            <rect x="13.5" y="13.5" width="6.5" height="6.5" rx="1.5"/>
                        </svg>
                    </div>
                    <div class="emp-action-meta">
                        <h3 class="emp-action-title">Consultar catálogo</h3>
                        <p class="emp-action-desc">Encuentra productos disponibles.</p>
                    </div>
                    <span class="emp-action-chevron" aria-hidden="true">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M9 6l6 6-6 6"/>
                        </svg>
                    </span>
                </div>
                <div class="emp-action-media">
                    <img src="{{ asset("images/{$prefijoImg}-consultar-catalogo.jpg") }}" alt="Consultar catálogo">
                </div>
            </button>

            {{-- Acción 3: Controlar stock --}}
            <button type="button" onclick="abrirModalStock()" class="emp-action-card">
                <div class="emp-action-header">
                    <div class="emp-action-icon-box emp-action-icon-stock" aria-hidden="true">
                        <svg width="23" height="23" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.95" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 3l4.2 2.3v4.6L12 12.2 7.8 9.9V5.3L12 3z"/>
                            <path d="M7.8 5.3L12 7.6l4.2-2.3M12 7.6v4.6"/>
                            <path d="M7.5 12l4.2 2.3v4.6L7.5 21.2 3.3 18.9v-4.6L7.5 12z"/>
                            <path d="M16.5 12l4.2 2.3v4.6l-4.2 2.3-4.2-2.3v-4.6L16.5 12z"/>
                        </svg>
                    </div>
                    <div class="emp-action-meta">
                        <h3 class="emp-action-title">Controlar stock</h3>
                        <p class="emp-action-desc">Detecta faltantes y reposición.</p>
                    </div>
                    <span class="emp-action-chevron" aria-hidden="true">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M9 6l6 6-6 6"/>
                        </svg>
                    </span>
                </div>
                <div class="emp-action-media">
                    <img src="{{ asset("images/{$prefijoImg}-controlar-stock.jpg") }}" alt="Controlar stock">
                </div>
            </button>

            {{-- Acción 4: Ver historial --}}
            <button type="button" onclick="abrirModalHistorial()" class="emp-action-card">
                <div class="emp-action-header">
                    <div class="emp-action-icon-box emp-action-icon-hist" aria-hidden="true">
                        <svg width="23" height="23" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3.5 12a8.5 8.5 0 1 0 2.5-6"/>
                            <path d="M3.5 4.5v3.8h3.8"/>
                            <path d="M12 7.8v4.5l3 1.8"/>
                        </svg>
                    </div>
                    <div class="emp-action-meta">
                        <h3 class="emp-action-title">Ver historial</h3>
                        <p class="emp-action-desc">Busca ventas y estados.</p>
                    </div>
                    <span class="emp-action-chevron" aria-hidden="true">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M9 6l6 6-6 6"/>
                        </svg>
                    </span>
                </div>
                <div class="emp-action-media">
                    <img src="{{ asset("images/{$prefijoImg}-ver-historial.jpg") }}" alt="Ver historial">
                </div>
            </button>

        </div>

    </div>
</div>

@include('partials.modal-pos-venta')
@include('partials.modal-catalogo-disponible')
@include('partials.modal-controlar-stock')
@include('partials.modal-ver-historial')
@endsection