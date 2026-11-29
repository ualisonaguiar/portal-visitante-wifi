<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recuperação de senha</title>
</head>

<body style="margin: 0; padding: 0; background-color: #f1f5f9; font-family: Arial, Helvetica, sans-serif; color: #344054;">

    <table width="100%" cellpadding="0" cellspacing="0" border="0" role="presentation">
        <tr>
            <td align="center" style="padding: 40px 15px;">
                <table width="100%" cellpadding="0" cellspacing="0" border="0" role="presentation" style="max-width: 600px;">
                    <tr>
                        <td align="center" style="background-color: #1351b4; padding: 25px; border-radius: 12px 12px 0 0;">
                            <h2 style="margin: 0; color: #ffffff; font-size: 22px;">{{ config('app.name') }}</h2>
                        </td>
                    </tr>

                    <tr>
                        <td style="background-color: #ffffff; padding: 35px; border-radius: 0 0 12px 12px; font-size: 15px; line-height: 1.7;">
                            <h1 style="font-size: 24px; color: #172b4d; margin: 0 0 25px;">Recuperação de senha</h1>
                            <p>Olá, <strong>{{ $nome }}</strong>!</p>
                            <p>Recebemos uma solicitação para alteração da senha da sua conta no <strong>{{ config('app.name') }}</strong>.</p>
                            <p>Para cadastrar uma nova senha, clique no botão abaixo:</p>

                            <table width="100%" cellpadding="0" cellspacing="0" border="0" role="presentation">
                                <tr>
                                    <td align="center" style="padding: 25px 0;">
                                        <a href="{{ $urlRecuperacao }}" style="display: inline-block; background-color: #1351b4; color: #ffffff; padding: 14px 32px; border-radius: 8px; text-decoration: none; font-size: 16px; font-weight: bold;">
                                            Redefinir senha
                                        </a>
                                    </td>
                                </tr>
                            </table>

                            <div style="background-color: #eef4ff; border-left: 4px solid #1351b4; padding: 14px 18px; margin: 15px 0 25px;">
                                Este link é válido por
                                <strong>{{ config('auth.passwords.users.expire') }} minutos</strong>
                                e poderá ser utilizado uma única vez.
                            </div>

                            <p>Caso não tenha solicitado a alteração da senha, desconsidere esta mensagem. Sua senha atual permanecerá inalterada.</p>
                            <p style="margin-top: 30px;">Atenciosamente,</p>
                            <p>
                                <strong style="color: #1351b4;">{{ config('empresa.sigla') }}</strong>
                                <br>
                                {{ config('empresa.nome') }}
                            </p>
                        </td>
                    </tr>

                    <tr>
                        <td align="center" style="padding: 25px 15px; font-size: 12px; color: #64748b; line-height: 1.6;">
                            <p>Esta é uma mensagem automática. Por favor, não responda a este e-mail.</p>
                            <p>&copy; {{ date('Y') }} - {{ config('empresa.sigla') }}</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>

</html>
