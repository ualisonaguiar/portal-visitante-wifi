<?php

namespace App\Http\Requests;

use Closure;
use Illuminate\Foundation\Http\FormRequest;

class RedefinirSenhaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'senha' => [
                'bail',
                'required',
                'string',
                'min:8',
                'max:72',
                'confirmed',

                function (
                    string $attribute,
                    mixed $value,
                    Closure $fail
                ): void {

                    if (strlen($value) > 72) {
                        $fail('A senha deve possuir até 72 bytes.');
                    }
                },
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'senha.required' => 'Informe a nova senha.',
            'senha.string' => 'Informe uma senha válida.',
            'senha.min' => 'A senha deve possuir pelo menos 8 caracteres.',
            'senha.max' => 'A senha deve possuir até 72 caracteres.',
            'senha.confirmed' => 'As senhas devem ser iguais.',
        ];
    }
}
