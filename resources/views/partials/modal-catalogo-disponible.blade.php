<style>
    /* Fondo oscuro translúcido con desenfoque */
    .catalogo-modal-backdrop {
        position: fixed;
        inset: 0;
        z-index: 9998;
        background: rgba(15, 23, 42, 0.65);
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
        padding: 20px;
        align-items: center;
        justify-content: center;
    }

    /* Caja principal bonita y con bordes redondeados */
    .catalogo-modal-card {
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

    @keyframes animarFondoCatalogo {
        from { opacity: 0; backdrop-filter: blur(0px); }
        to { opacity: 1; backdrop-filter: blur(8px); }
    }

    /* Aparece transparente desde el lateral derecho hasta quedar nítida en la mitad de la pantalla */
    @keyframes animarCatalogoDerechaCentro {
        0% {
            opacity: 0;
            transform: translateX(45vw) scale(0.92);
            filter: blur(10px);
        }
        60% {
            opacity: 0.75;
            filter: blur(2px);
        }
        100% {
            opacity: 1;
            transform: translateX(0) scale(1);
            filter: blur(0px);
        }
    }

    #modalCatalogoDisponible.animar-catalogo {
        animation: animarFondoCatalogo 350ms ease-out both;
    }

    #modalCatalogoDisponible.animar-catalogo .catalogo-modal-card {
        animation: animarCatalogoDerechaCentro 500ms cubic-bezier(0.16, 1, 0.3, 1) both;
    }

    @media (prefers-reduced-motion: reduce) {
        #modalCatalogoDisponible.animar-catalogo,
        #modalCatalogoDisponible.animar-catalogo .catalogo-modal-card {
            animation: none !important;
        }
    }
</style>

<div id="modalCatalogoDisponible"
     class="catalogo-modal-backdrop hidden"
     role="dialog" aria-modal="true" aria-labelledby="modalCatalogoTitulo"
     onclick="if (event.target === this) cerrarModalCatalogo()">

    <div class="catalogo-modal-card" onclick="event.stopPropagation()">

        {{-- CABECERA DEL MODAL --}}
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 px-6 py-5 border-b border-gray-100 bg-gradient-to-r from-emerald-50/70 via-white to-white">
            <div>
                <div class="flex items-center gap-2 text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">
                    <i class="fa-solid fa-table-cells text-[#00C897]"></i> Catálogo Disponible
                </div>
                <h2 id="modalCatalogoTitulo" class="text-2xl font-black text-gray-900">Productos disponibles para la venta</h2>
                <p class="text-xs text-gray-500 mt-0.5">
                    Consulta precios, categorías, promociones vigentes y unidades reales en stock.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <a href="{{ route('empleado.catalogo.index') }}"
                   class="inline-flex items-center gap-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-bold py-2.5 px-4 rounded-xl transition">
                    <i class="fa-solid fa-up-right-from-square text-xs"></i> Vista completa
                </a>

                <button type="button" onclick="cerrarModalCatalogo(); abrirModalPos();"
                        class="inline-flex items-center gap-2 bg-[#00C897] hover:bg-[#009e77] text-white text-sm font-bold py-2.5 px-4 rounded-xl transition shadow-md shadow-emerald-500/20 cursor-pointer">
                    <i class="fa-solid fa-cart-plus"></i> Nueva venta
                </button>

                <button type="button" onclick="cerrarModalCatalogo()" title="Cerrar"
                        class="w-10 h-10 rounded-xl bg-gray-100 hover:bg-red-50 text-gray-500 hover:text-red-600 flex items-center justify-center transition cursor-pointer">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>
        </div>

        {{-- CUERPO CON SCROLL INTERNO --}}
        <div class="p-6 overflow-y-auto bg-gray-50/40">
            @include('partials.catalogo-disponible-contenido')
        </div>

    </div>
</div>

@push('scripts')
<script>
    function abrirModalCatalogo() {
        const modal = document.getElementById('modalCatalogoDisponible');
        if (!modal) {
            return;
        }
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        modal.classList.remove('animar-catalogo');
        void modal.offsetWidth;
        modal.classList.add('animar-catalogo');
        document.body.style.overflow = 'hidden';
    }

    function cerrarModalCatalogo() {
        const modal = document.getElementById('modalCatalogoDisponible');
        if (!modal) {
            return;
        }
        modal.classList.add('hidden');
        modal.classList.remove('flex', 'animar-catalogo');
        document.body.style.overflow = '';
    }

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            cerrarModalCatalogo();
        }
    });
</script>
@endpush
