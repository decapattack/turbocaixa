<x-layouts.app>
    <x-slot name="header">
        <h2 class="h4 font-weight-bold text-dark mb-0">
            {{ __('Central de Relatórios') }}
        </h2>
    </x-slot>

    <div class="row g-4">
        <div class="col-md-4">
            <a href="{{ route('relatorios.vendas') }}" class="text-decoration-none">
                <div class="card h-100 shadow-sm border-0 hover-lift">
                    <div class="card-body text-center p-4">
                        <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-inline-flex p-3 mb-3">
                            <i class="bi bi-cart-check fs-2"></i>
                        </div>
                        <h5 class="fw-bold text-dark">Vendas por Período</h5>
                        <p class="text-muted small">Resumo e detalhamento de vendas aprovadas por data, cliente ou vendedor.</p>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-4">
            <a href="{{ route('relatorios.produtos_mais_vendidos') }}" class="text-decoration-none">
                <div class="card h-100 shadow-sm border-0 hover-lift">
                    <div class="card-body text-center p-4">
                        <div class="bg-success bg-opacity-10 text-success rounded-circle d-inline-flex p-3 mb-3">
                            <i class="bi bi-box-seam fs-2"></i>
                        </div>
                        <h5 class="fw-bold text-dark">Produtos Mais Vendidos</h5>
                        <p class="text-muted small">Ranking de performance de itens por volume de venda e faturamento.</p>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-4">
            <a href="{{ route('relatorios.clientes_mais_compras') }}" class="text-decoration-none">
                <div class="card h-100 shadow-sm border-0 hover-lift">
                    <div class="card-body text-center p-4">
                        <div class="bg-info bg-opacity-10 text-info rounded-circle d-inline-flex p-3 mb-3">
                            <i class="bi bi-people fs-2"></i>
                        </div>
                        <h5 class="fw-bold text-dark">Clientes (Ranking)</h5>
                        <p class="text-muted small">Identifique os clientes que mais geram receita para o negócio.</p>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-4">
            <a href="{{ route('relatorios.estoque') }}" class="text-decoration-none">
                <div class="card h-100 shadow-sm border-0 hover-lift">
                    <div class="card-body text-center p-4">
                        <div class="bg-warning bg-opacity-10 text-warning rounded-circle d-inline-flex p-3 mb-3">
                            <i class="bi bi-bar-chart-steps fs-2"></i>
                        </div>
                        <h5 class="fw-bold text-dark">Posição de Estoque</h5>
                        <p class="text-muted small">Status atual de quantidades, estoque mínimo e categorias.</p>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-4">
            <a href="{{ route('relatorios.movimentacao_estoque') }}" class="text-decoration-none">
                <div class="card h-100 shadow-sm border-0 hover-lift">
                    <div class="card-body text-center p-4">
                        <div class="bg-danger bg-opacity-10 text-danger rounded-circle d-inline-flex p-3 mb-3">
                            <i class="bi bi-arrow-left-right fs-2"></i>
                        </div>
                        <h5 class="fw-bold text-dark">Movimentações</h5>
                        <p class="text-muted small">Histórico completo de entradas, saídas e ajustes manuais.</p>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-4">
            <a href="{{ route('relatorios.pedidos_por_status') }}" class="text-decoration-none">
                <div class="card h-100 shadow-sm border-0 hover-lift">
                    <div class="card-body text-center p-4">
                        <div class="bg-secondary bg-opacity-10 text-secondary rounded-circle d-inline-flex p-3 mb-3">
                            <i class="bi bi-file-earmark-text fs-2"></i>
                        </div>
                        <h5 class="fw-bold text-dark">Pedidos por Status</h5>
                        <p class="text-muted small">Monitore o fluxo de orçamentos, faturados e cancelados.</p>
                    </div>
                </div>
            </a>
        </div>
    </div>

    <style>
        .hover-lift { transition: transform 0.2s ease, box-shadow 0.2s ease; }
        .hover-lift:hover { transform: translateY(-5px); box-shadow: 0 .5rem 1rem rgba(0,0,0,.15)!important; }
    </style>
</x-layouts.app>
