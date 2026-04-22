<?php

namespace App\Services;

use App\Models\Pedido;
use App\Models\ItemPedido;
use App\Models\Produto;
use App\Repositories\PedidoRepository;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Exception;

class PedidoService extends BaseService
{
    protected EstoqueService $estoqueService;

    public function __construct(PedidoRepository $repositorio, EstoqueService $estoqueService)
    {
        parent::__construct($repositorio);
        $this->estoqueService = $estoqueService;
    }

    public function criar(array $dados)
    {
        return DB::transaction(function () use ($dados) {
            $itens = $dados['itens'] ?? [];
            unset($dados['itens']);

            $dados['numero'] = $this->repositorio->gerarProximoNumero();
            $dados['usuario_id'] = Auth::id() ?? 1;
            $dados['valor_total'] = 0;

            $pedido = parent::criar($dados);

            $valorTotal = 0;
            foreach ($itens as $item) {
                $subtotal = ($item['preco_unitario'] * $item['quantidade']) - ($item['desconto'] ?? 0);
                
                ItemPedido::create([
                    'pedido_id' => $pedido->id,
                    'produto_id' => $item['produto_id'],
                    'quantidade' => $item['quantidade'],
                    'preco_unitario' => $item['preco_unitario'],
                    'desconto' => $item['desconto'] ?? 0,
                    'valor_total' => $subtotal,
                    'observacao' => $item['observacao'] ?? null,
                ]);

                $valorTotal += $subtotal;
            }

            $pedido->update(['valor_total' => $valorTotal]);

            return $pedido;
        });
    }

    public function atualizar(int $id, array $dados)
    {
        $pedido = $this->repositorio->encontrar($id);

        if (!$pedido->canEdit()) {
            throw new Exception("Este pedido não pode ser editado no status atual ({$pedido->status}).");
        }

        return DB::transaction(function () use ($pedido, $dados) {
            $itens = $dados['itens'] ?? [];
            unset($dados['itens']);

            $pedido->update($dados);

            // Se for orçamento ou pendente, podemos recriar os itens
            if (count($itens) > 0) {
                $pedido->itens()->delete();
                $valorTotal = 0;
                foreach ($itens as $item) {
                    $subtotal = ($item['preco_unitario'] * $item['quantidade']) - ($item['desconto'] ?? 0);
                    
                    ItemPedido::create([
                        'pedido_id' => $pedido->id,
                        'produto_id' => $item['produto_id'],
                        'quantidade' => $item['quantidade'],
                        'preco_unitario' => $item['preco_unitario'],
                        'desconto' => $item['desconto'] ?? 0,
                        'valor_total' => $subtotal,
                        'observacao' => $item['observacao'] ?? null,
                    ]);

                    $valorTotal += $subtotal;
                }
                $pedido->update(['valor_total' => $valorTotal]);
            }

            return $pedido;
        });
    }

    public function alterarStatus(int $id, string $novoStatus)
    {
        $pedido = $this->repositorio->encontrar($id);

        return DB::transaction(function () use ($pedido, $novoStatus) {
            $statusAnterior = $pedido->status;

            if ($novoStatus === 'faturado' && $statusAnterior !== 'faturado') {
                $this->faturar($pedido);
            }

            if ($novoStatus === 'cancelado' && $statusAnterior === 'faturado') {
                $this->estornarEstoque($pedido);
            }

            $pedido->update(['status' => $novoStatus]);

            return $pedido;
        });
    }

    private function faturar(Pedido $pedido)
    {
        foreach ($pedido->itens as $item) {
            $this->estoqueService->saida(
                $item->produto_id, 
                $item->quantidade, 
                "Saída por faturamento do pedido {$pedido->numero}"
            );
        }
    }

    private function estornarEstoque(Pedido $pedido)
    {
        foreach ($pedido->itens as $item) {
            $this->estoqueService->entrada(
                $item->produto_id, 
                $item->quantidade, 
                "Estorno por cancelamento do pedido {$pedido->numero}"
            );
        }
    }
}
