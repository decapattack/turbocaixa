<?php

namespace App\Repositories;

use App\Models\Produto;

class ProdutoRepository extends BaseRepository
{
    public function __construct(Produto $model)
    {
        parent::__construct($model);
    }

    public function paginar(array $filtros = [], int $porPagina = 15): \Illuminate\Pagination\LengthAwarePaginator
    {
        $query = $this->model->newQuery()->with('categoria');

        if (isset($filtros['busca']) && !empty($filtros['busca'])) {
            $busca = $filtros['busca'];
            $query->where(function($q) use ($busca) {
                $q->where('nome', 'like', "%{$busca}%")
                  ->orWhere('sku', 'like', "%{$busca}%");
            });
        }

        if (isset($filtros['categoria_id']) && !empty($filtros['categoria_id'])) {
            $query->where('categoria_id', $filtros['categoria_id']);
        }

        if (isset($filtros['status'])) {
            $query->where('ativo', $filtros['status'] === 'ativo');
        }

        if (isset($filtros['estoque_baixo']) && $filtros['estoque_baixo'] == '1') {
            $query->whereColumn('estoque_atual', '<=', 'estoque_minimo');
        }

        return $query->orderBy('nome')->paginate($porPagina);
    }
}
