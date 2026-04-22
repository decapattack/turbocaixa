<?php

namespace Tests\Feature;

use App\Models\Produto;
use App\Services\EstoqueService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EstoqueConcurrencyTest extends TestCase
{
    use RefreshDatabase;

    protected EstoqueService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new EstoqueService();
        $user = \App\Models\User::factory()->create();
        $this->actingAs($user);
    }

    public function test_movimentacoes_sequenciais_mantem_integridade_do_saldo(): void
    {
        $produto = Produto::create([
            'sku' => 'CONC1',
            'nome' => 'Produto Concorrencia',
            'estoque_atual' => 0,
            'preco_custo' => 1,
            'preco_venda' => 2,
            'estoque_minimo' => 0
        ]);

        // Simular 50 entradas de 1 unidade
        for ($i = 0; $i < 50; $i++) {
            $this->service->entrada($produto->id, 1, 'Entrada #' . $i);
        }

        $this->assertEquals(50, $produto->fresh()->estoque_atual);
        $this->assertCount(50, $produto->movimentacoes);
    }
}
