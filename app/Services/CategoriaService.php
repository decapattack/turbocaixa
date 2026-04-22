<?php

namespace App\Services;

use App\Repositories\CategoriaRepository;
use Exception;

class CategoriaService extends BaseService
{
    public function __construct(CategoriaRepository $repositorio)
    {
        parent::__construct($repositorio);
    }

    public function criar(array $dados)
    {
        return parent::criar($dados);
    }

    public function atualizar(int $id, array $dados)
    {
        if (isset($dados['pai_id']) && $dados['pai_id'] == $id) {
            throw new Exception("Uma categoria não pode ser pai de si mesma.");
        }
        
        // Verificação simples de loop (poderia ser mais profunda para N níveis)
        if (isset($dados['pai_id'])) {
            $pai = $this->repositorio->encontrar($dados['pai_id']);
            if ($pai && $pai->pai_id == $id) {
                throw new Exception("Loop de parentesco detectado entre as categorias.");
            }
        }

        return parent::atualizar($id, $dados);
    }

    public function listarParaSelect()
    {
        return $this->repositorio->listarParaSelect();
    }
}
