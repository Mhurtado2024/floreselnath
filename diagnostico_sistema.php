<?php
// ====================================
// SCRIPT DE DIAGNÓSTICO Y PRUEBAS
// Flores Elnath - Sistema Completo
// ====================================
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<!DOCTYPE html>
<html lang='es'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Diagnóstico Sistema - Flores Elnath</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            max-width: 1200px;
            margin: 20px auto;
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
        h2 {
            color: #6a1b9a;
            margin-top: 30px;
            padding: 10px;
            background: #f3e5f5;
            border-left: 4px solid #6a1b9a;
        }
        .success {
            color: #2e7d32;
            font-weight: bold;
        }
        .error {
            color: #c62828;
            font-weight: bold;
        }
        .warning {
            color: #f57c00;
            font-weight: bold;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        table th {
            background: #4a148c;
            color: white;
            padding: 12px;
            text-align: left;
        }
        table td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
        }
        table tr:hover {
            background: #f5f5f5;
        }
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
        hr {
            border: none;
            border-top: 2px solid #e0e0e0;
            margin: 30px 0;
        }
        code {
            background: #f5f5f5;
            padding: 2px 6px;
            border-radius: 3px;
            font-family: 'Courier New', monospace;
        }
    </style>
</head>
<body>
<div class='container'>";

echo "<h1>🔍 Diagnóstico Sistema - Flores Elnath</h1>";
echo "<p><strong>Fecha:</strong> " . date('d/m/Y H:i:s') . "</p>";
echo "<hr>";

// ====================================
// 1. VERIFICAR EXTENSIONES PHP
// ====================================
echo "<h2>1. Verificar Extensiones PHP</h2>";

$extensiones_requeridas = ['pdo', 'pdo_mysql', 'mysqli', 'session'];
$extensiones_ok = true;

echo "<table>";
echo "<tr><th>Extensión</th><th>Estado</th><th>Versión</th></tr>";

foreach ($extensiones_requeridas as $ext) {
    if (extension_loaded($ext)) {
        $version = phpversion($ext) ?: 'N/A';
        echo "<tr><td>$ext</td><td class='success'>✅ Cargada</td><td>$version</td></tr>";
    } else {
        echo "<tr><td>$ext</td><td class='error'>❌ NO cargada</td><td>-</td></tr>";
        $extensiones_ok = false;
    }
}

echo "</table>";

if (!$extensiones_ok) {
    echo "<div class='error-box'>";
    echo "<strong>❌ ERROR CRÍTICO:</strong> Faltan extensiones PHP requeridas.<br>";
    echo "Debes habilitar las extensiones faltantes en el archivo <code>.user.ini</code> o en el panel de control del hosting.";
    echo "</div>";
    echo "</div></body></html>";
    exit;
}

echo "<div class='success-box'>✅ Todas las extensiones PHP están disponibles</div>";

// ====================================
// 2. VERIFICAR CONFIGURACIÓN DE SESIONES
// ====================================
echo "<hr>";
echo "<h2>2. Configuración de Sesiones</h2>";

// Usar configuración centralizada de sesiones
require_once 'config/session.php';

$session_info = [
    'Session ID' => session_id(),
    'Session Name' => session_name(),
    'Save Path' => session_save_path(),
    'Save Handler' => ini_get('session.save_handler'),
    'GC Probability' => ini_get('session.gc_probability'),
    'GC Divisor' => ini_get('session.gc_divisor'),
    'GC Maxlifetime' => ini_get('session.gc_maxlifetime') . ' segundos',
    'Cookie Lifetime' => ini_get('session.cookie_lifetime') . ' segundos',
    'Use Cookies' => ini_get('session.use_cookies') ? 'Sí' : 'No'
];

echo "<table>";
echo "<tr><th>Parámetro</th><th>Valor</th></tr>";
foreach ($session_info as $param => $valor) {
    echo "<tr><td><strong>$param</strong></td><td>$valor</td></tr>";
}
echo "</table>";

// Test de sesiones
if (!isset($_SESSION['diagnostico_contador'])) {
    $_SESSION['diagnostico_contador'] = 1;
} else {
    $_SESSION['diagnostico_contador']++;
}

if ($_SESSION['diagnostico_contador'] > 1) {
    echo "<div class='success-box'>✅ Sesiones funcionando correctamente (Contador: {$_SESSION['diagnostico_contador']})</div>";
} else {
    echo "<div class='info-box'>ℹ️ Primera visita. Recarga la página para verificar que las sesiones persisten.</div>";
}

// Verificar permisos del directorio de sesiones
$session_path = session_save_path();
if (is_writable($session_path)) {
    echo "<div class='success-box'>✅ Directorio de sesiones es escribible: <code>$session_path</code></div>";
} else {
    echo "<div class='error-box'>❌ PROBLEMA: Directorio de sesiones NO es escribible: <code>$session_path</code></div>";
}

// ====================================
// 3. VERIFICAR CONEXIÓN A BASE DE DATOS
// ====================================
echo "<hr>";
echo "<h2>3. Conexión a Base de Datos</h2>";

require_once 'config/database.php';

