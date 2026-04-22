<?php

namespace App\Http\Controllers;

use App\Http\Requests\Pedido\SalvarPedidoRequest;
use App\Models\Pedido;
use App\Models\Cliente;
use App\Models\Produto;
use App\Services\PedidoService;
use App\Services\ClienteService;
use App\Services\ProdutoService;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class PedidoController extends Controller implements HasMiddleware
{
    protected PedidoService $pedidoService;
    protected ClienteService $clienteService;
    protected ProdutoService $produtoService;

    public function __construct(
        PedidoService $pedidoService, 
        ClienteService $clienteService,
        ProdutoService $produtoService
    ) {
        $this->pedidoService = $pedidoService;
        $this->clienteService = $clienteService;
        $this->produtoService = $produtoService;
    }

    public static function middleware(): array
    {
        return [
            new Middleware('can:ver_pedido', only: ['index', 'show']),
            new Middleware('can:criar_pedido', only: ['create', 'store']),
            new Middleware('can:editar_pedido', only: ['edit', 'update']),
            new Middleware('can:cancelar_pedido', only: ['destroy']),
            new Middleware('can:gerenciar_pedidos', only: ['alterarStatus']),
        ];
    }

    public function index(Request $request)
    {
        $pedidos = $this->pedidoService->listarTodos($request->all());
        return view('pedidos.index', compact('pedidos'));
    }

    public function create()
    {
        $clientes = Cliente::where('ativo', true)->orderBy('nome')->get();
        $produtos = Produto::where('ativo', true)->orderBy('nome')->get();
        return view('pedidos.create', compact('clientes', 'produtos'));
    }

    public function store(SalvarPedidoRequest $request)
    {
        $this->pedidoService->criar($request->validated());
        return redirect()->route('pedidos.index')->with('sucesso', 'Pedido criado com sucesso!');
    }

    public function show(Pedido $pedido)
    {
        $pedido->load(['cliente', 'usuario', 'itens.produto']);
        return view('pedidos.show', compact('pedido'));
    }

    public function edit(Pedido $pedido)
    {
        if (!$pedido->canEdit()) {
            return redirect()->route('pedidos.show', $pedido)->with('erro', 'Este pedido não pode mais ser editado.');
        }

        $clientes = Cliente::where('ativo', true)->orderBy('nome')->get();
        $produtos = Produto::where('ativo', true)->orderBy('nome')->get();
        $pedido->load('itens');
        
        return view('pedidos.edit', compact('pedido', 'clientes', 'produtos'));
    }

    public function update(SalvarPedidoRequest $request, Pedido $pedido)
    {
        try {
            $this->pedidoService->atualizar($pedido->id, $request->validated());
            return redirect()->route('pedidos.index')->with('sucesso', 'Pedido atualizado com sucesso!');
        } catch (\Exception $e) {
            return back()->with('erro', $e->getMessage());
        }
    }

    public function alterarStatus(Request $request, Pedido $pedido)
    {
        $request->validate(['status' => 'required|in:orcamento,pendente,aprovado,faturado,cancelado']);

        try {
            $this->pedidoService->alterarStatus($pedido->id, $request->status);
            return back()->with('sucesso', "Status do pedido alterado para " . ucfirst($request->status) . "!");
        } catch (\Exception $e) {
            return back()->with('erro', $e->getMessage());
        }
    }

    public function destroy(Pedido $pedido)
    {
        try {
            $this->pedidoService->alterarStatus($pedido->id, 'cancelado');
            return redirect()->route('pedidos.index')->with('sucesso', 'Pedido cancelado com sucesso!');
        } catch (\Exception $e) {
            return back()->with('erro', $e->getMessage());
        }
    }
}
