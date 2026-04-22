<?php

namespace Tests\Unit;

use App\Models\Pedido;
use App\Models\Produto;
use App\Models\Cliente;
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
        Pedido::create(['valor_total' => 100.50, 'created_at' => Carbon::today()]);
        Pedido::create(['valor_total' => 50.00, 'created_at' => Carbon::today()]);
        Pedido::create(['valor_total' => 200.00, 'created_at' => Carbon::yesterday()]);

        $resultado = $this->service->obterResumoVendasHoje();

        $this->assertEquals(150.50, $resultado);
    }

    public function test_pode_obter_total_clientes_ativos(): void
    {
        Cliente::create(['nome' => 'Ativo', 'ativo' => true]);
        Cliente::create(['nome' => 'Inativo', 'ativo' => false]);

        $resultado = $this->service->obterTotalClientesAtivos();

        $this->assertEquals(1, $resultado);
    }

    public function test_pode_identificar_estoque_baixo(): void
    {
        Produto::create([
            'nome' => 'Baixo',
            'estoque' => 2,
            'estoque_minimo' => 5,
            'preco_venda' => 10
        ]);
        
        Produto::create([
            'nome' => 'Normal',
            'estoque' => 10,
            'estoque_minimo' => 5,
            'preco_venda' => 10
        ]);

        $resultado = $this->service->obterProdutosEstoqueBaixo();

        $this->assertCount(1, $resultado);
        $this->assertEquals('Baixo', $resultado->first()->nome);
    }
}
