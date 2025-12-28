<?php
/**
 * Test de Configuración de Mercado Pago
 * Diagnóstico completo de la integración
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'config/database.php';
require_once 'config/mercadopago.php';

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Mercado Pago - Terapias Elnath</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 1000px;
            margin: 50px auto;
            padding: 20px;
            background: #f5f5f5;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h1 {
            color: #4a148c;
            border-bottom: 3px solid #4a148c;
            padding-bottom: 10px;
        }
        .success { color: #28a745; font-weight: bold; }
        .error { color: #dc3545; font-weight: bold; }
        .warning { color: #ffc107; font-weight: bold; }
        .info-box {
            background: #e3f2fd;
            padding: 15px;
            border-left: 4px solid #2196F3;
            margin: 15px 0;
        }
        .error-box {
            background: #ffebee;
            padding: 15px;
            border-left: 4px solid #f44336;
            margin: 15px 0;
        }
        .success-box {
            background: #e8f5e9;
            padding: 15px;
            border-left: 4px solid #4caf50;
            margin: 15px 0;
        }
        code {
            background: #f5f5f5;
            padding: 2px 6px;
            border-radius: 3px;
            font-family: 'Courier New', monospace;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        table th, table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        table th {
            background: #4a148c;
            color: white;
        }
    </style>
</head>
<body>
<div class="container">
    <h1>🔍 Test de Mercado Pago</h1>

    <?php
    echo "<h2>1. Verificar Configuración en Base de Datos</h2>";

    try {
        $pdo = getDBConnection();

        // Verificar si existe la tabla configuracion
        $stmt = $pdo->query("SHOW TABLES LIKE 'configuracion'");
        if ($stmt->rowCount() == 0) {
            echo "<div class='error-box'>";
            echo "❌ <strong>ERROR:</strong> La tabla 'configuracion' no existe.<br>";
            echo "Debes crear la tabla primero.";
            echo "</div>";
            exit;
        }

        echo "<div class='success-box'>✅ Tabla 'configuracion' existe</div>";

        // Obtener configuraciones de Mercado Pago
        $stmt = $pdo->query("SELECT * FROM configuracion WHERE clave LIKE 'mercadopago%'");
        $configs = $stmt->fetchAll();

        echo "<table>";
        echo "<tr><th>Clave</th><th>Valor</th><th>Estado</th></tr>";

        $publicKey = '';
        $accessToken = '';
        $activo = false;

        if (count($configs) > 0) {
            foreach ($configs as $config) {
                $valor = $config['valor'];
                $estado = '';

                if ($config['clave'] == 'mercadopago_public_key') {
                    $publicKey = $valor;
                    $estado = !empty($valor) ? '<span class="success">✓ Configurado</span>' : '<span class="error">✗ Vacío</span>';
                    $valorMostrar = !empty($valor) ? substr($valor, 0, 20) . '...' : '<em>No configurado</em>';
                } elseif ($config['clave'] == 'mercadopago_access_token') {
                    $accessToken = $valor;
                    $estado = !empty($valor) ? '<span class="success">✓ Configurado</span>' : '<span class="error">✗ Vacío</span>';
                    $valorMostrar = !empty($valor) ? substr($valor, 0, 20) . '...' : '<em>No configurado</em>';
                } elseif ($config['clave'] == 'mercadopago_activo') {
                    $activo = ($valor == '1');
                    $estado = $activo ? '<span class="success">✓ Activo</span>' : '<span class="error">✗ Inactivo</span>';
                    $valorMostrar = $valor;
                }

                echo "<tr>";
                echo "<td><strong>" . htmlspecialchars($config['clave']) . "</strong></td>";
                echo "<td>" . htmlspecialchars($valorMostrar) . "</td>";
                echo "<td>$estado</td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='3' class='error'>❌ No hay configuraciones de Mercado Pago</td></tr>";
        }

        echo "</table>";

        // Verificar si está todo configurado
        echo "<h2>2. Estado de la Integración</h2>";

        $mp = getMercadoPago();

        if ($mp->isActive()) {
            echo "<div class='success-box'>";
            echo "<strong>✅ Mercado Pago está ACTIVO y configurado</strong><br>";
            echo "Public Key: " . substr($publicKey, 0, 30) . "...<br>";
            echo "Access Token: " . substr($accessToken, 0, 30) . "...";
            echo "</div>";
        } else {
            echo "<div class='error-box'>";
            echo "<strong>❌ Mercado Pago NO está activo</strong><br><br>";
            echo "<strong>Posibles razones:</strong><br>";
            echo "<ul>";
            if (empty($publicKey)) {
                echo "<li>❌ Public Key no configurado</li>";
            }
            if (empty($accessToken)) {
                echo "<li>❌ Access Token no configurado</li>";
            }
            if (!$activo) {
                echo "<li>❌ mercadopago_activo está en 0 (desactivado)</li>";
            }
            echo "</ul>";
            echo "</div>";

            // Mostrar instrucciones
            echo "<div class='info-box'>";
            echo "<h3>📋 ¿Cómo configurar Mercado Pago?</h3>";
            echo "<p><strong>Opción 1: Insertar configuración manualmente (SQL)</strong></p>";
            echo "<p>Ejecuta estos comandos en phpMyAdmin:</p>";
            echo "<pre style='background: #f5f5f5; padding: 15px; border-radius: 5px;'>";
            echo "-- Eliminar configuraciones anteriores\n";
            echo "DELETE FROM configuracion WHERE clave LIKE 'mercadopago%';\n\n";
            echo "-- Insertar nuevas configuraciones\n";
            echo "INSERT INTO configuracion (clave, valor, descripcion) VALUES\n";
            echo "('mercadopago_public_key', 'TU_PUBLIC_KEY_AQUI', 'Public Key de Mercado Pago'),\n";
            echo "('mercadopago_access_token', 'TU_ACCESS_TOKEN_AQUI', 'Access Token de Mercado Pago'),\n";
            echo "('mercadopago_activo', '1', 'Mercado Pago activo (1) o inactivo (0)');\n";
            echo "</pre>";

            echo "<p><strong>Opción 2: Usar el panel de administración</strong></p>";
            echo "<p>Si tienes un panel de admin, agrega estas configuraciones desde allí.</p>";

            echo "<hr>";

            echo "<h3>🔑 ¿Dónde obtener las credenciales?</h3>";
            echo "<ol>";
            echo "<li>Ve a <a href='https://www.mercadopago.cl/developers/panel' target='_blank'>https://www.mercadopago.cl/developers/panel</a></li>";
            echo "<li>Inicia sesión con tu cuenta de Mercado Pago</li>";
            echo "<li>Crea una aplicación (si no tienes una)</li>";
            echo "<li>Copia el <strong>Public Key</strong> y el <strong>Access Token</strong></li>";
            echo "<li>Pégalos en el SQL de arriba</li>";
            echo "</ol>";

            echo "<div style='background: #fff3cd; padding: 10px; border-radius: 5px; margin-top: 15px;'>";
            echo "<strong>⚠️ Importante:</strong><br>";
            echo "• Usa las credenciales de <strong>PRODUCCIÓN</strong> (no las de prueba)<br>";
            echo "• Mantén el Access Token en secreto<br>";
            echo "• Nunca compartas tus credenciales";
            echo "</div>";

            echo "</div>";
        }

        // Test de creación de preferencia (solo si está activo)
        if ($mp->isActive()) {
            echo "<h2>3. Test de Creación de Preferencia</h2>";

            try {
                $datosPrueba = [
                    'numero_pedido' => 'TEST-' . time(),
                    'nombre_cliente' => 'Cliente de Prueba',
                    'email_cliente' => 'test@example.com',
                    'telefono_cliente' => '+56912345678',
                    'items' => [
                        [
                            'nombre' => 'Producto de Prueba',
                            'cantidad' => 1,
                            'precio_unitario' => 10000
                        ]
                    ],
                    'costo_envio' => 0
                ];

                $preferencia = $mp->crearPreferencia($datosPrueba);

                echo "<div class='success-box'>";
                echo "<strong>✅ Preferencia creada exitosamente</strong><br>";
                echo "<strong>Preference ID:</strong> " . $preferencia['preference_id'] . "<br>";
                echo "<strong>URL de Pago:</strong> <a href='" . $preferencia['init_point'] . "' target='_blank'>Abrir en Mercado Pago</a>";
                echo "</div>";

                echo "<div class='info-box'>";
                echo "<strong>💡 Nota:</strong> Este es un link de prueba. Puedes hacer click para ver cómo se vería el checkout de Mercado Pago.";
                echo "</div>";

            } catch (Exception $e) {
                echo "<div class='error-box'>";
                echo "<strong>❌ Error al crear preferencia:</strong><br>";
                echo htmlspecialchars($e->getMessage());
                echo "</div>";

                echo "<div class='info-box'>";
                echo "<strong>Posibles causas:</strong><br>";
                echo "• Credenciales incorrectas<br>";
                echo "• Access Token inválido o expirado<br>";
                echo "• Problema de conexión con Mercado Pago<br>";
                echo "• CURL no habilitado en el servidor";
                echo "</div>";
            }
        }

    } catch (Exception $e) {
        echo "<div class='error-box'>";
        echo "<strong>❌ Error de conexión:</strong><br>";
        echo htmlspecialchars($e->getMessage());
        echo "</div>";
    }
    ?>

    <hr>
    <div style="text-align: center; margin-top: 30px;">
        <a href="checkout.php" class="btn btn-primary">← Volver al Checkout</a>
        <a href="tienda.php" class="btn btn-secondary">Ir a Tienda</a>
    </div>
</div>
</body>
</html>
