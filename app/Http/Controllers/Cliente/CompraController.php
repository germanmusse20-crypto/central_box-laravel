<?php

namespace App\Http\Controllers\Cliente;

use App\Http\Controllers\Controller;
use App\Models\DetalleVenta;
use App\Models\MetodoPago;
use App\Models\MovimientoInventario;
use App\Models\Pago;
use App\Models\Producto;
use App\Models\Venta;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CompraController extends Controller
{
    /**
     * Lista todas las compras del cliente autenticado.
     */
    public function index(): View
    {
        $clienteId = Auth::id();

        $compras = Venta::withCount('detalles')
            ->where('id_cliente', $clienteId)
            ->orderBy('id_venta', 'desc')
            ->paginate(10);

        $totalGastado = Venta::where('id_cliente', $clienteId)
            ->whereIn('estado', ['pagado', 'completada'])
            ->sum('total');

        $conteoCompras = Venta::where('id_cliente', $clienteId)->count();

        return view('cliente.compras.index', compact('compras', 'totalGastado', 'conteoCompras'));
    }

    /**
     * Registra y procesa el pago de una compra directa o desde el carrito del cliente.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'id_metodo_pago'       => 'required|exists:metodos_pago,id',
            'origen'               => 'nullable|string|in:directo,carrito',
            'productos'            => 'required|array|min:1',
            'productos.*.id'       => 'required|integer|exists:productos,id',
            'productos.*.cantidad' => 'required|integer|min:1',
        ]);

        DB::beginTransaction();

        try {
            $metodoPago = MetodoPago::where('id', $validated['id_metodo_pago'])
                ->whereIn('estado', ['activo', 'active'])
                ->first();

            if (! $metodoPago) {
                throw new \RuntimeException('El método de pago seleccionado no está disponible.');
            }

            $cantidadesPorProducto = [];
            foreach ($validated['productos'] as $item) {
                $productoId = (int) $item['id'];
                $cantidadesPorProducto[$productoId] = ($cantidadesPorProducto[$productoId] ?? 0) + (int) $item['cantidad'];
            }

            $hoy = now()->toDateString();
            $subtotalGeneral = 0.0;
            $descuentoGeneral = 0.0;
            $ivaGeneral = 0.0;
            $itemsCalculados = [];

            foreach ($cantidadesPorProducto as $productoId => $cantidad) {
                $producto = Producto::where('activo', true)
                    ->lockForUpdate()
                    ->find($productoId);

                if (! $producto) {
                    throw new \RuntimeException('Uno de los productos seleccionados ya no está disponible.');
                }

                if ($producto->stock < $cantidad) {
                    throw new \RuntimeException("Stock insuficiente para {$producto->nombre}. Disponible: {$producto->stock}.");
                }

                $promoActiva = $producto->promociones()
                    ->where('estado', 'aprobada')
                    ->where('activa', true)
                    ->whereDate('fecha_inicio', '<=', $hoy)
                    ->whereDate('fecha_fin', '>=', $hoy)
                    ->orderByDesc('descuento')
                    ->first();

                $precioBase = (float) $producto->precio;
                $ivaPorcentaje = (float) $producto->iva;
                $descuentoPorcentaje = $promoActiva ? (float) $promoActiva->descuento : 0.0;

                $brutoLinea = $precioBase * $cantidad;
                $descuentoLinea = $brutoLinea * ($descuentoPorcentaje / 100);
                $subtotalLinea = $brutoLinea - $descuentoLinea;
                $ivaMontoLinea = $subtotalLinea * ($ivaPorcentaje / 100);
                $totalLinea = $subtotalLinea + $ivaMontoLinea;

                $subtotalGeneral += $subtotalLinea;
                $descuentoGeneral += $descuentoLinea;
                $ivaGeneral += $ivaMontoLinea;

                $itemsCalculados[] = [
                    'producto'       => $producto,
                    'cantidad'       => $cantidad,
                    'precio'         => $precioBase,
                    'descuento'      => $descuentoLinea,
                    'iva_porcentaje' => $ivaPorcentaje,
                    'subtotal'       => $subtotalLinea,
                    'iva_monto'      => $ivaMontoLinea,
                    'total_linea'    => $totalLinea,
                ];
            }

            $totalGeneral = $subtotalGeneral + $ivaGeneral;
            $ivaPrincipal = $itemsCalculados[0]['iva_porcentaje'] ?? 19.00;

            $pago = Pago::create([
                'id_metodo_pago' => $metodoPago->id,
                'monto'          => $totalGeneral,
                'fecha_pago'     => now(),
                'estado'         => 'pagado',
                'referencia'     => 'WEB-' . strtoupper(uniqid()),
            ]);

            $venta = Venta::create([
                'id_cliente' => Auth::id(),
                'id_usuario' => Auth::id(),
                'id_pago'    => $pago->id_pago,
                'fecha'      => now(),
                'subtotal'   => $subtotalGeneral,
                'descuento'  => $descuentoGeneral,
                'iva'        => $ivaPrincipal,
                'iva_monto'  => $ivaGeneral,
                'total'      => $totalGeneral,
                'estado'     => 'pagado',
                'tipo_venta' => 'online',
            ]);

            foreach ($itemsCalculados as $calc) {
                DetalleVenta::create([
                    'id_venta'        => $venta->id_venta,
                    'id_producto'     => $calc['producto']->id,
                    'cantidad'        => $calc['cantidad'],
                    'precio_unitario' => $calc['precio'],
                    'descuento'       => $calc['descuento'],
                    'iva'             => $calc['iva_porcentaje'],
                    'subtotal'        => $calc['subtotal'],
                    'iva_monto'       => $calc['iva_monto'],
                    'total_linea'     => $calc['total_linea'],
                ]);

                $stockAnterior = $calc['producto']->stock;
                $stockNuevo = $stockAnterior - $calc['cantidad'];
                $calc['producto']->update(['stock' => $stockNuevo]);

                MovimientoInventario::create([
                    'producto_id'    => $calc['producto']->id,
                    'usuario_id'     => Auth::id(),
                    'tipo'           => 'salida',
                    'cantidad'       => $calc['cantidad'],
                    'stock_anterior' => $stockAnterior,
                    'stock_nuevo'    => $stockNuevo,
                    'motivo'         => "Compra online #{$venta->id_venta}",
                ]);
            }

            DB::commit();

            $redirect = redirect()
                ->route('cliente.compras.show', $venta->id_venta)
                ->with('success', '¡Compra realizada y pagada con éxito!');

            if (($validated['origen'] ?? 'directo') === 'carrito') {
                $redirect->with('clear_cliente_cart', true);
            }

            return $redirect;
        } catch (\Throwable $e) {
            DB::rollBack();

            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Muestra el detalle o comprobante de una compra perteneciente al cliente autenticado.
     */
    public function show(int $id): View
    {
        $venta = Venta::with(['cliente', 'vendedor', 'empleadoAviso', 'empleadoCancelacion', 'detalles.producto'])
            ->where('id_cliente', Auth::id())
            ->where('id_venta', $id)
            ->firstOrFail();

        return view('cliente.compras.show', compact('venta'));
    }

    /**
     * Marca como visto el aviso de pedido listo para recoger en tienda.
     */
    public function marcarAvisoLeido(int $id): RedirectResponse
    {
        $venta = Venta::where('id_cliente', Auth::id())
            ->where('id_venta', $id)
            ->firstOrFail();

        $venta->update(['aviso_leido_cliente' => true]);

        return back();
    }

    /**
     * Marca como visto el aviso de cancelación del pedido.
     */
    public function marcarCancelacionLeida(int $id): RedirectResponse
    {
        $venta = Venta::where('id_cliente', Auth::id())
            ->where('id_venta', $id)
            ->firstOrFail();

        $venta->update(['cancelacion_leida_cliente' => true]);

        return back();
    }
}