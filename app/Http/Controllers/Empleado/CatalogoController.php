<?php

namespace App\Http\Controllers\Empleado;

use App\Http\Controllers\Controller;
use App\Models\Categoria;
use App\Models\MetodoPago;
use App\Models\Producto;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class CatalogoController extends Controller
{
    /**
     * Obtiene los datos compartidos del catálogo disponible y del POS para el vendedor.
     *
     * @return array{
     *     productos: Collection<int, Producto>,
     *     categorias: Collection<int, Categoria>,
     *     clientes: Collection<int, User>,
     *     productosPos: Collection<int, Producto>,
     *     metodosPago: Collection<int, MetodoPago>,
     *     productosMeta: Collection<int, array{id: int, texto: string, categoria_id: string}>
     * }
     */
    public static function datosDisponibles(): array
    {
        $hoy = now()->toDateString();

        $productos = Producto::with([
            'categoria',
            'promociones' => function ($consulta) use ($hoy): void {
                $consulta->where('estado', 'aprobada')
                    ->where('activa', true)
                    ->whereDate('fecha_inicio', '<=', $hoy)
                    ->whereDate('fecha_fin', '>=', $hoy);
            },
        ])
            ->where('activo', true)
            ->where('stock', '>', 0)
            ->orderBy('nombre')
            ->get();

        $categorias = Categoria::whereIn('estado', ['active', 'activo'])
            ->orderBy('nombre')
            ->get();

        $clientes = User::whereIn('rol', ['Cliente', 'cliente'])
            ->orderBy('nombre')
            ->get();

        $productosPos = $productos;

        $metodosPago = MetodoPago::whereIn('estado', ['activo', 'active'])
            ->orderBy('nombre')
            ->get();

        $productosMeta = $productos->map(function (Producto $prod): array {
            return [
                'id' => $prod->id,
                'texto' => mb_strtolower($prod->nombre . ' ' . ($prod->descripcion ?? '')),
                'categoria_id' => (string) $prod->categoria_id,
            ];
        })->values();

        return compact(
            'productos',
            'categorias',
            'clientes',
            'productosPos',
            'metodosPago',
            'productosMeta'
        );
    }

    /**
     * Muestra el catálogo de productos activos con stock disponible para el vendedor.
     */
    public function index(): View
    {
        return view('Empleado.catalogo', self::datosDisponibles());
    }
}
