<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class EmpleadoDashboardThemeTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Verifica que una empleada con sexo femenino reciba el diseño femenino en su dashboard.
     */
    public function test_empleada_femenina_recibe_tema_e_imagenes_femeninas(): void
    {
        $empleada = User::create([
            'nombre'   => 'Emily Sofia Gutierrez Leiva',
            'sexo'     => 'femenino',
            'email'    => 'emilysofiagl123@gmail.com',
            'telefono' => '3022849644',
            'rol'      => 'Vendedor',
            'estado'   => 'active',
            'password' => Hash::make('password123'),
        ]);

        $response = $this->actingAs($empleada)->get(route('empleado.dashboard'));

        $response->assertOk();
        $response->assertSee('emp-theme-femenino', false);
        $response->assertSee('images/emp-f-hero-empleada.jpg', false);
        $response->assertSee('images/emp-f-crear-venta.jpg', false);
        $response->assertSee('images/emp-f-consultar-catalogo.jpg', false);
        $response->assertSee('images/emp-f-controlar-stock.jpg', false);
        $response->assertSee('images/emp-f-ver-historial.jpg', false);
        $response->assertDontSee('images/emp-m-hero-empleado.jpg', false);
    }

    /**
     * Verifica que un empleado masculino conserve el diseño azul masculino.
     */
    public function test_empleado_masculino_recibe_tema_e_imagenes_masculinas(): void
    {
        $empleado = User::create([
            'nombre'   => 'leonardo cardozo',
            'sexo'     => 'masculino',
            'email'    => 'lcardozo001@gmail.com',
            'telefono' => '3216549870',
            'rol'      => 'Vendedor',
            'estado'   => 'active',
            'password' => Hash::make('password123'),
        ]);

        $response = $this->actingAs($empleado)->get(route('empleado.dashboard'));

        $response->assertOk();
        $response->assertSee('emp-theme-masculino', false);
        $response->assertSee('images/emp-m-hero-empleado.jpg', false);
        $response->assertSee('images/emp-m-crear-venta.jpg', false);
        $response->assertSee('images/emp-m-consultar-catalogo.jpg', false);
        $response->assertSee('images/emp-m-controlar-stock.jpg', false);
        $response->assertSee('images/emp-m-ver-historial.jpg', false);
        $response->assertDontSee('images/emp-f-hero-empleada.jpg', false);
    }
}
