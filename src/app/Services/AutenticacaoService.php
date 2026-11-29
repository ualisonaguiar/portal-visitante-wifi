<?php

namespace App\Services;

use App\Mail\CodigoAutenticacaoMail;
use App\Models\User;
use App\Utils\EmailUtils;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;
use App\Models\TipoEventoAutenticacao;

class AutenticacaoService
{
    private const SESSION_MFA = 'autenticacao.mfa';

    public function __construct(
        private UsuarioService $usuarioService,
        private CaptchaService $captchaService,
        private LogAutenticacaoService $logAutenticacaoService
    ) {}

    /**
     * Identificador das tentativas por IP.
     */
    private function chaveTentativas(Request $request): string
    {
        return 'login:ip:' . hash('sha256', $request->ip());
    }

    /**
     * Identificador das tentativas por e-mail normalizado.
     */
    private function chaveConta(string $email): string
    {
        return 'login:conta:' . hash('sha256', EmailUtils::normalizar($email));
    }

    /**
     * Verificar se o CAPTCHA é obrigatório.
     */
    public function captchaObrigatorio(Request $request): bool
    {
        return RateLimiter::tooManyAttempts(
            $this->chaveTentativas($request),
            config('autenticacao.login.captcha_tentativas')
        );
    }

    /**
     * Validar as credenciais e iniciar a autenticação.
     */
    public function iniciar(Request $request, array $dados): string
    {
        $this->validarCaptcha($request, $dados);

        $chaveConta = $this->chaveConta($dados['email']);
        if (RateLimiter::tooManyAttempts($chaveConta, config('autenticacao.mfa.max_attempts'))) {
            throw ValidationException::withMessages([
                'email' => 'Não foi possível autenticar. Tente novamente mais tarde.',
            ]);
        }

        // Buscar usuário pelo e-mail normalizado.
        $usuario = $this->usuarioService->buscarPorEmail($dados['email']);

        // Validar credenciais e situação cadastral.
        $this->ValidarCredenciais($request, $usuario, $dados, $chaveConta);

        // Verificar disponibilidade para envio de um novo código.
        $this->dispararNovoCodigo($usuario);

        // Regenerar a sessão por segurança, sem autenticar o usuário.
        $request->session()->regenerate(true);

        // Criar sessão de autenticação pendente.
        $request->session()->put(self::SESSION_MFA, [
            'usuario_id' => $usuario->id,
            'credencial' => $this->gerarHashCredencial($usuario),
            'nonce' => bin2hex(random_bytes(16)),
            'hash' => null,
            'expira_em' => 0,
            'erros' => 0,
            'sessao_expira_em' => time() + config('autenticacao.mfa.sessao_expiracao'),
        ]);

        // Gerar e enviar o código de autenticação.
        $status = $this->enviarCodigo($request);

        // Não manter autenticação pendente caso o envio falhe.
        if ($status !== 'enviado') {
            $request->session()->forget(self::SESSION_MFA);
            return match ($status) {
                'limite' => 'limite_login',
                'falha_envio' => 'falha_envio_login',
                default => $status,
            };
        }

        return $status;
    }

    protected function validarCaptcha(Request $request, array $dados): void
    {
        // Validar CAPTCHA quando obrigatório.
        if ($this->captchaObrigatorio($request)) {
            $captchaValido = $this->captchaService->validar($dados['cf-turnstile-response'] ?? null);

            if (!$captchaValido) {
                throw ValidationException::withMessages(['captcha' => 'Realize a verificação de segurança.',]);
            }
        }
    }

    protected function ValidarCredenciais(Request $request, User $usuario, array $dados, string $chaveConta): void
    {
        if (!$usuario || !Hash::check($dados['senha'], $usuario->ds_senha) || $usuario->tp_situacao !== User::SITUACAO_CONFIRMADO) {
            $janela = config('autenticacao.login.janela');
            RateLimiter::hit($this->chaveTentativas($request), $janela);
            RateLimiter::hit($chaveConta, $janela);

            throw ValidationException::withMessages([
                'email' => 'E-mail ou senha inválidos.',
            ]);
        }
    }

    protected function dispararNovoCodigo(User $usuario): void
    {
        $tempoReenvio = $this->tempoReenvio($usuario);
        if ($tempoReenvio > 0) {
            $tempo = sprintf('%02d:%02d', intdiv($tempoReenvio, 60), $tempoReenvio % 60);

            throw ValidationException::withMessages([
                'email' => "Por segurança, aguarde {$tempo} segundos para solicitar um novo código de autenticação.",
            ]);
        }
    }


    /**
     * Vincular a autenticação pendente às credenciais atuais.
     */
    private function gerarHashCredencial(User $usuario): string
    {
        return hash_hmac(
            'sha256',
            $usuario->ds_email . '|' . $usuario->ds_senha,
            config('app.key')
        );
    }

    /**
     * Recuperar usuário com autenticação pendente.
     */
    public function usuarioPendente(Request $request): ?User
    {
        $pendente = $request->session()->get(self::SESSION_MFA);

        if (!$pendente || time() >= $pendente['sessao_expira_em']) {
            $request->session()->forget(self::SESSION_MFA);
            return null;
        }

        $usuario = User::query()
            ->whereKey($pendente['usuario_id'])
            ->where('tp_situacao', User::SITUACAO_CONFIRMADO)
            ->first();

        if (!$usuario || !hash_equals($pendente['credencial'], $this->gerarHashCredencial($usuario))) {
            $request->session()->forget(self::SESSION_MFA);
            return null;
        }

        return $usuario;
    }

    /**
     * Gerar o hash do código MFA.
     */
    private function gerarHashCodigo(string $codigo, string $nonce): string
    {
        return hash_hmac('sha256', $nonce . '|' . $codigo, config('app.key'));
    }

