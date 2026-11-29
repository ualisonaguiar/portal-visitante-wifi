<?php

namespace App\Services;

use App\Models\LogAutenticacao;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class LogAutenticacaoService
{
    public function registrar(
        Request $request,
        int $evento,
        ?User $usuario = null,
        ?string $email = null,
        ?string $detalhe = null
    ): void {

        LogAutenticacao::create([
            'id_usuario' => $usuario?->id,
            'id_tipo_evento' => $evento,
            'ds_email' => $usuario?->ds_email ?? ($email !== null ? Str::substr($email, 0, 255) : null),
            'ds_ip' => $request->ip(),
            'ds_user_agent' => Str::substr($request->userAgent() ?? '', 0, 1024),
            'ds_detalhe' => $detalhe !== null ? Str::substr($detalhe, 0, 500) : null,
            'dt_evento' => now(),
        ]);
    }
}
