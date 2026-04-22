<?php

namespace App\Repositories;

use App\Models\Categoria;

class CategoriaRepository extends BaseRepository
{
    public function __construct(Categoria $model)
    {
        parent::__construct($model);
    }

    public function paginar(array $filtros = [], int $porPagina = 15): \Illuminate\Pagination\LengthAwarePaginator
    {
        $query = $this->model->newQuery()->with('pai');

        if (isset($filtros['busca'])) {
            $query->where('nome', 'like', "%{$filtros['busca']}%");
        }

        return $query->orderBy('nome')->paginate($porPagina);
    }

    public function listarParaSelect()
    {
        return $this->model->newQuery()->orderBy('nome')->get();
    }
}