    /**
     * Gerar chave de controle de envio por usuário.
     */
    private function chaveEnvio(User $usuario): string
    {
        return 'usuario:mfa:envio:' . $usuario->id;
    }

    /**
     * Calcular o tempo restante para reenvio.
     */
    public function tempoReenvio(User $usuario): int
    {
        $chave = $this->chaveEnvio($usuario);

        $intervalo = max(0, (int) Cache::get($chave . ':intervalo', 0) - time());

        if (RateLimiter::tooManyAttempts(
            $chave,
            config('autenticacao.mfa.max_envios')
        )) {
            $intervalo = max($intervalo, RateLimiter::availableIn($chave));
        }

        return $intervalo;
    }

    /**
     * Enviar ou reenviar código de autenticação.
     */
    public function enviarCodigo(Request $request): string
    {
        $usuario = $this->usuarioPendente($request);

        if (!$usuario) {
            return 'sessao_expirada';
        }

        $chave = $this->chaveEnvio($usuario);
        $intervalo = config('autenticacao.mfa.reenvio_intervalo');

        if (RateLimiter::tooManyAttempts($chave, config('autenticacao.mfa.max_envios'))) {
            return 'limite';
        }

        // Evitar envios consecutivos ou simultâneos.
        if (!Cache::add($chave . ':intervalo', time() + $intervalo, $intervalo)) {
            return 'limite';
        }

        RateLimiter::hit($chave, config('autenticacao.mfa.janela_envios'));

        $pendente = $request->session()->get(self::SESSION_MFA);
        $reenvio = !empty($pendente['hash']);

        // Gerar um código diferente do anterior.
        do {
            $codigo = str_pad(
                (string) random_int(0, 999999),
                6,
                '0',
                STR_PAD_LEFT
            );

            $hash = $this->gerarHashCodigo(
                $codigo,
                $pendente['nonce']
            );
        } while ($hash === $pendente['hash']);

        $expiraEm = min(time() + config('autenticacao.mfa.expiracao'), $pendente['sessao_expira_em']);

        try {
            $template = new CodigoAutenticacaoMail($usuario->ds_nome, $codigo);

            Mail::to($usuario->ds_email)->send($template);
        } catch (TransportExceptionInterface $exception) {

            Log::warning('Falha no SMTP ao enviar código de autenticação.');

            return 'falha_envio';
        }

        // Substituir o código anterior após o envio.
        $pendente['hash'] = $hash;
        $pendente['expira_em'] = $expiraEm;

        $request->session()->put(self::SESSION_MFA, $pendente);

        // Registrar o envio ou reenvio do código MFA.
        $this->logAutenticacaoService->registrar(
            request: $request,
            evento: $reenvio
                ? TipoEventoAutenticacao::MFA_REENVIADO
                : TipoEventoAutenticacao::MFA_ENVIADO,
            usuario: $usuario
        );

        return 'enviado';
    }

    /**
     * Validar o código e concluir a autenticação.
     */
    public function confirmarCodigo(Request $request, string $codigo): string
    {
        $usuario = $this->usuarioPendente($request);
        if (!$usuario) {
            return 'sessao_expirada';
        }

        $pendente = $request->session()->get(self::SESSION_MFA);

        // Verificar se existe um código.
        if (!$pendente['hash']) {
            return 'codigo_expirado';
        }

        // Verificar se o código expirou.
        if (time() >= $pendente['expira_em']) {

            $this->logAutenticacaoService->registrar(
                request: $request,
                evento: TipoEventoAutenticacao::MFA_EXPIRADO,
                usuario: $usuario
            );

            return 'codigo_expirado';
        }

        $hash = $this->gerarHashCodigo($codigo, $pendente['nonce']);

        // Validar o código MFA.
        if (!hash_equals($pendente['hash'], $hash)) {
            $pendente['erros']++;

            // Registrar a tentativa incorreta.
            $this->logAutenticacaoService->registrar(
                request: $request,
                evento: TipoEventoAutenticacao::MFA_FALHA,
                usuario: $usuario,
                detalhe: "Tentativa incorreta nº {$pendente['erros']}."
            );

            // Verificar o limite de tentativas.
            if ($pendente['erros'] >= config('autenticacao.mfa.max_tentativas')) {
                $request->session()->forget(self::SESSION_MFA);

                $this->logAutenticacaoService->registrar(
                    request: $request,
                    evento: TipoEventoAutenticacao::MFA_BLOQUEADO,
                    usuario: $usuario,
                    detalhe: 'Limite de tentativas MFA atingido.'
                );

                return 'limite_tentativas';
            }

            $request->session()->put(self::SESSION_MFA, $pendente);
            return 'codigo_invalido';
        }

        // Invalidar o desafio antes de autenticar.
        $request->session()->forget(self::SESSION_MFA);

        // Autenticar o usuário.
        Auth::login($usuario);

        $request->session()->regenerate(true);

        RateLimiter::clear($this->chaveConta($usuario->ds_email));

        // Registrar a autenticação concluída.
        $this->logAutenticacaoService->registrar(
            request: $request,
            evento: TipoEventoAutenticacao::AUTENTICACAO_SUCESSO,
            usuario: $usuario
        );

        return 'autenticado';
    }

    /**
     * Encerrar autenticação ou autenticação pendente.
     */
    public function sair(Request $request): void
    {
        $usuario = Auth::user();

        if ($usuario instanceof User) {
            $this->logAutenticacaoService->registrar(
                request: $request,
                evento: TipoEventoAutenticacao::LOGOUT,
                usuario: $usuario
            );
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
    }
}
