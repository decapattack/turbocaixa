<x-layouts.app>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="h4 font-weight-bold text-dark mb-0">
                {{ __('Detalhes do Cliente') }}
            </h2>
            <div>
                <a href="{{ route('clientes.index') }}" class="btn btn-outline-secondary me-2">
                    <i class="bi bi-arrow-left me-1"></i> Voltar
                </a>
                <a href="{{ route('clientes.edit', $cliente) }}" class="btn btn-primary">
                    <i class="bi bi-pencil me-1"></i> Editar
                </a>
            </div>
        </div>
    </x-slot>

    <div class="row">
        <div class="col-md-4">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-body text-center p-4">
                    <div class="bg-light rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 100px; height: 100px;">
                        <i class="bi bi-person text-secondary fs-1"></i>
                    </div>
                    <h5 class="fw-bold mb-1">{{ $cliente->nome }}</h5>
                    <p class="text-muted mb-3">{{ $cliente->documento_formatado }}</p>
                    <span class="badge bg-{{ $cliente->ativo ? 'success' : 'danger' }} fs-6 px-3">
                        {{ $cliente->ativo ? 'Ativo' : 'Inativo' }}
                    </span>
                </div>
                <div class="list-group list-group-flush border-top">
                    <div class="list-group-item d-flex justify-content-between align-items-center py-3">
                        <span class="text-muted">Tipo</span>
                        <span class="fw-bold">{{ $cliente->tipo == 'PF' ? 'Pessoa Física' : 'Pessoa Jurídica' }}</span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between align-items-center py-3">
                        <span class="text-muted">Data Cadastro</span>
                        <span>{{ $cliente->created_at->format('d/m/Y') }}</span>
                    </div>
                </div>
            </div>

            <x-ui.card titulo="Contato">
                <div class="mb-3">
                    <label class="text-muted small text-uppercase fw-bold d-block">E-mail</label>
                    <span class="fs-6">{{ $cliente->email ?? 'Não informado' }}</span>
                </div>
                <div class="mb-3">
                    <label class="text-muted small text-uppercase fw-bold d-block">Telefone</label>
                    <span class="fs-6">{{ $cliente->telefone ?? 'Não informado' }}</span>
                </div>
                <div>
                    <label class="text-muted small text-uppercase fw-bold d-block">Celular</label>
                    <span class="fs-6">{{ $cliente->celular ?? 'Não informado' }}</span>
                </div>
            </x-ui.card>
        </div>

        <div class="col-md-8">
            <x-ui.card titulo="Informações de Endereço">
                <div class="row">
                    <div class="col-md-8">
                        <label class="text-muted small text-uppercase fw-bold d-block">Logradouro</label>
                        <p class="fs-6">{{ $cliente->logradouro }}, {{ $cliente->numero }}</p>
                    </div>
                    <div class="col-md-4">
                        <label class="text-muted small text-uppercase fw-bold d-block">CEP</label>
                        <p class="fs-6">{{ $cliente->cep }}</p>
                    </div>
                    <div class="col-md-4">
                        <label class="text-muted small text-uppercase fw-bold d-block">Bairro</label>
                        <p class="fs-6">{{ $cliente->bairro }}</p>
                    </div>
                    <div class="col-md-4">
                        <label class="text-muted small text-uppercase fw-bold d-block">Cidade</label>
                        <p class="fs-6">{{ $cliente->cidade }}</p>
                    </div>
                    <div class="col-md-4">
                        <label class="text-muted small text-uppercase fw-bold d-block">Estado</label>
                        <p class="fs-6">{{ $cliente->estado }}</p>
                    </div>
                    <div class="col-md-12">
                        <label class="text-muted small text-uppercase fw-bold d-block">Complemento</label>
                        <p class="fs-6 mb-0">{{ $cliente->complemento ?? 'Sem complemento' }}</p>
                    </div>
                </div>
            </x-ui.card>

            <x-ui.card titulo="Histórico de Alterações (Auditoria)">
                <div class="table-responsive">
                    <table class="table table-sm table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Data/Hora</th>
                                <th>Usuário</th>
                                <th>Evento</th>
                                <th>IP</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($cliente->audits()->latest()->get() as $audit)
                                <tr>
                                    <td>{{ $audit->created_at->format('d/m/Y H:i') }}</td>
                                    <td>{{ $audit->user->name ?? 'Sistema' }}</td>
                                    <td>
                                        <span class="badge bg-{{ $audit->event == 'created' ? 'success' : ($audit->event == 'updated' ? 'primary' : 'danger') }}">
                                            {{ ucfirst($audit->event) }}
                                        </span>
                                    </td>
                                    <td>{{ $audit->ip_address }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-muted">Nenhum registro de auditoria encontrado.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </x-ui.card>
        </div>
    </div>
</x-layouts.app>
