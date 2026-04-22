<?php

namespace App\Repositories;

use App\Models\Pedido;

class PedidoRepository extends BaseRepository
{
    public function __construct(Pedido $model)
    {
        parent::__construct($model);
    }

    public function paginar(array $filtros = [], int $porPagina = 15): \Illuminate\Pagination\LengthAwarePaginator
    {
        $query = $this->model->newQuery()->with(['cliente', 'usuario']);

        if (isset($filtros['busca']) && !empty($filtros['busca'])) {
            $busca = $filtros['busca'];
            $query->where(function($q) use ($busca) {
                $q->where('numero', 'like', "%{$busca}%")
                  ->orWhereHas('cliente', function($q) use ($busca) {
                      $q->where('nome', 'like', "%{$busca}%")
                        ->orWhere('documento', 'like', "%{$busca}%");
                  });
            });
        }

        if (isset($filtros['status']) && !empty($filtros['status'])) {
            $query->where('status', $filtros['status']);
        }

        if (isset($filtros['data_inicio']) && !empty($filtros['data_inicio'])) {
            $query->whereDate('data_emissao', '>=', $filtros['data_inicio']);
        }

        if (isset($filtros['data_fim']) && !empty($filtros['data_fim'])) {
            $query->whereDate('data_emissao', '<=', $filtros['data_fim']);
        }

        return $query->orderBy('created_at', 'desc')->paginate($porPagina);
    }

    public function gerarProximoNumero(): string
    {
        $ano = date('Y');
        $ultimo = $this->model->whereYear('created_at', $ano)->orderBy('id', 'desc')->first();
        
        $sequencial = $ultimo ? (int) substr($ultimo->numero, 0, 5) + 1 : 1;
        
        return str_pad($sequencial, 5, '0', STR_PAD_LEFT) . '/' . $ano;
    }
}
