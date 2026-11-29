<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Utils\EmailUtils;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    public const CREATED_AT = 'dt_criacao';
    public const UPDATED_AT = null;
    public const SITUACAO_AGUARDANDO = 1;
    public const SITUACAO_CONFIRMADO = 2;
    public const SITUACAO_BLOQUEADO = 3;
    public const SITUACAO_INATIVO = 4;

    protected $table = 'tb_usuario';
    protected $primaryKey = 'id';
    public $timestamps = true;

    protected $fillable = [
        'ds_nome',
        'tp_documento',
        'nr_documento',
        'ds_email',
        'ds_senha',
    ];

    protected $hidden = [
        'ds_senha',
    ];

    protected $attributes = [
        'tp_situacao' => self::SITUACAO_AGUARDANDO,
    ];

    protected function casts(): array
    {
        return [
            'dt_criacao' => 'datetime',
            'tp_situacao' => 'integer',
            'ds_senha' => 'hashed',
        ];
    }

    public function getAuthPasswordName(): string
    {
        return 'ds_senha';
    }

    public function getEmailForPasswordReset(): string
    {
        return $this->ds_email;
    }

    public function routeNotificationForMail($notification): string
    {
        return $this->ds_email;
    }

    public function isConfirmado(): bool
    {
        return $this->tp_situacao === self::SITUACAO_CONFIRMADO;
    }

    protected static function booted(): void
    {
        static::saving(function (User $usuario) {
            $usuario->ds_email_normalizado = EmailUtils::normalizar($usuario->ds_email);
        });
    }
}
