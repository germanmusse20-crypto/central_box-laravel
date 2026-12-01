<?php

namespace App\Http\Controllers\Cliente;

use App\Http\Controllers\Controller;
use App\Models\Venta;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LealtadController extends Controller
{
    /**
     * Calcula y muestra los puntos de lealtad acumulados por las compras del cliente.
     */
    public function index(): View
    {
        $comprasValidas = Venta::where('id_cliente', Auth::id())
            ->whereIn('estado', ['pagado', 'completada'])
            ->orderBy('id_venta', 'desc')
            ->get();

        $totalInvertido = (float) $comprasValidas->sum('total');
        $puntosTotales = (int) floor($totalInvertido / 1000);

        if ($puntosTotales >= 200) {
            $nivel = 'Oro';
            $siguienteMeta = null;
        } elseif ($puntosTotales >= 50) {
            $nivel = 'Plata';
            $siguienteMeta = 200;
        } else {
            $nivel = 'Bronce';
            $siguienteMeta = 50;
        }

        return view('cliente.lealtad', compact(
            'comprasValidas',
            'totalInvertido',
            'puntosTotales',
            'nivel',
            'siguienteMeta'
        ));
    }
}