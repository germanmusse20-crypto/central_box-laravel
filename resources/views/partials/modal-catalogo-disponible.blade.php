<style>
    /* Fondo oscuro translúcido con desenfoque */
    .catalogo-modal-backdrop {
        position: fixed;
        inset: 0;
        z-index: 9998;
        background: rgba(4, 18, 46, 0.72);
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
        border: 1px solid #cce0fa;
        box-shadow: 0 28px 65px -15px rgba(4, 21, 52, 0.58);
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
        <div class="emp-modal-head flex flex-col sm:flex-row sm:items-center justify-between gap-4 px-6 py-5">
            <div class="flex items-center gap-3">
                <div class="w-11 h-11 rounded-2xl emp-icon-box-blue flex items-center justify-center text-lg flex-shrink-0">
                    <i class="fa-solid fa-table-cells"></i>
                </div>
                <div>
                    <div class="flex items-center gap-2 text-xs font-bold uppercase tracking-wider mb-0.5" style="color: var(--emp-modal-sub, #63cbff);">
                        Catálogo Disponible
                    </div>
                    <h2 id="modalCatalogoTitulo" class="text-2xl font-black text-white leading-tight">
                        Productos disponibles <span style="color: var(--emp-modal-highlight, #59c9ff);">para la venta</span>
                    </h2>
                    <p class="text-xs mt-0.5" style="color: rgba(226, 238, 255, 0.85);">
                        Consulta precios, categorías, promociones vigentes y unidades reales en stock.
                    </p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <a href="{{ route('empleado.catalogo.index') }}" class="emp-btn-glass">
                    <i class="fa-solid fa-up-right-from-square text-xs"></i> Vista completa
                </a>

                <button type="button" onclick="cerrarModalCatalogo(); abrirModalPos();" class="emp-btn-primary">
                    <i class="fa-solid fa-cart-plus"></i> Nueva venta
                </button>

                <button type="button" onclick="cerrarModalCatalogo()" title="Cerrar" class="emp-modal-close">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>
        </div>

        {{-- CUERPO CON SCROLL INTERNO --}}
        <div class="p-6 overflow-y-auto" style="background: var(--emp-modal-body, #f2f7ff);">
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