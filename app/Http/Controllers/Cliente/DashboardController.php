<?php

namespace App\Http\Controllers\Cliente;

use App\Http\Controllers\Controller;
use App\Models\Venta;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Muestra el panel personal del cliente con sus compras recientes y total comprado.
     */
    public function index(): View
    {
        $clienteId = Auth::id();

        $misCompras = Venta::withCount('detalles')
            ->where('id_cliente', $clienteId)
            ->orderBy('id_venta', 'desc')
            ->take(5)
            ->get();

        $totalGastado = Venta::where('id_cliente', $clienteId)
            ->whereIn('estado', ['pagado', 'completada'])
            ->sum('total');

        $hora = Carbon::now('America/Bogota')->hour;
        if ($hora >= 5 && $hora < 12) {
            $saludo = 'Buenos días';
        } elseif ($hora >= 12 && $hora < 18) {
            $saludo = 'Buenas tardes';
        } else {
            $saludo = 'Buenas noches';
        }

        return view('cliente.dashboard', compact(
            'misCompras',
            'totalGastado',
            'saludo'
        ));
    }
}