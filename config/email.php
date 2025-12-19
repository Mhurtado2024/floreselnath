<?php
/**
 * Configuración de correo electrónico
 *
 * IMPORTANTE: Debes configurar estos valores según tu servicio de correo
 */

// Configuración SMTP
define('SMTP_ENABLED', true);  // SMTP activado para envío real
define('SMTP_HOST', 'mail.floreselnath.cl');  // Servidor SMTP de tu hosting
define('SMTP_PORT', 465);  // Puerto SSL
define('SMTP_SECURE', 'ssl');  // SSL
define('SMTP_USERNAME', 'ventas@floreselnath.cl');  // Tu correo
define('SMTP_PASSWORD', 'flores.2025');  // Contraseña del correo

// Datos del remitente
define('EMAIL_FROM', 'ventas@floreselnath.cl');
define('EMAIL_FROM_NAME', 'Flores Elnath');

// Email de notificaciones para el administrador
define('EMAIL_ADMIN', 'ventas@floreselnath.cl');

// Modo desarrollo (simula envío sin realmente enviar)
define('EMAIL_DEV_MODE', false);  // Desactivado - los correos se enviarán realmente

/**
 * Envía un correo usando PHPMailer o mail() según configuración
 */
function enviarCorreo($destinatario, $asunto, $mensaje, $esHTML = true) {
    // Modo desarrollo: simular envío
    if (EMAIL_DEV_MODE) {
        return simularEnvioCorreo($destinatario, $asunto, $mensaje);
    }

    if (SMTP_ENABLED) {
        return enviarCorreoSMTP($destinatario, $asunto, $mensaje, $esHTML);
    } else {
        return enviarCorreoSimple($destinatario, $asunto, $mensaje, $esHTML);
    }
}

/**
 * Simula el envío de correo (para desarrollo)
 */
function simularEnvioCorreo($destinatario, $asunto, $mensaje) {
    $logDir = __DIR__ . '/../logs';
    if (!file_exists($logDir)) {
        mkdir($logDir, 0777, true);
    }

    $logFile = $logDir . '/emails.log';
    $timestamp = date('Y-m-d H:i:s');

    $logContent = "\n" . str_repeat('=', 80) . "\n";
    $logContent .= "[$timestamp] EMAIL SIMULADO\n";
    $logContent .= str_repeat('=', 80) . "\n";
    $logContent .= "Para: $destinatario\n";
    $logContent .= "Asunto: $asunto\n";
    $logContent .= "De: " . EMAIL_FROM_NAME . " <" . EMAIL_FROM . ">\n";
    $logContent .= str_repeat('-', 80) . "\n";
    $logContent .= strip_tags($mensaje) . "\n";
    $logContent .= str_repeat('=', 80) . "\n\n";

    file_put_contents($logFile, $logContent, FILE_APPEND);

    error_log("✓ Email simulado enviado a: $destinatario - Asunto: $asunto (Ver: logs/emails.log)");

    return true;
}

/**
 * Envía correo usando la función mail() de PHP
 */
function enviarCorreoSimple($destinatario, $asunto, $mensaje, $esHTML = true) {
    $headers = "From: " . EMAIL_FROM_NAME . " <" . EMAIL_FROM . ">\r\n";
    $headers .= "Reply-To: " . EMAIL_FROM . "\r\n";
    $headers .= "X-Mailer: PHP/" . phpversion() . "\r\n";

    if ($esHTML) {
        $headers .= "MIME-Version: 1.0\r\n";
        $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
    }

    try {
        $resultado = mail($destinatario, $asunto, $mensaje, $headers);

        if ($resultado) {
            error_log("Correo enviado a: $destinatario - Asunto: $asunto");
            return true;
        } else {
            error_log("Error al enviar correo a: $destinatario");
            return false;
        }
    } catch (Exception $e) {
        error_log("Error al enviar correo: " . $e->getMessage());
        return false;
    }
}

/**
 * Envía correo usando PHPMailer con SMTP
 * Requiere instalar PHPMailer: composer require phpmailer/phpmailer
 */
function enviarCorreoSMTP($destinatario, $asunto, $mensaje, $esHTML = true) {
    // Verificar si PHPMailer está instalado
    if (!file_exists(__DIR__ . '/../vendor/autoload.php')) {
        error_log("PHPMailer no está instalado. Usa: composer require phpmailer/phpmailer");
        return false;
    }

    require_once __DIR__ . '/../vendor/autoload.php';

    $mail = new \PHPMailer\PHPMailer\PHPMailer(true);

    try {
        // Configuración del servidor SMTP
        $mail->isSMTP();
        $mail->Host       = SMTP_HOST;
        $mail->SMTPAuth   = true;
        $mail->Username   = SMTP_USERNAME;
        $mail->Password   = SMTP_PASSWORD;
        $mail->SMTPSecure = SMTP_SECURE;
        $mail->Port       = SMTP_PORT;
        $mail->CharSet    = 'UTF-8';

        // Remitente
        $mail->setFrom(EMAIL_FROM, EMAIL_FROM_NAME);

        // Destinatario
        $mail->addAddress($destinatario);

        // Contenido
        $mail->isHTML($esHTML);
        $mail->Subject = $asunto;
        $mail->Body    = $mensaje;

        if ($esHTML) {
            $mail->AltBody = strip_tags($mensaje);
        }

        $mail->send();
        error_log("Correo SMTP enviado a: $destinatario");
        return true;

    } catch (\Exception $e) {
        error_log("Error al enviar correo SMTP: {$mail->ErrorInfo}");
        return false;
    }
}

