<?php

namespace App\Http\Requests\Pedido;

use Illuminate\Foundation\Http\FormRequest;

class SalvarPedidoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'cliente_id' => 'required|exists:clientes,id',
            'data_entrega' => 'nullable|date|after_or_equal:today',
            'observacoes' => 'nullable|string',
            'itens' => 'required|array|min:1',
            'itens.*.produto_id' => 'required|exists:produtos,id',
            'itens.*.quantidade' => 'required|numeric|min:0.0001',
            'itens.*.preco_unitario' => 'required|numeric|min:0',
            'itens.*.desconto' => 'nullable|numeric|min:0',
            'itens.*.observacao' => 'nullable|string|max:255',
        ];
    }

    public function attributes(): array
    {
        return [
            'cliente_id' => 'Cliente',
            'data_entrega' => 'Data de Entrega',
            'itens' => 'Itens do Pedido',
            'itens.*.produto_id' => 'Produto',
            'itens.*.quantidade' => 'Quantidade',
            'itens.*.preco_unitario' => 'Preço Unitário',
        ];
    }
}
