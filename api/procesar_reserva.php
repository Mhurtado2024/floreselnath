<?php
header('Content-Type: application/json');
require_once '../config/database.php';
require_once '../config/email.php';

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

    $pdo = getDBConnection();
    $pdo->beginTransaction();

    // Generar número de reserva único
    $numeroReserva = 'RES-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -6));

    $total = floatval($input['terapia_precio']);
    $metodoPago = $input['metodo_pago'] ?? 'mercadopago';

    // Insertar reserva en la tabla de pedidos (reutilizamos la tabla)
    $stmt = $pdo->prepare("
        INSERT INTO pedidos (
            numero_pedido, nombre_cliente, email_cliente, telefono_cliente,
            tipo_entrega, subtotal, total, estado, estado_pago, notas, metodo_pago
        ) VALUES (?, ?, ?, ?, ?, ?, ?, 'pendiente', 'pendiente', ?, ?)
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
        $notasCompletas,
        $metodoPago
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

    // Enviar email de confirmación al cliente
    enviarEmailReservaCliente(
        $input['email'],
        $input['nombre'],
        $numeroReserva,
        $input['terapia_nombre'],
        $input['modalidad'],
        $total,
        $input['notas'] ?? '',
        $metodoPago
    );

    // Enviar notificación al administrador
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

    echo json_encode([
        'success' => true,
        'message' => 'Reserva creada exitosamente',
        'numero_reserva' => $numeroReserva,
        'reserva_id' => $reservaId
    ]);

} catch (Exception $e) {
    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }

    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}

/**
 * Envía correo de confirmación al cliente
 */
