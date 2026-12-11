<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Producto;
use App\Models\Categoria;
use App\Models\MovimientoInventario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductoController extends Controller
{
    public function index()
    {
        $productos = Producto::with('categoria')->orderBy('id', 'desc')->paginate(10);
        return view('admin.productos.index', compact('productos'));
    }

    public function create()
    {
        $categorias = Categoria::where('estado', 'active')->get();
        return view('admin.productos.create', compact('categorias'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre'              => 'required|string|max:255',
            'descripcion'         => 'nullable|string',
            'precio'              => 'required|numeric|min:0',
            'iva'                 => 'required|numeric|min:0',
            'stock'               => 'required|integer|min:0',
            'stock_minimo'        => 'required|integer|min:0',
            'categoria_id'        => 'required|exists:categorias,id',
            'genero'              => 'nullable|string|in:hombre,mujer,unisex',
            'tallas'              => 'nullable|array',
            'tallas.*'            => 'string|max:20',
            'talla_personalizada' => 'nullable|string|max:100',
            'colores'             => 'nullable|array',
            'colores.*'           => 'string|max:40',
            'color_personalizado' => 'nullable|string|max:150',
            'imagen'              => 'nullable|image|max:2048',
        ]);

        $data = $this->prepararVariantes($request, $data);

        if ($request->hasFile('imagen')) {
            $data['imagen'] = $request->file('imagen')->store('productos', 'public');
        }

        $data['vendedor_id'] = auth()->id();
        $producto = Producto::create($data);

        // Registro de Auditoría en Kardex
        if ($producto->stock > 0) {
            MovimientoInventario::create([
                'producto_id'    => $producto->id,
                'usuario_id'     => auth()->id(),
                'tipo'           => 'entrada',
                'cantidad'       => $producto->stock,
                'stock_anterior' => 0,
                'stock_nuevo'    => $producto->stock,
                'motivo'         => 'Stock inicial al crear el producto',
            ]);
        }

        return redirect()->route('admin.productos.index')->with('success', 'Producto registrado exitosamente.');
    }

    public function edit(Producto $producto)
    {
        $categorias = Categoria::where('estado', 'active')->get();
        return view('admin.productos.edit', compact('producto', 'categorias'));
    }

    public function update(Request $request, Producto $producto)
    {
        $data = $request->validate([
            'nombre'              => 'required|string|max:255',
            'descripcion'         => 'nullable|string',
            'precio'              => 'required|numeric|min:0',
            'iva'                 => 'required|numeric|min:0',
            'stock_minimo'        => 'required|integer|min:0',
            'categoria_id'        => 'required|exists:categorias,id',
            'genero'              => 'nullable|string|in:hombre,mujer,unisex',
            'tallas'              => 'nullable|array',
            'tallas.*'            => 'string|max:20',
            'talla_personalizada' => 'nullable|string|max:100',
            'colores'             => 'nullable|array',
            'colores.*'           => 'string|max:40',
            'color_personalizado' => 'nullable|string|max:150',
            'activo'              => 'boolean',
            'imagen'              => 'nullable|image|max:2048',
        ]);

        $data = $this->prepararVariantes($request, $data);

        if ($request->hasFile('imagen')) {
            if ($producto->imagen) {
                Storage::disk('public')->delete($producto->imagen);
            }
            $data['imagen'] = $request->file('imagen')->store('productos', 'public');
        }

        $producto->update($data);
        return redirect()->route('admin.productos.index')->with('success', 'Producto actualizado.');
    }

    /**
     * Normaliza los campos opcionales de género, tallas y colores antes de guardar el producto.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function prepararVariantes(Request $request, array $data): array
    {
        $categoriaNombre = mb_strtolower((string) (Categoria::whereKey($data['categoria_id'] ?? null)->value('nombre') ?? ''));

        if (! str_contains($categoriaNombre, 'ropa')) {
            $data['genero'] = null;
            $data['talla'] = null;
            $data['colores'] = null;
            unset($data['tallas'], $data['talla_personalizada'], $data['color_personalizado']);

            return $data;
        }

        $genero = $request->input('genero');
        $data['genero'] = in_array($genero, ['hombre', 'mujer', 'unisex'], true) ? $genero : null;

        $tallas = collect($request->input('tallas', []))
            ->merge(explode(',', (string) $request->input('talla_personalizada', '')))
            ->map(fn ($item): string => trim((string) $item))
            ->filter()
            ->unique()
            ->values();
        $data['talla'] = $tallas->isNotEmpty() ? mb_substr($tallas->implode(', '), 0, 100) : null;

        $colores = collect($request->input('colores', []))
            ->merge(explode(',', (string) $request->input('color_personalizado', '')))
            ->map(fn ($item): string => trim((string) $item))
            ->filter()
            ->unique()
            ->values();
        $data['colores'] = $colores->isNotEmpty() ? mb_substr($colores->implode(', '), 0, 255) : null;

        unset($data['tallas'], $data['talla_personalizada'], $data['color_personalizado']);

        return $data;
    }

    public function destroy(Producto $producto)
    {
        $producto->delete();
        return redirect()->route('admin.productos.index')->with('success', 'Producto eliminado.');
    }
}
