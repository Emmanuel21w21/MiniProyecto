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
}