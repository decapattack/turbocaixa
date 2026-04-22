<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Cliente;
use App\Models\Produto;
use App\Models\Pedido;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PedidoFluxoTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;
    protected Cliente $cliente;
    protected Produto $produto;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
        $this->cliente = Cliente::create([
            'nome' => 'Cliente Teste',
            'documento' => '12345678901',
            'tipo' => 'PF',
            'email' => 'teste@teste.com',
            'telefone' => '11999999999'
        ]);
        $this->produto = Produto::create([
            'sku' => 'TEST01',
            'nome' => 'Produto Teste',
            'preco_custo' => 50,
            'preco_venda' => 100,
            'unidade' => 'UN',
            'estoque_atual' => 10,
            'estoque_minimo' => 2
        ]);

        \Spatie\Permission\Models\Permission::create(['name' => 'ver_pedido']);
        \Spatie\Permission\Models\Permission::create(['name' => 'criar_pedido']);
        \Spatie\Permission\Models\Permission::create(['name' => 'gerenciar_pedidos']);
        $this->user->givePermissionTo(['ver_pedido', 'criar_pedido', 'gerenciar_pedidos']);

        $this->actingAs($this->user);
    }

    public function test_fluxo_completo_pedido_ate_faturamento(): void
    {
        // 1. Criar Orçamento
        $response = $this->post('/pedidos', [
            'cliente_id' => $this->cliente->id,
            'itens' => [
                ['produto_id' => $this->produto->id, 'quantidade' => 2, 'preco_unitario' => 100]
            ]
        ]);

        $response->assertRedirect('/pedidos');
        $pedido = Pedido::first();
        $this->assertEquals('orcamento', $pedido->status);
        $this->assertEquals(200, $pedido->valor_total);
        $this->assertEquals(10, $this->produto->fresh()->estoque_atual); // Ainda não mexeu no estoque

        // 2. Alterar para Faturado
        $this->patch("/pedidos/{$pedido->id}/status", ['status' => 'faturado']);
        
        $this->assertEquals('faturado', $pedido->fresh()->status);
        $this->assertEquals(8, $this->produto->fresh()->estoque_atual); // Saída de 2 itens

        // 3. Cancelar Pedido Faturado (Estorno)
        $this->patch("/pedidos/{$pedido->id}/status", ['status' => 'cancelado']);
        
        $this->assertEquals('cancelado', $pedido->fresh()->status);
        $this->assertEquals(10, $this->produto->fresh()->estoque_atual); // Estornou 2 itens
    }
}
