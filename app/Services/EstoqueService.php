<?php

namespace App\Services;

use App\Models\Produto;
use App\Models\MovimentacaoEstoque;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Exception;

class EstoqueService
{
    public function entrada(int $produtoId, float $quantidade, string $motivo = 'Entrada manual')
    {
        return $this->movimentar($produtoId, 'entrada', $quantidade, $motivo);
    }

    public function saida(int $produtoId, float $quantidade, string $motivo = 'Saída manual')
    {
        $produto = Produto::findOrFail($produtoId);
        if ($produto->estoque_atual < $quantidade) {
            throw new Exception("Saldo insuficiente em estoque para o produto {$produto->nome}.");
        }
        return $this->movimentar($produtoId, 'saida', $quantidade, $motivo);
    }

    public function ajustar(int $produtoId, float $novaQuantidade, string $motivo = 'Ajuste de estoque')
    {
        $produto = Produto::findOrFail($produtoId);
        $diferenca = $novaQuantidade - $produto->estoque_atual;
        
        if ($diferenca == 0) return $produto;

        $tipo = $diferenca > 0 ? 'entrada' : 'saida';
        return $this->movimentar($produtoId, $tipo, abs($diferenca), $motivo);
    }

    private function movimentar(int $produtoId, string $tipo, float $quantidade, string $motivo)
    {
        return DB::transaction(function () use ($produtoId, $tipo, $quantidade, $motivo) {
            $produto = Produto::where('id', $produtoId)->lockForUpdate()->firstOrFail();

            $movimentacao = MovimentacaoEstoque::create([
                'produto_id' => $produtoId,
                'tipo' => $tipo,
                'quantidade' => $quantidade,
                'motivo' => $motivo,
                'usuario_id' => Auth::id() ?? 1, // Fallback para seeder
            ]);

            if ($tipo === 'entrada') {
                $produto->increment('estoque_atual', $quantidade);
            } else {
                $produto->decrement('estoque_atual', $quantidade);
            }

            return $movimentacao;
        });
    }

    public function consultarSaldo(int $produtoId): float
    {
        return Produto::findOrFail($produtoId)->estoque_atual;
    }
}
