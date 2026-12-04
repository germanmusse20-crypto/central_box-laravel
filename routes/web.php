<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Models\Producto;
use App\Models\Categoria;
use App\Models\Promocion;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UsuarioController;
use App\Http\Controllers\Admin\ProveedorController;
use App\Http\Controllers\Admin\CategoriaController;
use App\Http\Controllers\Admin\ProductoController;
use App\Http\Controllers\Admin\StockController;
use App\Http\Controllers\Admin\VentaController;
use App\Http\Controllers\Admin\ReporteController;
use App\Http\Controllers\Admin\MetodoPagoController;
use App\Http\Controllers\Admin\PerfilController;
use App\Http\Controllers\Admin\PromocionController as AdminPromocionController;
use App\Http\Controllers\Empleado\DashboardController as EmpleadoDashboardController;
use App\Http\Controllers\Empleado\PromocionController as EmpleadoPromocionController;
use App\Http\Controllers\Empleado\CatalogoController as EmpleadoCatalogoController;
use App\Http\Controllers\Empleado\CompraClienteController as EmpleadoCompraClienteController;
use App\Http\Controllers\Cliente\DashboardController as ClienteDashboardController;
use App\Http\Controllers\Cliente\CompraController as ClienteCompraController;
use App\Http\Controllers\Cliente\CatalogoController as ClienteCatalogoController;
use App\Http\Controllers\Cliente\PromocionController as ClientePromocionController;
use App\Http\Controllers\Cliente\LealtadController as ClienteLealtadController;
use App\Http\Controllers\Cliente\MetodoPagoController as ClienteMetodoPagoController;
use App\Http\Controllers\Cliente\PerfilController as ClientePerfilController;

