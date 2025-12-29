<?php
/**
 * Test de configuración de email
 * Diagnóstico completo del sistema de correos
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'config/database.php';
require_once 'config/email.php';

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Email - Terapias Elnath</title>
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
        .btn {
            margin-top: 20px;
        }
    </style>
</head>
<body>
<div class="container">
    <h1>🔍 Test de Configuración de Email</h1>

    <?php
    echo "<h2>1. Verificar Configuración</h2>";

    echo "<table>";
    echo "<tr><th>Parámetro</th><th>Valor</th><th>Estado</th></tr>";

    $config = [
        'SMTP Habilitado' => SMTP_ENABLED ? 'Sí' : 'No',
        'Host SMTP' => SMTP_HOST,
        'Puerto SMTP' => SMTP_PORT,
        'Seguridad' => SMTP_SECURE,
        'Usuario SMTP' => SMTP_USERNAME,
        'Email Remitente' => EMAIL_FROM,
        'Nombre Remitente' => EMAIL_FROM_NAME,
        'Email Admin' => EMAIL_ADMIN,
        'Modo Desarrollo' => EMAIL_DEV_MODE ? 'Activado' : 'Desactivado'
    ];

    foreach ($config as $key => $value) {
        $estado = '<span class="success">✓ OK</span>';
        if (empty($value) && $value !== '0' && $value !== 0) {
            $estado = '<span class="error">✗ Vacío</span>';
        }
        echo "<tr>";
        echo "<td><strong>$key</strong></td>";
        echo "<td>" . htmlspecialchars($value) . "</td>";
        echo "<td>$estado</td>";
        echo "</tr>";
    }

    echo "</table>";

    // Verificar si PHPMailer está instalado
    echo "<h2>2. Verificar PHPMailer</h2>";

    $phpMailerPath = __DIR__ . '/vendor/autoload.php';
    if (file_exists($phpMailerPath)) {
        echo "<div class='success-box'>";
        echo "✅ <strong>PHPMailer está instalado</strong><br>";
        echo "Ruta: $phpMailerPath";
        echo "</div>";
    } else {
        echo "<div class='error-box'>";
        echo "❌ <strong>PHPMailer NO está instalado</strong><br><br>";
        echo "<strong>Para instalarlo, ejecuta en la raíz del proyecto:</strong><br>";
        echo "<code>composer require phpmailer/phpmailer</code><br><br>";
        echo "<strong>O descarga manualmente desde:</strong><br>";
        echo "<a href='https://github.com/PHPMailer/PHPMailer' target='_blank'>https://github.com/PHPMailer/PHPMailer</a>";
        echo "</div>";
    }

    // Test de envío de correo
    echo "<h2>3. Test de Envío de Correo</h2>";

    if (isset($_POST['enviar_test'])) {
        $emailTest = $_POST['email_test'] ?? EMAIL_ADMIN;

        echo "<div class='info-box'>";
        echo "<strong>Enviando correo de prueba a:</strong> " . htmlspecialchars($emailTest);
        echo "</div>";

        $asunto = "Test de Email - Terapias Elnath - " . date('Y-m-d H:i:s');
        $mensaje = "
        <html>
        <body style='font-family: Arial, sans-serif;'>
            <h2>✅ Test de Email Exitoso</h2>
            <p>Si estás leyendo esto, <strong>el sistema de correos está funcionando correctamente</strong>.</p>
            <p><strong>Fecha:</strong> " . date('Y-m-d H:i:s') . "</p>
            <p><strong>Configuración:</strong></p>
            <ul>
                <li>SMTP: " . (SMTP_ENABLED ? 'Habilitado' : 'Deshabilitado') . "</li>
                <li>Host: " . SMTP_HOST . "</li>
                <li>Puerto: " . SMTP_PORT . "</li>
                <li>Usuario: " . SMTP_USERNAME . "</li>
            </ul>
            <hr>
            <p style='color: #666; font-size: 0.9em;'>Este es un correo de prueba desde Terapias Elnath</p>
        </body>
        </html>
        ";

        try {
            $resultado = enviarCorreo($emailTest, $asunto, $mensaje, true);

            if ($resultado) {
                echo "<div class='success-box'>";
                echo "<strong>✅ Correo enviado exitosamente</strong><br>";
                echo "Revisa la bandeja de entrada de: <strong>" . htmlspecialchars($emailTest) . "</strong><br>";
                echo "También revisa la carpeta de SPAM por si acaso.";
                echo "</div>";
            } else {
                echo "<div class='error-box'>";
                echo "<strong>❌ Error al enviar correo</strong><br>";
                echo "El sistema reportó un error al intentar enviar el correo.<br>";
                echo "Revisa los logs del servidor para más detalles.";
                echo "</div>";
            }
        } catch (Exception $e) {
            echo "<div class='error-box'>";
            echo "<strong>❌ Excepción al enviar correo:</strong><br>";
            echo htmlspecialchars($e->getMessage());
            echo "</div>";
        }

        // Mostrar logs si es modo desarrollo
        if (EMAIL_DEV_MODE) {
            $logFile = __DIR__ . '/logs/emails.log';
            if (file_exists($logFile)) {
                echo "<div class='info-box'>";
                echo "<strong>📋 Últimas líneas del log (modo desarrollo):</strong><br>";
                echo "<pre style='max-height: 300px; overflow-y: auto;'>";
                echo htmlspecialchars(tail($logFile, 50));
                echo "</pre>";
                echo "</div>";
            }
        }
    }

    // Formulario de test
    ?>

    <form method="POST">
        <div class="mb-3">
            <label for="email_test" class="form-label">Email de prueba:</label>
            <input type="email" class="form-control" id="email_test" name="email_test"
                   value="<?php echo EMAIL_ADMIN; ?>" required>
            <small class="form-text text-muted">El correo de prueba se enviará a esta dirección</small>
        </div>
        <button type="submit" name="enviar_test" class="btn btn-primary">
            📧 Enviar Correo de Prueba
        </button>
    </form>

    <hr>
    <div style="text-align: center; margin-top: 30px;">
        <a href="tienda.php" class="btn btn-secondary">← Volver a Tienda</a>
    </div>
</div>
</body>
</html>

<?php
// Función helper para leer últimas líneas de un archivo
function tail($filename, $lines = 10) {
    if (!file_exists($filename)) {
        return "Archivo no encontrado";
    }

    $file = file($filename);
    return implode("", array_slice($file, -$lines));
}
?>
