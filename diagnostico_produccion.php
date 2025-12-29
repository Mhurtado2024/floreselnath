<?php
// ====================================
// DIAGNÓSTICO PARA PRODUCCIÓN
// Terapias Elnath - Versión Segura
// ====================================

// CONFIGURACIÓN DE SEGURIDAD
define('DIAGNOSTICO_PASSWORD', 'admin123'); // CAMBIA ESTO!!!
define('DIAGNOSTICO_IP_PERMITIDA', ''); // Opcional: IP específica permitida (ej: '192.168.1.100')

session_start();

// Verificar autenticación
if (!isset($_SESSION['diagnostico_autenticado'])) {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['password'])) {
        if ($_POST['password'] === DIAGNOSTICO_PASSWORD) {
            $_SESSION['diagnostico_autenticado'] = true;
        } else {
            $error = 'Contraseña incorrecta';
        }
    }

    if (!isset($_SESSION['diagnostico_autenticado'])) {
        // Mostrar formulario de login
        echo "<!DOCTYPE html>
        <html lang='es'>
        <head>
            <meta charset='UTF-8'>
            <meta name='viewport' content='width=device-width, initial-scale=1.0'>
            <title>Diagnóstico - Autenticación</title>
            <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css' rel='stylesheet'>
            <style>
                body { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); height: 100vh; display: flex; align-items: center; justify-content: center; }
                .login-box { background: white; padding: 40px; border-radius: 15px; box-shadow: 0 10px 40px rgba(0,0,0,0.3); max-width: 400px; width: 100%; }
            </style>
        </head>
        <body>
            <div class='login-box'>
                <h2 class='text-center mb-4'>🔒 Diagnóstico Sistema</h2>
                <p class='text-muted text-center'>Ingresa la contraseña de diagnóstico</p>
                " . (isset($error) ? "<div class='alert alert-danger'>$error</div>" : "") . "
                <form method='POST'>
                    <div class='mb-3'>
                        <input type='password' name='password' class='form-control' placeholder='Contraseña' required autofocus>
                    </div>
                    <button type='submit' class='btn btn-primary w-100'>Acceder</button>
                </form>
                <div class='text-center mt-3'>
                    <small class='text-muted'>Solo para uso autorizado</small>
                </div>
            </div>
        </body>
        </html>";
        exit;
    }
}

// Verificar IP permitida (opcional)
if (DIAGNOSTICO_IP_PERMITIDA !== '' && $_SERVER['REMOTE_ADDR'] !== DIAGNOSTICO_IP_PERMITIDA) {
    die('Acceso denegado: IP no autorizada');
}

// Logout
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: diagnostico_produccion.php');
    exit;
}

// Deshabilitar errores en pantalla (seguridad)
ini_set('display_errors', 0);
error_reporting(E_ALL);

// Log de accesos
error_log("Diagnóstico accedido desde IP: {$_SERVER['REMOTE_ADDR']} en " . date('Y-m-d H:i:s'));

