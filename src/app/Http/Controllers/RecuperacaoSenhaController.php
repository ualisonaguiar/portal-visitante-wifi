<?php

namespace App\Http\Controllers;

use App\Http\Requests\RecuperarSenhaRequest;
use App\Http\Requests\RedefinirSenhaRequest;
use App\Services\RecuperacaoSenhaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

class RecuperacaoSenhaController extends Controller
{
    public function __construct(
        private RecuperacaoSenhaService $recuperacaoSenhaService
    ) {}

    /**
     * Exibir formulário de recuperação.
     */
    public function create(): View
    {
        return view('visitante.forgot-password');
    }

    /**
     * Solicitar recuperação de senha.
     */
    public function store(RecuperarSenhaRequest $request): RedirectResponse
    {

        $dados = $request->validated();
        try {
            $this->recuperacaoSenhaService->solicitar($dados['email']);
        } catch (TransportExceptionInterface $exception) {

            Log::warning(
                'Falha no SMTP durante a solicitação de recuperação de senha.'
            );
        }

        return redirect()
            ->route('home')
            ->with('success', [
                'Se houver um cadastro apto à solicitação, você receberá um e-mail com as instruções necessárias.',
                'Verifique sua caixa de entrada e a pasta de spam.',
            ]);
    }

    /**
     * Exibir formulário de alteração de senha.
     */
    public function edit(int $usuario, string $token): Response|RedirectResponse
    {
        if (!$this->recuperacaoSenhaService->validarToken($usuario, $token)) {
            return redirect()
                ->route('password.request')
                ->with(
                    'warning',
                    'O link de recuperação é inválido ou expirou. Solicite um novo link.'
                );
        }

        return response()
            ->view('visitante.reset-password', [
                'usuario' => $usuario,
                'token' => $token,
            ])
            ->header('Cache-Control', 'no-store')
            ->header('Referrer-Policy', 'no-referrer');
    }

    /**
     * Atualizar senha.
     */
    public function update(RedefinirSenhaRequest $request, int $usuario, string $token): RedirectResponse
    {
        $dados = $request->validated();

        $alterado = $this->recuperacaoSenhaService->redefinir(
            $usuario,
            $token,
            $dados['senha']
        );

        if (!$alterado) {
            return redirect()
                ->route('password.request')
                ->with(
                    'warning',
                    'O link de recuperação é inválido ou expirou. Solicite um novo link.'
                );
        }

        return redirect()
            ->route('home')
            ->with(
                'success',
                'Senha alterada com sucesso. Utilize sua nova senha para acessar o portal.'
            );
    }
}
