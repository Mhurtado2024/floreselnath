<?php
/**
 * Configuración de Mercado Pago
 *
 * INSTRUCCIONES PARA CONFIGURAR MERCADO PAGO:
 *
 * 1. Crear cuenta en Mercado Pago:
 *    - Ir a https://www.mercadopago.cl
 *    - Crear una cuenta de vendedor
 *
 * 2. Obtener credenciales:
 *    - Ir a https://www.mercadopago.cl/developers/panel
 *    - Crear una aplicación
 *    - Copiar el Public Key y Access Token
 *
 * 3. Configurar en la base de datos:
 *    - Ir al panel de administración
 *    - Actualizar las configuraciones:
 *      - mercadopago_public_key
 *      - mercadopago_access_token
 *      - mercadopago_activo (poner en 1 para activar)
 *
 * 4. Instalar SDK de Mercado Pago (opcional pero recomendado):
 *    composer require mercadopago/dx-php
 */

require_once __DIR__ . '/database.php';

class MercadoPagoIntegration {
    private $publicKey;
    private $accessToken;
    private $activo;

    public function __construct() {
        $this->publicKey = getConfigValue('mercadopago_public_key', '');
        $this->accessToken = getConfigValue('mercadopago_access_token', '');
        $this->activo = getConfigValue('mercadopago_activo', '0') == '1';
    }

    public function isActive() {
        return $this->activo && !empty($this->publicKey) && !empty($this->accessToken);
    }

    public function getPublicKey() {
        return $this->publicKey;
    }

