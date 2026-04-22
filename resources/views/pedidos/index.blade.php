<x-layouts.app>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="h4 font-weight-bold text-dark mb-0">
                {{ __('Pedidos e Vendas') }}
            </h2>
            <a href="{{ route('pedidos.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i> Novo Pedido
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
            <form action="{{ route('pedidos.index') }}" method="GET" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label small fw-bold">Buscar</label>
                    <input type="text" name="busca" class="form-control" placeholder="Nº ou Cliente..." value="{{ request('busca') }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-bold">Status</label>
                    <select name="status" class="form-select">
                        <option value="">Todos</option>
                        @foreach(['orcamento' => 'Orçamento', 'pendente' => 'Pendente', 'aprovado' => 'Aprovado', 'faturado' => 'Faturado', 'cancelado' => 'Cancelado'] as $val => $label)
                            <option value="{{ $val }}" {{ request('status') == $val ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-bold">Início</label>
                    <input type="date" name="data_inicio" class="form-control" value="{{ request('data_inicio') }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-bold">Fim</label>
                    <input type="date" name="data_fim" class="form-control" value="{{ request('data_fim') }}">
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-secondary w-100">
                        <i class="bi bi-search me-1"></i> Filtrar
                    </button>
                </div>
            </form>
        </div>
    </div>

    <x-ui.card titulo="Lista de Pedidos">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Nº Pedido</th>
                        <th>Cliente</th>
                        <th>Data Emissão</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th class="text-end">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pedidos as $pedido)
                        <tr>
                            <td class="fw-bold">#{{ $pedido->numero }}</td>
                            <td>{{ $pedido->cliente->nome }}</td>
                            <td>{{ $pedido->data_emissao->format('d/m/Y') }}</td>
                            <td class="fw-bold text-primary">R$ {{ number_format($pedido->valor_total, 2, ',', '.') }}</td>
                            <td>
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
                                <span class="badge bg-{{ $bg }}">{{ ucfirst($pedido->status) }}</span>
                            </td>
                            <td class="text-end">
                                <div class="btn-group">
                                    <a href="{{ route('pedidos.show', $pedido) }}" class="btn btn-sm btn-outline-info" title="Ver Detalhes">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    @if($pedido->canEdit())
                                        <a href="{{ route('pedidos.edit', $pedido) }}" class="btn btn-sm btn-outline-primary" title="Editar">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                    @endif
                                    @if(!$pedido->isCancelado())
                                        <form action="{{ route('pedidos.destroy', $pedido) }}" method="POST" class="d-inline" onsubmit="return confirm('Deseja cancelar este pedido?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Cancelar">
                                                <i class="bi bi-x-circle"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-4">
            {{ $pedidos->appends(request()->query())->links() }}
        </div>
    </x-ui.card>
</x-layouts.app>
