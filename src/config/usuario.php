<?php

return [
    'confirmacao' => [
        'expiracao' => (int) env('CADASTRO_CONFIRMACAO_EXPIRACAO', 60),
        'metrica' => env('CADASTRO_CONFIRMACAO_EXPIRACAO_METRICA', 'Minutos'),
    ],
];
