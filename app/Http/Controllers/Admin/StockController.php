<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MovimientoInventario;
use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class StockController extends Controller
{
    /**
     * Obtiene existencias ordenadas por prioridad de reposición y movimientos recientes del Kardex.
     *
     * @return array{
     *     productosStock: Collection<int, Producto>,
     *     movimientosStock: Collection<int, MovimientoInventario>,
     *     stockMeta: Collection<int, array{id: int, texto: string, estado_stock: string}>,
     *     conteoAgotados: int,
     *     conteoCriticos: int,
     *     conteoOptimos: int
     * }
     */
    public static function datosConsultaInventario(): array
    {
        $productosStock = Producto::with('categoria')
            ->orderBy('stock', 'asc')
            ->orderBy('nombre')
            ->get();

        $movimientosStock = MovimientoInventario::with(['producto', 'usuario'])
            ->orderBy('id', 'desc')
            ->take(15)
            ->get();

        $stockMeta = $productosStock->map(function (Producto $prod): array {
            $estadoStock = 'optimo';
            if ($prod->stock <= 0) {
                $estadoStock = 'agotado';
            } elseif ($prod->stock <= $prod->stock_minimo) {
                $estadoStock = 'critico';
            }

            return [
                'id' => $prod->id,
                'texto' => mb_strtolower($prod->nombre . ' ' . ($prod->categoria->nombre ?? '')),
                'estado_stock' => $estadoStock,
            ];
        })->values();

        $conteoAgotados = $productosStock->where('stock', '<=', 0)->count();
        $conteoCriticos = $productosStock->filter(function (Producto $prod): bool {
            return $prod->stock > 0 && $prod->stock <= $prod->stock_minimo;
        })->count();
        $conteoOptimos = $productosStock->filter(function (Producto $prod): bool {
            return $prod->stock > $prod->stock_minimo;
        })->count();

        return compact(
            'productosStock',
            'movimientosStock',
            'stockMeta',
            'conteoAgotados',
            'conteoCriticos',
            'conteoOptimos'
        );
    }

    public function index()
    {
        $productos = Producto::with('categoria')->orderBy('stock', 'asc')->paginate(12);
        $movimientos = MovimientoInventario::with(['producto', 'usuario'])
            ->orderBy('id', 'desc')
            ->take(15)
            ->get();

        return view('admin.stock.index', compact('productos', 'movimientos'));
    }

    public function ajustar(Request $request, Producto $producto)
    {
        $request->validate([
            'tipo'     => 'required|in:entrada,salida,ajuste',
            'cantidad' => 'required|integer|min:1',
            'motivo'   => 'required|string|max:255',
        ]);

        DB::transaction(function () use ($request, $producto) {
            $stockAnterior = $producto->stock;
            $cantidad = (int) $request->cantidad;

            if ($request->tipo === 'entrada') {
                $stockNuevo = $stockAnterior + $cantidad;
            } elseif ($request->tipo === 'salida') {
                if ($stockAnterior < $cantidad) {
                    throw new \Exception('No hay suficiente stock disponible para realizar esta salida.');
                }
                $stockNuevo = $stockAnterior - $cantidad;
            } else { // ajuste directo
                $stockNuevo = $cantidad;
            }

            // Actualizamos producto
            $producto->update(['stock' => $stockNuevo]);

            // Guardamos movimiento
            MovimientoInventario::create([
                'producto_id'    => $producto->id,
                'usuario_id'     => auth()->id(),
                'tipo'           => $request->tipo,
                'cantidad'       => $cantidad,
                'stock_anterior' => $stockAnterior,
                'stock_nuevo'    => $stockNuevo,
                'motivo'         => $request->motivo,
            ]);
        });

        return back()->with('success', "Stock actualizado con éxito para {$producto->nombre}.");
    }
}
