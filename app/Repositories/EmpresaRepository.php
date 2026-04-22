<?php

namespace App\Repositories;

use App\Models\Empresa;

class EmpresaRepository extends BaseRepository
{
    public function __construct(Empresa $model)
    {
        parent::__construct($model);
    }

    public function obterConfiguracao(): ?Empresa
    {
        return $this->model->newQuery()->first();
    }
}
