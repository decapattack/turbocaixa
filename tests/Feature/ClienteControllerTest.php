<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Cliente;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ClienteControllerTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->user = User::factory()->create();
        
        // Setup permissions if not already existing
        if (Permission::where('name', 'ver_cliente')->doesntExist()) {
            Permission::create(['name' => 'ver_cliente']);
            Permission::create(['name' => 'criar_cliente']);
            Permission::create(['name' => 'editar_cliente']);
            Permission::create(['name' => 'excluir_cliente']);
        }
        
        $this->user->givePermissionTo(['ver_cliente', 'criar_cliente', 'editar_cliente', 'excluir_cliente']);
    }

    public function test_lista_clientes_com_filtro_de_busca(): void
    {
        Cliente::create(['nome' => 'João Silva', 'documento' => '12345678901', 'tipo' => 'PF']);
        Cliente::create(['nome' => 'Maria Oliveira', 'documento' => '98765432100', 'tipo' => 'PF']);

        $response = $this->actingAs($this->user)->get('/clientes?busca=João');

        $response->assertStatus(200);
        $response->assertSee('João Silva');
        $response->assertDontSee('Maria Oliveira');
    }

    public function test_cria_cliente_com_sucesso(): void
    {
        $dados = [
            'tipo' => 'PF',
            'documento' => '111.444.777-35', // CPF válido
            'nome' => 'Novo Cliente Teste',
            'email' => 'teste@email.com',
            'ativo' => 1
        ];
        
        $response = $this->actingAs($this->user)->post('/clientes', $dados);

        $response->assertRedirect('/clientes');
        $this->assertDatabaseHas('clientes', ['nome' => 'Novo Cliente Teste', 'documento' => '11144477735']);
    }

    public function test_exclui_cliente_soft_delete(): void
    {
        $cliente = Cliente::create(['nome' => 'Excluir', 'documento' => '11122233344', 'tipo' => 'PF']);

        $response = $this->actingAs($this->user)->delete("/clientes/{$cliente->id}");

        $response->assertRedirect('/clientes');
        $this->assertSoftDeleted('clientes', ['id' => $cliente->id]);
    }

    public function test_exporta_clientes_excel(): void
    {
        $response = $this->actingAs($this->user)->get('/clientes/exportar');

        $response->assertStatus(200);
        $header = $response->headers->get('content-disposition');
        $this->assertStringContainsString('attachment; filename=clientes_export_', $header);
        $this->assertStringContainsString('.xlsx', $header);
    }
}
