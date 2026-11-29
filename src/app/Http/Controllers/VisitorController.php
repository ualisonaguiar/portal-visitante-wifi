<?php

namespace App\Http\Controllers;

use App\Http\Requests\VisitorRequest;
use App\Models\User;
use App\Services\UsuarioService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;
use App\Http\Requests\ReenviarConfirmacaoRequest;
use Illuminate\Support\Facades\Log;

class VisitorController extends Controller
{
    public function __construct(private UsuarioService $usuarioService) {}

    /**
     * Exibir formulário de cadastro.
     */
    public function create(): View
    {
        return view('visitante.register');
    }

    /**
     * Cadastrar visitante.
     */
    public function store(VisitorRequest $request): RedirectResponse
    {
        try {
            $this->usuarioService->cadastrar($request->validated());
            return redirect()
                ->route('home')
                ->with(
                    'success',
                    'Cadastro realizado com sucesso. Verifique seu e-mail para confirmar o cadastro.'
                );
        } catch (TransportExceptionInterface $exception) {
            return redirect()
                ->route('home')
                ->with('danger', $exception->getMessage());
        }
    }

    public function exibirConfirmacao(Request $request, User $usuario, string $hash): View
    {
        abort_unless(hash_equals($this->usuarioService->gerarHashConfirmacao($usuario), $hash), 403, 'Link de confirmação inválido.');

        return view('visitante.confirmar-cadastro', [
            'usuario' => $usuario,
            'urlConfirmacao' => $request->fullUrl(),
        ]);
    }

    public function confirmar(User $usuario, string $hash): RedirectResponse
    {
        $confirmado = $this->usuarioService->confirmarCadastro($usuario, $hash);

        if (!$confirmado) {
            return redirect()
                ->route('home')
                ->with('warning', 'Não foi possível confirmar o cadastro. O cadastro pode já estar confirmado ou indisponível.');
        }

        return redirect()
            ->route('home')
            ->with('success', 'Cadastro confirmado com sucesso. Você já pode realizar a autenticação.');
    }

    public function exibirReenvioConfirmacao(): View
    {
        return view('visitante.reenviar-confirmacao');
    }

    public function reenviarConfirmacao(ReenviarConfirmacaoRequest $request): RedirectResponse
    {
        $dados = $request->validated();

        try {
            $this->usuarioService->reenviarConfirmacaoCadastro($dados['email']);
        } catch (TransportExceptionInterface $exception) {
            Log::warning('Falha no SMTP ao reenviar confirmação de cadastro. ' . $exception->getMessage());
        }

        return redirect()
            ->route('register.resend')
            ->with('success', [
                'Se houver um cadastro aguardando confirmação para o e-mail informado, você receberá um novo link de confirmação.',
                'Verifique sua caixa de entrada e a pasta de spam.',
            ]);
    }
}
