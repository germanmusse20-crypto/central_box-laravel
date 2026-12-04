<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\UsuariosExport;
use Barryvdh\DomPDF\Facade\Pdf;

class UsuarioController extends Controller
{
    public function index()
    {
        $usuarios = User::orderBy('id', 'desc')->paginate(10);
        return view('admin.usuarios.index', compact('usuarios'));
    }

    public function create()
    {
        return view('admin.usuarios.create');
    }

    public function store(Request $request)
    {
        $request->merge([
            'rol' => $this->normalizarRol($request->input('rol')),
        ]);

        $request->validate([
            'nombre'   => 'required|string|max:255',
            'sexo'     => 'required|in:masculino,femenino,otro',
            'email'    => 'required|string|email|max:255|unique:usuarios,email',
            'telefono' => 'nullable|string|max:20',
            'rol'      => 'required|in:Admin,Vendedor,Cliente',
            'password' => 'required|string|min:8|confirmed',
        ]);

        User::create([
            'nombre'   => $request->nombre,
            'sexo'     => $request->sexo,
            'email'    => $request->email,
            'telefono' => $request->telefono,
            'rol'      => $request->rol,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('admin.usuarios.index')->with('success', 'Usuario registrado con éxito.');
    }

    public function edit(User $usuario)
    {
        return view('admin.usuarios.edit', compact('usuario'));
    }

    public function update(Request $request, User $usuario)
    {
        $request->merge([
            'rol' => $this->normalizarRol($request->input('rol')),
        ]);

        $reglas = [
            'nombre'   => 'required|string|max:255',
            'sexo'     => 'nullable|in:masculino,femenino,otro',
            'email'    => 'required|string|email|max:255|unique:usuarios,email,' . $usuario->id,
            'telefono' => 'nullable|string|max:20',
            'rol'      => 'required|in:Admin,Vendedor,Cliente',
            'estado'   => 'required|in:active,inactive',
        ];

        if ($request->filled('password')) {
            $reglas['password'] = 'string|min:8|confirmed';
        }

        $request->validate($reglas);

        $datos = $request->only('nombre', 'email', 'telefono', 'rol', 'estado');

        if ($request->filled('sexo')) {
            $datos['sexo'] = $request->input('sexo');
        }

        if ($request->filled('password')) {
            $datos['password'] = Hash::make($request->password);
        }

        $usuario->update($datos);

        return redirect()->route('admin.usuarios.index')->with('success', 'Usuario actualizado con éxito.');
    }

    /**
     * Normaliza el rol al formato TitleCase esperado por el esquema y los middlewares.
     */
    private function normalizarRol(?string $rol): string
    {
        $limpio = strtolower(trim((string) $rol));

        return match ($limpio) {
            'admin'    => 'Admin',
            'vendedor' => 'Vendedor',
            'cliente'  => 'Cliente',
            default    => (string) $rol,
        };
    }

    public function destroy(User $usuario)
    {
        if ($usuario->id === auth()->id()) {
            return back()->with('error', 'No puedes eliminar tu propia cuenta de administrador.');
        }

        $usuario->delete();
        return redirect()->route('admin.usuarios.index')->with('success', 'Usuario eliminado correctamente.');
    }
    
    public function exportarExcel()
    {
        return Excel::download(new UsuariosExport, 'usuarios_central_box.xlsx');
    }
    public function exportarPdf()
    {
        $usuarios = User::orderBy('id', 'desc')->get();

        // Cargamos la vista blade con los datos y configuramos tamaño carta horizontal o vertical
        $pdf = Pdf::loadView('admin.usuarios.pdf', compact('usuarios'));

        // Descarga directa con nombre formal
        return $pdf->download('reporte_usuarios_central_box.pdf');
        
        // TIP: Si prefieres que se abra en una pestaña para vista previa, usa:
        // return $pdf->stream('reporte_usuarios_central_box.pdf');
    }
}