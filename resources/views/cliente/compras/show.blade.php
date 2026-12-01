@extends('layouts.cliente')

@section('titulo', 'Comprobante #' . $venta->id_venta)

@section('contenido')
    <div class="max-w-3xl mx-auto space-y-6">
        <div class="flex items-center justify-between">
            <a href="{{ route('cliente.compras.index') }}" class="text-xs font-bold text-gray-600 hover:text-gray-900 flex items-center gap-1">
                <i class="fa-solid fa-arrow-left"></i> Volver a Mis compras
            </a>
            <button type="button" onclick="window.print()" class="bg-gray-900 hover:bg-black text-white text-xs font-bold py-2.5 px-5 rounded-xl transition flex items-center gap-2 shadow-sm cursor-pointer">
                <i class="fa-solid fa-print"></i> Imprimir Comprobante
            </button>
        </div>

        <div class="bg-white p-8 rounded-2xl border border-gray-100 shadow-sm text-gray-800">
            <div class="flex justify-between items-start pb-6 border-b border-gray-200">
                <div>
                    <h1 class="text-2xl font-black text-gray-900">Central <span class="text-[#00C897]">Box</span></h1>
                    <p class="text-xs text-gray-500 mt-1">Comprobante de compra del cliente</p>
                </div>
                <div class="text-right">
                    <span class="inline-block px-3 py-1 rounded-full text-xs font-extrabold bg-emerald-100 text-emerald-800 uppercase mb-1">
                        {{ $venta->estado }}
                    </span>
                    <h3 class="text-xl font-black text-gray-900">FACTURA #{{ $venta->id_venta }}</h3>
                    <p class="text-xs text-gray-400">Fecha: {{ $venta->fecha }}</p>
                </div>
            </div>

            <table class="w-full text-left text-xs my-6">
                <thead class="border-b border-gray-200 text-gray-400 uppercase tracking-wider">
                    <tr>
                        <th class="py-3">Producto</th>
                        <th class="py-3 text-center">Cant.</th>
                        <th class="py-3 text-right">Precio Unit.</th>
                        <th class="py-3 text-right">IVA</th>
                        <th class="py-3 text-right">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($venta->detalles as $det)
                        <tr>
                            <td class="py-3.5 font-bold text-gray-800">{{ $det->producto->nombre ?? 'Producto' }}</td>
                            <td class="py-3.5 text-center font-bold">{{ $det->cantidad }}</td>
                            <td class="py-3.5 text-right">$ {{ number_format($det->precio_unitario, 0, ',', '.') }}</td>
                            <td class="py-3.5 text-right">{{ $det->iva }}%</td>
                            <td class="py-3.5 text-right font-black text-gray-900">$ {{ number_format($det->total_linea, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="pt-4 border-t border-gray-200 flex justify-end">
                <div class="w-64 space-y-2 text-xs">
                    <div class="flex justify-between text-gray-600">
                        <span>Subtotal:</span>
                        <strong class="text-gray-900">$ {{ number_format($venta->subtotal, 0, ',', '.') }}</strong>
                    </div>
                    <div class="flex justify-between text-gray-600">
                        <span>IVA:</span>
                        <strong class="text-gray-900">$ {{ number_format($venta->iva_monto, 0, ',', '.') }}</strong>
                    </div>
                    <div class="flex justify-between text-base font-black text-gray-900 pt-2 border-t border-gray-200">
                        <span>TOTAL PAGADO:</span>
                        <span class="text-[#00C897]">$ {{ number_format($venta->total, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection