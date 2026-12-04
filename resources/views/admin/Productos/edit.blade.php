@extends('layouts.admin')

@section('titulo', 'Editar Producto - Central Box')

@section('contenido')
@php
    $coloresDisponibles = [
        ['nombre' => 'Blanco',   'hex' => '#ffffff', 'borde' => '#cbd5e1'],
        ['nombre' => 'Negro',    'hex' => '#0f172a', 'borde' => '#0f172a'],
        ['nombre' => 'Gris',     'hex' => '#64748b', 'borde' => '#64748b'],
        ['nombre' => 'Azul',     'hex' => '#2563eb', 'borde' => '#2563eb'],
        ['nombre' => 'Rojo',     'hex' => '#dc2626', 'borde' => '#dc2626'],
        ['nombre' => 'Verde',    'hex' => '#16a34a', 'borde' => '#16a34a'],
        ['nombre' => 'Rosa',     'hex' => '#ec4899', 'borde' => '#ec4899'],
        ['nombre' => 'Morado',   'hex' => '#7c3aed', 'borde' => '#7c3aed'],
        ['nombre' => 'Amarillo', 'hex' => '#eab308', 'borde' => '#ca8a04'],
        ['nombre' => 'Beige',    'hex' => '#d6c7b2', 'borde' => '#b8a68e'],
    ];
    $tallasDisponibles = ['XS', 'S', 'M', 'L', 'XL', 'XXL', 'Única'];
    $coloresEstandar = collect($coloresDisponibles)->pluck('nombre')->all();

    $tallasGuardadas = collect(explode(',', (string) $producto->talla))
        ->map(fn ($item): string => trim($item))
        ->filter()
        ->values();
    $tallasPreseleccionadas = old('tallas', $tallasGuardadas->intersect($tallasDisponibles)->values()->all());
    $tallaPersonalizadaInicial = old('talla_personalizada', $tallasGuardadas->diff($tallasDisponibles)->implode(', '));

    $coloresGuardados = collect(explode(',', (string) $producto->colores))
        ->map(fn ($item): string => trim($item))
        ->filter()
        ->values();
    $coloresPreseleccionados = old('colores', $coloresGuardados->intersect($coloresEstandar)->values()->all());
    $colorPersonalizadoInicial = old('color_personalizado', $coloresGuardados->diff($coloresEstandar)->implode(', '));

    $categoriasMap = $categorias->pluck('nombre', 'id');

    $imagenActualUrl = null;
    if ($producto->imagen) {
        if (file_exists(public_path('storage/' . $producto->imagen))) {
            $imagenActualUrl = asset('storage/' . $producto->imagen);
        } elseif (file_exists(public_path('images/' . $producto->imagen))) {
            $imagenActualUrl = asset('images/' . $producto->imagen);
        }
    }
@endphp

