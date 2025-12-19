<?php
header('Content-Type: application/json');
require_once '../config/database.php';

try {
    $subtotal = $_GET['subtotal'] ?? 0;

    // Obtener configuración de envío
    $costoBase = getConfigValue('costo_envio_base', 5000);
    $envioGratisDesde = getConfigValue('envio_gratis_desde', 50000);

    $costoEnvio = 0;

    // Si el subtotal supera el mínimo para envío gratis
    if ($subtotal >= $envioGratisDesde) {
        $costoEnvio = 0;
        $mensaje = '¡Envío gratis!';
    } else {
        $costoEnvio = $costoBase;
        $faltante = $envioGratisDesde - $subtotal;
        $mensaje = "Te faltan $" . number_format($faltante, 0, ',', '.') . " para envío gratis";
    }

    echo json_encode([
        'success' => true,
        'costo_envio' => floatval($costoEnvio),
        'mensaje' => $mensaje,
        'envio_gratis_desde' => floatval($envioGratisDesde)
    ]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Error al calcular envío',
        'costo_envio' => 5000
    ]);
}
?>
