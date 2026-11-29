<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Client\ConnectionException;

class CaptchaService
{
    public function validar(?string $token): bool
    {
        $secret = config('autenticacao.captcha.secret_key');

        if (!$token || !$secret) {
            return false;
        }

        try {
            $response = Http::asForm()
                ->timeout(10)
                ->post(
                    'https://challenges.cloudflare.com/turnstile/v0/siteverify',
                    [
                        'secret' => $secret,
                        'response' => $token,
                    ]
                );

            if (!$response->successful()) {
                return false;
            }

            if ($response->json('success') !== true) {
                return false;
            }

            if (app()->environment('local') && $secret === '1x0000000000000000000000000000000AA') {
                return true;
            }

            return filled(config('autenticacao.captcha.hostname'))
                && $response->json('hostname') === config('autenticacao.captcha.hostname')
                && $response->json('action') === 'login';
        } catch (ConnectionException $exception) {
            Log::warning('Falha na comunicação com o Cloudflare Turnstile.');
            return false;
        }
    }
}
