<?php

namespace Database\Seeders;

use App\Models\Pedido;
use App\Models\Produto;
use App\Models\Cliente;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class DashboardDemonstracaoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Clientes
        Cliente::create(['nome' => 'João Silva', 'ativo' => true]);
        Cliente::create(['nome' => 'Maria Oliveira', 'ativo' => true]);
        Cliente::create(['nome' => 'Pedro Santos', 'ativo' => false]);
        Cliente::create(['nome' => 'Ana Costa', 'ativo' => true]);

        // Produtos
        Produto::create([
            'nome' => 'Papel Sulfite A4',
            'estoque' => 100,
            'estoque_minimo' => 10,
            'preco_venda' => 25.50
        ]);
        
        Produto::create([
            'nome' => 'Caneta Azul',
            'estoque' => 3,
            'estoque_minimo' => 10,
            'preco_venda' => 1.50
        ]);

        Produto::create([
            'nome' => 'Grampeador Profissional',
            'estoque' => 2,
            'estoque_minimo' => 5,
            'preco_venda' => 45.00
        ]);

        // Pedidos dos últimos 30 dias
        for ($i = 0; $i < 30; $i++) {
            $data = Carbon::now()->subDays($i);
            $quantidade = rand(1, 5);
            
            for ($j = 0; $j < $quantidade; $j++) {
                Pedido::create([
                    'valor_total' => rand(50, 500),
                    'status' => 'concluido',
                    'created_at' => $data->copy()->setHour(rand(8, 18)),
                ]);
            }
        }
    }
}
