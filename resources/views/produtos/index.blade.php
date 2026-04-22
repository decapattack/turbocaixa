<x-layouts.app>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="h4 font-weight-bold text-dark mb-0">
                {{ __('Produtos e Estoque') }}
            </h2>
            <a href="{{ route('produtos.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i> Novo Produto
            </a>
        </div>
    </x-slot>

    @if(session('sucesso'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('sucesso') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">
            <form action="{{ route('produtos.index') }}" method="GET" class="row g-3">
                <div class="col-md-4">
                    <label class="form-label small fw-bold">Buscar</label>
                    <input type="text" name="busca" class="form-control" placeholder="SKU ou nome..." value="{{ request('busca') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-bold">Categoria</label>
                    <select name="categoria_id" class="form-select">
                        <option value="">Todas</option>
                        @foreach($categorias as $cat)
                            <option value="{{ $cat->id }}" {{ request('categoria_id') == $cat->id ? 'selected' : '' }}>{{ $cat->nome }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-bold">Estoque</label>
                    <select name="estoque_baixo" class="form-select">
                        <option value="">Todos</option>
                        <option value="1" {{ request('estoque_baixo') == '1' ? 'selected' : '' }}>Somente estoque baixo</option>
                    </select>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-secondary w-100">
                        <i class="bi bi-search me-1"></i> Filtrar
                    </button>
                </div>
            </form>
        </div>
    </div>

    <x-ui.card titulo="Catálogo de Produtos">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th width="60">Img</th>
                        <th>SKU / Nome</th>
                        <th>Categoria</th>
                        <th>Preços (Custo/Venda)</th>
                        <th class="text-center">Estoque</th>
                        <th class="text-end">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($produtos as $produto)
                        <tr>
                            <td>
                                <img src="{{ $produto->imagem_url }}" alt="{{ $produto->nome }}" class="img-thumbnail" style="width: 50px; height: 50px; object-fit: cover;">
                            </td>
                            <td>
                                <div class="fw-bold">{{ $produto->nome }}</div>
                                <div class="text-muted small">SKU: {{ $produto->sku }}</div>
                            </td>
                            <td>{{ $produto->categoria->nome ?? 'S/ Cat' }}</td>
                            <td>
                                <div class="small">C: R$ {{ number_format($produto->preco_custo, 2, ',', '.') }}</div>
                                <div class="fw-bold">V: R$ {{ number_format($produto->preco_venda, 2, ',', '.') }}</div>
                            </td>
                            <td class="text-center">
                                <div class="fs-5 fw-bold {{ $produto->estoqueBaixo() ? 'text-danger' : 'text-dark' }}">
                                    {{ number_format($produto->estoque_atual, 2, ',', '.') }}
                                    <span class="fs-6 fw-normal text-muted">{{ $produto->unidade }}</span>
                                </div>
                                @if($produto->estoqueBaixo())
                                    <span class="badge bg-danger">Estoque Baixo</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <div class="btn-group">
                                    <a href="{{ route('produtos.show', $produto) }}" class="btn btn-sm btn-outline-info" title="Ver Detalhes">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('produtos.edit', $produto) }}" class="btn btn-sm btn-outline-primary" title="Editar">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('produtos.destroy', $produto) }}" method="POST" class="d-inline" onsubmit="return confirm('Excluir este produto?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Excluir">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-4">
            {{ $produtos->appends(request()->query())->links() }}
        </div>
    </x-ui.card>
</x-layouts.app>
