<?php

namespace App\Http\Controllers;

use App\Http\Requests\Produto\SalvarProdutoRequest;
use App\Models\Produto;
use App\Services\ProdutoService;
use App\Services\CategoriaService;
use App\Services\EstoqueService;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class ProdutoController extends Controller implements HasMiddleware
{
    protected ProdutoService $produtoService;
    protected CategoriaService $categoriaService;
    protected EstoqueService $estoqueService;

    public function __construct(
        ProdutoService $produtoService, 
        CategoriaService $categoriaService,
        EstoqueService $estoqueService
    ) {
        $this->produtoService = $produtoService;
        $this->categoriaService = $categoriaService;
        $this->estoqueService = $estoqueService;
    }

    public static function middleware(): array
    {
        return [
            new Middleware('can:ver_produto', only: ['index', 'show', 'historicoEstoque']),
            new Middleware('can:criar_produto', only: ['create', 'store']),
            new Middleware('can:editar_produto', only: ['edit', 'update']),
            new Middleware('can:excluir_produto', only: ['destroy']),
            new Middleware('can:gerenciar_estoque', only: ['movimentarEstoque']),
        ];
    }

    public function index(Request $request)
    {
        $produtos = $this->produtoService->listarTodos($request->all());
        $categorias = $this->categoriaService->listarParaSelect();
        return view('produtos.index', compact('produtos', 'categorias'));
    }

    public function create()
    {
        $categorias = $this->categoriaService->listarParaSelect();
        return view('produtos.create', compact('categorias'));
    }

    public function store(SalvarProdutoRequest $request)
    {
        $produto = $this->produtoService->criar($request->validated());
        
        // Alerta de preço
        if ($request->preco_venda < $request->preco_custo) {
            session()->flash('warning', 'O preço de venda é inferior ao preço de custo.');
        }

        return redirect()->route('produtos.index')->with('sucesso', 'Produto criado com sucesso!');
    }

    public function show(Produto $produto)
    {
        $movimentacoes = $produto->movimentacoes()->latest()->paginate(10);
        return view('produtos.show', compact('produto', 'movimentacoes'));
    }

    public function edit(Produto $produto)
    {
        $categorias = $this->categoriaService->listarParaSelect();
        return view('produtos.edit', compact('produto', 'categorias'));
    }

    public function update(SalvarProdutoRequest $request, Produto $produto)
    {
        $this->produtoService->atualizar($produto->id, $request->validated());
        
        if ($request->preco_venda < $request->preco_custo) {
            session()->flash('warning', 'O preço de venda é inferior ao preço de custo.');
        }

        return redirect()->route('produtos.index')->with('sucesso', 'Produto atualizado com sucesso!');
    }

    public function destroy(Produto $produto)
    {
        // Verificar se tem movimentações importantes ou vendas
        $this->produtoService->excluir($produto->id);
        return redirect()->route('produtos.index')->with('sucesso', 'Produto excluído com sucesso!');
    }

    public function movimentarEstoque(Request $request, Produto $produto)
    {
        $request->validate([
            'tipo' => 'required|in:entrada,saida,ajuste',
            'quantidade' => 'required|numeric|min:0.0001',
            'motivo' => 'required|string|max:255',
        ]);

        try {
            if ($request->tipo === 'entrada') {
                $this->estoqueService->entrada($produto->id, $request->quantidade, $request->motivo);
            } elseif ($request->tipo === 'saida') {
                $this->estoqueService->saida($produto->id, $request->quantidade, $request->motivo);
            } else {
                $this->estoqueService->ajustar($produto->id, $request->quantidade, $request->motivo);
            }

            return back()->with('sucesso', 'Movimentação de estoque realizada com sucesso!');
        } catch (\Exception $e) {
            return back()->with('erro', $e->getMessage());
        }
    }
}
