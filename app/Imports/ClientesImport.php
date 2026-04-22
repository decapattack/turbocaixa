<?php

namespace App\Imports;

use App\Models\Cliente;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class ClientesImport implements ToModel, WithHeadingRow, WithValidation
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        return new Cliente([
            'tipo'      => $row['tipo'],
            'documento' => preg_replace('/[^0-9]/', '', $row['documento']),
            'nome'      => $row['nome'],
            'email'     => $row['email'],
            'telefone'  => $row['telefone'],
            'celular'   => $row['celular'],
            'cep'       => preg_replace('/[^0-9]/', '', $row['cep'] ?? ''),
            'logradouro'=> $row['logradouro'],
            'numero'    => $row['numero'],
            'bairro'    => $row['bairro'],
            'cidade'    => $row['cidade'],
            'estado'    => $row['estado'],
            'ativo'     => true,
        ]);
    }

    public function rules(): array
    {
        return [
            'tipo'      => 'required|in:PF,PJ',
            'documento' => 'required|unique:clientes,documento',
            'nome'      => 'required|string|max:255',
            'email'     => 'nullable|email',
        ];
    }
}
