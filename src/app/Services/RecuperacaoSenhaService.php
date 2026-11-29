<?php

namespace App\Services;

use App\Mail\RecuperacaoSenhaMail;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\RateLimiter;

class RecuperacaoSenhaService
{
    public function __construct(
        private UsuarioService $usuarioService
    ) {}

    /**
     * Solicitar recuperação de senha.
     */
    public function solicitar(string $email): void
    {
        $usuario = $this->usuarioService->buscarPorEmail($email);

        if (!$usuario) {
            return;
        }

        switch ($usuario->tp_situacao) {
            case User::SITUACAO_AGUARDANDO:
                $this->usuarioService->reenviarConfirmacaoCadastro($usuario->ds_email);
                break;

            case User::SITUACAO_CONFIRMADO:
                $this->enviarRecuperacaoSenha($usuario);
                break;

            default:
                // Usuário bloqueado ou inativo.
                return;
        }
    }

    /**
     * Enviar e-mail de recuperação de senha.
     */
    private function enviarRecuperacaoSenha(User $usuario): void
    {
        $chave = 'usuario:recuperar-senha:' . $usuario->id;

        $intervalo = config('usuario.recuperacao_senha.intervalo');
        $maxTentativas = config('usuario.recuperacao_senha.max_tentativas');
        $janela = config('usuario.recuperacao_senha.janela');

        if (RateLimiter::tooManyAttempts($chave, $maxTentativas)) {
            return;
        }

        if (!Cache::add($chave . ':intervalo', true, $intervalo)) {
            return;
        }

        RateLimiter::hit($chave, $janela);

        Password::broker('users')->sendResetLink(
            [
                'id' => $usuario->id,
                'tp_situacao' => User::SITUACAO_CONFIRMADO,
            ],

            function (User $usuario, string $token): void {
                $url = route('password.reset', [
                    'usuario' => $usuario->id,
                    'token' => $token,
                ]);

                $template = new RecuperacaoSenhaMail(
                    $usuario->ds_nome,
                    $url
                );
                Mail::to($usuario->ds_email)->send($template);
            }
        );
    }

    /**
     * Verificar se o token de recuperação é válido.
     */
    public function validarToken(int $id, string $token): bool
    {
        $usuario = User::query()
            ->whereKey($id)
            ->where('tp_situacao', User::SITUACAO_CONFIRMADO)
            ->first();

        if (!$usuario) {
            return false;
        }

        return Password::broker('users')->tokenExists($usuario, $token);
    }

    /**
     * Redefinir a senha do usuário.
     */
    public function redefinir(int $id, string $token, string $senha): bool
    {
        return DB::transaction(function () use ($id, $token, $senha) {

            $usuario = User::query()
                ->whereKey($id)
                ->where('tp_situacao', User::SITUACAO_CONFIRMADO)
                ->lockForUpdate()
                ->first();

            if (!$usuario) {
                return false;
            }

            $status = Password::broker('users')->reset(
                [
                    'id' => $usuario->id,
                    'tp_situacao' => User::SITUACAO_CONFIRMADO,
                    'token' => $token,
                    'password' => $senha,
                ],

                function (User $usuario, string $senha): void {
                    $usuario->ds_senha = $senha;
                    $usuario->save();
                    event(new PasswordReset($usuario));
                }
            );

            return $status === Password::PASSWORD_RESET;
        });
    }
}
