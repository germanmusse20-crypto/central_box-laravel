<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Cuenta - Central Box</title>
    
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
    </style>
</head>
<body class="flex antialiased text-gray-800">

    <!-- 1. BARRA LATERAL EXCLUSIVA PARA EL CLIENTE -->
    <aside class="sidebar w-64 flex-shrink-0 flex flex-col justify-between py-6 px-4 text-gray-300">
        <div>
            <!-- Branding -->
            <div class="flex items-center gap-3 px-3 pb-6 border-b border-gray-700/60">
                <img src="{{ asset('images/Icono.png') }}" alt="Logo" class="w-10 h-10 object-contain">
                <div>
                    <h1 class="text-white font-black text-lg leading-tight">Central <span style="color: var(--cb-primary);">Box</span></h1>
                    <span class="text-[10px] text-emerald-400 font-bold uppercase tracking-wider">Mi Espacio Personal</span>
                </div>
            </div>

            <!-- Navegación del Cliente -->
            <nav class="mt-6 space-y-1.5 text-sm">
                <div class="px-3 pb-2 text-[10px] font-black tracking-wider text-gray-400 uppercase">Principal</div>
                
                <a href="{{ route('dashboard') }}" class="nav-active flex items-center gap-3 px-3 py-2.5 rounded-xl transition text-white">
                    <i class="fa-solid fa-house w-5"></i> <span>Mi Resumen</span>
                </a>

                <a href="{{ url('/') }}" class="nav-link flex items-center gap-3 px-3 py-2.5 rounded-xl transition text-gray-400 hover:text-white">
                    <i class="fa-solid fa-shop w-5 text-emerald-400"></i> <span>Ir a la Tienda</span>
                </a>

                <div class="px-3 pt-5 pb-2 text-[10px] font-black tracking-wider text-gray-400 uppercase">Mi Cuenta</div>

                <a href="{{ route('profile.edit') }}" class="nav-link flex items-center gap-3 px-3 py-2.5 rounded-xl transition text-gray-400 hover:text-white">
                    <i class="fa-solid fa-user-gear w-5"></i> <span>Mis Datos & Dirección</span>
                </a>
            </nav>
        </div>

        <!-- Usuario & Cerrar Sesión -->
        <div class="pt-4 border-t border-gray-700/60">
            <div class="flex items-center gap-3 px-3 py-2 bg-white/5 rounded-xl">
                <div class="w-9 h-9 rounded-full bg-emerald-500/20 text-emerald-400 font-black flex items-center justify-center text-sm border border-emerald-500/30">
                    {{ substr(Auth::user()->nombre ?? 'C', 0, 1) }}
                </div>
                <div class="truncate text-xs">
                    <p class="font-bold text-white truncate">{{ Auth::user()->nombre }}</p>
                    <p class="text-emerald-400 text-[11px] font-medium">Cliente Verificado</p>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}" class="mt-3">
                @csrf
                <button type="submit" class="w-full flex items-center justify-center gap-2 px-3 py-2 text-xs font-bold text-red-400 hover:bg-red-500/10 rounded-xl transition">
                    <i class="fa-solid fa-arrow-right-from-bracket"></i> Cerrar Sesión
                </button>
            </form>
        </div>
    </aside>

    <!-- 2. CONTENIDO PRINCIPAL: DASHBOARD DEL CLIENTE -->
    <div class="flex-1 flex flex-col min-w-0 min-h-screen">
        
        <!-- Header Superior -->
        <header class="bg-white border-b border-gray-100 h-16 flex items-center justify-between px-8 sticky top-0 z-10 shadow-xs">
            <h2 class="text-base font-black text-gray-800">Panel de Control del Cliente</h2>
            <div class="flex items-center gap-3">
                <a href="{{ url('/') }}" class="inline-flex items-center gap-2 bg-emerald-50 hover:bg-[#00C897] text-emerald-700 hover:text-white text-xs font-bold py-2 px-4 rounded-xl transition">
                    <i class="fa-solid fa-cart-shopping"></i> Explorar Catálogo
                </a>
            </div>
        </header>

        <!-- Cuerpo del Dashboard -->
        <main class="flex-1 p-8 space-y-6 max-w-7xl">

            <!-- BANNER DE BIENVENIDA -->
            <div class="relative overflow-hidden p-8 rounded-3xl bg-gradient-to-r from-emerald-800 via-[#064e3b] to-gray-900 text-white shadow-lg">
                <div class="relative z-10 flex flex-col sm:flex-row sm:items-center justify-between gap-6">
                    <div>
                        <span class="inline-block px-3 py-1 rounded-full bg-white/10 backdrop-blur-md text-emerald-200 text-[11px] font-extrabold uppercase tracking-wider mb-2">
                            CENTRAL BOX SHOPPER
                        </span>
                        <h1 class="text-2xl sm:text-3xl font-black tracking-tight text-white">
                            ¡Hola, {{ Auth::user()->nombre }}! 👋
                        </h1>
                        <p class="text-emerald-100 text-xs sm:text-sm mt-1 max-w-lg opacity-90">
                            Desde aquí puedes revisar tus pedidos recientes, verificar tus comprobantes y mantener al día tu información de entrega.
                        </p>
                    </div>
                    <a href="{{ url('/') }}" class="inline-flex items-center gap-2 bg-[#00C897] hover:bg-[#009e77] text-white font-bold text-xs py-3 px-5 rounded-xl shadow-md transition transform hover:-translate-y-0.5">
                        <i class="fa-solid fa-bag-shopping"></i> Seguir Comprando
                    </a>
                </div>
            </div>

            <!-- FILA DE 3 KPIS PARA EL CLIENTE -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- KPI 1 -->
                <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-xs flex items-center justify-between">
                    <div>
                        <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">Compras Realizadas</span>
                        <h3 class="text-2xl font-black text-gray-900 mt-1">{{ count($misCompras?? []) }} pedidos</h3>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-emerald-50 text-[#00C897] flex items-center justify-center text-xl">
                        <i class="fa-solid fa-receipt"></i>
                    </div>
                </div>

                <!-- KPI 2 -->
                <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-xs flex items-center justify-between">
                    <div>
                        <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">Total Comprado</span>
                        <h3 class="text-2xl font-black text-emerald-600 mt-1">$ {{ number_format($totalGastado ?? 0, 0, ',', '.') }}</h3>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-emerald-50 text-[#00C897] flex items-center justify-center text-xl">
                        <i class="fa-solid fa-wallet"></i>
                    </div>
                </div>

                <!-- KPI 3: Dirección -->
                <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-xs flex items-center justify-between">
                    <div class="truncate mr-2">
                        <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">Dirección de Entrega</span>
                        <h3 class="text-xs font-bold text-gray-800 mt-1 truncate">{{ Auth::user()->direccion ?? 'Sin dirección guardada' }}</h3>
                        <p class="text-[11px] text-gray-400">Tel: {{ Auth::user()->telefono ?? 'N/A' }}</p>
                    </div>
                    <a href="{{ route('profile.edit') }}" class="w-10 h-10 rounded-xl bg-gray-50 hover:bg-emerald-50 text-gray-500 hover:text-emerald-600 flex items-center justify-center text-sm transition" title="Editar Dirección">
                        <i class="fa-solid fa-pen-to-square"></i>
                    </a>
                </div>
            </div>

            <!-- TABLA DE HISTORIAL DE COMPRAS RECIENTES -->
            <div class="bg-white rounded-2xl border border-gray-100 shadow-xs overflow-hidden">
                <div class="p-6 border-b border-gray-100 flex items-center justify-between">
                    <div>
                        <h3 class="text-base font-black text-gray-900">Mis Pedidos Recientes</h3>
                        <p class="text-xs text-gray-400 mt-0.5">Historial y estado de tus compras en Central Box</p>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs text-gray-600">
                        <thead class="bg-gray-50/70 text-gray-700 font-bold uppercase tracking-wider border-b border-gray-100">
                            <tr>
                                <th class="py-4 px-6">Factura</th>
                                <th class="py-4 px-6">Fecha</th>
                                <th class="py-4 px-6">Tipo</th>
                                <th class="py-4 px-6">Total</th>
                                <th class="py-4 px-6 text-center">Estado</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($misCompras as $vta)
                                <tr class="hover:bg-gray-50/50 transition">
                                    <td class="py-4 px-6 font-black text-gray-900">#{{ $vta->id_venta }}</td>
                                    <td class="py-4 px-6 text-gray-400">{{ $vta->fecha }}</td>
                                    <td class="py-4 px-6 capitalize font-medium">{{ $vta->tipo_venta }}</td>
                                    <td class="py-4 px-6 font-black text-gray-900">$ {{ number_format($vta->total, 0, ',', '.') }}</td>
                                    <td class="py-4 px-6 text-center">
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase {{ $vta->estado === 'pagado' ? 'bg-emerald-50 text-emerald-600 border border-emerald-200' : 'bg-amber-50 text-amber-600 border border-amber-200' }}">
                                            {{ $vta->estado }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-12 text-center text-gray-400">
                                        <i class="fa-solid fa-basket-shopping text-3xl mb-2 text-gray-200 block"></i>
                                        Aún no has realizado ninguna compra en Central Box.<br>
                                        <a href="{{ url('/') }}" class="text-emerald-600 font-bold hover:underline mt-1 inline-block">¡Explorar productos ahora!</a>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </main>
    </div>

</body>
</html>