<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Cliente;
use App\Models\Categoria;
use App\Models\Produto;
use App\Models\Pedido;
use App\Models\ItemPedido;
use App\Models\Empresa;
use App\Services\EstoqueService;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DadosDemonstracaoSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            // 1. Empresa
            Empresa::create([
                'razao_social' => 'TurboCaixa Soluções ERP LTDA',
                'nome_fantasia' => 'TurboCaixa',
                'cnpj' => '12.345.678/0001-90',
                'email' => 'contato@turbocaixa.com.br',
                'telefone' => '(11) 4002-8922',
                'logradouro' => 'Av. Paulista',
                'numero' => '1000',
                'bairro' => 'Bela Vista',
                'cidade' => 'São Paulo',
                'estado' => 'SP',
                'cep' => '01310-100'
            ]);

            // 2. Roles e Usuários
            $roles = ['super_admin', 'administrador', 'vendedor', 'financeiro', 'estoque'];
            foreach ($roles as $roleName) {
                Role::firstOrCreate(['name' => $roleName]);
            }

            $admin = User::create([
                'name' => 'Administrador do Sistema',
                'email' => 'admin@turbocaixa.com.br',
                'password' => Hash::make('password'),
            ]);
            $admin->assignRole('super_admin');

            $vendedor = User::create([
                'name' => 'Vendedor Teste',
                'email' => 'vendedor@turbocaixa.com.br',
                'password' => Hash::make('password'),
            ]);
            $vendedor->assignRole('vendedor');

            // 3. Clientes (20)
            for ($i = 1; $i <= 20; $i++) {
                Cliente::create([
                    'nome' => "Cliente Demonstração $i",
                    'documento' => str_pad($i, 11, '0', STR_PAD_LEFT),
                    'tipo' => 'PF',
                    'email' => "cliente$i@exemplo.com",
                    'telefone' => "(11) 98888-" . str_pad($i, 4, '0', STR_PAD_LEFT),
                    'ativo' => true
                ]);
            }

            // 4. Categorias (10)
            $categorias = [];
            for ($i = 1; $i <= 10; $i++) {
                $categorias[] = Categoria::create([
                    'nome' => "Categoria $i",
                    'descricao' => "Descrição da categoria de demonstração $i"
                ]);
            }

            // 5. Produtos (50)
            $estoqueService = new EstoqueService();
            $produtos = [];
            for ($i = 1; $i <= 50; $i++) {
                $prod = Produto::create([
                    'sku' => "PROD-" . str_pad($i, 4, '0', STR_PAD_LEFT),
                    'nome' => "Produto de Teste $i",
                    'categoria_id' => $categorias[array_rand($categorias)]->id,
                    'unidade' => 'UN',
                    'preco_custo' => rand(10, 100),
                    'preco_venda' => rand(110, 200),
                    'estoque_minimo' => 5,
                    'estoque_atual' => 0,
                    'ativo' => true
                ]);
                
                // Entrada inicial de estoque
                $estoqueService->entrada($prod->id, rand(20, 100), "Carga inicial de demonstração");
                $produtos[] = $prod;
            }

            // 6. Pedidos (100) - distribuídos nos últimos 3 meses
            $statusPossiveis = ['orcamento', 'pendente', 'aprovado', 'faturado', 'cancelado'];
            $clientesIds = Cliente::pluck('id')->toArray();
            
            for ($i = 1; $i <= 100; $i++) {
                $dataEmissao = now()->subDays(rand(0, 90));
                $status = $statusPossiveis[array_rand($statusPossiveis)];
                
                $pedido = Pedido::create([
                    'numero' => str_pad($i, 5, '0', STR_PAD_LEFT) . '/' . $dataEmissao->year,
                    'cliente_id' => $clientesIds[array_rand($clientesIds)],
                    'usuario_id' => $vendedor->id,
                    'status' => $status,
                    'data_emissao' => $dataEmissao,
                    'valor_total' => 0,
                    'created_at' => $dataEmissao,
                    'updated_at' => $dataEmissao
                ]);

                // Itens (1 a 5 por pedido)
                $numItens = rand(1, 5);
                $totalPedido = 0;
                for ($j = 0; $j < $numItens; $j++) {
                    $prod = $produtos[array_rand($produtos)];
                    $qtd = rand(1, 3);
                    $subtotal = $prod->preco_venda * $qtd;
                    
                    ItemPedido::create([
                        'pedido_id' => $pedido->id,
                        'produto_id' => $prod->id,
                        'quantidade' => $qtd,
                        'preco_unitario' => $prod->preco_venda,
                        'valor_total' => $subtotal,
                    ]);

                    $totalPedido += $subtotal;

                    // Se faturado, gerar saída de estoque (simulado ou real)
                    if ($status === 'faturado') {
                        $estoqueService->saida($prod->id, $qtd, "Venda Pedido #{$pedido->numero}");
                    }
                }

                $pedido->update(['valor_total' => $totalPedido]);
            }
        });
    }
}