Route::get('/dashboard', function () {
    if (auth()->user()->rol === 'Admin') {
        return redirect()->route('admin.dashboard');
    }
    if (auth()->user()->rol === 'Vendedor') {
        return redirect()->route('empleado.dashboard');
    }

    return redirect()->route('cliente.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// GRUPO PANEL DE CLIENTE CENTRAL BOX
Route::middleware(['auth', 'verified', 'cliente'])
    ->prefix('cliente')
    ->name('cliente.')
    ->group(function () {
        Route::get('/dashboard', [ClienteDashboardController::class, 'index'])
            ->name('dashboard');

        Route::get('/mis-compras', [ClienteCompraController::class, 'index'])
            ->name('compras.index');
        Route::post('/mis-compras', [ClienteCompraController::class, 'store'])
            ->name('compras.store');
        Route::post('/mis-compras/{id}/aviso-leido', [ClienteCompraController::class, 'marcarAvisoLeido'])
            ->name('compras.aviso-leido');
        Route::post('/mis-compras/{id}/cancelacion-leida', [ClienteCompraController::class, 'marcarCancelacionLeida'])
            ->name('compras.cancelacion-leida');
        Route::get('/mis-compras/{id}', [ClienteCompraController::class, 'show'])
            ->name('compras.show');

        Route::get('/catalogo', [ClienteCatalogoController::class, 'index'])
            ->name('catalogo.index');

        Route::get('/promociones', [ClientePromocionController::class, 'index'])
            ->name('promociones.index');

        Route::get('/puntos-lealtad', [ClienteLealtadController::class, 'index'])
            ->name('lealtad.index');

        Route::get('/metodos-pago', [ClienteMetodoPagoController::class, 'index'])
            ->name('metodos-pago.index');

        Route::get('/perfil', [ClientePerfilController::class, 'index'])
            ->name('perfil.index');
        Route::put('/perfil', [ClientePerfilController::class, 'update'])
            ->name('perfil.update');
    });

// GRUPO PANEL DE ADMINISTRACIÓN CENTRAL BOX
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // 1. Inicio Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    // 2. Usuarios
    Route::get('usuarios/exportar-excel', [UsuarioController::class, 'exportarExcel'])->name('usuarios.exportar-excel');
    Route::get('usuarios/exportar-pdf', [UsuarioController::class, 'exportarPdf'])->name('usuarios.exportar-pdf');
    Route::resource('usuarios', UsuarioController::class);
    // 3. Proveedores
    Route::resource('proveedores', ProveedorController::class);
    // 4. Categorías
    Route::resource('categorias', CategoriaController::class);
    // 5. Productos e Insumos
    Route::resource('productos', ProductoController::class);
    // 6. Gestión de Stock y Kardex
    Route::get('stock', [StockController::class, 'index'])->name('stock.index');
    Route::post('stock/{producto}/ajustar', [StockController::class, 'ajustar'])->name('stock.ajustar');
    // 7 & 8. Ventas (Nueva venta online e Historial)
    Route::get('ventas/{id}/pdf', [VentaController::class, 'descargarPdf'])->name('ventas.pdf');
    Route::resource('ventas', VentaController::class)->only(['index', 'create', 'store', 'show']);
    // 9 & 10. Reportes y Resumen Ganancias
    Route::get('reportes', [ReporteController::class, 'index'])->name('reportes.index');
    // 11. Métodos de Pago (solo visualizar y cambiar estado)
    Route::get('metodos-pago', [MetodoPagoController::class, 'index'])->name('metodos-pago.index');
    Route::post('metodos-pago/{metodo}/toggle', [MetodoPagoController::class, 'toggle'])->name('metodos-pago.toggle');
    // 12. Mi Perfil de Administrador
    Route::get('perfil', [PerfilController::class, 'index'])->name('perfil.index');
    Route::put('perfil', [PerfilController::class, 'update'])->name('perfil.update');
    // 13. Gestión y aprobación de promociones de vendedores
    Route::get('promociones', [AdminPromocionController::class, 'index'])->name('promociones.index');
    Route::post('promociones/{id}/aprobar', [AdminPromocionController::class, 'aprobar'])->name('promociones.aprobar');
    Route::post('promociones/{id}/rechazar', [AdminPromocionController::class, 'rechazar'])->name('promociones.rechazar');
    Route::post('promociones/{id}/toggle-activa', [AdminPromocionController::class, 'toggleActiva'])->name('promociones.toggle');
    Route::delete('promociones/{id}', [AdminPromocionController::class, 'destroy'])->name('promociones.destroy');
});

// GRUPO PANEL OPERATIVO DE EMPLEADOS / VENDEDORES
Route::middleware(['auth', 'verified', 'vendedor'])
    ->prefix('empleado')
    ->name('empleado.')
    ->group(function () {
        Route::get('/dashboard', [EmpleadoDashboardController::class, 'index'])
            ->name('dashboard');
        Route::get('/ventas', [VentaController::class, 'index'])
            ->name('ventas.index');

        Route::get('/ventas/create', [VentaController::class, 'create'])
            ->name('ventas.create');

        Route::post('/ventas', [VentaController::class, 'store'])
            ->name('ventas.store');

        Route::get('/ventas/{id}/pdf', [VentaController::class, 'descargarPdf'])
            ->name('ventas.pdf');
        Route::get('/ventas/{id}', [VentaController::class, 'show'])
            ->name('ventas.show');

        Route::get('/compras-clientes', [EmpleadoCompraClienteController::class, 'index'])
            ->name('compras-clientes.index');
        Route::post('/compras-clientes/{id}/avisar', [EmpleadoCompraClienteController::class, 'avisarListo'])
            ->name('compras-clientes.avisar');
        Route::post('/compras-clientes/{id}/entregado', [EmpleadoCompraClienteController::class, 'marcarEntregado'])
            ->name('compras-clientes.entregado');
        Route::post('/compras-clientes/{id}/cancelar', [EmpleadoCompraClienteController::class, 'cancelarPedido'])
            ->name('compras-clientes.cancelar');

        Route::get('/catalogo', [EmpleadoCatalogoController::class, 'index'])
            ->name('catalogo.index');

        Route::get('/productos', function () {
            return redirect()->route('empleado.catalogo.index');
        })->name('productos.index');

        Route::get('/stock', [StockController::class, 'index'])
            ->name('stock.index');

        Route::get('/promociones', [EmpleadoPromocionController::class, 'index'])
            ->name('promociones.index');
        Route::post('/promociones', [EmpleadoPromocionController::class, 'store'])
            ->name('promociones.store');
        Route::delete('/promociones/{id}', [EmpleadoPromocionController::class, 'destroy'])
            ->name('promociones.destroy');
});
// Ruta pública: Catálogo filtrado por categoría
use App\Http\Controllers\CatalogoController;

Route::get('/catalogo/{id}', [CatalogoController::class, 'porCategoria'])
    ->name('catalogo.categoria');

Route::get('/', function () {
    // Consultamos los productos activos (con su categoría para evitar consultas lentas)
    // Usamos try-catch por si la tabla aún no existe o no tiene datos
    try {
        $productos = Producto::with('categoria')->where('activo', true)->take(8)->get();
        $productosPorCategoria = Producto::with('categoria')->where('activo', true)->orderBy('nombre')->get();
        $categorias = Categoria::withCount([
            'productos' => fn ($consulta) => $consulta->where('activo', true),
        ])->take(4)->get();
        $promociones = Promocion::with('producto.categoria')
            ->where('estado', 'aprobada')
            ->where('activa', true)
            ->take(3)
            ->get();
    } catch (\Exception $e) {
        // Si hay algún problema con la BD, enviamos colecciones vacías
        $productos = collect();
        $productosPorCategoria = collect();
        $categorias = collect();
        $promociones = collect();
    }
    return view('welcome', compact('productos', 'productosPorCategoria', 'categorias', 'promociones'));
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/productos', [ProductoController::class, 'index'])->name('productos.index');
});

require __DIR__.'/auth.php';
