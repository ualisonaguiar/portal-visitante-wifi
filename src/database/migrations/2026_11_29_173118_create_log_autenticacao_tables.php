<?php

use App\Models\TipoEventoAutenticacao;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_tipo_evento_autenticacao', function (Blueprint $table) {

            $table->unsignedTinyInteger('id')->primary();

            $table->string('ds_evento', 50)->unique();
            $table->string('ds_descricao', 255);
        });

        DB::table('tb_tipo_evento_autenticacao')->insert([
            [
                'id' => TipoEventoAutenticacao::LOGIN_SUCESSO,
                'ds_evento' => 'LOGIN_SUCESSO',
                'ds_descricao' => 'E-mail e senha validados.',
            ],
            [
                'id' => TipoEventoAutenticacao::LOGIN_FALHA,
                'ds_evento' => 'LOGIN_FALHA',
                'ds_descricao' => 'E-mail ou senha incorretos.',
            ],
            [
                'id' => TipoEventoAutenticacao::USUARIO_NAO_CONFIRMADO,
                'ds_evento' => 'USUARIO_NAO_CONFIRMADO',
                'ds_descricao' => 'Cadastro aguardando confirmação.',
            ],
            [
                'id' => TipoEventoAutenticacao::USUARIO_BLOQUEADO,
                'ds_evento' => 'USUARIO_BLOQUEADO',
                'ds_descricao' => 'Tentativa de acesso de usuário bloqueado.',
            ],
            [
                'id' => TipoEventoAutenticacao::USUARIO_INATIVO,
                'ds_evento' => 'USUARIO_INATIVO',
                'ds_descricao' => 'Tentativa de acesso de usuário inativo.',
            ],
            [
                'id' => TipoEventoAutenticacao::CAPTCHA_FALHA,
                'ds_evento' => 'CAPTCHA_FALHA',
                'ds_descricao' => 'Falha na validação do CAPTCHA.',
            ],
            [
                'id' => TipoEventoAutenticacao::MFA_ENVIADO,
                'ds_evento' => 'MFA_ENVIADO',
                'ds_descricao' => 'Código MFA enviado.',
            ],
            [
                'id' => TipoEventoAutenticacao::MFA_REENVIADO,
                'ds_evento' => 'MFA_REENVIADO',
                'ds_descricao' => 'Novo código MFA enviado.',
            ],
            [
                'id' => TipoEventoAutenticacao::MFA_FALHA,
                'ds_evento' => 'MFA_FALHA',
                'ds_descricao' => 'Código MFA incorreto.',
            ],
            [
                'id' => TipoEventoAutenticacao::MFA_EXPIRADO,
                'ds_evento' => 'MFA_EXPIRADO',
                'ds_descricao' => 'Código MFA expirado.',
            ],
            [
                'id' => TipoEventoAutenticacao::MFA_BLOQUEADO,
                'ds_evento' => 'MFA_BLOQUEADO',
                'ds_descricao' => 'Limite de tentativas MFA atingido.',
            ],
            [
                'id' => TipoEventoAutenticacao::AUTENTICACAO_SUCESSO,
                'ds_evento' => 'AUTENTICACAO_SUCESSO',
                'ds_descricao' => 'Autenticação concluída após o MFA.',
            ],
            [
                'id' => TipoEventoAutenticacao::LOGOUT,
                'ds_evento' => 'LOGOUT',
                'ds_descricao' => 'Usuário encerrou a sessão.',
            ],
        ]);

        Schema::create('tb_log_autenticacao', function (Blueprint $table) {

            $table->id();

            $table->foreignId('id_usuario')
                ->nullable()
                ->constrained('tb_usuario')
                ->nullOnDelete();

            $table->unsignedTinyInteger('id_tipo_evento');

            $table->string('ds_email', 255)->nullable();
            $table->ipAddress('ds_ip')->nullable();
            $table->text('ds_user_agent')->nullable();
            $table->string('ds_detalhe', 500)->nullable();

            $table->timestamp('dt_evento')->useCurrent();

            $table->foreign('id_tipo_evento')
                ->references('id')
                ->on('tb_tipo_evento_autenticacao')
                ->restrictOnDelete();

            $table->index(['id_usuario', 'dt_evento']);
            $table->index(['id_tipo_evento', 'dt_evento']);
            $table->index(['ds_email', 'dt_evento']);
            $table->index(['ds_ip', 'dt_evento']);
            $table->index('dt_evento');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_log_autenticacao');
        Schema::dropIfExists('tb_tipo_evento_autenticacao');
    }
};
