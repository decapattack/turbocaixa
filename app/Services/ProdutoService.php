<?php

namespace App\Services;

use App\Repositories\ProdutoRepository;
use Illuminate\Support\Facades\Storage;

class ProdutoService extends BaseService
{
    public function __construct(ProdutoRepository $repositorio)
    {
        parent::__construct($repositorio);
    }

    public function criar(array $dados)
    {
        if (isset($dados['imagem'])) {
            $dados['imagem'] = $dados['imagem']->store('produtos', 'public');
        }
        
        return parent::criar($dados);
    }

    public function atualizar(int $id, array $dados)
    {
        $produto = $this->repositorio->encontrar($id);

        if (isset($dados['imagem'])) {
            if ($produto->imagem) {
                Storage::disk('public')->delete($produto->imagem);
            }
            $dados['imagem'] = $dados['imagem']->store('produtos', 'public');
        }

        return parent::atualizar($id, $dados);
    }
}
