<?php
require_once '../config/session.php';
header('Content-Type: application/json');
require_once '../config/stored_procedures.php';
require_once '../config/email.php';
require_once '../config/cupones.php';

try {
    // Leer datos del pedido
    $input = json_decode(file_get_contents('php://input'), true);

    // Log para debugging
    error_log("=== PROCESAR PEDIDO ===");
    error_log("Input recibido: " . json_encode($input));
    error_log("Sesión carrito: " . json_encode($_SESSION['carrito'] ?? []));

    // Validar que haya items en el carrito
    if (!isset($_SESSION['carrito']) || empty($_SESSION['carrito'])) {
        throw new Exception('El carrito está vacío');
    }

    // Validar datos obligatorios
    if (empty($input['nombre']) || empty($input['email']) || empty($input['telefono'])) {
        throw new Exception('Faltan datos obligatorios');
    }

    // Validar dirección si es envío a domicilio
    if (isset($input['tipo_entrega']) && $input['tipo_entrega'] === 'domicilio') {
        if (empty($input['region_id']) || empty($input['comuna_id']) || empty($input['direccion'])) {
            throw new Exception('Faltan datos de envío (región, comuna o dirección)');
        }
    }

    // Asegurar que region_id y comuna_id sean null o numéricos válidos
    $regionId = null;
    $comunaId = null;

    if ($input['tipo_entrega'] === 'domicilio') {
        $regionId = !empty($input['region_id']) ? intval($input['region_id']) : null;
        $comunaId = !empty($input['comuna_id']) ? intval($input['comuna_id']) : null;
    }

    error_log("Region ID procesado: " . ($regionId ?? 'NULL'));
    error_log("Comuna ID procesado: " . ($comunaId ?? 'NULL'));

    $sp = new StoredProcedures();

    // Generar número de pedido único
    $numeroPedido = 'ORD-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -6));

    // Calcular totales (soporta productos y talleres)
    $subtotal = 0;
    foreach ($_SESSION['carrito'] as $item) {
        if (isset($item['tipo']) && $item['tipo'] === 'taller') {
            // Talleres: precio * cantidad
            $subtotal += $item['precio'] * $item['cantidad'];
        } else {
            // Productos: precio_unitario * cantidad_items
            $subtotal += $item['precio_unitario'] * $item['cantidad_items'];
        }
    }

    // Procesar cupón de descuento si existe
    $cuponId = null;
    $descuentoCupon = 0;
    $codigoCupon = null;

    if (isset($input['cupon']) && !empty($input['cupon']) && isset($input['cupon']['cupon_id'])) {
        $cuponId = intval($input['cupon']['cupon_id']);
        $descuentoCupon = floatval($input['cupon']['monto_descuento']);
        $codigoCupon = $input['cupon']['codigo'];

        error_log("Cupón aplicado en pedido: $codigoCupon - Descuento: $descuentoCupon");
    }

    $costoEnvio = $input['tipo_entrega'] === 'domicilio' ? floatval($input['costo_envio'] ?? 0) : 0;
    $total = $subtotal - $descuentoCupon + $costoEnvio;

    error_log("Subtotal: $subtotal, Descuento: $descuentoCupon, Costo envío: $costoEnvio, Total: $total");

    // Determinar método de pago
    $metodoPago = $input['metodo_pago'] ?? 'mercadopago';

    // Crear pedido usando procedimiento almacenado
    $pedidoId = $sp->crearPedido([
        'numero_pedido' => $numeroPedido,
        'nombre_cliente' => $input['nombre'],
        'email_cliente' => $input['email'],
        'telefono_cliente' => $input['telefono'],
        'tipo_entrega' => $input['tipo_entrega'],
        'region_id' => $regionId,
        'comuna_id' => $comunaId,
        'direccion_entrega' => $input['direccion'] ?? '',
        'ciudad' => $input['ciudad'] ?? '',
        'codigo_postal' => $input['codigo_postal'] ?? '',
        'costo_envio' => $costoEnvio,
        'subtotal' => $subtotal,
        'total' => $total,
        'notas' => $input['notas'] ?? '',
        'metodo_pago' => $metodoPago
    ]);

    // Agregar items del pedido usando procedimiento almacenado (soporta productos y talleres)
    foreach ($_SESSION['carrito'] as $item) {
        if (isset($item['tipo']) && $item['tipo'] === 'taller') {
            // Item es un taller
            $subtotalItem = $item['precio'] * $item['cantidad'];

            $sp->agregarItemPedido($pedidoId, [
                'producto_id' => null, // Talleres no tienen producto_id
                'taller_id' => $item['taller_id'],
                'nombre_producto' => $item['nombre'] . ' - ' . ucfirst($item['modalidad']),
                'cantidad' => $item['cantidad'],
                'precio_unitario' => $item['precio'],
                'subtotal' => $subtotalItem
            ]);
        } else {
            // Item es un producto
            $subtotalItem = $item['precio_unitario'] * $item['cantidad_items'];

            $sp->agregarItemPedido($pedidoId, [
                'producto_id' => $item['producto_id'],
                'taller_id' => null,
                'nombre_producto' => $item['nombre'] . ' (' . $item['cantidad_unidades'] . ' unidades)',
                'cantidad' => $item['cantidad_items'],
                'precio_unitario' => $item['precio_unitario'],
                'subtotal' => $subtotalItem
            ]);
        }
    }

    // Marcar cupón como usado si se aplicó uno
    if ($cuponId) {
        $cuponUsado = usarCupon($cuponId, $pedidoId);
        if ($cuponUsado) {
            error_log("Cupón marcado como usado: $codigoCupon para pedido $pedidoId");
        } else {
            error_log("Error al marcar cupón como usado: $codigoCupon");
        }
    }

    // IMPORTANTE: Solo enviar email si es transferencia bancaria
    // Si es Mercado Pago, el email se enviará cuando el pago sea confirmado (vía webhook)
    if ($metodoPago === 'transferencia') {
        // Enviar email de notificación al cliente
        enviarEmailPedidoCliente(
            $input['email'],
            $input['nombre'],
            $numeroPedido,
            $_SESSION['carrito'],
            $subtotal,
            $costoEnvio,
            $total,
            $input['tipo_entrega'],
            $metodoPago,
            $descuentoCupon,
            $codigoCupon
        );

        // Enviar notificación al administrador
        enviarEmailPedidoAdmin($numeroPedido, $input['nombre'], $total, $metodoPago);

        error_log("Emails enviados para pedido con transferencia: $numeroPedido");
    } else {
        error_log("Pedido Mercado Pago creado, emails se enviarán después del pago: $numeroPedido");
    }

    // Preparar respuesta según método de pago
    $response = [
        'success' => true,
        'message' => 'Pedido creado exitosamente',
        'numero_pedido' => $numeroPedido,
        'pedido_id' => $pedidoId,
        'total' => $total
    ];

    // Si es Mercado Pago, crear preferencia de pago
    if ($metodoPago === 'mercadopago') {
        require_once '../config/mercadopago.php';

        try {
            $mp = getMercadoPago();

            if ($mp->isActive()) {
                // Preparar datos del pedido para Mercado Pago (soporta productos y talleres)
                $items = [];
                foreach ($_SESSION['carrito'] as $item) {
                    if (isset($item['tipo']) && $item['tipo'] === 'taller') {
                        // Item es un taller
                        $items[] = [
                            'nombre' => $item['nombre'] . ' - ' . ucfirst($item['modalidad']),
                            'cantidad' => $item['cantidad'],
                            'precio_unitario' => $item['precio']
                        ];
                    } else {
                        // Item es un producto
                        $items[] = [
                            'nombre' => $item['nombre'],
                            'cantidad' => $item['cantidad_items'],
                            'precio_unitario' => $item['precio_unitario']
                        ];
                    }
                }

                $datosPedido = [
                    'numero_pedido' => $numeroPedido,
                    'nombre_cliente' => $input['nombre'],
                    'email_cliente' => $input['email'],
                    'telefono_cliente' => $input['telefono'],
                    'items' => $items,
                    'costo_envio' => $costoEnvio
                ];

                $preferencia = $mp->crearPreferencia($datosPedido);
                $response['payment_url'] = $preferencia['init_point'];
            } else {
                // Mercado Pago no configurado, usar método alternativo
                $response['payment_url'] = null;
                $response['message'] = 'Mercado Pago no está configurado. Contacta al vendedor.';
            }
        } catch (Exception $e) {
            error_log('Error al crear preferencia de Mercado Pago: ' . $e->getMessage());
            $response['payment_url'] = null;
            $response['message'] = 'Error al generar el pago. Contacta al vendedor.';
        }
    }

    // Limpiar carrito solo si todo salió bien
    $_SESSION['carrito'] = [];

    echo json_encode($response);

} catch (Exception $e) {
    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }

    // Log detallado del error
    error_log("=== ERROR EN PROCESAR PEDIDO ===");
    error_log("Mensaje: " . $e->getMessage());
    error_log("Archivo: " . $e->getFile() . ":" . $e->getLine());
    error_log("Stack trace: " . $e->getTraceAsString());

    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage(),
        'error_detail' => $e->getFile() . ':' . $e->getLine() // Solo para debugging, remover en producción
    ]);
}

