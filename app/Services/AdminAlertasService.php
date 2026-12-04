<?php

namespace App\Services;

use App\Models\MetodoPago;
use App\Models\Producto;
use App\Models\Promocion;
use App\Models\Venta;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AdminAlertasService
{
    /**
     * Recopila alertas de inventario, ventas, promociones solicitadas y estado del sistema.
     *
     * @return array{
     *     inventario: array{productos: Collection, agotados: int, total: int},
     *     ventas: array{pendientes: Collection, canceladas: Collection, total: int},
     *     promociones: array{solicitudes: Collection, total: int},
     *     sistema: array{incidencias: array<int, array{tipo: string, titulo: string, detalle: string, fecha: ?string}>, total: int},
     *     totalGeneral: int
     * }
     */
    public function resumen(): array
    {
        $productosCriticos = collect();
        $agotados = 0;
        $totalInventario = 0;

        $ventasPendientes = collect();
        $ventasCanceladas = collect();
        $totalVentas = 0;

        $solicitudesPromocion = collect();
        $totalPromociones = 0;

        try {
            $productosCriticos = Producto::with('categoria')
                ->where('activo', true)
                ->whereColumn('stock', '<=', 'stock_minimo')
                ->orderBy('stock')
                ->take(10)
                ->get();

            $totalInventario = Producto::where('activo', true)
                ->whereColumn('stock', '<=', 'stock_minimo')
                ->count();

            $agotados = Producto::where('activo', true)
                ->where('stock', '<=', 0)
                ->count();
        } catch (\Throwable $e) {
            // Si la tabla aún no está disponible, se continúa de forma segura.
        }

        try {
            $ventasPendientes = Venta::with('cliente')
                ->where('tipo_venta', 'online')
                ->where('estado', '!=', 'cancelado')
                ->whereNull('entregado_en')
                ->where('listo_recoger', false)
                ->orderByDesc('id_venta')
                ->take(6)
                ->get();

            $ventasCanceladas = Venta::with(['cliente', 'empleadoCancelacion'])
                ->where('estado', 'cancelado')
                ->orderByDesc('cancelado_en')
                ->take(5)
                ->get();

            $totalVentas = $ventasPendientes->count() + $ventasCanceladas->count();
        } catch (\Throwable $e) {
            // Se ignora si aún faltan columnas o tabla.
        }

        try {
            $solicitudesPromocion = Promocion::with(['producto.categoria', 'solicitante'])
                ->where('estado', 'pendiente')
                ->orderByDesc('created_at')
                ->orderByDesc('id')
                ->get();

            $totalPromociones = $solicitudesPromocion->count();
        } catch (\Throwable $e) {
            // Se ignora si la tabla aún no existe.
        }

        $incidenciasSistema = $this->detectarFallosSistema();
        $totalSistema = count($incidenciasSistema);

        $totalGeneral = $totalInventario + $totalVentas + $totalPromociones + $totalSistema;

        return [
            'inventario' => [
                'productos' => $productosCriticos,
                'agotados'  => $agotados,
                'total'     => $totalInventario,
            ],
            'ventas' => [
                'pendientes' => $ventasPendientes,
                'canceladas' => $ventasCanceladas,
                'total'      => $totalVentas,
            ],
            'promociones' => [
                'solicitudes' => $solicitudesPromocion,
                'total'       => $totalPromociones,
            ],
            'sistema' => [
                'incidencias' => $incidenciasSistema,
                'total'       => $totalSistema,
            ],
            'totalGeneral' => $totalGeneral,
        ];
    }

    /**
     * Inspecciona salud básica de configuración y últimos errores registrados en el log.
     *
     * @return array<int, array{tipo: string, titulo: string, detalle: string, fecha: ?string}>
     */
    private function detectarFallosSistema(): array
    {
        $incidencias = [];

        try {
            if (Schema::hasTable('failed_jobs')) {
                $fallidos = DB::table('failed_jobs')->count();
                if ($fallidos > 0) {
                    $incidencias[] = [
                        'tipo'    => 'error',
                        'titulo'  => "{$fallidos} tarea(s) en segundo plano fallidas",
                        'detalle' => 'Existen registros pendientes en la tabla failed_jobs.',
                        'fecha'   => null,
                    ];
                }
            }
        } catch (\Throwable $e) {
            // Sin acceso a failed_jobs en este entorno.
        }

        try {
            $metodosActivos = MetodoPago::whereIn('estado', ['activo', 'active'])->count();
            if ($metodosActivos === 0) {
                $incidencias[] = [
                    'tipo'    => 'warning',
                    'titulo'  => 'No hay métodos de pago activos',
                    'detalle' => 'Los clientes no podrán finalizar compras hasta habilitar al menos un método de pago.',
                    'fecha'   => null,
                ];
            }
        } catch (\Throwable $e) {
            // Se ignora si la tabla aún no está lista.
        }

        if (! file_exists(public_path('storage'))) {
            $incidencias[] = [
                'tipo'    => 'warning',
                'titulo'  => 'Enlace simbólico de almacenamiento faltante',
                'detalle' => 'No se detectó public/storage. Ejecuta php artisan storage:link para servir imágenes subidas.',
                'fecha'   => null,
            ];
        }

        foreach ($this->leerUltimosErroresLog() as $errorLog) {
            $incidencias[] = $errorLog;
        }

        return $incidencias;
    }

    /**
     * Lee los últimos errores críticos registrados hoy o recientemente en storage/logs/laravel.log.
     *
     * @return array<int, array{tipo: string, titulo: string, detalle: string, fecha: ?string}>
     */
    private function leerUltimosErroresLog(): array
    {
        $rutaLog = storage_path('logs/laravel.log');
        if (! is_file($rutaLog) || ! is_readable($rutaLog)) {
            return [];
        }

        $tamano = filesize($rutaLog);
        if (! $tamano) {
            return [];
        }

        $lecturaBytes = min($tamano, 65536);
        $manejador = fopen($rutaLog, 'rb');
        if (! $manejador) {
            return [];
        }

        fseek($manejador, -$lecturaBytes, SEEK_END);
        $contenido = fread($manejador, $lecturaBytes);
        fclose($manejador);

        if (! is_string($contenido) || $contenido === '') {
            return [];
        }

        $lineas = preg_split("/\r\n|\n|\r/", $contenido) ?: [];
        $errores = [];

        foreach (array_reverse($lineas) as $linea) {
            if (preg_match('/^\[(\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2})\]\s+[^.]+\.(ERROR|CRITICAL|EMERGENCY):\s+(.+?)(?:\s+\{.*)?$/', $linea, $coincidencias)) {
                $mensaje = mb_substr(trim($coincidencias[3]), 0, 180);
                $errores[] = [
                    'tipo'    => 'error',
                    'titulo'  => 'Error del sistema (' . $coincidencias[2] . ')',
                    'detalle' => $mensaje,
                    'fecha'   => $coincidencias[1],
                ];

                if (count($errores) >= 4) {
                    break;
                }
            }
        }

        return $errores;
    }
}
