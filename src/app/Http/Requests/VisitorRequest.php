<?php

namespace App\Http\Requests;

use App\Rules\Cpf;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class VisitorRequest extends FormRequest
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

        if (is_string($this->input('nome'))) {
            $this->merge([
                'nome' => trim($this->input('nome')),
            ]);
        }

        if (
            $this->input('tipo_documento') === 'passaporte'
            && is_string($this->input('documento'))
        ) {
            $this->merge([
                'documento' => strtoupper(trim($this->input('documento'))),
            ]);
        }
    }

    public function rules(): array
    {
        $tipo = $this->input('tipo_documento');
        $tipo = is_string($tipo) ? $tipo : '';

        $documentoRules = [
            'bail',
            'required',
            'string',
            'max:30',
        ];

        switch ($tipo) {
            case 'cpf':
                $documentoRules[] = new Cpf();
                break;

            case 'rg':
                $documentoRules[] = 'regex:/^[0-9]+$/D';
                break;

            case 'passaporte':
                $documentoRules[] = 'regex:/^[A-Z0-9]+$/D';
                break;
        }

        // Verificar se o documento já está cadastrado
        $documentoRules[] = Rule::unique('tb_usuario', 'nr_documento')
            ->where('tp_documento', $tipo);

        return [
            'nome' => [
                'required',
                'string',
                'max:255',
            ],

            'tipo_documento' => [
                'required',
                Rule::in(['rg', 'cpf', 'passaporte']),
            ],

            'documento' => $documentoRules,

            'email' => [
                'bail',
                'required',
                'email',
                'max:255',
                Rule::unique('tb_usuario', 'ds_email'),
            ],

            'senha' => [
                'required',
                'string',
                'min:8',
                'max:72',
                'confirmed',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'nome.required' => 'Informe seu nome completo.',
            'nome.max' => 'O nome deve possuir até 255 caracteres.',

            'tipo_documento.required' => 'Selecione o tipo de documento.',
            'tipo_documento.in' => 'Tipo de documento inválido.',

            'documento.required' => 'Informe o número do documento.',
            'documento.unique' => 'Já existe um usuário cadastrado com esse documento.',
            'documento.regex' => 'Informe um documento válido.',
            'documento.max' => 'O documento deve possuir até 30 caracteres.',

            'email.required' => 'Informe seu e-mail.',
            'email.email' => 'Informe um e-mail válido.',
            'email.unique' => 'Já existe um usuário cadastrado com esse e-mail.',

            'senha.required' => 'Informe sua senha.',
            'senha.min' => 'A senha deve possuir pelo menos 8 caracteres.',
            'senha.max' => 'A senha deve possuir até 72 caracteres.',
            'senha.confirmed' => 'As senhas devem ser iguais.',
        ];
    }
}
