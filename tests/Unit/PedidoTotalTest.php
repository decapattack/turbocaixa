<?php

namespace Tests\Unit;

use App\Models\Pedido;
use App\Models\ItemPedido;
use App\Models\Produto;
use App\Services\PedidoService;
use App\Repositories\PedidoRepository;
use App\Services\EstoqueService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Mockery;

class PedidoTotalTest extends TestCase
{
    use RefreshDatabase;

    public function test_calculo_do_valor_total_ao_criar_pedido(): void
    {
        $repo = new PedidoRepository(new Pedido());
        $estoque = Mockery::mock(EstoqueService::class);
        $service = new PedidoService($repo, $estoque);

        $user = \App\Models\User::factory()->create();
        $this->actingAs($user);

        $cliente = \App\Models\Cliente::create([
            'nome' => 'Teste', 'documento' => '123', 'tipo' => 'PF', 'email' => 'a@a.com', 'telefone' => '1'
        ]);
        $prod1 = Produto::create([
            'sku' => 'P1', 'nome' => 'P1', 'preco_custo' => 10, 'preco_venda' => 20, 'unidade' => 'UN', 'estoque_atual' => 10, 'estoque_minimo' => 0
        ]);
        $prod2 = Produto::create([
            'sku' => 'P2', 'nome' => 'P2', 'preco_custo' => 50, 'preco_venda' => 100, 'unidade' => 'UN', 'estoque_atual' => 10, 'estoque_minimo' => 0
        ]);

        $pedido = $service->criar([
            'cliente_id' => $cliente->id,
            'itens' => [
                ['produto_id' => $prod1->id, 'quantidade' => 2, 'preco_unitario' => 20, 'desconto' => 5], // (2 * 20) - 5 = 35
                ['produto_id' => $prod2->id, 'quantidade' => 1, 'preco_unitario' => 100, 'desconto' => 0] // (1 * 100) - 0 = 100
            ]
        ]);

        $this->assertEquals(135, $pedido->valor_total);
        $this->assertCount(2, $pedido->itens);
    }
}
