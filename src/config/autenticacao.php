<?php

return [
    'login' => [
        'captcha_tentativas' => (int) env('LOGIN_CAPTCHA_TENTATIVAS', 3),
        'janela' => (int) env('LOGIN_TENTATIVAS_JANELA', 900),
    ],

    'mfa' => [
        'expiracao' => (int) env('MFA_EXPIRACAO', 120),
        'reenvio_intervalo' => (int) env('MFA_REENVIO_INTERVALO', 30),
        'max_tentativas' => (int) env('MFA_MAX_TENTATIVAS', 5),
        'max_envios' => (int) env('MFA_MAX_ENVIOS', 3),
        'janela_envios' => (int) env('MFA_JANELA_ENVIOS', 600),
        'sessao_expiracao' => (int) env('MFA_SESSAO_EXPIRACAO', 600),
        'max_attempts' => (int) env('MFA_SESSAO_MAX_ATTEMPTS', 15),
    ],

    'captcha' => [
        'site_key' => env('TURNSTILE_SITE_KEY'),
        'secret_key' => env('TURNSTILE_SECRET_KEY'),
        'hostname' => env('TURNSTILE_HOSTNAME'),
    ],
];
