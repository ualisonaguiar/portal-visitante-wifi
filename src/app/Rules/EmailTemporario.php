<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\Log;

class EmailTemporario implements ValidationRule
{
    public function validate(
        string $attribute,
        mixed $value,
        Closure $fail
    ): void {

        $arquivos = [
            resource_path('data/disposable_email_blocklist.conf'),
            resource_path('data/disposable_email_custom.conf'),
        ];

        $dominiosBloqueados = [];

        foreach ($arquivos as $arquivo) {

            if (!is_readable($arquivo)) {
                Log::error('Lista de domínios indisponível: ' . $arquivo);
                $fail('Não foi possível validar o e-mail neste momento.');

                return;
            }

            $dominios = file(
                $arquivo,
                FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES
            );

            if ($dominios === false) {
                $fail('Não foi possível validar o e-mail neste momento.');
                return;
            }

            foreach ($dominios as $dominio) {
                $dominiosBloqueados[strtolower(trim($dominio))] = true;
            }
        }

        $email = strtolower(trim($value));

        $posicao = strrpos($email, '@');

        if ($posicao === false) {
            $fail('Informe um e-mail válido.');
            return;
        }

        $dominio = substr($email, $posicao + 1);

        $dominio = idn_to_ascii(
            $dominio,
            IDNA_DEFAULT,
            INTL_IDNA_VARIANT_UTS46
        );

        if ($dominio === false) {
            $fail('Informe um domínio de e-mail válido.');
            return;
        }

        while (str_contains($dominio, '.')) {
            if (isset($dominiosBloqueados[$dominio])) {
                $fail('Não é permitido utilizar e-mails temporários ou descartáveis. Informe um e-mail permanente.');
                return;
            }

            $dominio = substr(
                $dominio,
                strpos($dominio, '.') + 1
            );
        }
    }
}
