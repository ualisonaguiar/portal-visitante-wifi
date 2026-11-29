<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmação de cadastro</title>
</head>

<body style="margin: 0; padding: 0; background-color: #f1f5f9; font-family: Arial, Helvetica, sans-serif; color: #344054;">

    <table width="100%" cellpadding="0" cellspacing="0" border="0" role="presentation">
        <tr>
            <td align="center" style="padding: 40px 15px;">

                <table width="100%" cellpadding="0" cellspacing="0" border="0" role="presentation"
                    style="max-width: 600px;">
                    <!-- Cabeçalho -->
                    <tr>
                        <td align="center"
                            style="background-color: #1351b4; padding: 25px; border-radius: 12px 12px 0 0;">

                            <h2 style="margin: 0; color: #ffffff; font-size: 22px;">
                                {{ config('app.name') }}
                            </h2>

                        </td>
                    </tr>

                    <!-- Conteúdo -->
                    <tr>
                        <td style="background-color: #ffffff; padding: 35px; border-radius: 0 0 12px 12px; font-size: 15px; line-height: 1.7;">
                            <h1 style="font-size: 24px; color: #172b4d; margin: 0 0 25px;">Confirmação de cadastro</h1>

                            <p>Olá, <strong>{{ $nome }}</strong>!</p>
                            <p>Seu cadastro no <strong>{{ config('app.name') }}</strong> foi realizado com sucesso.</p>
                            <p>Para confirmar seu endereço de e-mail e ativar sua conta, clique no botão abaixo: </p>

                            <!-- Botão de confirmação -->
                            <table width="100%" cellpadding="0" cellspacing="0" border="0" role="presentation">
                                <tr>
                                    <td align="center" style="padding: 25px 0;">
                                        <a href="{{ $urlConfirmacao }}" style="display: inline-block; background-color: #1351b4; color: #ffffff; padding: 14px 32px; border-radius: 8px; text-decoration: none; font-size: 16px; font-weight: bold;">
                                            Confirmar cadastro
                                        </a>
                                    </td>
                                </tr>
                            </table>

                            <!-- Prazo de validade -->
                            <div style="background-color: #eef4ff; border-left: 4px solid #1351b4; padding: 14px 18px; margin: 15px 0 25px;">
                                Este link é válido por <strong>{{ config('usuario.confirmacao.expiracao') }} {{ config('usuario.confirmacao.metrica') }}</strong>.
                            </div>

                            <p>Caso não tenha solicitado esse cadastro, desconsidere esta mensagem.</p>
                            <p style="margin-top: 30px; margin-bottom: 0;">Atenciosamente,</p>
                            <p style="margin-top: 10px;">
                                <strong style="color: #1351b4;">{{ config('empresa.sigla') }}</strong>
                                <br>
                                {{ config('empresa.nome') }}
                            </p>

                            <hr style="border: 0; border-top: 1px solid #e2e8f0; margin: 25px 0;">

                            <!-- Link alternativo -->
                            <p style="font-size: 12px; color: #64748b;"> Caso o botão de confirmação não funcione, copie e cole o endereço abaixo no navegador:</p>
                            <p style="font-size: 12px; word-break: break-all;">
                                <a href="{{ $urlConfirmacao }}" style="color: #1351b4;">{{ $urlConfirmacao }}</a>
                            </p>

                        </td>
                    </tr>

                    <!-- Rodapé -->
                    <tr>
                        <td align="center"
                            style="padding: 25px 15px; font-size: 12px; color: #64748b; line-height: 1.6;">
                            <p style="margin: 0 0 10px;">Esta é uma mensagem automática. Por favor, não responda a este e-mail.</p>
                            <p style="margin: 0;">&copy; {{ date('Y') }} - {{ config('empresa.sigla') }}</p>
                            <p style="margin: 0;">{{ config('empresa.nome') }}</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>

</html>
