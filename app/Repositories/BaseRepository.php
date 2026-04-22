<?php

namespace App\Repositories;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;

abstract class BaseRepository
{
    protected Model $model;

    public function __construct(Model $model)
    {
        $this->model = $model;
    }

    public function paginar(array $filtros = [], int $porPagina = 15): LengthAwarePaginator
    {
        return $this->model->newQuery()->paginate($porPagina);
    }

    public function encontrar(int $id): ?Model
    {
        return $this->model->newQuery()->find($id);
    }

    public function criar(array $dados): Model
    {
        return $this->model->newQuery()->create($dados);
    }

    public function atualizar(int $id, array $dados): bool
    {
        $registro = $this->encontrar($id);
        if (!$registro) {
            return false;
        }
        return $registro->update($dados);
    }

    public function excluir(int $id): bool
    {
        $registro = $this->encontrar($id);
        if (!$registro) {
            return false;
        }
        return $registro->delete();
    }
}
