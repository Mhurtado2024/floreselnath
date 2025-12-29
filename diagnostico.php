<?php
/**
 * Script de diagnóstico completo del sistema
 * Verifica configuración, seguridad, base de datos y funcionalidades
 */

// Configurar para mostrar errores solo en este script
error_reporting(E_ALL);
ini_set('display_errors', 1);

$diagnostico = [
    'errores' => [],
    'advertencias' => [],
    'exitos' => []
];

echo "<!DOCTYPE html>
<html lang='es'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Diagnóstico del Sistema - Terapias Elnath</title>
    <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css' rel='stylesheet'>
    <link rel='stylesheet' href='https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css'>
    <style>
        body { padding: 40px 20px; background: #f8f9fa; }
        .container { max-width: 1200px; }
        .diagnostic-card { margin-bottom: 20px; }
        .test-item { padding: 10px; margin: 5px 0; border-radius: 5px; }
        .test-success { background: #d4edda; color: #155724; }
        .test-warning { background: #fff3cd; color: #856404; }
        .test-error { background: #f8d7da; color: #721c24; }
        .section-title { margin-top: 30px; padding-bottom: 10px; border-bottom: 2px solid #dee2e6; }
        code { background: #e9ecef; padding: 2px 6px; border-radius: 3px; }
    </style>
</head>
<body>
<div class='container'>
    <h1 class='mb-4'><i class='bi bi-clipboard-check'></i> Diagnóstico del Sistema</h1>
    <p class='text-muted'>Verificación completa de configuración, seguridad y funcionalidades</p>
";

// ========================================
// 1. INFORMACIÓN DEL SISTEMA
// ========================================
echo "<div class='card diagnostic-card'>
    <div class='card-header bg-primary text-white'>
        <h5 class='mb-0'><i class='bi bi-info-circle'></i> Información del Sistema</h5>
    </div>
    <div class='card-body'>
        <table class='table table-sm'>
            <tr><td><strong>Versión PHP:</strong></td><td>" . PHP_VERSION . "</td></tr>
            <tr><td><strong>Sistema Operativo:</strong></td><td>" . PHP_OS . "</td></tr>
            <tr><td><strong>Servidor Web:</strong></td><td>" . ($_SERVER['SERVER_SOFTWARE'] ?? 'No detectado') . "</td></tr>
            <tr><td><strong>Memoria Límite:</strong></td><td>" . ini_get('memory_limit') . "</td></tr>
            <tr><td><strong>Tiempo Ejecución:</strong></td><td>" . ini_get('max_execution_time') . "s</td></tr>
            <tr><td><strong>Upload Max:</strong></td><td>" . ini_get('upload_max_filesize') . "</td></tr>
            <tr><td><strong>Post Max:</strong></td><td>" . ini_get('post_max_size') . "</td></tr>
        </table>
    </div>
</div>";

// ========================================
// 2. ARCHIVOS DE CONFIGURACIÓN
// ========================================
echo "<div class='card diagnostic-card'>
    <div class='card-header bg-secondary text-white'>
        <h5 class='mb-0'><i class='bi bi-file-earmark-text'></i> Archivos de Configuración</h5>
    </div>
    <div class='card-body'>";

$archivos_requeridos = [
    '.env' => 'Variables de entorno (CRÍTICO)',
    '.htaccess' => 'Configuración Apache',
    'config/database.php' => 'Configuración de base de datos',
    'config/session.php' => 'Configuración de sesiones',
    'config/env.php' => 'Cargador de variables de entorno',
    'config/csrf.php' => 'Protección CSRF',
    'config/security_headers.php' => 'Headers de seguridad',
    'config/admin_auth.php' => 'Autenticación admin',
];

foreach ($archivos_requeridos as $archivo => $descripcion) {
    $existe = file_exists(__DIR__ . '/' . $archivo);
    $legible = $existe && is_readable(__DIR__ . '/' . $archivo);

    if ($existe && $legible) {
        echo "<div class='test-item test-success'><i class='bi bi-check-circle'></i> <code>$archivo</code> - $descripcion</div>";
        $diagnostico['exitos'][] = "Archivo $archivo encontrado y legible";
    } elseif ($existe) {
        echo "<div class='test-item test-warning'><i class='bi bi-exclamation-triangle'></i> <code>$archivo</code> existe pero no es legible</div>";
        $diagnostico['advertencias'][] = "Archivo $archivo no es legible";
    } else {
        echo "<div class='test-item test-error'><i class='bi bi-x-circle'></i> <code>$archivo</code> NO ENCONTRADO - $descripcion</div>";
        $diagnostico['errores'][] = "Archivo $archivo no encontrado";
    }
}

echo "</div></div>";

// ========================================
// 3. VARIABLES DE ENTORNO
// ========================================
echo "<div class='card diagnostic-card'>
    <div class='card-header bg-info text-white'>
        <h5 class='mb-0'><i class='bi bi-gear'></i> Variables de Entorno</h5>
    </div>
    <div class='card-body'>";

if (file_exists(__DIR__ . '/.env')) {
    require_once __DIR__ . '/config/env.php';
    DotEnv::load(__DIR__);

    $vars_requeridas = ['DB_HOST', 'DB_USER', 'DB_PASS', 'DB_NAME', 'DB_CHARSET'];
    $todas_presentes = true;

    foreach ($vars_requeridas as $var) {
        $valor = DotEnv::get($var);
        if ($valor) {
            $valor_mostrar = ($var === 'DB_PASS') ? '***configurado***' : $valor;
            echo "<div class='test-item test-success'><i class='bi bi-check-circle'></i> <code>$var</code> = $valor_mostrar</div>";
        } else {
            echo "<div class='test-item test-error'><i class='bi bi-x-circle'></i> <code>$var</code> NO CONFIGURADA</div>";
            $diagnostico['errores'][] = "Variable $var no configurada";
            $todas_presentes = false;
        }
    }

    if ($todas_presentes) {
        $diagnostico['exitos'][] = "Todas las variables de entorno configuradas";
    }
} else {
    echo "<div class='test-item test-error'><i class='bi bi-x-circle'></i> Archivo .env no encontrado</div>";
    $diagnostico['errores'][] = "Archivo .env no encontrado";
}

echo "</div></div>";

// ========================================
// 4. CONEXIÓN A BASE DE DATOS
// ========================================
echo "<div class='card diagnostic-card'>
    <div class='card-header bg-success text-white'>
        <h5 class='mb-0'><i class='bi bi-database'></i> Conexión a Base de Datos</h5>
    </div>
    <div class='card-body'>";

try {
    require_once __DIR__ . '/config/database.php';
    $pdo = getDBConnection();
    echo "<div class='test-item test-success'><i class='bi bi-check-circle'></i> Conexión exitosa a la base de datos</div>";
    echo "<div class='test-item test-success'><i class='bi bi-server'></i> Host: " . DB_HOST . "</div>";
    echo "<div class='test-item test-success'><i class='bi bi-database'></i> Base de datos: " . DB_NAME . "</div>";
    $diagnostico['exitos'][] = "Conexión a base de datos exitosa";

    // Verificar tablas críticas
    $tablas_requeridas = [
        'usuarios_admin',
        'carrusel',
        'carrusel_secciones_config',
        'productos',
        'pedidos',
        'visitas',
        'testimonios',
        'videos'
    ];

    echo "<h6 class='mt-3'>Tablas de la base de datos:</h6>";
    foreach ($tablas_requeridas as $tabla) {
        try {
            $stmt = $pdo->query("SELECT COUNT(*) as total FROM `$tabla`");
            $result = $stmt->fetch();
            echo "<div class='test-item test-success'><i class='bi bi-table'></i> Tabla <code>$tabla</code> - {$result['total']} registros</div>";
        } catch (PDOException $e) {
            echo "<div class='test-item test-error'><i class='bi bi-x-circle'></i> Tabla <code>$tabla</code> NO EXISTE</div>";
            $diagnostico['errores'][] = "Tabla $tabla no existe";
        }
    }

} catch (Exception $e) {
    echo "<div class='test-item test-error'><i class='bi bi-x-circle'></i> Error de conexión: " . htmlspecialchars($e->getMessage()) . "</div>";
    $diagnostico['errores'][] = "Error de conexión a BD: " . $e->getMessage();
}

echo "</div></div>";

// ========================================
// 5. EXTENSIONES PHP
// ========================================
echo "<div class='card diagnostic-card'>
    <div class='card-header bg-warning text-dark'>
        <h5 class='mb-0'><i class='bi bi-puzzle'></i> Extensiones PHP</h5>
    </div>
    <div class='card-body'>";

$extensiones_requeridas = [
    'pdo' => 'PDO (Base de datos)',
    'pdo_mysql' => 'PDO MySQL Driver',
    'session' => 'Sesiones PHP',
    'json' => 'JSON',
    'mbstring' => 'Multibyte String',
    'fileinfo' => 'FileInfo (para validar archivos)',
    'gd' => 'GD (para imágenes)'
];

foreach ($extensiones_requeridas as $ext => $descripcion) {
    if (extension_loaded($ext)) {
        echo "<div class='test-item test-success'><i class='bi bi-check-circle'></i> <code>$ext</code> - $descripcion</div>";
    } else {
        echo "<div class='test-item test-error'><i class='bi bi-x-circle'></i> <code>$ext</code> NO INSTALADA - $descripcion</div>";
        $diagnostico['errores'][] = "Extensión $ext no instalada";
    }
}

echo "</div></div>";

// ========================================
// 6. PERMISOS DE DIRECTORIOS
// ========================================
echo "<div class='card diagnostic-card'>
    <div class='card-header bg-dark text-white'>
        <h5 class='mb-0'><i class='bi bi-folder-check'></i> Permisos de Directorios</h5>
    </div>
    <div class='card-body'>";

$directorios_escribibles = [
    'tmp/sessions' => 'Sesiones temporales',
    'img/carousel' => 'Imágenes del carrusel',
    'uploads' => 'Archivos subidos (si existe)'
];

foreach ($directorios_escribibles as $dir => $descripcion) {
    $ruta = __DIR__ . '/' . $dir;

    if (!file_exists($ruta)) {
        // Intentar crear el directorio
        if (@mkdir($ruta, 0755, true)) {
            echo "<div class='test-item test-success'><i class='bi bi-folder-plus'></i> <code>$dir</code> creado - $descripcion</div>";
            $diagnostico['exitos'][] = "Directorio $dir creado";
        } else {
            echo "<div class='test-item test-warning'><i class='bi bi-exclamation-triangle'></i> <code>$dir</code> no existe y no se pudo crear - $descripcion</div>";
            $diagnostico['advertencias'][] = "Directorio $dir no se pudo crear";
        }
    } elseif (is_writable($ruta)) {
        echo "<div class='test-item test-success'><i class='bi bi-check-circle'></i> <code>$dir</code> escribible - $descripcion</div>";
    } else {
        echo "<div class='test-item test-error'><i class='bi bi-x-circle'></i> <code>$dir</code> NO ESCRIBIBLE - $descripcion</div>";
        $diagnostico['errores'][] = "Directorio $dir no es escribible";
    }
}

echo "</div></div>";

// ========================================
// 7. SEGURIDAD
// ========================================
echo "<div class='card diagnostic-card'>
    <div class='card-header bg-danger text-white'>
        <h5 class='mb-0'><i class='bi bi-shield-check'></i> Verificaciones de Seguridad</h5>
    </div>
    <div class='card-body'>";

// Verificar .htaccess
if (file_exists(__DIR__ . '/.htaccess')) {
    $htaccess_content = file_get_contents(__DIR__ . '/.htaccess');

    $checks_htaccess = [
        'X-Frame-Options' => strpos($htaccess_content, 'X-Frame-Options') !== false,
        'X-Content-Type-Options' => strpos($htaccess_content, 'X-Content-Type-Options') !== false,
        'Content-Security-Policy' => strpos($htaccess_content, 'Content-Security-Policy') !== false,
        'Options -Indexes' => strpos($htaccess_content, 'Options -Indexes') !== false,
    ];

    foreach ($checks_htaccess as $check => $presente) {
        if ($presente) {
            echo "<div class='test-item test-success'><i class='bi bi-check-circle'></i> Header <code>$check</code> configurado</div>";
        } else {
            echo "<div class='test-item test-warning'><i class='bi bi-exclamation-triangle'></i> Header <code>$check</code> NO configurado</div>";
            $diagnostico['advertencias'][] = "Header $check no configurado en .htaccess";
        }
    }
}

// Verificar que .env no sea público
$env_url = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://" . $_SERVER['HTTP_HOST'] . dirname($_SERVER['PHP_SELF']) . '/.env';
$headers = @get_headers($env_url);
if ($headers && strpos($headers[0], '403') !== false || strpos($headers[0], '404') !== false) {
    echo "<div class='test-item test-success'><i class='bi bi-check-circle'></i> Archivo .env NO accesible públicamente</div>";
    $diagnostico['exitos'][] = "Archivo .env protegido";
} else {
    echo "<div class='test-item test-error'><i class='bi bi-x-circle'></i> Archivo .env podría ser accesible públicamente</div>";
    $diagnostico['errores'][] = "Archivo .env podría ser accesible";
}

echo "</div></div>";

// ========================================
// RESUMEN FINAL
// ========================================
$total_errores = count($diagnostico['errores']);
$total_advertencias = count($diagnostico['advertencias']);
$total_exitos = count($diagnostico['exitos']);

$status_class = 'success';
$status_icon = 'check-circle';
$status_mensaje = 'El sistema está funcionando correctamente';

if ($total_errores > 0) {
    $status_class = 'danger';
    $status_icon = 'x-circle';
    $status_mensaje = "Se encontraron $total_errores error(es) crítico(s)";
} elseif ($total_advertencias > 0) {
    $status_class = 'warning';
    $status_icon = 'exclamation-triangle';
    $status_mensaje = "Se encontraron $total_advertencias advertencia(s)";
}

echo "<div class='alert alert-$status_class'>
    <h4><i class='bi bi-$status_icon'></i> Resumen del Diagnóstico</h4>
    <p class='mb-0'>$status_mensaje</p>
    <hr>
    <p class='mb-0'>
        <strong>Exitosos:</strong> $total_exitos |
        <strong>Advertencias:</strong> $total_advertencias |
        <strong>Errores:</strong> $total_errores
    </p>
</div>";

if ($total_errores > 0) {
    echo "<div class='alert alert-danger'><strong>Errores Críticos:</strong><ul class='mb-0'>";
    foreach ($diagnostico['errores'] as $error) {
        echo "<li>$error</li>";
    }
    echo "</ul></div>";
}

if ($total_advertencias > 0) {
    echo "<div class='alert alert-warning'><strong>Advertencias:</strong><ul class='mb-0'>";
    foreach ($diagnostico['advertencias'] as $advertencia) {
        echo "<li>$advertencia</li>";
    }
    echo "</ul></div>";
}

echo "<div class='alert alert-info mt-4'>
    <p><strong><i class='bi bi-info-circle'></i> Nota de Seguridad:</strong></p>
    <p>Este archivo de diagnóstico expone información del sistema. Por seguridad:</p>
    <ul class='mb-0'>
        <li>Elimínalo o protégelo antes de ir a producción</li>
        <li>Nunca lo dejes accesible públicamente en un sitio en producción</li>
        <li>Considera usar autenticación para acceder a él</li>
    </ul>
</div>";

echo "<p class='text-center text-muted mt-4'>Diagnóstico ejecutado el " . date('Y-m-d H:i:s') . "</p>";

echo "</div></body></html>";
?>
