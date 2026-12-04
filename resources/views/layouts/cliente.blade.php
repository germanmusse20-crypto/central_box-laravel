@php
    $esFemenino = strtolower((string) (Auth::user()->sexo ?? '')) === 'femenino';
    $temaCliente = $esFemenino ? 'cli-theme-femenino' : 'cli-theme-masculino';
    $promoImgModal = $esFemenino ? 'cli-promo-bag.jpg' : 'cli-m-promo-bag.jpg';
    $hoyPromo = now()->toDateString();
    $promocionesNotif = \App\Models\Promocion::with(['producto.categoria'])
        ->where('estado', 'aprobada')
        ->where('activa', true)
        ->whereDate('fecha_inicio', '<=', $hoyPromo)
        ->whereDate('fecha_fin', '>=', $hoyPromo)
        ->whereHas('producto', function ($consulta): void {
            $consulta->where('activo', true)->where('stock', '>', 0);
        })
        ->orderBy('fecha_fin')
        ->get();
    $metodosPagoCliente = \App\Models\MetodoPago::whereIn('estado', ['activo', 'active'])
        ->orderBy('nombre')
        ->get();
    $avisosRecogidaCliente = \App\Models\Venta::with(['detalles.producto', 'empleadoAviso'])
        ->where('id_cliente', Auth::id())
        ->where('estado', '!=', 'cancelado')
        ->where('listo_recoger', true)
        ->whereNull('entregado_en')
        ->where('aviso_leido_cliente', false)
        ->orderByDesc('aviso_recogida_en')
        ->get();
    $avisosCancelacionCliente = \App\Models\Venta::with(['empleadoCancelacion'])
        ->where('id_cliente', Auth::id())
        ->where('estado', 'cancelado')
        ->where('cancelacion_leida_cliente', false)
        ->orderByDesc('cancelado_en')
        ->get();
    $pedidosListosCount = \App\Models\Venta::where('id_cliente', Auth::id())
        ->where('estado', '!=', 'cancelado')
        ->where('listo_recoger', true)
        ->whereNull('entregado_en')
        ->count();
