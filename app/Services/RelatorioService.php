<?php

namespace App\Services;

use App\Models\Pedido;
use App\Models\Produto;
use App\Models\Cliente;
use App\Models\ItemPedido;
use App\Models\MovimentacaoEstoque;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

class RelatorioService
{
    public function vendasPorPeriodo(array $filtros)
    {
        $cacheKey = 'rel_vendas_' . md5(serialize($filtros));
        
        return Cache::remember($cacheKey, 300, function () use ($filtros) {
            $query = Pedido::with(['cliente', 'usuario'])
                ->whereIn('status', ['aprovado', 'faturado']);

            if (!empty($filtros['data_inicio'])) {
                $query->whereDate('data_emissao', '>=', $filtros['data_inicio']);
            }
            if (!empty($filtros['data_fim'])) {
                $query->whereDate('data_emissao', '<=', $filtros['data_fim']);
            }
            if (!empty($filtros['cliente_id'])) {
                $query->where('cliente_id', $filtros['cliente_id']);
            }
            if (!empty($filtros['usuario_id'])) {
                $query->where('usuario_id', $filtros['usuario_id']);
            }

            return $query->orderBy('data_emissao', 'desc')->get();
        });
    }

    public function produtosMaisVendidos(array $filtros, int $limite = 10)
    {
        $query = ItemPedido::select('produto_id', DB::raw('SUM(quantidade) as total_qtd'), DB::raw('SUM(valor_total) as total_valor'))
            ->whereHas('pedido', function($q) use ($filtros) {
                $q->whereIn('status', ['aprovado', 'faturado']);
                if (!empty($filtros['data_inicio'])) $q->whereDate('data_emissao', '>=', $filtros['data_inicio']);
                if (!empty($filtros['data_fim'])) $q->whereDate('data_emissao', '<=', $filtros['data_fim']);
            })
            ->groupBy('produto_id')
            ->orderBy('total_qtd', 'desc')
            ->with('produto')
            ->limit($limite);

        return $query->get();
    }

    public function clientesMaisCompras(array $filtros, int $limite = 10)
    {
        $query = Pedido::select('cliente_id', DB::raw('COUNT(*) as total_pedidos'), DB::raw('SUM(valor_total) as total_gasto'))
            ->whereIn('status', ['aprovado', 'faturado'])
            ->when(!empty($filtros['data_inicio']), fn($q) => $q->whereDate('data_emissao', '>=', $filtros['data_inicio']))
            ->when(!empty($filtros['data_fim']), fn($q) => $q->whereDate('data_emissao', '<=', $filtros['data_fim']))
            ->groupBy('cliente_id')
            ->orderBy('total_gasto', 'desc')
            ->with('cliente')
            ->limit($limite);

        return $query->get();
    }

    public function estoqueAtual(array $filtros)
    {
        $query = Produto::with('categoria');

        if (!empty($filtros['categoria_id'])) {
            $query->where('categoria_id', $filtros['categoria_id']);
        }

        if (isset($filtros['estoque_status'])) {
            if ($filtros['estoque_status'] === 'baixo') {
                $query->whereColumn('estoque_atual', '<=', 'estoque_minimo');
            } elseif ($filtros['estoque_status'] === 'ok') {
                $query->whereColumn('estoque_atual', '>', 'estoque_minimo');
            }
        }

        return $query->orderBy('nome')->get();
    }

    public function movimentacaoEstoque(array $filtros)
    {
        $query = MovimentacaoEstoque::with(['produto', 'usuario']);

        if (!empty($filtros['data_inicio'])) {
            $query->whereDate('created_at', '>=', $filtros['data_inicio']);
        }
        if (!empty($filtros['data_fim'])) {
            $query->whereDate('created_at', '<=', $filtros['data_fim']);
        }
        if (!empty($filtros['tipo'])) {
            $query->where('tipo', $filtros['tipo']);
        }

        return $query->latest()->get();
    }

    public function pedidosPorStatus(array $filtros)
    {
        $query = Pedido::with(['cliente', 'usuario']);

        if (!empty($filtros['status'])) {
            $query->where('status', $filtros['status']);
        }
        if (!empty($filtros['data_inicio'])) {
            $query->whereDate('data_emissao', '>=', $filtros['data_inicio']);
        }
        if (!empty($filtros['data_fim'])) {
            $query->whereDate('data_emissao', '<=', $filtros['data_fim']);
        }

        return $query->orderBy('data_emissao', 'desc')->get();
    }
}
