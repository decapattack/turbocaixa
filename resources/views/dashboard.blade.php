<x-layouts.app>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="h4 font-weight-bold text-dark mb-0">
                {{ __('Dashboard') }}
            </h2>
            <div class="text-muted small">
                Atualizado em: {{ now()->format('d/m/Y H:i') }} (Cache: 5min)
            </div>
        </div>
    </x-slot>

    <!-- KPI Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card shadow-sm border-0 bg-primary text-white h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="text-uppercase mb-1" style="font-size: 0.75rem; opacity: 0.8;">Vendas Hoje</h6>
                            <h3 class="mb-0 fw-bold">R$ {{ number_format($vendas_hoje, 2, ',', '.') }}</h3>
                        </div>
                        <i class="bi bi-currency-dollar fs-1 opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-0 bg-success text-white h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="text-uppercase mb-1" style="font-size: 0.75rem; opacity: 0.8;">Vendas no Mês</h6>
                            <h3 class="mb-0 fw-bold">R$ {{ number_format($vendas_mes, 2, ',', '.') }}</h3>
                        </div>
                        <i class="bi bi-cart-check fs-1 opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-0 bg-info text-white h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="text-uppercase mb-1" style="font-size: 0.75rem; opacity: 0.8;">Clientes Ativos</h6>
                            <h3 class="mb-0 fw-bold">{{ $clientes_ativos }}</h3>
                        </div>
                        <i class="bi bi-people fs-1 opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-0 {{ $estoque_baixo->count() > 0 ? 'bg-danger' : 'bg-secondary' }} text-white h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="text-uppercase mb-1" style="font-size: 0.75rem; opacity: 0.8;">Estoque Baixo</h6>
                            <h3 class="mb-0 fw-bold">{{ $estoque_baixo->count() }}</h3>
                        </div>
                        <i class="bi bi-exclamation-triangle fs-1 opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Gráfico -->
        <div class="col-lg-8 mb-4">
            <x-ui.card titulo="Desempenho de Vendas (Últimos 30 dias)">
                <canvas id="vendasChart" height="300"></canvas>
            </x-ui.card>
        </div>

        <!-- Alertas de Estoque -->
        <div class="col-lg-4 mb-4">
            <x-ui.card titulo="Alertas de Estoque">
                @if($estoque_baixo->count() > 0)
                    <div class="list-group list-group-flush">
                        @foreach($estoque_baixo as $produto)
                            <div class="list-group-item px-0 d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="fw-bold">{{ $produto->nome }}</div>
                                    <small class="text-muted">Mínimo: {{ $produto->estoque_minimo }}</small>
                                </div>
                                <span class="badge bg-danger rounded-pill">{{ $produto->estoque }}</span>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="bi bi-check-circle text-success fs-1 mb-2 d-block"></i>
                        <p class="text-muted mb-0">Tudo em dia com o estoque!</p>
                    </div>
                @endif
            </x-ui.card>
        </div>
    </div>

    <!-- Tabela de Pedidos -->
    <div class="row">
        <div class="col-12">
            <x-ui.card titulo="Últimos Pedidos Realizados">
                <x-ui.tabela id="tabelaPedidos">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Data</th>
                            <th>Valor Total</th>
                            <th>Status</th>
                            <th class="text-end">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($ultimos_pedidos as $pedido)
                            <tr>
                                <td>#{{ $pedido->id }}</td>
                                <td>{{ $pedido->created_at->format('d/m/Y H:i') }}</td>
                                <td>R$ {{ number_format($pedido->valor_total, 2, ',', '.') }}</td>
                                <td>
                                    <span class="badge bg-{{ $pedido->status == 'concluido' ? 'success' : ($pedido->status == 'cancelado' ? 'danger' : 'warning') }}">
                                        {{ ucfirst($pedido->status) }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <button class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></button>
                                </td>
                            </tr>
                        @endforeach
                        @if($ultimos_pedidos->isEmpty())
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">Nenhum pedido encontrado.</td>
                            </tr>
                        @endif
                    </tbody>
                </x-ui.tabela>
            </x-ui.card>
        </div>
    </div>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('vendasChart').getContext('2d');
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: @json($grafico_vendas['labels']),
                    datasets: [{
                        label: 'Vendas (R$)',
                        data: @json($grafico_vendas['valores']),
                        borderColor: '#0d6efd',
                        backgroundColor: 'rgba(13, 110, 253, 0.1)',
                        fill: true,
                        tension: 0.3
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function(value) {
                                    return 'R$ ' + value.toLocaleString('pt-BR');
                                }
                            }
                        }
                    }
                }
            });
        });
    </script>
    @endpush
</x-layouts.app>
