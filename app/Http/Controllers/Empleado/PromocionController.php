<?php

namespace App\Http\Controllers\Empleado;

use App\Http\Controllers\Controller;
use App\Models\Producto;
use App\Models\Promocion;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PromocionController extends Controller
{
    /**
     * Muestra las promociones vigentes, el formulario de solicitud y el historial del vendedor.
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
                $consulta->where('activo', true);
            })
            ->orderBy('fecha_fin')
            ->get();

        $productos = Producto::with('categoria')
            ->where('activo', true)
            ->orderBy('nombre')
            ->get();

        $misSolicitudes = Promocion::with(['producto.categoria'])
            ->where('solicitado_por', Auth::id())
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get();

        return view('Empleado.promociones', compact('promociones', 'productos', 'misSolicitudes'));
    }

    /**
     * Registra una nueva solicitud de promoción del vendedor para aprobación del administrador.
     */
    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'producto_id'  => 'required|integer|exists:productos,id',
            'nombre'       => 'required|string|max:255',
            'descripcion'  => 'nullable|string|max:500',
            'descuento'    => 'required|numeric|min:1|max:90',
            'fecha_inicio' => 'required|date|after_or_equal:today',
            'fecha_fin'    => 'required|date|after_or_equal:fecha_inicio',
        ], [
            'producto_id.required'        => 'Debes seleccionar un producto para la promoción.',
            'nombre.required'             => 'Ingresa un nombre para la campaña o promoción.',
            'descuento.min'               => 'El descuento debe ser al menos del 1%.',
            'descuento.max'               => 'El descuento no puede superar el 90%.',
            'fecha_inicio.after_or_equal' => 'La fecha de inicio no puede ser anterior a hoy.',
            'fecha_fin.after_or_equal'    => 'La fecha de fin debe ser igual o posterior a la fecha de inicio.',
        ]);

        $producto = Producto::where('activo', true)->find($validated['producto_id']);

        if (! $producto) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'El producto seleccionado no está activo o disponible.',
                ], 422);
            }

            return back()
                ->with('error', 'El producto seleccionado no está activo o disponible.')
                ->withInput();
        }

        DB::transaction(function () use ($validated, $producto): void {
            $promocion = Promocion::create([
                'producto_id'    => $producto->id,
                'nombre'         => trim($validated['nombre']),
                'descripcion'    => isset($validated['descripcion']) ? trim($validated['descripcion']) : null,
                'descuento'      => $validated['descuento'],
                'fecha_inicio'   => $validated['fecha_inicio'],
                'fecha_fin'      => $validated['fecha_fin'],
                'estado'         => 'pendiente',
                'activa'         => true,
                'solicitado_por' => Auth::id(),
            ]);

            DB::table('solicitud_promocion')->insert([
                'id_empleado'         => Auth::id(),
                'id_promocion'        => $promocion->id,
                'nombre_propuesta'    => trim($validated['nombre']),
                'descripcion'         => isset($validated['descripcion']) ? trim($validated['descripcion']) : null,
                'descuento_propuesto' => $validated['descuento'],
                'fecha_solicitud'     => now(),
                'estado'              => 'pendiente',
            ]);
        });

        if ($request->expectsJson()) {
            return response()->json([
                'ok'      => true,
                'message' => '¡Solicitud enviada al Administrador exitosamente!',
            ], 201);
        }

        return redirect()
            ->route('empleado.promociones.index')
            ->with('success', '¡Solicitud de promoción enviada al administrador para su aprobación!');
    }

    /**
     * Cancela una solicitud de promoción pendiente enviada por el vendedor autenticado.
     */
    public function destroy(Request $request, int $id): RedirectResponse|JsonResponse
    {
        $promocion = Promocion::where('id', $id)
            ->where('solicitado_por', Auth::id())
            ->firstOrFail();

        if ($promocion->estado !== 'pendiente') {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Solo puedes cancelar solicitudes que aún estén en estado pendiente.',
                ], 422);
            }

            return back()->with('error', 'Solo puedes cancelar solicitudes que aún estén en estado pendiente.');
        }

        DB::transaction(function () use ($promocion): void {
            DB::table('solicitud_promocion')
                ->where('id_promocion', $promocion->id)
                ->delete();

            $promocion->delete();
        });

        if ($request->expectsJson()) {
            return response()->json([
                'ok'      => true,
                'message' => '¡Solicitud cancelada exitosamente!',
            ]);
        }

        return redirect()
            ->route('empleado.promociones.index')
            ->with('success', '¡Solicitud de promoción cancelada exitosamente!');
    }
}