<style>
    .prod-var-card {
        border: 1.5px solid #e2e8f0;
        background: #f8fafc;
        border-radius: 16px;
        padding: 18px 20px;
        transition: border-color 0.2s ease, background-color 0.2s ease;
    }
    .prod-var-card--ropa {
        border-color: rgba(0, 200, 151, 0.45);
        background: linear-gradient(135deg, #f5fffc 0%, #f8fafc 100%);
    }
    .prod-pill-opt {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 8px 14px;
        border-radius: 12px;
        border: 1.5px solid #e2e8f0;
        background: #ffffff;
        color: #334155;
        font-size: 12.5px;
        font-weight: 700;
        cursor: pointer;
        user-select: none;
        transition: all 0.16s ease;
    }
    .prod-pill-opt:hover {
        border-color: #00C897;
        color: #0f172a;
    }
    .prod-pill-opt--active {
        border-color: #00C897 !important;
        background: #ecfdf5 !important;
        color: #047857 !important;
        box-shadow: 0 4px 12px -6px rgba(0, 200, 151, 0.45);
    }
    .prod-color-dot {
        width: 14px;
        height: 14px;
        border-radius: 9999px;
        flex-shrink: 0;
        display: inline-block;
    }
</style>

<div class="max-w-3xl mx-auto space-y-6" x-data="productoEditForm()">

    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-black text-gray-900">Editar producto</h2>
            <p class="text-xs text-gray-500">Actualiza la información, precio, tallas, colores e imagen del producto</p>
        </div>
        <a href="{{ route('admin.productos.index') }}" class="text-xs font-bold text-gray-600 hover:text-gray-900 flex items-center gap-1">
            <i class="fa-solid fa-arrow-left"></i> Volver al inventario
        </a>
    </div>

    <div class="bg-white p-8 rounded-2xl border border-gray-100 shadow-sm">
        <form action="{{ route('admin.productos.update', $producto->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Nombre -->
            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Nombre del Producto *</label>
                <input type="text" name="nombre" value="{{ old('nombre', $producto->nombre) }}" required
                    class="w-full rounded-xl border-gray-200 focus:border-[#00C897] focus:ring-[#00C897] text-sm">
                @error('nombre') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Descripción -->
            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Descripción</label>
                <textarea name="descripcion" rows="2" placeholder="Descripción breve del producto (opcional)..."
                    class="w-full rounded-xl border-gray-200 focus:border-[#00C897] focus:ring-[#00C897] text-sm">{{ old('descripcion', $producto->descripcion) }}</textarea>
                @error('descripcion') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Categoría -->
            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Categoría *</label>
                <select name="categoria_id" x-model="categoriaId" required class="w-full rounded-xl border-gray-200 focus:border-[#00C897] focus:ring-[#00C897] text-sm">
                    <option value="">-- Selecciona una categoría --</option>
                    @foreach($categorias as $cat)
                        <option value="{{ $cat->id }}" {{ old('categoria_id', $producto->categoria_id) == $cat->id ? 'selected' : '' }}>{{ $cat->nombre }}</option>
                    @endforeach
                </select>
                @error('categoria_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Género, Tallas y Colores -->
            <div :class="esCategoriaPrenda() ? 'prod-var-card prod-var-card--ropa space-y-5' : 'prod-var-card space-y-5'">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div>
                        <span class="block text-xs font-extrabold text-gray-800 uppercase tracking-wider">
                            <i class="fa-solid fa-shirt mr-1 text-[#00C897]"></i> Público, Tallas y Colores
                        </span>
                        <p class="text-xs text-gray-500 mt-0.5">
                            Selecciona si aplica para hombre o mujer, sus tallas y colores disponibles.
                        </p>
                    </div>
                    <span x-show="esCategoriaPrenda()"
                          class="px-2.5 py-1 rounded-full text-[11px] font-extrabold bg-emerald-100 text-emerald-700"
                          style="display: none;">
                        Recomendado para esta categoría
                    </span>
                </div>

                <!-- Género / Público -->
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">¿Para quién es?</label>
                    <div class="flex flex-wrap gap-2">
                        @foreach([
                            ['valor' => '',       'texto' => 'No aplica', 'icono' => 'fa-minus'],
                            ['valor' => 'hombre', 'texto' => 'Hombre',    'icono' => 'fa-mars'],
                            ['valor' => 'mujer',  'texto' => 'Mujer',     'icono' => 'fa-venus'],
                            ['valor' => 'unisex', 'texto' => 'Unisex',    'icono' => 'fa-venus-mars'],
                        ] as $gen)
                            <label :class="genero === '{{ $gen['valor'] }}' ? 'prod-pill-opt prod-pill-opt--active' : 'prod-pill-opt'">
                                <input type="radio"
                                       name="genero"
                                       value="{{ $gen['valor'] }}"
                                       x-model="genero"
                                       class="sr-only">
                                <i class="fa-solid {{ $gen['icono'] }}"></i>
                                <span>{{ $gen['texto'] }}</span>
                            </label>
                        @endforeach
                    </div>
                    @error('genero') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Tallas -->
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Tallas disponibles</label>
                    <div class="flex flex-wrap gap-2">
                        @foreach($tallasDisponibles as $tallaItem)
                            <label :class="tallas.includes('{{ $tallaItem }}') ? 'prod-pill-opt prod-pill-opt--active' : 'prod-pill-opt'">
                                <input type="checkbox"
                                       name="tallas[]"
                                       value="{{ $tallaItem }}"
                                       x-model="tallas"
                                       class="sr-only">
                                <span>{{ $tallaItem }}</span>
                            </label>
                        @endforeach
                    </div>
                    <input type="text"
                           name="talla_personalizada"
                           value="{{ $tallaPersonalizadaInicial }}"
                           placeholder="Otras tallas opcionales separadas por coma (Ej: 28, 30, 32, 38)"
                           class="mt-3 w-full rounded-xl border-gray-200 focus:border-[#00C897] focus:ring-[#00C897] text-xs">
                </div>

                <!-- Colores -->
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Colores disponibles</label>
                    <div class="flex flex-wrap gap-2">
                        @foreach($coloresDisponibles as $colorItem)
                            <label :class="colores.includes('{{ $colorItem['nombre'] }}') ? 'prod-pill-opt prod-pill-opt--active' : 'prod-pill-opt'">
                                <input type="checkbox"
                                       name="colores[]"
                                       value="{{ $colorItem['nombre'] }}"
                                       x-model="colores"
                                       class="sr-only">
                                <span class="prod-color-dot"
                                      style="background-color: {{ $colorItem['hex'] }}; border: 1px solid {{ $colorItem['borde'] }};"></span>
                                <span>{{ $colorItem['nombre'] }}</span>
                            </label>
                        @endforeach
                    </div>
                    <input type="text"
                           name="color_personalizado"
                           value="{{ $colorPersonalizadoInicial }}"
                           placeholder="Otros colores opcionales separados por coma (Ej: Vinotinto, Azul Rey)"
                           class="mt-3 w-full rounded-xl border-gray-200 focus:border-[#00C897] focus:ring-[#00C897] text-xs">
                </div>
            </div>

            <!-- Precios & Impuestos -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Precio Base (Sin IVA) *</label>
                    <div class="relative">
                        <span class="absolute left-3.5 top-2.5 text-gray-400 font-bold text-sm">$</span>
                        <input type="number" step="0.01" name="precio" value="{{ old('precio', $producto->precio) }}" required
                            class="w-full pl-8 rounded-xl border-gray-200 focus:border-[#00C897] focus:ring-[#00C897] text-sm font-bold">
                    </div>
                    @error('precio') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">IVA (%) *</label>
                    <input type="number" step="0.01" name="iva" value="{{ old('iva', $producto->iva) }}" required
                        class="w-full rounded-xl border-gray-200 focus:border-[#00C897] focus:ring-[#00C897] text-sm">
                    @error('iva') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <!-- Stock Mínimo & Estado -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-center">
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Stock Mínimo (Alerta) *</label>
                    <input type="number" name="stock_minimo" value="{{ old('stock_minimo', $producto->stock_minimo) }}" required
                        class="w-full rounded-xl border-gray-200 focus:border-[#00C897] focus:ring-[#00C897] text-sm">
                    <p class="text-[11px] text-gray-400 mt-1">Stock actual en inventario: <strong>{{ $producto->stock }} unidades</strong></p>
                    @error('stock_minimo') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="pt-2">
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Estado en Catálogo</label>
                    <input type="hidden" name="activo" value="0">
                    <label class="inline-flex items-center gap-3 px-4 py-2.5 rounded-xl border border-gray-200 bg-gray-50 cursor-pointer">
                        <input type="checkbox" name="activo" value="1" {{ old('activo', $producto->activo) ? 'checked' : '' }}
                               class="rounded border-gray-300 text-[#00C897] focus:ring-[#00C897]">
                        <span class="text-sm font-semibold text-gray-700">Producto activo y visible</span>
                    </label>
                </div>
            </div>

            <!-- Foto -->
            <div class="space-y-3">
                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Fotografía del Producto</label>

                @if($imagenActualUrl)
                    <div class="flex items-center gap-4 p-3 rounded-xl bg-gray-50 border border-gray-200">
                        <img src="{{ $imagenActualUrl }}" alt="{{ $producto->nombre }}" class="w-16 h-16 rounded-xl object-cover border border-gray-200 bg-white">
                        <div class="text-xs text-gray-500">
                            <p class="font-bold text-gray-700">Imagen actual cargada</p>
                            <p>Sube una nueva imagen solo si deseas reemplazarla.</p>
                        </div>
                    </div>
                @endif

                <input type="file" name="imagen" accept="image/*"
                    class="w-full text-xs text-gray-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100">
                @error('imagen') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Botones -->
            <div class="pt-4 border-t border-gray-100 flex items-center justify-end gap-3">
                <a href="{{ route('admin.productos.index') }}" class="px-5 py-2.5 text-sm font-semibold text-gray-600 hover:text-gray-900 transition">Cancelar</a>
                <button type="submit" class="bg-[#00C897] hover:bg-[#009e77] text-white text-sm font-bold py-2.5 px-6 rounded-xl transition shadow-md shadow-emerald-500/20">
                    Actualizar Producto
                </button>
            </div>
        </form>
    </div>

</div>

<script>
    function productoEditForm() {
        const categorias = @json($categoriasMap);

        return {
            categoriaId: '{{ old('categoria_id', $producto->categoria_id) }}',
            genero: '{{ old('genero', (string) ($producto->genero ?? '')) }}',
            tallas: @json($tallasPreseleccionadas),
            colores: @json($coloresPreseleccionados),
            esCategoriaPrenda() {
                const nombre = String(categorias[this.categoriaId] || '').toLowerCase();
                return ['ropa', 'moda', 'calzado', 'vestuario', 'prenda', 'accesorio'].some((clave) => nombre.includes(clave));
            },
        };
    }
</script>
@endsection
