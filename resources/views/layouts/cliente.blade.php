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
        :root {
            --cb-primary: #00C897;
            --cb-navy: #1a1a2e;
            --cb-bg: #f8fafc;
        }
        body { font-family: 'Inter', sans-serif; background-color: var(--cb-bg); }
        .sidebar { background-color: var(--cb-navy); min-height: 100vh; }
        .nav-active { background: rgba(0, 200, 151, 0.15); border-left: 4px solid var(--cb-primary); color: var(--cb-primary) !important; font-weight: 700; }
        .nav-link:hover { background: rgba(255, 255, 255, 0.05); color: #fff; }
        .sidebar-brand-title { font-size: 22px; line-height: 1.2; }
        .sidebar-section-title { font-size: 12px; }
        .sidebar nav a { font-size: 15.5px; }
        .sidebar nav a i { font-size: 16px; }
    </style>
</head>
<body class="flex antialiased text-gray-800">

    <!-- 1. BARRA LATERAL EXCLUSIVA PARA EL CLIENTE -->
    <aside class="sidebar w-64 flex-shrink-0 flex flex-col justify-between py-6 px-4 text-gray-300 sticky top-0 h-screen overflow-y-auto">
        <div>
            <!-- Branding -->
            <div class="flex items-center gap-3 px-3 pb-6 border-b border-gray-700/60">
                <img src="{{ asset('images/Icono.png') }}" alt="Logo" class="w-10 h-10 object-contain">
                <div>
                    <h1 class="sidebar-brand-title text-white font-black">Central <span style="color: var(--cb-primary);">Box</span></h1>
                    <span class="text-[10px] text-emerald-400 font-bold uppercase tracking-wider"></span>
                </div>
            </div>

            <!-- Navegación del Cliente -->
                        <nav class="mt-6 space-y-1.5">
                <div class="sidebar-section-title px-3 pb-2 font-black tracking-wider text-gray-400 uppercase">Principal</div>

                <a href="{{ route('cliente.dashboard') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('cliente.dashboard') ? 'nav-active text-white' : 'nav-link text-gray-400 hover:text-white' }}">
                    <i class="fa-solid fa-house w-5"></i> <span>Mi Resumen</span>
                </a>

                <div class="sidebar-section-title px-3 pt-5 pb-2 font-black tracking-wider text-gray-400 uppercase">Compras</div>

                <a href="{{ route('cliente.compras.index') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('cliente.compras.*') ? 'nav-active text-white' : 'nav-link text-gray-400 hover:text-white' }}">
                    <i class="fa-solid fa-bag-shopping w-5"></i> <span>Mis compras</span>
                </a>

                <a href="{{ route('cliente.catalogo.index') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('cliente.catalogo.*') ? 'nav-active text-white' : 'nav-link text-gray-400 hover:text-white' }}">
                    <i class="fa-solid fa-table-cells w-5"></i> <span>Catálogo</span>
                </a>

                <a href="{{ route('cliente.promociones.index') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('cliente.promociones.*') ? 'nav-active text-white' : 'nav-link text-gray-400 hover:text-white' }}">
                    <i class="fa-solid fa-tag w-5"></i> <span>Promociones</span>
                </a>

                <a href="{{ route('cliente.lealtad.index') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('cliente.lealtad.*') ? 'nav-active text-white' : 'nav-link text-gray-400 hover:text-white' }}">
                    <i class="fa-solid fa-star w-5"></i> <span>Puntos de lealtad</span>
                </a>

                <div class="sidebar-section-title px-3 pt-5 pb-2 font-black tracking-wider text-gray-400 uppercase">Cuentas de pago</div>

                <a href="{{ route('cliente.metodos-pago.index') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('cliente.metodos-pago.*') ? 'nav-active text-white' : 'nav-link text-gray-400 hover:text-white' }}">
                    <i class="fa-solid fa-credit-card w-5"></i> <span>Métodos de pago</span>
                </a>

                <div class="sidebar-section-title px-3 pt-5 pb-2 font-black tracking-wider text-gray-400 uppercase">Mi Cuenta</div>

                <a href="{{ route('cliente.perfil.index') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('cliente.perfil.*') ? 'nav-active text-white' : 'nav-link text-gray-400 hover:text-white' }}">
                    <i class="fa-solid fa-user-gear w-5"></i> <span>Mi perfil</span>
                </a>
            </nav>
        </div>

        <!-- Usuario & Cerrar Sesión -->
        <div class="pt-4 border-t border-gray-700/60">
            <div class="flex items-center gap-3 px-3 py-2 bg-white/5 rounded-xl">
                <div class="w-9 h-9 rounded-full bg-emerald-500/20 text-emerald-400 font-black flex items-center justify-center text-sm border border-emerald-500/30">
                    {{ strtoupper(substr(Auth::user()->nombre ?? 'C', 0, 1)) }}
                </div>
                <div class="truncate">
                    <p class="font-bold text-white truncate" style="font-size: 14px;">{{ Auth::user()->nombre }}</p>
                    <p class="text-emerald-400 font-medium" style="font-size: 12px;">Cliente Verificado</p>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}" class="mt-3">
                @csrf
                <button type="submit" class="w-full flex items-center justify-center gap-2 px-3 py-2 font-bold text-red-400 hover:bg-red-500/10 rounded-xl transition cursor-pointer" style="font-size: 13px;">
                    <i class="fa-solid fa-arrow-right-from-bracket"></i> Cerrar Sesión
                </button>
            </form>
        </div>
    </aside>

    <!-- 2. ÁREA DE CONTENIDO PRINCIPAL -->
    <div class="flex-1 flex flex-col min-w-0 min-h-screen">

        <!-- Cuerpo Dinámico -->
        <main class="flex-1 space-y-6 w-full" style="padding: 20px 32px 32px 32px;">
            @if(session('success'))
                <div class="p-4 bg-emerald-50 border-l-4 border-emerald-500 text-emerald-800 rounded-xl shadow-sm flex items-center gap-3">
                    <i class="fa-solid fa-circle-check text-emerald-600 text-lg"></i>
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

    @stack('scripts')
</body>
</html>