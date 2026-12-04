@php
    $alertasAdmin = app(\App\Services\AdminAlertasService::class)->resumen();
@endphp
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('titulo', 'Panel Administrativo') - Central Box</title>
    
    <!-- Fuentes e Iconos -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        :root {
            --cb-primary: #00C897;
            --cb-primary-dark: #009e77;
            --cb-navy: #1a1a2e;
            --cb-navy-dark: #121224;
            --cb-bg: #f8fafc;
        }
        body { font-family: 'Inter', sans-serif; background-color: var(--cb-bg); }
        /* 🔒 SIDEBAR ESTÁTICO CON SCROLL INDEPENDIENTE */
        .sidebar { 
            background-color: var(--cb-navy); 
            height: 100vh; 
            position: sticky; 
            top: 0; 
            overflow-y: auto; 
            scrollbar-width: thin;
            scrollbar-color: rgba(255, 255, 255, 0.15) transparent;
        }

        /* Estilo sutil y elegante de la barrita de scroll para el Sidebar */
        .sidebar::-webkit-scrollbar {
            width: 4px;
        }
        .sidebar::-webkit-scrollbar-track {
            background: transparent;
        }
        .sidebar::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.18);
            border-radius: 999px;
        }
        .sidebar::-webkit-scrollbar-thumb:hover {
            background: #00C897;
        }

        .nav-item-active { background: rgba(0, 200, 151, 0.15); border-left: 4px solid var(--cb-primary); color: var(--cb-primary) !important; }
        .nav-item:hover { background: rgba(255, 255, 255, 0.05); color: #fff; }

        .admin-topbar {
            position: sticky;
            top: 0;
            z-index: 30;
            background: rgba(255, 255, 255, 0.94);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            border-bottom: 1px solid #e2e8f0;
            height: 58px;
            padding: 0 32px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }
        .admin-bell-btn {
            position: relative;
            width: 40px;
            height: 40px;
            border-radius: 9999px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            color: #1a1a2e;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.16s ease;
        }
        .admin-bell-btn:hover {
            background: #ecfdf5;
            border-color: #00C897;
            color: #009e77;
        }
        .admin-bell-badge {
            position: absolute;
            top: -4px;
            right: -4px;
            min-width: 19px;
            height: 19px;
            padding: 0 5px;
            border-radius: 9999px;
            background: #ef4444;
            color: #ffffff;
            font-size: 10px;
            font-weight: 800;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 2px solid #ffffff;
            line-height: 1;
        }
        .admin-alert-tab {
            padding: 7px 14px;
            border-radius: 9999px;
            font-size: 12px;
            font-weight: 700;
            background: #f1f5f9;
            color: #475569;
            border: 1px solid #e2e8f0;
            cursor: pointer;
            transition: all 0.15s ease;
        }
        .admin-alert-tab--active {
            background: #1a1a2e;
            color: #ffffff;
            border-color: #1a1a2e;
        }
        @media print {
            .no-print { display: none !important; }
        }
    </style>
</head>
<body class="flex antialiased text-gray-800"
      x-data="{ modalAlertasAdmin: false, tabAlerta: 'todas' }"
      @keydown.escape.window="modalAlertasAdmin = false">

    <!-- SIDEBAR LATERAL -->
    <aside class="sidebar w-64 flex-shrink-0 flex flex-col justify-between py-5 px-3 text-gray-300 sticky top-0 h-screen overflow-y-auto">
        <div>
            <!-- Branding Central Box -->
            <div class="flex items-center gap-3 px-3 pb-6">
                <img src="{{ asset('images/Icono.png') }}" alt="Logo" class="w-10 h-10 object-contain">
                <div>
                    <h1 class="text-white font-extrabold text-lg leading-tight">Central <span style="color: var(--cb-primary);">Box</span></h1>
                    <span class="text-xs text-gray-400 tracking-wider">PANEL DE CONTROL</span>
                </div>
            </div>

            <!-- Menú de Navegación -->
            <!-- Menú de Navegación Reorganizado -->
            <nav class="mt-6 space-y-1 text-sm font-medium">
                
                <!-- 1. SECCIÓN: PRINCIPAL -->
                <div class="px-3 pb-2 text-[11px] font-bold tracking-wider text-gray-400 uppercase">Principal</div>
                
                <a href="{{ route('admin.dashboard') }}" class="nav-item flex items-center gap-3 px-3 py-2.5 rounded-lg transition {{ request()->routeIs('admin.dashboard') ? 'nav-item-active' : '' }}">
                    <i class="fa-solid fa-chart-pie w-5"></i> <span>Inicio</span>
                </a>

                <!-- 2. SECCIÓN: COMERCIAL & VENTAS -->
                <div class="px-3 pt-4 pb-2 text-[11px] font-bold tracking-wider text-gray-400 uppercase">Comercial & Ventas</div>
                
                <a href="{{ route('admin.ventas.create') }}" class="nav-item flex items-center gap-3 px-3 py-2.5 rounded-lg transition {{ request()->routeIs('admin.ventas.create') ? 'nav-item-active' : '' }}">
                    <i class="fa-solid fa-cart-plus w-5 text-emerald-400"></i> <span class="font-bold text-white">Nueva Venta Online</span>
                </a>

                <a href="{{ route('admin.ventas.index') }}" class="nav-item flex items-center gap-3 px-3 py-2.5 rounded-lg transition {{ request()->routeIs('admin.ventas.index') ? 'nav-item-active' : '' }}">
                    <i class="fa-solid fa-receipt w-5"></i> <span>Historial de Ventas</span>
                </a>

                <a href="{{ route('admin.reportes.index') }}" class="nav-item flex items-center gap-3 px-3 py-2.5 rounded-lg transition {{ request()->routeIs('admin.reportes.*') ? 'nav-item-active' : '' }}">
                    <i class="fa-solid fa-file-invoice-dollar w-5"></i> <span>Reporte & Ganancias</span>
                </a>

                <a href="{{ route('admin.promociones.index') }}" class="nav-item flex items-center justify-between gap-2 px-3 py-2.5 rounded-lg transition {{ request()->routeIs('admin.promociones.*') ? 'nav-item-active' : '' }}">
                    <span class="flex items-center gap-3">
                        <i class="fa-solid fa-tags w-5"></i> <span>Gestión de Promociones</span>
                    </span>
                    @if(($alertasAdmin['promociones']['total'] ?? 0) > 0)
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold" style="background: #9333ea; color: #ffffff;">
                            {{ $alertasAdmin['promociones']['total'] }}
                        </span>
                    @endif
                </a>

                <!-- 3. SECCIÓN: ADMINISTRACIÓN -->
                <div class="px-3 pt-4 pb-2 text-[11px] font-bold tracking-wider text-gray-400 uppercase">Administración</div>
                
                <!-- 3.1 ACORDEÓN DESPLEGABLE: GESTIÓN DE USUARIOS -->
                <div x-data="{ open: {{ request()->routeIs('admin.usuarios.*') ? 'true' : 'false' }} }" class="space-y-1">
                    <!-- Botón Principal (Padre: sin borde y con flecha dinámica) -->
                    <button type="button" @click="open = !open" 
                        class="w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl bg-gray-800/60 hover:bg-gray-800 text-white transition group focus:outline-none">
                        <div class="flex items-center gap-3">
                            <i class="fa-solid fa-users text-[#00C897] text-base w-5"></i>
                            <span class="font-bold text-sm tracking-wide text-white">Gestión de Usuarios</span>
                        </div>
                        <!-- Flecha dinámica: cambia automáticamente entre arriba (^) y abajo (v) -->
                        <i class="fa-solid text-xs transition-colors duration-200" 
                           :class="open ? 'fa-chevron-up text-[#00C897]' : 'fa-chevron-down text-gray-400'"></i>
                    </button>

                    <!-- Submenú Desplegable (Hijos) -->
                    <div x-show="open" x-transition.duration.200ms class="pl-6 pr-2 py-2 space-y-2.5">
                        
                        <!-- 1. Registrar Usuario -->
                        <a href="{{ route('admin.usuarios.create') }}" 
                           class="flex items-center gap-3 text-xs font-semibold py-1 px-2 rounded-lg transition {{ request()->routeIs('admin.usuarios.create') ? 'text-[#00C897] font-bold' : 'text-gray-300 hover:text-white' }}">
                            <i class="fa-solid fa-user-plus text-[#00C897] text-sm w-4"></i>
                            <span>Registrar Usuario</span>
                        </a>

                        <!-- 2. Listado de Usuarios -->
                        <a href="{{ route('admin.usuarios.index') }}" 
                           class="flex items-center gap-3 text-xs font-semibold py-1 px-2 rounded-lg transition {{ request()->routeIs('admin.usuarios.index') ? 'text-[#00C897] font-bold' : 'text-gray-300 hover:text-white' }}">
                            <i class="fa-solid fa-list-ul text-[#00C897] text-sm w-4"></i>
                            <span>Listado de Usuarios</span>
                        </a>

                    </div>
                </div>



                <!-- 3.2 ACORDEÓN DESPLEGABLE: PROVEEDORES -->
                <div x-data="{ open: {{ request()->routeIs('admin.proveedores.*') ? 'true' : 'false' }} }" class="space-y-1">
                    <!-- Botón Principal (Padre: sin borde y con flecha dinámica) -->
                    <button type="button" @click="open = !open"
                        class="w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl bg-gray-800/60 hover:bg-gray-800 text-white transition group focus:outline-none">
                        <div class="flex items-center gap-3">
                            <i class="fa-solid fa-truck-field text-[#00C897] text-base w-5"></i>
                            <span class="font-bold text-sm tracking-wide text-white">Proveedores</span>
                        </div>
                        <!-- Flecha dinámica: cambia automáticamente entre arriba (^) y abajo (v) -->
                        <i class="fa-solid text-xs transition-colors duration-200"
                           :class="open ? 'fa-chevron-up text-[#00C897]' : 'fa-chevron-down text-gray-400'"></i>
                    </button>

                    <!-- Submenú Desplegable (Hijos) -->
                    <div x-show="open" x-transition.duration.200ms class="pl-6 pr-2 py-2 space-y-2.5">

                        <!-- 1. Registrar Proveedor -->
                        <a href="{{ route('admin.proveedores.create') }}"
                           class="flex items-center gap-3 text-xs font-semibold py-1 px-2 rounded-lg transition {{ request()->routeIs('admin.proveedores.create') ? 'text-[#00C897] font-bold' : 'text-gray-300 hover:text-white' }}">
                            <i class="fa-solid fa-user-plus text-
                            [#00C897] text-sm w-4"></i>
                            <span>Registrar Proveedor</span>
                        </a>

                        <!-- 2. Listado de Proveedores -->
                        <a href="{{ route('admin.proveedores.index') }}"
                           class="flex items-center gap-3 text-xs font-semibold py-1 px-2 rounded-lg transition {{ request()->routeIs('admin.proveedores.index') ? 'text-[#00C897] font-bold' : 'text-gray-300 hover:text-white' }}">
                            <i class="fa-solid fa-list-ul text-[#00C897] text-sm w-4"></i>
                            <span>Listado de Proveedores</span>
                        </a>

                    </div>
                </div>

                <!-- 4. SECCIÓN: CATÁLOGO & STOCK -->
                <div class="px-3 pt-4 pb-2 text-[11px] font-bold tracking-wider text-gray-400 uppercase">Catálogo & Stock</div>
                
                <a href="{{ route('admin.categorias.index') }}" class="nav-item flex items-center gap-3 px-3 py-2.5 rounded-lg transition {{ request()->routeIs('admin.categorias.*') ? 'nav-item-active' : '' }}">
                    <i class="fa-solid fa-tags w-5"></i> <span>Categorías</span>
                </a>
                
                <a href="{{ route('admin.productos.index') }}" class="nav-item flex items-center gap-3 px-3 py-2.5 rounded-lg transition {{ request()->routeIs('admin.productos.*') ? 'nav-item-active' : '' }}">
                    <i class="fa-solid fa-box-open w-5"></i> <span>Productos e Insumos</span>
                </a>

                <a href="{{ route('admin.stock.index') }}" class="nav-item flex items-center gap-3 px-3 py-2.5 rounded-lg transition {{ request()->routeIs('admin.stock.*') ? 'nav-item-active' : '' }}">
                    <i class="fa-solid fa-boxes-stacked w-5"></i> <span>Gestión de Stock</span>
                </a>
                <!-- 5. SECCIÓN: CONFIGURACIÓN -->
                <div class="px-3 pt-4 pb-2 text-[11px] font-bold tracking-wider text-gray-400 uppercase">Configuración</div>

                {{-- Opción 1: Mi Perfil --}}
                <a href="{{ route('admin.perfil.index') }}"
                class="nav-item flex items-center gap-3 px-3 py-2.5 rounded-lg transition {{ request()->routeIs('admin.perfil.*') ? 'nav-item-active' : '' }}">
                    <i class="fa-solid fa-user-gear w-5"></i> <span>Mi Perfil</span>
                </a>

                {{-- Opción 2: Métodos de Pago --}}
                <a href="{{ route('admin.metodos-pago.index') }}"
                class="nav-item flex items-center gap-3 px-3 py-2.5 rounded-lg transition {{ request()->routeIs('admin.metodos-pago.*') ? 'nav-item-active' : '' }}">
                    <i class="fa-solid fa-credit-card w-5"></i> <span>Métodos de Pago</span>
                </a>
            </nav>

        </div>

        <!-- Usuario & Cerrar Sesión -->
        <div class="pt-4 border-t border-gray-700/80 flex-shrink-0 mt-6">
            <div class="flex items-center gap-3 px-3 py-2">
                <div class="w-9 h-9 rounded-full bg-emerald-500/20 text-emerald-400 font-bold flex items-center justify-center text-sm border border-emerald-500/30">
                    {{ substr(Auth::user()->nombre ?? 'A', 0, 1) }}
                </div>
                <div class="truncate text-xs">
                    <p class="font-semibold text-white truncate">{{ Auth::user()->nombre }}</p>
                    <p class="text-emerald-400 font-medium capitalize">{{ Auth::user()->rol }}</p>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}" class="mt-2">
                @csrf
                <button type="submit" class="w-full flex items-center gap-2 px-3 py-2 text-xs text-red-400 hover:bg-red-500/10 rounded-lg transition">
                    <i class="fa-solid fa-arrow-right-from-bracket"></i> Cerrar Sesión
                </button>
            </form>
        </div>
    </aside>

    <!-- ÁREA DE CONTENIDO -->
    <div class="flex-1 flex flex-col min-w-0 min-h-screen">

        <!-- BARRA SUPERIOR ADMINISTRADOR CON CAMPANA DE ALERTAS -->
        <header class="admin-topbar no-print">
            <div class="flex items-center gap-3 min-w-0">
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                    Sistema en línea
                </span>
                <span class="hidden sm:inline text-xs font-semibold text-gray-500 truncate">
                    @yield('titulo', 'Panel Administrativo')
                </span>
            </div>

            <div class="flex items-center gap-3">
                <button type="button"
                        @click="modalAlertasAdmin = true"
                        class="admin-bell-btn"
                        title="Centro de alertas (Inventario, Ventas, Promociones y Sistema)"
                        aria-label="Abrir centro de alertas">
                    <i class="fa-regular fa-bell text-base"></i>
                    @if($alertasAdmin['totalGeneral'] > 0)
                        <span class="admin-bell-badge">
                            {{ $alertasAdmin['totalGeneral'] > 99 ? '99+' : $alertasAdmin['totalGeneral'] }}
                        </span>
                    @endif
                </button>

                <div class="hidden sm:flex items-center gap-2 pl-3 border-l border-gray-200">
                    <span class="w-8 h-8 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 font-black text-xs flex items-center justify-center">
                        {{ strtoupper(substr(Auth::user()->nombre ?? 'A', 0, 1)) }}
                    </span>
                    <div class="leading-tight">
                        <p class="text-xs font-bold text-gray-800">{{ Auth::user()->nombre ?? 'Admin' }}</p>
                        <p class="text-[10px] font-semibold text-emerald-600 uppercase">Administrador</p>
                    </div>
                </div>
            </div>
        </header>

        <!-- ALERTA GLOBAL FLASH (Éxito o Error) -->
        <main class="flex-1 p-8 py-6">
            @if(session('success'))
                <div class="mb-6 p-4 bg-emerald-50 border-l-4 border-emerald-500 text-emerald-800 rounded shadow-sm flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <i class="fa-solid fa-circle-check text-emerald-600 text-lg"></i>
                        <span class="text-sm font-medium">{{ session('success') }}</span>
                    </div>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 text-red-800 rounded shadow-sm flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <i class="fa-solid fa-triangle-exclamation text-red-600 text-lg"></i>
                        <span class="text-sm font-medium">{{ session('error') }}</span>
                    </div>
                </div>
            @endif

            @yield('contenido')
        </main>
    </div>

    <!-- MODAL CENTRO DE ALERTAS DEL ADMINISTRADOR -->
    <div x-show="modalAlertasAdmin"
         x-transition.opacity
         @click.self="modalAlertasAdmin = false"
         class="no-print fixed inset-0 z-50 flex items-center justify-center p-4"
         style="display: none; background: rgba(15, 23, 42, 0.60); backdrop-filter: blur(6px); -webkit-backdrop-filter: blur(6px);"
         role="dialog"
         aria-modal="true"
         aria-labelledby="modalAlertasAdminTitulo">
        <div x-show="modalAlertasAdmin"
             x-transition
             class="bg-white overflow-hidden flex flex-col"
             style="width: 100%; max-width: 780px; max-height: 88vh; margin: 0 auto; border-radius: 24px; border: 1px solid #cbd5e1; box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.42);">

            <!-- Cabecera -->
            <div class="px-6 py-5 flex items-center justify-between gap-4"
                 style="background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%); color: #ffffff;">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-11 h-11 rounded-2xl flex items-center justify-center text-white text-lg flex-shrink-0"
                         style="background: linear-gradient(135deg, #00C897 0%, #009e77 100%);">
                        <i class="fa-solid fa-bell"></i>
                    </div>
                    <div class="min-w-0">
                        <div class="flex items-center gap-2 flex-wrap">
                            <h2 id="modalAlertasAdminTitulo" class="text-lg font-extrabold text-white">
                                Centro de Alertas del Sistema
                            </h2>
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-extrabold"
                                  style="background: rgba(0, 200, 151, 0.18); color: #6ee7b7; border: 1px solid rgba(0, 200, 151, 0.35);">
                                {{ $alertasAdmin['totalGeneral'] }} {{ $alertasAdmin['totalGeneral'] === 1 ? 'alerta' : 'alertas' }}
                            </span>
                        </div>
                        <p class="text-xs text-gray-300 mt-0.5">
                            Monitoreo de inventario, ventas, promociones solicitadas por vendedores y fallos del sistema
                        </p>
                    </div>
                </div>

                <button type="button"
                        @click="modalAlertasAdmin = false"
                        class="w-9 h-9 rounded-full flex items-center justify-center cursor-pointer flex-shrink-0"
                        style="background: rgba(255, 255, 255, 0.14); color: #ffffff; border: 1px solid rgba(255, 255, 255, 0.22);"
                        aria-label="Cerrar centro de alertas">
                    <i class="fa-solid fa-xmark text-sm"></i>
                </button>
            </div>

            <!-- Pestañas de filtro -->
            <div class="px-6 py-3 flex flex-wrap items-center gap-2 bg-gray-50 border-b border-gray-200">
                <button type="button" @click="tabAlerta = 'todas'"
                        :class="tabAlerta === 'todas' ? 'admin-alert-tab admin-alert-tab--active' : 'admin-alert-tab'">
                    Todas ({{ $alertasAdmin['totalGeneral'] }})
                </button>
                <button type="button" @click="tabAlerta = 'promociones'"
                        :class="tabAlerta === 'promociones' ? 'admin-alert-tab admin-alert-tab--active' : 'admin-alert-tab'">
                    Promociones ({{ $alertasAdmin['promociones']['total'] }})
                </button>
                <button type="button" @click="tabAlerta = 'inventario'"
                        :class="tabAlerta === 'inventario' ? 'admin-alert-tab admin-alert-tab--active' : 'admin-alert-tab'">
                    Inventario ({{ $alertasAdmin['inventario']['total'] }})
                </button>
                <button type="button" @click="tabAlerta = 'ventas'"
                        :class="tabAlerta === 'ventas' ? 'admin-alert-tab admin-alert-tab--active' : 'admin-alert-tab'">
                    Ventas ({{ $alertasAdmin['ventas']['total'] }})
                </button>
                <button type="button" @click="tabAlerta = 'sistema'"
                        :class="tabAlerta === 'sistema' ? 'admin-alert-tab admin-alert-tab--active' : 'admin-alert-tab'">
                    Sistema ({{ $alertasAdmin['sistema']['total'] }})
                </button>
            </div>

            <!-- Contenido scrollable -->
            <div class="p-6 overflow-y-auto space-y-5">

                {{-- 1. PROMOCIONES SOLICITADAS POR VENDEDORES --}}
                <section x-show="tabAlerta === 'todas' || tabAlerta === 'promociones'" class="space-y-3">
                    <div class="flex items-center justify-between">
                        <h3 class="text-xs font-extrabold uppercase tracking-wider text-gray-700 flex items-center gap-2">
                            <i class="fa-solid fa-tags text-purple-600"></i>
                            Promociones solicitadas por vendedores ({{ $alertasAdmin['promociones']['total'] }})
                        </h3>
                        <a href="{{ route('admin.promociones.index') }}" class="text-xs font-bold text-[#009e77] hover:underline">
                            Ver gestión completa →
                        </a>
                    </div>

                    @forelse($alertasAdmin['promociones']['solicitudes'] as $promoSol)
                        <div class="p-4 rounded-2xl border border-purple-200 bg-purple-50/40 flex flex-wrap items-center justify-between gap-4">
                            <div class="min-w-0 space-y-1">
                                <div class="flex items-center gap-2 flex-wrap">
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase bg-purple-600 text-white">
                                        -{{ number_format($promoSol->descuento, 0) }}% OFF
                                    </span>
                                    <span class="text-xs font-extrabold text-gray-900">{{ $promoSol->nombre }}</span>
                                    <span class="text-[11px] font-semibold text-purple-700">
                                        · {{ $promoSol->producto->nombre ?? 'Producto' }}
                                    </span>
                                </div>
                                @if($promoSol->descripcion)
                                    <p class="text-xs text-gray-600">{{ $promoSol->descripcion }}</p>
                                @endif
                                <p class="text-[11px] text-gray-500">
                                    Solicitado por: <strong>{{ $promoSol->solicitante->nombre ?? 'Vendedor' }}</strong>
                                    · Vigencia: {{ $promoSol->fecha_inicio }} → {{ $promoSol->fecha_fin }}
                                </p>
                            </div>

                            <div class="flex items-center gap-2 flex-shrink-0">
                                <form method="POST" action="{{ route('admin.promociones.aprobar', $promoSol->id) }}" class="m-0">
                                    @csrf
                                    <button type="submit"
                                            class="px-3.5 py-2 rounded-xl text-xs font-extrabold text-white cursor-pointer"
                                            style="background: #00C897;">
                                        <i class="fa-solid fa-check"></i> Aprobar
                                    </button>
                                </form>

                                <form method="POST" action="{{ route('admin.promociones.rechazar', $promoSol->id) }}" class="m-0">
                                    @csrf
                                    <button type="submit"
                                            class="px-3.5 py-2 rounded-xl text-xs font-extrabold cursor-pointer bg-red-50 text-red-700 border border-red-200 hover:bg-red-100">
                                        <i class="fa-solid fa-xmark"></i> Rechazar
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <div class="p-3.5 rounded-2xl border border-gray-200 bg-gray-50 text-xs text-gray-500 flex items-center gap-2">
                            <i class="fa-solid fa-circle-check text-emerald-500"></i>
                            <span>No hay solicitudes de promoción pendientes por aprobar.</span>
                        </div>
                    @endforelse
                </section>

                {{-- 2. ALERTAS DE INVENTARIO --}}
                <section x-show="tabAlerta === 'todas' || tabAlerta === 'inventario'" class="space-y-3">
                    <div class="flex items-center justify-between">
                        <h3 class="text-xs font-extrabold uppercase tracking-wider text-gray-700 flex items-center gap-2">
                            <i class="fa-solid fa-boxes-stacked text-amber-600"></i>
                            Alertas de inventario ({{ $alertasAdmin['inventario']['total'] }})
                        </h3>
                        <a href="{{ route('admin.stock.index') }}" class="text-xs font-bold text-[#009e77] hover:underline">
                            Gestionar stock →
                        </a>
                    </div>

                    @forelse($alertasAdmin['inventario']['productos'] as $prodAlert)
                        <div class="p-3.5 rounded-2xl border {{ $prodAlert->stock <= 0 ? 'border-red-200 bg-red-50/50' : 'border-amber-200 bg-amber-50/50' }} flex items-center justify-between gap-3">
                            <div>
                                <p class="text-xs font-extrabold text-gray-900">{{ $prodAlert->nombre }}</p>
                                <p class="text-[11px] text-gray-500">
                                    Categoría: {{ $prodAlert->categoria->nombre ?? 'General' }} · Stock mínimo: {{ $prodAlert->stock_minimo }} uds
                                </p>
                            </div>
                            <span class="px-2.5 py-1 rounded-full text-[11px] font-extrabold {{ $prodAlert->stock <= 0 ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-800' }}">
                                {{ $prodAlert->stock <= 0 ? 'Agotado (0)' : $prodAlert->stock . ' disponibles' }}
                            </span>
                        </div>
                    @empty
                        <div class="p-3.5 rounded-2xl border border-gray-200 bg-gray-50 text-xs text-gray-500 flex items-center gap-2">
                            <i class="fa-solid fa-circle-check text-emerald-500"></i>
                            <span>Inventario óptimo: todos los productos activos están sobre el stock mínimo.</span>
                        </div>
                    @endforelse
                </section>

                {{-- 3. ALERTAS DE VENTAS --}}
                <section x-show="tabAlerta === 'todas' || tabAlerta === 'ventas'" class="space-y-3">
                    <div class="flex items-center justify-between">
                        <h3 class="text-xs font-extrabold uppercase tracking-wider text-gray-700 flex items-center gap-2">
                            <i class="fa-solid fa-receipt text-blue-600"></i>
                            Alertas de ventas y pedidos ({{ $alertasAdmin['ventas']['total'] }})
                        </h3>
                        <a href="{{ route('admin.ventas.index') }}" class="text-xs font-bold text-[#009e77] hover:underline">
                            Ver historial →
                        </a>
                    </div>

                    @if($alertasAdmin['ventas']['pendientes']->isEmpty() && $alertasAdmin['ventas']['canceladas']->isEmpty())
                        <div class="p-3.5 rounded-2xl border border-gray-200 bg-gray-50 text-xs text-gray-500 flex items-center gap-2">
                            <i class="fa-solid fa-circle-check text-emerald-500"></i>
                            <span>Sin pedidos online por preparar ni cancelaciones recientes.</span>
                        </div>
                    @else
                        @foreach($alertasAdmin['ventas']['pendientes'] as $vtaPend)
                            <div class="p-3.5 rounded-2xl border border-blue-200 bg-blue-50/40 flex items-center justify-between gap-3">
                                <div>
                                    <p class="text-xs font-extrabold text-gray-900">
                                        Pedido online #{{ $vtaPend->id_venta }} pendiente de aviso de recogida
                                    </p>
                                    <p class="text-[11px] text-gray-500">
                                        Cliente: {{ $vtaPend->cliente->nombre ?? 'Cliente' }} · Total: $ {{ number_format($vtaPend->total, 0, ',', '.') }}
                                    </p>
                                </div>
                                <a href="{{ route('admin.ventas.show', $vtaPend->id_venta) }}"
                                   class="px-3 py-1 rounded-xl text-[11px] font-bold bg-blue-100 text-blue-700 hover:bg-blue-200">
                                    Ver factura
                                </a>
                            </div>
                        @endforeach

                        @foreach($alertasAdmin['ventas']['canceladas'] as $vtaCanc)
                            <div class="p-3.5 rounded-2xl border border-red-200 bg-red-50/40 flex items-center justify-between gap-3">
                                <div>
                                    <p class="text-xs font-extrabold text-red-900">
                                        Pedido #{{ $vtaCanc->id_venta }} cancelado
                                    </p>
                                    <p class="text-[11px] text-red-700">
                                        Cliente: {{ $vtaCanc->cliente->nombre ?? 'Cliente' }}
                                        @if($vtaCanc->motivo_cancelacion)
                                            · Motivo: {{ $vtaCanc->motivo_cancelacion }}
                                        @endif
                                    </p>
                                </div>
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold uppercase bg-red-100 text-red-700">
                                    Cancelado
                                </span>
                            </div>
                        @endforeach
                    @endif
                </section>

                {{-- 4. FALLOS Y SALUD DEL SISTEMA --}}
                <section x-show="tabAlerta === 'todas' || tabAlerta === 'sistema'" class="space-y-3">
                    <div class="flex items-center justify-between">
                        <h3 class="text-xs font-extrabold uppercase tracking-wider text-gray-700 flex items-center gap-2">
                            <i class="fa-solid fa-server text-red-600"></i>
                            Fallos y salud del sistema ({{ $alertasAdmin['sistema']['total'] }})
                        </h3>
                    </div>

                    @forelse($alertasAdmin['sistema']['incidencias'] as $inc)
                        <div class="p-3.5 rounded-2xl border {{ $inc['tipo'] === 'error' ? 'border-red-200 bg-red-50/50' : 'border-amber-200 bg-amber-50/50' }} space-y-1">
                            <div class="flex items-center justify-between gap-2">
                                <p class="text-xs font-extrabold {{ $inc['tipo'] === 'error' ? 'text-red-900' : 'text-amber-900' }}">
                                    <i class="fa-solid fa-triangle-exclamation mr-1"></i>
                                    {{ $inc['titulo'] }}
                                </p>
                                @if($inc['fecha'])
                                    <span class="text-[10px] font-semibold text-gray-500">{{ $inc['fecha'] }}</span>
                                @endif
                            </div>
                            <p class="text-[11px] {{ $inc['tipo'] === 'error' ? 'text-red-700' : 'text-amber-800' }} break-words">
                                {{ $inc['detalle'] }}
                            </p>
                        </div>
                    @empty
                        <div class="p-3.5 rounded-2xl border border-emerald-200 bg-emerald-50/60 text-xs text-emerald-800 flex items-center gap-2">
                            <i class="fa-solid fa-shield-halved text-emerald-600"></i>
                            <span>Sistema saludable: no se detectaron fallos recientes ni problemas de configuración.</span>
                        </div>
                    @endforelse
                </section>

            </div>

            <!-- Pie -->
            <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 flex items-center justify-between gap-3">
                <span class="text-xs text-gray-500">
                    Actualizado en tiempo real al cargar el panel
                </span>
                <button type="button"
                        @click="modalAlertasAdmin = false"
                        class="px-5 py-2 rounded-xl text-xs font-bold bg-white border border-gray-300 text-gray-700 hover:bg-gray-100 cursor-pointer">
                    Cerrar
                </button>
            </div>
        </div>
    </div>

    @stack('scripts')
</body>
</html>