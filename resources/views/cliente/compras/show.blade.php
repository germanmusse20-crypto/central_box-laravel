@extends('layouts.cliente')

@section('titulo', 'Comprobante #' . $venta->id_venta)

@section('contenido')
    <div style="max-width: 820px; margin: 0 auto;" class="space-y-6">
        <div class="cli-no-print flex flex-wrap items-center justify-between gap-4">
            <a href="{{ route('cliente.compras.index') }}" class="cli-btn-outline">
                <i class="fa-solid fa-arrow-left"></i> Volver a Mis compras
            </a>
            <button type="button" onclick="window.print()" class="cli-btn-primary">
                <i class="fa-solid fa-print"></i> Imprimir Comprobante
            </button>
        </div>

        @if($venta->estado === 'cancelado' || $venta->cancelado_en)
            <div class="cli-no-print rounded-2xl p-4 flex items-center gap-3"
                 style="background: linear-gradient(135deg, #fff1f2 0%, #fef2f2 100%); border: 1.5px solid #fecaca; color: #7f1d1d;">
                <span class="cli-icon-box" style="background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); color: #ffffff;">
                    <i class="fa-solid fa-ban"></i>
                </span>
                <div>
                    <p class="text-sm font-extrabold">Este pedido fue cancelado</p>
                    @if($venta->motivo_cancelacion)
                        <p class="text-xs mt-0.5" style="color: #991b1b;">
                            <strong>Motivo:</strong> {{ $venta->motivo_cancelacion }}
                        </p>
                    @endif
                    <p class="text-[11px] mt-0.5" style="color: #b91c1c;">
                        Informado por {{ $venta->empleadoCancelacion->nombre ?? 'un empleado de Central Box' }}
                        @if($venta->cancelado_en)
                            ({{ $venta->cancelado_en }})
                        @endif
                    </p>
                </div>
            </div>
        @elseif($venta->listo_recoger && !$venta->entregado_en)
            <div class="cli-no-print rounded-2xl p-4 flex items-center gap-3"
                 style="background: linear-gradient(135deg, #ecfdf5 0%, #f0f9ff 100%); border: 1.5px solid #6ee7b7; color: #064e3b;">
                <span class="cli-icon-box cli-icon-box--mint">
                    <i class="fa-solid fa-store"></i>
                </span>
                <div>
                    <p class="text-sm font-extrabold">¡Tu pedido ya está listo para recoger en tienda!</p>
                    <p class="text-xs" style="color: #065f46;">
                        Aviso enviado por {{ $venta->empleadoAviso->nombre ?? 'un empleado de Central Box' }}
                        @if($venta->aviso_recogida_en)
                            ({{ $venta->aviso_recogida_en }})
                        @endif
                    </p>
                </div>
            </div>
        @endif

        <div class="cli-card overflow-hidden">
            <div class="cli-module-hero" style="border-radius: 0; border-left: 0; border-right: 0; border-top: 0; box-shadow: none;">
                <div class="flex items-center gap-4 relative" style="z-index: 2;">
                    <span class="cli-icon-box cli-icon-box--purple" style="width: 52px; height: 52px; border-radius: 16px; font-size: 20px;">
                        <i class="fa-solid fa-file-invoice-dollar"></i>
                    </span>
                    <div>
                        <h1 class="cli-hero-title" style="font-size: 22px;">
                            Central <span class="cli-hero-title-accent">Box</span>
                        </h1>
                        <p class="cli-hero-sub" style="margin-top: 2px;">Comprobante de compra del cliente</p>
                    </div>
                </div>

                <div class="text-right relative" style="z-index: 2;">
                    @php
                        $esPagado = in_array(strtolower((string) $venta->estado), ['pagado', 'completada']);
                    @endphp
                    <span class="{{ $esPagado ? 'cli-badge-mint' : 'cli-badge-amber' }} uppercase mb-2">
                        {{ $venta->estado }}
                    </span>
                    <h2 class="text-xl font-black" style="color: var(--cli-text-dark);">FACTURA #{{ $venta->id_venta }}</h2>
                    <p class="text-xs font-semibold" style="color: var(--cli-text-muted);">Fecha: {{ $venta->fecha }}</p>
                </div>
            </div>

            <div style="padding: 26px 28px;">
                <div class="overflow-x-auto rounded-2xl" style="border: 1px solid var(--cli-border);">
                    <table class="cli-table">
                        <thead>
                            <tr>
                                <th>Producto</th>
                                <th class="text-center">Cant.</th>
                                <th class="text-right">Precio Unit.</th>
                                <th class="text-right">IVA</th>
                                <th class="text-right">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($venta->detalles as $det)
                                <tr>
                                    <td class="font-bold" style="color: var(--cli-text-dark);">{{ $det->producto->nombre ?? 'Producto' }}</td>
                                    <td class="text-center font-bold">{{ $det->cantidad }}</td>
                                    <td class="text-right">$ {{ number_format($det->precio_unitario, 0, ',', '.') }}</td>
                                    <td class="text-right">{{ $det->iva }}%</td>
                                    <td class="text-right font-extrabold" style="color: var(--cli-accent-strong);">$ {{ number_format($det->total_linea, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="pt-6 flex justify-end">
                    <div class="space-y-2 text-xs" style="width: 280px; background: var(--cli-surface-soft); border: 1px solid var(--cli-hero-border); border-radius: 16px; padding: 16px 20px;">
                        <div class="flex justify-between" style="color: var(--cli-text-muted);">
                            <span>Subtotal:</span>
                            <strong style="color: var(--cli-text-dark);">$ {{ number_format($venta->subtotal, 0, ',', '.') }}</strong>
                        </div>
                        <div class="flex justify-between" style="color: var(--cli-text-muted);">
                            <span>IVA:</span>
                            <strong style="color: var(--cli-text-dark);">$ {{ number_format($venta->iva_monto, 0, ',', '.') }}</strong>
                        </div>
                        <div class="flex justify-between items-center text-base font-black pt-2" style="border-top: 1px solid var(--cli-hero-border); color: var(--cli-text-dark);">
                            <span>TOTAL PAGADO:</span>
                            <span style="color:#059669;">$ {{ number_format($venta->total, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
