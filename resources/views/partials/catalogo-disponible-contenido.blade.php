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
        left: 12px;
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
        right: 12px;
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

    @keyframes cbPopCheck {
        0% { transform: scale(0.55); opacity: 0; }
        65% { transform: scale(1.12); opacity: 1; }
        100% { transform: scale(1); opacity: 1; }
    }
    .cb-check-pop {
        animation: cbPopCheck 0.38s cubic-bezier(0.16, 1, 0.3, 1) both;
    }
    .cli-cat-actions-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
        width: 100%;
    }
    .cli-cat-btn-cart {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 10px 12px;
        border-radius: 14px;
        background: var(--cli-surface-tint, #eff6ff);
        border: 1px solid var(--cli-border-strong, #bfdbfe);
        color: var(--cli-accent-strong, #1d4ed8);
        font-size: 12px;
        font-weight: 800;
        cursor: pointer;
        transition: all 0.16s ease;
        text-align: center;
    }
    .cli-cat-btn-cart:hover {
        background: #ffffff;
        border-color: var(--cli-accent, #2563eb);
        box-shadow: 0 6px 14px -8px var(--cli-shadow-accent, rgba(37, 99, 235, 0.45));
    }
    .cli-cat-btn-cart--added {
        background: #ecfdf5 !important;
        border-color: #6ee7b7 !important;
        color: #047857 !important;
    }
    .cli-cat-btn-buy {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 10px 12px;
        border-radius: 14px;
        background: var(--cli-accent-gradient, linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%));
        border: 1px solid transparent;
        color: #ffffff;
        font-size: 12px;
        font-weight: 800;
        cursor: pointer;
        box-shadow: 0 8px 18px -8px var(--cli-shadow-accent, rgba(37, 99, 235, 0.5));
        transition: transform 0.15s ease, box-shadow 0.15s ease;
        text-align: center;
    }
    .cli-cat-btn-buy:hover {
        transform: translateY(-1px);
        box-shadow: 0 12px 22px -8px var(--cli-shadow-accent, rgba(37, 99, 235, 0.6));
    }
</style>
@endonce

<div class="space-y-6"
     x-data="catalogoEmpleado()"
     @keydown.escape.window="cerrarModalesCatalogo()">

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
                    $precioBaseEfectivo = $promoVigente
                        ? $precioBase * (1 - ((float) $promoVigente->descuento / 100))
                        : $precioBase;
                    $precioConIva = $precioBaseEfectivo * (1 + ((float) $prod->iva / 100));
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
                            @endif

                            @if($prod->genero || $prod->talla || $prod->colores)
                                <div class="flex flex-wrap items-center gap-1.5 pt-1">
                                    @if($prod->genero)
                                        <span class="inline-flex items-center gap-1 text-[10px] font-bold px-2 py-0.5 rounded-full capitalize"
                                              style="background: #eef2ff; color: #4338ca; border: 1px solid #c7d2fe;">
                                            <i class="fa-solid {{ $prod->genero === 'mujer' ? 'fa-venus' : ($prod->genero === 'hombre' ? 'fa-mars' : 'fa-venus-mars') }}"></i>
                                            {{ $prod->genero }}
                                        </span>
                                    @endif
                                    @if($prod->talla)
                                        <span class="inline-flex items-center gap-1 text-[10px] font-bold px-2 py-0.5 rounded-full"
                                              style="background: #f1f5f9; color: #334155; border: 1px solid #cbd5e1;">
                                            Tallas: {{ $prod->talla }}
                                        </span>
                                    @endif
                                    @if($prod->colores)
                                        <span class="inline-flex items-center gap-1 text-[10px] font-bold px-2 py-0.5 rounded-full"
                                              style="background: #f8fafc; color: #475569; border: 1px solid #e2e8f0;">
                                            Colores: {{ $prod->colores }}
                                        </span>
                                    @endif
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="px-5 py-4 bg-gray-50/70 border-t border-gray-100 space-y-3">
                        <div class="text-left">
                            <span class="block text-[10px] font-bold text-gray-400 uppercase">Precio</span>
                            <span class="emp-cat-price text-lg font-black text-[#00C897]">$ {{ number_format($precioConIva, 0, ',', '.') }}</span>
                        </div>

                        @if(request()->routeIs('cliente.*'))
                            @php
                                $prodModalData = [
                                    'id'        => $prod->id,
                                    'nombre'    => $prod->nombre,
                                    'categoria' => $prod->categoria->nombre ?? 'General',
                                    'precio'    => round($precioConIva, 2),
                                    'stock'     => (int) $prod->stock,
                                    'imagen'    => $imagenUrl ?? '',
                                ];
                            @endphp
                            <div class="cli-cat-actions-grid">
                                <button type="button"
                                        @click="abrirModalAgregar(@js($prodModalData))"
                                        :class="fueAgregado({{ $prod->id }}) ? 'cli-cat-btn-cart cli-cat-btn-cart--added' : 'cli-cat-btn-cart'">
                                    <i class="fa-solid" :class="fueAgregado({{ $prod->id }}) ? 'fa-circle-check' : 'fa-cart-plus'"></i>
                                    <span x-text="fueAgregado({{ $prod->id }}) ? 'Agregado' : 'Agregar al carrito'"></span>
                                </button>

                                <button type="button"
                                        @click="abrirModalCompraDirecta(@js($prodModalData))"
                                        class="cli-cat-btn-buy">
                                    <i class="fa-solid fa-credit-card"></i>
                                    <span>Comprar ahora</span>
                                </button>
                            </div>
                        @endif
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

    @if(request()->routeIs('cliente.*'))
        @php
            $metodosPagoCatalogo = $metodosPagoCliente
                ?? \App\Models\MetodoPago::whereIn('estado', ['activo', 'active'])->orderBy('nombre')->get();
        @endphp

        {{-- MODAL 1: CONFIRMACIÓN PARA AGREGAR AL CARRITO --}}
        <div x-show="modalAgregarCarrito"
             x-transition.opacity
             @click.self="cerrarModalAgregar()"
             class="cli-no-print fixed inset-0 z-50 flex items-center justify-center p-4"
             style="display: none; background: rgba(15, 23, 42, 0.58); backdrop-filter: blur(6px); -webkit-backdrop-filter: blur(6px);"
             role="dialog"
             aria-modal="true"
             aria-labelledby="modalAgregarCarritoTitulo">
            <div x-show="modalAgregarCarrito"
                 x-transition
                 class="bg-white overflow-hidden flex flex-col"
                 style="width: 100%; max-width: 460px; margin: 0 auto; border-radius: 26px; border: 1px solid var(--cli-border-strong); box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.35);">

                <template x-if="!agregadoExito && productoSeleccionado">
                    <div>
                        <!-- Cabecera -->
                        <div class="px-6 py-5 flex items-center justify-between gap-3"
                             style="background: var(--cli-hero-bg); border-bottom: 1px solid var(--cli-border);">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="cli-icon-box cli-icon-box--purple">
                                    <i class="fa-solid fa-cart-plus"></i>
                                </div>
                                <div class="min-w-0">
                                    <h3 id="modalAgregarCarritoTitulo" class="text-base font-extrabold" style="color: var(--cli-text-dark);">
                                        Confirmar producto
                                    </h3>
                                    <p class="text-xs" style="color: var(--cli-text-muted);">
                                        ¿Deseas agregar este artículo a tu carrito?
                                    </p>
                                </div>
                            </div>

                            <button type="button"
                                    @click="cerrarModalAgregar()"
                                    class="w-8 h-8 rounded-full flex items-center justify-center cursor-pointer flex-shrink-0"
                                    style="background: rgba(255, 255, 255, 0.85); color: var(--cli-text-dark); border: 1px solid var(--cli-border-strong);"
                                    aria-label="Cerrar">
                                <i class="fa-solid fa-xmark text-xs"></i>
                            </button>
                        </div>

                        <!-- Detalle del producto -->
                        <div class="p-6 space-y-4">
                            <div class="p-4 flex items-center gap-4"
                                 style="background: var(--cli-surface-soft); border: 1px solid var(--cli-border); border-radius: 18px;">
                                <div class="flex items-center justify-center overflow-hidden flex-shrink-0"
                                     style="width: 64px; height: 64px; border-radius: 14px; background: #ffffff; border: 1px solid var(--cli-border);">
                                    <template x-if="productoSeleccionado.imagen">
                                        <img :src="productoSeleccionado.imagen" :alt="productoSeleccionado.nombre" class="w-full h-full object-cover">
                                    </template>
                                    <template x-if="!productoSeleccionado.imagen">
                                        <i class="fa-solid fa-box text-2xl text-gray-300"></i>
                                    </template>
                                </div>

                                <div class="min-w-0 flex-1">
                                    <span class="cli-badge-purple uppercase" x-text="productoSeleccionado.categoria"></span>
                                    <h4 class="text-sm font-extrabold mt-1" style="color: var(--cli-text-dark);" x-text="productoSeleccionado.nombre"></h4>
                                    <div class="flex items-center justify-between gap-2 mt-1">
                                        <span class="text-sm font-black" style="color: var(--cli-accent);" x-text="'$ ' + formatearPeso(productoSeleccionado.precio)"></span>
                                        <span class="text-[11px] font-bold" style="color: #047857;" x-text="productoSeleccionado.stock + ' disponibles'"></span>
                                    </div>
                                </div>
                            </div>

                            <!-- Cantidad -->
                            <div class="p-4 flex items-center justify-between gap-3"
                                 style="background: #ffffff; border: 1px solid var(--cli-border-strong); border-radius: 18px;">
                                <div>
                                    <span class="block text-xs font-extrabold uppercase" style="color: var(--cli-text-dark);">Cantidad</span>
                                    <span class="text-xs font-bold" style="color: var(--cli-text-muted);"
                                          x-text="'Subtotal: $ ' + formatearPeso(productoSeleccionado.precio * cantidadAgregar)"></span>
                                </div>

                                <div class="flex items-center overflow-hidden"
                                     style="border: 1px solid var(--cli-border-strong); border-radius: 9999px; background: var(--cli-surface-soft);">
                                    <button type="button"
                                            @click="if (cantidadAgregar > 1) cantidadAgregar--"
                                            class="px-3 py-2 text-sm font-extrabold cursor-pointer"
                                            style="color: var(--cli-text-dark);">−</button>
                                    <span class="px-3 text-sm font-black" style="color: var(--cli-text-dark);" x-text="cantidadAgregar"></span>
                                    <button type="button"
                                            @click="if (cantidadAgregar < productoSeleccionado.stock) cantidadAgregar++"
                                            class="px-3 py-2 text-sm font-extrabold cursor-pointer"
                                            style="color: var(--cli-text-dark);">+</button>
                                </div>
                            </div>

                            <!-- Botones -->
                            <div class="flex items-center justify-end gap-3 pt-1">
                                <button type="button"
                                        @click="cerrarModalAgregar()"
                                        class="px-4 py-2 rounded-full text-xs font-bold cursor-pointer"
                                        style="background: #ffffff; color: var(--cli-text-dark); border: 1px solid var(--cli-border-strong);">
                                    Cancelar
                                </button>
                                <button type="button"
                                        @click="confirmarAgregarCarrito()"
                                        class="cli-btn-primary">
                                    <i class="fa-solid fa-check"></i> Confirmar y agregar
                                </button>
                            </div>
                        </div>
                    </div>
                </template>

                <!-- Estado de éxito con chulito ✓ -->
                <template x-if="agregadoExito && productoSeleccionado">
                    <div class="p-7 text-center flex flex-col items-center justify-center space-y-4"
                         style="padding: 32px 26px;">
                        <div class="cb-check-pop flex items-center justify-center shadow-lg"
                             style="width: 72px; height: 72px; border-radius: 9999px; background: linear-gradient(135deg, #22c55e 0%, #059669 100%); color: #ffffff; font-size: 32px; box-shadow: 0 14px 28px -8px rgba(5, 150, 105, 0.45);">
                            <i class="fa-solid fa-check"></i>
                        </div>

                        <div class="space-y-1">
                            <span class="cli-badge-mint">
                                <i class="fa-solid fa-circle-check"></i> Agregado correctamente
                            </span>
                            <h3 class="text-lg font-extrabold pt-1" style="color: var(--cli-text-dark);">
                                ¡Producto añadido al carrito!
                            </h3>
                            <p class="text-xs leading-relaxed" style="color: var(--cli-text-muted);">
                                Se agregó <strong style="color: var(--cli-text-dark);" x-text="cantidadAgregar + ' × ' + productoSeleccionado.nombre"></strong> a tu carrito de compras.
                            </p>
                        </div>

                        <div class="flex flex-wrap items-center justify-center gap-3 pt-2 w-full">
                            <button type="button"
                                    @click="cerrarModalAgregar()"
                                    class="cli-btn-outline">
                                Seguir explorando
                            </button>
                            <button type="button"
                                    @click="cerrarModalAgregar(); window.dispatchEvent(new CustomEvent('cb-abrir-carrito'));"
                                    class="cli-btn-primary">
                                <i class="fa-solid fa-cart-shopping"></i> Ver carrito y pagar
                            </button>
                        </div>
                    </div>
                </template>
            </div>
        </div>

        {{-- MODAL 2: COMPRA DIRECTA Y PROCEDER A PAGAR --}}
        <div x-show="modalCompraDirecta"
             x-transition.opacity
             @click.self="cerrarModalCompraDirecta()"
             class="cli-no-print fixed inset-0 z-50 flex items-center justify-center p-4"
             style="display: none; background: rgba(15, 23, 42, 0.58); backdrop-filter: blur(6px); -webkit-backdrop-filter: blur(6px);"
             role="dialog"
             aria-modal="true"
             aria-labelledby="modalCompraDirectaTitulo">
            <div x-show="modalCompraDirecta"
                 x-transition
                 class="bg-white overflow-hidden flex flex-col"
                 style="width: 100%; max-width: 520px; margin: 0 auto; max-height: 90vh; border-radius: 26px; border: 1px solid var(--cli-border-strong); box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.35);">

                <template x-if="productoSeleccionado">
                    <div class="flex flex-col overflow-hidden">
                        <!-- Cabecera -->
                        <div class="px-6 py-5 flex items-center justify-between gap-3"
                             style="background: var(--cli-hero-bg); border-bottom: 1px solid var(--cli-border);">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="cli-icon-box cli-icon-box--purple">
                                    <i class="fa-solid fa-credit-card"></i>
                                </div>
                                <div class="min-w-0">
                                    <h3 id="modalCompraDirectaTitulo" class="text-base font-extrabold" style="color: var(--cli-text-dark);">
                                        Compra
                                    </h3>
                                    <p class="text-xs" style="color: var(--cli-text-muted);">
                                        Selecciona la cantidad y tu método de pago para finalizar
                                    </p>
                                </div>
                            </div>

                            <button type="button"
                                    @click="cerrarModalCompraDirecta()"
                                    class="w-8 h-8 rounded-full flex items-center justify-center cursor-pointer flex-shrink-0"
                                    style="background: rgba(255, 255, 255, 0.85); color: var(--cli-text-dark); border: 1px solid var(--cli-border-strong);"
                                    aria-label="Cerrar">
                                <i class="fa-solid fa-xmark text-xs"></i>
                            </button>
                        </div>

                        <!-- Formulario de Pago -->
                        <form method="POST" action="{{ route('cliente.compras.store') }}" class="p-6 overflow-y-auto space-y-4">
                            @csrf
                            <input type="hidden" name="origen" value="directo">
                            <input type="hidden" name="productos[0][id]" :value="productoSeleccionado.id">
                            <input type="hidden" name="productos[0][cantidad]" :value="cantidadCompra">

                            <!-- Producto -->
                            <div class="p-4 flex items-center gap-4"
                                 style="background: var(--cli-surface-soft); border: 1px solid var(--cli-border); border-radius: 18px;">
                                <div class="flex items-center justify-center overflow-hidden flex-shrink-0"
                                     style="width: 60px; height: 60px; border-radius: 14px; background: #ffffff; border: 1px solid var(--cli-border);">
                                    <template x-if="productoSeleccionado.imagen">
                                        <img :src="productoSeleccionado.imagen" :alt="productoSeleccionado.nombre" class="w-full h-full object-cover">
                                    </template>
                                    <template x-if="!productoSeleccionado.imagen">
                                        <i class="fa-solid fa-box text-2xl text-gray-300"></i>
                                    </template>
                                </div>

                                <div class="min-w-0 flex-1">
                                    <span class="cli-badge-purple uppercase" x-text="productoSeleccionado.categoria"></span>
                                    <h4 class="text-sm font-extrabold mt-1" style="color: var(--cli-text-dark);" x-text="productoSeleccionado.nombre"></h4>
                                    <p class="text-xs font-bold mt-0.5" style="color: var(--cli-accent);"
                                       x-text="'$ ' + formatearPeso(productoSeleccionado.precio) + ' c/u · ' + productoSeleccionado.stock + ' disponibles'"></p>
                                </div>
                            </div>

                            <!-- Cantidad -->
                            <div class="p-4 flex items-center justify-between gap-3"
                                 style="background: #ffffff; border: 1px solid var(--cli-border-strong); border-radius: 18px;">
                                <span class="text-xs font-extrabold uppercase" style="color: var(--cli-text-dark);">Cantidad a comprar</span>

                                <div class="flex items-center overflow-hidden"
                                     style="border: 1px solid var(--cli-border-strong); border-radius: 9999px; background: var(--cli-surface-soft);">
                                    <button type="button"
                                            @click="if (cantidadCompra > 1) cantidadCompra--"
                                            class="px-3 py-2 text-sm font-extrabold cursor-pointer"
                                            style="color: var(--cli-text-dark);">−</button>
                                    <span class="px-3 text-sm font-black" style="color: var(--cli-text-dark);" x-text="cantidadCompra"></span>
                                    <button type="button"
                                            @click="if (cantidadCompra < productoSeleccionado.stock) cantidadCompra++"
                                            class="px-3 py-2 text-sm font-extrabold cursor-pointer"
                                            style="color: var(--cli-text-dark);">+</button>
                                </div>
                            </div>

                            <!-- Método de Pago -->
                            <div class="p-4 space-y-3"
                                 style="background: #ffffff; border: 1px solid var(--cli-border-strong); border-radius: 18px;">
                                <label class="block text-xs font-extrabold uppercase tracking-wider" style="color: var(--cli-text-dark);">
                                    <i class="fa-solid fa-wallet mr-1" style="color: var(--cli-accent);"></i> Método de pago
                                </label>

                                @if($metodosPagoCatalogo->isNotEmpty())
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                        @foreach($metodosPagoCatalogo as $metodo)
                                            <label class="flex items-center gap-3 p-3 rounded-2xl cursor-pointer transition"
                                                   style="border: 1px solid var(--cli-border-strong); background: var(--cli-surface-soft);">
                                                <input type="radio"
                                                       name="id_metodo_pago"
                                                       value="{{ $metodo->id }}"
                                                       x-model="metodoPagoDirecto"
                                                       required
                                                       style="accent-color: var(--cli-accent);">
                                                <span class="text-xs font-bold" style="color: var(--cli-text-dark);">{{ $metodo->nombre }}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                @else
                                    <p class="text-xs font-semibold" style="color: #dc2626;">
                                        No hay métodos de pago activos disponibles en este momento.
                                    </p>
                                @endif
                            </div>

                            <!-- Resumen y botón pagar -->
                            <div class="p-4 flex flex-wrap items-center justify-between gap-3"
                                 style="background: var(--cli-kpi-primary-bg); border: 1px solid var(--cli-kpi-primary-border); border-radius: 18px;">
                                <div>
                                    <span class="block text-[11px] font-bold uppercase" style="color: var(--cli-text-muted);">Total a pagar (IVA incluido)</span>
                                    <span class="text-2xl font-black" style="color: #059669;"
                                          x-text="'$ ' + formatearPeso(productoSeleccionado.precio * cantidadCompra)"></span>
                                </div>

                                <div class="flex items-center gap-2">
                                    <button type="button"
                                            @click="cerrarModalCompraDirecta()"
                                            class="px-4 py-2 rounded-full text-xs font-bold cursor-pointer"
                                            style="background: #ffffff; color: var(--cli-text-dark); border: 1px solid var(--cli-border-strong);">
                                        Cancelar
                                    </button>

                                    @if($metodosPagoCatalogo->isNotEmpty())
                                        <button type="submit" class="cli-btn-primary">
                                            <i class="fa-solid fa-lock"></i> Proceder a pagar
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </form>
                    </div>
                </template>
            </div>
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
            modalAgregarCarrito: false,
            modalCompraDirecta: false,
            agregadoExito: false,
            productoSeleccionado: null,
            cantidadAgregar: 1,
            cantidadCompra: 1,
            productosAgregados: [],
            metodoPagoDirecto: '{{ ($metodosPagoCatalogo ?? collect())->first()->id ?? '' }}',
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
            },
            abrirModalAgregar(producto) {
                this.productoSeleccionado = producto;
                this.cantidadAgregar = 1;
                this.agregadoExito = false;
                this.modalCompraDirecta = false;
                this.modalAgregarCarrito = true;
            },
            confirmarAgregarCarrito() {
                if (!this.productoSeleccionado) {
                    return;
                }
                window.dispatchEvent(new CustomEvent('cb-agregar-carrito', {
                    detail: {
                        producto: this.productoSeleccionado,
                        cantidad: this.cantidadAgregar,
                    },
                }));
                if (!this.productosAgregados.includes(this.productoSeleccionado.id)) {
                    this.productosAgregados.push(this.productoSeleccionado.id);
                }
                this.agregadoExito = true;
            },
            cerrarModalAgregar() {
                this.modalAgregarCarrito = false;
            },
            fueAgregado(id) {
                return this.productosAgregados.includes(id);
            },
            abrirModalCompraDirecta(producto) {
                this.productoSeleccionado = producto;
                this.cantidadCompra = 1;
                this.modalAgregarCarrito = false;
                this.modalCompraDirecta = true;
            },
            cerrarModalCompraDirecta() {
                this.modalCompraDirecta = false;
            },
            cerrarModalesCatalogo() {
                this.modalAgregarCarrito = false;
                this.modalCompraDirecta = false;
            },
            formatearPeso(valor) {
                return Math.round(Number(valor) || 0).toLocaleString('es-CO');
            },
        };
    }
</script>
@endpush
@endonce