try {
    $pdo = getDBConnection();
    echo "<div class='success-box'>✅ Conexión exitosa a MySQL</div>";

    echo "<table>";
    echo "<tr><th>Parámetro</th><th>Valor</th></tr>";
    echo "<tr><td><strong>Host</strong></td><td>" . DB_HOST . "</td></tr>";
    echo "<tr><td><strong>Base de Datos</strong></td><td>" . DB_NAME . "</td></tr>";
    echo "<tr><td><strong>Usuario</strong></td><td>" . DB_USER . "</td></tr>";
    echo "<tr><td><strong>Charset</strong></td><td>" . DB_CHARSET . "</td></tr>";
    echo "</table>";

    // ====================================
    // 4. VERIFICAR TABLAS
    // ====================================
    echo "<hr>";
    echo "<h2>4. Verificar Tablas de la Base de Datos</h2>";

    $tablas = ['productos', 'terapias', 'pedidos', 'detalle_pedidos', 'configuracion'];

    echo "<table>";
    echo "<tr><th>Tabla</th><th>Registros</th><th>Estado</th></tr>";

    foreach ($tablas as $tabla) {
        try {
            $stmt = $pdo->query("SELECT COUNT(*) as total FROM $tabla");
            $row = $stmt->fetch();
            $total = $row['total'];
            echo "<tr><td><strong>$tabla</strong></td><td>$total</td><td class='success'>✅ OK</td></tr>";
        } catch (PDOException $e) {
            echo "<tr><td><strong>$tabla</strong></td><td>-</td><td class='error'>❌ Error: " . htmlspecialchars($e->getMessage()) . "</td></tr>";
        }
    }

    echo "</table>";

    // ====================================
    // 5. MUESTRA DE PRODUCTOS
    // ====================================
    echo "<hr>";
    echo "<h2>5. Muestra de Productos</h2>";

    $stmt = $pdo->query("SELECT id, nombre, precio_1, precio_2, precio_3, imagen, activo FROM productos LIMIT 5");

    echo "<table>";
    echo "<tr><th>ID</th><th>Nombre</th><th>Precio 1</th><th>Precio 2</th><th>Precio 3</th><th>Imagen</th><th>Activo</th></tr>";

    while ($row = $stmt->fetch()) {
        $activo = $row['activo'] ? '<span class="success">✓</span>' : '<span class="error">✗</span>';
        $imagen_existe = file_exists($row['imagen']) ? '✅' : '❌';

        echo "<tr>";
        echo "<td>{$row['id']}</td>";
        echo "<td>" . htmlspecialchars($row['nombre']) . "</td>";
        echo "<td>\$" . number_format($row['precio_1'], 0, ',', '.') . "</td>";
        echo "<td>\$" . number_format($row['precio_2'], 0, ',', '.') . "</td>";
        echo "<td>\$" . number_format($row['precio_3'], 0, ',', '.') . "</td>";
        echo "<td>{$imagen_existe} " . htmlspecialchars($row['imagen']) . "</td>";
        echo "<td>$activo</td>";
        echo "</tr>";
    }

    echo "</table>";

    // ====================================
    // 6. MUESTRA DE TERAPIAS
    // ====================================
    echo "<hr>";
    echo "<h2>6. Muestra de Terapias</h2>";

    $stmt = $pdo->query("SELECT id, nombre, precio, duracion, imagen, activo FROM terapias LIMIT 5");

    echo "<table>";
    echo "<tr><th>ID</th><th>Nombre</th><th>Precio</th><th>Duración</th><th>Imagen</th><th>Activo</th></tr>";

    while ($row = $stmt->fetch()) {
        $activo = $row['activo'] ? '<span class="success">✓</span>' : '<span class="error">✗</span>';
        $imagen_existe = file_exists($row['imagen']) ? '✅' : '❌';

        echo "<tr>";
        echo "<td>{$row['id']}</td>";
        echo "<td>" . htmlspecialchars($row['nombre']) . "</td>";
        echo "<td>\$" . number_format($row['precio'], 0, ',', '.') . "</td>";
        echo "<td>" . htmlspecialchars($row['duracion']) . "</td>";
        echo "<td>{$imagen_existe} " . htmlspecialchars($row['imagen']) . "</td>";
        echo "<td>$activo</td>";
        echo "</tr>";
    }

    echo "</table>";

    // ====================================
    // 7. VERIFICAR IMÁGENES
    // ====================================
    echo "<hr>";
    echo "<h2>7. Verificar Imágenes de Productos</h2>";

    $stmt = $pdo->query("SELECT nombre, imagen FROM productos");
    $imagenes_faltantes = [];
    $imagenes_ok = 0;

    while ($row = $stmt->fetch()) {
        if (!file_exists($row['imagen'])) {
            $imagenes_faltantes[] = $row;
        } else {
            $imagenes_ok++;
        }
    }

    if (count($imagenes_faltantes) > 0) {
        echo "<div class='error-box'>";
        echo "<strong>⚠️ ADVERTENCIA:</strong> Se encontraron " . count($imagenes_faltantes) . " productos con imágenes faltantes:<br><br>";
        echo "<ul>";
        foreach ($imagenes_faltantes as $item) {
            echo "<li><strong>" . htmlspecialchars($item['nombre']) . "</strong>: <code>" . htmlspecialchars($item['imagen']) . "</code></li>";
        }
        echo "</ul>";
        echo "</div>";
    } else {
        echo "<div class='success-box'>✅ Todas las imágenes de productos existen ($imagenes_ok archivos)</div>";
    }

    // ====================================
    // 8. TEST API PRODUCTOS
    // ====================================
    echo "<hr>";
    echo "<h2>8. Test de API - Productos</h2>";

    try {
        $stmt = $pdo->query("SELECT * FROM productos WHERE activo = 1");
        $productos = $stmt->fetchAll();

        echo "<div class='info-box'>";
        echo "<strong>Resultado:</strong> " . count($productos) . " productos activos encontrados<br>";
        echo "La API <code>api/productos.php</code> debería devolver estos productos.";
        echo "</div>";

        if (count($productos) == 0) {
            echo "<div class='error-box'>❌ No hay productos activos. Verifica la tabla productos.</div>";
        }
    } catch (PDOException $e) {
        echo "<div class='error-box'>❌ Error al consultar productos: " . htmlspecialchars($e->getMessage()) . "</div>";
    }

    // ====================================
    // 9. VERIFICAR CARRITO EN SESIÓN
    // ====================================
    echo "<hr>";
    echo "<h2>9. Estado del Carrito en Sesión</h2>";

    if (isset($_SESSION['carrito'])) {
        $total_items = count($_SESSION['carrito']);

        if ($total_items > 0) {
            echo "<div class='info-box'>";
            echo "<strong>Carrito actual:</strong> $total_items item(s)<br><br>";

            echo "<table>";
            echo "<tr><th>Producto</th><th>Opción</th><th>Cantidad</th><th>Precio</th></tr>";

            foreach ($_SESSION['carrito'] as $clave => $item) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($item['nombre']) . "</td>";
                echo "<td>Opción " . $item['opcion'] . " ({$item['cantidad_unidades']} unidades)</td>";
                echo "<td>{$item['cantidad_items']}</td>";
                echo "<td>\$" . number_format($item['precio_unitario'], 0, ',', '.') . "</td>";
                echo "</tr>";
            }

            echo "</table>";
            echo "</div>";
        } else {
            echo "<div class='info-box'>ℹ️ Carrito vacío (inicializado correctamente)</div>";
        }
    } else {
        echo "<div class='warning'>⚠️ Carrito no inicializado en sesión</div>";
    }

    // ====================================
    // 10. CONFIGURACIÓN DEL SISTEMA
    // ====================================
    echo "<hr>";
    echo "<h2>10. Configuración del Sistema</h2>";

    try {
        $stmt = $pdo->query("SELECT * FROM configuracion");

        echo "<table>";
        echo "<tr><th>Parámetro</th><th>Valor</th></tr>";

        while ($row = $stmt->fetch()) {
            echo "<tr><td><strong>" . htmlspecialchars($row['clave']) . "</strong></td><td>" . htmlspecialchars($row['valor']) . "</td></tr>";
        }

        echo "</table>";
    } catch (PDOException $e) {
        echo "<div class='error-box'>❌ Error al leer configuración: " . htmlspecialchars($e->getMessage()) . "</div>";
    }

    // ====================================
    // RESUMEN FINAL
    // ====================================
    echo "<hr>";
    echo "<h2>✅ Diagnóstico Completado</h2>";

    echo "<div class='success-box'>";
    echo "<strong>Resumen:</strong><br>";
    echo "✅ Extensiones PHP: OK<br>";
    echo "✅ Sesiones: " . ($_SESSION['diagnostico_contador'] > 1 ? "Funcionando" : "Verificar recargando página") . "<br>";
    echo "✅ Base de datos: Conectada<br>";
    echo "✅ Productos activos: " . count($productos) . "<br>";
    echo "</div>";

} catch (PDOException $e) {
    echo "<div class='error-box'>";
    echo "<strong>❌ ERROR DE CONEXIÓN A BASE DE DATOS:</strong><br>";
    echo htmlspecialchars($e->getMessage());
    echo "</div>";
} catch (Exception $e) {
    echo "<div class='error-box'>";
    echo "<strong>❌ ERROR:</strong><br>";
    echo htmlspecialchars($e->getMessage());
    echo "</div>";
}

echo "<hr>";
echo "<p style='text-align: center;'>";
echo "<a href='index.php' style='padding: 10px 20px; background: #4a148c; color: white; text-decoration: none; border-radius: 5px; margin: 5px;'>🏠 Ir al Inicio</a> ";
echo "<a href='tienda.php' style='padding: 10px 20px; background: #6a1b9a; color: white; text-decoration: none; border-radius: 5px; margin: 5px;'>🛒 Ir a Tienda</a> ";
echo "<a href='diagnostico_sistema.php' style='padding: 10px 20px; background: #2196F3; color: white; text-decoration: none; border-radius: 5px; margin: 5px;'>🔄 Recargar Diagnóstico</a>";
echo "</p>";

echo "</div>";
echo "</body>";
echo "</html>";
?>
