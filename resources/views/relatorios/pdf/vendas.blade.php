<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: sans-serif; font-size: 12px; color: #333; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #eee; padding-bottom: 10px; }
        .title { font-size: 18px; font-weight: bold; margin-bottom: 5px; }
        .subtitle { color: #666; margin-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th { background-color: #f8f9fa; border: 1px solid #dee2e6; padding: 8px; text-align: left; }
        td { border: 1px solid #dee2e6; padding: 8px; }
        .text-end { text-align: right; }
        .footer { position: fixed; bottom: 0; width: 100%; text-align: center; font-size: 10px; color: #999; padding: 10px 0; }
        .total-row { font-weight: bold; background-color: #eee; }
    </style>
</head>
<body>
    <div class="header">
        <div class="title">TurboCaixa ERP</div>
        <div class="subtitle">Relatório de Vendas por Período</div>
        <div>Gerado em: {{ date('d/m/Y H:i:s') }}</div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Data</th>
                <th>Pedido</th>
                <th>Cliente</th>
                <th>Vendedor</th>
                <th class="text-end">Valor Total</th>
            </tr>
        </thead>
        <tbody>
            @php $totalGeral = 0; @endphp
            @foreach($dados as $d)
                @php $totalGeral += $d->valor_total; @endphp
                <tr>
                    <td>{{ $d->data_emissao->format('d/m/Y') }}</td>
                    <td>#{{ $d->numero }}</td>
                    <td>{{ $d->cliente->nome }}</td>
                    <td>{{ $d->usuario->name }}</td>
                    <td class="text-end">R$ {{ number_format($d->valor_total, 2, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr class="total-row">
                <td colspan="4" class="text-end">TOTAL GERAL:</td>
                <td class="text-end">R$ {{ number_format($totalGeral, 2, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>

    <div class="footer">
        TurboCaixa ERP - Sistema de Gestão Empresarial
    </div>
</body>
</html>
