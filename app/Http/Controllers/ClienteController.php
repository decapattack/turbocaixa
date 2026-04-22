<?php

namespace App\Http\Controllers;

use App\Http\Requests\Cliente\CriarClienteRequest;
use App\Http\Requests\Cliente\AtualizarClienteRequest;
use App\Models\Cliente;
use App\Services\ClienteService;
use App\Exports\ClientesExport;
use App\Imports\ClientesImport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class ClienteController extends Controller implements HasMiddleware
{
    protected ClienteService $clienteService;

    public function __construct(ClienteService $clienteService)
    {
        $this->clienteService = $clienteService;
    }

    public static function middleware(): array
    {
        return [
            new Middleware('can:ver_cliente', only: ['index', 'show']),
            new Middleware('can:criar_cliente', only: ['create', 'store']),
            new Middleware('can:editar_cliente', only: ['edit', 'update']),
            new Middleware('can:excluir_cliente', only: ['destroy']),
        ];
    }

    public function exportar()
    {
        return Excel::download(new ClientesExport, 'clientes_export_' . now()->format('Ymd_His') . '.xlsx');
    }

    public function importar(Request $request)
    {
        $request->validate(['arquivo' => 'required|mimes:xlsx,xls']);
        Excel::import(new ClientesImport, $request->file('arquivo'));
        return redirect()->route('clientes.index')->with('sucesso', 'Clientes importados com sucesso!');
    }

    public function index(Request $request)
    {
        $filtros = $request->all();
        $clientes = $this->clienteService->listarTodos($filtros);
        
        return view('clientes.index', compact('clientes'));
    }

    public function create()
    {
        return view('clientes.create');
    }

    public function store(CriarClienteRequest $request)
    {
        $this->clienteService->criar($request->validated());
        return redirect()->route('clientes.index')->with('sucesso', 'Cliente criado com sucesso!');
    }

    public function show(Cliente $cliente)
    {
        return view('clientes.show', compact('cliente'));
    }

    public function edit(Cliente $cliente)
    {
        return view('clientes.edit', compact('cliente'));
    }

    public function update(AtualizarClienteRequest $request, Cliente $cliente)
    {
        $this->clienteService->atualizar($cliente->id, $request->validated());
        return redirect()->route('clientes.index')->with('sucesso', 'Cliente atualizado com sucesso!');
    }

    public function destroy(Cliente $cliente)
    {
        $this->clienteService->excluir($cliente->id);
        return redirect()->route('clientes.index')->with('sucesso', 'Cliente excluído com sucesso!');
    }
}
