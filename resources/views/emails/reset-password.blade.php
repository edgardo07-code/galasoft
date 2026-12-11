<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Restablece tu contraseña de GalaSoft</title>
</head>
<body style="margin:0;padding:0;background-color:#f7f5f2;color:#282321;font-family:Arial,Helvetica,sans-serif;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#f7f5f2;padding:32px 16px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:560px;background-color:#ffffff;border-radius:16px;padding:32px;">
                    <tr>
                        <td>
                            <p style="margin:0 0 8px;font-size:12px;font-weight:bold;letter-spacing:.12em;text-transform:uppercase;color:#8b6759;">GalaSoft</p>
                            <h1 style="margin:0 0 16px;font-size:26px;line-height:1.3;color:#282321;">Restablece tu contraseña</h1>
                            <p style="margin:0 0 16px;font-size:15px;line-height:1.6;color:#514843;">
                                Hola {{ $user->name }}, recibimos una solicitud para restablecer la contraseña de tu cuenta en <strong>{{ $user->empresa?->nombre_comercial ?? 'GalaSoft' }}</strong>.
                            </p>
                            <p style="margin:0 0 24px;font-size:15px;line-height:1.6;color:#514843;">
                                Usa el siguiente botón para crear una nueva contraseña. El enlace vence en {{ $expireMinutes }} minutos.
                            </p>
                            <p style="margin:0 0 24px;">
                                <a href="{{ $url }}" style="display:inline-block;background-color:#292321;color:#ffffff;text-decoration:none;font-size:15px;font-weight:bold;padding:14px 24px;border-radius:10px;">
                                    Crear nueva contraseña
                                </a>
                            </p>
                            <p style="margin:0 0 8px;font-size:13px;line-height:1.6;color:#67615d;">
                                Si el botón no funciona, copia y pega este enlace en tu navegador:
                            </p>
                            <p style="margin:0 0 24px;font-size:13px;line-height:1.6;word-break:break-all;">
                                <a href="{{ $url }}" style="color:#76564b;">{{ $url }}</a>
                            </p>
                            <p style="margin:0;font-size:13px;line-height:1.6;color:#67615d;">
                                Si no solicitaste este cambio, ignora este mensaje. Tu contraseña actual seguirá funcionando.
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
