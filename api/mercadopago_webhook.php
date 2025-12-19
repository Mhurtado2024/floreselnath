<?php
/**
 * Webhook de Mercado Pago
 *
 * Este archivo recibe las notificaciones de Mercado Pago
 * cuando cambia el estado de un pago
 */

require_once '../config/mercadopago.php';

// Log de la notificación para debugging
$input = file_get_contents('php://input');
error_log('Webhook Mercado Pago: ' . $input);

// Obtener datos de la notificación
$notification = json_decode($input, true);

if (!$notification) {
    http_response_code(400);
    exit;
}

try {
    $mp = getMercadoPago();
    $mp->procesarNotificacion($notification);

    http_response_code(200);
    echo json_encode(['status' => 'ok']);

} catch (Exception $e) {
    error_log('Error en webhook: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
?>
