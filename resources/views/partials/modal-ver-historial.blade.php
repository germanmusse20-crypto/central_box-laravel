<style>
    /* Fondo oscuro translúcido con desenfoque */
    .hist-modal-backdrop {
        position: fixed;
        inset: 0;
        z-index: 9996;
        background: rgba(4, 18, 46, 0.72);
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
        padding: 20px;
        align-items: center;
        justify-content: center;
    }

    /* Caja principal bonita y con bordes redondeados */
    .hist-modal-card {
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

    @keyframes animarFondoHistorial {
        from { opacity: 0; backdrop-filter: blur(0px); }
        to { opacity: 1; backdrop-filter: blur(8px); }
    }

    /* Aparece transparente desde arriba hasta quedar nítida en la mitad de la pantalla */
    @keyframes animarHistorialArribaCentro {
        0% {
            opacity: 0;
            transform: translateY(-40vh) scale(0.92);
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

    #modalVerHistorial.animar-historial {
        animation: animarFondoHistorial 350ms ease-out both;
    }

    #modalVerHistorial.animar-historial .hist-modal-card {
        animation: animarHistorialArribaCentro 500ms cubic-bezier(0.16, 1, 0.3, 1) both;
    }

    @media (prefers-reduced-motion: reduce) {
        #modalVerHistorial.animar-historial,
        #modalVerHistorial.animar-historial .hist-modal-card {
            animation: none !important;
        }
    }

    .hist-pill {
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
    .hist-pill:hover {
        background: #e6f0fe;
        color: #09254f;
    }
    .hist-pill-active {
        background: linear-gradient(135deg, #2196ff 0%, #0b61da 100%);
        border-color: #0b61da;
        color: #ffffff;
        box-shadow: 0 6px 14px -4px rgba(11, 97, 218, 0.42);
    }
    .hist-pill-active:hover {
        background: linear-gradient(135deg, #33a1ff 0%, #0d6be8 100%);
        border-color: #0d6be8;
        color: #ffffff;
    }
    .hist-badge-ok {
        background: #e8f3ff;
        color: #0b58ca;
        border: 1px solid #bdd9fc;
    }
    .hist-badge-pendiente {
        background: #fffbeb;
        color: #d97706;
        border: 1px solid #fde68a;
    }
    .hist-badge-cancelada {
        background: #fef2f2;
        color: #dc2626;
        border: 1px solid #fecaca;
    }
</style>

<div id="modalVerHistorial"
     class="hist-modal-backdrop hidden"
     role="dialog" aria-modal="true" aria-labelledby="modalHistorialTitulo"
     onclick="if (event.target === this) cerrarModalHistorial()">

    <div class="hist-modal-card" x-data="historialEmpleado()" onclick="event.stopPropagation()">

        {{-- CABECERA DEL MODAL --}}
        <div class="emp-modal-head flex flex-col sm:flex-row sm:items-center justify-between gap-4 px-6 py-5">
            <div class="flex items-center gap-3">
                <div class="w-11 h-11 rounded-2xl emp-icon-box-blue flex items-center justify-center text-lg flex-shrink-0">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                </div>
                <div>
                    <div class="flex items-center gap-2 text-xs font-bold uppercase tracking-wider mb-0.5" style="color: var(--emp-modal-sub, #63cbff);">
                        Transacciones Comerciales
                    </div>
                    <h2 id="modalHistorialTitulo" class="text-2xl font-black text-white leading-tight">
                        Historial de <span style="color: var(--emp-modal-highlight, #59c9ff);">Ventas</span>
                    </h2>
                    <p class="text-xs mt-0.5" style="color: rgba(226, 238, 255, 0.85);">
                        Busca tus ventas registradas, filtra por estado y consulta cada comprobante emitido.
                    </p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <a href="{{ route('empleado.ventas.index') }}" class="emp-btn-glass">
                    <i class="fa-solid fa-up-right-from-square text-xs"></i> Vista completa
                </a>

                <button type="button" onclick="cerrarModalHistorial(); abrirModalPos();" class="emp-btn-primary">
                    <i class="fa-solid fa-cart-plus"></i> Nueva venta
                </button>

                <button type="button" onclick="cerrarModalHistorial()" title="Cerrar" class="emp-modal-close">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>
        </div>

        {{-- CUERPO CON SCROLL INTERNO --}}
        <div class="p-6 overflow-y-auto space-y-6" style="background: var(--emp-modal-body, #f2f7ff);">

            {{-- 1. MINI KPIS DEL HISTORIAL --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <div class="bg-white p-5 rounded-2xl border shadow-xs flex items-center justify-between" style="border-color: var(--emp-surface-border, #cce0fa);">
                    <div>
                        <span class="block text-xs font-bold text-gray-500 uppercase tracking-wider">Ventas registradas</span>
                        <p class="text-2xl font-black text-gray-900 mt-1">{{ $ventasHistorial->count() }}</p>
                    </div>
                    <div class="w-11 h-11 rounded-xl emp-icon-box-blue flex items-center justify-center text-lg">
                        <i class="fa-solid fa-receipt"></i>
                    </div>
                </div>

                <div class="bg-white p-5 rounded-2xl border shadow-xs flex items-center justify-between" style="border-color: #bce8ce; background: linear-gradient(135deg, #f6fdf9 0%, #eaf9f0 100%);">
                    <div>
                        <span class="block text-xs font-bold text-gray-500 uppercase tracking-wider">Total facturado</span>
                        <p class="text-2xl font-black mt-1" style="color: var(--emp-accent-strong, #0b61da);">$ {{ number_format($ventasHistorial->sum('total'), 0, ',', '.') }}</p>
                    </div>
                    <div class="w-11 h-11 rounded-xl flex items-center justify-center text-lg" style="background: #d7f3e3; color: #0b5d37;">
                        <i class="fa-solid fa-sack-dollar"></i>
                    </div>
                </div>

                <div class="bg-white p-5 rounded-2xl border shadow-xs flex items-center justify-between" style="border-color: #f5dab0; background: linear-gradient(135deg, #fffcf6 0%, #fef5e5 100%);">
                    <div>
                        <span class="block text-xs font-bold text-gray-500 uppercase tracking-wider">IVA recaudado</span>
                        <p class="text-2xl font-black text-gray-900 mt-1">$ {{ number_format($ventasHistorial->sum('iva_monto'), 0, ',', '.') }}</p>
                    </div>
                    <div class="w-11 h-11 rounded-xl flex items-center justify-center text-lg" style="background: #fcebd0; color: #964700;">
                        <i class="fa-solid fa-file-invoice-dollar"></i>
                    </div>
                </div>
            </div>

            {{-- 2. BUSCADOR Y FILTRO POR ESTADO --}}
            <div class="bg-white p-5 rounded-2xl border shadow-sm space-y-4" style="border-color: var(--emp-surface-border, #d5e4fa);">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div class="flex-1 flex items-center gap-3 bg-gray-50 border border-gray-200 rounded-xl px-4 py-2.5">
                        <i class="fa-solid fa-magnifying-glass text-gray-400 text-sm"></i>
                        <input type="text" x-model="busqueda" placeholder="Buscar por # factura, cliente o canal..."
                               class="w-full bg-transparent border-0 p-0 text-sm focus:ring-0 text-gray-800 placeholder-gray-400">
                        <button type="button" x-show="busqueda.length > 0" @click="busqueda = ''"
                                class="text-xs font-bold text-gray-400 hover:text-gray-700 cursor-pointer">
                            Limpiar
                        </button>
                    </div>

                    <div class="text-xs font-semibold text-gray-500">
                        Mostrando <strong class="text-gray-900" x-text="totalVisibles()"></strong> de {{ $ventasHistorial->count() }} ventas
                    </div>
                </div>

                @if($estadosVentas->isNotEmpty())
                    <div class="flex flex-wrap items-center gap-2">
                        <button type="button" @click="estadoFiltro = 'todos'"
                                :class="estadoFiltro === 'todos' ? 'hist-pill hist-pill-active' : 'hist-pill'">
                            Todos los estados
                        </button>

                        @foreach($estadosVentas as $estado)
                            <button type="button" @click="estadoFiltro = '{{ $estado }}'"
                                    :class="estadoFiltro === '{{ $estado }}' ? 'hist-pill hist-pill-active' : 'hist-pill'">
                                {{ ucfirst($estado) }}
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- 3. TABLA DEL HISTORIAL DE VENTAS --}}
            @if($ventasHistorial->isEmpty())
                <div class="bg-white p-12 rounded-2xl border border-gray-100 shadow-sm text-center text-gray-400">
                    <i class="fa-solid fa-receipt text-3xl mb-2 opacity-40"></i>
                    <h3 class="text-base font-bold text-gray-800">No has registrado ventas aún</h3>
                    <p class="text-xs text-gray-500 mt-1">Tus ventas aparecerán aquí apenas proceses tu primera factura.</p>
                </div>
            @else
                <div class="bg-white rounded-2xl border shadow-sm overflow-hidden" style="border-color: var(--emp-surface-border, #d5e4fa);">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm text-gray-600">
                            <thead class="emp-table-head text-xs font-bold uppercase tracking-wider">
                                <tr>
                                    <th class="py-4 px-5">Factura</th>
                                    <th class="py-4 px-5">Fecha & Hora</th>
                                    <th class="py-4 px-5">Cliente</th>
                                    <th class="py-4 px-5 text-center">Ítems</th>
                                    <th class="py-4 px-5">Subtotal</th>
                                    <th class="py-4 px-5">IVA</th>
                                    <th class="py-4 px-5">Total</th>
                                    <th class="py-4 px-5 text-center">Estado</th>
                                    <th class="py-4 px-5 text-center">Comprobante</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach($ventasHistorial as $vta)
                                    @php
                                        $estadoLower = mb_strtolower((string) $vta->estado);
                                        $badgeEstado = match ($estadoLower) {
                                            'cancelada', 'cancelado', 'anulada' => 'hist-badge-cancelada',
                                            'pendiente' => 'hist-badge-pendiente',
                                            default => 'hist-badge-ok',
                                        };
                                    @endphp

                                    <tr x-show="coincide({{ $vta->id_venta }})" class="hover:bg-gray-50/50 transition">
                                        <td class="py-3.5 px-5 font-black text-gray-900">#{{ $vta->id_venta }}</td>
                                        <td class="py-3.5 px-5 text-xs text-gray-400">{{ $vta->fecha }}</td>
                                        <td class="py-3.5 px-5">
                                            <p class="font-semibold text-gray-800 text-xs">{{ $vta->cliente->nombre ?? 'Consumidor Final' }}</p>
                                            <span class="text-[10px] text-gray-400 capitalize">{{ $vta->tipo_venta ?? 'online' }}</span>
                                        </td>
                                        <td class="py-3.5 px-5 text-center text-xs font-bold text-gray-700">{{ $vta->detalles_count ?? 0 }}</td>
                                        <td class="py-3.5 px-5 text-xs text-gray-500">$ {{ number_format($vta->subtotal, 0, ',', '.') }}</td>
                                        <td class="py-3.5 px-5 text-xs text-gray-500">$ {{ number_format($vta->iva_monto, 0, ',', '.') }}</td>
                                        <td class="emp-hist-total py-3.5 px-5 font-black text-xs" style="color: var(--emp-accent-strong, #0b61da);">$ {{ number_format($vta->total, 0, ',', '.') }}</td>
                                        <td class="py-3.5 px-5 text-center">
                                            <span class="px-2.5 py-1 text-[11px] font-bold rounded-full capitalize {{ $badgeEstado }}">
                                                {{ $vta->estado }}
                                            </span>
                                        </td>
                                        <td class="py-3.5 px-5 text-center">
                                            <a href="{{ route('empleado.ventas.show', $vta->id_venta) }}"
                                               class="emp-btn-soft emp-btn-soft-sm">
                                                <i class="fa-solid fa-file-invoice"></i> Ver Recibo
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div x-show="totalVisibles() === 0" class="p-10 text-center text-gray-400 border-t border-gray-100">
                        <i class="fa-solid fa-magnifying-glass text-2xl mb-2 opacity-40"></i>
                        <p class="text-sm font-bold text-gray-800">Sin ventas que coincidan con el filtro</p>
                        <button type="button" @click="busqueda = ''; estadoFiltro = 'todos'"
                                class="emp-btn-soft mt-3">
                            Limpiar filtros
                        </button>
                    </div>
                </div>
            @endif

        </div>

    </div>
</div>

@push('scripts')
<script>
    function abrirModalHistorial() {
        const modal = document.getElementById('modalVerHistorial');
        if (!modal) {
            return;
        }
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        modal.classList.remove('animar-historial');
        void modal.offsetWidth;
        modal.classList.add('animar-historial');
        document.body.style.overflow = 'hidden';
    }

    function cerrarModalHistorial() {
        const modal = document.getElementById('modalVerHistorial');
        if (!modal) {
            return;
        }
        modal.classList.add('hidden');
        modal.classList.remove('flex', 'animar-historial');
        document.body.style.overflow = '';
    }

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            cerrarModalHistorial();
        }
    });

    function historialEmpleado() {
        return {
            busqueda: '',
            estadoFiltro: 'todos',
            historialMeta: @json($historialMeta),
            filtradosIds() {
                const termino = this.busqueda.trim().toLowerCase();
                return this.historialMeta
                    .filter((item) => {
                        const coincideTexto = !termino || item.texto.includes(termino);
                        const coincideEstado = this.estadoFiltro === 'todos' || item.estado === this.estadoFiltro;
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
