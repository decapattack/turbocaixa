<?php

namespace App\Exports;

use App\Models\Cliente;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ClientesExport implements FromCollection, WithHeadings, WithMapping
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Cliente::all();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Tipo',
            'Documento',
            'Nome/Razão Social',
            'E-mail',
            'Telefone',
            'Celular',
            'CEP',
            'Logradouro',
            'Cidade',
            'Estado',
            'Status',
            'Data Cadastro'
        ];
    }

    public function map($cliente): array
    {
        return [
            $cliente->id,
            $cliente->tipo,
            $cliente->documento,
            $cliente->nome,
            $cliente->email,
            $cliente->telefone,
            $cliente->celular,
            $cliente->cep,
            $cliente->logradouro,
            $cliente->cidade,
            $cliente->estado,
            $cliente->ativo ? 'Ativo' : 'Inativo',
            $cliente->created_at->format('d/m/Y H:i'),
        ];
    }
}
