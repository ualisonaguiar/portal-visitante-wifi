<?php

use App\Utils\EmailUtils;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $usuarios = DB::table('tb_usuario')
            ->select('id', 'ds_email')
            ->get();

        $emails = [];

        // Verificar duplicidades antes de alterar a tabela.
        foreach ($usuarios as $usuario) {

            $email = EmailUtils::normalizar($usuario->ds_email);

            if (isset($emails[$email])) {
                throw new \RuntimeException(
                    "E-mails equivalentes encontrados nos usuários "
                        . "{$emails[$email]} e {$usuario->id}."
                );
            }

            $emails[$email] = $usuario->id;
        }

        Schema::table('tb_usuario', function (Blueprint $table) {
            $table->string('ds_email_normalizado', 255)
                ->nullable()
                ->after('ds_email');
        });

        // Normalizar os e-mails dos usuários existentes.
        foreach ($usuarios as $usuario) {
            DB::table('tb_usuario')
                ->where('id', $usuario->id)
                ->update([
                    'ds_email_normalizado' => EmailUtils::normalizar(
                        $usuario->ds_email
                    ),
                ]);
        }

        Schema::table('tb_usuario', function (Blueprint $table) {
            $table->string('ds_email_normalizado', 255)
                ->nullable(false)
                ->change();

            $table->unique(
                'ds_email_normalizado',
                'uk_usuario_email_normalizado'
            );
        });
    }

    public function down(): void
    {
        Schema::table('tb_usuario', function (Blueprint $table) {
            $table->dropUnique('uk_usuario_email_normalizado');
            $table->dropColumn('ds_email_normalizado');
        });
    }
};
