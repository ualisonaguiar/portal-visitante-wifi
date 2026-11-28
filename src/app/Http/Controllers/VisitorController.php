<?php

namespace App\Http\Controllers;

use App\Http\Requests\VisitorRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class VisitorController extends Controller
{
    /**
     * Exibir formulário de cadastro.
     */
    public function create(): View
    {
        return view('register');
    }

    /**
     * Cadastrar visitante.
     */
    public function store(
        VisitorRequest $request
    ): RedirectResponse {
        $dados = $request->validated();

        User::create([
            'ds_nome' => $dados['nome'],
            'tp_documento' => $dados['tipo_documento'],
            'nr_documento' => $dados['documento'],
            'ds_email' => $dados['email'],
            'ds_senha' => $dados['senha'],
        ]);

        return redirect()
            ->route('home')
            ->with(
                'success',
                'Cadastro realizado com sucesso. Aguarde a confirmação.'
            );
    }
}
