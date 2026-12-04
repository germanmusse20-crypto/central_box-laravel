@once
<style>
    .cat-pill {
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
    .cat-pill:hover {
        background: #f1f5f9;
        color: #0f172a;
    }
    .cat-pill-active {
        background: #00C897;
        border-color: #00C897;
        color: #ffffff;
    }
    .cat-pill-active:hover {
        background: #009e77;
        border-color: #009e77;
        color: #ffffff;
    }
    .catalogo-img-wrap {
        position: relative;
        width: 100%;
        height: 185px;
        background: #f8fafc;
        border-bottom: 1px solid #f1f5f9;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .catalogo-badge-stock {
        position: absolute;
        top: 12px;
        right: 12px;
        padding: 4px 12px;
        border-radius: 9999px;
        font-size: 11px;
        font-weight: 800;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.06);
    }
    .catalogo-badge-ok {
        background: #ecfdf5;
        color: #047857;
        border: 1px solid #a7f3d0;
    }
    .catalogo-badge-low {
        background: #fffbeb;
        color: #d97706;
        border: 1px solid #fde68a;
    }
    .catalogo-badge-promo {
        position: absolute;
        top: 12px;
        left: 12px;
        padding: 4px 10px;
        border-radius: 9999px;
        font-size: 11px;
        font-weight: 800;
        background: #00C897;
        color: #ffffff;
        box-shadow: 0 2px 6px rgba(0, 200, 151, 0.3);
    }

    /* Variantes masculinas aplicadas automáticamente dentro del panel empleado */
    .emp-theme-masculino .emp-cat-kpi {
        border-color: #cde0fa !important;
        box-shadow: 0 8px 20px -7px rgba(15, 45, 95, 0.10) !important;
    }
    .emp-theme-masculino .emp-cat-kpi-primary {
        background: linear-gradient(135deg, #f8fbff 0%, #edf5ff 65%, #e2efff 100%) !important;
        border-color: #cce0fa !important;
    }
    .emp-theme-masculino .emp-cat-kpi-stock {
        background: linear-gradient(135deg, #f6fdf9 0%, #eaf9f0 65%, #dcf5e6 100%) !important;
        border-color: #bce8ce !important;
    }
    .emp-theme-masculino .emp-cat-kpi-cats {
        background: linear-gradient(135deg, #fffcf6 0%, #fef5e5 65%, #fcecd2 100%) !important;
        border-color: #f5dab0 !important;
    }
    .emp-theme-masculino .emp-cat-kpi-icon-blue {
        background: #dfeeff !important;
        border: 1px solid #c5dffc;
        color: #0e3a80 !important;
    }
    .emp-theme-masculino .emp-cat-kpi-value-blue {
        color: #0b61da !important;
    }
    .emp-theme-masculino .emp-cat-surface {
        border-color: #d5e4fa !important;
        box-shadow: 0 10px 26px -9px rgba(15, 45, 95, 0.10) !important;
    }
    .emp-theme-masculino .emp-cat-card {
        border-color: #d5e4fa !important;
        box-shadow: 0 10px 24px -10px rgba(15, 45, 95, 0.11) !important;
    }
    .emp-theme-masculino .emp-cat-card:hover {
        border-color: #7cc0ff !important;
        box-shadow: 0 16px 30px -10px rgba(12, 84, 198, 0.22) !important;
    }
    .emp-theme-masculino .emp-cat-tag {
        background: #e8f1fe !important;
        color: #0b58ca !important;
    }
    .emp-theme-masculino .emp-cat-price {
        color: #0b61da !important;
    }
    .emp-theme-masculino .emp-cat-reset {
        background: #e8f1fe !important;
        color: #0b58ca !important;
    }
    .emp-theme-masculino .emp-cat-reset:hover {
        background: #0b61da !important;
        color: #ffffff !important;
    }
</style>
@endonce

<div class="space-y-6" x-data="catalogoEmpleado()">

    {{-- MINI KPIS DEL CATÁLOGO DISPONIBLE --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        <div class="emp-cat-kpi emp-cat-kpi-primary bg-white p-5 rounded-2xl border border-gray-100 shadow-xs flex items-center justify-between">
            <div>
                <span class="block text-xs font-bold text-gray-400 uppercase tracking-wider">Productos disponibles</span>
                <p class="text-2xl font-black text-gray-900 mt-1">{{ $productos->count() }}</p>
            </div>
            <div class="emp-cat-kpi-icon-blue w-11 h-11 rounded-xl bg-emerald-50 text-[#00C897] flex items-center justify-center text-lg">
                <i class="fa-solid fa-boxes-stacked"></i>
            </div>
        </div>

        <div class="emp-cat-kpi emp-cat-kpi-stock bg-white p-5 rounded-2xl border border-gray-100 shadow-xs flex items-center justify-between">
            <div>
                <span class="block text-xs font-bold text-gray-400 uppercase tracking-wider">Unidades totales en stock</span>
                <p class="emp-cat-kpi-value-blue text-2xl font-black text-[#00C897] mt-1">{{ $productos->sum('stock') }}</p>
            </div>
            <div class="emp-cat-kpi-icon-blue w-11 h-11 rounded-xl bg-emerald-50 text-[#00C897] flex items-center justify-center text-lg">
                <i class="fa-solid fa-cubes"></i>
            </div>
        </div>

        <div class="emp-cat-kpi emp-cat-kpi-cats bg-white p-5 rounded-2xl border border-gray-100 shadow-xs flex items-center justify-between">
            <div>
                <span class="block text-xs font-bold text-gray-400 uppercase tracking-wider">Categorías activas</span>
                <p class="text-2xl font-black text-gray-900 mt-1">{{ $categorias->count() }}</p>
            </div>
            <div class="w-11 h-11 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-lg">
                <i class="fa-solid fa-tags"></i>
            </div>
        </div>
    </div>

    {{-- BUSCADOR Y FILTRO POR CATEGORÍA --}}
    <div class="emp-cat-surface bg-white p-5 rounded-2xl border border-gray-100 shadow-sm space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex-1 flex items-center gap-3 bg-gray-50 border border-gray-200 rounded-xl px-4 py-2.5">
                <i class="fa-solid fa-magnifying-glass text-gray-400 text-sm"></i>
                <input type="text" x-model="busqueda" placeholder="Buscar producto disponible por nombre o descripción..."
                       class="w-full bg-transparent border-0 p-0 text-sm focus:ring-0 text-gray-800 placeholder-gray-400">
                <button type="button" x-show="busqueda.length > 0" @click="busqueda = ''"
                        class="text-xs font-bold text-gray-400 hover:text-gray-700 cursor-pointer">
                    Limpiar
                </button>
            </div>

            <div class="text-xs font-semibold text-gray-500">
                Mostrando <strong class="text-gray-900" x-text="totalVisibles()"></strong> de {{ $productos->count() }} disponibles
            </div>
        </div>

        @if($categorias->isNotEmpty())
            <div class="flex flex-wrap items-center gap-2">
                <button type="button" @click="categoriaId = 'todas'"
                        :class="categoriaId === 'todas' ? 'cat-pill cat-pill-active' : 'cat-pill'">
                    Todas las categorías
                </button>

                @foreach($categorias as $cat)
                    <button type="button" @click="categoriaId = '{{ $cat->id }}'"
                            :class="categoriaId === '{{ $cat->id }}' ? 'cat-pill cat-pill-active' : 'cat-pill'">
                        {{ $cat->nombre }}
                    </button>
                @endforeach
            </div>
        @endif
    </div>

    {{-- CUADRÍCULA DE PRODUCTOS DISPONIBLES --}}
    @if($productos->isEmpty())
        <div class="emp-cat-surface bg-white p-12 rounded-2xl border border-gray-100 shadow-sm text-center text-gray-400">
            <div class="w-14 h-14 mx-auto rounded-2xl bg-gray-50 text-gray-300 flex items-center justify-center text-2xl mb-3">
                <i class="fa-solid fa-box-open"></i>
            </div>
            <h3 class="text-base font-bold text-gray-800">No hay productos disponibles en este momento</h3>
            <p class="text-xs text-gray-500 mt-1">
                Solo se muestran productos activos con stock mayor a cero.
            </p>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($productos as $prod)
                @php
                    $imagenUrl = null;
                    if ($prod->imagen) {
                        if (file_exists(public_path('storage/' . $prod->imagen))) {
                            $imagenUrl = asset('storage/' . $prod->imagen);
                        } elseif (file_exists(public_path('images/' . $prod->imagen))) {
                            $imagenUrl = asset('images/' . $prod->imagen);
                        }
                    }

                    $promoVigente = $prod->promociones->first();
                    $precioBase = (float) $prod->precio;
                    $precioConIva = $precioBase * (1 + ((float) $prod->iva / 100));
                    $esStockBajo = $prod->stock <= $prod->stock_minimo;
                @endphp

                <article x-show="coincide({{ $prod->id }})"
                         class="emp-cat-card bg-white rounded-2xl border border-gray-100 shadow-sm hover:border-emerald-200 hover:shadow-md transition overflow-hidden flex flex-col justify-between group">
                    <div>
                        <div class="catalogo-img-wrap">
                            @if($imagenUrl)
                                <img src="{{ $imagenUrl }}" alt="{{ $prod->nombre }}"
                                     class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                            @else
                                <i class="fa-solid fa-box text-4xl text-gray-300"></i>
                            @endif

                            <span class="catalogo-badge-stock {{ $esStockBajo ? 'catalogo-badge-low' : 'catalogo-badge-ok' }}">
                                {{ $prod->stock }} disponibles
                            </span>

                            @if($promoVigente)
                                <span class="catalogo-badge-promo">
                                    -{{ number_format($promoVigente->descuento, 0) }}% Promo
                                </span>
                            @endif
                        </div>

                        <div class="p-5 space-y-2">
                            <span class="emp-cat-tag inline-block text-[10px] font-bold text-[#00C897] uppercase tracking-wider bg-emerald-50 px-2.5 py-0.5 rounded-full">
                                {{ $prod->categoria->nombre ?? 'General' }}
                            </span>

                            <h3 class="text-base font-extrabold text-gray-900 leading-snug">
                                {{ $prod->nombre }}
                            </h3>

                            @if($prod->descripcion)
                                <p class="text-xs text-gray-500 line-clamp-2 leading-relaxed">
                                    {{ $prod->descripcion }}
                                </p>
                            @else
                            @endif
                        </div>
                    </div>

                    <div class="px-5 py-4 bg-gray-50/70 border-t border-gray-100 flex items-center justify-start">
                        <div class="text-left">
                            <span class="block text-[10px] font-bold text-gray-400 uppercase">Precio</span>
                            <span class="emp-cat-price text-lg font-black text-[#00C897]">$ {{ number_format($precioConIva, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        <div x-show="totalVisibles() === 0"
             class="emp-cat-surface bg-white p-10 rounded-2xl border border-gray-100 shadow-sm text-center text-gray-400">
            <i class="fa-solid fa-magnifying-glass text-3xl mb-2 opacity-40"></i>
            <h3 class="text-sm font-bold text-gray-800">No hay coincidencias con tu búsqueda</h3>
            <p class="text-xs text-gray-500 mt-1">Intenta con otro nombre o selecciona todas las categorías.</p>
            <button type="button" @click="busqueda = ''; categoriaId = 'todas'"
                    class="emp-cat-reset mt-4 inline-flex items-center gap-2 bg-emerald-50 hover:bg-[#00C897] text-emerald-700 hover:text-white text-xs font-bold py-2 px-4 rounded-xl transition cursor-pointer">
                Limpiar filtros
            </button>
        </div>
    @endif

</div>

@once
@push('scripts')
<script>
    function catalogoEmpleado() {
        return {
            busqueda: '',
            categoriaId: 'todas',
            productosMeta: @json($productosMeta),
            filtradosIds() {
                const termino = this.busqueda.trim().toLowerCase();
                return this.productosMeta
                    .filter((item) => {
                        const coincideTexto = !termino || item.texto.includes(termino);
                        const coincideCat = this.categoriaId === 'todas' || item.categoria_id === String(this.categoriaId);
                        return coincideTexto && coincideCat;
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
@endonce
