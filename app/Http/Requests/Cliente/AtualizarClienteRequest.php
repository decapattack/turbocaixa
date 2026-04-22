<?php

namespace App\Http\Requests\Cliente;

use App\Rules\Cpf;
use App\Rules\Cnpj;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AtualizarClienteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $documentoRule = $this->tipo === 'PF' ? new Cpf() : new Cnpj();
        $clienteId = $this->route('cliente');

        return [
            'tipo' => ['required', 'in:PF,PJ'],
            'documento' => [
                'required', 
                'string', 
                Rule::unique('clientes', 'documento')->ignore($clienteId), 
                $documentoRule
            ],
            'nome' => ['required', 'string', 'max:255'],
            'nome_fantasia' => ['nullable', 'string', 'max:255'],
            'inscricao_estadual' => ['nullable', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:255'],
            'telefone' => ['nullable', 'string', 'max:20'],
            'celular' => ['nullable', 'string', 'max:20'],
            'cep' => ['nullable', 'string', 'max:9'],
            'logradouro' => ['nullable', 'string', 'max:255'],
            'numero' => ['nullable', 'string', 'max:20'],
            'complemento' => ['nullable', 'string', 'max:255'],
            'bairro' => ['nullable', 'string', 'max:100'],
            'cidade' => ['nullable', 'string', 'max:100'],
            'estado' => ['nullable', 'string', 'max:2'],
            'ativo' => ['nullable', 'boolean'],
        ];
    }

    public function attributes(): array
    {
        return [
            'tipo' => 'Tipo',
            'documento' => $this->tipo === 'PF' ? 'CPF' : 'CNPJ',
            'nome' => $this->tipo === 'PF' ? 'Nome' : 'Razão Social',
            'nome_fantasia' => 'Nome Fantasia',
            'inscricao_estadual' => 'Inscrição Estadual',
            'email' => 'E-mail',
            'telefone' => 'Telefone',
            'celular' => 'Celular',
            'cep' => 'CEP',
            'logradouro' => 'Logradouro',
            'numero' => 'Número',
            'complemento' => 'Complemento',
            'bairro' => 'Bairro',
            'cidade' => 'Cidade',
            'estado' => 'Estado',
        ];
    }
}
