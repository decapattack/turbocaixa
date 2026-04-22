<?php

namespace App\Http\Requests\Produto;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SalvarProdutoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('produto');

        return [
            'sku' => ['required', 'string', 'max:50', Rule::unique('produtos')->ignore($id)],
            'nome' => ['required', 'string', 'max:255'],
            'descricao' => ['nullable', 'string'],
            'categoria_id' => ['nullable', 'exists:categorias,id'],
            'unidade' => ['required', 'string', 'max:10'],
            'preco_custo' => ['required', 'numeric', 'min:0'],
            'preco_venda' => ['required', 'numeric', 'min:0'],
            'estoque_minimo' => ['required', 'numeric', 'min:0'],
            'imagem' => ['nullable', 'image', 'max:2048'],
            'ativo' => ['nullable', 'boolean'],
        ];
    }

    public function attributes(): array
    {
        return [
            'sku' => 'SKU/Código',
            'nome' => 'Nome do Produto',
            'categoria_id' => 'Categoria',
            'unidade' => 'Unidade',
            'preco_custo' => 'Preço de Custo',
            'preco_venda' => 'Preço de Venda',
            'estoque_minimo' => 'Estoque Mínimo',
            'imagem' => 'Imagem do Produto',
        ];
    }

    protected function passedValidation()
    {
        if ($this->preco_venda < $this->preco_custo) {
            // No Laravel, podemos adicionar um warning enviando via session, 
            // mas aqui no Request apenas garantimos que os dados estão ok.
        }
    }
}
