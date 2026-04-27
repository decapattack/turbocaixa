<?php

namespace Tests\Unit;

use App\Models\Pedido;
use App\Models\Produto;
use App\Models\Cliente;
use App\Models\User;
use App\Services\DashboardService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Carbon\Carbon;

class DashboardServiceTest extends TestCase
{
    use RefreshDatabase;

    protected DashboardService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new DashboardService();
    }

    public function test_pode_obter_resumo_vendas_hoje(): void
    {
        $usuario = User::factory()->create();
        $cliente = Cliente::create([
            'tipo' => 'PF',
            'documento' => '11111111111',
            'nome' => 'Cliente Teste',
            'ativo' => true,
        ]);

        Pedido::create([
            'numero' => 'PED-001',
            'cliente_id' => $cliente->id,
            'usuario_id' => $usuario->id,
            'valor_total' => 100.50,
            'created_at' => Carbon::today(),
        ]);

        Pedido::create([
            'numero' => 'PED-002',
            'cliente_id' => $cliente->id,
            'usuario_id' => $usuario->id,
            'valor_total' => 50.00,
            'created_at' => Carbon::today(),
        ]);

        Pedido::create([
            'numero' => 'PED-003',
            'cliente_id' => $cliente->id,
            'usuario_id' => $usuario->id,
            'valor_total' => 200.00,
            'created_at' => Carbon::yesterday(),
        ]);

        $resultado = $this->service->obterResumoVendasHoje();

        $this->assertEquals(150.50, $resultado);
    }

    public function test_pode_obter_total_clientes_ativos(): void
    {
        Cliente::create([
            'tipo' => 'PF',
            'documento' => '22222222222',
            'nome' => 'Ativo',
            'ativo' => true,
        ]);

        Cliente::create([
            'tipo' => 'PF',
            'documento' => '33333333333',
            'nome' => 'Inativo',
            'ativo' => false,
        ]);

        $resultado = $this->service->obterTotalClientesAtivos();

        $this->assertEquals(1, $resultado);
    }

    public function test_pode_identificar_estoque_baixo(): void
    {
        Produto::create([
            'sku' => 'SKU-001',
            'nome' => 'Baixo',
            'estoque_atual' => 2,
            'estoque_minimo' => 5,
            'preco_venda' => 10
        ]);
        
        Produto::create([
            'sku' => 'SKU-002',
            'nome' => 'Normal',
            'estoque_atual' => 10,
            'estoque_minimo' => 5,
            'preco_venda' => 10
        ]);

        $resultado = $this->service->obterProdutosEstoqueBaixo();

        $this->assertCount(1, $resultado);
        $this->assertEquals('Baixo', $resultado->first()->nome);
    }
}
