<?php

namespace App\Http\Requests\Categoria;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SalvarCategoriaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('categoria');

        return [
            'nome' => ['required', 'string', 'max:255', Rule::unique('categorias')->ignore($id)],
            'descricao' => ['nullable', 'string', 'max:500'],
            'pai_id' => ['nullable', 'exists:categorias,id', 'different:id'],
        ];
    }

    public function attributes(): array
    {
        return [
            'nome' => 'Nome da Categoria',
            'descricao' => 'Descrição',
            'pai_id' => 'Categoria Pai',
        ];
    }
}
