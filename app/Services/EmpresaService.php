<?php

namespace App\Services;

use App\Repositories\EmpresaRepository;

class EmpresaService extends BaseService
{
    public function __construct(EmpresaRepository $repositorio)
    {
        parent::__construct($repositorio);
    }

    public function obterConfiguracao()
    {
        return $this->repositorio->obterConfiguracao();
    }

    public function atualizarConfiguracao(array $dados)
    {
        $empresa = $this->obterConfiguracao();
        
        if ($empresa) {
            return $this->atualizar($empresa->id, $dados);
        }
        
        return $this->criar($dados);
    }
}
