<?php

use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_usuario', function (Blueprint $table) {

            $table->id();
            $table->string('ds_nome', 255);
            $table->string('tp_documento', 15);
            $table->string('nr_documento', 30);
            $table->string('ds_email', 255)->unique();
            $table->string('ds_senha', 255);
            $table->timestamp('dt_criacao')->useCurrent();
            $table->unsignedTinyInteger('tp_situacao')->default(User::SITUACAO_AGUARDANDO);

            $table->unique(['tp_documento', 'nr_documento'], 'uk_usuario_documento');
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('tb_usuario');
    }
};
