@extends('layouts.cliente')

@section('titulo', 'Mi Perfil')

@section('contenido')
    <section class="cli-module-hero">
        <div class="flex items-center gap-4 relative" style="z-index: 2;">
            <div class="cli-icon-box cli-icon-box--purple" style="width: 60px; height: 60px; border-radius: 18px; font-size: 24px; font-weight: 900;">
                {{ strtoupper(substr($usuario->nombre ?? 'C', 0, 1)) }}
            </div>
            <div>
                <div class="cli-hero-eyebrow">
                    <i class="fa-solid fa-user-check"></i> Mi Cuenta Central Box
                </div>
                <h1 class="cli-hero-title">{{ $usuario->nombre }}</h1>
                <p class="cli-hero-sub" style="margin-top: 2px;">Actualiza tus datos de contacto y dirección de entrega.</p>
            </div>
        </div>

        <div class="cli-hero-stats">
            <span class="cli-badge-mint">
                <i class="fa-solid fa-circle-check"></i> Cliente Verificado
            </span>
        </div>
    </section>

    <div class="cli-card overflow-hidden">
        <div class="cli-card-header">
            <div class="flex items-center gap-3">
                <span class="cli-icon-box cli-icon-box--soft-purple">
                    <i class="fa-solid fa-user-pen"></i>
                </span>
                <div>
                    <h2 class="text-base font-extrabold" style="color: var(--cli-text-dark);">Información Personal y Envío</h2>
                    <p class="text-xs" style="color: var(--cli-text-muted);">Mantén tu correo, teléfono y dirección actualizados para tus entregas</p>
                </div>
            </div>
        </div>

        <form action="{{ route('cliente.perfil.update') }}" method="POST" class="space-y-6" style="padding: 26px 28px;">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="cli-label">Nombre Completo *</label>
                    <input type="text" name="nombre" value="{{ old('nombre', $usuario->nombre) }}" required class="cli-input">
                    @error('nombre') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="cli-label">Correo Electrónico *</label>
                    <input type="email" name="email" value="{{ old('email', $usuario->email) }}" required class="cli-input">
                    @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="cli-label">Teléfono / Celular</label>
                    <input type="text" name="telefono" value="{{ old('telefono', $usuario->telefono) }}" class="cli-input">
                    @error('telefono') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="cli-label">Dirección de Entrega</label>
                    <input type="text" name="direccion" value="{{ old('direccion', $usuario->direccion) }}" class="cli-input">
                    @error('direccion') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="flex justify-end pt-4" style="border-top: 1px solid var(--cli-border-divider);">
                <button type="submit" class="cli-btn-primary">
                    <i class="fa-solid fa-floppy-disk"></i> Guardar Cambios
                </button>
            </div>
        </form>
    </div>
@endsection
