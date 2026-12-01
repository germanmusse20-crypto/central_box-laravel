<style>
    /* Fondo oscuro translúcido con desenfoque */
    .hist-modal-backdrop {
        position: fixed;
        inset: 0;
        z-index: 9996;
        background: rgba(15, 23, 42, 0.65);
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
        border: 1px solid rgba(226, 232, 240, 0.9);
        box-shadow: 0 25px 60px -15px rgba(15, 23, 42, 0.45);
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
        border: 1px solid #e2e8f0;
        background: #f8fafc;
        color: #475569;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    .hist-pill:hover {
        background: #f1f5f9;
        color: #0f172a;
    }
    .hist-pill-active {
        background: #00C897;
        border-color: #00C897;
        color: #ffffff;
    }
    .hist-pill-active:hover {
        background: #009e77;
        border-color: #009e77;
        color: #ffffff;
    }
    .hist-badge-ok {
        background: #ecfdf5;
        color: #047857;
        border: 1px solid #a7f3d0;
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
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 px-6 py-5 border-b border-gray-100 bg-gradient-to-r from-emerald-50/70 via-white to-white">
            <div>
                <div class="flex items-center gap-2 text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">
                    <i class="fa-solid fa-clock-rotate-left text-[#00C897]"></i> Transacciones Comerciales
                </div>
                <h2 id="modalHistorialTitulo" class="text-2xl font-black text-gray-900">Historial de Ventas</h2>
                <p class="text-xs text-gray-500 mt-0.5">
                    Busca tus ventas registradas, filtra por estado y consulta cada comprobante emitido.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <a href="{{ route('empleado.ventas.index') }}"
                   class="inline-flex items-center gap-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-bold py-2.5 px-4 rounded-xl transition">
                    <i class="fa-solid fa-up-right-from-square text-xs"></i> Vista completa
                </a>

                <button type="button" onclick="cerrarModalHistorial(); abrirModalPos();"
                        class="inline-flex items-center gap-2 bg-[#00C897] hover:bg-[#009e77] text-white text-sm font-bold py-2.5 px-4 rounded-xl transition shadow-md shadow-emerald-500/20 cursor-pointer">
                    <i class="fa-solid fa-cart-plus"></i> Nueva venta
                </button>

                <button type="button" onclick="cerrarModalHistorial()" title="Cerrar"
                        class="w-10 h-10 rounded-xl bg-gray-100 hover:bg-red-50 text-gray-500 hover:text-red-600 flex items-center justify-center transition cursor-pointer">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>
        </div>

        {{-- CUERPO CON SCROLL INTERNO --}}
        <div class="p-6 overflow-y-auto bg-gray-50/40 space-y-6">

            {{-- 1. MINI KPIS DEL HISTORIAL --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-xs flex items-center justify-between">
                    <div>
                        <span class="block text-xs font-bold text-gray-400 uppercase tracking-wider">Ventas registradas</span>
                        <p class="text-2xl font-black text-gray-900 mt-1">{{ $ventasHistorial->count() }}</p>
                    </div>
                    <div class="w-11 h-11 rounded-xl bg-emerald-50 text-[#00C897] flex items-center justify-center text-lg">
                        <i class="fa-solid fa-receipt"></i>
                    </div>
                </div>

                <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-xs flex items-center justify-between">
                    <div>
                        <span class="block text-xs font-bold text-gray-400 uppercase tracking-wider">Total facturado</span>
                        <p class="text-2xl font-black text-[#00C897] mt-1">$ {{ number_format($ventasHistorial->sum('total'), 0, ',', '.') }}</p>
                    </div>
                    <div class="w-11 h-11 rounded-xl bg-emerald-50 text-[#00C897] flex items-center justify-center text-lg">
                        <i class="fa-solid fa-sack-dollar"></i>
                    </div>
                </div>

                <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-xs flex items-center justify-between">
                    <div>
                        <span class="block text-xs font-bold text-gray-400 uppercase tracking-wider">IVA recaudado</span>
                        <p class="text-2xl font-black text-gray-900 mt-1">$ {{ number_format($ventasHistorial->sum('iva_monto'), 0, ',', '.') }}</p>
                    </div>
                    <div class="w-11 h-11 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-lg">
                        <i class="fa-solid fa-file-invoice-dollar"></i>
                    </div>
                </div>
            </div>

            {{-- 2. BUSCADOR Y FILTRO POR ESTADO --}}
            <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm space-y-4">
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
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm text-gray-600">
                            <thead class="bg-gray-50/70 text-gray-700 text-xs font-bold uppercase tracking-wider border-b border-gray-100">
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
                                        <td class="py-3.5 px-5 font-black text-[#00C897] text-xs">$ {{ number_format($vta->total, 0, ',', '.') }}</td>
                                        <td class="py-3.5 px-5 text-center">
                                            <span class="px-2.5 py-1 text-[11px] font-bold rounded-full capitalize {{ $badgeEstado }}">
                                                {{ $vta->estado }}
                                            </span>
                                        </td>
                                        <td class="py-3.5 px-5 text-center">
                                            <a href="{{ route('empleado.ventas.show', $vta->id_venta) }}"
                                               class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-gray-100 hover:bg-emerald-50 hover:text-emerald-700 text-gray-700 rounded-lg text-xs font-bold transition">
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
                                class="mt-3 inline-flex items-center gap-2 bg-emerald-50 hover:bg-[#00C897] text-emerald-700 hover:text-white text-xs font-bold py-2 px-4 rounded-xl transition cursor-pointer">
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
