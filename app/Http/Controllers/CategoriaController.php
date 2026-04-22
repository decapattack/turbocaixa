<?php

namespace App\Http\Controllers;

use App\Http\Requests\Categoria\SalvarCategoriaRequest;
use App\Models\Categoria;
use App\Services\CategoriaService;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class CategoriaController extends Controller implements HasMiddleware
{
    protected CategoriaService $categoriaService;

    public function __construct(CategoriaService $categoriaService)
    {
        $this->categoriaService = $categoriaService;
    }

    public static function middleware(): array
    {
        return [
            new Middleware('can:ver_produto', only: ['index', 'show']),
            new Middleware('can:criar_produto', only: ['create', 'store']),
            new Middleware('can:editar_produto', only: ['edit', 'update']),
            new Middleware('can:excluir_produto', only: ['destroy']),
        ];
    }

    public function index(Request $request)
    {
        $categorias = $this->categoriaService->listarTodos($request->all());
        return view('categorias.index', compact('categorias'));
    }

    public function create()
    {
        $categoriasPai = $this->categoriaService->listarParaSelect();
        return view('categorias.create', compact('categoriasPai'));
    }

    public function store(SalvarCategoriaRequest $request)
    {
        $this->categoriaService->criar($request->validated());
        return redirect()->route('categorias.index')->with('sucesso', 'Categoria criada com sucesso!');
    }

    public function edit(Categoria $categoria)
    {
        $categoriasPai = $this->categoriaService->listarParaSelect()->where('id', '!=', $categoria->id);
        return view('categorias.edit', compact('categoria', 'categoriasPai'));
    }

    public function update(SalvarCategoriaRequest $request, Categoria $categoria)
    {
        try {
            $this->categoriaService->atualizar($categoria->id, $request->validated());
            return redirect()->route('categorias.index')->with('sucesso', 'Categoria atualizada com sucesso!');
        } catch (\Exception $e) {
            return back()->withInput()->withErrors(['pai_id' => $e->getMessage()]);
        }
    }

    public function destroy(Categoria $categoria)
    {
        if ($categoria->produtos()->exists()) {
            return back()->with('erro', 'Não é possível excluir uma categoria que possui produtos vinculados.');
        }
        $this->categoriaService->excluir($categoria->id);
        return redirect()->route('categorias.index')->with('sucesso', 'Categoria excluída com sucesso!');
    }
}
