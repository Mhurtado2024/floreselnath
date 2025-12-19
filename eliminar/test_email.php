<?php
/**
 * ARCHIVO DE PRUEBA DE ENVÍO DE CORREOS
 *
 * Usa este archivo para probar la configuración de correo
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'config/email.php';

echo "<h2>Prueba de Envío de Correos - Flores Elnath</h2>";
echo "<hr>";

// Correo de prueba
$emailPrueba = "marco.hurtado312@gmail.com";

echo "<h3>Configuración Actual:</h3>";
echo "<p><strong>SMTP Habilitado:</strong> " . (SMTP_ENABLED ? 'Sí' : 'No') . "</p>";
echo "<p><strong>Método:</strong> " . (SMTP_ENABLED ? 'SMTP (' . SMTP_HOST . ')' : 'mail() de PHP') . "</p>";
echo "<p><strong>Email Remitente:</strong> " . EMAIL_FROM . "</p>";
echo "<p><strong>Nombre Remitente:</strong> " . EMAIL_FROM_NAME . "</p>";
echo "<hr>";

// Probar envío
echo "<h3>Enviando correo de prueba a: <strong>$emailPrueba</strong></h3>";

$asunto = "Prueba de Correo - Flores Elnath";
$mensaje = generarEmailPedido(
    "Cliente de Prueba",
    "ORD-TEST-001",
    [
        [
            'nombre' => 'Flores de Bach Uso General',
            'cantidad' => 1,
            'precio_unitario' => 10000,
            'subtotal' => 10000
        ]
    ],
    10000,
    5000,
    15000,
    'domicilio'
);

$resultado = enviarCorreo($emailPrueba, $asunto, $mensaje, true);

if ($resultado) {
    echo "<p style='color: green; font-weight: bold;'>✓ Correo enviado exitosamente!</p>";
    echo "<p>Revisa tu bandeja de entrada (o spam) en: <strong>$emailPrueba</strong></p>";
} else {
    echo "<p style='color: red; font-weight: bold;'>✗ Error al enviar correo</p>";
    echo "<p>Verifica los logs de PHP o la configuración SMTP en config/email.php</p>";
}

echo "<hr>";
echo "<h3>Instrucciones de Configuración:</h3>";

if (!SMTP_ENABLED) {
    echo "<div style='background: #fff3cd; padding: 15px; border-left: 4px solid #ffc107; margin: 20px 0;'>";
    echo "<h4>SMTP está deshabilitado</h4>";
    echo "<p>Actualmente se está usando la función mail() de PHP. Para que funcione necesitas:</p>";
    echo "<ol>";
    echo "<li>Configurar un servidor SMTP en XAMPP (no recomendado)</li>";
    echo "<li><strong>O mejor: Habilitar SMTP en config/email.php</strong></li>";
    echo "</ol>";
    echo "</div>";

    echo "<h4>Opción Recomendada: Usar Gmail con SMTP</h4>";
    echo "<ol>";
    echo "<li>Ve a tu cuenta de Gmail → Seguridad</li>";
    echo "<li>Activa la verificación en dos pasos</li>";
    echo "<li>Genera una 'Contraseña de aplicación' para 'Correo'</li>";
    echo "<li>Edita <code>config/email.php</code> y configura:";
    echo "<pre style='background: #f4f4f4; padding: 10px; border-radius: 5px;'>";
    echo "define('SMTP_ENABLED', true);\n";
    echo "define('SMTP_USERNAME', 'tu_email@gmail.com');\n";
    echo "define('SMTP_PASSWORD', 'tu_contraseña_de_app');\n";
    echo "</pre>";
    echo "</li>";
    echo "</ol>";
} else {
    echo "<div style='background: #d4edda; padding: 15px; border-left: 4px solid #28a745; margin: 20px 0;'>";
    echo "<h4>SMTP está habilitado</h4>";
    echo "<p><strong>Host:</strong> " . SMTP_HOST . "</p>";
    echo "<p><strong>Puerto:</strong> " . SMTP_PORT . "</p>";
    echo "<p><strong>Usuario:</strong> " . SMTP_USERNAME . "</p>";
    echo "</div>";

    if (SMTP_USERNAME === 'tu_correo@gmail.com') {
        echo "<div style='background: #f8d7da; padding: 15px; border-left: 4px solid #dc3545; margin: 20px 0;'>";
        echo "<p><strong>⚠ Advertencia:</strong> Aún tienes las credenciales de ejemplo. Edita <code>config/email.php</code> con tus datos reales.</p>";
        echo "</div>";
    }
}

echo "<h4>Alternativas a Gmail:</h4>";
echo "<ul>";
echo "<li><strong>Outlook/Hotmail:</strong> smtp-mail.outlook.com, puerto 587</li>";
echo "<li><strong>SendGrid:</strong> smtp.sendgrid.net (servicio profesional gratuito hasta 100 emails/día)</li>";
echo "<li><strong>Mailgun:</strong> smtp.mailgun.org (servicio profesional)</li>";
echo "<li><strong>SMTP del hosting:</strong> Consulta los datos SMTP de tu hosting</li>";
echo "</ul>";

echo "<hr>";
echo "<p><a href='test_email.php'>🔄 Volver a probar</a> | <a href='tienda.php'>🛒 Ir a la Tienda</a></p>";
?>
