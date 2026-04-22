<x-layouts.app>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="h4 font-weight-bold text-dark mb-0">
                {{ __('Pedido') }} #{{ $pedido->numero }}
            </h2>
            <div class="d-print-none">
                <a href="{{ route('pedidos.index') }}" class="btn btn-outline-secondary me-2">
                    <i class="bi bi-arrow-left me-1"></i> Voltar
                </a>
                <button onclick="window.print()" class="btn btn-dark">
                    <i class="bi bi-printer me-1"></i> Imprimir
                </button>
            </div>
        </div>
    </x-slot>

    @if(session('sucesso'))
        <div class="alert alert-success alert-dismissible fade show d-print-none" role="alert">
            {{ session('sucesso') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('erro'))
        <div class="alert alert-danger alert-dismissible fade show d-print-none" role="alert">
            {{ session('erro') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row">
        <!-- Status e Ações -->
        <div class="col-md-12 mb-4 d-print-none">
            <div class="card shadow-sm border-0">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-muted small fw-bold text-uppercase d-block mb-1">Status Atual</span>
                        @php
                            $bg = match($pedido->status) {
                                'orcamento' => 'secondary',
                                'pendente' => 'warning',
                                'aprovado' => 'info',
                                'faturado' => 'success',
                                'cancelado' => 'danger',
                                default => 'light'
                            };
                        @endphp
                        <h4 class="mb-0"><span class="badge bg-{{ $bg }} px-4">{{ ucfirst($pedido->status) }}</span></h4>
                    </div>
                    
                    <div class="btn-group" role="group">
                        @if($pedido->status === 'orcamento')
                            <form action="{{ route('pedidos.status', $pedido) }}" method="POST" class="me-2">
                                @csrf @method('PATCH')
                                <input type="hidden" name="status" value="pendente">
                                <button type="submit" class="btn btn-warning">Enviar para Aprovação</button>
                            </form>
                        @endif

                        @if($pedido->status === 'pendente')
                            <form action="{{ route('pedidos.status', $pedido) }}" method="POST" class="me-2">
                                @csrf @method('PATCH')
                                <input type="hidden" name="status" value="aprovado">
                                <button type="submit" class="btn btn-info">Aprovar Pedido</button>
                            </form>
                        @endif

                        @if($pedido->status === 'aprovado')
                            <form action="{{ route('pedidos.status', $pedido) }}" method="POST" class="me-2">
                                @csrf @method('PATCH')
                                <input type="hidden" name="status" value="faturado">
                                <button type="submit" class="btn btn-success" onclick="return confirm('Isso gerará saídas automáticas no estoque. Confirmar faturamento?')">
                                    <i class="bi bi-receipt me-1"></i> Faturar (Gerar Saída)
                                </button>
                            </form>
                        @endif

                        @if(!$pedido->isCancelado() && !$pedido->isFaturado())
                            <form action="{{ route('pedidos.status', $pedido) }}" method="POST" class="me-2">
                                @csrf @method('PATCH')
                                <input type="hidden" name="status" value="cancelado">
                                <button type="submit" class="btn btn-outline-danger" onclick="return confirm('Deseja cancelar este pedido?')">Cancelar Pedido</button>
                            </form>
                        @endif

                        @if($pedido->isFaturado())
                            <form action="{{ route('pedidos.status', $pedido) }}" method="POST" class="me-2">
                                @csrf @method('PATCH')
                                <input type="hidden" name="status" value="cancelado">
                                <button type="submit" class="btn btn-outline-danger" onclick="return confirm('O pedido já foi faturado. O cancelamento estornará o estoque. Prosseguir?')">Estornar e Cancelar</button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Layout de Impressão / Nota -->
        <div class="col-md-12">
            <div class="card shadow-sm border-0 p-4" id="printArea">
                <div class="row mb-4">
                    <div class="col-6">
                        <h1 class="h3 fw-bold text-dark">TurboCaixa ERP</h1>
                        <p class="small text-muted mb-0">Empresa de Demonstração LTDA</p>
                        <p class="small text-muted mb-0">CNPJ: 00.000.000/0001-00</p>
                    </div>
                    <div class="col-6 text-end">
                        <h2 class="h4 fw-bold mb-1">PEDIDO DE VENDA</h2>
                        <h3 class="h5 text-primary mb-0">#{{ $pedido->numero }}</h3>
                        <p class="small text-muted mt-2">Emissão: {{ $pedido->data_emissao->format('d/m/Y H:i') }}</p>
                    </div>
                </div>

                <hr class="my-4">

                <div class="row mb-4">
                    <div class="col-6">
                        <h6 class="fw-bold text-muted text-uppercase small">Dados do Cliente</h6>
                        <p class="mb-1 fw-bold">{{ $pedido->cliente->nome }}</p>
                        <p class="mb-1 small">{{ $pedido->cliente->documento_formatado }}</p>
                        <p class="mb-1 small">{{ $pedido->cliente->email ?? 'Sem e-mail' }}</p>
                        <p class="mb-1 small">{{ $pedido->cliente->telefone }}</p>
                    </div>
                    <div class="col-6">
                        <h6 class="fw-bold text-muted text-uppercase small">Logística e Entrega</h6>
                        <p class="mb-1 small"><strong>Previsão:</strong> {{ $pedido->data_entrega ? $pedido->data_entrega->format('d/m/Y') : 'Não informada' }}</p>
                        <p class="mb-1 small"><strong>Vendedor:</strong> {{ $pedido->usuario->name }}</p>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Produto / Descrição</th>
                                <th class="text-center" width="100">Qtd</th>
                                <th class="text-end" width="150">V. Unitário</th>
                                <th class="text-end" width="120">Desc.</th>
                                <th class="text-end" width="150">V. Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pedido->itens as $item)
                                <tr>
                                    <td>
                                        <div class="fw-bold">{{ $item->produto->nome }}</div>
                                        @if($item->observacao)
                                            <div class="small text-muted italic">{{ $item->observacao }}</div>
                                        @endif
                                    </td>
                                    <td class="text-center">{{ number_format($item->quantidade, 2, ',', '.') }} {{ $item->produto->unidade }}</td>
                                    <td class="text-end">R$ {{ number_format($item->preco_unitario, 2, ',', '.') }}</td>
                                    <td class="text-end">R$ {{ number_format($item->desconto, 2, ',', '.') }}</td>
                                    <td class="text-end fw-bold">R$ {{ number_format($item->valor_total, 2, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="4" class="text-end fw-bold">TOTAL GERAL:</td>
                                <td class="text-end fw-bold fs-4 text-primary">R$ {{ number_format($pedido->valor_total, 2, ',', '.') }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                @if($pedido->observacoes)
                    <div class="mt-4 p-3 bg-light border rounded">
                        <h6 class="fw-bold small text-muted text-uppercase">Observações</h6>
                        <p class="mb-0 small">{{ $pedido->observacoes }}</p>
                    </div>
                @endif
                
                <div class="mt-5 text-center d-none d-print-block">
                    <div class="row">
                        <div class="col-6">
                            <div class="border-top pt-2 mx-5">Responsável pela Emissão</div>
                        </div>
                        <div class="col-6">
                            <div class="border-top pt-2 mx-5">Assinatura do Cliente</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        @media print {
            body { background: white !important; }
            .card { box-shadow: none !important; border: 1px solid #dee2e6 !important; }
            .table-light { background-color: #f8f9fa !important; }
            .badge { border: 1px solid #000 !important; color: black !important; }
        }
    </style>
</x-layouts.app>
