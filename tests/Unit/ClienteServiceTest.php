<?php

namespace Tests\Unit;

use App\Models\Cliente;
use App\Repositories\ClienteRepository;
use App\Services\ClienteService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClienteServiceTest extends TestCase
{
    use RefreshDatabase;

    protected ClienteService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new ClienteService(new ClienteRepository(new Cliente));
    }

    public function test_formata_telefone_corretamente(): void
    {
        $dados = [
            'tipo' => 'PF',
            'documento' => '12345678901',
            'nome' => 'Teste',
            'telefone' => '1133445566',
            'celular' => '11998877665'
        ];

        $cliente = $this->service->criar($dados);

        $this->assertEquals('(11) 3344-5566', $cliente->telefone);
        $this->assertEquals('(11) 99887-7665', $cliente->celular);
    }

    public function test_normaliza_documento_e_cep(): void
    {
        $dados = [
            'tipo' => 'PF',
            'documento' => '123.456.789-01',
            'nome' => 'Teste',
            'cep' => '01234-567'
        ];

        $cliente = $this->service->criar($dados);

        $this->assertEquals('12345678901', $cliente->documento);
        $this->assertEquals('01234567', $cliente->cep);
    }
}
