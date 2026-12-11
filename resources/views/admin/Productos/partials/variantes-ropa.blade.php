<style>
    .ropa-card-shell {
        border: 2px solid #99f6e4;
        background: linear-gradient(155deg, #f2fffe 0%, #f7fbff 55%, #ffffff 100%);
        border-radius: 22px;
        padding: 22px 24px;
        box-shadow: 0 0 0 1px rgba(56, 189, 248, 0.18), 0 16px 32px -18px rgba(14, 165, 233, 0.25);
    }
    .ropa-header-icon {
        font-size: 23px;
        background: linear-gradient(135deg, #06b6d4 0%, #10b981 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        filter: drop-shadow(0 3px 6px rgba(6, 182, 212, 0.28));
    }
    .ropa-badge-cat {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 8px 16px;
        border-radius: 9999px;
        background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
        border: 1px solid #6ee7b7;
        color: #065f46;
        font-size: 12px;
        font-weight: 800;
        box-shadow: 0 6px 14px -8px rgba(16, 185, 129, 0.45);
        white-space: nowrap;
    }
    .ropa-sec-title {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 12.5px;
        font-weight: 800;
        color: #0b2256;
        margin-bottom: 10px;
    }
    .ropa-pill {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 17px;
        border-radius: 9999px;
        border: 1.5px solid #e2e8f0;
        background: #ffffff;
        color: #0b2256;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        user-select: none;
        box-shadow: 0 3px 10px -5px rgba(15, 23, 42, 0.16);
        transition: all 0.16s ease;
    }
    .ropa-pill:hover {
        border-color: #34d399;
        transform: translateY(-1px);
        box-shadow: 0 6px 14px -6px rgba(16, 185, 129, 0.25);
    }
    .ropa-pill--active {
        border: 2px solid #10b981 !important;
        background: linear-gradient(135deg, #ecfdf5 0%, #c6f6e5 100%) !important;
        color: #047857 !important;
        box-shadow: 0 6px 16px -6px rgba(16, 185, 129, 0.42) !important;
    }
    .ropa-check-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 20px;
        height: 20px;
        border-radius: 9999px;
        background: #10b981;
        color: #ffffff;
        font-size: 10px;
        margin-left: 2px;
        box-shadow: 0 2px 6px rgba(16, 185, 129, 0.45);
    }
    .ropa-color-dot {
        width: 15px;
        height: 15px;
        border-radius: 9999px;
        flex-shrink: 0;
        display: inline-block;
    }
    .ropa-input-pill {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-top: 12px;
        padding: 5px 16px 5px 10px;
        border-radius: 9999px;
        border: 1.5px solid #e2e8f0;
        background: #ffffff;
        box-shadow: 0 2px 8px -5px rgba(15, 23, 42, 0.12);
        transition: border-color 0.16s ease, box-shadow 0.16s ease;
    }
    .ropa-input-pill:focus-within {
        border-color: #10b981;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.14);
    }
    .ropa-info-dot {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 22px;
        height: 22px;
        border-radius: 9999px;
        background: linear-gradient(135deg, #38bdf8 0%, #2563eb 100%);
        color: #ffffff;
        font-size: 11px;
        font-weight: 800;
        flex-shrink: 0;
    }
    .ropa-input-field {
        width: 100%;
        border: none !important;
        outline: none !important;
        box-shadow: none !important;
        background: transparent;
        font-size: 12.5px;
        color: #334155;
        padding: 5px 0;
    }
    .ropa-input-field::placeholder {
        color: #64748b;
    }
</style>

<!-- Género, Tallas y Colores (solo visible para categoría Ropa) -->
<div x-show="esCategoriaRopa()"
     x-transition
     style="display: none;"
     class="ropa-card-shell space-y-5">

    {{-- Cabecera --}}
    <div class="flex flex-wrap items-start justify-between gap-3">
        <div class="flex items-start gap-3">
            <i class="fa-solid fa-shirt ropa-header-icon mt-0.5"></i>
            <div>
                <h3 style="font-size: 15px; font-weight: 900; color: #0b2256; letter-spacing: 0.01em;" class="uppercase leading-tight">
                    Público, Tallas y Colores
                </h3>
                <p style="font-size: 12.5px; color: #334155;" class="mt-0.5">
                    Selecciona si aplica para hombre o mujer, sus tallas y colores disponibles.
                </p>
            </div>
        </div>
        <span class="ropa-badge-cat">
            <i class="fa-solid fa-tag"></i> Categoría Ropa
        </span>
    </div>

    {{-- Género --}}
    <div>
        <div class="ropa-sec-title">
            <i class="fa-solid fa-users" style="color: #10b981; font-size: 14px;"></i>
            <span>¿Qué género es?</span>
        </div>
        <input type="hidden" name="genero" :value="genero">
        <div class="flex flex-wrap items-center gap-2.5" style="gap: 10px;">
            @foreach([
                ['valor' => 'hombre', 'texto' => 'Hombre', 'icono' => 'fa-mars',       'color' => '#2563eb'],
                ['valor' => 'mujer',  'texto' => 'Mujer',  'icono' => 'fa-venus',      'color' => '#ec4899'],
                ['valor' => 'unisex', 'texto' => 'Unisex', 'icono' => 'fa-venus-mars', 'color' => '#059669'],
            ] as $gen)
                <button type="button"
                        @click="genero = (genero === '{{ $gen['valor'] }}') ? '' : '{{ $gen['valor'] }}'"
                        :class="genero === '{{ $gen['valor'] }}' ? 'ropa-pill ropa-pill--active' : 'ropa-pill'">
                    <i class="fa-solid {{ $gen['icono'] }}" style="color: {{ $gen['color'] }}; font-size: 15px;"></i>
                    <span>{{ $gen['texto'] }}</span>
                    <span x-show="genero === '{{ $gen['valor'] }}'" class="ropa-check-badge" style="display: none;">
                        <i class="fa-solid fa-check"></i>
                    </span>
                </button>
            @endforeach
        </div>
        @error('genero') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    {{-- Tallas disponibles --}}
    <div>
        <div class="ropa-sec-title uppercase">
            <i class="fa-solid fa-shirt" style="color: #10b981; font-size: 14px;"></i>
            <span>Tallas disponibles</span>
        </div>
        <div class="flex flex-wrap items-center" style="gap: 10px;">
            @foreach($tallasDisponibles as $tallaItem)
                <label :class="tallas.includes('{{ $tallaItem }}') ? 'ropa-pill ropa-pill--active' : 'ropa-pill'">
                    <input type="checkbox"
                           name="tallas[]"
                           value="{{ $tallaItem }}"
                           x-model="tallas"
                           class="sr-only">
                    <span>{{ $tallaItem }}</span>
                </label>
            @endforeach
        </div>
        <div class="ropa-input-pill">
            <span class="ropa-info-dot" aria-hidden="true">i</span>
            <input type="text"
                   name="talla_personalizada"
                   value="{{ $tallaPersonalizadaValor }}"
                   placeholder="Otras tallas opcionales separadas por coma (Ej: 28, 30, 32, 38)"
                   class="ropa-input-field">
        </div>
    </div>

    {{-- Colores disponibles --}}
    <div>
        <div class="ropa-sec-title uppercase">
            <i class="fa-solid fa-palette" style="color: #10b981; font-size: 14px;"></i>
            <span>Colores disponibles</span>
        </div>
        <div class="flex flex-wrap items-center" style="gap: 10px;">
            @foreach($coloresDisponibles as $colorItem)
                <label :class="colores.includes('{{ $colorItem['nombre'] }}') ? 'ropa-pill ropa-pill--active' : 'ropa-pill'">
                    <input type="checkbox"
                           name="colores[]"
                           value="{{ $colorItem['nombre'] }}"
                           x-model="colores"
                           class="sr-only">
                    <span class="ropa-color-dot"
                          style="background-color: {{ $colorItem['hex'] }}; border: 1px solid {{ $colorItem['borde'] }};"></span>
                    <span>{{ $colorItem['nombre'] }}</span>
                </label>
            @endforeach
        </div>
        <div class="ropa-input-pill">
            <span class="ropa-info-dot" aria-hidden="true">i</span>
            <input type="text"
                   name="color_personalizado"
                   value="{{ $colorPersonalizadoValor }}"
                   placeholder="Otros colores opcionales separados por coma (Ej: Vinotinto, Azul Rey)"
                   class="ropa-input-field">
        </div>
    </div>
</div>
