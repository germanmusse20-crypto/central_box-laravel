<?php

namespace App\Http\Controllers\Empleado;

use App\Http\Controllers\Controller;
use App\Models\Venta;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CompraClienteController extends Controller
{
    /**
     * Lista las compras realizadas por los clientes para su revisión y aviso de recogida en tienda.
     */
    public function index(): View
    {
        $comprasClientes = Venta::with(['cliente', 'detalles.producto', 'empleadoAviso'])
            ->where('tipo_venta', 'online')
            ->whereHas('cliente', function ($consulta): void {
                $consulta->whereIn('rol', ['Cliente', 'cliente']);
            })
            ->orderByDesc('id_venta')
            ->get();

        $comprasMeta = $comprasClientes->map(function (Venta $venta): array {
            $estadoRecogida = $venta->entregado_en
                ? 'entregado'
                : ($venta->listo_recoger ? 'listo' : 'pendiente');

            $productosTexto = $venta->detalles
                ->map(fn ($det): string => (string) ($det->producto->nombre ?? ''))
                ->implode(' ');

            $clienteTexto = trim(
                ($venta->cliente->nombre ?? '') . ' ' .
                ($venta->cliente->email ?? '') . ' ' .
                ($venta->cliente->telefono ?? '')
            );

            return [
                'id'     => (int) $venta->id_venta,
                'estado' => $estadoRecogida,
                'texto'  => mb_strtolower('#' . $venta->id_venta . ' ' . $clienteTexto . ' ' . $productosTexto),
            ];
        })->values();

        return view('Empleado.compras-clientes', compact('comprasClientes', 'comprasMeta'));
    }

    /**
     * Marca una compra de cliente como lista para recoger en tienda y genera la alerta para el cliente.
     */
    public function avisarListo(int $id): RedirectResponse
    {
        $venta = Venta::where('id_venta', $id)->firstOrFail();

        $venta->update([
            'listo_recoger'       => true,
            'aviso_recogida_en'   => now(),
            'aviso_enviado_por'   => Auth::id(),
            'aviso_leido_cliente' => false,
        ]);

        return back()->with(
            'success',
            "¡Aviso enviado al cliente! El pedido #{$venta->id_venta} ya aparece como listo para recoger en tienda."
        );
    }

    /**
     * Marca la compra como entregada al cliente en tienda.
     */
    public function marcarEntregado(int $id): RedirectResponse
    {
        $venta = Venta::where('id_venta', $id)->firstOrFail();

        $venta->update([
            'listo_recoger'       => true,
            'aviso_recogida_en'   => $venta->aviso_recogida_en ?? now(),
            'aviso_enviado_por'   => $venta->aviso_enviado_por ?? Auth::id(),
            'aviso_leido_cliente' => true,
            'entregado_en'        => now(),
        ]);

        return back()->with('success', "La compra #{$venta->id_venta} fue marcada como entregada.");
    }
}
