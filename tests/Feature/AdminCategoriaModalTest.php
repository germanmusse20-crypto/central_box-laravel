<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminCategoriaModalTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Verifica que la vista de creación de categoría incluya el modal de confirmación con bordes redondeados.
     */
    public function test_admin_categorias_create_incluye_modal_confirmacion_redondeado(): void
    {
        $admin = $this->crearAdmin();

        $response = $this->actingAs($admin)->get(route('admin.categorias.create'));

        $response->assertOk();
        $response->assertSee('formCrearCategoria', false);
        $response->assertSee('modalConfirmarGuardarCategoria', false);
        $response->assertSee('border-radius: 28px;', false);
        $response->assertSee('¿Guardar nueva categoría?', false);
        $response->assertSee('Sí, Guardar Categoría', false);
    }

    /**
     * Verifica que al confirmar el formulario el controlador cree la categoría correctamente.
     */
    public function test_admin_puede_guardar_nueva_categoria(): void
    {
        $admin = $this->crearAdmin();

        $response = $this->actingAs($admin)->post(route('admin.categorias.store'), [
            'nombre' => 'Bebidas',
            'descripcion' => 'Amplia variedad de bebidas refrescantes.',
            'estado' => 'active',
        ]);

        $response->assertRedirect(route('admin.categorias.index'));
        $this->assertDatabaseHas('categorias', [
            'nombre' => 'Bebidas',
            'estado' => 'active',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.categorias.index'))
            ->assertOk()
            ->assertSee('Bebidas', false)
            ->assertSee('width: 84px; height: 84px;', false);
    }

    /**
     * Verifica que se pueda registrar una categoría sin imagen y que los errores de validación se muestren en pantalla.
     */
    public function test_admin_puede_guardar_papeleria_sin_imagen_y_ver_errores_de_validacion(): void
    {
        $admin = $this->crearAdmin();

        $ok = $this->actingAs($admin)->post(route('admin.categorias.store'), [
            'nombre' => 'Papeleria',
            'descripcion' => 'Variedad de artículos de papelería y útiles escolares.',
            'estado' => 'active',
        ]);

        $ok->assertSessionHasNoErrors()
            ->assertRedirect(route('admin.categorias.index'));

        $this->assertDatabaseHas('categorias', [
            'nombre' => 'Papeleria',
            'estado' => 'active',
        ]);

        // Intentar duplicar nombre debe devolver mensaje visible en la vista create
        $duplicada = $this->actingAs($admin)
            ->from(route('admin.categorias.create'))
            ->followingRedirects()
            ->post(route('admin.categorias.store'), [
                'nombre' => 'Papeleria',
                'estado' => 'active',
            ]);

        $duplicada->assertOk()
            ->assertSee('No se pudo guardar la categoría:', false)
            ->assertSee('Ya existe una categoría registrada con ese nombre.', false);
    }

    /**
     * Crea un usuario administrador de prueba.
     */
    private function crearAdmin(): User
    {
        return User::create([
            'nombre' => 'Admin Test',
            'email' => 'admin.cat.' . uniqid() . '@example.com',
            'telefono' => '3001234567',
            'rol' => 'Admin',
            'estado' => 'active',
            'password' => Hash::make('password123'),
        ]);
    }
}
