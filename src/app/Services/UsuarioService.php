<?php

namespace App\Services;

use App\Mail\ConfirmacaoCadastroMail;
use App\Models\User;
use Illuminate\Container\EntryNotFoundException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use App\Utils\EmailUtils;

class UsuarioService
{
    public function cadastrar(array $dados): User
    {
        try {
            $this->validarEmailExiste($dados['email']);
            $this->validarDocumentoExiste($dados['tipo_documento'], $dados['documento']);

            return DB::transaction(function () use ($dados) {
                $usuario = User::create([
                    'ds_nome' => $dados['nome'],
                    'tp_documento' => $dados['tipo_documento'],
                    'nr_documento' => $dados['documento'],
                    'ds_email' => $dados['email'],
                    'ds_senha' => $dados['senha'],
                ]);

                $this->enviarConfirmacaoCadastro($usuario);

                return $usuario;
            });
        } catch (\Exception $exception) {

            dd($exception);
            throw $exception;
        }
    }

    public function confirmarCadastro(User $usuario, string $hash): bool
    {
        if (!hash_equals($this->gerarHashConfirmacao($usuario), $hash)) {
            return false;
        }

        return User::whereKey($usuario->id)
            ->where('ds_email', $usuario->ds_email)
            ->where('tp_situacao', User::SITUACAO_AGUARDANDO)
            ->update(['tp_situacao' => User::SITUACAO_CONFIRMADO,]) > 0;
    }

    public function enviarConfirmacaoCadastro(User $usuario): void
    {
        $urlConfirmacao = URL::temporarySignedRoute(
            'register.confirm',
            now()->addMinutes(config('usuario.confirmacao.expiracao')),
            [
                'usuario' => $usuario->id,
                'hash' => $this->gerarHashConfirmacao($usuario),
            ]
        );

        $template = new ConfirmacaoCadastroMail($usuario->ds_nome, $urlConfirmacao);
        Mail::to($usuario->ds_email)->send($template);
    }


    public function buscarPorId(int $id): User
    {
        $user = User::findOrFail($id);

        if (!$user) {
            throw new EntryNotFoundException('Registro não encontrado');
        }

        return $user;
    }

    public function buscarPorEmail(string $email): ?User
    {
        $email = $this->higienizarEmail($email);

        return User::where('ds_email_normalizado', $email)
            ->first();
    }

    public function confirmar(int $id): bool
    {
        return User::whereKey($id)
            ->where('tp_situacao', User::SITUACAO_AGUARDANDO)
            ->update(['tp_situacao' => User::SITUACAO_CONFIRMADO,]) > 0;
    }

    public function bloquear(int $id): bool
    {
        $usuario = $this->buscarPorId($id);
        $usuario->tp_situacao = User::SITUACAO_BLOQUEADO;

        return $usuario->save();
    }

    public function inativar(int $id): bool
    {
        $usuario = $this->buscarPorId($id);
        $usuario->tp_situacao = User::SITUACAO_INATIVO;

        return $usuario->save();
    }

    public function podeAutenticar(User $usuario): bool
    {
        return $usuario->tp_situacao === User::SITUACAO_CONFIRMADO;
    }

    public function gerarHashConfirmacao(User $usuario): string
    {
        return hash_hmac('sha256', $usuario->ds_email, config('app.key'));
    }

    public function reenviarConfirmacaoCadastro(string $email): void
    {
        $usuario = User::query()
            ->where('ds_email', strtolower(trim($email)))
            ->where('tp_situacao', User::SITUACAO_AGUARDANDO)
            ->first();

        if ($usuario) {
            if (!Cache::add('usuario:reenviar-confirmacao:' . $usuario->id, true, config('usuario.confirmacao.expiracao'))) {
                return;
            }
            $this->enviarConfirmacaoCadastro($usuario);
        }
    }

    protected function validarEmailExiste(string $email): void
    {
        $user = User::where('ds_email', $this->higienizarEmail($email))->exists();

        if ($user) {
            throw ValidationException::withMessages(['Já existe um usuário cadastrado com esse e-mail.']);
        }
    }

    protected function validarDocumentoExiste(string $tipo, string $documento): void
    {
        $user = User::where('tp_documento', $tipo)
            ->where('nr_documento', $documento)
            ->exists();

        if ($user) {
            throw ValidationException::withMessages(['Já existe um usuário cadastrado com esse documento.']);
        }
    }

    protected function higienizarEmail(string $email): string
    {
        return EmailUtils::normalizar(strtolower(trim($email)));
    }
}
