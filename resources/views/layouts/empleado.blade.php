@php
    $esFemenino = strtolower((string) (Auth::user()->sexo ?? '')) === 'femenino';
    $temaEmpleado = $esFemenino ? 'emp-theme-femenino' : 'emp-theme-masculino';
@endphp
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titulo', 'Panel Empleado') - Central Box</title>

    <!-- Fuentes e Iconos -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        /* ==============================================================
           SISTEMA DE DISEÑO DEL PANEL DE EMPLEADO
           Preparado por tema (.emp-theme-masculino / futuro femenino)
           ============================================================== */
        :root,
        body.emp-theme-masculino {
            --cb-primary: #1b8eff;
            --cb-primary-dark: #0b61da;
            --cb-navy: #06183a;
            --cb-bg: #eef4fd;

            --emp-accent: #1b8eff;
            --emp-accent-strong: #0b61da;
            --emp-accent-light: #59c9ff;
            --emp-sidebar-bg: linear-gradient(180deg, #041534 0%, #07204d 55%, #092a63 100%);
            --emp-sidebar-border: rgba(56, 189, 248, 0.16);
            --emp-hero-gradient: linear-gradient(125deg, #041534 0%, #08295c 52%, #0e4a9e 100%);
            --emp-hero-shadow: 0 18px 36px -12px rgba(7, 38, 89, 0.32);
            --emp-module-hero-bg: #082d6b;
            --emp-module-hero-shadow: 0 14px 30px -12px rgba(8, 45, 107, 0.34);
            --emp-cta-bg: linear-gradient(180deg, #2196ff 0%, #0b61da 100%);
            --emp-cta-hover: linear-gradient(180deg, #33a1ff 0%, #0d6be8 100%);
            --emp-cta-border: rgba(145, 214, 255, 0.78);
            --emp-action-icon-bg: linear-gradient(145deg, #29a4ff 0%, #0c65e4 55%, #0745ae 100%);
            --emp-surface-border: #d5e4fa;
            --emp-surface-shadow: 0 10px 26px -9px rgba(15, 45, 95, 0.10);
            --emp-modal-body: #f2f7ff;
            --emp-modal-sub: #63cbff;
            --emp-modal-highlight: #59c9ff;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--cb-bg);
            background: linear-gradient(180deg, #f3f8ff 0%, #ebf3fd 58%, #e2edfc 100%);
            overflow-x: hidden;
        }

        /* Sidebar Fijo Masculino Azul Marino */
        .sidebar-empleado {
            background: var(--emp-sidebar-bg);
            border-right: 1px solid var(--emp-sidebar-border);
            height: 100vh;
            position: sticky;
            top: 0;
            overflow-y: auto;
            scrollbar-width: thin;
            scrollbar-color: rgba(89, 201, 255, 0.25) transparent;
            box-shadow: 6px 0 24px -10px rgba(4, 21, 52, 0.45);
        }
        .sidebar-empleado::-webkit-scrollbar { width: 4px; }
        .sidebar-empleado::-webkit-scrollbar-thumb { background: rgba(89, 201, 255, 0.24); border-radius: 999px; }
        .sidebar-empleado::-webkit-scrollbar-thumb:hover { background: var(--emp-accent-light); }

        .emp-sidebar-brand {
            border-bottom: 1px solid rgba(89, 201, 255, 0.16);
        }
        .emp-sidebar-sub {
            color: var(--emp-accent-light);
        }
        .emp-sidebar-section {
            color: #7ea3d4;
        }
        .nav-link-emp {
            color: #cddbf0;
            border-left: 4px solid transparent;
            transition: background-color 0.2s ease, color 0.2s ease, border-color 0.2s ease;
        }
        .nav-link-emp i {
            color: #6ea9eb;
            transition: color 0.2s ease, transform 0.2s ease;
        }
        .nav-link-emp:hover {
            background: rgba(56, 189, 248, 0.11);
            color: #ffffff;
        }
        .nav-link-emp:hover i {
            color: var(--emp-accent-light);
        }
        .nav-item-active {
            background: linear-gradient(90deg, rgba(27, 142, 255, 0.28) 0%, rgba(14, 165, 233, 0.08) 100%) !important;
            border-left: 4px solid #38bdf8 !important;
            color: #ffffff !important;
            font-weight: 700;
            box-shadow: inset 0 1px 0 rgba(125, 211, 252, 0.18);
        }
        .nav-item-active i {
            color: #59c9ff !important;
        }
        .emp-sidebar-user-card {
            background: rgba(8, 36, 86, 0.65);
            border: 1px solid rgba(89, 201, 255, 0.20);
        }
        .emp-sidebar-divider {
            border-top: 1px solid rgba(255, 255, 255, 0.12);
        }
        .emp-sidebar-logout {
            color: #fca5a5;
            transition: background-color 0.2s ease, color 0.2s ease;
        }
        .emp-sidebar-logout:hover {
            background: rgba(239, 68, 68, 0.16);
            color: #fecaca;
        }
        .emp-sidebar-avatar {
            background: rgba(33, 150, 255, 0.24);
            color: #63cbff;
            border: 1px solid rgba(89, 201, 255, 0.38);
        }
        .emp-sticky-pos {
            top: 1.25rem;
        }
        .emp-modal-head {
            background-color: var(--emp-module-hero-bg);
            border-bottom: 1px solid rgba(89, 201, 255, 0.25);
            color: #ffffff;
        }
        .emp-modal-close {
            width: 40px;
            height: 40px;
            border-radius: 9999px;
            background: rgba(255, 255, 255, 0.12);
            color: #dbeafe;
            border: 1px solid rgba(255, 255, 255, 0.22);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: background-color 0.2s ease, color 0.2s ease;
        }
        .emp-modal-close:hover {
            background: rgba(239, 68, 68, 0.30);
            color: #ffffff;
        }
        .emp-btn-primary-block {
            width: 100%;
            border-radius: 14px;
            padding: 0.78rem 1.25rem;
        }
        .emp-btn-soft-sm {
            padding: 0.38rem 0.78rem;
            font-size: 0.75rem;
            border-radius: 8px;
        }

        /* Contenedor Principal con Ola Inferior */
        .emp-main-shell {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            min-height: 100vh;
            padding: 0.9rem 2rem 1.5rem 2rem;
        }
        .emp-main-body {
            position: relative;
            z-index: 2;
            width: 100%;
        }
        .emp-bottom-wave {
            width: calc(100% + 4rem);
            margin: 1.5rem -2rem -1.5rem -2rem;
            height: 52px;
            pointer-events: none;
            z-index: 1;
            overflow: hidden;
            line-height: 0;
        }
        .emp-bottom-wave svg {
            width: 100%;
            height: 100%;
            display: block;
        }

        /* ==============================================================
           COMPONENTES REUTILIZABLES DEL TEMA MASCULINO (TODAS LAS VISTAS)
           ============================================================== */
        .emp-module-hero {
            position: relative;
            overflow: hidden;
            border-radius: 22px;
            background-color: var(--emp-module-hero-bg);
            box-shadow: var(--emp-module-hero-shadow);
            color: #ffffff;
            padding: 1.5rem 1.85rem;
            display: flex;
            flex-direction: column;
            gap: 1.25rem;
        }
        @media (min-width: 768px) {
            .emp-module-hero {
                padding: 1.65rem 2.15rem;
                flex-direction: row;
                align-items: center;
                justify-content: space-between;
            }
        }
        .emp-module-hero-left {
            position: relative;
            z-index: 5;
            display: flex;
            align-items: center;
            gap: 1.1rem;
            min-width: 0;
        }
        .emp-module-hero-icon {
            width: 54px;
            height: 54px;
            border-radius: 16px;
            background: var(--emp-action-icon-bg);
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
            flex-shrink: 0;
            border: 1px solid rgba(145, 214, 255, 0.48);
            box-shadow:
                0 10px 22px -6px rgba(4, 28, 74, 0.55),
                inset 0 1px 1px rgba(255, 255, 255, 0.45);
        }
        .emp-module-kicker {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            font-size: 0.7rem;
            font-weight: 800;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #6fd3ff;
            margin-bottom: 0.28rem;
        }
        .emp-module-title {
            font-size: clamp(1.38rem, 2vw, 1.78rem);
            font-weight: 800;
            line-height: 1.16;
            letter-spacing: -0.02em;
            color: #ffffff;
            margin: 0;
        }
        .emp-module-title span {
            color: #59c9ff;
        }
        .emp-module-subtitle {
            font-size: 0.84rem;
            color: rgba(229, 240, 255, 0.88);
            margin: 0.28rem 0 0 0;
            line-height: 1.45;
        }
        .emp-module-actions {
            position: relative;
            z-index: 5;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 0.75rem;
            flex-shrink: 0;
        }

        /* Botones del Tema Masculino */
        .emp-btn-primary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.55rem;
            background: var(--emp-cta-bg);
            color: #ffffff;
            font-size: 0.86rem;
            font-weight: 700;
            padding: 0.62rem 1.25rem;
            border-radius: 9999px;
            border: 1px solid var(--emp-cta-border);
            box-shadow:
                0 10px 22px -6px rgba(4, 28, 74, 0.62),
                inset 0 1px 0 rgba(255, 255, 255, 0.35);
            cursor: pointer;
            transition: transform 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
        }
        .emp-btn-primary:hover {
            background: var(--emp-cta-hover);
            transform: translateY(-2px);
            box-shadow:
                0 14px 26px -6px rgba(8, 56, 140, 0.68),
                inset 0 1px 0 rgba(255, 255, 255, 0.45);
            color: #ffffff;
        }
        .emp-btn-primary:disabled {
            background: #cbd5e1;
            border-color: #cbd5e1;
            color: #64748b;
            box-shadow: none;
            transform: none;
            cursor: not-allowed;
        }

        .emp-btn-glass {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            background: rgba(255, 255, 255, 0.12);
            color: #e6f2ff;
            font-size: 0.84rem;
            font-weight: 700;
            padding: 0.58rem 1.15rem;
            border-radius: 9999px;
            border: 1px solid rgba(145, 214, 255, 0.30);
            backdrop-filter: blur(8px);
            cursor: pointer;
            transition: background-color 0.2s ease, color 0.2s ease, border-color 0.2s ease, transform 0.2s ease;
        }
        .emp-btn-glass:hover {
            background: rgba(255, 255, 255, 0.20);
            border-color: rgba(145, 214, 255, 0.55);
            color: #ffffff;
            transform: translateY(-1px);
        }

        .emp-btn-soft {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.45rem;
            background: #e8f1fe;
            color: #0b58ca;
            font-size: 0.82rem;
            font-weight: 700;
            padding: 0.5rem 1rem;
            border-radius: 12px;
            border: 1px solid #cce0fa;
            cursor: pointer;
            transition: background-color 0.2s ease, color 0.2s ease, border-color 0.2s ease;
        }
        .emp-btn-soft:hover {
            background: #0b61da;
            border-color: #0b61da;
            color: #ffffff;
        }

        /* Tarjetas Blancas con Sombra y Borde Azul Suave */
        .emp-surface-card {
            background: #ffffff;
            border-radius: 22px;
            border: 1px solid var(--emp-surface-border);
            box-shadow: var(--emp-surface-shadow);
        }
        .emp-surface-hover {
            transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
        }
        .emp-surface-hover:hover {
            transform: translateY(-2px);
            border-color: #7cc0ff;
            box-shadow: 0 16px 30px -10px rgba(12, 84, 198, 0.20);
        }

        .emp-icon-box-blue {
            background: var(--emp-action-icon-bg);
            color: #ffffff;
            box-shadow:
                0 6px 14px -3px rgba(12, 101, 228, 0.38),
                inset 0 1px 1px rgba(255, 255, 255, 0.45);
        }

        .emp-table-head {
            background: #f0f6ff;
            color: #16345c;
            border-bottom: 1px solid #d7e6fb;
        }

        /* ==============================================================
           ADAPTACIÓN AUTOMÁTICA AL TEMA MASCULINO PARA PARCIALES COMPARTIDOS
           (Solo aplica dentro de body.emp-theme-masculino; Admin/Cliente intactos)
           ============================================================== */
        .emp-theme-masculino .cat-pill {
            border-color: #d5e4fa;
            background: #f4f8ff;
            color: #365278;
        }
        .emp-theme-masculino .cat-pill:hover {
            background: #e6f0fe;
            color: #09254f;
        }
        .emp-theme-masculino .cat-pill-active {
            background: linear-gradient(135deg, #2196ff 0%, #0b61da 100%) !important;
            border-color: #0b61da !important;
            color: #ffffff !important;
            box-shadow: 0 6px 14px -4px rgba(11, 97, 218, 0.45);
        }
        .emp-theme-masculino .catalogo-badge-promo {
            background: linear-gradient(135deg, #2196ff 0%, #0b61da 100%) !important;
            box-shadow: 0 4px 10px rgba(11, 97, 218, 0.34) !important;
        }
        .emp-theme-masculino .catalogo-badge-ok {
            background: #e8f3ff;
            color: #0b58ca;
            border-color: #bdd9fc;
        }
        .emp-theme-masculino .emp-focus-blue:focus {
            border-color: #1b8eff !important;
            box-shadow: 0 0 0 3px rgba(27, 142, 255, 0.16) !important;
            outline: none;
        }

        /* ==============================================================
           TEMA FEMENINO (ESMERALDA BOSQUE, CORAL SUAVE, ROSA Y LILA PASTEL)
           Se activa automáticamente cuando Auth::user()->sexo === 'femenino'
           ============================================================== */
        body.emp-theme-femenino {
            --cb-primary: #ff7a70;
            --cb-primary-dark: #e64f47;
            --cb-navy: #04352d;
            --cb-bg: #fff7f4;

            --emp-accent: #ff7a70;
            --emp-accent-strong: #ee5852;
            --emp-accent-light: #ffb0a6;
            --emp-sidebar-bg: linear-gradient(180deg, #03332b 0%, #064c40 55%, #096354 100%);
            --emp-sidebar-border: rgba(167, 243, 208, 0.16);
            --emp-hero-gradient: linear-gradient(125deg, #03372e 0%, #065749 54%, #0c7e69 100%);
            --emp-hero-shadow: 0 18px 36px -12px rgba(6, 78, 63, 0.28);
            --emp-module-hero-bg: #064e41;
            --emp-module-hero-shadow: 0 14px 30px -12px rgba(6, 78, 63, 0.28);
            --emp-cta-bg: linear-gradient(180deg, #ff9188 0%, #ef5852 100%);
            --emp-cta-hover: linear-gradient(180deg, #ffa098 0%, #e44a44 100%);
            --emp-cta-border: rgba(255, 226, 222, 0.88);
            --emp-action-icon-bg: linear-gradient(145deg, #ff9086 0%, #ef5a54 58%, #d43f3a 100%);
            --emp-surface-border: #f3dada;
            --emp-surface-shadow: 0 10px 26px -9px rgba(155, 76, 86, 0.10);
            --emp-modal-body: #fdf6f5;
            --emp-modal-sub: #99f6e4;
            --emp-modal-highlight: #ffd3cb;

            background: linear-gradient(180deg, #fffaf8 0%, #fef1ee 55%, #fde8e6 100%) !important;
        }
        body.emp-theme-femenino .sidebar-empleado {
            box-shadow: 6px 0 24px -10px rgba(4, 48, 40, 0.35);
            scrollbar-color: rgba(255, 176, 166, 0.28) transparent;
        }
        body.emp-theme-femenino .emp-sidebar-brand {
            border-bottom-color: rgba(167, 243, 208, 0.18);
        }
        body.emp-theme-femenino .emp-sidebar-section {
            color: #93cfc2;
        }
        body.emp-theme-femenino .nav-link-emp {
            color: #d6efe9;
        }
        body.emp-theme-femenino .nav-link-emp i {
            color: #8ad6c6;
        }
        body.emp-theme-femenino .nav-link-emp:hover {
            background: rgba(255, 145, 136, 0.12);
            color: #ffffff;
        }
        body.emp-theme-femenino .nav-link-emp:hover i {
            color: #ffb8af;
        }
        body.emp-theme-femenino .nav-item-active {
            background: linear-gradient(90deg, rgba(255, 132, 122, 0.26) 0%, rgba(255, 160, 150, 0.08) 100%) !important;
            border-left: 4px solid #ff948a !important;
            color: #ffffff !important;
            box-shadow: inset 0 1px 0 rgba(255, 200, 195, 0.20);
        }
        body.emp-theme-femenino .nav-item-active i {
            color: #ffb5ad !important;
        }
        body.emp-theme-femenino .emp-sidebar-user-card {
            background: rgba(5, 58, 49, 0.65);
            border-color: rgba(255, 180, 170, 0.26);
        }
        body.emp-theme-femenino .emp-sidebar-avatar {
            background: rgba(255, 138, 128, 0.22);
            color: #ffbeb6;
            border-color: rgba(255, 180, 170, 0.45);
        }
        body.emp-theme-femenino .emp-bottom-wave {
            height: 66px;
            overflow: visible;
        }
        body.emp-theme-femenino .emp-module-kicker {
            color: #99f6e4;
        }
        body.emp-theme-femenino .emp-module-title span {
            color: #ffd3cb;
        }
        body.emp-theme-femenino .emp-btn-soft {
            background: #fdeaea;
            color: #c43f48;
            border-color: #f6c9ce;
        }
        body.emp-theme-femenino .emp-btn-soft:hover {
            background: #ef5852;
            border-color: #ef5852;
            color: #ffffff;
        }
        body.emp-theme-femenino .emp-surface-hover:hover {
            border-color: #f4a4aa;
            box-shadow: 0 16px 30px -10px rgba(215, 85, 95, 0.18);
        }
        body.emp-theme-femenino .emp-table-head {
            background: #fdf2f4;
            color: #6f2d3b;
            border-bottom: 1px solid #f4d8dd;
        }
        body.emp-theme-femenino .cat-pill {
            border-color: #f3d8dc;
            background: #fff8f8;
            color: #6b3b44;
        }
        body.emp-theme-femenino .cat-pill:hover {
            background: #fdebec;
            color: #4f1d27;
        }
        body.emp-theme-femenino .cat-pill-active {
            background: linear-gradient(135deg, #ff9188 0%, #ef5852 100%) !important;
            border-color: #ef5852 !important;
            color: #ffffff !important;
            box-shadow: 0 6px 14px -4px rgba(239, 88, 82, 0.42);
        }
        body.emp-theme-femenino .catalogo-badge-promo {
            background: linear-gradient(135deg, #ff9188 0%, #ef5852 100%) !important;
            box-shadow: 0 4px 10px rgba(239, 88, 82, 0.34) !important;
        }
        body.emp-theme-femenino .catalogo-badge-ok {
            background: #e7f8ef;
            color: #096644;
            border-color: #bfe6d1;
        }
        body.emp-theme-femenino .emp-focus-blue:focus {
            border-color: #ff7a70 !important;
            box-shadow: 0 0 0 3px rgba(255, 122, 112, 0.18) !important;
            outline: none;
        }
        body.emp-theme-femenino .emp-cat-kpi-primary {
            background: linear-gradient(135deg, #f5fcf8 0%, #e7f8ef 65%, #d9f3e5 100%) !important;
            border-color: #bfe6d1 !important;
        }
        body.emp-theme-femenino .emp-cat-kpi-stock {
            background: linear-gradient(135deg, #fff8f8 0%, #fdebec 65%, #fbdce0 100%) !important;
            border-color: #f5c7ce !important;
        }
        body.emp-theme-femenino .emp-cat-kpi-cats {
            background: linear-gradient(135deg, #faf8ff 0%, #f1eafd 65%, #e6dbfb 100%) !important;
            border-color: #d9c5f7 !important;
        }
        body.emp-theme-femenino .emp-cat-kpi-icon-blue {
            background: #d5f1e2 !important;
            border: 1px solid #b5e4ca;
            color: #0b5d3f !important;
        }
        body.emp-theme-femenino .emp-cat-kpi-value-blue,
        body.emp-theme-femenino .emp-cat-price {
            color: #0b5d3f !important;
        }
        body.emp-theme-femenino .emp-cat-card,
        body.emp-theme-femenino .emp-cat-surface {
            border-color: #f3dada !important;
        }
        body.emp-theme-femenino .emp-cat-card:hover {
            border-color: #f4a4aa !important;
            box-shadow: 0 16px 30px -10px rgba(215, 85, 95, 0.18) !important;
        }
        body.emp-theme-femenino .emp-cat-tag,
        body.emp-theme-femenino .emp-cat-reset {
            background: #fdeaea !important;
            color: #c43f48 !important;
        }
        body.emp-theme-femenino .emp-cat-reset:hover {
            background: #ef5852 !important;
            color: #ffffff !important;
        }
        body.emp-theme-femenino .emp-pos-card,
        body.emp-theme-femenino .emp-hist-surface,
        body.emp-theme-femenino .emp-stock-surface,
        body.emp-theme-femenino .emp-invoice-card {
            border-color: #f3dada !important;
            box-shadow: 0 10px 26px -9px rgba(155, 76, 86, 0.10) !important;
        }
        body.emp-theme-femenino .emp-pos-prod:hover {
            border-color: #f4a4aa !important;
            box-shadow: 0 14px 28px -10px rgba(215, 85, 95, 0.18) !important;
        }
        body.emp-theme-femenino .emp-pos-add,
        body.emp-theme-femenino .emp-pos-items-badge,
        body.emp-theme-femenino .emp-hist-btn {
            background: #fdeaea !important;
            color: #c43f48 !important;
        }
        body.emp-theme-femenino .emp-pos-add:hover,
        body.emp-theme-femenino .emp-hist-btn:hover {
            background: linear-gradient(135deg, #ff9188 0%, #ef5852 100%) !important;
            color: #ffffff !important;
        }
        body.emp-theme-femenino .emp-pos-total,
        body.emp-theme-femenino .emp-hist-total,
        body.emp-theme-femenino .emp-invoice-accent {
            color: #0b5d3f !important;
        }
        body.emp-theme-femenino .emp-pos-submit {
            background: linear-gradient(180deg, #ff9188 0%, #ef5852 100%) !important;
            border-color: rgba(255, 224, 220, 0.85) !important;
            box-shadow: 0 12px 24px -6px rgba(215, 75, 75, 0.42) !important;
        }
        body.emp-theme-femenino .emp-hist-thead,
        body.emp-theme-femenino .emp-stock-thead {
            background: #fdf2f4 !important;
            color: #6f2d3b !important;
            border-bottom: 1px solid #f4d8dd !important;
        }
        body.emp-theme-femenino .emp-hist-row:hover,
        body.emp-theme-femenino .emp-stock-row:hover {
            background: #fff7f8 !important;
        }
        body.emp-theme-femenino .emp-hist-badge,
        body.emp-theme-femenino .emp-invoice-badge,
        body.emp-theme-femenino .emp-stock-badge-ok,
        body.emp-theme-femenino .stock-badge-optimo,
        body.emp-theme-femenino .hist-badge-ok {
            background: #e7f8ef !important;
            color: #096644 !important;
            border-color: #bfe6d1 !important;
        }
        body.emp-theme-femenino .emp-stock-card-ok {
            background: linear-gradient(135deg, #f5fcf8 0%, #e7f8ef 100%) !important;
            border-color: #bfe6d1 !important;
        }
        body.emp-theme-femenino .stock-pill,
        body.emp-theme-femenino .hist-pill {
            border-color: #f3d8dc;
            background: #fff8f8;
            color: #6b3b44;
        }
        body.emp-theme-femenino .stock-pill-active,
        body.emp-theme-femenino .hist-pill-active {
            background: linear-gradient(135deg, #ff9188 0%, #ef5852 100%) !important;
            border-color: #ef5852 !important;
            color: #ffffff !important;
            box-shadow: 0 6px 14px -4px rgba(239, 88, 82, 0.40);
        }
        body.emp-theme-femenino .stock-tab-active {
            background: linear-gradient(135deg, #03372e 0%, #0b7460 100%) !important;
            color: #ffffff !important;
        }
        body.emp-theme-femenino .stock-tab-idle {
            background: #fdf2f4;
            color: #6b3b44;
        }
        .emp-flash-success {
            background: #eff7ff;
            border-left: 4px solid #1b8eff;
            color: #09356e;
            border-top: 1px solid #cde2fc;
            border-right: 1px solid #cde2fc;
            border-bottom: 1px solid #cde2fc;
        }
        body.emp-theme-femenino .emp-flash-success {
            background: #f5fcf8;
            border-left-color: #0d7d68;
            color: #064e3b;
            border-top-color: #bfe6d1;
            border-right-color: #bfe6d1;
            border-bottom-color: #bfe6d1;
        }
        .emp-flash-success i {
            color: #0b61da;
        }
        body.emp-theme-femenino .emp-flash-success i {
            color: #0b6b56;
        }
    </style>
</head>
<body class="flex antialiased text-gray-800 {{ $temaEmpleado }}">

    <!-- ============================================
         SIDEBAR DEL EMPLEADO / VENDEDOR
         ============================================ -->
    <aside class="sidebar-empleado w-64 flex-shrink-0 flex flex-col justify-between py-5 px-3 text-gray-300 sticky top-0 h-screen overflow-y-auto">
        <div>
            <!-- Branding Central Box -->
            <div class="emp-sidebar-brand flex items-center gap-3 px-3 pb-6">
                <img src="{{ asset('images/Icono.png') }}" alt="Logo" class="w-10 h-10 object-contain">
                <div>
                    <h1 class="text-white font-extrabold text-lg leading-tight">Central <span style="color: var(--emp-accent-light);">Box</span></h1>
                    <span class="emp-sidebar-sub text-[10px] font-bold tracking-wider uppercase">Panel Empleado</span>
                </div>
            </div>

            <!-- Menú Operativo del Vendedor -->
            <nav class="mt-6 space-y-1 text-sm font-medium">

                <!-- 1. PRINCIPAL -->
                <div class="emp-sidebar-section px-3 pb-2 text-[11px] font-bold tracking-wider uppercase">Principal</div>

                <a href="{{ route('empleado.dashboard') }}"
                   class="nav-link-emp flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('empleado.dashboard') ? 'nav-item-active' : '' }}">
                    <i class="fa-solid fa-table-cells-large w-5"></i> <span>Panel de inicio</span>
                </a>

                <!-- 2. VENTAS -->
                <div class="emp-sidebar-section px-3 pt-5 pb-2 text-[11px] font-bold tracking-wider uppercase">Ventas</div>

                <a href="{{ route('empleado.ventas.create') }}"
                   class="nav-link-emp flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('empleado.ventas.create') ? 'nav-item-active' : '' }}">
                    <i class="fa-solid fa-circle-plus w-5"></i> <span class="font-semibold">Nueva venta</span>
                </a>

                <a href="{{ route('empleado.ventas.index') }}"
                   onclick="this.querySelector('i').classList.add('animate-spin')"
                   class="group nav-link-emp flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('empleado.ventas.index', 'empleado.ventas.show') ? 'nav-item-active' : '' }}">
                    <i class="fa-solid fa-clock-rotate-left w-5 transition-transform duration-700 ease-in-out group-hover:rotate-[360deg]"></i>
                    <span>Historial de ventas</span>
                </a>

                <a href="{{ route('empleado.compras-clientes.index') }}"
                   class="nav-link-emp flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('empleado.compras-clientes.*') ? 'nav-item-active' : '' }}">
                    <i class="fa-solid fa-bag-shopping w-5"></i>
                    <span>Compras de clientes</span>
                </a>

                <!-- 3. PRODUCTOS -->
                <div class="emp-sidebar-section px-3 pt-5 pb-2 text-[11px] font-bold tracking-wider uppercase">Productos</div>

                <a href="{{ route('empleado.catalogo.index') }}"
                   class="nav-link-emp flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('empleado.catalogo.*', 'empleado.productos.*') ? 'nav-item-active' : '' }}">
                    <i class="fa-solid fa-boxes-stacked w-5"></i> <span>Catálogo</span>
                </a>

                <a href="{{ route('empleado.stock.index') }}"
                   class="nav-link-emp flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('empleado.stock.*') ? 'nav-item-active' : '' }}">
                    <i class="fa-solid fa-box-archive w-5"></i> <span>Stock e inventario</span>
                </a>

                <a href="{{ route('empleado.promociones.index') }}"
                   class="nav-link-emp flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('empleado.promociones.*') ? 'nav-item-active' : '' }}">
                    <i class="fa-solid fa-tag w-5"></i> <span>Promociones</span>
                </a>

            </nav>
        </div>

        <!-- Tarjeta de Usuario & Cerrar Sesión -->
        <div class="pt-4 emp-sidebar-divider flex-shrink-0 mt-6">
            <div class="emp-sidebar-user-card flex items-center gap-3 px-3 py-2.5 rounded-xl mb-2">
                <div class="emp-sidebar-avatar w-9 h-9 rounded-full font-black flex items-center justify-center text-sm flex-shrink-0">
                    {{ strtoupper(substr(Auth::user()->nombre ?? 'V', 0, 1)) }}
                </div>
                <div class="truncate text-xs">
                    <p class="font-bold text-white truncate">{{ Auth::user()->nombre }}</p>
                    <p class="emp-sidebar-sub font-semibold">{{ Auth::user()->rol ?? 'Vendedor' }}</p>
                </div>
            </div>

            <form method="POST" action="{{ route('logout') }}" class="m-0">
                @csrf
                <button type="submit"
                        class="emp-sidebar-logout w-full flex items-center gap-2 px-3 py-2 text-xs font-semibold rounded-xl cursor-pointer">
                    <i class="fa-solid fa-arrow-right-from-bracket"></i> Cerrar sesión
                </button>
            </form>
        </div>
    </aside>

    <!-- ============================================
         ÁREA DE CONTENIDO
         ============================================ -->
    <div class="flex-1 flex flex-col min-w-0 min-h-screen">

        <!-- Contenedor Principal -->
        <main class="flex-1 emp-main-shell">
            <div class="emp-main-body">
                @if(session('success'))
                    <div class="emp-flash-success mb-6 p-4 rounded-2xl shadow-sm flex items-center gap-3">
                        <i class="fa-solid fa-circle-check text-lg"></i>
                        <span class="text-sm font-medium">{{ session('success') }}</span>
                    </div>
                @endif

                @if(session('error'))
                    <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 text-red-800 rounded-xl shadow-sm flex items-center gap-3">
                        <i class="fa-solid fa-triangle-exclamation text-red-600 text-lg"></i>
                        <span class="text-sm font-medium">{{ session('error') }}</span>
                    </div>
                @endif

                @if($errors->any())
                    <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 text-red-800 rounded-xl shadow-sm">
                        <p class="text-sm font-bold mb-1">Revisa los siguientes campos:</p>
                        <ul class="list-disc list-inside text-xs space-y-1">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('contenido')
            </div>

            {{-- Ola decorativa inferior compartida en todo el panel del empleado --}}
            <div class="emp-bottom-wave" aria-hidden="true">
                @if($esFemenino)
                    <svg viewBox="0 0 1440 84" preserveAspectRatio="none">
                        <defs>
                            <linearGradient id="empFemBottomRose" x1="0%" y1="0%" x2="100%" y2="0%">
                                <stop offset="0%" stop-color="#f9d8e1"/>
                                <stop offset="48%" stop-color="#f2d3f0"/>
                                <stop offset="100%" stop-color="#fce0dc"/>
                            </linearGradient>
                            <linearGradient id="empFemBottomLilac" x1="0%" y1="0%" x2="100%" y2="0%">
                                <stop offset="0%" stop-color="#f6c7d7"/>
                                <stop offset="45%" stop-color="#e7c6ee"/>
                                <stop offset="100%" stop-color="#fad0ca"/>
                            </linearGradient>
                        </defs>
                        <path d="M 0 36 C 220 62, 410 64, 640 42 C 890 18, 1140 62, 1440 34 L 1440 84 L 0 84 Z" fill="url(#empFemBottomRose)" fill-opacity="0.92"/>
                        <path d="M 0 50 C 240 70, 440 66, 680 48 C 940 30, 1160 70, 1440 44 L 1440 84 L 0 84 Z" fill="url(#empFemBottomLilac)"/>
                        {{-- Bolso rosa con corazón abajo izquierda --}}
                        <g transform="translate(26, 20)" stroke="#e07b8a" stroke-width="2" fill="#fff7f7" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 16 L8 42 C7.8 44 9.2 46 11.4 46 L34.6 46 C36.8 46 38.2 44 38 42 L34 16 Z"/>
                            <path d="M17 16 V11 C17 7.5 19.8 5 23 5 C26.2 5 29 7.5 29 11 V16" fill="none"/>
                            <path d="M23 35.5 C23 35.5 17 31.5 17 27.8 C17 25.8 18.6 24.4 20.4 24.4 C21.6 24.4 22.5 25.1 23 26 C23.5 25.1 24.4 24.4 25.6 24.4 C27.4 24.4 29 25.8 29 27.8 C29 31.5 23 35.5 23 35.5 Z" fill="#f7b6c2"/>
                        </g>
                        {{-- Pequeña tienda boutique abajo derecha --}}
                        <g transform="translate(1372, 22)" stroke="#e07b8a" stroke-width="2" fill="#fff7f7" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="6" y="20" width="34" height="22" rx="2"/>
                            <path d="M4 20 L8 10 H38 L42 20 Z"/>
                            <path d="M16 42 V30 H24 V42"/>
                            <rect x="27" y="27" width="8" height="7" rx="1"/>
                        </g>
                    </svg>
                @else
                    <svg viewBox="0 0 1440 70" preserveAspectRatio="none">
                        <defs>
                            <linearGradient id="empLayoutBottomLight" x1="0%" y1="0%" x2="100%" y2="0%">
                                <stop offset="0%" stop-color="#1ca2ff"/>
                                <stop offset="50%" stop-color="#0b7bf0"/>
                                <stop offset="100%" stop-color="#2bb2ff"/>
                            </linearGradient>
                            <linearGradient id="empLayoutBottomDeep" x1="0%" y1="0%" x2="100%" y2="0%">
                                <stop offset="0%" stop-color="#0960da"/>
                                <stop offset="50%" stop-color="#0441a8"/>
                                <stop offset="100%" stop-color="#0a58cc"/>
                            </linearGradient>
                        </defs>
                        <path d="M 0 12 C 190 42, 340 48, 560 22 C 770 -4, 1080 54, 1440 16 L 1440 70 L 0 70 Z" fill="url(#empLayoutBottomLight)" fill-opacity="0.9"/>
                        <path d="M 0 24 C 210 52, 380 50, 610 28 C 840 6, 1120 58, 1440 24 L 1440 70 L 0 70 Z" fill="url(#empLayoutBottomDeep)"/>
                    </svg>
                @endif
            </div>
        </main>

    </div>

    @stack('scripts')
</body>
</html>