    /**
     * Crear preferencia de pago
     *
     * @param array $pedido Información del pedido
     * @return array Resultado con init_point para redirección
     */
    public function crearPreferencia($pedido) {
        if (!$this->isActive()) {
            throw new Exception('Mercado Pago no está configurado');
        }

        // Preparar items para Mercado Pago
        $items = [];
        foreach ($pedido['items'] as $item) {
            $items[] = [
                'title' => $item['nombre'],
                'quantity' => $item['cantidad'],
                'unit_price' => floatval($item['precio_unitario']),
                'currency_id' => 'CLP'
            ];
        }

        // Agregar costo de envío si existe
        if ($pedido['costo_envio'] > 0) {
            $items[] = [
                'title' => 'Envío a domicilio',
                'quantity' => 1,
                'unit_price' => floatval($pedido['costo_envio']),
                'currency_id' => 'CLP'
            ];
        }

        // Datos de la preferencia
        $preference = [
            'items' => $items,
            'payer' => [
                'name' => $pedido['nombre_cliente'],
                'email' => $pedido['email_cliente'],
                'phone' => [
                    'number' => $pedido['telefono_cliente']
                ]
            ],
            'back_urls' => [
                'success' => $this->getBaseUrl() . '/pago_exitoso.php',
                'failure' => $this->getBaseUrl() . '/pago_fallido.php',
                'pending' => $this->getBaseUrl() . '/pago_pendiente.php'
            ],
            'auto_return' => 'approved',
            'external_reference' => $pedido['numero_pedido'],
            'notification_url' => $this->getBaseUrl() . '/api/mercadopago_webhook.php',
            'statement_descriptor' => 'FLORES ELNATH'
        ];

        // Hacer request a Mercado Pago API
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, 'https://api.mercadopago.com/checkout/preferences');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($preference));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Authorization: Bearer ' . $this->accessToken
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode !== 201) {
            error_log('Error de Mercado Pago: ' . $response);
            throw new Exception('Error al crear preferencia de pago');
        }

        $data = json_decode($response, true);

        return [
            'preference_id' => $data['id'],
            'init_point' => $data['init_point'],
            'sandbox_init_point' => $data['sandbox_init_point'] ?? null
        ];
    }

    /**
     * Procesar notificación de webhook
     *
     * @param array $notification Datos de la notificación
     */
    public function procesarNotificacion($notification) {
        if (!$this->isActive()) {
            return;
        }

        // Obtener información del pago
        $paymentId = $notification['data']['id'] ?? null;

        if (!$paymentId) {
            return;
        }

        // Consultar el pago en Mercado Pago
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, "https://api.mercadopago.com/v1/payments/$paymentId");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer ' . $this->accessToken
        ]);

        $response = curl_exec($ch);
        curl_close($ch);

        $payment = json_decode($response, true);

        if (!$payment) {
            return;
        }

        // Actualizar estado del pedido según el pago
        $numeroPedido = $payment['external_reference'] ?? null;
        $estado = $payment['status'] ?? null;

        if ($numeroPedido && $estado) {
            $this->actualizarEstadoPago($numeroPedido, $estado, $paymentId);
        }
    }

    /**
     * Actualizar estado de pago en la base de datos
     */
    private function actualizarEstadoPago($numeroPedido, $estadoPago, $paymentId) {
        try {
            $pdo = getDBConnection();

            $estadoPedido = 'pendiente';
            $estadoPagoDb = 'pendiente';

            // Mapear estados de Mercado Pago
            switch ($estadoPago) {
                case 'approved':
                    $estadoPedido = 'confirmado';
                    $estadoPagoDb = 'aprobado';
                    break;
                case 'rejected':
                case 'cancelled':
                    $estadoPagoDb = 'rechazado';
                    break;
                case 'pending':
                case 'in_process':
                    $estadoPagoDb = 'pendiente';
                    break;
            }

            $stmt = $pdo->prepare("
                UPDATE pedidos
                SET estado = ?, estado_pago = ?, mercadopago_id = ?
                WHERE numero_pedido = ?
            ");

            $stmt->execute([$estadoPedido, $estadoPagoDb, $paymentId, $numeroPedido]);

            // Si el pago fue aprobado, enviar emails de confirmación
            if ($estadoPago === 'approved') {
                $this->enviarEmailsConfirmacion($numeroPedido);
            }

        } catch (Exception $e) {
            error_log('Error al actualizar estado de pago: ' . $e->getMessage());
        }
    }

    /**
     * Enviar emails de confirmación cuando el pago es aprobado
     */
    private function enviarEmailsConfirmacion($numeroPedido) {
        try {
            require_once __DIR__ . '/email.php';
            $pdo = getDBConnection();

            // Obtener datos del pedido
            $stmt = $pdo->prepare("
                SELECT p.*, GROUP_CONCAT(
                    CONCAT(dp.nombre_producto, '|', dp.cantidad, '|', dp.precio_unitario, '|', dp.subtotal)
                    SEPARATOR ';;'
                ) as items_data
                FROM pedidos p
                LEFT JOIN detalle_pedidos dp ON p.id = dp.pedido_id
                WHERE p.numero_pedido = ?
                GROUP BY p.id
            ");

            $stmt->execute([$numeroPedido]);
            $pedido = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$pedido) {
                error_log("Pedido no encontrado para enviar emails: $numeroPedido");
                return;
            }

            // Parsear items del pedido
            $items = [];
            if (!empty($pedido['items_data'])) {
                $itemsArray = explode(';;', $pedido['items_data']);
                foreach ($itemsArray as $itemData) {
                    $parts = explode('|', $itemData);
                    if (count($parts) === 4) {
                        $items[] = [
                            'nombre' => $parts[0],
                            'cantidad_items' => intval($parts[1]),
                            'precio_unitario' => floatval($parts[2]),
                            'subtotal' => floatval($parts[3])
                        ];
                    }
                }
            }

            // Enviar email al cliente
            $asuntoCliente = "Pago Confirmado - {$pedido['numero_pedido']} - Terapias Elnath";
            $mensajeCliente = generarEmailPedido(
                $pedido['nombre_cliente'],
                $pedido['numero_pedido'],
                $items,
                $pedido['subtotal'],
                $pedido['costo_envio'],
                $pedido['total'],
                $pedido['tipo_entrega'],
                'mercadopago'
            );

            enviarCorreo($pedido['email_cliente'], $asuntoCliente, $mensajeCliente, true);
            error_log("Email de confirmación enviado a cliente: {$pedido['email_cliente']} - Pedido: $numeroPedido");

            // Enviar email al admin
            $asuntoAdmin = "Pago Confirmado - {$pedido['numero_pedido']} - Terapias Elnath";
            $mensajeAdmin = "
            <html>
            <body style='font-family: Arial, sans-serif;'>
                <h2>✅ Pago Confirmado por Mercado Pago</h2>
                <p><strong>Número de Pedido:</strong> {$pedido['numero_pedido']}</p>
                <p><strong>Cliente:</strong> {$pedido['nombre_cliente']}</p>
                <p><strong>Email:</strong> {$pedido['email_cliente']}</p>
                <p><strong>Teléfono:</strong> {$pedido['telefono_cliente']}</p>
                <p><strong>Total:</strong> $" . number_format($pedido['total'], 0, ',', '.') . "</p>
                <div style='background: #e8f5e9; padding: 15px; border-left: 4px solid #4caf50; margin: 20px 0;'>
                    <strong>✅ El pago fue procesado exitosamente con Mercado Pago</strong><br>
                    Puedes procesar este pedido inmediatamente.
                </div>
                <p><a href='https://floreselnath.cl/admin/' style='display: inline-block; padding: 10px 20px; background-color: #667eea; color: white; text-decoration: none; border-radius: 5px; margin-top: 10px;'>Ver Panel de Administración</a></p>
            </body>
            </html>
            ";

            // Enviar a ambos correos de administración
            enviarCorreo([EMAIL_ADMIN, EMAIL_ADMIN_ADICIONAL], $asuntoAdmin, $mensajeAdmin, true);
            error_log("Email de notificación enviado a admin - Pedido: $numeroPedido");

        } catch (Exception $e) {
            error_log("Error al enviar emails de confirmación: " . $e->getMessage());
        }
    }

    /**
     * Obtener URL base del sitio
     */
    private function getBaseUrl() {
        $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
        $host = $_SERVER['HTTP_HOST'];
        return $protocol . '://' . $host . dirname($_SERVER['PHP_SELF']);
    }
}

/**
 * Función helper para obtener instancia de Mercado Pago
 */
function getMercadoPago() {
    return new MercadoPagoIntegration();
}
?>
