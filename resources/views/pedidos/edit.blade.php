<x-layouts.app>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="h4 font-weight-bold text-dark mb-0">
                {{ __('Editar Pedido') }} #{{ $pedido->numero }}
            </h2>
            <a href="{{ route('pedidos.show', $pedido) }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> Voltar
            </a>
        </div>
    </x-slot>

    <div class="row justify-content-center">
        <div class="col-md-11">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white py-3">
                    <ul class="nav nav-pills nav-justified" id="orderWizardTab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active fw-bold" id="step1-tab" data-bs-toggle="pill" data-bs-target="#step1" type="button" role="tab" aria-selected="true">
                                1. Cliente e Dados
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link fw-bold" id="step2-tab" data-bs-toggle="pill" data-bs-target="#step2" type="button" role="tab" aria-selected="false">
                                2. Itens do Pedido
                            </button>
                        </li>
                    </ul>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('pedidos.update', $pedido) }}" method="POST" id="formPedido">
                        @csrf
                        @method('PATCH')
                        <div class="tab-content" id="orderWizardTabContent">
                            <!-- Step 1 -->
                            <div class="tab-pane fade show active" id="step1" role="tabpanel">
                                <div class="row">
                                    <div class="col-md-7 mb-3">
                                        <label for="cliente_id" class="form-label fw-bold">Cliente <span class="text-danger">*</span></label>
                                        <select name="cliente_id" id="cliente_id" class="form-select" required>
                                            @foreach($clientes as $cliente)
                                                <option value="{{ $cliente->id }}" {{ $pedido->cliente_id == $cliente->id ? 'selected' : '' }}>
                                                    {{ $cliente->nome }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-5 mb-3">
                                        <label for="data_entrega" class="form-label fw-bold">Previsão de Entrega</label>
                                        <input type="date" name="data_entrega" id="data_entrega" class="form-control" value="{{ $pedido->data_entrega ? $pedido->data_entrega->format('Y-m-d') : '' }}">
                                    </div>
                                    <div class="col-md-12 mb-3">
                                        <label for="observacoes" class="form-label fw-bold">Observações Internas</label>
                                        <textarea name="observacoes" id="observacoes" rows="3" class="form-control">{{ $pedido->observacoes }}</textarea>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-end mt-4">
                                    <button type="button" class="btn btn-primary px-4" onclick="document.getElementById('step2-tab').click()">
                                        Próximo: Itens <i class="bi bi-arrow-right ms-1"></i>
                                    </button>
                                </div>
                            </div>

                            <!-- Step 2 -->
                            <div class="tab-pane fade" id="step2" role="tabpanel">
                                <div class="alert alert-light border mb-4">
                                    <div class="row g-3 align-items-end">
                                        <div class="col-md-5">
                                            <select id="select_produto" class="form-select">
                                                <option value="">Adicionar novo produto...</option>
                                                @foreach($produtos as $prod)
                                                    <option value="{{ $prod->id }}" data-preco="{{ $prod->preco_venda }}">
                                                        {{ $prod->nome }} - R$ {{ number_format($prod->preco_venda, 2, ',', '.') }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-3">
                                            <button type="button" class="btn btn-dark w-100" onclick="addItem()">
                                                <i class="bi bi-plus-circle me-1"></i> Adicionar
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <table class="table table-bordered" id="tabelaItens">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Produto</th>
                                            <th width="120">Quantidade</th>
                                            <th width="150">V. Unitário</th>
                                            <th width="120">Desconto</th>
                                            <th width="150">V. Total</th>
                                            <th width="50"></th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                    <tfoot>
                                        <tr class="fw-bold fs-5">
                                            <td colspan="4" class="text-end">TOTAL:</td>
                                            <td class="text-center text-primary" id="totalPedido">R$ 0,00</td>
                                            <td></td>
                                        </tr>
                                    </tfoot>
                                </table>

                                <div class="d-flex justify-content-end mt-4">
                                    <button type="submit" class="btn btn-primary btn-lg px-5">
                                        <i class="bi bi-save me-1"></i> ATUALIZAR PEDIDO
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        let itens = @json($pedido->itens->map(fn($i) => [
            'id' => $i->id,
            'produto_id' => $i->produto_id,
            'nome' => $i->produto->nome,
            'quantidade' => (float)$i->quantidade,
            'preco_unitario' => (float)$i->preco_unitario,
            'desconto' => (float)$i->desconto,
            'valor_total' => (float)$i->valor_total
        ]));

        function renderTable() {
            const tbody = document.querySelector('#tabelaItens tbody');
            tbody.innerHTML = '';
            let totalGeral = 0;

            itens.forEach((item, index) => {
                totalGeral += item.valor_total;
                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td>
                        <input type="hidden" name="itens[${index}][produto_id]" value="${item.produto_id}">
                        <div class="fw-bold">${item.nome}</div>
                    </td>
                    <td><input type="number" step="0.0001" name="itens[${index}][quantidade]" class="form-control form-control-sm" value="${item.quantidade}" onchange="updateItemTotal(${item.id}, 'quantidade', this.value)"></td>
                    <td><input type="number" step="0.01" name="itens[${index}][preco_unitario]" class="form-control form-control-sm" value="${item.preco_unitario}" onchange="updateItemTotal(${item.id}, 'preco_unitario', this.value)"></td>
                    <td><input type="number" step="0.01" name="itens[${index}][desconto]" class="form-control form-control-sm" value="${item.desconto}" onchange="updateItemTotal(${item.id}, 'desconto', this.value)"></td>
                    <td class="text-end fw-bold">R$ ${item.valor_total.toLocaleString('pt-BR', {minimumFractionDigits: 2})}</td>
                    <td class="text-center">
                        <button type="button" class="btn btn-sm btn-link text-danger" onclick="removeItem(${item.id})"><i class="bi bi-trash"></i></button>
                    </td>
                `;
                tbody.appendChild(tr);
            });
            document.getElementById('totalPedido').textContent = 'R$ ' + totalGeral.toLocaleString('pt-BR', {minimumFractionDigits: 2});
        }

        function addItem() {
            const select = document.getElementById('select_produto');
            if (!select.value) return;
            const option = select.options[select.selectedIndex];
            const item = {
                id: Date.now(),
                produto_id: select.value,
                nome: option.text.split(' - R$')[0],
                quantidade: 1,
                preco_unitario: parseFloat(option.dataset.preco),
                desconto: 0,
                valor_total: parseFloat(option.dataset.preco)
            };
            itens.push(item);
            renderTable();
            select.value = '';
        }

        function removeItem(id) {
            itens = itens.filter(i => i.id !== id);
            renderTable();
        }

        function updateItemTotal(id, field, value) {
            const item = itens.find(i => i.id === id);
            item[field] = parseFloat(value) || 0;
            item.valor_total = (item.quantidade * item.preco_unitario) - (item.desconto || 0);
            renderTable();
        }

        document.addEventListener('DOMContentLoaded', renderTable);
    </script>
</x-layouts.app>
