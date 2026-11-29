<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ValidarCodigoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'codigo' => [
                'bail',
                'required',
                'string',
                'regex:/^[0-9]{6}$/D',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'codigo.required' => 'Informe o código de verificação.',
            'codigo.regex' => 'O código deve possuir exatamente 6 números.',
        ];
    }
}
