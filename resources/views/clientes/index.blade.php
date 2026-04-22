<x-layouts.app>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="h4 font-weight-bold text-dark mb-0">
                {{ __('Clientes') }}
            </h2>
            <div class="d-flex gap-2">
                <button type="button" class="btn btn-outline-success" data-bs-toggle="modal" data-bs-target="#modalImportar">
                    <i class="bi bi-file-earmark-arrow-up me-1"></i> Importar
                </button>
                <a href="{{ route('clientes.exportar') }}" class="btn btn-outline-primary">
                    <i class="bi bi-file-earmark-arrow-down me-1"></i> Exportar
                </a>
                <a href="{{ route('clientes.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-lg me-1"></i> Novo Cliente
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

    <x-ui.card titulo="Lista de Clientes">
        <!-- Filtros -->
        <form action="{{ route('clientes.index') }}" method="GET" class="mb-4">
            <div class="row g-3">
                <div class="col-md-4">
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="bi bi-search"></i></span>
                        <input type="text" name="busca" class="form-control" placeholder="Buscar por nome, CPF/CNPJ ou email..." value="{{ request('busca') }}">
                    </div>
                </div>
                <div class="col-md-2">
                    <select name="tipo" class="form-select">
                        <option value="">Todos os Tipos</option>
                        <option value="PF" {{ request('tipo') == 'PF' ? 'selected' : '' }}>Pessoa Física</option>
                        <option value="PJ" {{ request('tipo') == 'PJ' ? 'selected' : '' }}>Pessoa Jurídica</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="status" class="form-select">
                        <option value="">Todos os Status</option>
                        <option value="ativo" {{ request('status') == 'ativo' ? 'selected' : '' }}>Ativos</option>
                        <option value="inativo" {{ request('status') == 'inativo' ? 'selected' : '' }}>Inativos</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-secondary w-100">Filtrar</button>
                </div>
                <div class="col-md-2">
                    <a href="{{ route('clientes.index') }}" class="btn btn-outline-secondary w-100">Limpar</a>
                </div>
            </div>
        </form>

        <x-ui.tabela id="tabelaClientes">
            <thead>
                <tr>
                    <th>Nome/Razão Social</th>
                    <th>CPF/CNPJ</th>
                    <th>E-mail</th>
                    <th>Cidade/UF</th>
                    <th>Status</th>
                    <th class="text-end">Ações</th>
                </tr>
            </thead>
            <tbody>
                @foreach($clientes as $cliente)
                    <tr>
                        <td>
                            <div class="fw-bold">{{ $cliente->nome }}</div>
                            @if($cliente->nome_fantasia)
                                <small class="text-muted">{{ $cliente->nome_fantasia }}</small>
                            @endif
                        </td>
                        <td>{{ $cliente->documento_formatado }}</td>
                        <td>{{ $cliente->email }}</td>
                        <td>{{ $cliente->cidade }}/{{ $cliente->estado }}</td>
                        <td>
                            <span class="badge bg-{{ $cliente->ativo ? 'success' : 'danger' }}">
                                {{ $cliente->ativo ? 'Ativo' : 'Inativo' }}
                            </span>
                        </td>
                        <td class="text-end">
                            <div class="btn-group">
                                <a href="{{ route('clientes.show', $cliente) }}" class="btn btn-sm btn-outline-info" title="Ver Detalhes">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('clientes.edit', $cliente) }}" class="btn btn-sm btn-outline-primary" title="Editar">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('clientes.destroy', $cliente) }}" method="POST" class="d-inline" onsubmit="return confirm('Tem certeza que deseja excluir este cliente?')">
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
        </x-ui.tabela>

        <div class="mt-4">
            {{ $clientes->appends(request()->query())->links() }}
        </div>
    </x-ui.card>

    <!-- Modal Importar -->
    <div class="modal fade" id="modalImportar" tabindex="-1" aria-labelledby="modalImportarLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ route('clientes.importar') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalImportarLabel">Importar Clientes</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="alert alert-info small">
                            <i class="bi bi-info-circle me-1"></i> O arquivo deve estar no formato Excel (.xlsx ou .xls) e seguir o padrão de colunas: 
                            <code>tipo, documento, nome, email, telefone, celular, cep, logradouro, numero, bairro, cidade, estado</code>.
                        </div>
                        <div class="mb-3">
                            <label for="arquivo" class="form-label">Selecione o arquivo</label>
                            <input type="file" name="arquivo" id="arquivo" class="form-control" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-success">Iniciar Importação</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-layouts.app>