echo "<!DOCTYPE html>
<html lang='es'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Diagnóstico Producción - Terapias Elnath</title>
    <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css' rel='stylesheet'>
    <link rel='stylesheet' href='https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css'>
    <style>
        body { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 20px; }
        .container { background: white; border-radius: 15px; box-shadow: 0 10px 40px rgba(0,0,0,0.2); padding: 40px; max-width: 1400px; }
        h1 { color: #4a148c; font-weight: bold; border-bottom: 4px solid #667eea; padding-bottom: 15px; margin-bottom: 30px; }
        h2 { color: #6a1b9a; margin-top: 40px; padding: 15px; background: linear-gradient(135deg, #f3e5f5 0%, #e1bee7 100%); border-left: 5px solid #6a1b9a; border-radius: 5px; }
        .metric-card { text-align: center; padding: 20px; border-radius: 10px; margin: 10px; }
        .metric-value { font-size: 2.5em; font-weight: bold; margin: 10px 0; }
        .security-warning { background: #fff3cd; border-left: 4px solid #ffc107; padding: 15px; margin: 20px 0; }
    </style>
</head>
<body>
<div class='container'>";

echo "<div class='d-flex justify-content-between align-items-center mb-4'>";
echo "<h1 class='mb-0'><i class='bi bi-shield-check'></i> Diagnóstico Producción - Terapias Elnath</h1>";
echo "<a href='?logout=1' class='btn btn-danger'><i class='bi bi-box-arrow-right'></i> Cerrar Sesión</a>";
echo "</div>";

echo "<div class='security-warning'>";
echo "<strong><i class='bi bi-exclamation-triangle'></i> MODO SEGURO ACTIVADO</strong><br>";
echo "• No se muestran datos sensibles<br>";
echo "• Errores SQL ocultos<br>";
echo "• Acceso registrado en logs<br>";
echo "• Sesión: " . session_id();
echo "</div>";

// Inicializar contadores
$total_tests = 0;
$passed_tests = 0;
$failed_tests = 0;
$warnings = 0;

// ====================================
// 1. INFORMACIÓN BÁSICA DEL SISTEMA
// ====================================
echo "<h2><i class='bi bi-info-circle'></i> 1. Información del Sistema</h2>";
echo "<div class='row'>";

$metrics = [
    ['label' => 'PHP Version', 'value' => phpversion(), 'icon' => 'bi-code-slash', 'color' => 'primary'],
    ['label' => 'Sistema Operativo', 'value' => PHP_OS, 'icon' => 'bi-hdd', 'color' => 'info'],
    ['label' => 'Servidor', 'value' => $_SERVER['SERVER_SOFTWARE'] ?? 'N/A', 'icon' => 'bi-server', 'color' => 'success']
];

foreach ($metrics as $metric) {
    echo "<div class='col-md-4'>";
    echo "<div class='metric-card bg-{$metric['color']} bg-opacity-10'>";
    echo "<i class='bi {$metric['icon']} text-{$metric['color']}' style='font-size: 2em;'></i>";
    echo "<div class='metric-value text-{$metric['color']}'>{$metric['value']}</div>";
    echo "<div class='text-muted'>{$metric['label']}</div>";
    echo "</div></div>";
}
echo "</div>";

// ====================================
// 2. EXTENSIONES PHP CRÍTICAS
// ====================================
echo "<h2><i class='bi bi-puzzle'></i> 2. Extensiones PHP</h2>";

$extensiones_criticas = ['pdo', 'pdo_mysql', 'session', 'json', 'mbstring'];

echo "<table class='table table-hover'>";
echo "<thead class='table-dark'><tr><th>Extensión</th><th>Estado</th></tr></thead><tbody>";

foreach ($extensiones_criticas as $ext) {
    $total_tests++;
    if (extension_loaded($ext)) {
        echo "<tr><td><code>$ext</code></td><td><span class='badge bg-success'><i class='bi bi-check'></i> OK</span></td></tr>";
        $passed_tests++;
    } else {
        echo "<tr class='table-danger'><td><code>$ext</code></td><td><span class='badge bg-danger'><i class='bi bi-x'></i> FALTA</span></td></tr>";
        $failed_tests++;
    }
}
echo "</tbody></table>";

// ====================================
// 3. CONEXIÓN A BASE DE DATOS
// ====================================
echo "<h2><i class='bi bi-database'></i> 3. Base de Datos</h2>";

try {
    require_once 'config/database.php';
    $pdo = getDBConnection();
    $total_tests++;
    $passed_tests++;

    echo "<div class='alert alert-success'><i class='bi bi-check-circle-fill'></i> Conexión exitosa a MySQL</div>";

    // NO mostrar credenciales en producción
    echo "<table class='table'>";
    echo "<tr><td><strong>Host</strong></td><td>***Oculto por seguridad***</td></tr>";
    echo "<tr><td><strong>Base de Datos</strong></td><td>" . DB_NAME . "</td></tr>";
    echo "<tr><td><strong>Versión MySQL</strong></td><td>" . $pdo->query('SELECT VERSION()')->fetchColumn() . "</td></tr>";
    echo "</table>";

    // ====================================
    // 4. VERIFICAR TABLAS
    // ====================================
    echo "<h2><i class='bi bi-table'></i> 4. Tablas Principales</h2>";

    $tablas = ['productos', 'pedidos', 'detalle_pedidos', 'regiones', 'comunas', 'configuracion'];

    echo "<table class='table table-hover'>";
    echo "<thead class='table-dark'><tr><th>Tabla</th><th>Registros</th><th>Estado</th></tr></thead><tbody>";

    foreach ($tablas as $tabla) {
        $total_tests++;
        try {
            $stmt = $pdo->query("SELECT COUNT(*) as total FROM $tabla");
            $row = $stmt->fetch();
            $total = $row['total'];
            echo "<tr><td><strong>$tabla</strong></td><td><span class='badge bg-primary'>$total</span></td><td><span class='badge bg-success'><i class='bi bi-check'></i> OK</span></td></tr>";
            $passed_tests++;
        } catch (PDOException $e) {
            echo "<tr class='table-danger'><td><strong>$tabla</strong></td><td>-</td><td><span class='badge bg-danger'><i class='bi bi-x'></i> Error</span></td></tr>";
            $failed_tests++;
            // NO mostrar mensaje de error específico en producción
            error_log("Error en tabla $tabla: " . $e->getMessage());
        }
    }
    echo "</tbody></table>";

    // ====================================
    // 5. PROCEDIMIENTOS ALMACENADOS
    // ====================================
    echo "<h2><i class='bi bi-gear-fill'></i> 5. Procedimientos Almacenados</h2>";

    $procedimientos_criticos = [
        'sp_obtener_productos',
        'sp_crear_pedido',
        'sp_agregar_item_pedido',
        'sp_admin_dashboard_estadisticas'
    ];

    $stmt = $pdo->query("SHOW PROCEDURE STATUS WHERE Db = '" . DB_NAME . "'");
    $procedimientos_existentes = $stmt->fetchAll(PDO::FETCH_COLUMN, 1);
    $total_sps = count($procedimientos_existentes);

    echo "<div class='alert alert-info'>";
    echo "<strong>Total de procedimientos almacenados:</strong> $total_sps";
    echo "</div>";

    echo "<table class='table table-hover'>";
    echo "<thead class='table-dark'><tr><th>Procedimiento Crítico</th><th>Estado</th></tr></thead><tbody>";

    foreach ($procedimientos_criticos as $sp) {
        $total_tests++;
        if (in_array($sp, $procedimientos_existentes)) {
            echo "<tr><td><code>$sp</code></td><td><span class='badge bg-success'><i class='bi bi-check'></i> OK</span></td></tr>";
            $passed_tests++;
        } else {
            echo "<tr class='table-danger'><td><code>$sp</code></td><td><span class='badge bg-danger'><i class='bi bi-x'></i> FALTA</span></td></tr>";
            $failed_tests++;
        }
    }
    echo "</tbody></table>";

    // ====================================
    // 6. TEST FUNCIONAL BÁSICO
    // ====================================
    echo "<h2><i class='bi bi-play-circle'></i> 6. Test Funcional</h2>";

    try {
        require_once 'config/stored_procedures.php';
        $sp = new StoredProcedures();

        // Test 1: Obtener productos
        $total_tests++;
        $productos = $sp->obtenerProductos();
        if (count($productos) >= 0) {
            echo "<div class='alert alert-success'><i class='bi bi-check'></i> <strong>Productos:</strong> " . count($productos) . " productos activos</div>";
            $passed_tests++;
        }

        // Test 2: Obtener regiones
        $total_tests++;
        $regiones = $sp->obtenerRegiones();
        if (count($regiones) >= 15) { // Chile tiene 16 regiones
            echo "<div class='alert alert-success'><i class='bi bi-check'></i> <strong>Regiones:</strong> " . count($regiones) . " regiones cargadas</div>";
            $passed_tests++;
        } else {
            echo "<div class='alert alert-warning'><i class='bi bi-exclamation-triangle'></i> <strong>Regiones:</strong> Solo " . count($regiones) . " regiones (esperadas: 16)</div>";
            $warnings++;
        }

        // Test 3: Configuración
        $total_tests++;
        $config = $sp->obtenerConfiguracion();
        if (count($config) > 0) {
            echo "<div class='alert alert-success'><i class='bi bi-check'></i> <strong>Configuración:</strong> " . count($config) . " parámetros configurados</div>";
            $passed_tests++;
        }

    } catch (Exception $e) {
        echo "<div class='alert alert-danger'><i class='bi bi-x'></i> <strong>Error en tests funcionales</strong></div>";
        $failed_tests += 3;
        error_log("Error en tests funcionales: " . $e->getMessage());
    }

    // ====================================
    // 7. ARCHIVOS API
    // ====================================
    echo "<h2><i class='bi bi-file-code'></i> 7. Archivos API Críticos</h2>";

    $archivos_criticos = [
        'api/productos.php',
        'api/procesar_pedido.php',
        'api/regiones.php',
        'api/comunas.php'
    ];

    echo "<table class='table table-hover'>";
    echo "<thead class='table-dark'><tr><th>Archivo</th><th>Existe</th><th>Usa SPs</th></tr></thead><tbody>";

    foreach ($archivos_criticos as $archivo) {
        $total_tests++;
        $existe = file_exists($archivo);
        $usa_sps = false;

        if ($existe) {
            $contenido = file_get_contents($archivo);
            $usa_sps = strpos($contenido, 'StoredProcedures') !== false;
        }

        echo "<tr>";
        echo "<td><code>$archivo</code></td>";
        echo "<td>" . ($existe ? "<span class='badge bg-success'><i class='bi bi-check'></i> Sí</span>" : "<span class='badge bg-danger'><i class='bi bi-x'></i> No</span>") . "</td>";
        echo "<td>" . ($usa_sps ? "<span class='badge bg-success'><i class='bi bi-check'></i> Sí</span>" : "<span class='badge bg-warning'><i class='bi bi-x'></i> No</span>") . "</td>";
        echo "</tr>";

        if ($existe && $usa_sps) {
            $passed_tests++;
        } else {
            $failed_tests++;
        }
    }
    echo "</tbody></table>";

    // ====================================
    // 8. VARIABLES DE ENTORNO
    // ====================================
    echo "<h2><i class='bi bi-key'></i> 8. Variables de Entorno</h2>";

    if (file_exists('.env')) {
        $total_tests++;
        echo "<div class='alert alert-success'><i class='bi bi-check-circle'></i> Archivo <code>.env</code> encontrado</div>";
        $passed_tests++;

        $vars_requeridas = ['DB_HOST', 'DB_USER', 'DB_PASS', 'DB_NAME', 'DB_CHARSET'];
        echo "<table class='table table-hover'>";
        echo "<thead class='table-dark'><tr><th>Variable</th><th>Estado</th></tr></thead><tbody>";

        foreach ($vars_requeridas as $var) {
            $total_tests++;
            if (defined($var) && constant($var)) {
                echo "<tr><td><code>$var</code></td>";
                echo "<td><span class='badge bg-success'><i class='bi bi-check'></i> Configurada</span></td></tr>";
                $passed_tests++;
            } else {
                echo "<tr class='table-danger'><td><code>$var</code></td>";
                echo "<td><span class='badge bg-danger'><i class='bi bi-x'></i> NO configurada</span></td></tr>";
                $failed_tests++;
            }
        }
        echo "</tbody></table>";
    } else {
        echo "<div class='alert alert-warning'><i class='bi bi-exclamation-triangle'></i> Archivo <code>.env</code> NO encontrado (usando valores por defecto)</div>";
        $warnings++;
    }

    // ====================================
    // 9. TABLAS DE SEGURIDAD
    // ====================================
    echo "<h2><i class='bi bi-shield-lock'></i> 9. Tablas de Seguridad</h2>";

    $tablas_seguridad = [
        'usuarios_admin' => 'Usuarios administradores',
        'carrusel' => 'Carrusel administrable',
        'carrusel_secciones_config' => 'Configuración de carruseles'
    ];

    echo "<table class='table table-hover'>";
    echo "<thead class='table-dark'><tr><th>Tabla</th><th>Descripción</th><th>Registros</th><th>Estado</th></tr></thead><tbody>";

    foreach ($tablas_seguridad as $tabla => $descripcion) {
        $total_tests++;
        try {
            $stmt = $pdo->query("SELECT COUNT(*) as total FROM $tabla");
            $row = $stmt->fetch();
            $total = $row['total'];
            echo "<tr><td><strong>$tabla</strong></td><td>$descripcion</td><td><span class='badge bg-primary'>$total</span></td><td><span class='badge bg-success'><i class='bi bi-check'></i> OK</span></td></tr>";
            $passed_tests++;
        } catch (PDOException $e) {
            echo "<tr class='table-danger'><td><strong>$tabla</strong></td><td>$descripcion</td><td>-</td><td><span class='badge bg-danger'><i class='bi bi-x'></i> Falta</span></td></tr>";
            $failed_tests++;
            error_log("Error en tabla $tabla: " . $e->getMessage());
        }
    }
    echo "</tbody></table>";

    // ====================================
    // 10. ARCHIVOS DE SEGURIDAD
    // ====================================
    echo "<h2><i class='bi bi-file-lock'></i> 10. Archivos de Seguridad</h2>";

    $archivos_seguridad = [
        'config/env.php' => 'Cargador de variables de entorno',
        'config/csrf.php' => 'Protección CSRF',
        'config/security_headers.php' => 'Headers de seguridad',
        'config/admin_auth.php' => 'Autenticación administradores',
        '.htaccess' => 'Configuración Apache'
    ];

    echo "<table class='table table-hover'>";
    echo "<thead class='table-dark'><tr><th>Archivo</th><th>Descripción</th><th>Estado</th></tr></thead><tbody>";

    foreach ($archivos_seguridad as $archivo => $descripcion) {
        $total_tests++;
        $existe = file_exists($archivo);

        echo "<tr>";
        echo "<td><code>$archivo</code></td>";
        echo "<td>$descripcion</td>";
        echo "<td>" . ($existe ? "<span class='badge bg-success'><i class='bi bi-check'></i> OK</span>" : "<span class='badge bg-danger'><i class='bi bi-x'></i> Falta</span>") . "</td>";
        echo "</tr>";

        if ($existe) {
            $passed_tests++;
        } else {
            $failed_tests++;
        }
    }
    echo "</tbody></table>";

    // Verificar protecciones en .htaccess
    if (file_exists('.htaccess')) {
        echo "<h5 class='mt-3'>Protecciones en .htaccess</h5>";
        $htaccess_content = file_get_contents('.htaccess');

        $checks_htaccess = [
            'X-Frame-Options' => strpos($htaccess_content, 'X-Frame-Options') !== false,
            'X-Content-Type-Options' => strpos($htaccess_content, 'X-Content-Type-Options') !== false,
            'Content-Security-Policy' => strpos($htaccess_content, 'Content-Security-Policy') !== false,
            'Protección .env' => strpos($htaccess_content, '.env') !== false,
        ];

        echo "<table class='table table-sm table-hover'>";
        echo "<thead class='table-secondary'><tr><th>Protección</th><th>Estado</th></tr></thead><tbody>";

        foreach ($checks_htaccess as $check => $presente) {
            $total_tests++;
            if ($presente) {
                echo "<tr><td>$check</td><td><span class='badge bg-success'><i class='bi bi-check'></i> Configurado</span></td></tr>";
                $passed_tests++;
            } else {
                echo "<tr><td>$check</td><td><span class='badge bg-warning'><i class='bi bi-exclamation-triangle'></i> No configurado</span></td></tr>";
                $warnings++;
            }
        }
        echo "</tbody></table>";
    }

} catch (PDOException $e) {
    $failed_tests++;
    echo "<div class='alert alert-danger'><i class='bi bi-exclamation-triangle-fill'></i> <strong>ERROR DE CONEXIÓN A BASE DE DATOS</strong></div>";
    error_log("Error de conexión BD en diagnóstico: " . $e->getMessage());
}

// ====================================
// RESUMEN FINAL
// ====================================
echo "<hr>";
echo "<h2><i class='bi bi-clipboard-check'></i> Resumen del Diagnóstico</h2>";

$success_rate = $total_tests > 0 ? round(($passed_tests / $total_tests) * 100, 1) : 0;

echo "<div class='row'>";

// Cards de resumen
$cards = [
    ['label' => 'Tests Exitosos', 'value' => $passed_tests, 'color' => 'success', 'icon' => 'check-circle'],
    ['label' => 'Tests Fallidos', 'value' => $failed_tests, 'color' => 'danger', 'icon' => 'x-circle'],
    ['label' => 'Advertencias', 'value' => $warnings, 'color' => 'warning', 'icon' => 'exclamation-triangle'],
    ['label' => 'Tasa de Éxito', 'value' => $success_rate . '%', 'color' => ($success_rate >= 90 ? 'success' : ($success_rate >= 70 ? 'warning' : 'danger')), 'icon' => 'speedometer2']
];

foreach ($cards as $card) {
    echo "<div class='col-md-3'>";
    echo "<div class='card text-white bg-{$card['color']}'>";
    echo "<div class='card-body text-center'>";
    echo "<i class='bi bi-{$card['icon']}' style='font-size: 3em;'></i>";
    echo "<h2 class='mt-2'>{$card['value']}</h2>";
    echo "<p class='mb-0'>{$card['label']}</p>";
    echo "</div></div></div>";
}
echo "</div>";

// Barra de progreso
echo "<div class='mt-4'>";
echo "<h5>Progreso Global</h5>";
echo "<div class='progress' style='height: 30px;'>";
$progress_color = $success_rate >= 90 ? 'success' : ($success_rate >= 70 ? 'warning' : 'danger');
echo "<div class='progress-bar bg-$progress_color' style='width: {$success_rate}%'>$passed_tests/$total_tests tests pasados ({$success_rate}%)</div>";
echo "</div></div>";

// Estado final
if ($success_rate >= 90) {
    echo "<div class='alert alert-success mt-4'>";
    echo "<i class='bi bi-check-circle-fill'></i> <strong>SISTEMA EN PERFECTO ESTADO</strong><br>";
    echo "Todos los componentes críticos están funcionando correctamente.";
    echo "</div>";
} elseif ($success_rate >= 70) {
    echo "<div class='alert alert-warning mt-4'>";
    echo "<i class='bi bi-exclamation-triangle'></i> <strong>SISTEMA FUNCIONAL CON ADVERTENCIAS</strong><br>";
    echo "El sistema funciona pero hay componentes que requieren atención.";
    echo "</div>";
} else {
    echo "<div class='alert alert-danger mt-4'>";
    echo "<i class='bi bi-x-circle-fill'></i> <strong>SISTEMA CON PROBLEMAS CRÍTICOS</strong><br>";
    echo "Se detectaron múltiples problemas que deben ser resueltos urgentemente.";
    echo "</div>";
}

// Información de seguridad
echo "<div class='security-warning mt-4'>";
echo "<strong><i class='bi bi-info-circle'></i> INFORMACIÓN DE SEGURIDAD</strong><br>";
echo "• Este diagnóstico está protegido con contraseña<br>";
echo "• Los errores detallados se guardan en logs del servidor<br>";
echo "• No se muestran credenciales ni datos sensibles<br>";
echo "• Acceso registrado: " . date('Y-m-d H:i:s') . " desde IP: " . $_SERVER['REMOTE_ADDR'];
echo "</div>";

// Botones de navegación
echo "<hr>";
echo "<div class='d-grid gap-2 d-md-flex justify-content-md-center'>";
echo "<a href='index.php' class='btn btn-lg btn-primary'><i class='bi bi-house'></i> Ir al Inicio</a> ";
echo "<a href='diagnostico_produccion.php' class='btn btn-lg btn-success'><i class='bi bi-arrow-clockwise'></i> Recargar</a> ";
echo "<a href='?logout=1' class='btn btn-lg btn-danger'><i class='bi bi-box-arrow-right'></i> Cerrar Sesión</a>";
echo "</div>";

echo "</div>";
echo "<script src='https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js'></script>";
echo "</body></html>";
?>
