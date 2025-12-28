<?php
header('Content-Type: application/json');
require_once '../config/database.php';
require_once '../config/email.php';
require_once '../config/mercadopago.php';

try {
    // Leer datos de la reserva
    $input = json_decode(file_get_contents('php://input'), true);

    // Validar datos obligatorios
    if (empty($input['nombre']) || empty($input['email']) || empty($input['telefono']) || empty($input['modalidad'])) {
        throw new Exception('Faltan datos obligatorios');
    }

    if (empty($input['terapia_id']) || empty($input['terapia_nombre']) || empty($input['terapia_precio'])) {
        throw new Exception('Datos de terapia inválidos');
    }

    if (empty($input['metodo_pago'])) {
        throw new Exception('Debe seleccionar un método de pago');
    }

    $pdo = getDBConnection();
    $pdo->beginTransaction();

    // Generar número de reserva único
    $numeroReserva = 'RES-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -6));

    $total = floatval($input['terapia_precio']);
    $metodoPago = $input['metodo_pago'];

    // Insertar reserva en la tabla de pedidos
    $stmt = $pdo->prepare("
        INSERT INTO pedidos (
            numero_pedido, nombre_cliente, email_cliente, telefono_cliente,
            tipo_entrega, subtotal, total, metodo_pago, estado, estado_pago, notas
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'pendiente', 'pendiente', ?)
    ");

    $notasCompletas = "RESERVA DE TERAPIA\n";
    $notasCompletas .= "Terapia: " . $input['terapia_nombre'] . "\n";
    $notasCompletas .= "Modalidad: " . ucfirst($input['modalidad']) . "\n";
    $notasCompletas .= "Fecha y hora: A COORDINAR\n";
    if (!empty($input['notas'])) {
        $notasCompletas .= "Notas del cliente: " . $input['notas'];
    }

    $stmt->execute([
        $numeroReserva,
        $input['nombre'],
        $input['email'],
        $input['telefono'],
        'servicio_' . $input['modalidad'], // Tipo de entrega especial para servicios
        $total,
        $total,
        $metodoPago,
        $notasCompletas
    ]);

    $reservaId = $pdo->lastInsertId();

    // Insertar detalle de la reserva
    $stmtDetalle = $pdo->prepare("
        INSERT INTO detalle_pedidos (
            pedido_id, producto_id, nombre_producto, cantidad, precio_unitario, subtotal
        ) VALUES (?, ?, ?, ?, ?, ?)
    ");

    $stmtDetalle->execute([
        $reservaId,
        $input['terapia_id'],
        $input['terapia_nombre'] . ' - Sesión de 1 hora',
        1,
        $total,
        $total
    ]);

    $pdo->commit();

    error_log("Reserva creada: $numeroReserva - Método: $metodoPago");

    // Si es transferencia, enviar emails inmediatamente
    if ($metodoPago === 'transferencia') {
        enviarEmailReservaCliente(
            $input['email'],
            $input['nombre'],
            $numeroReserva,
            $input['terapia_nombre'],
            $input['modalidad'],
            $total,
            $input['notas'] ?? '',
            'transferencia'
        );

        enviarEmailReservaAdmin(
            $numeroReserva,
            $input['nombre'],
            $input['terapia_nombre'],
            $input['modalidad'],
            $total,
            $input['telefono'],
            $input['email'],
            $input['notas'] ?? ''
        );

        error_log("Emails enviados para reserva con transferencia: $numeroReserva");

        echo json_encode([
            'success' => true,
            'message' => 'Reserva creada exitosamente',
            'numero_reserva' => $numeroReserva,
            'metodo_pago' => 'transferencia'
        ]);
        exit;
    }

    // Si es Mercado Pago, crear preferencia y redirigir
    if ($metodoPago === 'mercadopago') {
        $mp = new MercadoPagoConfig();

        $items = [[
            'title' => $input['terapia_nombre'] . ' - Sesión de 1 hora',
            'quantity' => 1,
            'unit_price' => $total
        ]];

        $preference = $mp->crearPreferencia(
            $items,
            $numeroReserva,
            $input['nombre'],
            $input['email'],
            $input['telefono']
        );

        if ($preference && isset($preference['init_point'])) {
            error_log("Preferencia MP creada para reserva: $numeroReserva");

            echo json_encode([
                'success' => true,
                'message' => 'Reserva creada, redirigiendo a Mercado Pago',
                'numero_reserva' => $numeroReserva,
                'metodo_pago' => 'mercadopago',
                'redirect_url' => $preference['init_point']
            ]);
            exit;
        } else {
            throw new Exception('Error al crear preferencia de Mercado Pago');
        }
    }

} catch (Exception $e) {
    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }

    error_log("Error en procesar_reserva_pago.php: " . $e->getMessage());

    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}

/**
 * Enviar email de confirmación al cliente
 */
function enviarEmailReservaCliente($email, $nombre, $numeroReserva, $terapia, $modalidad, $total, $notas, $metodoPago = 'mercadopago') {
    $asunto = "Reserva Confirmada - $terapia - Terapias Elnath";

    $mensajeMetodoPago = '';
    if ($metodoPago === 'transferencia') {
        $mensajeMetodoPago = "
        <div style='background: #fff3cd; padding: 20px; border-radius: 8px; margin: 20px 0; border-left: 4px solid #ffc107;'>
            <h3 style='margin-top: 0; color: #856404;'>📋 Instrucciones de Pago</h3>
            <p><strong>Por favor, realiza la transferencia a la siguiente cuenta:</strong></p>
            <div style='background: white; padding: 15px; border-radius: 5px; margin: 15px 0;'>
                <p style='margin: 5px 0;'><strong>Titular:</strong> Carla Mabel Westermayer Rojas</p>
                <p style='margin: 5px 0;'><strong>RUT:</strong> 16.710.890-3</p>
                <p style='margin: 5px 0;'><strong>Banco:</strong> Banco Santander</p>
                <p style='margin: 5px 0;'><strong>Tipo:</strong> Cuenta Corriente</p>
                <p style='margin: 5px 0;'><strong>Número:</strong> 0-000-83-37231-1</p>
                <p style='margin: 5px 0;'><strong>Monto:</strong> \$" . number_format($total, 0, ',', '.') . "</p>
            </div>
            <p><strong>⚠️ Importante:</strong></p>
            <ul style='margin: 10px 0; padding-left: 20px;'>
                <li>Después de realizar la transferencia, envía el comprobante por WhatsApp al <strong>+56 9 4689 4771</strong></li>
                <li>Indica tu nombre y número de reserva: <strong>{$numeroReserva}</strong></li>
                <li>Te contactaremos en 24 horas para coordinar tu sesión</li>
            </ul>
        </div>";
    } else {
        $mensajeMetodoPago = "
        <div style='background: #e8f5e9; padding: 15px; border-radius: 8px; margin: 20px 0; border-left: 4px solid #4caf50;'>
            <strong>✅ Pago procesado con Mercado Pago</strong><br>
            Tu pago ha sido procesado exitosamente. Te contactaremos en 24 horas para coordinar tu sesión.
        </div>";
    }

    $mensaje = "
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset='UTF-8'>
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
            .container { max-width: 600px; margin: 0 auto; padding: 20px; }
            .header { background: linear-gradient(135deg, #4a5d23 0%, #6b8e23 100%); color: white; padding: 30px; text-align: center; border-radius: 10px 10px 0 0; }
            .content { background: white; padding: 30px; border: 1px solid #ddd; }
            .footer { background: #f8f9fa; padding: 20px; text-align: center; font-size: 0.9em; color: #666; border-radius: 0 0 10px 10px; }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <h1>¡Reserva Confirmada!</h1>
                <p>Tu sesión de $terapia ha sido reservada</p>
            </div>

            <div class='content'>
                <p>Hola <strong>$nombre</strong>,</p>

                <p>Tu reserva ha sido recibida exitosamente.</p>

                <div style='background: #f8f9fa; padding: 15px; border-radius: 8px; margin: 20px 0;'>
                    <strong>Número de Reserva:</strong> $numeroReserva<br>
                    <strong>Terapia:</strong> $terapia<br>
                    <strong>Modalidad:</strong> " . ucfirst($modalidad) . "<br>
                    <strong>Inversión:</strong> \$" . number_format($total, 0, ',', '.') . " CLP
                </div>

                $mensajeMetodoPago

                <h3>Próximos pasos:</h3>
                <ol>
                    <li>Confirma tu pago (si elegiste transferencia)</li>
                    <li>Nos contactaremos contigo en las próximas 24 horas</li>
                    <li>Coordinaremos juntos la fecha y hora de tu sesión</li>
                </ol>

                <p>Si tienes alguna pregunta, contáctanos:</p>
                <ul>
                    <li>📞 WhatsApp: +56946894771</li>
                    <li>📧 Email: ventas@floreselnath.cl</li>
                    <li>📷 Instagram: @floreselnath</li>
                </ul>
            </div>

            <div class='footer'>
                <p>&copy; 2025 Terapias Elnath - Todos los derechos reservados</p>
                <p>Este es un correo automático, por favor no respondas a este mensaje.</p>
            </div>
        </div>
    </body>
    </html>
    ";

    $resultado = enviarCorreo($email, $asunto, $mensaje, true);

    if ($resultado) {
        error_log("Email de confirmación enviado a cliente: $email - Reserva: $numeroReserva");
    } else {
        error_log("Error al enviar email de confirmación a cliente: $email");
    }

    return $resultado;
}

/**
 * Enviar email de notificación al administrador
 */
function enviarEmailReservaAdmin($numeroReserva, $nombre, $terapia, $modalidad, $total, $telefono, $email, $notas) {
    $asunto = "Nueva Reserva de Terapia - $numeroReserva";

    $mensaje = "
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset='UTF-8'>
    </head>
    <body style='font-family: Arial, sans-serif; line-height: 1.6; color: #333;'>
        <h2 style='color: #4a5d23;'>Nueva Reserva de Terapia</h2>

        <div style='background: #f8f9fa; padding: 20px; border-radius: 8px; margin: 20px 0;'>
            <p><strong>Número de Reserva:</strong> $numeroReserva</p>
            <p><strong>Terapia:</strong> $terapia</p>
            <p><strong>Cliente:</strong> $nombre</p>
            <p><strong>Email:</strong> $email</p>
            <p><strong>Teléfono:</strong> $telefono</p>
            <p><strong>Modalidad:</strong> " . ucfirst($modalidad) . "</p>
            <p><strong>Total:</strong> \$" . number_format($total, 0, ',', '.') . " CLP</p>
            " . (!empty($notas) ? "<p><strong>Notas:</strong> " . nl2br(htmlspecialchars($notas)) . "</p>" : "") . "
        </div>

        <div style='background: #fff3cd; padding: 15px; border-radius: 8px; border-left: 4px solid #ffc107; margin: 20px 0;'>
            <p style='margin: 0; color: #856404;'><strong>Acción requerida:</strong> Contactar al cliente en las próximas 24 horas para coordinar la fecha y hora de la sesión.</p>
        </div>

        <p><a href='https://floreselnath.cl/admin/' style='display: inline-block; padding: 10px 20px; background-color: #4a5d23; color: white; text-decoration: none; border-radius: 5px; margin-top: 10px;'>Ver Panel de Administración</a></p>
    </body>
    </html>
    ";

    // Enviar a ambos correos de administración
    $resultado = enviarCorreo([EMAIL_ADMIN, EMAIL_ADMIN_ADICIONAL], $asunto, $mensaje, true);

    if ($resultado) {
        error_log("Email de notificación enviado a admin - Reserva: $numeroReserva");
    } else {
        error_log("Error al enviar email de notificación a admin");
    }

    return $resultado;
}
?>
