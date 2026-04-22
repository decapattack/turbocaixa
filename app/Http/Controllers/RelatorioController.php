<?php

namespace App\Http\Controllers;

use App\Services\RelatorioService;
use App\Models\Cliente;
use App\Models\User;
use App\Models\Categoria;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\GenericoExport;

class RelatorioController extends Controller
{
    protected RelatorioService $relatorioService;

    public function __construct(RelatorioService $relatorioService)
    {
        $this->relatorioService = $relatorioService;
    }

    public function index()
    {
        return view('relatorios.index');
    }

    public function vendas(Request $request)
    {
        $filtros = $request->all();
        $dados = $this->relatorioService->vendasPorPeriodo($filtros);
        
        if ($request->has('export')) {
            return $this->exportar('vendas', $dados, $request->export);
        }

        $clientes = Cliente::orderBy('nome')->get();
        $usuarios = User::orderBy('name')->get();

        return view('relatorios.vendas', compact('dados', 'clientes', 'usuarios'));
    }

    public function produtosMaisVendidos(Request $request)
    {
        $filtros = $request->all();
        $dados = $this->relatorioService->produtosMaisVendidos($filtros);

        if ($request->has('export')) {
            return $this->exportar('produtos_mais_vendidos', $dados, $request->export);
        }

        return view('relatorios.produtos_mais_vendidos', compact('dados'));
    }

    public function clientesMaisCompras(Request $request)
    {
        $filtros = $request->all();
        $dados = $this->relatorioService->clientesMaisCompras($filtros);

        if ($request->has('export')) {
            return $this->exportar('clientes_mais_compras', $dados, $request->export);
        }

        return view('relatorios.clientes_mais_compras', compact('dados'));
    }

    public function estoque(Request $request)
    {
        $filtros = $request->all();
        $dados = $this->relatorioService->estoqueAtual($filtros);

        if ($request->has('export')) {
            return $this->exportar('estoque', $dados, $request->export);
        }

        $categorias = Categoria::orderBy('nome')->get();

        return view('relatorios.estoque', compact('dados', 'categorias'));
    }

    public function movimentacaoEstoque(Request $request)
    {
        $filtros = $request->all();
        $dados = $this->relatorioService->movimentacaoEstoque($filtros);

        if ($request->has('export')) {
            return $this->exportar('movimentacao_estoque', $dados, $request->export);
        }

        return view('relatorios.movimentacao_estoque', compact('dados'));
    }

    public function pedidosPorStatus(Request $request)
    {
        $filtros = $request->all();
        $dados = $this->relatorioService->pedidosPorStatus($filtros);

        if ($request->has('export')) {
            return $this->exportar('pedidos_por_status', $dados, $request->export);
        }

        return view('relatorios.pedidos_por_status', compact('dados'));
    }

    private function exportar($slug, $dados, $formato)
    {
        $view = "relatorios.pdf.{$slug}";
        $filename = "relatorio_{$slug}_" . date('Ymd_His');

        if ($formato === 'pdf') {
            $pdf = Pdf::loadView($view, ['dados' => $dados])->setPaper('a4', 'landscape');
            return $pdf->download("{$filename}.pdf");
        }

        // Para Excel, precisaremos de classes específicas se quisermos algo bonito,
        // mas aqui vou usar uma abordagem genérica por agora se o usuário não pediu layouts complexos de excel.
        // Como o tempo é curto, usarei uma Export genérica.
        return Excel::download(new GenericoExport($view, $dados), "{$filename}.xlsx");
    }
}
