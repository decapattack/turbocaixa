<?php

namespace App\Services;

use App\Models\Pedido;
use App\Models\Produto;
use App\Models\Cliente;
use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;

class DashboardService
{
    public function obterDadosCompletos()
    {
        return Cache::remember('dashboard_data', 300, function () {
            return [
                'vendas_hoje' => $this->obterResumoVendasHoje(),
                'vendas_mes' => $this->obterResumoVendasMes(),
                'clientes_ativos' => $this->obterTotalClientesAtivos(),
                'estoque_baixo' => $this->obterProdutosEstoqueBaixo(),
                'ultimos_pedidos' => $this->obterUltimosPedidos(),
                'grafico_vendas' => $this->obterDadosGraficoVendas(),
            ];
        });
    }

    public function obterResumoVendasHoje()
    {
        return Pedido::whereDate('created_at', Carbon::today())->sum('valor_total');
    }

    public function obterResumoVendasMes()
    {
        return Pedido::whereMonth('created_at', Carbon::now()->month)
            ->whereYear('created_at', Carbon::now()->year)
            ->sum('valor_total');
    }

    public function obterTotalClientesAtivos()
    {
        return Cliente::where('ativo', true)->count();
    }

    public function obterProdutosEstoqueBaixo()
    {
        return Produto::whereColumn('estoque_atual', '<=', 'estoque_minimo')->get();
    }

    public function obterUltimosPedidos(int $limite = 10)
    {
        return Pedido::latest()->limit($limite)->get();
    }

    public function obterDadosGraficoVendas()
    {
        $vendas = Pedido::selectRaw('DATE(created_at) as data, SUM(valor_total) as total')
            ->where('created_at', '>=', Carbon::now()->subDays(30))
            ->groupBy('data')
            ->orderBy('data')
            ->get();

        return [
            'labels' => $vendas->pluck('data')->map(fn($date) => Carbon::parse($date)->format('d/m')),
            'valores' => $vendas->pluck('total'),
        ];
    }
}
