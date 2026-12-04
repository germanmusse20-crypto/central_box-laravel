@extends('layouts.admin')

@section('titulo', 'Crear Categoría - Central Box')

@section('contenido')
<style>
    @keyframes catModalBackdropIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    @keyframes catModalCardPop {
        0% {
            opacity: 0;
            transform: translateY(-28px) scale(0.92);
        }
        100% {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    @keyframes catPulseGlow {
        0%, 100% {
            box-shadow: 0 0 0 0 rgba(255, 255, 255, 0.35);
        }
        50% {
            box-shadow: 0 0 0 10px rgba(255, 255, 255, 0);
        }
    }

    .cat-confirm-overlay {
        position: fixed;
        inset: 0;
        z-index: 60;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 18px;
        background: rgba(15, 23, 42, 0.58);
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
    }

    .cat-confirm-overlay.is-open {
        display: flex;
        animation: catModalBackdropIn 240ms ease-out both;
    }

    .cat-confirm-card {
        width: 100%;
        max-width: 490px;
        background: #ffffff;
        border-radius: 28px;
        overflow: hidden;
        box-shadow: 0 30px 70px -15px rgba(15, 23, 42, 0.45), 0 0 0 1px rgba(255, 255, 255, 0.25);
        animation: catModalCardPop 360ms cubic-bezier(0.16, 1, 0.3, 1) both;
    }

    .cat-modal-hero {
        position: relative;
        padding: 28px 26px 24px;
        text-align: center;
        color: #ffffff;
        background: linear-gradient(135deg, #064e3b 0%, #059669 52%, #00C897 100%);
        overflow: hidden;
    }

    .cat-modal-hero::before {
        content: '';
        position: absolute;
        top: -55px;
        right: -45px;
        width: 170px;
        height: 170px;
        border-radius: 9999px;
        background: radial-gradient(circle, rgba(255, 255, 255, 0.22) 0%, rgba(255, 255, 255, 0) 70%);
        pointer-events: none;
    }

    .cat-modal-hero::after {
        content: '';
        position: absolute;
        bottom: -60px;
        left: -40px;
        width: 160px;
        height: 160px;
        border-radius: 9999px;
        background: radial-gradient(circle, rgba(255, 255, 255, 0.14) 0%, rgba(255, 255, 255, 0) 70%);
        pointer-events: none;
    }

    .cat-modal-close {
        position: absolute;
        top: 14px;
        right: 14px;
        z-index: 3;
        width: 34px;
        height: 34px;
        border-radius: 9999px;
        border: 1px solid rgba(255, 255, 255, 0.28);
        background: rgba(255, 255, 255, 0.15);
        color: #ffffff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: background-color 0.15s ease, transform 0.15s ease;
    }

    .cat-modal-close:hover {
        background: rgba(255, 255, 255, 0.28);
        transform: rotate(90deg);
    }

    .cat-modal-icon-wrap {
        position: relative;
        z-index: 2;
        width: 66px;
        height: 66px;
        margin: 0 auto 12px;
        border-radius: 22px;
        background: rgba(255, 255, 255, 0.20);
        border: 1.5px solid rgba(255, 255, 255, 0.45);
        backdrop-filter: blur(8px);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 26px;
        color: #ffffff;
        animation: catPulseGlow 2.2s infinite;
    }

    .cat-modal-icon-check {
        position: absolute;
        right: -6px;
        bottom: -6px;
        width: 24px;
        height: 24px;
        border-radius: 9999px;
        background: #ffffff;
        color: #059669;
        font-size: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 10px rgba(6, 78, 59, 0.35);
    }

    .cat-modal-eyebrow {
        position: relative;
        z-index: 2;
        display: inline-block;
        padding: 4px 12px;
        border-radius: 9999px;
        background: rgba(255, 255, 255, 0.18);
        border: 1px solid rgba(255, 255, 255, 0.28);
        font-size: 10.5px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        margin-bottom: 8px;
    }

    .cat-summary-box {
        border-radius: 20px;
        background: linear-gradient(180deg, #f8fafc 0%, #f0fdf9 100%);
        border: 1px solid #d1fae5;
        padding: 16px;
        display: flex;
        align-items: flex-start;
        gap: 14px;
    }

    .cat-preview-thumb {
        width: 64px;
        height: 64px;
        border-radius: 16px;
        background: #ffffff;
        border: 1px solid #cceee2;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        flex-shrink: 0;
        color: #00C897;
        font-size: 22px;
        box-shadow: 0 6px 14px -6px rgba(5, 150, 105, 0.20);
    }

    .cat-preview-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .cat-modal-btn-cancel {
        flex: 1;
        padding: 11px 18px;
        border-radius: 16px;
        border: 1px solid #e2e8f0;
        background: #ffffff;
        color: #475569;
        font-size: 13.5px;
        font-weight: 700;
        cursor: pointer;
        transition: background-color 0.15s ease, color 0.15s ease, border-color 0.15s ease;
    }

    .cat-modal-btn-cancel:hover {
        background: #f8fafc;
        border-color: #cbd5e1;
        color: #0f172a;
    }

    .cat-modal-btn-confirm {
        flex: 1.35;
        padding: 11px 20px;
        border-radius: 16px;
        border: none;
        background: linear-gradient(135deg, #00C897 0%, #059669 100%);
        color: #ffffff;
        font-size: 13.5px;
        font-weight: 800;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        box-shadow: 0 12px 24px -8px rgba(0, 200, 151, 0.55);
        transition: transform 0.15s ease, box-shadow 0.15s ease;
    }

    .cat-modal-btn-confirm:hover:not(:disabled) {
        transform: translateY(-1px);
        box-shadow: 0 16px 28px -8px rgba(5, 150, 105, 0.65);
    }

    .cat-modal-btn-confirm:disabled {
        opacity: 0.75;
        cursor: wait;
    }

    .cat-status-pill {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 3px 10px;
        border-radius: 9999px;
        font-size: 11px;
        font-weight: 800;
        flex-shrink: 0;
    }

    .cat-status-pill--active {
        background: #d1fae5;
        color: #047857;
    }

    .cat-status-pill--inactive {
        background: #f1f5f9;
        color: #475569;
    }
</style>

<div class="max-w-2xl mx-auto space-y-6">

    <!-- ENCABEZADO -->
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-black text-gray-900">Nueva Categoría</h2>
            <p class="text-xs text-gray-500">Crea una clasificación para agrupar los productos de la tienda</p>
        </div>
        <a href="{{ route('admin.categorias.index') }}" class="text-xs font-bold text-gray-600 hover:text-gray-900 flex items-center gap-1">
            <i class="fa-solid fa-arrow-left"></i> Volver al listado
        </a>
    </div>

    <!-- FORMULARIO -->
    <div class="bg-white p-8 rounded-2xl border border-gray-100 shadow-sm">
        @if ($errors->any())
            <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-xs text-red-700">
                <p class="font-bold text-red-800 mb-1 flex items-center gap-2">
                    <i class="fa-solid fa-circle-exclamation"></i> No se pudo guardar la categoría:
                </p>
                <ul class="list-disc pl-5 space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form id="formCrearCategoria" action="{{ route('admin.categorias.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <!-- Nombre -->
            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Nombre de la Categoría *</label>
                <input type="text" id="inputCatNombre" name="nombre" value="{{ old('nombre') }}" placeholder="Ej: TECNOLOGÍA, BEBIDAS, ROPA..." required
                    class="w-full rounded-xl border-gray-200 focus:border-[#00C897] focus:ring-[#00C897] text-sm">
                @error('nombre') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Descripción -->
            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Descripción (Opcional)</label>
                <textarea id="inputCatDescripcion" name="descripcion" rows="3" placeholder="Breve detalle sobre los artículos de esta categoría..."
                    class="w-full rounded-xl border-gray-200 focus:border-[#00C897] focus:ring-[#00C897] text-sm">{{ old('descripcion') }}</textarea>
                @error('descripcion') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Estado -->
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Estado *</label>
                    <select id="inputCatEstado" name="estado" class="w-full rounded-xl border-gray-200 focus:border-[#00C897] focus:ring-[#00C897] text-sm">
                        <option value="active" {{ old('estado') == 'active' ? 'selected' : '' }}>Activo</option>
                        <option value="inactive" {{ old('estado') == 'inactive' ? 'selected' : '' }}>Inactivo</option>
                    </select>
                    @error('estado') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Imagen -->
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Icono / Imagen</label>
                    <input type="file" id="inputCatImagen" name="imagen" accept=".png,.jpg,.jpeg,.webp,.gif,.svg,image/*"
                        class="w-full text-xs text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100">
                    <p class="text-[11px] text-gray-400 mt-1">Formatos: PNG, JPG, WEBP, GIF o SVG · Máximo 5 MB</p>
                    @error('imagen') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <!-- Botones -->
            <div class="pt-4 border-t border-gray-100 flex items-center justify-end gap-3">
                <a href="{{ route('admin.categorias.index') }}" class="px-5 py-2.5 text-sm font-semibold text-gray-600 hover:text-gray-900 transition">Cancelar</a>
                <button type="submit" id="btnAbrirModalGuardarCategoria" class="bg-[#00C897] hover:bg-[#009e77] text-white text-sm font-bold py-2.5 px-6 rounded-xl transition shadow-md shadow-emerald-500/20 cursor-pointer">
                    Guardar Categoría
                </button>
            </div>
        </form>
    </div>

</div>

{{-- ============================================
     MODAL LLAMATIVO DE CONFIRMACIÓN (BORDES REDONDEADOS)
     ============================================ --}}
<div id="modalConfirmarGuardarCategoria"
     class="cat-confirm-overlay"
     role="dialog"
     aria-modal="true"
     aria-labelledby="modalConfirmarCatTitulo">

    <div class="cat-confirm-card">
        {{-- Cabecera vibrante con icono --}}
        <div class="cat-modal-hero">
            <button type="button" id="btnCerrarModalGuardarCat" class="cat-modal-close" title="Cerrar">
                <i class="fa-solid fa-xmark text-sm"></i>
            </button>

            <div class="cat-modal-icon-wrap">
                <i class="fa-solid fa-tags"></i>
                <span class="cat-modal-icon-check">
                    <i class="fa-solid fa-check"></i>
                </span>
            </div>

            <span class="cat-modal-eyebrow">Confirmación de Registro</span>
            <h3 id="modalConfirmarCatTitulo" class="text-xl font-black tracking-tight relative" style="z-index: 2;">
                ¿Guardar nueva categoría?
            </h3>
            <p class="text-xs mt-1 relative" style="color: rgba(236, 253, 245, 0.92); z-index: 2;">
                Revisa el resumen antes de publicar esta clasificación en Central Box.
            </p>
        </div>

        {{-- Cuerpo con vista previa en vivo --}}
        <div class="space-y-5" style="padding: 24px;">
            <div class="cat-summary-box">
                <div class="cat-preview-thumb" id="previewCatThumbBox">
                    <i class="fa-solid fa-tag"></i>
                </div>

                <div class="flex-1 min-w-0 space-y-1.5">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <h4 id="previewCatNombre" class="text-base font-black text-gray-900 truncate">Categoría</h4>
                        <span id="previewCatEstado" class="cat-status-pill cat-status-pill--active">
                            Activo
                        </span>
                    </div>

                    <p id="previewCatDescripcion" class="text-xs text-gray-600 leading-relaxed" style="display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden;">
                        Sin descripción adicional.
                    </p>

                    <div class="pt-1 flex items-center gap-1.5 text-[11px] font-semibold text-gray-500">
                        <i class="fa-regular fa-image" style="color: #059669;"></i>
                        <span id="previewCatImagenNombre" class="truncate">Sin imagen adjunta</span>
                    </div>
                </div>
            </div>

            {{-- Botones redondeados del modal --}}
            <div class="flex items-center gap-3">
                <button type="button" id="btnCancelarModalGuardarCat" class="cat-modal-btn-cancel">
                    Seguir editando
                </button>
                <button type="button" id="btnConfirmarEnvioCategoria" class="cat-modal-btn-confirm">
                    <i class="fa-solid fa-circle-check"></i>
                    <span>Sí, Guardar Categoría</span>
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        const form = document.getElementById('formCrearCategoria');
        const modal = document.getElementById('modalConfirmarGuardarCategoria');
        const btnCerrar = document.getElementById('btnCerrarModalGuardarCat');
        const btnCancelar = document.getElementById('btnCancelarModalGuardarCat');
        const btnConfirmar = document.getElementById('btnConfirmarEnvioCategoria');

        const inputNombre = document.getElementById('inputCatNombre');
        const inputDescripcion = document.getElementById('inputCatDescripcion');
        const inputEstado = document.getElementById('inputCatEstado');
        const inputImagen = document.getElementById('inputCatImagen');

        const previewNombre = document.getElementById('previewCatNombre');
        const previewDescripcion = document.getElementById('previewCatDescripcion');
        const previewEstado = document.getElementById('previewCatEstado');
        const previewImagenNombre = document.getElementById('previewCatImagenNombre');
        const previewThumbBox = document.getElementById('previewCatThumbBox');

        let confirmado = false;
        const defaultConfirmHtml = btnConfirmar ? btnConfirmar.innerHTML : '';

        function poblarResumenCategoria() {
            const nombre = (inputNombre.value || '').trim();
            const descripcion = (inputDescripcion.value || '').trim();
            const esActivo = inputEstado.value === 'active';

            previewNombre.textContent = nombre !== '' ? nombre : 'Sin nombre';
            previewDescripcion.textContent = descripcion !== '' ? descripcion : 'Sin descripción adicional.';

            if (esActivo) {
                previewEstado.textContent = 'Activo';
                previewEstado.className = 'cat-status-pill cat-status-pill--active';
            } else {
                previewEstado.textContent = 'Inactivo';
                previewEstado.className = 'cat-status-pill cat-status-pill--inactive';
            }

            const archivo = inputImagen.files && inputImagen.files[0];
            if (archivo) {
                const pesaMasDe5Mb = archivo.size > 5 * 1024 * 1024;
                previewImagenNombre.textContent = pesaMasDe5Mb
                    ? archivo.name + ' (supera los 5 MB permitidos)'
                    : archivo.name;
                previewImagenNombre.style.color = pesaMasDe5Mb ? '#dc2626' : '';
                btnConfirmar.disabled = pesaMasDe5Mb;

                const reader = new FileReader();
                reader.onload = function (ev) {
                    previewThumbBox.innerHTML = '';
                    const img = document.createElement('img');
                    img.src = ev.target.result;
                    img.alt = 'Vista previa de categoría';
                    previewThumbBox.appendChild(img);
                };
                reader.readAsDataURL(archivo);
            } else {
                previewImagenNombre.textContent = 'Sin imagen adjunta';
                previewImagenNombre.style.color = '';
                btnConfirmar.disabled = false;
                previewThumbBox.innerHTML = '<i class="fa-solid fa-tag"></i>';
            }
        }

        function abrirModalConfirmacion() {
            poblarResumenCategoria();
            modal.classList.add('is-open');
        }

        function cerrarModalConfirmacion() {
            modal.classList.remove('is-open');
        }

        form?.addEventListener('submit', function (event) {
            if (confirmado) {
                return;
            }
            event.preventDefault();

            if (!form.reportValidity()) {
                return;
            }

            abrirModalConfirmacion();
        });

        btnConfirmar?.addEventListener('click', function () {
            if (btnConfirmar.disabled) {
                return;
            }
            confirmado = true;
            btnConfirmar.disabled = true;
            btnConfirmar.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i><span>Guardando...</span>';
            HTMLFormElement.prototype.submit.call(form);
        });

        window.addEventListener('pageshow', function () {
            confirmado = false;
            if (btnConfirmar) {
                btnConfirmar.disabled = false;
                btnConfirmar.innerHTML = defaultConfirmHtml;
            }
        });

        btnCerrar?.addEventListener('click', cerrarModalConfirmacion);
        btnCancelar?.addEventListener('click', cerrarModalConfirmacion);

        modal?.addEventListener('click', function (event) {
            if (event.target === modal) {
                cerrarModalConfirmacion();
            }
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && modal?.classList.contains('is-open')) {
                cerrarModalConfirmacion();
            }
        });
    })();
</script>
@endpush
