<?php
require_once 'config/database.php';
require_once __DIR__ . '/vendor/autoload.php';

use MercadoPago\MercadoPagoConfig;
use MercadoPago\Client\Preference\PreferenceClient;
use MercadoPago\Exceptions\MPApiException;

$terapia_id = isset($_POST['terapia_id']) ? (int)$_POST['terapia_id'] : 0;

if (!$terapia_id) {
    header('Location: servicios.php');
    exit;
}

try {
    $pdo = getDBConnection();
    $stmt = $pdo->prepare("SELECT * FROM terapias WHERE id = ? AND activo = 1");
    $stmt->execute([$terapia_id]);
    $terapia = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$terapia) {
        header('Location: servicios.php');
        exit;
    }

    // Configurar Mercado Pago
    MercadoPagoConfig::setAccessToken("APP_USR-5831558942691269-121721-fcaa3b1aa13d57bf4f7faa6f3b5e2f35-2148464773");

    // Crear la preferencia de pago
    $client = new PreferenceClient();

    $items = [
        [
            "id" => "terapia_" . $terapia['id'],
            "title" => $terapia['nombre'] . " - Sesión de Terapia",
            "description" => $terapia['descripcion'],
            "quantity" => 1,
            "currency_id" => "CLP",
            "unit_price" => (float)$terapia['precio']
        ]
    ];

    $preferenceData = [
        "items" => $items,
        "back_urls" => [
            "success" => "http://" . $_SERVER['HTTP_HOST'] . "/confirmacion_servicio.php",
            "failure" => "http://" . $_SERVER['HTTP_HOST'] . "/detalle_servicio.php?id=" . $terapia['id'] . "&error=pago_fallido",
            "pending" => "http://" . $_SERVER['HTTP_HOST'] . "/confirmacion_servicio.php?status=pending"
        ],
        "auto_return" => "approved",
        "statement_descriptor" => "FLORES ELNATH",
        "external_reference" => "TERAPIA_" . $terapia['id'] . "_" . time(),
        "notification_url" => "http://" . $_SERVER['HTTP_HOST'] . "/webhook_servicio.php"
    ];

    $preference = $client->create($preferenceData);

    // Redirigir a Mercado Pago
    header("Location: " . $preference->init_point);
    exit;

} catch (MPApiException $e) {
    error_log("Error API Mercado Pago: " . $e->getMessage());
    header('Location: detalle_servicio.php?id=' . $terapia_id . '&error=mp_error');
    exit;
} catch (Exception $e) {
    error_log("Error general: " . $e->getMessage());
    header('Location: detalle_servicio.php?id=' . $terapia_id . '&error=general');
    exit;
}
?>
