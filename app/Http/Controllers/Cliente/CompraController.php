<?php

namespace App\Http\Controllers\Cliente;

use App\Http\Controllers\Controller;
use App\Models\Venta;
use Illuminate\Support\Facades\Auth;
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
     * Muestra el detalle o comprobante de una compra perteneciente al cliente autenticado.
     */
    public function show(int $id): View
    {
        $venta = Venta::with(['cliente', 'vendedor', 'detalles.producto'])
            ->where('id_cliente', Auth::id())
            ->where('id_venta', $id)
            ->firstOrFail();

        return view('cliente.compras.show', compact('venta'));
    }
}