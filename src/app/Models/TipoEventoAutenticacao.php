<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TipoEventoAutenticacao extends Model
{
    protected $table = 'tb_tipo_evento_autenticacao';

    public $timestamps = false;

    public $incrementing = false;

    protected $keyType = 'int';

    public const LOGIN_SUCESSO = 1;
    public const LOGIN_FALHA = 2;
    public const USUARIO_NAO_CONFIRMADO = 3;
    public const USUARIO_BLOQUEADO = 4;
    public const USUARIO_INATIVO = 5;
    public const CAPTCHA_FALHA = 6;
    public const MFA_ENVIADO = 7;
    public const MFA_REENVIADO = 8;
    public const MFA_FALHA = 9;
    public const MFA_EXPIRADO = 10;
    public const MFA_BLOQUEADO = 11;
    public const AUTENTICACAO_SUCESSO = 12;
    public const LOGOUT = 13;

    protected $fillable = [
        'ds_evento',
        'ds_descricao',
    ];
}
