<?php
header('Content-Type: application/json');
require_once '../config/database.php';
require_once '../config/email.php';

try {
    // Leer datos del formulario
    $input = json_decode(file_get_contents('php://input'), true);

    // Validar datos obligatorios
    if (empty($input['nombre']) || empty($input['email']) || empty($input['telefono']) || empty($input['asunto']) || empty($input['mensaje'])) {
        throw new Exception('Faltan datos obligatorios');
    }

    // Validar formato de email
    if (!filter_var($input['email'], FILTER_VALIDATE_EMAIL)) {
        throw new Exception('Email inválido');
    }

    $nombre = trim($input['nombre']);
    $email = trim($input['email']);
    $telefono = trim($input['telefono']);
    $asunto = trim($input['asunto']);
    $mensaje = trim($input['mensaje']);

    // Mapear asunto a texto legible
    $asuntos = [
        'consulta-general' => 'Consulta General',
        'terapias' => 'Información sobre Terapias',
        'productos' => 'Consulta sobre Productos',
        'reservas' => 'Reservas y Horarios',
        'otro' => 'Otro'
    ];
    $asuntoTexto = $asuntos[$asunto] ?? 'Otro';

    // Enviar email al administrador
    enviarEmailContactoAdmin($nombre, $email, $telefono, $asuntoTexto, $mensaje);

    // Enviar email de confirmación al cliente
    enviarEmailContactoCliente($email, $nombre, $asuntoTexto);

    echo json_encode([
        'success' => true,
        'message' => 'Mensaje enviado exitosamente'
    ]);

} catch (Exception $e) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}

/**
 * Envía el mensaje de contacto al administrador
 */
function enviarEmailContactoAdmin($nombre, $email, $telefono, $asunto, $mensaje) {
    $asuntoEmail = "Nuevo Mensaje de Contacto - $asunto - Terapias Elnath";

    $mensajeHTML = "
    <html>
    <head>
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
            .container { max-width: 600px; margin: 0 auto; padding: 20px; }
            .header { background: linear-gradient(135deg, #4a5d23 0%, #6b8e23 100%); color: white; padding: 30px; text-align: center; border-radius: 10px 10px 0 0; }
            .content { background: #f9f9f9; padding: 30px; border-radius: 0 0 10px 10px; }
            .info-box { background: white; padding: 20px; margin: 20px 0; border-radius: 8px; border-left: 4px solid #4a5d23; }
            .mensaje-box { background: #f0f7ff; padding: 20px; border-radius: 8px; border-left: 4px solid #2196f3; margin: 20px 0; }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <h1>Nuevo Mensaje de Contacto</h1>
            </div>
            <div class='content'>
                <div class='info-box'>
                    <p><strong>Nombre:</strong> $nombre</p>
                    <p><strong>Email:</strong> <a href='mailto:$email'>$email</a></p>
                    <p><strong>Teléfono:</strong> <a href='tel:$telefono'>$telefono</a></p>
                    <p><strong>Asunto:</strong> $asunto</p>
                </div>

                <div class='mensaje-box'>
                    <h3 style='color: #1976d2; margin-top: 0;'>Mensaje:</h3>
                    <p style='white-space: pre-wrap;'>$mensaje</p>
                </div>

                <div style='background: #fff3cd; padding: 15px; border-radius: 8px; border-left: 4px solid #ffc107; margin: 20px 0;'>
                    <p style='margin: 0; color: #856404;'><strong>Acción requerida:</strong> Responder al cliente lo antes posible.</p>
                </div>

                <p style='text-align: center; margin-top: 30px;'>
                    <a href='mailto:$email?subject=Re: $asunto' style='display: inline-block; padding: 12px 30px; background: #4a5d23; color: white; text-decoration: none; border-radius: 5px;'>Responder Email</a>
                </p>
            </div>
        </div>
    </body>
    </html>
    ";

    // Enviar a ambos correos de administración
    $resultado = enviarCorreo([EMAIL_ADMIN, EMAIL_ADMIN_ADICIONAL], $asuntoEmail, $mensajeHTML, true);

    if ($resultado) {
        error_log("Email de contacto enviado a admin desde: $email");
    } else {
        error_log("Error al enviar email de contacto a admin desde: $email");
    }

    return $resultado;
}

/**
 * Envía email de confirmación al cliente
 */
function enviarEmailContactoCliente($email, $nombre, $asunto) {
    $asuntoEmail = "Hemos recibido tu mensaje - Terapias Elnath";

    $mensaje = "
    <html>
    <head>
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
            .container { max-width: 600px; margin: 0 auto; padding: 20px; }
            .header { background: linear-gradient(135deg, #4a5d23 0%, #6b8e23 100%); color: white; padding: 30px; text-align: center; border-radius: 10px 10px 0 0; }
            .content { background: #f9f9f9; padding: 30px; border-radius: 0 0 10px 10px; }
            .info-box { background: white; padding: 20px; margin: 20px 0; border-radius: 8px; border-left: 4px solid #4a5d23; }
            .footer { text-align: center; margin-top: 30px; color: #666; font-size: 14px; }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <h1>¡Gracias por contactarnos!</h1>
                <p>Hemos recibido tu mensaje</p>
            </div>
            <div class='content'>
                <p>Estimado/a <strong>$nombre</strong>,</p>
                <p>Hemos recibido tu mensaje sobre <strong>$asunto</strong> y te responderemos a la brevedad.</p>

                <div class='info-box'>
                    <h3 style='color: #4a5d23; margin-top: 0;'>¿Qué sigue?</h3>
                    <p>Nuestro equipo revisará tu mensaje y te contactaremos en las próximas 24 horas.</p>
                    <p>Si tu consulta es urgente, puedes comunicarte directamente con nosotros:</p>
                    <p><strong>Teléfono:</strong> +56 9 4689 4771<br>
                    <strong>WhatsApp:</strong> <a href='https://wa.me/56946894771'>+56 9 4689 4771</a></p>
                </div>

                <div class='footer'>
                    <p>Este es un correo automático, por favor no respondas a este mensaje.</p>
                    <p>&copy; " . date('Y') . " Terapias Elnath - Terapias Complementarias</p>
                </div>
            </div>
        </div>
    </body>
    </html>
    ";

    $resultado = enviarCorreo($email, $asuntoEmail, $mensaje, true);

    if ($resultado) {
        error_log("Email de confirmación de contacto enviado a: $email");
    } else {
        error_log("Error al enviar email de confirmación de contacto a: $email");
    }

    return $resultado;
}
?>
