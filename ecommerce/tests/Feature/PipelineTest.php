<?php

namespace Tests\Feature;

use App\Models\Usuario;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PipelineTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_dashboard(): void
    {
        $this->get(route('dashboard'))
            ->assertRedirect(route('login'));
    }

    public function test_customer_can_access_own_dashboard(): void
    {
        $cliente = Usuario::factory()->create([
            'correo' => 'cliente.pipeline@tuxtla.tecnm.mx',
            'rol' => Usuario::ROL_CLIENTE,
        ]);

        $this->actingAs($cliente)
            ->get(route('dashboard.cliente'))
            ->assertOk();
    }

    public function test_customer_cannot_access_administrator_dashboard(): void
    {
        $cliente = Usuario::factory()->create([
            'correo' => 'cliente.admin.pipeline@tuxtla.tecnm.mx',
            'rol' => Usuario::ROL_CLIENTE,
        ]);

        $this->actingAs($cliente)
            ->get(route('dashboard.administrador'))
            ->assertForbidden();
    }

    public function test_manager_cannot_access_customer_dashboard(): void
    {
        $gerente = Usuario::factory()->create([
            'correo' => 'gerente.pipeline@tuxtla.tecnm.mx',
            'rol' => Usuario::ROL_GERENTE,
        ]);

        $this->actingAs($gerente)
            ->get(route('dashboard.cliente'))
            ->assertForbidden();
    }

    public function test_guest_cannot_access_protected_store_sections(): void
    {
        $this->get(route('productos.index'))
            ->assertRedirect(route('login'));

        $this->get(route('categorias.index'))
            ->assertRedirect(route('login'));

        $this->get(route('ventas.index'))
            ->assertRedirect(route('login'));
    }

    public function test_manager_can_access_own_dashboard(): void
    {
        $gerente = Usuario::factory()->create([
            'correo' => 'gerente.panel.pipeline@tuxtla.tecnm.mx',
            'rol' => Usuario::ROL_GERENTE,
        ]);

        $this->actingAs($gerente)
            ->get(route('dashboard.gerente'))
            ->assertOk();
    }

    public function test_administrator_can_access_own_dashboard(): void
    {
        $administrador = Usuario::factory()->create([
            'correo' => 'admin.panel.pipeline@tuxtla.tecnm.mx',
            'rol' => Usuario::ROL_ADMINISTRADOR,
        ]);

        $this->actingAs($administrador)
            ->get(route('dashboard.administrador'))
            ->assertOk();
    }

    public function test_login_page_responds_correctly(): void
    {
        $this->get(route('login'))
            ->assertOk();
    }

    public function test_wrong_login_shows_error(): void
    {
        $this->post(route('login.enviar'), [
            'correo' => 'correo@incorrecto.com',
            'password' => 'incorrecto',
        ])->assertSessionHasErrors();
    }

    public function test_registration_is_stored_in_database(): void
    {
        $this->post(route('registro.enviar'), [
            'name' => 'Usuario Prueba',
            'email' => 'registro.pipeline@tuxtla.tecnm.mx',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertSessionHasNoErrors();

        $this->assertTrue(
            Usuario::where('correo', 'registro.pipeline@tuxtla.tecnm.mx')->exists()
        );
    }
}