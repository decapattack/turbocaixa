<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: sans-serif; font-size: 11px; color: #333; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #eee; padding-bottom: 10px; }
        .title { font-size: 16px; font-weight: bold; }
        table { width: 100%; border-collapse: collapse; }
        th { background-color: #f8f9fa; border: 1px solid #dee2e6; padding: 5px; text-align: left; }
        td { border: 1px solid #dee2e6; padding: 5px; }
        .text-end { text-align: right; }
        .text-center { text-align: center; }
        .total-row { font-weight: bold; background-color: #eee; }
        .badge-danger { color: #dc3545; font-weight: bold; }
    </style>
</head>
<body>
    <div class="header">
        <div class="title">TurboCaixa ERP - Posição de Estoque</div>
        <div>Gerado em: {{ date('d/m/Y H:i') }}</div>
    </div>

    <table>
        <thead>
            <tr>
                <th>SKU</th>
                <th>Produto</th>
                <th>Categoria</th>
                <th class="text-center">Mín.</th>
                <th class="text-center">Atual</th>
                <th class="text-end">V. Venda</th>
                <th class="text-end">Total (Venda)</th>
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
                        @if($d->estoqueBaixo()) <span class="badge-danger">(BAIXO)</span> @endif
                    </td>
                    <td>{{ $d->categoria->nome ?? 'S/ Cat' }}</td>
                    <td class="text-center">{{ number_format($d->estoque_minimo, 2, ',', '.') }}</td>
                    <td class="text-center {{ $d->estoqueBaixo() ? 'badge-danger' : '' }}">
                        {{ number_format($d->estoque_atual, 2, ',', '.') }}
                    </td>
                    <td class="text-end">R$ {{ number_format($d->preco_venda, 2, ',', '.') }}</td>
                    <td class="text-end">R$ {{ number_format($subtotal, 2, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr class="total-row">
                <td colspan="6" class="text-end">VALOR TOTAL ESTIMADO EM ESTOQUE:</td>
                <td class="text-end">R$ {{ number_format($totalFinanceiro, 2, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>
</body>
</html>
