<?php
// ====================================
// SCRIPT DE DIAGNÓSTICO Y PRUEBAS
// Terapias Elnath - Sistema Completo
// Versión 2.0 - Con verificación de Procedimientos Almacenados
// ====================================
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<!DOCTYPE html>
<html lang='es'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Diagnóstico Sistema - Terapias Elnath</title>
    <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css' rel='stylesheet'>
    <link rel='stylesheet' href='https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css'>
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 20px;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            padding: 40px;
            max-width: 1400px;
        }
        h1 {
            color: #4a148c;
            font-weight: bold;
            border-bottom: 4px solid #667eea;
            padding-bottom: 15px;
            margin-bottom: 30px;
        }
        h2 {
            color: #6a1b9a;
            margin-top: 40px;
            padding: 15px;
            background: linear-gradient(135deg, #f3e5f5 0%, #e1bee7 100%);
            border-left: 5px solid #6a1b9a;
            border-radius: 5px;
        }
        .badge-custom {
            padding: 8px 15px;
            border-radius: 20px;
            font-size: 0.9em;
        }
        .table-hover tbody tr:hover {
            background-color: #f8f9fa;
        }
        .card {
            border: none;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        .card-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            font-weight: bold;
        }
        .metric-card {
            text-align: center;
            padding: 20px;
            border-radius: 10px;
            margin: 10px;
        }
        .metric-value {
            font-size: 2.5em;
            font-weight: bold;
            margin: 10px 0;
        }
        .metric-label {
            color: #666;
            font-size: 0.9em;
        }
        code {
            background: #f5f5f5;
            padding: 3px 8px;
            border-radius: 4px;
            color: #d32f2f;
            font-size: 0.9em;
        }
        .progress {
            height: 25px;
        }
        .nav-pills .nav-link {
            color: #6a1b9a;
        }
        .nav-pills .nav-link.active {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .test-result {
            padding: 10px;
            border-radius: 5px;
            margin: 5px 0;
        }
        .collapse-btn {
            cursor: pointer;
            user-select: none;
        }
    </style>
</head>
<body>
<div class='container'>";

echo "<h1><i class='bi bi-tools'></i> Diagnóstico Sistema - Terapias Elnath</h1>";
echo "<div class='row mb-4'>";
echo "<div class='col-md-6'><strong><i class='bi bi-calendar'></i> Fecha:</strong> " . date('d/m/Y H:i:s') . "</div>";
echo "<div class='col-md-6 text-end'><strong><i class='bi bi-server'></i> Servidor:</strong> " . $_SERVER['SERVER_SOFTWARE'] . "</div>";
echo "</div>";

// Inicializar contadores
$total_tests = 0;
$passed_tests = 0;
$failed_tests = 0;
$warnings = 0;

// ====================================
// 1. INFORMACIÓN DEL SISTEMA
// ====================================
echo "<h2><i class='bi bi-info-circle'></i> 1. Información del Sistema</h2>";
echo "<div class='row'>";

$metrics = [
    ['label' => 'PHP Version', 'value' => phpversion(), 'icon' => 'bi-code-slash', 'color' => 'primary'],
    ['label' => 'Sistema Operativo', 'value' => PHP_OS, 'icon' => 'bi-hdd', 'color' => 'info'],
    ['label' => 'Memoria Límite', 'value' => ini_get('memory_limit'), 'icon' => 'bi-memory', 'color' => 'warning'],
    ['label' => 'Max Execution', 'value' => ini_get('max_execution_time') . 's', 'icon' => 'bi-clock', 'color' => 'danger']
];

foreach ($metrics as $metric) {
    echo "<div class='col-md-3'>";
    echo "<div class='metric-card bg-{$metric['color']} bg-opacity-10'>";
    echo "<i class='bi {$metric['icon']} text-{$metric['color']}' style='font-size: 2em;'></i>";
    echo "<div class='metric-value text-{$metric['color']}'>{$metric['value']}</div>";
    echo "<div class='metric-label'>{$metric['label']}</div>";
    echo "</div>";
    echo "</div>";
}

echo "</div>";

// ====================================
// 2. VERIFICAR EXTENSIONES PHP
// ====================================
echo "<h2><i class='bi bi-puzzle'></i> 2. Extensiones PHP</h2>";

$extensiones_requeridas = ['pdo', 'pdo_mysql', 'mysqli', 'session', 'json', 'mbstring', 'curl', 'gd'];
$extensiones_ok = true;

echo "<div class='table-responsive'>";
echo "<table class='table table-hover'>";
echo "<thead class='table-dark'><tr><th>Extensión</th><th>Estado</th><th>Versión</th><th>Descripción</th></tr></thead>";
echo "<tbody>";

$descripciones = [
    'pdo' => 'Abstracción de acceso a base de datos',
    'pdo_mysql' => 'Driver MySQL para PDO',
    'mysqli' => 'Interfaz mejorada MySQL',
    'session' => 'Manejo de sesiones',
    'json' => 'Codificación/decodificación JSON',
    'mbstring' => 'Manejo de strings multibyte',
    'curl' => 'Cliente URL para APIs',
    'gd' => 'Procesamiento de imágenes'
];

foreach ($extensiones_requeridas as $ext) {
    $total_tests++;
    if (extension_loaded($ext)) {
        $version = phpversion($ext) ?: 'N/A';
        echo "<tr><td><code>$ext</code></td>";
        echo "<td><span class='badge bg-success badge-custom'><i class='bi bi-check-circle'></i> Cargada</span></td>";
        echo "<td>$version</td>";
        echo "<td class='text-muted'>{$descripciones[$ext]}</td></tr>";
        $passed_tests++;
    } else {
        echo "<tr class='table-danger'><td><code>$ext</code></td>";
        echo "<td><span class='badge bg-danger badge-custom'><i class='bi bi-x-circle'></i> NO Cargada</span></td>";
        echo "<td>-</td>";
        echo "<td>{$descripciones[$ext]}</td></tr>";
        $extensiones_ok = false;
        $failed_tests++;
    }
}

echo "</tbody></table>";
echo "</div>";

if (!$extensiones_ok) {
    echo "<div class='alert alert-danger'>";
    echo "<i class='bi bi-exclamation-triangle'></i> <strong>ERROR CRÍTICO:</strong> Faltan extensiones PHP requeridas. ";
    echo "Debes habilitarlas en <code>php.ini</code>";
    echo "</div>";
}

// ====================================
// 3. VERIFICAR CONEXIÓN A BASE DE DATOS
// ====================================
echo "<h2><i class='bi bi-database'></i> 3. Conexión a Base de Datos</h2>";

// Cargar config de database (que ahora incluye variables de entorno)
require_once 'config/database.php';

// ====================================
// 3.5. VERIFICAR VARIABLES DE ENTORNO
// ====================================
echo "<h2><i class='bi bi-key'></i> 3.5. Variables de Entorno</h2>";

if (file_exists('.env')) {
    echo "<div class='alert alert-success'><i class='bi bi-check-circle'></i> Archivo <code>.env</code> encontrado</div>";

    $vars_requeridas = ['DB_HOST', 'DB_USER', 'DB_PASS', 'DB_NAME', 'DB_CHARSET'];
    echo "<div class='table-responsive'>";
    echo "<table class='table table-hover'>";
    echo "<thead class='table-dark'><tr><th>Variable</th><th>Estado</th><th>Valor</th></tr></thead>";
    echo "<tbody>";

    foreach ($vars_requeridas as $var) {
        $total_tests++;
        $valor = constant($var);
        if ($valor) {
            $valor_mostrar = ($var === 'DB_PASS') ? '***configurado***' : $valor;
            echo "<tr><td><code>$var</code></td>";
            echo "<td><span class='badge bg-success'><i class='bi bi-check'></i> OK</span></td>";
            echo "<td>$valor_mostrar</td></tr>";
            $passed_tests++;
        } else {
            echo "<tr class='table-danger'><td><code>$var</code></td>";
            echo "<td><span class='badge bg-danger'><i class='bi bi-x'></i> NO</span></td>";
            echo "<td>-</td></tr>";
            $failed_tests++;
        }
    }
    echo "</tbody></table></div>";
} else {
    echo "<div class='alert alert-warning'><i class='bi bi-exclamation-triangle'></i> Archivo <code>.env</code> NO encontrado (usando valores por defecto)</div>";
    $warnings++;
}

try {
    $pdo = getDBConnection();
    $total_tests++;
    $passed_tests++;

    echo "<div class='alert alert-success'>";
    echo "<i class='bi bi-check-circle-fill'></i> <strong>Conexión exitosa a MySQL</strong>";
    echo "</div>";

    echo "<div class='row'>";
    $db_info = [
        ['label' => 'Host', 'value' => DB_HOST],
        ['label' => 'Base de Datos', 'value' => DB_NAME],
        ['label' => 'Usuario', 'value' => DB_USER],
        ['label' => 'Charset', 'value' => DB_CHARSET]
    ];

    foreach ($db_info as $info) {
        echo "<div class='col-md-3'>";
        echo "<div class='card'>";
        echo "<div class='card-body text-center'>";
        echo "<div class='text-muted small'>{$info['label']}</div>";
        echo "<div class='fw-bold'>{$info['value']}</div>";
        echo "</div></div></div>";
    }
    echo "</div>";

    // Versión de MySQL
    $version = $pdo->query('SELECT VERSION()')->fetchColumn();
    echo "<div class='mt-3'><strong>Versión MySQL:</strong> <span class='badge bg-info'>$version</span></div>";

    // ====================================
    // 4. VERIFICAR TABLAS
    // ====================================
    echo "<h2><i class='bi bi-table'></i> 4. Tablas de la Base de Datos</h2>";

    $tablas = ['productos', 'terapias', 'pedidos', 'detalle_pedidos', 'configuracion', 'regiones', 'comunas'];

    echo "<div class='table-responsive'>";
    echo "<table class='table table-hover'>";
    echo "<thead class='table-dark'><tr><th>Tabla</th><th>Registros</th><th>Tamaño</th><th>Estado</th></tr></thead>";
    echo "<tbody>";

    foreach ($tablas as $tabla) {
        $total_tests++;
        try {
            $stmt = $pdo->query("SELECT COUNT(*) as total FROM $tabla");
            $row = $stmt->fetch();
            $total = $row['total'];

            // Obtener tamaño de la tabla
            $size_query = $pdo->query("
                SELECT ROUND((DATA_LENGTH + INDEX_LENGTH) / 1024, 2) AS size_kb
                FROM information_schema.TABLES
                WHERE TABLE_SCHEMA = '" . DB_NAME . "' AND TABLE_NAME = '$tabla'
            ");
            $size = $size_query->fetchColumn();

            echo "<tr><td><i class='bi bi-table'></i> <strong>$tabla</strong></td>";
            echo "<td><span class='badge bg-primary'>$total registros</span></td>";
            echo "<td>{$size} KB</td>";
            echo "<td><span class='badge bg-success'><i class='bi bi-check'></i> OK</span></td></tr>";
            $passed_tests++;
        } catch (PDOException $e) {
            echo "<tr class='table-danger'><td><strong>$tabla</strong></td><td>-</td><td>-</td>";
            echo "<td><span class='badge bg-danger'><i class='bi bi-x'></i> Error</span></td></tr>";
            $failed_tests++;
        }
    }

    echo "</tbody></table>";
    echo "</div>";

    // ====================================
    // 5. VERIFICAR PROCEDIMIENTOS ALMACENADOS
    // ====================================
    echo "<h2><i class='bi bi-gear-fill'></i> 5. Procedimientos Almacenados</h2>";

    $procedimientos_esperados = [
        'sp_obtener_productos',
        'sp_obtener_producto_por_id',
        'sp_obtener_regiones',
        'sp_obtener_comunas_por_region',
        'sp_crear_pedido',
        'sp_agregar_item_pedido',
        'sp_obtener_pedido_por_numero',
        'sp_obtener_items_pedido',
        'sp_actualizar_estado_pedido',
        'sp_actualizar_estado_pago',
        'sp_admin_obtener_pedidos',
        'sp_admin_obtener_detalle_pedido',
        'sp_admin_dashboard_estadisticas',
        'sp_admin_metodos_pago',
        'sp_admin_productos_vendidos',
        'sp_admin_pedidos_recientes',
        'sp_reporte_resumen_ventas',
        'sp_reporte_ventas_diarias',
        'sp_reporte_metodos_pago',
        'sp_reporte_top_productos',
        'sp_reporte_detalle_ventas',
        'sp_obtener_clientes',
        'sp_estadisticas_clientes',
        'sp_obtener_configuracion',
        'sp_obtener_config_valor'
    ];

    echo "<div class='alert alert-info'>";
    echo "<i class='bi bi-info-circle'></i> <strong>Verificando " . count($procedimientos_esperados) . " procedimientos almacenados...</strong>";
    echo "</div>";

    $stmt = $pdo->query("SHOW PROCEDURE STATUS WHERE Db = '" . DB_NAME . "'");
    $procedimientos_existentes = $stmt->fetchAll(PDO::FETCH_COLUMN, 1);

    echo "<div class='row'>";
    echo "<div class='col-md-6'>";
    echo "<div class='card'><div class='card-header'><i class='bi bi-check-circle'></i> Procedimientos Encontrados</div>";
    echo "<div class='card-body'><div class='list-group list-group-flush' style='max-height: 400px; overflow-y: auto;'>";

    $sp_ok = 0;
    $sp_missing = 0;

    foreach ($procedimientos_esperados as $sp) {
        $total_tests++;
        if (in_array($sp, $procedimientos_existentes)) {
            echo "<div class='list-group-item'><i class='bi bi-check-circle text-success'></i> <code>$sp</code></div>";
            $passed_tests++;
            $sp_ok++;
        } else {
            echo "<div class='list-group-item list-group-item-danger'><i class='bi bi-x-circle'></i> <code>$sp</code> <span class='badge bg-danger'>FALTA</span></div>";
            $failed_tests++;
            $sp_missing++;
        }
    }

    echo "</div></div></div>";
    echo "</div>";

    // Procedimientos extra (no esperados)
    echo "<div class='col-md-6'>";
    echo "<div class='card'><div class='card-header'><i class='bi bi-list'></i> Otros Procedimientos</div>";
    echo "<div class='card-body'><div class='list-group list-group-flush' style='max-height: 400px; overflow-y: auto;'>";

    $extras = array_diff($procedimientos_existentes, $procedimientos_esperados);
    if (count($extras) > 0) {
        foreach ($extras as $sp) {
            echo "<div class='list-group-item'><i class='bi bi-info-circle text-info'></i> <code>$sp</code></div>";
        }
    } else {
        echo "<div class='list-group-item text-muted'><i class='bi bi-info-circle'></i> No hay procedimientos adicionales</div>";
    }

    echo "</div></div></div>";
    echo "</div>";
    echo "</div>";

    // Resumen de SPs
    echo "<div class='alert alert-" . ($sp_missing > 0 ? 'warning' : 'success') . " mt-3'>";
    echo "<strong>Resumen:</strong> $sp_ok/" . count($procedimientos_esperados) . " procedimientos almacenados encontrados";
    if ($sp_missing > 0) {
        echo " - <strong>$sp_missing faltantes</strong> ⚠️";
        echo "<br><small>Ejecuta el archivo <code>procedimientos_almacenados.sql</code> para crearlos</small>";
    }
    echo "</div>";

    // ====================================
    // 6. VERIFICAR VISTAS
    // ====================================
    echo "<h2><i class='bi bi-eye'></i> 6. Vistas de Base de Datos</h2>";

    $vistas_esperadas = ['vista_pedidos_completos', 'vista_estadisticas_dashboard'];

    $stmt = $pdo->query("SHOW FULL TABLES WHERE TABLE_TYPE LIKE 'VIEW'");
    $vistas_existentes = $stmt->fetchAll(PDO::FETCH_COLUMN);

    echo "<div class='table-responsive'>";
    echo "<table class='table table-hover'>";
    echo "<thead class='table-dark'><tr><th>Vista</th><th>Estado</th><th>Descripción</th></tr></thead>";
    echo "<tbody>";

    $descripciones_vistas = [
        'vista_pedidos_completos' => 'Pedidos con región, comuna e items',
        'vista_estadisticas_dashboard' => 'Estadísticas precalculadas para dashboard'
    ];

    foreach ($vistas_esperadas as $vista) {
        $total_tests++;
        if (in_array($vista, $vistas_existentes)) {
            echo "<tr><td><code>$vista</code></td>";
            echo "<td><span class='badge bg-success'><i class='bi bi-check'></i> Existe</span></td>";
            echo "<td class='text-muted'>{$descripciones_vistas[$vista]}</td></tr>";
            $passed_tests++;
        } else {
            echo "<tr class='table-warning'><td><code>$vista</code></td>";
            echo "<td><span class='badge bg-warning'><i class='bi bi-x'></i> No Existe</span></td>";
            echo "<td>{$descripciones_vistas[$vista]}</td></tr>";
            $warnings++;
        }
    }

    echo "</tbody></table>";
    echo "</div>";

    // ====================================
    // 7. VERIFICAR TRIGGERS
    // ====================================
    echo "<h2><i class='bi bi-lightning'></i> 7. Triggers Automáticos</h2>";

    $triggers_esperados = ['tr_actualizar_stock_pedido', 'tr_pedido_fecha_actualizacion'];

    $stmt = $pdo->query("SHOW TRIGGERS");
    $triggers_existentes = $stmt->fetchAll(PDO::FETCH_COLUMN);

    echo "<div class='table-responsive'>";
    echo "<table class='table table-hover'>";
    echo "<thead class='table-dark'><tr><th>Trigger</th><th>Estado</th><th>Función</th></tr></thead>";
    echo "<tbody>";

    $descripciones_triggers = [
        'tr_actualizar_stock_pedido' => 'Actualiza stock automáticamente al crear pedido',
        'tr_pedido_fecha_actualizacion' => 'Actualiza timestamp de modificación'
    ];

    foreach ($triggers_esperados as $trigger) {
        $total_tests++;
        if (in_array($trigger, $triggers_existentes)) {
            echo "<tr><td><code>$trigger</code></td>";
            echo "<td><span class='badge bg-success'><i class='bi bi-check'></i> Activo</span></td>";
            echo "<td class='text-muted'>{$descripciones_triggers[$trigger]}</td></tr>";
            $passed_tests++;
        } else {
            echo "<tr class='table-warning'><td><code>$trigger</code></td>";
            echo "<td><span class='badge bg-warning'><i class='bi bi-x'></i> No Existe</span></td>";
            echo "<td>{$descripciones_triggers[$trigger]}</td></tr>";
            $warnings++;
        }
    }

    echo "</tbody></table>";
    echo "</div>";

    // ====================================
    // 8. TEST DE STORED PROCEDURES
    // ====================================
    echo "<h2><i class='bi bi-play-circle'></i> 8. Test de Procedimientos Almacenados</h2>";

    require_once 'config/stored_procedures.php';

    echo "<div class='accordion' id='spTests'>";

    // Test 1: Obtener productos
    $total_tests++;
    echo "<div class='accordion-item'>";
    echo "<h2 class='accordion-header'>";
    echo "<button class='accordion-button collapsed' type='button' data-bs-toggle='collapse' data-bs-target='#test1'>";
    echo "<i class='bi bi-1-circle me-2'></i> Test: sp_obtener_productos()";
    echo "</button></h2>";
    echo "<div id='test1' class='accordion-collapse collapse' data-bs-parent='#spTests'>";
    echo "<div class='accordion-body'>";
    try {
        $sp = new StoredProcedures();
        $productos = $sp->obtenerProductos();
        echo "<div class='alert alert-success'><i class='bi bi-check'></i> <strong>ÉXITO:</strong> " . count($productos) . " productos obtenidos</div>";
        if (count($productos) > 0) {
            echo "<pre class='bg-light p-3 rounded'>" . json_encode(array_slice($productos, 0, 2), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "</pre>";
        }
        $passed_tests++;
    } catch (Exception $e) {
        echo "<div class='alert alert-danger'><i class='bi bi-x'></i> <strong>ERROR:</strong> " . htmlspecialchars($e->getMessage()) . "</div>";
        $failed_tests++;
    }
    echo "</div></div></div>";

    // Test 2: Obtener regiones
    $total_tests++;
    echo "<div class='accordion-item'>";
    echo "<h2 class='accordion-header'>";
    echo "<button class='accordion-button collapsed' type='button' data-bs-toggle='collapse' data-bs-target='#test2'>";
    echo "<i class='bi bi-2-circle me-2'></i> Test: sp_obtener_regiones()";
    echo "</button></h2>";
    echo "<div id='test2' class='accordion-collapse collapse' data-bs-parent='#spTests'>";
    echo "<div class='accordion-body'>";
    try {
        $regiones = $sp->obtenerRegiones();
        echo "<div class='alert alert-success'><i class='bi bi-check'></i> <strong>ÉXITO:</strong> " . count($regiones) . " regiones obtenidas</div>";
        $passed_tests++;
    } catch (Exception $e) {
        echo "<div class='alert alert-danger'><i class='bi bi-x'></i> <strong>ERROR:</strong> " . htmlspecialchars($e->getMessage()) . "</div>";
        $failed_tests++;
    }
    echo "</div></div></div>";

    // Test 3: Dashboard estadísticas
    $total_tests++;
    echo "<div class='accordion-item'>";
    echo "<h2 class='accordion-header'>";
    echo "<button class='accordion-button collapsed' type='button' data-bs-toggle='collapse' data-bs-target='#test3'>";
    echo "<i class='bi bi-3-circle me-2'></i> Test: sp_admin_dashboard_estadisticas()";
    echo "</button></h2>";
    echo "<div id='test3' class='accordion-collapse collapse' data-bs-parent='#spTests'>";
    echo "<div class='accordion-body'>";
    try {
        $stats = $sp->adminDashboardEstadisticas();
        echo "<div class='alert alert-success'><i class='bi bi-check'></i> <strong>ÉXITO:</strong> Estadísticas obtenidas</div>";
        echo "<pre class='bg-light p-3 rounded'>" . json_encode($stats, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "</pre>";
        $passed_tests++;
    } catch (Exception $e) {
        echo "<div class='alert alert-danger'><i class='bi bi-x'></i> <strong>ERROR:</strong> " . htmlspecialchars($e->getMessage()) . "</div>";
        $failed_tests++;
    }
    echo "</div></div></div>";

    echo "</div>";

    // ====================================
    // 9. VERIFICAR ARCHIVOS API
    // ====================================
    echo "<h2><i class='bi bi-file-code'></i> 9. Archivos API Refactorizados</h2>";

    $archivos_api = [
        'api/productos.php' => 'Obtener productos',
        'api/regiones.php' => 'Obtener regiones',
        'api/comunas.php' => 'Obtener comunas',
        'api/configuracion.php' => 'Obtener configuración',
        'api/procesar_pedido.php' => 'Procesar pedido',
        'api/obtener_pedido.php' => 'Obtener pedido',
        'api/admin_pedidos.php' => 'Admin: Listar pedidos',
        'api/admin_dashboard.php' => 'Admin: Dashboard',
        'api/admin_reportes.php' => 'Admin: Reportes',
        'api/admin_clientes.php' => 'Admin: Clientes'
    ];

    echo "<div class='table-responsive'>";
    echo "<table class='table table-hover'>";
    echo "<thead class='table-dark'><tr><th>Archivo</th><th>Descripción</th><th>Existe</th><th>Usa SPs</th></tr></thead>";
    echo "<tbody>";

    foreach ($archivos_api as $archivo => $descripcion) {
        $total_tests++;
        $existe = file_exists($archivo);
        $usa_sps = false;

        if ($existe) {
            $contenido = file_get_contents($archivo);
            $usa_sps = strpos($contenido, 'StoredProcedures') !== false;
        }

        echo "<tr>";
        echo "<td><code>$archivo</code></td>";
        echo "<td>$descripcion</td>";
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
    echo "</div>";

    // ====================================
    // 10. DATOS DE MUESTRA
    // ====================================
    echo "<h2><i class='bi bi-box'></i> 10. Datos de Muestra</h2>";

    echo "<ul class='nav nav-pills mb-3' role='tablist'>";
    echo "<li class='nav-item'><a class='nav-link active' data-bs-toggle='pill' href='#productos-tab'>Productos</a></li>";
    echo "<li class='nav-item'><a class='nav-link' data-bs-toggle='pill' href='#pedidos-tab'>Pedidos</a></li>";
    echo "<li class='nav-item'><a class='nav-link' data-bs-toggle='pill' href='#config-tab'>Configuración</a></li>";
    echo "</ul>";

    echo "<div class='tab-content'>";

    // Tab Productos
    echo "<div class='tab-pane fade show active' id='productos-tab'>";
    $stmt = $pdo->query("SELECT id, nombre, precio_1, precio_2, precio_3, activo FROM productos LIMIT 5");
    echo "<div class='table-responsive'>";
    echo "<table class='table table-sm table-hover'>";
    echo "<thead class='table-dark'><tr><th>ID</th><th>Nombre</th><th>Precio 1</th><th>Precio 2</th><th>Precio 3</th><th>Estado</th></tr></thead>";
    echo "<tbody>";
    while ($row = $stmt->fetch()) {
        $activo = $row['activo'] ? '<span class="badge bg-success">Activo</span>' : '<span class="badge bg-secondary">Inactivo</span>';
        echo "<tr>";
        echo "<td>{$row['id']}</td>";
        echo "<td>" . htmlspecialchars($row['nombre']) . "</td>";
        echo "<td>\$" . number_format($row['precio_1'], 0, ',', '.') . "</td>";
        echo "<td>\$" . number_format($row['precio_2'], 0, ',', '.') . "</td>";
        echo "<td>\$" . number_format($row['precio_3'], 0, ',', '.') . "</td>";
        echo "<td>$activo</td>";
        echo "</tr>";
    }
    echo "</tbody></table></div>";
    echo "</div>";

    // Tab Pedidos
    echo "<div class='tab-pane fade' id='pedidos-tab'>";
    $stmt = $pdo->query("SELECT numero_pedido, nombre_cliente, total, estado, fecha_pedido FROM pedidos ORDER BY fecha_pedido DESC LIMIT 5");
    echo "<div class='table-responsive'>";
    echo "<table class='table table-sm table-hover'>";
    echo "<thead class='table-dark'><tr><th>Número</th><th>Cliente</th><th>Total</th><th>Estado</th><th>Fecha</th></tr></thead>";
    echo "<tbody>";
    while ($row = $stmt->fetch()) {
        $badges = [
            'pendiente' => 'warning',
            'confirmado' => 'info',
            'preparando' => 'primary',
            'enviado' => 'success',
            'entregado' => 'success',
            'cancelado' => 'danger'
        ];
        $badge_color = $badges[$row['estado']] ?? 'secondary';
        echo "<tr>";
        echo "<td><strong>{$row['numero_pedido']}</strong></td>";
        echo "<td>" . htmlspecialchars($row['nombre_cliente']) . "</td>";
        echo "<td>\$" . number_format($row['total'], 0, ',', '.') . "</td>";
        echo "<td><span class='badge bg-{$badge_color}'>{$row['estado']}</span></td>";
        echo "<td>" . date('d/m/Y H:i', strtotime($row['fecha_pedido'])) . "</td>";
        echo "</tr>";
    }
    echo "</tbody></table></div>";
    echo "</div>";

    // Tab Configuración
    echo "<div class='tab-pane fade' id='config-tab'>";
    $stmt = $pdo->query("SELECT clave, valor FROM configuracion");
    echo "<div class='table-responsive'>";
    echo "<table class='table table-sm table-hover'>";
    echo "<thead class='table-dark'><tr><th>Clave</th><th>Valor</th></tr></thead>";
    echo "<tbody>";
    while ($row = $stmt->fetch()) {
        echo "<tr>";
        echo "<td><code>" . htmlspecialchars($row['clave']) . "</code></td>";
        echo "<td>" . htmlspecialchars($row['valor']) . "</td>";
        echo "</tr>";
    }
    echo "</tbody></table></div>";
    echo "</div>";

    echo "</div>";

} catch (PDOException $e) {
    $failed_tests++;
    echo "<div class='alert alert-danger'>";
    echo "<i class='bi bi-exclamation-triangle-fill'></i> <strong>ERROR DE CONEXIÓN A BASE DE DATOS:</strong><br>";
    echo htmlspecialchars($e->getMessage());
    echo "</div>";
}

// ====================================
// RESUMEN FINAL
// ====================================
echo "<hr>";
echo "<h2><i class='bi bi-clipboard-check'></i> Resumen del Diagnóstico</h2>";

$success_rate = $total_tests > 0 ? round(($passed_tests / $total_tests) * 100, 1) : 0;

echo "<div class='row'>";

// Card: Tests Pasados
echo "<div class='col-md-3'>";
echo "<div class='card text-white bg-success'>";
echo "<div class='card-body text-center'>";
echo "<i class='bi bi-check-circle' style='font-size: 3em;'></i>";
echo "<h2 class='mt-2'>$passed_tests</h2>";
echo "<p class='mb-0'>Tests Exitosos</p>";
echo "</div></div></div>";

// Card: Tests Fallidos
echo "<div class='col-md-3'>";
echo "<div class='card text-white bg-danger'>";
echo "<div class='card-body text-center'>";
echo "<i class='bi bi-x-circle' style='font-size: 3em;'></i>";
echo "<h2 class='mt-2'>$failed_tests</h2>";
echo "<p class='mb-0'>Tests Fallidos</p>";
echo "</div></div></div>";

// Card: Advertencias
echo "<div class='col-md-3'>";
echo "<div class='card text-white bg-warning'>";
echo "<div class='card-body text-center'>";
echo "<i class='bi bi-exclamation-triangle' style='font-size: 3em;'></i>";
echo "<h2 class='mt-2'>$warnings</h2>";
echo "<p class='mb-0'>Advertencias</p>";
echo "</div></div></div>";

// Card: Tasa de Éxito
echo "<div class='col-md-3'>";
$card_color = $success_rate >= 90 ? 'success' : ($success_rate >= 70 ? 'warning' : 'danger');
echo "<div class='card text-white bg-$card_color'>";
echo "<div class='card-body text-center'>";
echo "<i class='bi bi-speedometer2' style='font-size: 3em;'></i>";
echo "<h2 class='mt-2'>$success_rate%</h2>";
echo "<p class='mb-0'>Tasa de Éxito</p>";
echo "</div></div></div>";

echo "</div>";

// Barra de progreso
echo "<div class='mt-4'>";
echo "<h5>Progreso Global</h5>";
echo "<div class='progress' style='height: 30px;'>";
echo "<div class='progress-bar bg-success' style='width: {$success_rate}%'>$passed_tests/$total_tests tests pasados</div>";
echo "</div>";
echo "</div>";

// Estado final
if ($success_rate >= 90) {
    echo "<div class='alert alert-success mt-4'>";
    echo "<i class='bi bi-check-circle-fill'></i> <strong>SISTEMA EN PERFECTO ESTADO</strong><br>";
    echo "Todos los componentes principales están funcionando correctamente.";
    echo "</div>";
} elseif ($success_rate >= 70) {
    echo "<div class='alert alert-warning mt-4'>";
    echo "<i class='bi bi-exclamation-triangle'></i> <strong>SISTEMA FUNCIONAL CON ADVERTENCIAS</strong><br>";
    echo "El sistema funciona pero hay algunos componentes que requieren atención.";
    echo "</div>";
} else {
    echo "<div class='alert alert-danger mt-4'>";
    echo "<i class='bi bi-x-circle-fill'></i> <strong>SISTEMA CON PROBLEMAS CRÍTICOS</strong><br>";
    echo "Se detectaron múltiples problemas que deben ser resueltos.";
    echo "</div>";
}

// Botones de navegación
echo "<hr>";
echo "<div class='d-grid gap-2 d-md-flex justify-content-md-center'>";
echo "<a href='index.php' class='btn btn-lg btn-primary'><i class='bi bi-house'></i> Ir al Inicio</a> ";
echo "<a href='tienda.php' class='btn btn-lg btn-secondary'><i class='bi bi-cart'></i> Ir a Tienda</a> ";
echo "<a href='admin/' class='btn btn-lg btn-info text-white'><i class='bi bi-shield-lock'></i> Panel Admin</a> ";
echo "<a href='diagnostico_sistema.php' class='btn btn-lg btn-success'><i class='bi bi-arrow-clockwise'></i> Recargar</a>";
echo "</div>";

echo "</div>";
echo "<script src='https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js'></script>";
echo "</body>";
echo "</html>";
?>
