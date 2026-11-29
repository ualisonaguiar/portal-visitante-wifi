<?php

namespace App\Utils;

class EmailUtils
{
    private const DOMINIOS_GMAIL = [
        'gmail.com',
        'googlemail.com',
    ];

    private const DOMINIOS_MICROSOFT = [
        'outlook.com',
        'hotmail.com',
        'live.com',
        'msn.com',
    ];

    private const DOMINIOS_PROTON = [
        'proton.me',
        'protonmail.com',
        'protonmail.ch',
        'pm.me',
    ];

    private const DOMINIOS_FASTMAIL = [
        'fastmail.com',
        'fastmail.fm',
    ];

    public static function normalizar(string $email): string
    {
        $email = strtolower(trim($email));

        $posicao = strrpos($email, '@');

        if ($posicao === false) {
            return $email;
        }

        $usuario = substr($email, 0, $posicao);
        $dominio = substr($email, $posicao + 1);

        // Gmail
        if (in_array($dominio, self::DOMINIOS_GMAIL, true)) {
            $usuario = self::removerAlias($usuario);
            $usuario = str_replace('.', '', $usuario);
            $dominio = 'gmail.com';
        }

        // Microsoft
        elseif (in_array($dominio, self::DOMINIOS_MICROSOFT, true)) {
            $usuario = self::removerAlias($usuario);
        }

        // Proton Mail
        elseif (in_array($dominio, self::DOMINIOS_PROTON, true)) {
            $usuario = self::removerAlias($usuario);
            $usuario = str_replace(
                ['.', '-', '_'],
                '',
                $usuario
            );
        }

        // Fastmail
        elseif (in_array($dominio, self::DOMINIOS_FASTMAIL, true)) {

            $usuario = self::removerAlias($usuario);
        }

        return $usuario . '@' . $dominio;
    }

    private static function removerAlias(string $usuario): string
    {
        return explode('+', $usuario, 2)[0];
    }
}
