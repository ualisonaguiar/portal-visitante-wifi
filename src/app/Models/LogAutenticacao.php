<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LogAutenticacao extends Model
{
    protected $table = 'tb_log_autenticacao';

    public $timestamps = false;

    protected $fillable = [
        'id_usuario',
        'id_tipo_evento',
        'ds_email',
        'ds_ip',
        'ds_user_agent',
        'ds_detalhe',
        'dt_evento',
    ];

    protected $casts = [
        'dt_evento' => 'datetime',
    ];

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_usuario');
    }

    public function tipoEvento(): BelongsTo
    {
        return $this->belongsTo(
            TipoEventoAutenticacao::class,
            'id_tipo_evento'
        );
    }
}
