<x-layouts.app>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="h4 font-weight-bold text-dark mb-0">
                {{ __('Novo Pedido de Venda') }}
            </h2>
            <a href="{{ route('pedidos.index') }}" class="btn btn-outline-secondary">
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
                        <li class="nav-item" role="presentation">
                            <button class="nav-link fw-bold" id="step3-tab" data-bs-toggle="pill" data-bs-target="#step3" type="button" role="tab" aria-selected="false">
                                3. Revisão
                            </button>
                        </li>
                    </ul>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('pedidos.store') }}" method="POST" id="formPedido">
                        @csrf
                        <div class="tab-content" id="orderWizardTabContent">
                            <!-- Step 1: Dados do Pedido -->
                            <div class="tab-pane fade show active" id="step1" role="tabpanel" aria-labelledby="step1-tab">
                                <div class="row">
                                    <div class="col-md-7 mb-3">
                                        <label for="cliente_id" class="form-label fw-bold">Cliente <span class="text-danger">*</span></label>
                                        <select name="cliente_id" id="cliente_id" class="form-select @error('cliente_id') is-invalid @enderror" required>
                                            <option value="">Selecione um cliente...</option>
                                            @foreach($clientes as $cliente)
                                                <option value="{{ $cliente->id }}" {{ old('cliente_id') == $cliente->id ? 'selected' : '' }}>
                                                    {{ $cliente->nome }} ({{ $cliente->documento_formatado }})
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('cliente_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                    <div class="col-md-5 mb-3">
                                        <label for="data_entrega" class="form-label fw-bold">Previsão de Entrega</label>
                                        <input type="date" name="data_entrega" id="data_entrega" class="form-control" value="{{ old('data_entrega') }}">
                                    </div>
                                    <div class="col-md-12 mb-3">
                                        <label for="observacoes" class="form-label fw-bold">Observações Internas</label>
                                        <textarea name="observacoes" id="observacoes" rows="3" class="form-control">{{ old('observacoes') }}</textarea>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-end mt-4">
                                    <button type="button" class="btn btn-primary px-4" onclick="document.getElementById('step2-tab').click()">
                                        Próximo: Adicionar Itens <i class="bi bi-arrow-right ms-1"></i>
                                    </button>
                                </div>
                            </div>

                            <!-- Step 2: Itens do Pedido -->
                            <div class="tab-pane fade" id="step2" role="tabpanel" aria-labelledby="step2-tab">
                                <div class="alert alert-light border mb-4">
                                    <div class="row g-3 align-items-end">
                                        <div class="col-md-5">
                                            <label class="form-label small fw-bold">Produto</label>
                                            <select id="select_produto" class="form-select">
                                                <option value="">Selecione um produto...</option>
                                                @foreach($produtos as $prod)
                                                    <option value="{{ $prod->id }}" data-preco="{{ $prod->preco_venda }}" data-unidade="{{ $prod->unidade }}">
                                                        {{ $prod->nome }} (SKU: {{ $prod->sku }}) - R$ {{ number_format($prod->preco_venda, 2, ',', '.') }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-2">
                                            <label class="form-label small fw-bold">Qtd</label>
                                            <input type="number" id="input_quantidade" class="form-control" value="1" min="0.0001" step="0.0001">
                                        </div>
                                        <div class="col-md-2">
                                            <label class="form-label small fw-bold">Preço Unit.</label>
                                            <input type="number" id="input_preco" class="form-control" step="0.01">
                                        </div>
                                        <div class="col-md-3">
                                            <button type="button" class="btn btn-dark w-100" onclick="addItem()">
                                                <i class="bi bi-plus-circle me-1"></i> Adicionar Item
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <div class="table-responsive">
                                    <table class="table table-bordered align-middle" id="tabelaItens">
                                        <thead class="table-light text-center">
                                            <tr>
                                                <th>Produto</th>
                                                <th width="120">Quantidade</th>
                                                <th width="150">V. Unitário</th>
                                                <th width="120">Desconto</th>
                                                <th width="150">V. Total</th>
                                                <th width="50"></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <!-- Preenchido via JS -->
                                        </tbody>
                                        <tfoot>
                                            <tr class="bg-light fw-bold fs-5">
                                                <td colspan="4" class="text-end">VALOR TOTAL DO PEDIDO:</td>
                                                <td class="text-center text-primary" id="totalPedido">R$ 0,00</td>
                                                <td></td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>

                                <div class="d-flex justify-content-between mt-4">
                                    <button type="button" class="btn btn-outline-secondary px-4" onclick="document.getElementById('step1-tab').click()">
                                        <i class="bi bi-arrow-left me-1"></i> Voltar
                                    </button>
                                    <button type="button" class="btn btn-primary px-4" onclick="document.getElementById('step3-tab').click(); renderRevision();">
                                        Próximo: Revisão <i class="bi bi-arrow-right ms-1"></i>
                                    </button>
                                </div>
                            </div>

                            <!-- Step 3: Revisão -->
                            <div class="tab-pane fade" id="step3" role="tabpanel" aria-labelledby="step3-tab">
                                <div id="revisionArea">
                                    <!-- Preenchido via JS -->
                                </div>
                                
                                <div class="d-flex justify-content-between mt-4">
                                    <button type="button" class="btn btn-outline-secondary px-4" onclick="document.getElementById('step2-tab').click()">
                                        <i class="bi bi-arrow-left me-1"></i> Voltar para Itens
                                    </button>
                                    <button type="submit" class="btn btn-success btn-lg px-5">
                                        <i class="bi bi-check2-circle me-1"></i> FINALIZAR E SALVAR PEDIDO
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
        let itens = [];
        const selectProd = document.getElementById('select_produto');
        const inputQtd = document.getElementById('input_quantidade');
        const inputPreco = document.getElementById('input_preco');

        selectProd.addEventListener('change', function() {
            const option = this.options[this.selectedIndex];
            if (option.value) {
                inputPreco.value = option.dataset.preco;
            }
        });

        function addItem() {
            if (!selectProd.value) return alert('Selecione um produto');
            if (!inputQtd.value || inputQtd.value <= 0) return alert('Informe a quantidade');

            const option = selectProd.options[selectProd.selectedIndex];
            const item = {
                id: Date.now(),
                produto_id: selectProd.value,
                nome: option.text.split(' (SKU:')[0],
                quantidade: parseFloat(inputQtd.value),
                preco_unitario: parseFloat(inputPreco.value),
                desconto: 0,
                valor_total: parseFloat(inputQtd.value) * parseFloat(inputPreco.value)
            };

            itens.push(item);
            renderTable();
            
            // Reset fields
            selectProd.value = '';
            inputQtd.value = '1';
            inputPreco.value = '';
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
                    <td><input type="number" step="0.0001" name="itens[${index}][quantidade]" class="form-control form-control-sm text-center" value="${item.quantidade}" onchange="updateItemTotal(${item.id}, 'quantidade', this.value)"></td>
                    <td><input type="number" step="0.01" name="itens[${index}][preco_unitario]" class="form-control form-control-sm text-end" value="${item.preco_unitario}" onchange="updateItemTotal(${item.id}, 'preco_unitario', this.value)"></td>
                    <td><input type="number" step="0.01" name="itens[${index}][desconto]" class="form-control form-control-sm text-end" value="${item.desconto}" onchange="updateItemTotal(${item.id}, 'desconto', this.value)"></td>
                    <td class="text-end fw-bold">R$ ${item.valor_total.toLocaleString('pt-BR', {minimumFractionDigits: 2})}</td>
                    <td class="text-center">
                        <button type="button" class="btn btn-sm btn-link text-danger" onclick="removeItem(${item.id})"><i class="bi bi-trash"></i></button>
                    </td>
                `;
                tbody.appendChild(tr);
            });

            document.getElementById('totalPedido').textContent = 'R$ ' + totalGeral.toLocaleString('pt-BR', {minimumFractionDigits: 2});
        }

        function renderRevision() {
            const cliente = document.getElementById('cliente_id').options[document.getElementById('cliente_id').selectedIndex].text;
            const entrega = document.getElementById('data_entrega').value || 'Não informada';
            const total = document.getElementById('totalPedido').textContent;

            document.getElementById('revisionArea').innerHTML = `
                <div class="row">
                    <div class="col-md-6">
                        <h5 class="fw-bold text-muted border-bottom pb-2">Informações Gerais</h5>
                        <p class="mb-1"><strong>Cliente:</strong> ${cliente}</p>
                        <p class="mb-1"><strong>Previsão de Entrega:</strong> ${entrega}</p>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <h5 class="fw-bold text-muted border-bottom pb-2">Resumo Financeiro</h5>
                        <p class="mb-1">Total de Itens: ${itens.length}</p>
                        <h2 class="fw-bold text-primary mt-2">${total}</h2>
                    </div>
                </div>
                <div class="alert alert-info mt-3 small">
                    <i class="bi bi-info-circle me-1"></i> Ao clicar em finalizar, o pedido será salvo com status <strong>Orçamento</strong>. Você poderá faturá-lo posteriormente.
                </div>
            `;
        }
    </script>
</x-layouts.app>
