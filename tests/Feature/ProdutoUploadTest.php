<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Categoria;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class ProdutoUploadTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        
        $this->user = User::factory()->create();
        
        if (Permission::where('name', 'criar_produto')->doesntExist()) {
            Permission::create(['name' => 'ver_produto']);
            Permission::create(['name' => 'criar_produto']);
        }
        
        $this->user->givePermissionTo(['ver_produto', 'criar_produto']);
    }

    public function test_pode_criar_produto_com_upload_de_imagem(): void
    {
        $categoria = Categoria::create(['nome' => 'Eletrônicos']);
        $file = UploadedFile::fake()->create('celular.jpg', 100);

        $response = $this->actingAs($this->user)->post('/produtos', [
            'sku' => 'CEL001',
            'nome' => 'Smartphone XYZ',
            'categoria_id' => $categoria->id,
            'unidade' => 'UN',
            'preco_custo' => 800,
            'preco_venda' => 1200,
            'estoque_minimo' => 10,
            'imagem' => $file,
            'ativo' => 1
        ]);

        $response->assertRedirect('/produtos');
        
        // Verificar se o arquivo foi salvo
        $produto = \App\Models\Produto::where('sku', 'CEL001')->first();
        $this->assertNotNull($produto->imagem);
        Storage::disk('public')->assertExists($produto->imagem);
    }
}