/**
 * Envía correo de confirmación al cliente
 */
function enviarEmailPedidoCliente($email, $nombreCliente, $numeroPedido, $items, $subtotal, $costoEnvio, $total, $tipoEntrega, $metodoPago, $descuentoCupon = 0, $codigoCupon = null) {
    $asunto = "Pedido Confirmado - $numeroPedido - Terapias Elnath";
    $mensaje = generarEmailPedido($nombreCliente, $numeroPedido, $items, $subtotal, $costoEnvio, $total, $tipoEntrega, $metodoPago, $descuentoCupon, $codigoCupon);

    $resultado = enviarCorreo($email, $asunto, $mensaje, true);

    if ($resultado) {
        error_log("Email de confirmación enviado a cliente: $email - Pedido: $numeroPedido");
    } else {
        error_log("Error al enviar email de confirmación a cliente: $email");
    }

    return $resultado;
}

/**
 * Envía notificación de nuevo pedido al administrador
 */
function enviarEmailPedidoAdmin($numeroPedido, $nombreCliente, $total, $metodoPago) {
    $metodoPagoTexto = $metodoPago === 'transferencia' ? 'Transferencia Bancaria' : 'Mercado Pago (Tarjeta)';

    $asunto = "Nuevo Pedido - $numeroPedido - Terapias Elnath";
    $mensaje = "
    <html>
    <body style='font-family: Arial, sans-serif;'>
        <h2>Nuevo Pedido Recibido</h2>
        <p><strong>Número de Pedido:</strong> $numeroPedido</p>
        <p><strong>Cliente:</strong> $nombreCliente</p>
        <p><strong>Total:</strong> $" . number_format($total, 0, ',', '.') . "</p>
        <p><strong>Método de Pago:</strong> $metodoPagoTexto</p>
        " . ($metodoPago === 'transferencia' ? "<p style='background: #fff3cd; padding: 10px; border-left: 4px solid #ffc107;'><strong>⚠️ Atención:</strong> Este pedido requiere confirmación de transferencia bancaria.</p>" : "") . "
        <p>Ingresa al panel de administración para ver los detalles completos.</p>
        <p><a href='https://floreselnath.cl/admin/' style='display: inline-block; padding: 10px 20px; background-color: #667eea; color: white; text-decoration: none; border-radius: 5px; margin-top: 10px;'>Ver Panel de Administración</a></p>
    </body>
    </html>
    ";

    // Enviar a ambos correos de administración
    $resultado = enviarCorreo([EMAIL_ADMIN, EMAIL_ADMIN_ADICIONAL], $asunto, $mensaje, true);

    if ($resultado) {
        error_log("Email de notificación enviado a admin - Pedido: $numeroPedido");
    } else {
        error_log("Error al enviar email de notificación a admin");
    }

    return $resultado;
}
?>
