<?php

namespace App\Http\Controllers\Cliente;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PerfilController extends Controller
{
    /**
     * Muestra el formulario del perfil del cliente autenticado.
     */
    public function index(): View
    {
        $usuario = Auth::user();

        return view('cliente.perfil', compact('usuario'));
    }

    /**
     * Actualiza los datos personales y dirección de entrega del cliente.
     */
    public function update(Request $request): RedirectResponse
    {
        $usuario = Auth::user();

        $data = $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('usuarios', 'email')->ignore($usuario->id)],
            'telefono' => ['nullable', 'string', 'max:30'],
            'direccion' => ['nullable', 'string', 'max:255'],
        ], [
            'nombre.required' => 'El nombre completo es obligatorio.',
            'email.required' => 'El correo electrónico es obligatorio.',
            'email.unique' => 'Este correo ya está registrado por otro usuario.',
        ]);

        $usuario->update($data);

        return redirect()
            ->route('cliente.perfil.index')
            ->with('success', '¡Tus datos de perfil y entrega se actualizaron con éxito!');
    }
}