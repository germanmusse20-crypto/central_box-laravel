<?php

namespace App\Http\Controllers\Empleado;

use App\Http\Controllers\Controller;
use App\Models\MovimientoInventario;
use App\Models\Pago;
use App\Models\Producto;
use App\Models\Venta;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CompraClienteController extends Controller
{
    /**
     * Lista las compras realizadas por los clientes para su revisión y aviso de recogida en tienda.
     */
    public function index(): View
    {
        $comprasClientes = Venta::with(['cliente', 'detalles.producto', 'empleadoAviso', 'empleadoCancelacion'])
            ->where('tipo_venta', 'online')
            ->whereHas('cliente', function ($consulta): void {
                $consulta->whereIn('rol', ['Cliente', 'cliente']);
            })
            ->orderByDesc('id_venta')
            ->get();

        $comprasMeta = $comprasClientes->map(function (Venta $venta): array {
            if ($venta->estado === 'cancelado' || $venta->cancelado_en) {
                $estadoRecogida = 'cancelado';
            } elseif ($venta->entregado_en) {
                $estadoRecogida = 'entregado';
            } elseif ($venta->listo_recoger) {
                $estadoRecogida = 'listo';
            } else {
                $estadoRecogida = 'pendiente';
            }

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

        if ($venta->estado === 'cancelado' || $venta->cancelado_en) {
            return back()->with('error', "El pedido #{$venta->id_venta} ya fue cancelado.");
        }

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

        if ($venta->estado === 'cancelado' || $venta->cancelado_en) {
            return back()->with('error', "No se puede entregar un pedido cancelado.");
        }

        $venta->update([
            'listo_recoger'       => true,
            'aviso_recogida_en'   => $venta->aviso_recogida_en ?? now(),
            'aviso_enviado_por'   => $venta->aviso_enviado_por ?? Auth::id(),
            'aviso_leido_cliente' => true,
            'entregado_en'        => now(),
        ]);

        return back()->with('success', "La compra #{$venta->id_venta} fue marcada como entregada.");
    }

    /**
     * Cancela una compra del cliente con su motivo, restaura stock y envía alerta al cliente.
     */
    public function cancelarPedido(Request $request, int $id): RedirectResponse
    {
        $validated = $request->validate([
            'motivo_cancelacion' => 'required|string|min:5|max:500',
        ], [
            'motivo_cancelacion.required' => 'Debes escribir el motivo de la cancelación para enviárselo al cliente.',
            'motivo_cancelacion.min'      => 'El motivo debe tener al menos 5 caracteres.',
        ]);

        $motivo = trim($validated['motivo_cancelacion']);

        DB::beginTransaction();

        try {
            $venta = Venta::with('detalles')
                ->where('id_venta', $id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($venta->entregado_en) {
                throw new \RuntimeException("El pedido #{$venta->id_venta} ya fue entregado y no puede cancelarse.");
            }

            if ($venta->estado === 'cancelado' || $venta->cancelado_en) {
                throw new \RuntimeException("El pedido #{$venta->id_venta} ya estaba cancelado.");
            }

            foreach ($venta->detalles as $detalle) {
                $producto = Producto::lockForUpdate()->find($detalle->id_producto);

                if ($producto) {
                    $stockAnterior = $producto->stock;
                    $stockNuevo = $stockAnterior + (int) $detalle->cantidad;
                    $producto->update(['stock' => $stockNuevo]);

                    MovimientoInventario::create([
                        'producto_id'    => $producto->id,
                        'usuario_id'     => Auth::id(),
                        'tipo'           => 'entrada',
                        'cantidad'       => (int) $detalle->cantidad,
                        'stock_anterior' => $stockAnterior,
                        'stock_nuevo'    => $stockNuevo,
                        'motivo'         => "Cancelación pedido #{$venta->id_venta}: {$motivo}",
                    ]);
                }
            }

            if ($venta->id_pago) {
                Pago::where('id_pago', $venta->id_pago)->update(['estado' => 'cancelado']);
            }

            $venta->update([
                'estado'                    => 'cancelado',
                'listo_recoger'             => false,
                'aviso_leido_cliente'       => true,
                'cancelado_en'              => now(),
                'cancelado_por'             => Auth::id(),
                'motivo_cancelacion'        => $motivo,
                'cancelacion_leida_cliente' => false,
            ]);

            DB::commit();

            return back()->with(
                'success',
                "Pedido #{$venta->id_venta} cancelado y aviso enviado al cliente con el motivo indicado."
            );
        } catch (\Throwable $e) {
            DB::rollBack();

            return back()->with('error', $e->getMessage());
        }
    }
}
