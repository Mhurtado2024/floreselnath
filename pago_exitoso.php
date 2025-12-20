<?php
/**
 * Página de retorno cuando el pago fue exitoso
 */
require_once 'config/session.php';

// Obtener datos de la URL
$collection_id = $_GET['collection_id'] ?? null;
$collection_status = $_GET['collection_status'] ?? null;
$payment_id = $_GET['payment_id'] ?? null;
$status = $_GET['status'] ?? null;
$external_reference = $_GET['external_reference'] ?? null;
$payment_type = $_GET['payment_type'] ?? null;
$merchant_order_id = $_GET['merchant_order_id'] ?? null;
$preference_id = $_GET['preference_id'] ?? null;
$site_id = $_GET['site_id'] ?? null;
$processing_mode = $_GET['processing_mode'] ?? null;
$merchant_account_id = $_GET['merchant_account_id'] ?? null;

// Redirigir a la página de confirmación con el número de pedido
if ($external_reference) {
    header('Location: confirmacion.php?pedido=' . urlencode($external_reference));
    exit;
} else {
    // Si no hay número de pedido, ir a la tienda
    header('Location: tienda.php?mensaje=pago_exitoso');
    exit;
}
?>
