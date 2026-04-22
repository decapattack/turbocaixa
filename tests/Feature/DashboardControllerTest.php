<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Pedido;
use App\Models\Produto;
use App\Models\Cliente;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class DashboardControllerTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
    }

    public function test_dashboard_screen_can_be_rendered(): void
    {
        $response = $this->actingAs($this->user)->get('/dashboard');

        $response->assertStatus(200);
        $response->assertViewIs('dashboard');
        $response->assertViewHasAll([
            'vendas_hoje',
            'vendas_mes',
            'clientes_ativos',
            'estoque_baixo',
            'ultimos_pedidos',
            'grafico_vendas'
        ]);
    }

    public function test_dashboard_data_is_cached(): void
    {
        Cache::shouldReceive('remember')
            ->once()
            ->with('dashboard_data', 300, \Closure::class)
            ->andReturn([]);

        $this->actingAs($this->user)->get('/dashboard');
    }
}
