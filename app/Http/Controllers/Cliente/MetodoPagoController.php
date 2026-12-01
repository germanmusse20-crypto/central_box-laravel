<?php

namespace App\Http\Controllers\Cliente;

use App\Http\Controllers\Controller;
use App\Models\MetodoPago;
use Illuminate\View\View;

class MetodoPagoController extends Controller
{
    /**
     * Lista los medios de pago habilitados en Central Box para el cliente.
     */
    public function index(): View
    {
        $metodos = MetodoPago::whereIn('estado', ['activo', 'active'])
            ->orderBy('nombre')
            ->get();

        return view('cliente.metodos-pago', compact('metodos'));
    }
}