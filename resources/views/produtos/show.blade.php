<x-layouts.app>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="h4 font-weight-bold text-dark mb-0">
                {{ __('Detalhes do Produto') }}
            </h2>
            <div>
                <a href="{{ route('produtos.index') }}" class="btn btn-outline-secondary me-2">
                    <i class="bi bi-arrow-left me-1"></i> Voltar
                </a>
                <a href="{{ route('produtos.edit', $produto) }}" class="btn btn-primary">
                    <i class="bi bi-pencil me-1"></i> Editar
                </a>
            </div>
        </div>
    </x-slot>

    @if(session('sucesso'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('sucesso') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('erro'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('erro') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row">
        <div class="col-md-4">
            <div class="card shadow-sm border-0 mb-4">
                <img src="{{ $produto->imagem_url }}" class="card-img-top p-3 rounded" alt="{{ $produto->nome }}" style="max-height: 300px; object-fit: contain;">
                <div class="card-body border-top">
                    <h5 class="fw-bold mb-1">{{ $produto->nome }}</h5>
                    <p class="text-muted small mb-3">SKU: {{ $produto->sku }}</p>
                    
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="badge bg-{{ $produto->ativo ? 'success' : 'danger' }}">
                            {{ $produto->ativo ? 'Ativo' : 'Inativo' }}
                        </span>
                        <span class="badge bg-light text-dark border">
                            {{ $produto->categoria->nome ?? 'Sem Categoria' }}
                        </span>
                    </div>

                    <div class="bg-light p-3 rounded text-center">
                        <div class="small text-muted mb-1">Saldo em Estoque</div>
                        <div class="fs-2 fw-bold {{ $produto->estoqueBaixo() ? 'text-danger' : 'text-primary' }}">
                            {{ number_format($produto->estoque_atual, 2, ',', '.') }}
                            <span class="fs-5 fw-normal text-muted">{{ $produto->unidade }}</span>
                        </div>
                        @if($produto->estoqueBaixo())
                            <div class="text-danger small fw-bold mt-1">
                                <i class="bi bi-exclamation-triangle-fill"></i> Atenção: Estoque Baixo
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <x-ui.card titulo="Ações de Estoque">
                <form action="{{ route('produtos.movimentar', $produto) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Tipo de Operação</label>
                        <div class="btn-group w-100" role="group">
                            <input type="radio" class="btn-check" name="tipo" id="tipoEntrada" value="entrada" checked>
                            <label class="btn btn-outline-success" for="tipoEntrada">Entrada</label>
                            
                            <input type="radio" class="btn-check" name="tipo" id="tipoSaida" value="saida">
                            <label class="btn btn-outline-danger" for="tipoSaida">Saída</label>
                            
                            <input type="radio" class="btn-check" name="tipo" id="tipoAjuste" value="ajuste">
                            <label class="btn btn-outline-secondary" for="tipoAjuste">Ajuste</label>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="quantidade" class="form-label small fw-bold">Quantidade</label>
                        <div class="input-group">
                            <input type="number" step="0.0001" name="quantidade" id="quantidade" class="form-control" required>
                            <span class="input-group-text">{{ $produto->unidade }}</span>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="motivo" class="form-label small fw-bold">Motivo / Observação</label>
                        <input type="text" name="motivo" id="motivo" class="form-control" placeholder="Ex: Compra NF-123" required>
                    </div>
                    <button type="submit" class="btn btn-dark w-100">
                        <i class="bi bi-arrow-left-right me-1"></i> Processar Movimentação
                    </button>
                </form>
            </x-ui.card>
        </div>

        <div class="col-md-8">
            <x-ui.card titulo="Informações do Produto">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small text-uppercase fw-bold d-block">Preço de Venda</label>
                        <span class="fs-4 fw-bold text-success">R$ {{ number_format($produto->preco_venda, 2, ',', '.') }}</span>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small text-uppercase fw-bold d-block">Preço de Custo</label>
                        <span class="fs-4 fw-bold">R$ {{ number_format($produto->preco_custo, 2, ',', '.') }}</span>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small text-uppercase fw-bold d-block">Estoque Mínimo</label>
                        <span class="fs-5">{{ number_format($produto->estoque_minimo, 4, ',', '.') }} {{ $produto->unidade }}</span>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small text-uppercase fw-bold d-block">Unidade de Medida</label>
                        <span class="fs-5">{{ $produto->unidade }}</span>
                    </div>
                    <div class="col-md-12">
                        <label class="text-muted small text-uppercase fw-bold d-block">Descrição</label>
                        <p class="fs-6">{{ $produto->descricao ?? 'Sem descrição informada.' }}</p>
                    </div>
                </div>
            </x-ui.card>

            <x-ui.card titulo="Histórico de Movimentações">
                <div class="table-responsive">
                    <table class="table table-sm table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Data</th>
                                <th>Tipo</th>
                                <th class="text-end">Quantidade</th>
                                <th>Motivo</th>
                                <th>Usuário</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($movimentacoes as $mov)
                                <tr>
                                    <td>{{ $mov->created_at->format('d/m/Y H:i') }}</td>
                                    <td>
                                        <span class="badge bg-{{ $mov->tipo == 'entrada' ? 'success' : ($mov->tipo == 'saida' ? 'danger' : 'secondary') }}">
                                            {{ ucfirst($mov->tipo) }}
                                        </span>
                                    </td>
                                    <td class="text-end fw-bold {{ $mov->tipo == 'entrada' ? 'text-success' : ($mov->tipo == 'saida' ? 'text-danger' : '') }}">
                                        {{ $mov->tipo == 'saida' ? '-' : ($mov->tipo == 'entrada' ? '+' : '') }}
                                        {{ number_format($mov->quantidade, 2, ',', '.') }}
                                    </td>
                                    <td class="small">{{ $mov->motivo }}</td>
                                    <td class="small">{{ $mov->usuario->name ?? 'Sistema' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">Nenhuma movimentação registrada.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-3">
                    {{ $movimentacoes->links() }}
                </div>
            </x-ui.card>
        </div>
    </div>
</x-layouts.app>
