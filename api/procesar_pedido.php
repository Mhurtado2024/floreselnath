<?php
require_once '../config/session.php';
header('Content-Type: application/json');
require_once '../config/database.php';
require_once '../config/email.php';

try {
    // Leer datos del pedido
    $input = json_decode(file_get_contents('php://input'), true);

    // Validar que haya items en el carrito
    if (!isset($_SESSION['carrito']) || empty($_SESSION['carrito'])) {
        throw new Exception('El carrito está vacío');
    }

    // Validar datos obligatorios
    if (empty($input['nombre']) || empty($input['email']) || empty($input['telefono'])) {
        throw new Exception('Faltan datos obligatorios');
    }

    // Validar dirección si es envío a domicilio
    if ($input['tipo_entrega'] === 'domicilio') {
        if (empty($input['direccion']) || empty($input['ciudad'])) {
            throw new Exception('Faltan datos de envío');
        }
    }

    $pdo = getDBConnection();
    $pdo->beginTransaction();

    // Generar número de pedido único
    $numeroPedido = 'ORD-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -6));

    // Calcular totales
    $subtotal = 0;
    foreach ($_SESSION['carrito'] as $item) {
        $subtotal += $item['precio_unitario'] * $item['cantidad_items'];
    }

    $costoEnvio = $input['tipo_entrega'] === 'domicilio' ? floatval($input['costo_envio']) : 0;
    $total = $subtotal + $costoEnvio;

    // Insertar pedido
    $stmt = $pdo->prepare("
        INSERT INTO pedidos (
            numero_pedido, nombre_cliente, email_cliente, telefono_cliente,
            tipo_entrega, direccion_entrega, ciudad, codigo_postal,
            costo_envio, subtotal, total, estado, estado_pago, notas
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pendiente', 'pendiente', ?)
    ");

    $stmt->execute([
        $numeroPedido,
        $input['nombre'],
        $input['email'],
        $input['telefono'],
        $input['tipo_entrega'],
        $input['direccion'] ?? '',
        $input['ciudad'] ?? '',
        $input['codigo_postal'] ?? '',
        $costoEnvio,
        $subtotal,
        $total,
        $input['notas'] ?? ''
    ]);

    $pedidoId = $pdo->lastInsertId();

    // Insertar detalle del pedido
    $stmtDetalle = $pdo->prepare("
        INSERT INTO detalle_pedidos (
            pedido_id, producto_id, nombre_producto, cantidad, precio_unitario, subtotal
        ) VALUES (?, ?, ?, ?, ?, ?)
    ");

    foreach ($_SESSION['carrito'] as $item) {
        $cantidadTotal = $item['cantidad_unidades'] * $item['cantidad_items'];
        $subtotalItem = $item['precio_unitario'] * $item['cantidad_items'];

        $stmtDetalle->execute([
            $pedidoId,
            $item['producto_id'],
            $item['nombre'] . ' (' . $item['cantidad_unidades'] . ' unidades)',
            $item['cantidad_items'],
            $item['precio_unitario'],
            $subtotalItem
        ]);
    }

    $pdo->commit();

    // Enviar email de notificación al cliente
    enviarEmailPedidoCliente(
        $input['email'],
        $input['nombre'],
        $numeroPedido,
        $_SESSION['carrito'],
        $subtotal,
        $costoEnvio,
        $total,
        $input['tipo_entrega']
    );

    // Enviar notificación al administrador
    enviarEmailPedidoAdmin($numeroPedido, $input['nombre'], $total);

    // Limpiar carrito
    $_SESSION['carrito'] = [];

    echo json_encode([
        'success' => true,
        'message' => 'Pedido creado exitosamente',
        'numero_pedido' => $numeroPedido,
        'pedido_id' => $pedidoId,
        'total' => $total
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
function enviarEmailPedidoCliente($email, $nombreCliente, $numeroPedido, $items, $subtotal, $costoEnvio, $total, $tipoEntrega) {
    $asunto = "Pedido Confirmado - $numeroPedido - Flores Elnath";
    $mensaje = generarEmailPedido($nombreCliente, $numeroPedido, $items, $subtotal, $costoEnvio, $total, $tipoEntrega);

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
function enviarEmailPedidoAdmin($numeroPedido, $nombreCliente, $total) {
    $asunto = "Nuevo Pedido - $numeroPedido - Flores Elnath";
    $mensaje = "
    <html>
    <body style='font-family: Arial, sans-serif;'>
        <h2>Nuevo Pedido Recibido</h2>
        <p><strong>Número de Pedido:</strong> $numeroPedido</p>
        <p><strong>Cliente:</strong> $nombreCliente</p>
        <p><strong>Total:</strong> $" . number_format($total, 0, ',', '.') . "</p>
        <p>Ingresa al panel de administración para ver los detalles completos.</p>
        <p><a href='https://floreselnath.cl/admin/' style='display: inline-block; padding: 10px 20px; background-color: #667eea; color: white; text-decoration: none; border-radius: 5px; margin-top: 10px;'>Ver Panel de Administración</a></p>
    </body>
    </html>
    ";

    $resultado = enviarCorreo(EMAIL_ADMIN, $asunto, $mensaje, true);

    if ($resultado) {
        error_log("Email de notificación enviado a admin - Pedido: $numeroPedido");
    } else {
        error_log("Error al enviar email de notificación a admin");
    }

    return $resultado;
}
?>
