<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProdutoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // rota já está atrás do login (sessão 3)
    }

    public function rules(): array
    {
        return [
            'nome' => ['required', 'string', 'max:120'],
            'preco' => ['required', 'numeric', 'min:0'],
            'estoque' => ['required', 'integer', 'min:0'],
        ];
    }
}
