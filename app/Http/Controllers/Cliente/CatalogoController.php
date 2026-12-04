<?php

namespace App\Http\Controllers\Cliente;

use App\Http\Controllers\Controller;
use App\Models\Categoria;
use App\Models\Producto;
use Illuminate\View\View;

class CatalogoController extends Controller
{
    /**
     * Muestra el catálogo de productos disponibles para el cliente.
     */
    public function index(): View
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

        $productosMeta = $productos->map(function (Producto $prod): array {
            return [
                'id' => $prod->id,
                'texto' => mb_strtolower($prod->nombre . ' ' . ($prod->descripcion ?? '')),
                'categoria_id' => (string) $prod->categoria_id,
            ];
        })->values();

        return view('cliente.catalogo', compact('productos', 'categorias', 'productosMeta'));
    }
}