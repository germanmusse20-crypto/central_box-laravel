<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ClienteDashboardTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Verifica que el panel del cliente renderice el nuevo diseño morado con todas sus secciones e imágenes.
     */
    public function test_cliente_dashboard_renderiza_diseno_e_ilustraciones_moradas(): void
    {
        $cliente = User::create([
            'nombre'   => 'Yesssica leiva',
            'sexo'     => 'femenino',
            'email'    => 'yessica123@gmail.com',
            'telefono' => '3245525355',
            'rol'      => 'Cliente',
            'estado'   => 'active',
            'password' => Hash::make('password123'),
        ]);

        $response = $this->actingAs($cliente)->get(route('cliente.dashboard'));

        $response->assertOk();
        $response->assertSee('Yesssica leiva', false);
        $response->assertSee('cli-theme cli-theme-femenino', false);
        $response->assertSee('Cliente', false);
        $response->assertSee('images/cli-hero-cart.jpg', false);
        $response->assertSee('images/cli-empty-boxes.jpg', false);
        $response->assertSee('images/cli-promo-bag.jpg', false);
        $response->assertSee('Compras realizadas', false);
        $response->assertSee('Total comprado', false);
        $response->assertSee('Seguir comprando', false);
        $response->assertSee('Ver mis pedidos', false);
        $response->assertSee('Mis Pedidos Recientes', false);
        $response->assertSee('Descubre nuestras', false);
        $response->assertSee('Explorar productos', false);
        $response->assertSee('Mis compras', false);
        $response->assertSee('Puntos de lealtad', false);
        $response->assertSee('Métodos de pago', false);
    }

    public function test_client_submodules_render_unified_violet_theme(): void
    {
        $cliente = User::create([
            'nombre' => 'Yesssica leiva',
            'sexo' => 'femenino',
            'email' => 'yessica.submodulos@gmail.com',
            'telefono' => '3245525355',
            'rol' => 'Cliente',
            'estado' => 'active',
            'password' => Hash::make('password123'),
        ]);

        $this->actingAs($cliente)
            ->get(route('cliente.compras.index'))
            ->assertOk()
            ->assertSee('cli-theme', false)
            ->assertSee('cli-module-hero', false)
            ->assertSee('Historial de', false)
            ->assertSee('cli-empty-boxes.jpg', false);

        $this->actingAs($cliente)
            ->get(route('cliente.catalogo.index'))
            ->assertOk()
            ->assertSee('cli-theme', false)
            ->assertSee('cli-module-hero', false)
            ->assertSee('Catálogo de', false);

        $this->actingAs($cliente)
            ->get(route('cliente.promociones.index'))
            ->assertOk()
            ->assertSee('cli-theme', false)
            ->assertSee('cli-module-hero', false)
            ->assertSee('Promociones', false)
            ->assertSee('cli-promo-bag.jpg', false);

        $this->actingAs($cliente)
            ->get(route('cliente.lealtad.index'))
            ->assertOk()
            ->assertSee('cli-theme', false)
            ->assertSee('cli-module-hero', false)
            ->assertSee('cli-kpi-box--purple', false)
            ->assertSee('Puntos de Lealtad', false);

        $this->actingAs($cliente)
            ->get(route('cliente.metodos-pago.index'))
            ->assertOk()
            ->assertSee('cli-theme', false)
            ->assertSee('cli-module-hero', false)
            ->assertSee('Métodos de', false);

        $this->actingAs($cliente)
            ->get(route('cliente.perfil.index'))
            ->assertOk()
            ->assertSee('cli-theme', false)
            ->assertSee('cli-module-hero', false)
            ->assertSee('Información Personal y Envío', false)
            ->assertSee('cli-input', false);
    }

    public function test_client_receipt_loyalty_and_payment_methods_render_with_records(): void
    {
        $cliente = User::create([
            'nombre' => 'Yesssica leiva',
            'sexo' => 'femenino',
            'email' => 'yessica.compras@gmail.com',
            'telefono' => '3245525355',
            'rol' => 'Cliente',
            'estado' => 'active',
            'password' => Hash::make('password123'),
        ]);

        $metodoId = \Illuminate\Support\Facades\DB::table('metodos_pago')->insertGetId([
            'nombre' => 'Nequi',
            'descripcion' => 'Pago inmediato por Nequi',
            'estado' => 'active',
        ]);

        $pagoId = \Illuminate\Support\Facades\DB::table('pago')->insertGetId([
            'id_metodo_pago' => $metodoId,
            'monto' => 59500,
            'estado' => 'pagado',
        ]);

        $venta = \App\Models\Venta::create([
            'id_cliente' => $cliente->id,
            'id_usuario' => $cliente->id,
            'id_pago' => $pagoId,
            'subtotal' => 50000,
            'descuento' => 0,
            'iva' => 19,
            'iva_monto' => 9500,
            'total' => 59500,
            'estado' => 'pagado',
            'tipo_venta' => 'online',
        ]);

        $this->actingAs($cliente)
            ->get(route('cliente.compras.index'))
            ->assertOk()
            ->assertSee('cli-table', false)
            ->assertSee('#' . $venta->id_venta, false)
            ->assertSee('Ver Recibo', false);

        $this->actingAs($cliente)
            ->get(route('cliente.compras.show', $venta->id_venta))
            ->assertOk()
            ->assertSee('cli-theme', false)
            ->assertSee('FACTURA #' . $venta->id_venta, false)
            ->assertSee('TOTAL PAGADO:', false);

        $this->actingAs($cliente)
            ->get(route('cliente.lealtad.index'))
            ->assertOk()
            ->assertSee('+59 pts', false);

        $this->actingAs($cliente)
            ->get(route('cliente.metodos-pago.index'))
            ->assertOk()
            ->assertSee('Nequi', false)
            ->assertSee('cli-badge-mint', false);
    }

    public function test_male_client_renders_masculine_blue_theme_and_illustrations(): void
    {
        $clienteHombre = User::create([
            'nombre' => 'Carlos Perez',
            'sexo' => 'masculino',
            'email' => 'carlos.cliente@gmail.com',
            'telefono' => '3101234567',
            'rol' => 'Cliente',
            'estado' => 'active',
            'password' => Hash::make('password123'),
        ]);

        $this->actingAs($clienteHombre)
            ->get(route('cliente.dashboard'))
            ->assertOk()
            ->assertSee('cli-theme cli-theme-masculino', false)
            ->assertSee('--cli-promo-bg: #1348bd;', false)
            ->assertSee('images/cli-m-hero-cart.jpg', false)
            ->assertSee('images/cli-m-empty-boxes.jpg', false)
            ->assertSee('images/cli-m-promo-bag.jpg', false);

        $this->actingAs($clienteHombre)
            ->get(route('cliente.compras.index'))
            ->assertOk()
            ->assertSee('cli-theme-masculino', false)
            ->assertSee('images/cli-m-empty-boxes.jpg', false);

        $this->actingAs($clienteHombre)
            ->get(route('cliente.promociones.index'))
            ->assertOk()
            ->assertSee('cli-theme-masculino', false)
            ->assertSee('images/cli-m-promo-bag.jpg', false);
    }
}
