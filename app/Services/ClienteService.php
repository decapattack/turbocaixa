<?php

namespace App\Services;

use App\Repositories\ClienteRepository;

class ClienteService extends BaseService
{
    public function __construct(ClienteRepository $repositorio)
    {
        parent::__construct($repositorio);
    }

    public function criar(array $dados)
    {
        $dados['documento'] = preg_replace('/[^0-9]/', '', $dados['documento']);
        $dados['cep'] = preg_replace('/[^0-9]/', '', $dados['cep'] ?? '');
        $dados['telefone'] = $this->formatarTelefone($dados['telefone'] ?? '');
        $dados['celular'] = $this->formatarTelefone($dados['celular'] ?? '');
        
        return parent::criar($dados);
    }

    public function atualizar(int $id, array $dados)
    {
        if (isset($dados['documento'])) {
            $dados['documento'] = preg_replace('/[^0-9]/', '', $dados['documento']);
        }
        if (isset($dados['cep'])) {
            $dados['cep'] = preg_replace('/[^0-9]/', '', $dados['cep']);
        }
        if (isset($dados['telefone'])) {
            $dados['telefone'] = $this->formatarTelefone($dados['telefone']);
        }
        if (isset($dados['celular'])) {
            $dados['celular'] = $this->formatarTelefone($dados['celular']);
        }

        return parent::atualizar($id, $dados);
    }

    private function formatarTelefone(string $telefone): string
    {
        $num = preg_replace('/[^0-9]/', '', $telefone);
        $len = strlen($num);

        if ($len == 11) {
            return preg_replace('/(\d{2})(\d{5})(\d{4})/', '($1) $2-$3', $num);
        } elseif ($len == 10) {
            return preg_replace('/(\d{2})(\d{4})(\d{4})/', '($1) $2-$3', $num);
        }

        return $telefone;
    }
}
