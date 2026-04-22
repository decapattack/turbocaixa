<?php

namespace App\Repositories;

use App\Models\Cliente;
use Illuminate\Pagination\LengthAwarePaginator;

class ClienteRepository extends BaseRepository
{
    public function __construct(Cliente $model)
    {
        parent::__construct($model);
    }

    public function paginar(array $filtros = [], int $porPagina = 15): LengthAwarePaginator
    {
        $query = $this->model->newQuery();

        if (isset($filtros['busca']) && !empty($filtros['busca'])) {
            $busca = $filtros['busca'];
            $query->where(function($q) use ($busca) {
                $q->where('nome', 'like', "%{$busca}%")
                  ->orWhere('documento', 'like', "%{$busca}%")
                  ->orWhere('email', 'like', "%{$busca}%");
            });
        }

        if (isset($filtros['tipo']) && !empty($filtros['tipo'])) {
            $query->where('tipo', $filtros['tipo']);
        }

        if (isset($filtros['cidade']) && !empty($filtros['cidade'])) {
            $query->where('cidade', 'like', "%{$filtros['cidade']}%");
        }

        if (isset($filtros['status'])) {
            $query->where('ativo', $filtros['status'] === 'ativo');
        }

        $ordenarPor = $filtros['ordenar_por'] ?? 'nome';
        $ordem = $filtros['ordem'] ?? 'asc';
        
        return $query->orderBy($ordenarPor, $ordem)->paginate($porPagina);
    }
}
