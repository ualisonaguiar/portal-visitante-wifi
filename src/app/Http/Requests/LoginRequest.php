<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if (is_string($this->input('email'))) {
            $this->merge([
                'email' => strtolower(trim($this->input('email'))),
            ]);
        }
    }

    public function rules(): array
    {
        return [
            'email' => [
                'bail',
                'required',
                'string',
                'email:rfc,dns',
                'max:255',
            ],
            'senha' => [
                'required',
                'string',
                'max:255',
            ],
            'cf-turnstile-response' => [
                'nullable',
                'string',
                'max:2048',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'email.required' => 'Informe seu e-mail.',
            'email.email' => 'Informe um e-mail válido.',
            'senha.required' => 'Informe sua senha.',
            'senha.string' => 'Informe uma senha válida.',
            'senha.max' => 'Informe uma senha válida.',
        ];
    }
}
