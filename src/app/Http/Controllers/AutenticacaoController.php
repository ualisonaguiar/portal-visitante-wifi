<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\ValidarCodigoRequest;
use App\Models\User;
use App\Services\AutenticacaoService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AutenticacaoController extends Controller
{
    public function __construct(
        private AutenticacaoService $autenticacaoService
    ) {}

    /**
     * Exibir página inicial.
     */
    public function index(Request $request): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('visitante.autenticado');
        }

        if ($this->autenticacaoService->usuarioPendente($request)) {
            return redirect()->route('mfa.index');
        }

        return view('visitante.index', [
            'captchaObrigatorio' => $this->autenticacaoService->captchaObrigatorio($request),
        ]);
    }

    /**
     * Validar credenciais e iniciar MFA.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('visitante.autenticado');
        }

        if ($this->autenticacaoService->usuarioPendente($request)) {
            return redirect()->route('mfa.index');
        }

        $status = $this->autenticacaoService->iniciar(
            $request,
            $request->validated()
        );

        return $this->retornoEnvio($status);
    }

    /**
     * Exibir formulário de verificação MFA.
     */
    public function exibirMfa(Request $request): Response|RedirectResponse
    {
        $usuario = $this->autenticacaoService
            ->usuarioPendente($request);

        if (!$usuario) {
            return redirect()
                ->route('home')
                ->with('warning', 'Sua autenticação expirou. Entre novamente.');
        }

        $pendente = $request->session()->get('autenticacao.mfa');
        return response()
            ->view('visitante.mfa', [
                'segundos' => max(0, $pendente['expira_em'] - time()),
                'reenvio' => $this->autenticacaoService->tempoReenvio($usuario),
                'sessaoRestante' => max(0, $pendente['sessao_expira_em'] - time()),
            ])
            ->header('Cache-Control', 'no-store')
            ->header('Referrer-Policy', 'no-referrer');
    }

    /**
     * Confirmar código MFA.
     */
    public function confirmarMfa(ValidarCodigoRequest $request): RedirectResponse
    {
        $status = $this->autenticacaoService->confirmarCodigo(
            $request,
            $request->validated()['codigo']
        );

        return match ($status) {
            'autenticado' => redirect()
                ->route('visitante.autenticado')
                ->with('success', 'Autenticação realizada com sucesso.'),

            'codigo_invalido' => redirect()
                ->route('mfa.index')
                ->withErrors([
                    'codigo' => 'Código de verificação inválido.',
                ]),

            'codigo_expirado' => redirect()
                ->route('mfa.index')
                ->with('warning', 'O código expirou. Solicite um novo código.'),

            'limite_tentativas' => redirect()
                ->route('home')
                ->with('warning', 'Limite de tentativas atingido. Realize uma nova autenticação.'),

            default => redirect()
                ->route('home')
                ->with('warning', 'Sua autenticação expirou. Entre novamente.'),
        };
    }

    /**
     * Reenviar código MFA.
     */
    public function reenviarMfa(Request $request): RedirectResponse
    {
        $status = $this->autenticacaoService
            ->enviarCodigo($request);

        return $this->retornoEnvio($status);
    }

    /**
     * Tratar resultado do envio de código.
     */
    private function retornoEnvio(string $status): RedirectResponse
    {
        return match ($status) {
            'enviado' => redirect()
                ->route('mfa.index')
                ->with('success', [
                    'Código de verificação enviado ao seu e-mail.',
                    'Verifique sua caixa de entrada e a pasta de spam.',
                ]),

            'limite' => redirect()
                ->route('mfa.index')
                ->with('warning', 'Aguarde o intervalo permitido para solicitar outro código.'),

            'falha_envio' => redirect()
                ->route('mfa.index')
                ->with('warning', 'Não foi possível enviar o código. Tente novamente.'),

            'limite_login' => redirect()
                ->route('home')
                ->with(
                    'warning',
                    'Aguarde o intervalo permitido para realizar uma nova autenticação.'
                ),

            'falha_envio_login' => redirect()
                ->route('home')
                ->with(
                    'warning',
                    'Não foi possível enviar o código de autenticação. Tente novamente mais tarde.'
                ),

            default => redirect()
                ->route('home')
                ->with('warning', 'Sua autenticação expirou. Entre novamente.'),
        };
    }

    public function autenticado(Request $request): View|RedirectResponse
    {
        if ($request->user()->tp_situacao !== User::SITUACAO_CONFIRMADO) {
            return $this->sair($request);
        }

        return view('visitante.autenticado');
    }


    public function sair(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
