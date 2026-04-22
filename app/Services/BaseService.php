<?php

namespace App\Services;

abstract class BaseService
{
    protected $repositorio;
    
    public function __construct($repositorio)
    {
        $this->repositorio = $repositorio;
    }
    
    public function listarTodos(array $filtros = [], int $porPagina = 15)
    {
        return $this->repositorio->paginar($filtros, $porPagina);
    }
    
    public function buscarPorId(int $id)
    {
        return $this->repositorio->encontrar($id);
    }
    
    public function criar(array $dados)
    {
        return $this->repositorio->criar($dados);
    }
    
    public function atualizar(int $id, array $dados)
    {
        return $this->repositorio->atualizar($id, $dados);
    }
    
    public function excluir(int $id): bool
    {
        return $this->repositorio->excluir($id);
    }
}
