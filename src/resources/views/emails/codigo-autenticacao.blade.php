<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Código de autenticação</title>
</head>

<body style="margin: 0; padding: 0; background-color: #f1f5f9; font-family: Arial, Helvetica, sans-serif; color: #344054;">

    <table width="100%" cellpadding="0" cellspacing="0" border="0" role="presentation">
        <tr>
            <td align="center" style="padding: 40px 15px;">

                <table width="100%" cellpadding="0" cellspacing="0" border="0" role="presentation" style="max-width: 600px;">
                    <tr>
                        <td align="center" style="background-color: #1351b4; padding: 25px; border-radius: 12px 12px 0 0;">

                            <h2 style="margin: 0; color: #ffffff; font-size: 22px;">
                                {{ config('app.name') }}
                            </h2>

                        </td>
                    </tr>

                    <tr>
                        <td style="background-color: #ffffff; padding: 35px; border-radius: 0 0 12px 12px; font-size: 15px; line-height: 1.7;">
                            <h1 style="font-size: 24px; color: #172b4d; margin: 0 0 25px;">Código de autenticação</h1>
                            <p>Olá, <strong>{{ $nome }}</strong>!</p>

                            <p>
                                Recebemos uma solicitação de autenticação
                                no <strong>{{ config('app.name') }}</strong>.
                            </p>
                            <p>Para concluir sua autenticação, informe o código de segurança abaixo:</p>

                            <table width="100%" cellpadding="0" cellspacing="0" role="presentation">
                                <tr>
                                    <td align="center" style="padding: 25px 0;">
                                        <div style="background-color: #eef4ff; padding: 20px; border: 1px solid #c9dbff; border-radius: 8px;">
                                            <strong style="font-size: 38px; letter-spacing: 8px; color: #1351b4;">{{ $codigo }}</strong>
                                        </div>
                                    </td>
                                </tr>
                            </table>

                            <p>
                                Este código é válido por até
                                <strong>
                                    {{ config('autenticacao.mfa.expiracao') / 60 }} minutos
                                </strong>
                                e poderá ser utilizado uma única vez.
                            </p>
                            <p>Por segurança, não compartilhe este código com outras pessoas.</p>
                            <p>Caso não tenha solicitado esta autenticação, desconsidere esta mensagem.</p>
                            <p>Atenciosamente,</p>
                            <p>
                                <strong style="color: #1351b4;">{{ config('empresa.sigla') }}</strong>
                                <br>
                                {{ config('empresa.nome') }}
                            </p>
                        </td>
                    </tr>

                    <tr>
                        <td align="center" style="padding: 25px 15px; font-size: 12px; color: #64748b;">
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
