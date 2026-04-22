<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Produto;
use App\Services\EstoqueService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Exception;

class EstoqueTest extends TestCase
{
    use RefreshDatabase;

    protected EstoqueService $service;
    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new EstoqueService();
        $this->user = User::factory()->create();
        $this->actingAs($this->user);
    }

    public function test_entrada_de_estoque_atualiza_saldo(): void
    {
        $produto = Produto::create([
            'sku' => 'PROD1',
            'nome' => 'Produto Teste',
            'preco_custo' => 10,
            'preco_venda' => 20,
            'estoque_minimo' => 5,
            'estoque_atual' => 0
        ]);

        $this->service->entrada($produto->id, 10, 'Entrada inicial');

        $this->assertEquals(10, $produto->fresh()->estoque_atual);
    }

    public function test_saida_de_estoque_atualiza_saldo(): void
    {
        $produto = Produto::create([
            'sku' => 'PROD1',
            'nome' => 'Produto Teste',
            'estoque_atual' => 20,
            'preco_custo' => 10,
            'preco_venda' => 20,
            'estoque_minimo' => 5
        ]);

        $this->service->saida($produto->id, 5, 'Saída para venda');

        $this->assertEquals(15, $produto->fresh()->estoque_atual);
    }

    public function test_nao_permite_saida_sem_saldo_suficiente(): void
    {
        $produto = Produto::create([
            'sku' => 'PROD1',
            'nome' => 'Produto Teste',
            'estoque_atual' => 5,
            'preco_custo' => 10,
            'preco_venda' => 20,
            'estoque_minimo' => 5
        ]);

        $this->expectException(Exception::class);
        $this->expectExceptionMessage("Saldo insuficiente em estoque");

        $this->service->saida($produto->id, 10, 'Saída excessiva');
    }

    public function test_ajuste_de_estoque_calcula_diferenca_corretamente(): void
    {
        $produto = Produto::create([
            'sku' => 'PROD1',
            'nome' => 'Produto Teste',
            'estoque_atual' => 10,
            'preco_custo' => 10,
            'preco_venda' => 20,
            'estoque_minimo' => 5
        ]);

        $this->service->ajustar($produto->id, 25, 'Inventário anual');

        $this->assertEquals(25, $produto->fresh()->estoque_atual);
        $this->assertDatabaseHas('movimentacoes_estoque', [
            'produto_id' => $produto->id,
            'tipo' => 'entrada',
            'quantidade' => 15
        ]);
    }
}
