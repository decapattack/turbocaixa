<x-layouts.app>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="h4 font-weight-bold text-dark mb-0">
                {{ __('Relatório de Posição de Estoque') }}
            </h2>
            <a href="{{ route('relatorios.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> Voltar
            </a>
        </div>
    </x-slot>

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">
            <form action="{{ route('relatorios.estoque') }}" method="GET" class="row g-3">
                <div class="col-md-4">
                    <label class="form-label small fw-bold">Categoria</label>
                    <select name="categoria_id" class="form-select">
                        <option value="">Todas</option>
                        @foreach($categorias as $c)
                            <option value="{{ $c->id }}" {{ request('categoria_id') == $c->id ? 'selected' : '' }}>{{ $c->nome }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-bold">Status do Estoque</label>
                    <select name="estoque_status" class="form-select">
                        <option value="">Todos</option>
                        <option value="baixo" {{ request('estoque_status') == 'baixo' ? 'selected' : '' }}>Estoque Baixo</option>
                        <option value="ok" {{ request('estoque_status') == 'ok' ? 'selected' : '' }}>Estoque Normal</option>
                    </select>
                </div>
                <div class="col-md-4 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-search me-1"></i> Filtrar
                    </button>
                </div>
            </form>
        </div>
    </div>

    @if(isset($dados))
        <x-ui.card titulo="Preview do Estoque Atual">
            <x-slot name="rodape">
                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ request()->fullUrlWithQuery(['export' => 'pdf']) }}" class="btn btn-danger">
                        <i class="bi bi-file-pdf me-1"></i> Exportar PDF
                    </a>
                    <a href="{{ request()->fullUrlWithQuery(['export' => 'excel']) }}" class="btn btn-success">
                        <i class="bi bi-file-excel me-1"></i> Exportar Excel
                    </a>
                </div>
            </x-slot>

            <div class="table-responsive">
                <table class="table table-sm table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>SKU</th>
                            <th>Produto</th>
                            <th>Categoria</th>
                            <th class="text-center">Mínimo</th>
                            <th class="text-center">Atual</th>
                            <th class="text-end">V. Venda</th>
                            <th class="text-end">Total Estocado (Venda)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $totalFinanceiro = 0; @endphp
                        @foreach($dados as $d)
                            @php 
                                $subtotal = $d->estoque_atual * $d->preco_venda;
                                $totalFinanceiro += $subtotal;
                            @endphp
                            <tr>
                                <td>{{ $d->sku }}</td>
                                <td>
                                    {{ $d->nome }}
                                    @if($d->estoqueBaixo())
                                        <span class="badge bg-danger ms-1">Baixo</span>
                                    @endif
                                </td>
                                <td>{{ $d->categoria->nome ?? 'S/ Cat' }}</td>
                                <td class="text-center">{{ number_format($d->estoque_minimo, 2, ',', '.') }}</td>
                                <td class="text-center fw-bold {{ $d->estoqueBaixo() ? 'text-danger' : '' }}">
                                    {{ number_format($d->estoque_atual, 2, ',', '.') }}
                                </td>
                                <td class="text-end">R$ {{ number_format($d->preco_venda, 2, ',', '.') }}</td>
                                <td class="text-end fw-bold">R$ {{ number_format($subtotal, 2, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="table-light fw-bold">
                        <tr>
                            <td colspan="6" class="text-end">VALOR TOTAL ESTIMADO EM ESTOQUE:</td>
                            <td class="text-end text-primary">R$ {{ number_format($totalFinanceiro, 2, ',', '.') }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </x-ui.card>
    @endif
</x-layouts.app>
