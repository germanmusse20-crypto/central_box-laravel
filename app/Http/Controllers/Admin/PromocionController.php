<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Promocion;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PromocionController extends Controller
{
    /**
     * Muestra el módulo de gestión de promociones de todos los vendedores.
     */
    public function index(): View
    {
        $promociones = Promocion::with(['producto.categoria', 'solicitante'])
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get();

        $promosMeta = [];
        foreach ($promociones as $promo) {
            $estadoLower = strtolower((string) $promo->estado);
            $estadoEfectivo = ($estadoLower === 'aprobada' && ! $promo->activa)
                ? 'desactivada'
                : $estadoLower;

            $promosMeta[$promo->id] = [
                'id'              => $promo->id,
                'nombre'          => $promo->nombre,
                'descripcion'     => $promo->descripcion,
                'producto'        => $promo->producto->nombre ?? 'Producto eliminado',
                'vendedor'        => $promo->solicitante->nombre ?? 'Vendedor',
                'descuento'       => (int) $promo->descuento,
                'estado'          => $estadoLower,
                'activa'          => (bool) $promo->activa,
                'estado_efectivo' => $estadoEfectivo,
            ];
        }

        return view('admin.Promociones.index', compact('promociones', 'promosMeta'));
    }

    /**
     * Aprueba y activa una promoción solicitada por un vendedor.
     */
    public function aprobar(Request $request, int $id): RedirectResponse|JsonResponse
    {
        $promocion = Promocion::findOrFail($id);

        DB::transaction(function () use ($promocion): void {
            $promocion->update([
                'estado' => 'aprobada',
                'activa' => true,
            ]);

            DB::table('solicitud_promocion')
                ->where('id_promocion', $promocion->id)
                ->update(['estado' => 'aprobada']);
        });

        $message = "Promoción \"{$promocion->nombre}\" aprobada y activada.";

        if ($request->expectsJson()) {
            return response()->json([
                'ok'      => true,
                'message' => $message,
            ]);
        }

        return back()->with('success', $message);
    }

    /**
     * Cancela o rechaza una promoción solicitada o vigente.
     */
    public function rechazar(Request $request, int $id): RedirectResponse|JsonResponse
    {
        $promocion = Promocion::findOrFail($id);

        DB::transaction(function () use ($promocion): void {
            $promocion->update([
                'estado' => 'rechazada',
                'activa' => false,
            ]);

            DB::table('solicitud_promocion')
                ->where('id_promocion', $promocion->id)
                ->update(['estado' => 'cancelada']);
        });

        $message = "Promoción \"{$promocion->nombre}\" cancelada exitosamente.";

        if ($request->expectsJson()) {
            return response()->json([
                'ok'      => true,
                'message' => $message,
            ]);
        }

        return back()->with('success', $message);
    }

    /**
     * Activa o desactiva una promoción aprobada sin eliminarla.
     */
    public function toggleActiva(Request $request, int $id): RedirectResponse|JsonResponse
    {
        $promocion = Promocion::findOrFail($id);

        if (strtolower((string) $promocion->estado) !== 'aprobada') {
            $errorMsg = 'Solo se pueden activar o desactivar promociones aprobadas.';

            if ($request->expectsJson()) {
                return response()->json(['ok' => false, 'message' => $errorMsg], 422);
            }

            return back()->with('error', $errorMsg);
        }

        $nuevoEstadoActiva = ! $promocion->activa;

        DB::transaction(function () use ($promocion, $nuevoEstadoActiva): void {
            $promocion->update(['activa' => $nuevoEstadoActiva]);

            DB::table('solicitud_promocion')
                ->where('id_promocion', $promocion->id)
                ->update(['estado' => $nuevoEstadoActiva ? 'aprobada' : 'desactivada']);
        });

        $message = $nuevoEstadoActiva
            ? "Promoción \"{$promocion->nombre}\" reactivada exitosamente."
            : "Promoción \"{$promocion->nombre}\" desactivada exitosamente.";

        if ($request->expectsJson()) {
            return response()->json([
                'ok'      => true,
                'activa'  => $nuevoEstadoActiva,
                'message' => $message,
            ]);
        }

        return back()->with('success', $message);
    }

    /**
     * Elimina permanentemente una promoción y su historial de solicitud asociado.
     */
    public function destroy(Request $request, int $id): RedirectResponse|JsonResponse
    {
        $promocion = Promocion::findOrFail($id);
        $nombre = $promocion->nombre;

        DB::transaction(function () use ($promocion): void {
            DB::table('solicitud_promocion')
                ->where('id_promocion', $promocion->id)
                ->delete();

            $promocion->delete();
        });

        $message = "Promoción \"{$nombre}\" eliminada permanentemente.";

        if ($request->expectsJson()) {
            return response()->json([
                'ok'      => true,
                'message' => $message,
            ]);
        }

        return back()->with('success', $message);
    }
}
