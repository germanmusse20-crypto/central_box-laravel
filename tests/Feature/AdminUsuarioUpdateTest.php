<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminUsuarioUpdateTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Verifica que el listado de usuarios use la ruta oficial en minúsculas y no /Admin/usuarios.
     */
    public function test_admin_usuarios_index_usa_ruta_update_en_minusculas(): void
    {
        $admin = $this->crearUsuario('Admin');
        $empleado = $this->crearUsuario('Vendedor', 'empleado.original@example.com');

        $response = $this->actingAs($admin)->get(route('admin.usuarios.index'));

        $response->assertOk();
        $response->assertDontSee('/Admin/usuarios/', false);
        $response->assertSee('/admin/usuarios/__ID__', false);
        $response->assertSee('data-id="' . $empleado->id . '"', false);
    }

    /**
     * Verifica que un administrador pueda actualizar los datos y el rol TitleCase de un empleado registrado.
     */
    public function test_admin_puede_actualizar_datos_de_empleado_con_rol_vendedor(): void
    {
        $admin = $this->crearUsuario('Admin');
        $empleado = $this->crearUsuario('Vendedor', 'leonardo@example.com');

        $response = $this->actingAs($admin)->put(route('admin.usuarios.update', $empleado), [
            'nombre'   => 'Leonardo Cardozo Actualizado',
            'sexo'     => 'masculino',
            'email'    => 'leonardo.nuevo@example.com',
            'telefono' => '3009876543',
            'rol'      => 'Vendedor',
            'estado'   => 'inactive',
        ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('admin.usuarios.index'));

        $empleado->refresh();

        $this->assertSame('Leonardo Cardozo Actualizado', $empleado->nombre);
        $this->assertSame('masculino', $empleado->sexo);
        $this->assertSame('leonardo.nuevo@example.com', $empleado->email);
        $this->assertSame('3009876543', $empleado->telefono);
        $this->assertSame('Vendedor', $empleado->rol);
        $this->assertSame('inactive', $empleado->estado);
    }

    /**
     * Verifica que el formulario de creación muestre el selector de sexo y guarde el registro.
     */
    public function test_admin_puede_crear_usuario_con_sexo(): void
    {
        $admin = $this->crearUsuario('Admin');

        $formResponse = $this->actingAs($admin)->get(route('admin.usuarios.create'));
        $formResponse->assertOk();
        $formResponse->assertSee('name="sexo"', false);
        $formResponse->assertSee('value="masculino"', false);
        $formResponse->assertSee('value="femenino"', false);
        $formResponse->assertSee('value="otro"', false);

        $storeResponse = $this->actingAs($admin)->post(route('admin.usuarios.store'), [
            'nombre'                => 'Camila Torres',
            'sexo'                  => 'femenino',
            'email'                 => 'camila@example.com',
            'telefono'              => '3005556677',
            'rol'                   => 'vendedor',
            'password'              => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $storeResponse
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('admin.usuarios.index'));

        $creado = User::where('email', 'camila@example.com')->firstOrFail();
        $this->assertSame('femenino', $creado->sexo);
        $this->assertSame('Vendedor', $creado->rol);
    }

    /**
     * Verifica que la normalización de roles acepte variantes en minúsculas guardando TitleCase.
     */
    public function test_admin_puede_actualizar_usuario_con_rol_en_minusculas(): void
    {
        $admin = $this->crearUsuario('Admin');
        $usuario = $this->crearUsuario('Cliente', 'cliente@example.com');

        $response = $this->actingAs($admin)->put(route('admin.usuarios.update', $usuario), [
            'nombre'   => 'Cliente Promovido',
            'email'    => 'cliente@example.com',
            'telefono' => '3101112233',
            'rol'      => 'vendedor',
            'estado'   => 'active',
        ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('admin.usuarios.index'));

        $usuario->refresh();

        $this->assertSame('Vendedor', $usuario->rol);
    }

    /**
     * Crea un usuario de prueba con los campos requeridos por la tabla usuarios.
     */
    private function crearUsuario(string $rol, ?string $email = null): User
    {
        return User::create([
            'nombre'   => 'Usuario ' . $rol,
            'email'    => $email ?? strtolower($rol) . '.' . uniqid() . '@example.com',
            'telefono' => '3001234567',
            'rol'      => $rol,
            'estado'   => 'active',
            'password' => Hash::make('password123'),
        ]);
    }
}
