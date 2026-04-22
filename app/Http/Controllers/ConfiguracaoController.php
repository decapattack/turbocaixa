<?php

namespace App\Http\Controllers;

use App\Http\Requests\Configuracao\AtualizarEmpresaRequest;
use App\Services\EmpresaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ConfiguracaoController extends Controller
{
    protected EmpresaService $empresaService;

    public function __construct(EmpresaService $empresaService)
    {
        $this->empresaService = $empresaService;
    }

    public function index()
    {
        $empresa = $this->empresaService->obterConfiguracao();
        return view('configuracoes.empresa', compact('empresa'));
    }

    public function atualizar(AtualizarEmpresaRequest $request)
    {
        $dados = $request->validated();

        if ($request->hasFile('logo')) {
            $empresa = $this->empresaService->obterConfiguracao();
            if ($empresa && $empresa->logo) {
                Storage::disk('public')->delete($empresa->logo);
            }
            $dados['logo'] = $request->file('logo')->store('logos', 'public');
        }

        $this->empresaService->atualizarConfiguracao($dados);

        return redirect()->route('configuracoes.index')->with('sucesso', 'Configurações da empresa atualizadas com sucesso!');
    }
}
