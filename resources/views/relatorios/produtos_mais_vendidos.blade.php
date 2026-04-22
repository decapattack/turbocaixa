<x-layouts.app>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="h4 font-weight-bold text-dark mb-0">
                {{ __('Relatório: Produtos Mais Vendidos') }}
            </h2>
            <a href="{{ route('relatorios.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> Voltar
            </a>
        </div>
    </x-slot>

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">
            <form action="{{ route('relatorios.produtos_mais_vendidos') }}" method="GET" class="row g-3">
                <div class="col-md-5">
                    <label class="form-label small fw-bold">Período Início</label>
                    <input type="date" name="data_inicio" class="form-control" value="{{ request('data_inicio') }}">
                </div>
                <div class="col-md-5">
                    <label class="form-label small fw-bold">Período Fim</label>
                    <input type="date" name="data_fim" class="form-control" value="{{ request('data_fim') }}">
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-search me-1"></i> Filtrar
                    </button>
                </div>
            </form>
        </div>
    </div>

    @if(isset($dados) && $dados->count() > 0)
        <div class="row mb-4">
            <div class="col-md-12">
                <x-ui.card titulo="Análise de Performance (Top 10)">
                    <div style="height: 300px;">
                        <canvas id="chartProdutos"></canvas>
                    </div>
                </x-ui.card>
            </div>
        </div>

        <x-ui.card titulo="Detalhamento do Ranking">
            <x-slot name="rodape">
                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ request()->fullUrlWithQuery(['export' => 'pdf']) }}" class="btn btn-danger">
                        <i class="bi bi-file-pdf me-1"></i> PDF
                    </a>
                </div>
            </x-slot>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th width="50">#</th>
                            <th>Produto</th>
                            <th class="text-center">Qtd. Vendida</th>
                            <th class="text-end">Faturamento Total</th>
                            <th class="text-center">Ticket Médio</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($dados as $index => $d)
                            <tr>
                                <td class="fw-bold">#{{ $index + 1 }}</td>
                                <td>{{ $d->produto->nome }}</td>
                                <td class="text-center fw-bold">{{ number_format($d->total_qtd, 2, ',', '.') }}</td>
                                <td class="text-end text-success fw-bold">R$ {{ number_format($d->total_valor, 2, ',', '.') }}</td>
                                <td class="text-center text-muted">R$ {{ number_format($d->total_valor / $d->total_qtd, 2, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </x-ui.card>

        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const ctx = document.getElementById('chartProdutos').getContext('2d');
                new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: @json($dados->map(fn($d) => $d->produto->nome)),
                        datasets: [{
                            label: 'Quantidade Vendida',
                            data: @json($dados->map(fn($d) => $d->total_qtd)),
                            backgroundColor: 'rgba(13, 110, 253, 0.5)',
                            borderColor: 'rgb(13, 110, 253)',
                            borderWidth: 1
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { legend: { display: false } },
                        scales: { y: { beginAtZero: true } }
                    }
                });
            });
        </script>
    @else
        <div class="alert alert-info">Sem dados para o período selecionado.</div>
    @endif
</x-layouts.app>