@endphp
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titulo', 'Mi Cuenta') - Central Box</title>

    <!-- Fuentes e Iconos -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root,
        body.cli-theme.cli-theme-femenino {
            --cb-primary: #7c3aed;
            --cb-primary-light: #a855f7;
            --cb-navy: #17153b;
            --cb-bg: #f6f5fc;

            --cli-body-bg: linear-gradient(180deg, #f8f7fd 0%, #f1effb 100%);
            --cli-sidebar-bg: linear-gradient(180deg, #16143a 0%, #1d1649 56%, #26195a 100%);
            --cli-sidebar-border: rgba(167, 139, 250, 0.14);
            --cli-sidebar-divider: rgba(167, 139, 250, 0.16);
            --cli-sidebar-wave-1: rgba(124, 58, 237, 0.28);
            --cli-sidebar-wave-2: rgba(147, 51, 234, 0.36);
            --cli-sidebar-section: #9c94c8;
            --cli-sidebar-icon: #a59fd1;
            --cli-sidebar-hover-bg: rgba(168, 85, 247, 0.14);
            --cli-sidebar-hover-icon: #d8b4fe;
            --cli-sidebar-user-bg: rgba(124, 58, 237, 0.16);
            --cli-sidebar-user-border: rgba(167, 139, 250, 0.22);
            --cli-sidebar-avatar-bg: rgba(168, 85, 247, 0.28);
            --cli-sidebar-avatar-color: #e9d5ff;
            --cli-sidebar-avatar-border: rgba(192, 132, 252, 0.45);
            --cli-sidebar-role-color: #c4b5fd;

            --cli-accent: #7c3aed;
            --cli-accent-strong: #6d28d9;
            --cli-accent-deep: #4c1d95;
            --cli-accent-gradient: linear-gradient(135deg, #9333ea 0%, #7c3aed 55%, #6d28d9 100%);
            --cli-nav-active-bg: linear-gradient(90deg, #9333ea 0%, #7c3aed 100%);
            --cli-nav-active-shadow: 0 8px 18px -6px rgba(124, 58, 237, 0.65), inset 0 1px 0 rgba(255, 255, 255, 0.25);

            --cli-hero-bg: linear-gradient(122deg, #fcfaff 0%, #efe6ff 46%, #d9c3ff 78%, #9d63f5 100%);
            --cli-hero-border: #e6daff;
            --cli-hero-shadow: 0 12px 28px -14px rgba(109, 40, 217, 0.16);
            --cli-eyebrow-bg: rgba(124, 58, 237, 0.11);
            --cli-eyebrow-border: rgba(124, 58, 237, 0.18);

            --cli-surface-soft: #faf8ff;
            --cli-surface-tint: #f3ecff;
            --cli-thead-bg: #f2edfe;
            --cli-thead-text: #2c2758;
            --cli-border: #ece7fb;
            --cli-border-divider: #f1ecfc;
            --cli-border-strong: #dcd3fb;
            --cli-border-hover: #c8b5fa;
            --cli-text-dark: #15133c;
            --cli-text-muted: #5b5684;
            --cli-btn-white-hover: #faf5ff;

            --cli-kpi-primary-bg: linear-gradient(112deg, #faf7ff 0%, #f1eaff 70%, #e9ddff 100%);
            --cli-kpi-primary-border: #e4d5ff;
            --cli-promo-bg: linear-gradient(135deg, #7e22ce 0%, #5b21b6 55%, #43188f 100%);
            --cli-promo-sub: #e9d5ff;
            --cli-watermark-light: #c4b5fd;
            --cli-watermark-dark: #a78bfa;
            --cli-focus-ring: rgba(139, 92, 246, 0.16);
            --cli-shadow-accent: rgba(109, 40, 217, 0.45);
        }

        body.cli-theme.cli-theme-masculino {
            --cb-primary: #2563eb;
            --cb-primary-light: #38bdf8;
            --cb-navy: #0a1938;
            --cb-bg: #f2f6fc;

            --cli-body-bg: linear-gradient(180deg, #f4f8ff 0%, #eaf1fc 100%);
            --cli-sidebar-bg: linear-gradient(180deg, #07142e 0%, #0d224c 56%, #12316b 100%);
            --cli-sidebar-border: rgba(96, 165, 250, 0.16);
            --cli-sidebar-divider: rgba(96, 165, 250, 0.18);
            --cli-sidebar-wave-1: rgba(37, 99, 235, 0.28);
            --cli-sidebar-wave-2: rgba(56, 189, 248, 0.26);
            --cli-sidebar-section: #7ea3d4;
            --cli-sidebar-icon: #7eb3f5;
            --cli-sidebar-hover-bg: rgba(56, 189, 248, 0.13);
            --cli-sidebar-hover-icon: #93c5fd;
            --cli-sidebar-user-bg: rgba(37, 99, 235, 0.18);
            --cli-sidebar-user-border: rgba(96, 165, 250, 0.26);
            --cli-sidebar-avatar-bg: rgba(59, 130, 246, 0.28);
            --cli-sidebar-avatar-color: #dbeafe;
            --cli-sidebar-avatar-border: rgba(147, 197, 253, 0.45);
            --cli-sidebar-role-color: #93c5fd;

            --cli-accent: #2563eb;
            --cli-accent-strong: #1d4ed8;
            --cli-accent-deep: #1e3a8a;
            --cli-accent-gradient: linear-gradient(135deg, #3b82f6 0%, #2563eb 55%, #1d4ed8 100%);
            --cli-nav-active-bg: linear-gradient(90deg, #2563eb 0%, #1d4ed8 100%);
            --cli-nav-active-shadow: 0 8px 18px -6px rgba(37, 99, 235, 0.65), inset 0 1px 0 rgba(255, 255, 255, 0.25);

            --cli-hero-bg: linear-gradient(122deg, #f6faff 0%, #eaf3ff 54%, #dfecff 100%);
            --cli-hero-border: #d4e4ff;
            --cli-hero-shadow: 0 12px 28px -14px rgba(37, 99, 235, 0.18);
            --cli-eyebrow-bg: rgba(37, 99, 235, 0.11);
            --cli-eyebrow-border: rgba(37, 99, 235, 0.20);

            --cli-surface-soft: #f5f9ff;
            --cli-surface-tint: #eaf2ff;
            --cli-thead-bg: #e8f1fe;
            --cli-thead-text: #162b56;
            --cli-border: #e1ebfc;
            --cli-border-divider: #e9f0fc;
            --cli-border-strong: #c8dcfa;
            --cli-border-hover: #93c5fd;
            --cli-text-dark: #0f1f40;
            --cli-text-muted: #4b5d82;
            --cli-btn-white-hover: #eff6ff;

            --cli-kpi-primary-bg: linear-gradient(112deg, #f6f9ff 0%, #e7f0ff 70%, #dbeafe 100%);
            --cli-kpi-primary-border: #cddffd;
            --cli-promo-bg: #1348bd;
            --cli-promo-sub: #dbeafe;
            --cli-watermark-light: #93c5fd;
            --cli-watermark-dark: #60a5fa;
            --cli-focus-ring: rgba(59, 130, 246, 0.18);
            --cli-shadow-accent: rgba(37, 99, 235, 0.45);
        }
        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--cb-bg);
            background: var(--cli-body-bg);
            overflow-x: clip;
        }
        .sidebar {
            position: sticky;
            top: 0;
            height: 100vh;
            align-self: flex-start;
            background: var(--cli-sidebar-bg);
            overflow-y: auto;
            overflow-x: hidden;
            border-right: 1px solid var(--cli-sidebar-border);
            box-shadow: 6px 0 26px -12px rgba(23, 21, 59, 0.45);
        }
        .cli-sidebar-waves {
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            width: 100%;
            height: 118px;
            display: block;
            pointer-events: none;
            z-index: 0;
            overflow: hidden;
            line-height: 0;
        }
        .cli-sidebar-inner {
            position: relative;
            z-index: 2;
        }
        .nav-active {
            background: var(--cli-nav-active-bg) !important;
            color: #ffffff !important;
            font-weight: 700;
            box-shadow: var(--cli-nav-active-shadow);
        }
        .nav-active i {
            color: #ffffff !important;
        }
        .nav-link {
            color: #cbd5e1;
        }
        .nav-link i {
            color: var(--cli-sidebar-icon);
        }
        .nav-link:hover {
            background: var(--cli-sidebar-hover-bg);
            color: #ffffff;
        }
        .nav-link:hover i {
            color: var(--cli-sidebar-hover-icon);
        }
        .sidebar-brand-title { font-size: 21px; line-height: 1.2; }
        .sidebar-section-title { font-size: 11px; color: var(--cli-sidebar-section); }
        .sidebar nav a { font-size: 14.5px; }
        .sidebar nav a i { font-size: 15px; }

        /* Topbar blanco limpio estilo dashboard cliente */
        .cli-topbar {
            background: #ffffff;
            border-bottom: 1px solid var(--cli-border);
            height: 62px;
            position: sticky;
            top: 0;
            z-index: 30;
            padding: 0 32px;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 16px;
        }
        .cli-icon-btn {
            position: relative;
            width: 38px;
            height: 38px;
            border-radius: 9999px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: var(--cli-thead-text);
            transition: background-color 0.2s ease, color 0.2s ease;
        }
        .cli-icon-btn:hover {
            background: var(--cli-surface-tint);
            color: var(--cli-accent-strong);
        }
        .cli-bell-dot {
            position: absolute;
            top: 7px;
            right: 8px;
            width: 8px;
            height: 8px;
            border-radius: 9999px;
            background: #ef4444;
            border: 1.5px solid #ffffff;
        }
        .cli-cart-count {
            position: absolute;
            top: 3px;
            right: 2px;
            min-width: 17px;
            height: 17px;
            padding: 0 4px;
            border-radius: 9999px;
            background: var(--cli-accent);
            color: #ffffff;
            font-size: 10px;
            font-weight: 800;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 1.5px solid #ffffff;
        }
        .cli-dropdown-link {
            color: #374151;
            transition: background-color 0.15s ease, color 0.15s ease;
        }
        .cli-dropdown-link:hover {
            background: var(--cli-surface-soft);
            color: var(--cli-accent-strong);
        }
        .cli-dropdown-logout {
            color: #dc2626;
            transition: background-color 0.15s ease;
        }
        .cli-dropdown-logout:hover {
            background: #fef2f2;
        }
        /* === Sistema de diseño unificado Portal Cliente (Femenino Violeta / Masculino Azul) === */
        .cli-module-hero {
            position: relative;
            overflow: hidden;
            border-radius: 20px;
            background: var(--cli-hero-bg);
            border: 1px solid var(--cli-hero-border);
            padding: 24px 28px;
            box-shadow: var(--cli-hero-shadow);
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
        }
        .cli-module-hero::before {
            content: '';
            position: absolute;
            right: -60px;
            top: -55px;
            width: 240px;
            height: 240px;
            border-radius: 9999px;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.24) 0%, rgba(255, 255, 255, 0) 70%);
            pointer-events: none;
        }
        .cli-hero-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 5px 12px;
            border-radius: 9999px;
            background: var(--cli-eyebrow-bg);
            border: 1px solid var(--cli-eyebrow-border);
            color: var(--cli-accent-strong);
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            margin-bottom: 8px;
        }
        .cli-hero-title {
            font-size: 24px;
            line-height: 1.18;
            font-weight: 800;
            color: var(--cli-text-dark);
            letter-spacing: -0.02em;
        }
        .cli-hero-title-accent {
            color: var(--cli-accent);
        }
        .cli-hero-sub {
            font-size: 13px;
            line-height: 1.5;
            color: var(--cli-text-muted);
            margin-top: 5px;
            max-width: 640px;
        }
        .cli-hero-stats {
            position: relative;
            z-index: 2;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 12px;
        }
        .cli-hero-stat-pill {
            background: rgba(255, 255, 255, 0.90);
            backdrop-filter: blur(8px);
            border: 1px solid rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            padding: 10px 16px;
            min-width: 116px;
            text-align: center;
            box-shadow: 0 8px 18px -10px rgba(36, 20, 82, 0.25);
        }
        .cli-hero-stat-label {
            display: block;
            font-size: 10px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: var(--cli-text-muted);
        }
        .cli-hero-stat-value {
            display: block;
            font-size: 18px;
            font-weight: 900;
            color: var(--cli-text-dark);
            margin-top: 1px;
        }
        .cli-hero-stat-value--mint { color: #059669; }
        .cli-hero-stat-value--purple { color: var(--cli-accent-strong); }

        .cli-card {
            background: #ffffff;
            border: 1px solid var(--cli-border);
            border-radius: 20px;
            box-shadow: 0 10px 26px -14px rgba(24, 21, 58, 0.11);
        }
        .cli-card-hover {
            background: #ffffff;
            border: 1px solid var(--cli-border);
            border-radius: 20px;
            box-shadow: 0 10px 26px -14px rgba(24, 21, 58, 0.11);
            transition: transform 0.18s ease, box-shadow 0.18s ease, border-color 0.18s ease;
        }
        .cli-card-hover:hover {
            transform: translateY(-3px);
            border-color: var(--cli-border-hover);
            box-shadow: 0 16px 32px -14px var(--cli-shadow-accent);
        }
        .cli-card-header {
            padding: 18px 24px;
            border-bottom: 1px solid var(--cli-border-divider);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }
        .cli-icon-box {
            width: 42px;
            height: 42px;
            border-radius: 13px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            flex-shrink: 0;
        }
        .cli-icon-box--purple {
            background: var(--cli-accent-gradient);
            color: #ffffff;
            box-shadow: 0 8px 18px -6px var(--cli-shadow-accent);
        }
        .cli-icon-box--soft-purple {
            background: var(--cli-surface-tint);
            color: var(--cli-accent);
            border: 1px solid var(--cli-kpi-primary-border);
        }
        .cli-icon-box--mint {
            background: linear-gradient(135deg, #22c55e 0%, #059669 100%);
            color: #ffffff;
            box-shadow: 0 8px 18px -6px rgba(5, 150, 105, 0.42);
        }
        .cli-icon-box--soft-mint {
            background: #ecfdf5;
            color: #059669;
            border: 1px solid #bbf7d0;
        }
        .cli-icon-box--amber {
            background: linear-gradient(135deg, #fbbf24 0%, #d97706 100%);
            color: #ffffff;
            box-shadow: 0 8px 18px -6px rgba(217, 119, 6, 0.40);
        }
        .cli-icon-box--indigo {
            background: linear-gradient(135deg, #6366f1 0%, #4338ca 100%);
            color: #ffffff;
            box-shadow: 0 8px 18px -6px rgba(67, 56, 202, 0.42);
        }

        .cli-kpi-box {
            border-radius: 18px;
            padding: 20px 22px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            transition: transform 0.16s ease, box-shadow 0.16s ease;
        }
        .cli-kpi-box:hover {
            transform: translateY(-2px);
        }
        .cli-kpi-box--purple {
            background: var(--cli-kpi-primary-bg);
            border: 1px solid var(--cli-kpi-primary-border);
            box-shadow: 0 10px 24px -14px var(--cli-shadow-accent);
        }
        .cli-kpi-box--mint {
            background: linear-gradient(112deg, #f3fef9 0%, #dffbef 70%, #ccf7e4 100%);
            border: 1px solid #bcefd8;
            box-shadow: 0 10px 24px -14px rgba(5, 150, 105, 0.22);
        }
        .cli-kpi-box--indigo {
            background: linear-gradient(112deg, #f5f7ff 0%, #e7ecff 70%, #dae3ff 100%);
            border: 1px solid #cfdaff;
            box-shadow: 0 10px 24px -14px rgba(67, 56, 202, 0.22);
        }

        .cli-btn-primary {
            position: relative;
            z-index: 2;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 11px 22px;
            border-radius: 9999px;
            background: var(--cli-accent-gradient);
            color: #ffffff;
            font-size: 13px;
            font-weight: 700;
            box-shadow: 0 8px 20px -6px var(--cli-shadow-accent);
            transition: transform 0.15s ease, box-shadow 0.15s ease;
            cursor: pointer;
            border: none;
        }
        .cli-btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 12px 24px -6px var(--cli-shadow-accent);
        }
        .cli-btn-white {
            position: relative;
            z-index: 2;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px 20px;
            border-radius: 9999px;
            background: #ffffff;
            color: var(--cli-accent-deep);
            font-size: 13px;
            font-weight: 800;
            box-shadow: 0 8px 20px -8px rgba(17, 12, 46, 0.35);
            transition: transform 0.15s ease, background-color 0.15s ease;
            cursor: pointer;
        }
        .cli-btn-white:hover {
            transform: translateY(-1px);
            background: var(--cli-btn-white-hover);
        }
        .cli-btn-outline {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 8px 16px;
            border-radius: 9999px;
            background: var(--cli-surface-tint);
            border: 1px solid var(--cli-border-strong);
            color: var(--cli-accent-deep);
            font-size: 12px;
            font-weight: 700;
            transition: all 0.15s ease;
            cursor: pointer;
        }
        .cli-btn-outline:hover {
            background: var(--cli-accent-gradient);
            border-color: var(--cli-accent-strong);
            color: #ffffff;
            box-shadow: 0 6px 14px -6px var(--cli-shadow-accent);
        }

        .cli-table-wrap {
            background: #ffffff;
            border: 1px solid var(--cli-border);
            border-radius: 20px;
            box-shadow: 0 10px 26px -14px rgba(24, 21, 58, 0.11);
            overflow: hidden;
        }
        .cli-table {
            width: 100%;
            text-align: left;
            font-size: 13px;
            color: var(--cli-text-muted);
            border-collapse: collapse;
        }
        .cli-table thead {
            background: var(--cli-thead-bg);
            color: var(--cli-thead-text);
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        .cli-table thead th {
            padding: 13px 20px;
        }
        .cli-table tbody tr {
            border-top: 1px solid var(--cli-border-divider);
            transition: background-color 0.14s ease;
        }
        .cli-table tbody tr:hover {
            background: var(--cli-surface-soft);
        }
        .cli-table tbody td {
            padding: 15px 20px;
        }

        .cli-badge-purple {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 11px;
            border-radius: 9999px;
            background: var(--cli-surface-tint);
            color: var(--cli-accent-strong);
            border: 1px solid var(--cli-border-strong);
            font-size: 11px;
            font-weight: 800;
        }
        .cli-badge-royal {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 5px 12px;
            border-radius: 9999px;
            background: var(--cli-accent-gradient);
            color: #ffffff;
            font-size: 11px;
            font-weight: 800;
            box-shadow: 0 4px 12px -4px var(--cli-shadow-accent);
        }
        .cli-badge-mint {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 11px;
            border-radius: 9999px;
            background: #ecfdf5;
            color: #047857;
            border: 1px solid #a7f3d0;
            font-size: 11px;
            font-weight: 800;
        }
        .cli-badge-amber {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 11px;
            border-radius: 9999px;
            background: #fffbeb;
            color: #b45309;
            border: 1px solid #fde68a;
            font-size: 11px;
            font-weight: 800;
        }

        .cli-input {
            width: 100%;
            border-radius: 13px;
            border: 1px solid var(--cli-border-strong);
            background: var(--cli-surface-soft);
            padding: 11px 15px;
            font-size: 13.5px;
            color: var(--cli-text-dark);
            transition: border-color 0.15s ease, box-shadow 0.15s ease, background-color 0.15s ease;
        }
        .cli-input:focus {
            outline: none;
            background: #ffffff;
            border-color: var(--cli-accent);
            box-shadow: 0 0 0 3px var(--cli-focus-ring);
        }
        .cli-label {
            display: block;
            font-size: 11px;
            font-weight: 800;
            color: var(--cli-thead-text);
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 7px;
        }
        .cli-empty-state {
            background: #ffffff;
            border: 1px dashed var(--cli-border-hover);
            border-radius: 20px;
            padding: 46px 24px;
            text-align: center;
            color: var(--cli-text-muted);
        }
        .cli-promo-banner-strip {
            position: relative;
            overflow: hidden;
            border-radius: 20px;
            background: var(--cli-promo-bg);
            color: #ffffff;
            padding: 20px 26px;
            box-shadow: 0 14px 30px -14px rgba(15, 23, 42, 0.45);
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }

        /* === Overrides exclusivos del Catálogo para Cliente (no afecta a Empleado) === */
        body.cli-theme .emp-cat-kpi-primary {
            background: var(--cli-kpi-primary-bg) !important;
            border-color: var(--cli-kpi-primary-border) !important;
        }
        body.cli-theme .emp-cat-kpi-stock {
            background: linear-gradient(112deg, #f3fef9 0%, #dffbef 70%, #ccf7e4 100%) !important;
            border-color: #bcefd8 !important;
        }
        body.cli-theme .emp-cat-kpi-cats {
            background: linear-gradient(112deg, #f5f7ff 0%, #e7ecff 70%, #dae3ff 100%) !important;
            border-color: #cfdaff !important;
        }
        body.cli-theme .emp-cat-kpi-icon-blue {
            background: var(--cli-accent-gradient) !important;
            color: #ffffff !important;
            box-shadow: 0 8px 18px -6px var(--cli-shadow-accent);
        }
        body.cli-theme .emp-cat-kpi-value-blue {
            color: var(--cli-accent-strong) !important;
        }
        body.cli-theme .emp-cat-surface {
            background: #ffffff !important;
            border-color: var(--cli-border) !important;
            border-radius: 20px !important;
            box-shadow: 0 10px 26px -14px rgba(24, 21, 58, 0.11) !important;
        }
        body.cli-theme .emp-cat-surface input:focus,
        body.cli-theme .emp-cat-surface select:focus {
            border-color: var(--cli-accent) !important;
            box-shadow: 0 0 0 3px var(--cli-focus-ring);
        }
        body.cli-theme .cat-pill {
            border-color: var(--cli-border-strong);
            background: var(--cli-surface-soft);
            color: var(--cli-thead-text);
        }
        body.cli-theme .cat-pill:hover {
            border-color: var(--cli-accent);
            color: var(--cli-accent-strong);
            background: var(--cli-surface-tint);
        }
        body.cli-theme .cat-pill-active {
            background: var(--cli-accent-gradient) !important;
            border-color: var(--cli-accent-strong) !important;
            color: #ffffff !important;
            box-shadow: 0 8px 18px -6px var(--cli-shadow-accent);
        }
        body.cli-theme .emp-cat-card {
            border-color: var(--cli-border) !important;
            border-radius: 20px !important;
            box-shadow: 0 10px 26px -14px rgba(24, 21, 58, 0.10) !important;
        }
        body.cli-theme .emp-cat-card:hover {
            border-color: var(--cli-border-hover) !important;
            box-shadow: 0 18px 34px -14px var(--cli-shadow-accent) !important;
            transform: translateY(-2px);
        }
        body.cli-theme .emp-cat-tag {
            background: var(--cli-surface-tint) !important;
            color: var(--cli-accent-strong) !important;
            border: 1px solid var(--cli-kpi-primary-border);
        }
        body.cli-theme .emp-cat-price {
            color: var(--cli-accent-strong) !important;
        }
        body.cli-theme .catalogo-badge-promo {
            background: var(--cli-accent-gradient) !important;
            color: #fde047 !important;
            box-shadow: 0 6px 14px -4px var(--cli-shadow-accent);
        }
        body.cli-theme .catalogo-badge-ok {
            background: #ecfdf5 !important;
            color: #047857 !important;
            border: 1px solid #a7f3d0;
        }
        body.cli-theme .catalogo-badge-low {
            background: #fffbeb !important;
            color: #b45309 !important;
            border: 1px solid #fde68a;
        }
        body.cli-theme .emp-cat-reset {
            color: var(--cli-accent) !important;
        }
        body.cli-theme .emp-cat-reset:hover {
            color: var(--cli-accent-strong) !important;
        }

        @media print {
            .sidebar, .cli-topbar, .cli-no-print {
                display: none !important;
            }
            body, .cli-main {
                background: #ffffff !important;
            }
            main {
                padding: 0 !important;
            }
        }
    </style>
</head>
<body class="flex antialiased text-gray-800 cli-theme {{ $temaCliente }}"
      x-data="clienteLayoutState()"
      @keydown.escape.window="modalPromociones = false; modalCarrito = false"
      @cb-abrir-carrito.window="cargarCarrito(); modalCarrito = true"
      @cb-agregar-carrito.window="agregarItemCarrito($event.detail.producto, $event.detail.cantidad)">

    <!-- 1. BARRA LATERAL EXCLUSIVA PARA EL CLIENTE -->
    <aside class="sidebar w-64 flex-shrink-0 flex flex-col justify-between py-6 px-4 text-gray-300 sticky top-0 h-screen overflow-y-auto overflow-x-hidden">
        {{-- Olas decorativas inferiores del sidebar --}}
        <svg class="cli-sidebar-waves" viewBox="0 0 260 120" preserveAspectRatio="none" aria-hidden="true">
            <path d="M 0 44 C 55 24, 110 78, 178 48 C 218 30, 245 55, 260 44 L 260 120 L 0 120 Z" style="fill: var(--cli-sidebar-wave-1);"/>
            <path d="M 0 68 C 72 48, 130 98, 202 72 C 232 60, 248 76, 260 68 L 260 120 L 0 120 Z" style="fill: var(--cli-sidebar-wave-2);"/>
        </svg>

        <div class="cli-sidebar-inner">
            <!-- Branding -->
            <div class="flex items-center gap-3 px-2 pb-6" style="border-bottom: 1px solid var(--cli-sidebar-divider);">
                <img src="{{ asset('images/Icono.png') }}" alt="Logo Central Box" class="w-10 h-10 object-contain flex-shrink-0">
                <div>
                    <h1 class="sidebar-brand-title text-white font-black">Central <span style="color: var(--cb-primary-light);">Box</span></h1>
                </div>
            </div>

            <!-- Navegación del Cliente -->
            <nav class="mt-6 space-y-1.5">
                <div class="sidebar-section-title px-3 pb-1.5 font-black tracking-wider uppercase">Principal</div>

                <a href="{{ route('cliente.dashboard') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('cliente.dashboard') ? 'nav-active' : 'nav-link' }}">
                    <i class="fa-solid fa-house w-5"></i> <span>Mi Resumen</span>
                </a>

                <div class="sidebar-section-title px-3 pt-4 pb-1.5 font-black tracking-wider uppercase">Compras</div>

                <a href="{{ route('cliente.compras.index') }}"
                   class="flex items-center justify-between gap-2 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('cliente.compras.*') ? 'nav-active' : 'nav-link' }}">
                    <span class="flex items-center gap-3">
                        <i class="fa-solid fa-bag-shopping w-5"></i> <span>Mis compras</span>
                    </span>
                    @if($pedidosListosCount > 0)
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold text-white"
                              style="background: #10b981;">
                            {{ $pedidosListosCount }} {{ $pedidosListosCount === 1 ? 'listo' : 'listos' }}
                        </span>
                    @endif
                </a>

                <a href="{{ route('cliente.catalogo.index') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('cliente.catalogo.*') ? 'nav-active' : 'nav-link' }}">
                    <i class="fa-solid fa-table-cells w-5"></i> <span>Catálogo</span>
                </a>

                <a href="{{ route('cliente.promociones.index') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('cliente.promociones.*') ? 'nav-active' : 'nav-link' }}">
                    <i class="fa-solid fa-tag w-5"></i> <span>Promociones</span>
                </a>

                <a href="{{ route('cliente.lealtad.index') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('cliente.lealtad.*') ? 'nav-active' : 'nav-link' }}">
                    <i class="fa-solid fa-star w-5"></i> <span>Puntos de lealtad</span>
                </a>

                <div class="sidebar-section-title px-3 pt-4 pb-1.5 font-black tracking-wider uppercase">Cuentas de pago</div>

                <a href="{{ route('cliente.metodos-pago.index') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('cliente.metodos-pago.*') ? 'nav-active' : 'nav-link' }}">
                    <i class="fa-solid fa-credit-card w-5"></i> <span>Métodos de pago</span>
                </a>

                <div class="sidebar-section-title px-3 pt-4 pb-1.5 font-black tracking-wider uppercase">Mi Cuenta</div>

                <a href="{{ route('cliente.perfil.index') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('cliente.perfil.*') ? 'nav-active' : 'nav-link' }}">
                    <i class="fa-solid fa-user-gear w-5"></i> <span>Mi perfil</span>
                </a>
            </nav>
        </div>

        <!-- Usuario & Cerrar Sesión -->
        <div class="cli-sidebar-inner pt-4" style="border-top: 1px solid var(--cli-sidebar-divider);">
            <div class="flex items-center gap-3 px-3 py-2.5 rounded-xl mb-2" style="background: var(--cli-sidebar-user-bg); border: 1px solid var(--cli-sidebar-user-border);">
                <div class="w-9 h-9 rounded-full font-black flex items-center justify-center text-sm flex-shrink-0" style="background: var(--cli-sidebar-avatar-bg); color: var(--cli-sidebar-avatar-color); border: 1px solid var(--cli-sidebar-avatar-border);">
                    {{ strtoupper(substr(Auth::user()->nombre ?? 'C', 0, 1)) }}
                </div>
                <div class="truncate">
                    <p class="font-bold text-white truncate" style="font-size: 13.5px;">{{ Auth::user()->nombre }}</p>
                    <p class="font-semibold" style="font-size: 11.5px; color: var(--cli-sidebar-role-color);">Cliente</p>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}" class="m-0">
                @csrf
                <button type="submit" class="w-full flex items-center gap-2 px-3 py-2 font-semibold text-gray-300 hover:text-white rounded-xl transition cursor-pointer" style="font-size: 13.5px;" onmouseover="this.style.background='rgba(239,68,68,0.16)'" onmouseout="this.style.background='transparent'">
                    <i class="fa-solid fa-arrow-right-from-bracket"></i> Cerrar Sesión
                </button>
            </form>
        </div>
    </aside>

    <!-- 2. ÁREA DE CONTENIDO PRINCIPAL -->
    <div class="flex-1 flex flex-col min-w-0 min-h-screen">

        <!-- Barra Superior Blanca (Notificaciones + Carrito + Perfil) -->
        <header class="cli-topbar">
            <div class="flex items-center gap-3">
                <button type="button"
                        @click="modalPromociones = true"
                        class="cli-icon-btn cursor-pointer"
                        title="Promociones disponibles"
                        aria-label="Ver promociones disponibles">
                    <i class="fa-regular fa-bell text-base"></i>
                    @if($promocionesNotif->isNotEmpty())
                        <span class="cli-bell-dot"></span>
                    @endif
                </button>

                <button type="button"
                        @click="cargarCarrito(); modalCarrito = true"
                        class="cli-icon-btn cursor-pointer"
                        title="Ver mi carrito de compras"
                        aria-label="Ver mi carrito de compras">
                    <i class="fa-solid fa-cart-shopping text-base"></i>
                    <span class="cli-cart-count" x-text="cantidadTotalCarrito()">0</span>
                </button>

                <div class="h-6 w-px bg-gray-200 mx-1"></div>

                <div class="relative" x-data="{ openPerfil: false }">
                    <button type="button" @click="openPerfil = !openPerfil" @click.away="openPerfil = false"
                            class="flex items-center gap-2 rounded-full hover:bg-gray-50 transition cursor-pointer" style="padding: 4px 8px 4px 4px;">
                        <span class="w-8 h-8 rounded-full font-black text-xs text-white flex items-center justify-center shadow-sm" style="background: var(--cli-accent-gradient);">
                            {{ strtoupper(substr(Auth::user()->nombre ?? 'C', 0, 1)) }}
                        </span>
                        <span class="hidden sm:inline text-sm font-bold text-gray-800">{{ Auth::user()->nombre }}</span>
                        <i class="fa-solid fa-chevron-down text-[11px] text-gray-500"></i>
                    </button>

                    <div x-show="openPerfil" x-transition
                         class="absolute right-0 mt-2 w-48 bg-white rounded-2xl border border-gray-100 shadow-lg py-2 z-50"
                         style="display: none;">
                        <a href="{{ route('cliente.perfil.index') }}" class="cli-dropdown-link flex items-center gap-2 px-4 py-2 text-xs font-semibold">
                            <i class="fa-solid fa-user-gear w-4"></i> Mi perfil
                        </a>
                        <a href="{{ route('cliente.compras.index') }}" class="cli-dropdown-link flex items-center gap-2 px-4 py-2 text-xs font-semibold">
                            <i class="fa-solid fa-bag-shopping w-4"></i> Mis compras
                        </a>
                        <div class="border-t border-gray-100 my-1"></div>
                        <form method="POST" action="{{ route('logout') }}" class="m-0">
                            @csrf
                            <button type="submit" class="cli-dropdown-logout w-full flex items-center gap-2 px-4 py-2 text-xs font-semibold cursor-pointer">
                                <i class="fa-solid fa-arrow-right-from-bracket w-4"></i> Cerrar Sesión
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <!-- Cuerpo Dinámico -->
        <main class="flex-1 space-y-5 w-full" style="padding: 18px 28px 28px 28px;">
            @if($avisosRecogidaCliente->isNotEmpty())
                <div class="cli-no-print space-y-3">
                    @foreach($avisosRecogidaCliente as $avisoRecogida)
                        <div class="rounded-2xl p-4 shadow-sm flex flex-wrap items-center justify-between gap-4"
                             style="background: linear-gradient(135deg, #ecfdf5 0%, #f0f9ff 100%); border: 1.5px solid #6ee7b7;">
                            <div class="flex items-start gap-3 min-w-0">
                                <div class="cli-icon-box cli-icon-box--mint">
                                    <i class="fa-solid fa-store"></i>
                                </div>
                                <div class="min-w-0">
                                    <div class="flex items-center gap-2 flex-wrap">
                                        <span class="cli-badge-mint">
                                            <i class="fa-solid fa-bell"></i> Aviso de tienda
                                        </span>
                                        <span class="text-xs font-bold" style="color: #047857;">
                                            Pedido #{{ $avisoRecogida->id_venta }}
                                        </span>
                                    </div>
                                    <p class="text-sm font-extrabold mt-1" style="color: #064e3b;">
                                        ¡Tu compra #{{ $avisoRecogida->id_venta }} ya está disponible para recoger en tienda!
                                    </p>
                                    <p class="text-xs mt-0.5" style="color: #065f46;">
                                        Aviso enviado por <strong>{{ $avisoRecogida->empleadoAviso->nombre ?? 'un empleado de Central Box' }}</strong>
                                        @if($avisoRecogida->aviso_recogida_en)
                                            · {{ $avisoRecogida->aviso_recogida_en }}
                                        @endif
                                    </p>
                                </div>
                            </div>

                            <div class="flex items-center gap-2 flex-shrink-0">
                                <a href="{{ route('cliente.compras.show', $avisoRecogida->id_venta) }}"
                                   class="cli-btn-outline">
                                    <i class="fa-solid fa-file-invoice"></i> Ver pedido
                                </a>

                                <form method="POST" action="{{ route('cliente.compras.aviso-leido', $avisoRecogida->id_venta) }}" class="m-0">
                                    @csrf
                                    <button type="submit"
                                            class="cli-btn-primary"
                                            style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); box-shadow: 0 8px 18px -6px rgba(5, 150, 105, 0.45);">
                                        <i class="fa-solid fa-check"></i> Entendido
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

            @if($avisosCancelacionCliente->isNotEmpty())
                <div class="cli-no-print space-y-3">
                    @foreach($avisosCancelacionCliente as $avisoCancel)
                        <div class="rounded-2xl p-4 shadow-sm flex flex-wrap items-center justify-between gap-4"
                             style="background: linear-gradient(135deg, #fff1f2 0%, #fef2f2 100%); border: 1.5px solid #fecaca;">
                            <div class="flex items-start gap-3 min-w-0">
                                <div class="cli-icon-box"
                                     style="background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); color: #ffffff; box-shadow: 0 8px 18px -6px rgba(220, 38, 38, 0.42);">
                                    <i class="fa-solid fa-ban"></i>
                                </div>
                                <div class="min-w-0">
                                    <div class="flex items-center gap-2 flex-wrap">
                                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-extrabold uppercase"
                                              style="background: #fee2e2; color: #b91c1c; border: 1px solid #fecaca;">
                                            <i class="fa-solid fa-triangle-exclamation"></i> Pedido cancelado
                                        </span>
                                        <span class="text-xs font-bold" style="color: #991b1b;">
                                            Pedido #{{ $avisoCancel->id_venta }}
                                        </span>
                                    </div>
                                    <p class="text-sm font-extrabold mt-1" style="color: #7f1d1d;">
                                        Tu compra #{{ $avisoCancel->id_venta }} fue cancelada
                                    </p>
                                    @if($avisoCancel->motivo_cancelacion)
                                        <p class="text-xs mt-1" style="color: #991b1b;">
                                            <strong>Motivo:</strong> {{ $avisoCancel->motivo_cancelacion }}
                                        </p>
                                    @endif
                                    <p class="text-[11px] mt-0.5" style="color: #b91c1c;">
                                        Informado por <strong>{{ $avisoCancel->empleadoCancelacion->nombre ?? 'un empleado de Central Box' }}</strong>
                                        @if($avisoCancel->cancelado_en)
                                            · {{ $avisoCancel->cancelado_en }}
                                        @endif
                                    </p>
                                </div>
                            </div>

                            <div class="flex items-center gap-2 flex-shrink-0">
                                <a href="{{ route('cliente.compras.show', $avisoCancel->id_venta) }}"
                                   class="cli-btn-outline">
                                    <i class="fa-solid fa-file-invoice"></i> Ver pedido
                                </a>

                                <form method="POST" action="{{ route('cliente.compras.cancelacion-leida', $avisoCancel->id_venta) }}" class="m-0">
                                    @csrf
                                    <button type="submit"
                                            class="cli-btn-primary"
                                            style="background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); box-shadow: 0 8px 18px -6px rgba(220, 38, 38, 0.45);">
                                        <i class="fa-solid fa-check"></i> Entendido
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

            @if(session('success'))
                <div class="p-4 rounded-2xl shadow-sm flex items-center gap-3" style="background: var(--cli-surface-tint); border-left: 4px solid var(--cli-accent); color: var(--cli-accent-deep); border-top: 1px solid var(--cli-border-strong); border-right: 1px solid var(--cli-border-strong); border-bottom: 1px solid var(--cli-border-strong);">
                    <i class="fa-solid fa-circle-check text-lg" style="color: var(--cli-accent);"></i>
                    <span class="text-sm font-medium">{{ session('success') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div class="p-4 bg-red-50 border-l-4 border-red-500 text-red-800 rounded-xl shadow-sm flex items-center gap-3">
                    <i class="fa-solid fa-triangle-exclamation text-red-600 text-lg"></i>
                    <span class="text-sm font-medium">{{ session('error') }}</span>
                </div>
            @endif

            @yield('contenido')
        </main>

    </div>

    <!-- MODAL DE PROMOCIONES DISPONIBLES -->
    <div x-show="modalPromociones"
         x-transition.opacity
         @click.self="modalPromociones = false"
         class="cli-no-print fixed inset-0 z-50 flex items-center justify-center p-4"
         style="display: none; background: rgba(15, 23, 42, 0.58); backdrop-filter: blur(6px); -webkit-backdrop-filter: blur(6px);"
         role="dialog"
         aria-modal="true"
         aria-labelledby="modalPromocionesTitulo">
        <div x-show="modalPromociones"
             x-transition
             class="w-full max-w-2xl bg-white overflow-hidden flex flex-col"
             style="max-height: 85vh; border-radius: 24px; border: 1px solid var(--cli-border-strong); box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.35);">

            <!-- Cabecera del Modal -->
            <div class="px-6 py-5 flex items-center justify-between gap-4"
                 style="background: var(--cli-hero-bg); border-bottom: 1px solid var(--cli-border);">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="cli-icon-box cli-icon-box--purple">
                        <i class="fa-solid fa-tags"></i>
                    </div>
                    <div class="min-w-0">
                        <div class="flex items-center gap-2 flex-wrap">
                            <h2 id="modalPromocionesTitulo" class="text-lg font-extrabold" style="color: var(--cli-text-dark);">
                                Promociones Disponibles
                            </h2>
                            @if($promocionesNotif->isNotEmpty())
                                <span class="cli-badge-purple">
                                    {{ $promocionesNotif->count() }} {{ $promocionesNotif->count() === 1 ? 'activa' : 'activas' }}
                                </span>
                            @endif
                        </div>
                        <p class="text-xs mt-0.5" style="color: var(--cli-text-muted);">
                            Ofertas y descuentos vigentes en Central Box
                        </p>
                    </div>
                </div>

                <button type="button"
                        @click="modalPromociones = false"
                        class="w-9 h-9 rounded-full flex items-center justify-center transition cursor-pointer flex-shrink-0"
                        style="background: rgba(255, 255, 255, 0.85); color: var(--cli-text-dark); border: 1px solid var(--cli-border-strong);"
                        aria-label="Cerrar modal de promociones">
                    <i class="fa-solid fa-xmark text-sm"></i>
                </button>
            </div>

            <!-- Contenido del Modal -->
            <div class="p-6 overflow-y-auto space-y-4">
                @if($promocionesNotif->isNotEmpty())
                    @foreach($promocionesNotif as $promoModal)
                        @php
                            $precioBasePromo = (float) ($promoModal->producto->precio ?? 0);
                            $precioDescPromo = $precioBasePromo * (1 - ((float) $promoModal->descuento / 100));
                        @endphp
                        <div class="rounded-2xl p-4 space-y-3 transition"
                             style="background: var(--cli-surface-soft); border: 1px solid var(--cli-border);">
                            <div class="flex items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <div class="flex items-center gap-2 flex-wrap mb-1.5">
                                        <span class="cli-badge-purple uppercase">
                                            {{ $promoModal->producto->categoria->nombre ?? 'General' }}
                                        </span>
                                        <span class="cli-badge-royal">
                                            <span style="color: #fde047;">-{{ number_format($promoModal->descuento, 0) }}%</span> DCTO
                                        </span>
                                    </div>
                                    <h3 class="text-sm font-extrabold" style="color: var(--cli-text-dark);">
                                        {{ $promoModal->nombre }}
                                    </h3>
                                    <p class="text-xs font-bold mt-0.5" style="color: var(--cli-accent);">
                                        {{ $promoModal->producto->nombre ?? 'Producto disponible' }}
                                    </p>
                                </div>

                                <div class="text-right flex-shrink-0">
                                    <span class="block text-[11px]" style="color: var(--cli-text-muted);">
                                        Antes: <s>$ {{ number_format($precioBasePromo, 0, ',', '.') }}</s>
                                    </span>
                                    <span class="text-base font-black" style="color: #059669;">
                                        $ {{ number_format($precioDescPromo, 0, ',', '.') }}
                                    </span>
                                </div>
                            </div>

                            @if($promoModal->descripcion)
                                <p class="text-xs leading-relaxed" style="color: var(--cli-text-muted);">
                                    {{ $promoModal->descripcion }}
                                </p>
                            @endif

                            <div class="pt-2 flex items-center justify-between text-[11px]"
                                 style="border-top: 1px solid var(--cli-border-divider); color: var(--cli-text-muted);">
                                <span>
                                    <i class="fa-regular fa-calendar-check mr-1"></i>
                                    Válido hasta: <strong style="color: var(--cli-text-dark);">{{ $promoModal->fecha_fin }}</strong>
                                </span>
                                <a href="{{ route('cliente.promociones.index') }}"
                                   class="font-bold hover:underline"
                                   style="color: var(--cli-accent-strong);">
                                    Ver detalle <i class="fa-solid fa-arrow-right text-[10px] ml-0.5"></i>
                                </a>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="rounded-2xl p-6 text-center flex flex-col items-center justify-center space-y-4"
                         style="background: var(--cli-kpi-primary-bg); border: 1px solid var(--cli-kpi-primary-border);">
                        <div class="relative">
                            <img src="{{ asset('images/' . $promoImgModal) }}"
                                 alt="Sin promociones vigentes"
                                 class="object-cover rounded-2xl shadow-md"
                                 style="width: 96px; height: 96px; border: 2px solid #ffffff;">
                            <span class="w-8 h-8 rounded-full flex items-center justify-center text-white text-xs shadow-md absolute"
                                  style="bottom: -8px; right: -8px; background: var(--cli-accent-gradient); border: 2px solid #ffffff;">
                                <i class="fa-solid fa-gift"></i>
                            </span>
                        </div>

                        <div class="space-y-2 max-w-md">
                            <span class="cli-badge-purple">
                                <i class="fa-regular fa-bell"></i> Todo al día por aquí
                            </span>
                            <h3 class="text-base font-extrabold pt-1" style="color: var(--cli-text-dark);">
                                ¡No hay promociones disponibles por ahora!
                            </h3>
                            <p class="text-xs leading-relaxed" style="color: var(--cli-text-muted);">
                                Estamos preparando nuevas ofertas y descuentos especiales para ti. Mientras tanto, puedes descubrir nuestros productos disponibles en el catálogo.
                            </p>
                        </div>

                        <a href="{{ route('cliente.catalogo.index') }}" class="cli-btn-primary">
                            <i class="fa-solid fa-table-cells"></i> Explorar catálogo
                        </a>
                    </div>
                @endif
            </div>

            <!-- Pie del Modal -->
            <div class="px-6 py-4 flex items-center justify-between gap-3"
                 style="background: var(--cli-surface-soft); border-top: 1px solid var(--cli-border);">
                @if($promocionesNotif->isNotEmpty())
                    <a href="{{ route('cliente.promociones.index') }}" class="cli-btn-outline">
                        <i class="fa-solid fa-tag"></i> Ver todas las promociones
                    </a>
                @else
                    <span class="text-xs font-medium" style="color: var(--cli-text-muted);">
                        Te avisaremos cuando haya nuevas ofertas.
                    </span>
                @endif

                <button type="button"
                        @click="modalPromociones = false"
                        class="px-4 py-2 rounded-full text-xs font-bold transition cursor-pointer"
                        style="background: #ffffff; color: var(--cli-text-dark); border: 1px solid var(--cli-border-strong);">
                    Cerrar
                </button>
            </div>
        </div>
    </div>

    <!-- MODAL DE CARRITO DE COMPRAS Y PAGO -->
    <div x-show="modalCarrito"
         x-transition.opacity
         @click.self="modalCarrito = false"
         class="cli-no-print fixed inset-0 z-50 flex items-center justify-center p-4"
         style="display: none; background: rgba(15, 23, 42, 0.58); backdrop-filter: blur(6px); -webkit-backdrop-filter: blur(6px);"
         role="dialog"
         aria-modal="true"
         aria-labelledby="modalCarritoTitulo">
        <div x-show="modalCarrito"
             x-transition
             class="w-full max-w-2xl bg-white overflow-hidden flex flex-col"
             style="max-height: 88vh; border-radius: 24px; border: 1px solid var(--cli-border-strong); box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.35);">

            <!-- Cabecera -->
            <div class="px-6 py-5 flex items-center justify-between gap-4"
                 style="background: var(--cli-hero-bg); border-bottom: 1px solid var(--cli-border);">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="cli-icon-box cli-icon-box--purple">
                        <i class="fa-solid fa-cart-shopping"></i>
                    </div>
                    <div class="min-w-0">
                        <div class="flex items-center gap-2 flex-wrap">
                            <h2 id="modalCarritoTitulo" class="text-lg font-extrabold" style="color: var(--cli-text-dark);">
                                Mi Carrito de Compras
                            </h2>
                            <span x-show="cantidadTotalCarrito() > 0" class="cli-badge-purple"
                                  x-text="cantidadTotalCarrito() + (cantidadTotalCarrito() === 1 ? ' producto' : ' productos')"></span>
                        </div>
                        <p class="text-xs mt-0.5" style="color: var(--cli-text-muted);">
                            Revisa tus productos seleccionados y procede a pagar cuando estés listo
                        </p>
                    </div>
                </div>

                <button type="button"
                        @click="modalCarrito = false"
                        class="w-9 h-9 rounded-full flex items-center justify-center transition cursor-pointer flex-shrink-0"
                        style="background: rgba(255, 255, 255, 0.85); color: var(--cli-text-dark); border: 1px solid var(--cli-border-strong);"
                        aria-label="Cerrar carrito">
                    <i class="fa-solid fa-xmark text-sm"></i>
                </button>
            </div>

            <!-- Cuerpo del Carrito -->
            <div class="p-6 overflow-y-auto space-y-4">
                <template x-if="carritoItems.length === 0">
                    <div class="rounded-2xl p-6 text-center flex flex-col items-center justify-center space-y-3"
                         style="background: var(--cli-kpi-primary-bg); border: 1px solid var(--cli-kpi-primary-border);">
                        <div class="cli-icon-box cli-icon-box--soft-purple" style="width: 56px; height: 56px; border-radius: 18px; font-size: 22px;">
                            <i class="fa-solid fa-cart-shopping"></i>
                        </div>
                        <h3 class="text-base font-extrabold" style="color: var(--cli-text-dark);">
                            Tu carrito está vacío
                        </h3>
                        <p class="text-xs max-w-md leading-relaxed" style="color: var(--cli-text-muted);">
                            Agrega productos desde el catálogo para preparar tu pedido y pagarlo en segundos.
                        </p>
                        <a href="{{ route('cliente.catalogo.index') }}" @click="modalCarrito = false" class="cli-btn-primary">
                            <i class="fa-solid fa-table-cells"></i> Ir al catálogo
                        </a>
                    </div>
                </template>

                <template x-if="carritoItems.length > 0">
                    <div class="space-y-4">
                        <div class="space-y-3">
                            <template x-for="(item, index) in carritoItems" :key="item.id">
                                <div class="rounded-2xl p-3 flex items-center justify-between gap-3"
                                     style="background: var(--cli-surface-soft); border: 1px solid var(--cli-border);">
                                    <div class="flex items-center gap-3 min-w-0">
                                        <div class="flex items-center justify-center overflow-hidden flex-shrink-0"
                                             style="width: 52px; height: 52px; border-radius: 14px; background: #ffffff; border: 1px solid var(--cli-border);">
                                            <template x-if="item.imagen">
                                                <img :src="item.imagen" :alt="item.nombre" class="w-full h-full object-cover">
                                            </template>
                                            <template x-if="!item.imagen">
                                                <i class="fa-solid fa-box text-lg text-gray-300"></i>
                                            </template>
                                        </div>

                                        <div class="min-w-0">
                                            <p class="text-sm font-extrabold truncate" style="color: var(--cli-text-dark);" x-text="item.nombre"></p>
                                            <p class="text-xs font-bold" style="color: var(--cli-accent);" x-text="'$ ' + formatearPeso(item.precio) + ' c/u'"></p>
                                        </div>
                                    </div>

                                    <div class="flex items-center gap-3 flex-shrink-0">
                                        <div class="flex items-center overflow-hidden"
                                             style="border: 1px solid var(--cli-border-strong); border-radius: 9999px; background: #ffffff;">
                                            <button type="button"
                                                    @click="cambiarCantidadCarrito(index, -1)"
                                                    class="px-2.5 py-1 text-xs font-extrabold cursor-pointer"
                                                    style="color: var(--cli-text-dark);">−</button>
                                            <span class="px-2 text-xs font-extrabold" style="color: var(--cli-text-dark);" x-text="item.cantidad"></span>
                                            <button type="button"
                                                    @click="cambiarCantidadCarrito(index, 1)"
                                                    class="px-2.5 py-1 text-xs font-extrabold cursor-pointer"
                                                    style="color: var(--cli-text-dark);">+</button>
                                        </div>

                                        <span class="text-sm font-black text-right" style="min-width: 82px; color: #059669;"
                                              x-text="'$ ' + formatearPeso(item.precio * item.cantidad)"></span>

                                        <button type="button"
                                                @click="eliminarItemCarrito(index)"
                                                class="w-8 h-8 rounded-full flex items-center justify-center cursor-pointer transition"
                                                style="background: #fef2f2; color: #dc2626;"
                                                title="Quitar producto">
                                            <i class="fa-solid fa-trash-can text-xs"></i>
                                        </button>
                                    </div>
                                </div>
                            </template>
                        </div>

                        <!-- Método de pago y formulario de pago -->
                        <form method="POST" action="{{ route('cliente.compras.store') }}" class="space-y-4">
                            @csrf
                            <input type="hidden" name="origen" value="carrito">

                            <template x-for="(item, idx) in carritoItems" :key="'input-' + item.id">
                                <div>
                                    <input type="hidden" :name="'productos[' + idx + '][id]'" :value="item.id">
                                    <input type="hidden" :name="'productos[' + idx + '][cantidad]'" :value="item.cantidad">
                                </div>
                            </template>

                            <div class="rounded-2xl p-4 space-y-3"
                                 style="background: #ffffff; border: 1px solid var(--cli-border-strong);">
                                <label class="block text-xs font-extrabold uppercase tracking-wider" style="color: var(--cli-text-dark);">
                                    <i class="fa-solid fa-credit-card mr-1" style="color: var(--cli-accent);"></i> Selecciona el método de pago
                                </label>

                                @if($metodosPagoCliente->isNotEmpty())
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                        @foreach($metodosPagoCliente as $metodo)
                                            <label class="flex items-center gap-3 p-3 rounded-2xl cursor-pointer transition"
                                                   style="border: 1px solid var(--cli-border-strong); background: var(--cli-surface-soft);">
                                                <input type="radio"
                                                       name="id_metodo_pago"
                                                       value="{{ $metodo->id }}"
                                                       x-model="metodoPagoCarrito"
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

                            <div class="rounded-2xl p-4 flex flex-wrap items-center justify-between gap-3"
                                 style="background: var(--cli-kpi-primary-bg); border: 1px solid var(--cli-kpi-primary-border);">
                                <div>
                                    <span class="block text-xs font-bold uppercase" style="color: var(--cli-text-muted);">Total a pagar (IVA incluido)</span>
                                    <span class="text-2xl font-black" style="color: #059669;" x-text="'$ ' + formatearPeso(totalCarrito())"></span>
                                </div>

                                <div class="flex items-center gap-3">
                                    <button type="button"
                                            @click="vaciarCarrito()"
                                            class="px-4 py-2 rounded-full text-xs font-bold cursor-pointer"
                                            style="background: #fef2f2; color: #dc2626; border: 1px solid #fecaca;">
                                        Vaciar
                                    </button>

                                    @if($metodosPagoCliente->isNotEmpty())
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

    <script>
        function clienteLayoutState() {
            const storageKey = 'central_box_carrito';

            return {
                modalPromociones: false,
                modalCarrito: false,
                carritoItems: [],
                metodoPagoCarrito: '{{ $metodosPagoCliente->first()->id ?? '' }}',
                init() {
                    @if(session('clear_cliente_cart'))
                        localStorage.removeItem(storageKey);
                    @endif
                    this.cargarCarrito();
                },
                cargarCarrito() {
                    try {
                        const raw = localStorage.getItem(storageKey);
                        const parsed = raw ? JSON.parse(raw) : [];
                        this.carritoItems = Array.isArray(parsed) ? parsed : [];
                    } catch (e) {
                        this.carritoItems = [];
                    }
                },
                guardarCarrito() {
                    localStorage.setItem(storageKey, JSON.stringify(this.carritoItems));
                },
                agregarItemCarrito(producto, cantidad = 1) {
                    this.cargarCarrito();
                    const qty = Math.max(1, Number(cantidad) || 1);
                    const maxStock = Number(producto.stock) || 999;
                    const idx = this.carritoItems.findIndex((item) => String(item.id) === String(producto.id));

                    if (idx !== -1) {
                        const nuevaCant = Math.min(maxStock, (Number(this.carritoItems[idx].cantidad) || 1) + qty);
                        this.carritoItems[idx].cantidad = nuevaCant;
                        this.carritoItems[idx].stock = maxStock;
                        this.carritoItems[idx].precio = Number(producto.precio);
                        this.carritoItems[idx].imagen = producto.imagen || this.carritoItems[idx].imagen || '';
                    } else {
                        this.carritoItems.push({
                            id: producto.id,
                            nombre: producto.nombre,
                            precio: Number(producto.precio),
                            imagen: producto.imagen || '',
                            stock: maxStock,
                            cantidad: Math.min(maxStock, qty),
                        });
                    }

                    this.guardarCarrito();
                },
                cambiarCantidadCarrito(index, delta) {
                    const item = this.carritoItems[index];
                    if (!item) {
                        return;
                    }
                    const nueva = (Number(item.cantidad) || 1) + delta;
                    if (nueva <= 0) {
                        this.carritoItems.splice(index, 1);
                    } else {
                        const maxStock = Number(item.stock) || 999;
                        item.cantidad = Math.min(maxStock, nueva);
                    }
                    this.guardarCarrito();
                },
                eliminarItemCarrito(index) {
                    this.carritoItems.splice(index, 1);
                    this.guardarCarrito();
                },
                vaciarCarrito() {
                    this.carritoItems = [];
                    this.guardarCarrito();
                },
                cantidadTotalCarrito() {
                    return this.carritoItems.reduce((total, item) => total + (Number(item.cantidad) || 0), 0);
                },
                totalCarrito() {
                    return this.carritoItems.reduce((total, item) => total + ((Number(item.precio) || 0) * (Number(item.cantidad) || 0)), 0);
                },
                formatearPeso(valor) {
                    return Math.round(Number(valor) || 0).toLocaleString('es-CO');
                },
            };
        }
    </script>

    @stack('scripts')
</body>
</html>