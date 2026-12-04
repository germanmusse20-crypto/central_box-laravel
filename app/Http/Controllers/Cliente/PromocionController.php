<?php

namespace App\Http\Controllers\Cliente;

use App\Http\Controllers\Controller;
use App\Models\Promocion;
use Illuminate\View\View;

class PromocionController extends Controller
{
    /**
     * Muestra las promociones aprobadas y vigentes en la tienda.
     */
    public function index(): View
    {
        $hoy = now()->toDateString();

        $promociones = Promocion::with(['producto.categoria'])
            ->where('estado', 'aprobada')
            ->where('activa', true)
            ->whereDate('fecha_inicio', '<=', $hoy)
            ->whereDate('fecha_fin', '>=', $hoy)
            ->whereHas('producto', function ($consulta): void {
                $consulta->where('activo', true)->where('stock', '>', 0);
            })
            ->orderBy('fecha_fin')
            ->get();

        return view('cliente.promociones', compact('promociones'));
    }
}