<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Pedido;
use App\Models\Produto;
use App\Models\Cliente;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RelatoriosTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
        
        // Criar permissão necessária (simulando Spatie)
        // No nosso controller não colocamos middleware ainda no construtor para agilizar, 
        // mas idealmente deveria ter.
        
        $this->actingAs($this->user);
    }

    public function test_pode_acessar_central_de_relatorios(): void
    {
        $response = $this->get('/relatorios');
        $response->assertStatus(200);
        $response->assertSee('Central de Relatórios');
    }

    public function test_relatorio_vendas_filtra_corretamente(): void
    {
        $cliente = Cliente::create(['nome' => 'Joao', 'documento' => '1', 'tipo' => 'PF', 'email' => 'a@a.com', 'telefone' => '1']);
        
        Pedido::create([
            'numero' => '1/2026', 'cliente_id' => $cliente->id, 'usuario_id' => $this->user->id, 
            'status' => 'faturado', 'valor_total' => 500, 'data_emissao' => now()
        ]);

        $response = $this->get('/relatorios/vendas?data_inicio=' . now()->format('Y-m-d'));
        
        $response->assertStatus(200);
        $response->assertSee('Joao');
        $response->assertSee('R$ 500,00');
    }

    public function test_exportacao_pdf_vendas_funciona(): void
    {
        $cliente = Cliente::create(['nome' => 'Joao', 'documento' => '1', 'tipo' => 'PF', 'email' => 'a@a.com', 'telefone' => '1']);
        Pedido::create([
            'numero' => '1/2026', 'cliente_id' => $cliente->id, 'usuario_id' => $this->user->id, 
            'status' => 'faturado', 'valor_total' => 500, 'data_emissao' => now()
        ]);

        $response = $this->get('/relatorios/vendas?export=pdf');
        
        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'application/pdf');
    }
}
