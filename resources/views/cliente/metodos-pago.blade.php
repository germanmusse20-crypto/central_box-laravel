@extends('layouts.cliente')

@section('titulo', 'Métodos de Pago')

@section('contenido')
    <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
        <div class="flex items-center gap-2 text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">
            <i class="fa-solid fa-credit-card text-[#00C897]"></i> Cuentas de Pago
        </div>
        <h1 class="text-2xl font-black text-gray-900">Métodos de Pago Disponibles</h1>
        <p class="text-xs text-gray-500 mt-0.5">Estos son los canales habilitados en Central Box para cancelar tus pedidos.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($metodos as $metodo)
            @php
                $nombreUpper = strtoupper($metodo->nombre);
                if (str_contains($nombreUpper, 'EFECTIVO')) {
                    $icono = 'fa-money-bill-wave';
                } elseif (str_contains($nombreUpper, 'NEQUI')) {
                    $icono = 'fa-mobile-screen-button';
                } elseif (str_contains($nombreUpper, 'DAVIPLATA')) {
                    $icono = 'fa-wallet';
                } elseif (str_contains($nombreUpper, 'TRANSFERENCIA')) {
                    $icono = 'fa-building-columns';
                } else {
                    $icono = 'fa-credit-card';
                }
            @endphp

            <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm space-y-3">
                <div class="flex items-center justify-between">
                    <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-[#00C897] border border-emerald-200 flex items-center justify-center text-xl">
                        <i class="fa-solid {{ $icono }}"></i>
                    </div>
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                        Disponible
                    </span>
                </div>
                <h2 class="text-lg font-bold text-gray-900">{{ $metodo->nombre }}</h2>
                <p class="text-xs text-gray-500 leading-relaxed">
                    {{ $metodo->descripcion ?: 'Canal habilitado para tus compras en Central Box.' }}
                </p>
            </div>
        @empty
            <div class="col-span-full bg-white p-12 rounded-2xl border border-gray-100 text-center text-gray-400">
                No hay métodos de pago activos en este momento.
            </div>
        @endforelse
    </div>
@endsection