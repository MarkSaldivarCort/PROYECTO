<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verificación de correo electrónico</title>
</head>

<body style="margin:0; padding:30px 12px; background:#ECEDEF; font-family:Arial, Helvetica, sans-serif; color:#333333;">

<table width="100%" cellpadding="0" cellspacing="0" border="0">
<tr>
<td align="center">

<table width="590" cellpadding="0" cellspacing="0" border="0"
       style="width:100%; max-width:590px; background:#ffffff;">

    <!-- Encabezado -->
    <tr>
        <td style="padding:27px 32px;">

            <p style="margin:0; color:#531333; font-size:19px; font-weight:bold; letter-spacing:.5px;">
                GESTIÓN DE PERSONAL
            </p>

            <p style="margin:6px 0 0; color:#777777; font-size:10px; letter-spacing:1px;">
                SISTEMA DE ADMINISTRACIÓN DE PERSONAL
            </p>

        </td>
    </tr>

    <tr>
        <td style="height:3px; background:#6F1D46; font-size:0;"></td>
    </tr>

    <!-- Contenido -->
    <tr>
        <td style="padding:38px 32px 35px;">

            <p style="margin:0 0 14px; color:#6F1D46; font-size:10px; font-weight:bold; letter-spacing:1.5px;">
                NOTIFICACIÓN DEL SISTEMA
            </p>

            <h1 style="margin:0 0 23px; color:#29252A; font-size:27px; line-height:1.3; font-weight:600;">
                Verificación de correo electrónico
            </h1>

            <p style="margin:0 0 17px; color:#555555; font-size:14px; line-height:1.8;">
                Se ha recibido una solicitud de registro en el
                Sistema de Gestión de Personal.
            </p>

            <p style="margin:0 0 25px; color:#555555; font-size:14px; line-height:1.8;">
                Para completar el proceso, es necesario confirmar
                la dirección de correo electrónico mediante el
                siguiente enlace.
            </p>

            <!-- Botón de verificación -->
            <table cellpadding="0" cellspacing="0" border="0"
                   style="margin:0 0 24px;">
                <tr>
                    <td bgcolor="#6F1D46" style="border-radius:3px;">

                        <a href="{{ $url }}"
                           style="display:inline-block; padding:16px 23px; color:#ffffff; text-decoration:none; font-size:12px; font-weight:bold; letter-spacing:.4px;">
                            CONFIRMAR CORREO ELECTRÓNICO 
                        </a>

                    </td>
                </tr>
            </table>

            <p style="margin:0 0 9px; color:#777777; font-size:11px; line-height:1.7;">
                Si el botón no funciona, copia y pega el siguiente
                enlace en tu navegador:
            </p>

            <p style="margin:0 0 25px; font-size:11px; line-height:1.7; word-break:break-all;">
                <a href="{{ $url }}" style="color:#6F1D46;">
                    {{ $url }}
                </a>
            </p>

            <div style="border-top:1px solid #E3E3E3; padding-top:19px;">

                <p style="margin:0; color:#777777; font-size:12px; line-height:1.7;">
                    Si no solicitaste el registro, puedes ignorar
                    este mensaje. No se realizará ninguna acción
                    sobre tu cuenta.
                </p>

            </div>

        </td>
    </tr>

    <!-- Pie -->
    <tr>
        <td style="padding:21px 32px; background:#F4F4F5; border-top:1px solid #E3E3E3;">

            <p style="margin:0; color:#531333; font-size:11px; font-weight:bold;">
                GESTIÓN DE PERSONAL
            </p>

            <p style="margin:7px 0 0; color:#777777; font-size:10px; line-height:1.6;">
                Mensaje automático del sistema.
                Este correo no recibe respuestas.
            </p>

        </td>
    </tr>

</table>

</td>
</tr>
</table>

</body>
</html>
