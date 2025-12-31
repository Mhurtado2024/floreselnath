<?php
/**
 * Función para enviar email de recuperación de contraseña
 */

require_once __DIR__ . '/email.php';

function enviarEmailRecuperacion($destinatario, $nombre_usuario, $reset_link) {
    // Configurar el asunto
    $asunto = "Recuperación de Contraseña - Terapias Elnath";

    // Crear el cuerpo del email en HTML
    $mensaje_html = "
    <!DOCTYPE html>
    <html lang='es'>
    <head>
        <meta charset='UTF-8'>
        <meta name='viewport' content='width=device-width, initial-scale=1.0'>
        <style>
            body {
                font-family: Arial, sans-serif;
                line-height: 1.6;
                color: #333;
                background-color: #f4f4f4;
                margin: 0;
                padding: 0;
            }
            .container {
                max-width: 600px;
                margin: 20px auto;
                background: white;
                border-radius: 10px;
                overflow: hidden;
                box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            }
            .header {
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                padding: 30px;
                text-align: center;
            }
            .header h1 {
                color: white;
                margin: 0;
                font-size: 24px;
            }
            .content {
                padding: 40px 30px;
            }
            .content p {
                margin: 0 0 15px 0;
            }
            .button {
                display: inline-block;
                padding: 15px 30px;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                color: white !important;
                text-decoration: none;
                border-radius: 5px;
                font-weight: bold;
                margin: 20px 0;
                text-align: center;
            }
            .button:hover {
                background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
            }
            .warning-box {
                background: #fff3cd;
                border-left: 4px solid #ffc107;
                padding: 15px;
                margin: 20px 0;
            }
            .footer {
                background: #f8f9fa;
                padding: 20px 30px;
                text-align: center;
                font-size: 12px;
                color: #6c757d;
            }
            .logo {
                max-width: 150px;
                margin-bottom: 10px;
            }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <h1>🔑 Recuperación de Contraseña</h1>
            </div>

            <div class='content'>
                <p>Hola <strong>" . htmlspecialchars($nombre_usuario) . "</strong>,</p>

                <p>Hemos recibido una solicitud para restablecer la contraseña de tu cuenta en <strong>Terapias Elnath</strong>.</p>

                <p>Si realizaste esta solicitud, haz click en el siguiente botón para crear una nueva contraseña:</p>

                <center>
                    <a href='" . $reset_link . "' class='button'>Restablecer mi contraseña</a>
                </center>

                <div class='warning-box'>
                    <strong>⚠️ Importante:</strong>
                    <ul style='margin: 10px 0 0 0; padding-left: 20px;'>
                        <li>Este enlace es válido por <strong>1 hora</strong></li>
                        <li>Solo puede usarse una vez</li>
                        <li>Si no solicitaste este cambio, ignora este correo</li>
                    </ul>
                </div>

                <p>Si el botón no funciona, copia y pega este enlace en tu navegador:</p>
                <p style='word-break: break-all; color: #667eea;'>" . $reset_link . "</p>

                <p style='margin-top: 30px;'>Si no solicitaste restablecer tu contraseña, puedes ignorar este correo de forma segura.</p>

                <p>Saludos,<br>
                <strong>Equipo de Terapias Elnath</strong></p>
            </div>

            <div class='footer'>
                <p><strong>Terapias Complementarias Elnath</strong></p>
                <p>Flores de Bach | Reiki | Geometría Sagrada</p>
                <p>Quilpué, Región de Valparaíso, Chile</p>
                <p>
                    <a href='https://floreselnath.cl' style='color: #667eea; text-decoration: none;'>www.floreselnath.cl</a> |
                    <a href='mailto:ventas@floreselnath.cl' style='color: #667eea; text-decoration: none;'>ventas@floreselnath.cl</a> |
                    <a href='https://wa.me/56946894771' style='color: #667eea; text-decoration: none;'>+56 9 4689 4771</a>
                </p>
                <p style='margin-top: 15px; color: #999; font-size: 11px;'>
                    Este es un correo automático, por favor no respondas a este mensaje.
                </p>
            </div>
        </div>
    </body>
    </html>
    ";

    // Versión en texto plano para clientes que no soporten HTML
    $mensaje_texto = "
Hola $nombre_usuario,

Hemos recibido una solicitud para restablecer la contraseña de tu cuenta en Terapias Elnath.

Si realizaste esta solicitud, visita el siguiente enlace para crear una nueva contraseña:
$reset_link

IMPORTANTE:
- Este enlace es válido por 1 hora
- Solo puede usarse una vez
- Si no solicitaste este cambio, ignora este correo

Si no solicitaste restablecer tu contraseña, puedes ignorar este correo de forma segura.

Saludos,
Equipo de Terapias Elnath

--
Terapias Complementarias Elnath
Flores de Bach | Reiki | Geometría Sagrada
Quilpué, Región de Valparaíso, Chile
www.floreselnath.cl | ventas@floreselnath.cl | +56 9 4689 4771

Este es un correo automático, por favor no respondas a este mensaje.
    ";

    // Enviar el email usando la función de config/email.php
    try {
        return enviarCorreo($destinatario, $asunto, $mensaje_html, true);
    } catch (Exception $e) {
        error_log("Error al enviar email de recuperación: " . $e->getMessage());
        return false;
    }
}
?>
