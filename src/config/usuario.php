<?php

return [
    'confirmacao' => [
        'expiracao' => (int) env('CADASTRO_CONFIRMACAO_EXPIRACAO', 60),
        'metrica' => env('CADASTRO_CONFIRMACAO_EXPIRACAO_METRICA', 'Minutos'),
    ],

    'recuperacao_senha' => [
        'intervalo' => (int) env('RECUPERACAO_SENHA_THROTTLE', 60),
        'max_tentativas' => (int) env('RECUPERACAO_SENHA_MAX_TENTATIVAS', 3),
        'janela' => (int) env('RECUPERACAO_SENHA_JANELA', 3600),
    ],
];
