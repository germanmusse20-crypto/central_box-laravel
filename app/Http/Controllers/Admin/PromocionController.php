<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Promocion;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class PromocionController extends Controller
{
    /**
     * Aprueba una solicitud de promoción enviada por un vendedor.
     */
    public function aprobar(int $id): RedirectResponse
    {
        $promocion = Promocion::findOrFail($id);

        DB::transaction(function () use ($promocion): void {
            $promocion->update(['estado' => 'aprobada']);

            DB::table('solicitud_promocion')
                ->where('id_promocion', $promocion->id)
                ->update(['estado' => 'aprobada']);
        });

        return back()->with('success', "Promoción \"{$promocion->nombre}\" aprobada y activada.");
    }

    /**
     * Rechaza una solicitud de promoción enviada por un vendedor.
     */
    public function rechazar(int $id): RedirectResponse
    {
        $promocion = Promocion::findOrFail($id);

        DB::transaction(function () use ($promocion): void {
            $promocion->update(['estado' => 'rechazada']);

            DB::table('solicitud_promocion')
                ->where('id_promocion', $promocion->id)
                ->update(['estado' => 'rechazada']);
        });

        return back()->with('success', "Promoción \"{$promocion->nombre}\" rechazada.");
    }
}