function enviarEmailReservaCliente($email, $nombreCliente, $numeroReserva, $terapiaNombre, $modalidad, $precio, $notas, $metodoPago = 'mercadopago') {
    $asunto = "Reserva Confirmada - $numeroReserva - Terapias Elnath";

    // Mensaje específico según método de pago
    $mensajeMetodoPago = '';
    if ($metodoPago === 'transferencia') {
        $mensajeMetodoPago = "
        <div style='background: #fff3cd; padding: 20px; border-radius: 8px; margin: 20px 0; border-left: 4px solid #ffc107;'>
            <h3 style='margin-top: 0; color: #856404;'>📋 Instrucciones de Pago por Transferencia</h3>
            <p><strong>Por favor, realiza la transferencia a la siguiente cuenta:</strong></p>
            <div style='background: white; padding: 15px; border-radius: 5px; margin: 15px 0;'>
                <p style='margin: 5px 0;'><strong>Titular:</strong> Carla Mabel Westermayer Rojas</p>
                <p style='margin: 5px 0;'><strong>RUT:</strong> 16.710.890-3</p>
                <p style='margin: 5px 0;'><strong>Banco:</strong> Banco Santander</p>
                <p style='margin: 5px 0;'><strong>Tipo:</strong> Cuenta Corriente</p>
                <p style='margin: 5px 0;'><strong>Número:</strong> 0-000-83-37231-1</p>
                <p style='margin: 5px 0;'><strong>Monto:</strong> $" . number_format($precio, 0, ',', '.') . " CLP</p>
            </div>
            <p><strong>⚠️ Importante:</strong></p>
            <ul style='margin: 10px 0; padding-left: 20px;'>
                <li>Después de realizar la transferencia, envía el comprobante por WhatsApp al <strong>+56 9 4689 4771</strong></li>
                <li>Indica tu nombre y número de reserva: <strong>$numeroReserva</strong></li>
                <li>Tu reserva será confirmada una vez validado el pago</li>
            </ul>
        </div>";
    } else {
        $mensajeMetodoPago = "
        <div style='background: #e8f5e9; padding: 15px; border-radius: 8px; margin: 20px 0; border-left: 4px solid #4caf50;'>
            <strong>✅ Pago procesado con Mercado Pago</strong><br>
            Tu pago ha sido procesado de forma segura a través de Mercado Pago.
        </div>";
    }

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
            .btn { display: inline-block; padding: 12px 30px; background: #4a5d23; color: white; text-decoration: none; border-radius: 5px; margin: 20px 0; }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <h1>¡Reserva Confirmada!</h1>
                <p>Gracias por confiar en Terapias Elnath</p>
            </div>
            <div class='content'>
                <p>Estimado/a <strong>$nombreCliente</strong>,</p>
                <p>Hemos recibido tu reserva exitosamente. A continuación los detalles:</p>

                <div class='info-box'>
                    <p><strong>Número de Reserva:</strong> $numeroReserva</p>
                    <p><strong>Terapia:</strong> $terapiaNombre</p>
                    <p><strong>Modalidad:</strong> " . ucfirst($modalidad) . "</p>
                    <p><strong>Duración:</strong> 1 hora</p>
                    <p><strong>Inversión:</strong> $" . number_format($precio, 0, ',', '.') . " CLP</p>
                    <p><strong>Método de Pago:</strong> " . ($metodoPago === 'transferencia' ? 'Transferencia Bancaria' : 'Mercado Pago') . "</p>
                </div>" .
                (!empty($notas) ? "<div style='background: #f0f7ff; padding: 15px; border-radius: 8px; border-left: 4px solid #2196f3; margin: 20px 0;'>
                    <p style='margin: 0; color: #1976d2;'><strong>Tus notas:</strong> " . nl2br(htmlspecialchars($notas)) . "</p>
                </div>" : "") . "

                $mensajeMetodoPago

                <h3>Próximos Pasos:</h3>
                <ol>
                    <li>Nos pondremos en contacto contigo en las próximas 24 horas para coordinar la fecha y hora de tu sesión.</li>
                    <li>Si elegiste la modalidad a distancia, te enviaremos las instrucciones necesarias.</li>
                    <li>Te recordaremos tu sesión 24 horas antes de la fecha acordada.</li>
                </ol>

                <h3>Información de Contacto:</h3>
                <p><strong>Teléfono:</strong> +56 9 4689 4771<br>
                <strong>Email:</strong> ventas@floreselnath.cl</p>

                <div class='footer'>
                    <p>Este es un correo automático, por favor no respondas a este mensaje.</p>
                    <p>&copy; " . date('Y') . " Terapias Elnath - Terapias Complementarias</p>
                </div>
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
 * Envía notificación de nueva reserva al administrador
 */
function enviarEmailReservaAdmin($numeroReserva, $nombreCliente, $terapiaNombre, $modalidad, $total, $telefono, $email, $notas) {
    $asunto = "Nueva Reserva de Terapia - $numeroReserva - Terapias Elnath";

    $mensaje = "
    <html>
    <body style='font-family: Arial, sans-serif;'>
        <h2>Nueva Reserva de Terapia Recibida</h2>
        <div style='background: #f5f5f5; padding: 20px; border-radius: 8px; margin: 20px 0;'>
            <p><strong>Número de Reserva:</strong> $numeroReserva</p>
            <p><strong>Terapia:</strong> $terapiaNombre</p>
            <p><strong>Cliente:</strong> $nombreCliente</p>
            <p><strong>Email:</strong> $email</p>
            <p><strong>Teléfono:</strong> $telefono</p>
            <p><strong>Modalidad:</strong> " . ucfirst($modalidad) . "</p>
            <p><strong>Total:</strong> $" . number_format($total, 0, ',', '.') . " CLP</p>
        </div>" .
        (!empty($notas) ? "<div style='background: #f0f7ff; padding: 15px; border-radius: 8px; border-left: 4px solid #2196f3; margin: 20px 0;'>
            <p style='margin: 0; color: #1976d2;'><strong>Notas del cliente:</strong> " . nl2br(htmlspecialchars($notas)) . "</p>
        </div>" : "") . "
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