/**
 * Plantilla HTML para correos de pedido
 */
function generarEmailPedido($nombreCliente, $numeroPedido, $items, $subtotal, $costoEnvio, $total, $tipoEntrega) {
    $itemsHTML = '';
    foreach ($items as $item) {
        // Calcular cantidad y subtotal según estructura del carrito
        $cantidad = isset($item['cantidad']) ? $item['cantidad'] : $item['cantidad_items'];
        $subtotalItem = isset($item['subtotal']) ? $item['subtotal'] : ($item['precio_unitario'] * $item['cantidad_items']);

        $itemsHTML .= "
        <tr>
            <td style='padding: 10px; border-bottom: 1px solid #eee;'>{$item['nombre']}</td>
            <td style='padding: 10px; border-bottom: 1px solid #eee; text-align: center;'>{$cantidad}</td>
            <td style='padding: 10px; border-bottom: 1px solid #eee; text-align: right;'>$" . number_format($item['precio_unitario'], 0, ',', '.') . "</td>
            <td style='padding: 10px; border-bottom: 1px solid #eee; text-align: right;'>$" . number_format($subtotalItem, 0, ',', '.') . "</td>
        </tr>";
    }

    $entregaTexto = $tipoEntrega === 'domicilio' ? 'Envío a domicilio' : 'Retiro en punto';

    return "
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset='UTF-8'>
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
            .container { max-width: 600px; margin: 0 auto; padding: 20px; }
            .header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 30px; text-align: center; border-radius: 10px 10px 0 0; }
            .content { background: white; padding: 30px; border: 1px solid #ddd; }
            .footer { background: #f8f9fa; padding: 20px; text-align: center; font-size: 0.9em; color: #666; border-radius: 0 0 10px 10px; }
            table { width: 100%; border-collapse: collapse; margin: 20px 0; }
            .total-row { background: #f8f9fa; font-weight: bold; }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <h1>¡Pedido Confirmado!</h1>
                <p>Gracias por tu compra en Flores Elnath</p>
            </div>

            <div class='content'>
                <p>Hola <strong>{$nombreCliente}</strong>,</p>

                <p>Tu pedido ha sido recibido exitosamente y está siendo procesado.</p>

                <div style='background: #f8f9fa; padding: 15px; border-radius: 8px; margin: 20px 0;'>
                    <strong>Número de Pedido:</strong> {$numeroPedido}<br>
                    <strong>Tipo de entrega:</strong> {$entregaTexto}
                </div>

                <h3>Detalle del Pedido:</h3>
                <table>
                    <thead>
                        <tr style='background: #667eea; color: white;'>
                            <th style='padding: 10px; text-align: left;'>Producto</th>
                            <th style='padding: 10px; text-align: center;'>Cantidad</th>
                            <th style='padding: 10px; text-align: right;'>Precio</th>
                            <th style='padding: 10px; text-align: right;'>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        {$itemsHTML}
                        <tr>
                            <td colspan='3' style='padding: 10px; text-align: right;'><strong>Subtotal:</strong></td>
                            <td style='padding: 10px; text-align: right;'>$" . number_format($subtotal, 0, ',', '.') . "</td>
                        </tr>
                        <tr>
                            <td colspan='3' style='padding: 10px; text-align: right;'><strong>Envío:</strong></td>
                            <td style='padding: 10px; text-align: right;'>$" . number_format($costoEnvio, 0, ',', '.') . "</td>
                        </tr>
                        <tr class='total-row'>
                            <td colspan='3' style='padding: 15px; text-align: right; font-size: 1.2em;'><strong>TOTAL:</strong></td>
                            <td style='padding: 15px; text-align: right; font-size: 1.2em;'><strong>$" . number_format($total, 0, ',', '.') . "</strong></td>
                        </tr>
                    </tbody>
                </table>

                <div style='background: #fff3cd; padding: 15px; border-radius: 8px; margin: 20px 0; border-left: 4px solid #ffc107;'>
                    <strong>Próximos pasos:</strong><br>
                    Nos pondremos en contacto contigo pronto para coordinar el pago y la entrega de tu pedido.
                </div>

                <p>Si tienes alguna pregunta, no dudes en contactarnos:</p>
                <ul>
                    <li>📞 WhatsApp: +56946894771</li>
                    <li>📧 Email: contacto@floreselnath.cl</li>
                    <li>📷 Instagram: @floreselnath</li>
                </ul>
            </div>

            <div class='footer'>
                <p>&copy; 2025 Flores Elnath - Todos los derechos reservados</p>
                <p>Este es un correo automático, por favor no respondas a este mensaje.</p>
            </div>
        </div>
    </body>
    </html>
    ";
}
?>
