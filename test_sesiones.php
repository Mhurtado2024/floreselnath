<?php
/**
 * Test de Sesiones PHP
 * Subir a producción para diagnosticar el problema del carrito
 */

// Usar la configuración centralizada de sesiones
require_once 'config/session.php';

// Verificar si ya hay un contador de visitas
if (!isset($_SESSION['contador'])) {
    $_SESSION['contador'] = 1;
    $mensaje = "Primera visita - Sesión creada";
} else {
    $_SESSION['contador']++;
    $mensaje = "Has recargado esta página " . $_SESSION['contador'] . " veces";
}

// Información de la sesión
$session_id = session_id();
$session_path = session_save_path();
$session_name = session_name();

// Información de permisos del directorio de sesiones
$permisos_sesion = '';
if (is_writable($session_path)) {
    $permisos_sesion = "✓ El directorio de sesiones es escribible";
} else {
    $permisos_sesion = "✗ PROBLEMA: El directorio de sesiones NO es escribible";
}

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test de Sesiones PHP</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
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
            color: #333;
            border-bottom: 3px solid #4a148c;
            padding-bottom: 10px;
        }
        .info-box {
            background: #e3f2fd;
            padding: 15px;
            border-left: 4px solid #2196F3;
            margin: 15px 0;
        }
        .success {
            background: #d4edda;
            border-left-color: #28a745;
            color: #155724;
        }
        .error {
            background: #f8d7da;
            border-left-color: #dc3545;
            color: #721c24;
        }
        .warning {
            background: #fff3cd;
            border-left-color: #ffc107;
            color: #856404;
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
            display: inline-block;
            padding: 10px 20px;
            background: #4a148c;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 20px;
        }
        .btn:hover {
            background: #6a1b9a;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔍 Test de Sesiones PHP</h1>

        <div class="info-box <?php echo isset($_SESSION['contador']) && $_SESSION['contador'] > 1 ? 'success' : 'warning'; ?>">
            <h3><?php echo $mensaje; ?></h3>
            <p><strong>Recarga esta página para verificar que el contador aumenta.</strong></p>
        </div>

        <h2>Información de la Sesión</h2>
        <table>
            <tr>
                <th>Parámetro</th>
                <th>Valor</th>
            </tr>
            <tr>
                <td><strong>Session ID</strong></td>
                <td><?php echo $session_id; ?></td>
            </tr>
            <tr>
                <td><strong>Nombre de sesión</strong></td>
                <td><?php echo $session_name; ?></td>
            </tr>
            <tr>
                <td><strong>Ruta de sesiones</strong></td>
                <td><?php echo $session_path ?: 'No establecida (usando default)'; ?></td>
            </tr>
            <tr>
                <td><strong>Permisos</strong></td>
                <td><?php echo $permisos_sesion; ?></td>
            </tr>
            <tr>
                <td><strong>Cookie de sesión enviada</strong></td>
                <td><?php echo isset($_COOKIE[$session_name]) ? 'Sí ✓' : 'No ✗'; ?></td>
            </tr>
        </table>

        <h2>Variables de Sesión Actuales</h2>
        <div class="info-box">
            <pre><?php print_r($_SESSION); ?></pre>
        </div>

        <h2>Información PHP</h2>
        <table>
            <tr>
                <td><strong>Versión de PHP</strong></td>
                <td><?php echo phpversion(); ?></td>
            </tr>
            <tr>
                <td><strong>session.save_handler</strong></td>
                <td><?php echo ini_get('session.save_handler'); ?></td>
            </tr>
            <tr>
                <td><strong>session.save_path</strong></td>
                <td><?php echo ini_get('session.save_path') ?: 'Default del sistema'; ?></td>
            </tr>
            <tr>
                <td><strong>session.gc_probability</strong></td>
                <td><?php echo ini_get('session.gc_probability'); ?></td>
            </tr>
            <tr>
                <td><strong>session.cookie_lifetime</strong></td>
                <td><?php echo ini_get('session.cookie_lifetime'); ?> segundos</td>
            </tr>
            <tr>
                <td><strong>session.use_cookies</strong></td>
                <td><?php echo ini_get('session.use_cookies') ? 'Sí ✓' : 'No ✗'; ?></td>
            </tr>
        </table>

        <h2>¿Qué hacer si las sesiones no funcionan?</h2>
        <div class="info-box warning">
            <p><strong>Si el contador NO aumenta al recargar:</strong></p>
            <ol>
                <li>Verifica que el archivo <code>.user.ini</code> esté en la raíz del proyecto</li>
                <li>Crea una carpeta <code>tmp/sessions</code> con permisos 755</li>
                <li>Espera 5 minutos para que el servidor cargue el .user.ini</li>
                <li>Contacta al soporte del hosting si el problema persiste</li>
            </ol>
        </div>

        <div style="text-align: center;">
            <a href="test_sesiones.php" class="btn">🔄 Recargar Página</a>
            <a href="tienda.php" class="btn">🛒 Ir a Tienda</a>
        </div>
    </div>
</body>
</html>
