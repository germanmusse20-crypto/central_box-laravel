<style>
    /* Fondo oscuro translúcido con desenfoque */
    .stock-modal-backdrop {
        position: fixed;
        inset: 0;
        z-index: 9997;
        background: rgba(4, 18, 46, 0.72);
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
        padding: 20px;
        align-items: center;
        justify-content: center;
    }

    /* Caja principal bonita y con bordes redondeados */
    .stock-modal-card {
        width: 100%;
        max-width: 1120px;
        max-height: 90vh;
        background: #ffffff;
        border-radius: 28px;
        border: 1px solid #cce0fa;
        box-shadow: 0 28px 65px -15px rgba(4, 21, 52, 0.58);
        display: flex;
        flex-direction: column;
        overflow: hidden;
    }

    @keyframes animarFondoStock {
        from { opacity: 0; backdrop-filter: blur(0px); }
        to { opacity: 1; backdrop-filter: blur(8px); }
    }

    /* Aparece transparente desde abajo hasta quedar nítida en la mitad de la pantalla */
    @keyframes animarStockAbajoCentro {
        0% {
            opacity: 0;
            transform: translateY(40vh) scale(0.92);
            filter: blur(10px);
        }
        60% {
            opacity: 0.75;
            filter: blur(2px);
        }
        100% {
            opacity: 1;
            transform: translateY(0) scale(1);
            filter: blur(0px);
        }
    }

    #modalControlarStock.animar-stock {
        animation: animarFondoStock 350ms ease-out both;
    }

    #modalControlarStock.animar-stock .stock-modal-card {
        animation: animarStockAbajoCentro 500ms cubic-bezier(0.16, 1, 0.3, 1) both;
    }

    @media (prefers-reduced-motion: reduce) {
        #modalControlarStock.animar-stock,
        #modalControlarStock.animar-stock .stock-modal-card {
            animation: none !important;
        }
    }

    .stock-pill {
        padding: 6px 14px;
        border-radius: 9999px;
        font-size: 12px;
        font-weight: 700;
        border: 1px solid #d5e4fa;
        background: #f4f8ff;
        color: #365278;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    .stock-pill:hover {
        background: #e6f0fe;
        color: #09254f;
    }
    .stock-pill-active {
        background: linear-gradient(135deg, #2196ff 0%, #0b61da 100%);
        border-color: #0b61da;
        color: #ffffff;
        box-shadow: 0 6px 14px -4px rgba(11, 97, 218, 0.42);
    }
    .stock-pill-active:hover {
        background: linear-gradient(135deg, #33a1ff 0%, #0d6be8 100%);
        border-color: #0d6be8;
        color: #ffffff;
    }
    .stock-tab {
        padding: 8px 16px;
        border-radius: 12px;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.2s ease;
        border: 1px solid transparent;
    }
    .stock-tab-active {
        background: linear-gradient(135deg, #061838 0%, #0b4da3 100%);
        color: #ffffff;
        box-shadow: 0 6px 14px -4px rgba(7, 38, 89, 0.36);
    }
    .stock-tab-idle {
        background: #eef4fd;
        color: #365278;
    }
    .stock-tab-idle:hover {
        background: #dfecfc;
        color: #09254f;
    }
    .stock-badge-agotado {
        background: #fef2f2;
        color: #dc2626;
        border: 1px solid #fecaca;
    }
    .stock-badge-critico {
        background: #fffbeb;
        color: #d97706;
        border: 1px solid #fde68a;
    }
    .stock-badge-optimo {
        background: #e8f3ff;
        color: #0b58ca;
        border: 1px solid #bdd9fc;
    }
</style>

<div id="modalControlarStock"
     class="stock-modal-backdrop hidden"
     role="dialog" aria-modal="true" aria-labelledby="modalStockTitulo"
     onclick="if (event.target === this) cerrarModalStock()">

    <div class="stock-modal-card" x-data="stockEmpleado()" onclick="event.stopPropagation()">

        {{-- CABECERA DEL MODAL --}}
        <div class="emp-modal-head flex flex-col sm:flex-row sm:items-center justify-between gap-4 px-6 py-5">
            <div class="flex items-center gap-3">
                <div class="w-11 h-11 rounded-2xl emp-icon-box-blue flex items-center justify-center text-lg flex-shrink-0">
                    <i class="fa-solid fa-boxes-stacked"></i>
                </div>
                <div>
                    <div class="flex items-center gap-2 text-xs font-bold uppercase tracking-wider mb-0.5" style="color: var(--emp-modal-sub, #63cbff);">
                        Control de Existencias
                    </div>
                    <h2 id="modalStockTitulo" class="text-2xl font-black text-white leading-tight">
                        Controlar Stock <span style="color: var(--emp-modal-highlight, #59c9ff);">e Inventario</span>
                    </h2>
                    <p class="text-xs mt-0.5" style="color: rgba(226, 238, 255, 0.85);">
                        Detecta faltantes, productos en nivel mínimo de reposición y movimientos recientes del Kardex.
                    </p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <a href="{{ route('empleado.stock.index') }}" class="emp-btn-glass">
                    <i class="fa-solid fa-up-right-from-square text-xs"></i> Vista completa
                </a>

                <button type="button" onclick="cerrarModalStock()" title="Cerrar" class="emp-modal-close">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>
        </div>

        {{-- CUERPO CON SCROLL INTERNO --}}
        <div class="p-6 overflow-y-auto space-y-6" style="background: var(--emp-modal-body, #f2f7ff);">

            {{-- 1. MINI KPIS INTERACTIVOS (DETECTAR FALTANTES Y REPOSICIÓN) --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <button type="button" @click="vista = 'existencias'; estadoFiltro = 'agotado'"
                        class="bg-white p-5 rounded-2xl border border-red-200 shadow-xs hover:shadow-md transition flex items-center justify-between text-left cursor-pointer">
                    <div>
                        <span class="block text-xs font-bold text-red-600 uppercase tracking-wider">Agotados (Faltantes)</span>
                        <p class="text-2xl font-black text-gray-900 mt-1">{{ $conteoAgotados }}</p>
                        <span class="text-[11px] text-gray-400">Stock en 0 unidades</span>
                    </div>
                    <div class="w-11 h-11 rounded-xl bg-red-50 text-red-600 flex items-center justify-center text-lg">
                        <i class="fa-solid fa-triangle-exclamation"></i>
                    </div>
                </button>

                <button type="button" @click="vista = 'existencias'; estadoFiltro = 'critico'"
                        class="bg-white p-5 rounded-2xl border shadow-xs hover:shadow-md transition flex items-center justify-between text-left cursor-pointer" style="border-color: #f5dab0; background: linear-gradient(135deg, #fffcf6 0%, #fef5e5 100%);">
                    <div>
                        <span class="block text-xs font-bold text-amber-600 uppercase tracking-wider">Por Reponer (Crítico)</span>
                        <p class="text-2xl font-black text-gray-900 mt-1">{{ $conteoCriticos }}</p>
                        <span class="text-[11px] text-gray-500">En o bajo el mínimo</span>
                    </div>
                    <div class="w-11 h-11 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-lg">
                        <i class="fa-solid fa-bell"></i>
                    </div>
                </button>

                <button type="button" @click="vista = 'existencias'; estadoFiltro = 'optimo'"
                        class="emp-kpi-card emp-kpi-blue bg-white p-5 rounded-2xl border shadow-xs hover:shadow-md transition flex items-center justify-between text-left cursor-pointer" style="border-color: var(--emp-surface-border, #cce0fa);">
                    <div>
                        <span class="block text-xs font-bold uppercase tracking-wider" style="color: var(--emp-accent-strong, #0b58ca);">Stock Óptimo</span>
                        <p class="text-2xl font-black text-gray-900 mt-1">{{ $conteoOptimos }}</p>
                        <span class="text-[11px] text-gray-500">Sobre el stock mínimo</span>
                    </div>
                    <div class="w-11 h-11 rounded-xl emp-icon-box-blue flex items-center justify-center text-lg">
                        <i class="fa-solid fa-circle-check"></i>
                    </div>
                </button>
            </div>

            {{-- 2. PESTAÑAS Y FILTROS --}}
            <div class="bg-white p-5 rounded-2xl border shadow-sm space-y-4" style="border-color: var(--emp-surface-border, #d5e4fa);">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div class="flex flex-wrap items-center gap-2">
                        <button type="button" @click="vista = 'existencias'"
                                :class="vista === 'existencias' ? 'stock-tab stock-tab-active' : 'stock-tab stock-tab-idle'">
                            <i class="fa-solid fa-boxes-stacked mr-1.5"></i> Existencias ({{ $productosStock->count() }})
                        </button>

                        <button type="button" @click="vista = 'kardex'"
                                :class="vista === 'kardex' ? 'stock-tab stock-tab-active' : 'stock-tab stock-tab-idle'">
                            <i class="fa-solid fa-clock-rotate-left mr-1.5"></i> Auditoría Kardex ({{ $movimientosStock->count() }})
                        </button>
                    </div>

                    <div x-show="vista === 'existencias'" class="text-xs font-semibold text-gray-500">
                        Mostrando <strong class="text-gray-900" x-text="totalVisibles()"></strong> de {{ $productosStock->count() }} productos
                    </div>
                </div>

                <div x-show="vista === 'existencias'" class="space-y-3 pt-2 border-t border-gray-100">
                    <div class="flex items-center gap-3 bg-gray-50 border border-gray-200 rounded-xl px-4 py-2.5">
                        <i class="fa-solid fa-magnifying-glass text-gray-400 text-sm"></i>
                        <input type="text" x-model="busqueda" placeholder="Buscar producto o categoría para revisar su stock..."
                               class="w-full bg-transparent border-0 p-0 text-sm focus:ring-0 text-gray-800 placeholder-gray-400">
                        <button type="button" x-show="busqueda.length > 0" @click="busqueda = ''"
                                class="text-xs font-bold text-gray-400 hover:text-gray-700 cursor-pointer">
                            Limpiar
                        </button>
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        <button type="button" @click="estadoFiltro = 'todos'"
                                :class="estadoFiltro === 'todos' ? 'stock-pill stock-pill-active' : 'stock-pill'">
                            Todos ({{ $productosStock->count() }})
                        </button>
                        <button type="button" @click="estadoFiltro = 'agotado'"
                                :class="estadoFiltro === 'agotado' ? 'stock-pill stock-pill-active' : 'stock-pill'">
                            Agotados ({{ $conteoAgotados }})
                        </button>
                        <button type="button" @click="estadoFiltro = 'critico'"
                                :class="estadoFiltro === 'critico' ? 'stock-pill stock-pill-active' : 'stock-pill'">
                            Reposición / Crítico ({{ $conteoCriticos }})
                        </button>
                        <button type="button" @click="estadoFiltro = 'optimo'"
                                :class="estadoFiltro === 'optimo' ? 'stock-pill stock-pill-active' : 'stock-pill'">
                            Óptimo ({{ $conteoOptimos }})
                        </button>
                    </div>
                </div>
            </div>

            {{-- 3. VISTA EXISTENCIAS POR PRODUCTO --}}
            <div x-show="vista === 'existencias'">
                @if($productosStock->isEmpty())
                    <div class="bg-white p-12 rounded-2xl border border-gray-100 shadow-sm text-center text-gray-400">
                        <i class="fa-solid fa-boxes-stacked text-3xl mb-2 opacity-40"></i>
                        <h3 class="text-base font-bold text-gray-800">No hay productos registrados</h3>
                        <p class="text-xs text-gray-500 mt-1">Cuando se registren productos en el inventario aparecerán aquí.</p>
                    </div>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                        @foreach($productosStock as $prod)
                            @php
                                $imagenUrl = null;
                                if ($prod->imagen) {
                                    if (file_exists(public_path('storage/' . $prod->imagen))) {
                                        $imagenUrl = asset('storage/' . $prod->imagen);
                                    } elseif (file_exists(public_path('images/' . $prod->imagen))) {
                                        $imagenUrl = asset('images/' . $prod->imagen);
                                    }
                                }

                                $esAgotado = $prod->stock <= 0;
                                $esCritico = !$esAgotado && ($prod->stock <= $prod->stock_minimo);
                                $badgeClass = $esAgotado ? 'stock-badge-agotado' : ($esCritico ? 'stock-badge-critico' : 'stock-badge-optimo');
                                $etiquetaEstado = $esAgotado ? 'Agotado (0 uds)' : ($esCritico ? 'Reponer: ' . $prod->stock . ' uds' : 'Óptimo: ' . $prod->stock . ' uds');
                                $referenciaMax = max((int) $prod->stock_minimo * 2, 10);
                                $porcentajeBarra = min(100, (int) round(($prod->stock / $referenciaMax) * 100));
                                $colorBarra = $esAgotado ? '#dc2626' : ($esCritico ? '#d97706' : 'var(--emp-accent-strong, #0b61da)');
                            @endphp

                            <article x-show="coincide({{ $prod->id }})"
                                     class="bg-white p-5 rounded-2xl border {{ $esAgotado ? 'border-red-200' : '' }} shadow-sm flex flex-col justify-between space-y-4" style="{{ $esAgotado ? '' : 'border-color: var(--emp-surface-border, #d5e4fa);' }}">
                                <div>
                                    <div class="flex items-start justify-between gap-2 mb-3">
                                        <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">
                                            {{ $prod->categoria->nombre ?? 'General' }}
                                        </span>
                                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-extrabold {{ $badgeClass }}">
                                            {{ $etiquetaEstado }}
                                        </span>
                                    </div>

                                    <div class="flex items-center gap-3">
                                        <div class="w-12 h-12 rounded-xl bg-gray-50 border border-gray-100 overflow-hidden flex-shrink-0 flex items-center justify-center">
                                            @if($imagenUrl)
                                                <img src="{{ $imagenUrl }}" alt="{{ $prod->nombre }}" class="w-full h-full object-cover">
                                            @else
                                                <i class="fa-solid fa-box text-gray-300 text-lg"></i>
                                            @endif
                                        </div>
                                        <div class="min-w-0">
                                            <h3 class="text-sm font-extrabold text-gray-900 truncate">{{ $prod->nombre }}</h3>
                                            <p class="text-[11px] text-gray-500 mt-0.5">
                                                Mínimo sugerido: <strong class="text-gray-800">{{ $prod->stock_minimo }} uds</strong>
                                                @if(!$prod->activo)
                                                    <span class="ml-1 text-red-600 font-bold">• Inactivo</span>
                                                @endif
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                <div class="space-y-2">
                                    <div style="width: 100%; height: 6px; background: #f1f5f9; border-radius: 9999px; overflow: hidden;">
                                        <div style="width: {{ $porcentajeBarra }}%; height: 100%; background: {{ $colorBarra }}; border-radius: 9999px;"></div>
                                    </div>

                                    <div class="pt-2 border-t border-gray-100 flex items-center justify-between text-[11px]">
                                        @if($esAgotado || $esCritico)
                                            <span class="font-bold {{ $esAgotado ? 'text-red-600' : 'text-amber-600' }}">
                                                <i class="fa-solid fa-circle-exclamation mr-1"></i> Solicitar reposición a Admin
                                            </span>
                                        @else
                                            <span class="font-semibold" style="color: var(--emp-accent-strong, #0b58ca);">
                                                <i class="fa-solid fa-check mr-1"></i> Nivel adecuado
                                            </span>
                                        @endif
                                        <span class="text-gray-400">Solo consulta</span>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    <div x-show="totalVisibles() === 0"
                         class="bg-white p-10 rounded-2xl border shadow-sm text-center text-gray-400" style="border-color: var(--emp-surface-border, #d5e4fa);">
                        <i class="fa-solid fa-magnifying-glass text-3xl mb-2 opacity-40"></i>
                        <h3 class="text-sm font-bold text-gray-800">Sin productos en este filtro</h3>
                        <p class="text-xs text-gray-500 mt-1">Prueba cambiando el texto de búsqueda o seleccionando Todos.</p>
                        <button type="button" @click="busqueda = ''; estadoFiltro = 'todos'"
                                class="emp-btn-soft mt-4">
                            Ver todos los productos
                        </button>
                    </div>
                @endif
            </div>

            {{-- 4. VISTA AUDITORÍA KARDEX --}}
            <div x-show="vista === 'kardex'" class="bg-white rounded-2xl border shadow-sm overflow-hidden" style="border-color: var(--emp-surface-border, #d5e4fa);">
                <div class="p-5 border-b border-gray-100">
                    <h3 class="font-bold text-gray-900 text-base">Auditoría de Movimientos Recientes</h3>
                    <p class="text-xs text-gray-500">Últimas entradas, salidas por venta y ajustes registrados en el sistema.</p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm text-gray-600">
                        <thead class="emp-table-head text-xs font-bold uppercase tracking-wider">
                            <tr>
                                <th class="py-3.5 px-5">Fecha & Hora</th>
                                <th class="py-3.5 px-5">Producto</th>
                                <th class="py-3.5 px-5">Tipo</th>
                                <th class="py-3.5 px-5 text-center">Cantidad</th>
                                <th class="py-3.5 px-5 text-center">Stock Anterior → Nuevo</th>
                                <th class="py-3.5 px-5">Motivo</th>
                                <th class="py-3.5 px-5">Responsable</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($movimientosStock as $mov)
                                <tr class="hover:bg-gray-50/50 transition">
                                    <td class="py-3.5 px-5 text-xs text-gray-400">{{ $mov->created_at }}</td>
                                    <td class="py-3.5 px-5 font-bold text-gray-800">{{ $mov->producto->nombre ?? 'Producto eliminado' }}</td>
                                    <td class="py-3.5 px-5">
                                        @if($mov->tipo === 'entrada')
                                            <span class="px-2 py-0.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-700">Entrada</span>
                                        @elseif($mov->tipo === 'salida')
                                            <span class="px-2 py-0.5 rounded-full text-xs font-bold bg-red-50 text-red-600">Salida</span>
                                        @else
                                            <span class="px-2 py-0.5 rounded-full text-xs font-bold bg-blue-50 text-blue-600">Ajuste</span>
                                        @endif
                                    </td>
                                    <td class="py-3.5 px-5 text-center font-black text-gray-900">{{ $mov->cantidad }}</td>
                                    <td class="py-3.5 px-5 text-center text-xs font-semibold text-gray-500">
                                        {{ $mov->stock_anterior }} → <strong class="text-gray-900">{{ $mov->stock_nuevo }}</strong>
                                    </td>
                                    <td class="py-3.5 px-5 text-xs text-gray-600">{{ $mov->motivo ?? 'Sin motivo especificado' }}</td>
                                    <td class="py-3.5 px-5 text-xs font-medium text-gray-800">{{ $mov->usuario->nombre ?? 'Sistema' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="py-8 text-center text-gray-400">No hay movimientos registrados.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>

    </div>
</div>

@push('scripts')
<script>
    function abrirModalStock() {
        const modal = document.getElementById('modalControlarStock');
        if (!modal) {
            return;
        }
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        modal.classList.remove('animar-stock');
        void modal.offsetWidth;
        modal.classList.add('animar-stock');
        document.body.style.overflow = 'hidden';
    }

    function cerrarModalStock() {
        const modal = document.getElementById('modalControlarStock');
        if (!modal) {
            return;
        }
        modal.classList.add('hidden');
        modal.classList.remove('flex', 'animar-stock');
        document.body.style.overflow = '';
    }

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            cerrarModalStock();
        }
    });

    function stockEmpleado() {
        return {
            vista: 'existencias',
            busqueda: '',
            estadoFiltro: 'todos',
            stockMeta: @json($stockMeta),
            filtradosIds() {
                const termino = this.busqueda.trim().toLowerCase();
                return this.stockMeta
                    .filter((item) => {
                        const coincideTexto = !termino || item.texto.includes(termino);
                        const coincideEstado = this.estadoFiltro === 'todos' || item.estado_stock === this.estadoFiltro;
                        return coincideTexto && coincideEstado;
                    })
                    .map((item) => item.id);
            },
            coincide(id) {
                return this.filtradosIds().includes(id);
            },
            totalVisibles() {
                return this.filtradosIds().length;
            }
        };
    }
</script>
@endpush
