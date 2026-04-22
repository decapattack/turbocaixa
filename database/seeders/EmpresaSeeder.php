<?php

namespace Database\Seeders;

use App\Models\Empresa;
use Illuminate\Database\Seeder;

class EmpresaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Empresa::updateOrCreate(
            ['cnpj' => '12.345.678/0001-90'],
            [
                'razao_social' => 'TurboCaixa Soluções ERP Ltda',
                'nome_fantasia' => 'TurboCaixa ERP',
                'inscricao_estadual' => '123456789',
                'inscricao_municipal' => '987654321',
                'email' => 'contato@turbocaixa.com.br',
                'telefone' => '(11) 4004-0000',
                'celular' => '(11) 99999-9999',
                'cep' => '01001-000',
                'logradouro' => 'Praça da Sé',
                'numero' => '100',
                'complemento' => 'Sala 101',
                'bairro' => 'Centro',
                'cidade' => 'São Paulo',
                'estado' => 'SP',
            ]
        );
    }
}
