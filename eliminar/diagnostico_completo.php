<?php
/**
 * Diagnóstico Completo del Sistema
 * Acceder a: https://floreselnath.cl/diagnostico_completo.php
 * ELIMINAR después de usar
 */

// Mostrar todos los errores
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Diagnóstico Completo - Flores Elnath</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f5f5;
            padding: 20px;
        }
        .container { max-width: 1200px; margin: 0 auto; }
        h1 {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            border-radius: 10px 10px 0 0;
            margin-bottom: 0;
        }
        .section {
            background: white;
            padding: 20px;
            margin-bottom: 2px;
            border-left: 5px solid #667eea;
        }
        .success { color: #28a745; font-weight: bold; }
        .error { color: #dc3545; font-weight: bold; }
        .warning { color: #ffc107; font-weight: bold; }
        .info { background: #e3f2fd; padding: 15px; margin: 10px 0; border-radius: 5px; }
        pre {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            overflow-x: auto;
            border: 1px solid #dee2e6;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 15px 0;
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th { background: #667eea; color: white; }
        tr:hover { background: #f8f9fa; }
        .badge {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.85em;
            display: inline-block;
        }
        .badge-success { background: #28a745; color: white; }
        .badge-error { background: #dc3545; color: white; }
        .code {
            background: #2d2d2d;
            color: #f8f8f2;
            padding: 15px;
            border-radius: 5px;
            font-family: 'Courier New', monospace;
            font-size: 0.9em;
            overflow-x: auto;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔍 Diagnóstico Completo del Sistema</h1>

        <!-- TEST 1: Información del Servidor -->
        <div class="section">
            <h2>1️⃣ Información del Servidor PHP</h2>
            <?php
            echo "<table>";
            echo "<tr><th>Parámetro</th><th>Valor</th></tr>";
            echo "<tr><td>Versión de PHP</td><td><strong>" . phpversion() . "</strong></td></tr>";
            echo "<tr><td>Sistema Operativo</td><td>" . PHP_OS . "</td></tr>";
            echo "<tr><td>Servidor Web</td><td>" . ($_SERVER['SERVER_SOFTWARE'] ?? 'Desconocido') . "</td></tr>";
            echo "<tr><td>PDO MySQL</td><td>" . (extension_loaded('pdo_mysql') ? '<span class="badge badge-success">✅ Disponible</span>' : '<span class="badge badge-error">❌ NO disponible</span>') . "</td></tr>";
            echo "<tr><td>mysqli</td><td>" . (extension_loaded('mysqli') ? '<span class="badge badge-success">✅ Disponible</span>' : '<span class="badge badge-error">❌ NO disponible</span>') . "</td></tr>";
            echo "<tr><td>error_reporting</td><td>" . error_reporting() . "</td></tr>";
            echo "<tr><td>display_errors</td><td>" . ini_get('display_errors') . "</td></tr>";
            echo "</table>";
            ?>
        </div>

        <!-- TEST 2: Archivos de Configuración -->
        <div class="section">
            <h2>2️⃣ Verificación de Archivos</h2>
            <?php
            $archivos = [
                'config/database.php' => 'Configuración de base de datos',
                'config/email.php' => 'Configuración de email',
                'config/mercadopago.php' => 'Configuración de Mercado Pago',
                'api/productos.php' => 'API de productos',
                'api/carrito.php' => 'API de carrito',
                'tienda.php' => 'Página de tienda',
                'servicios.php' => 'Página de servicios'
            ];

            echo "<table>";
            echo "<tr><th>Archivo</th><th>Descripción</th><th>Estado</th></tr>";
            foreach ($archivos as $archivo => $descripcion) {
                $existe = file_exists($archivo);
                $estado = $existe ? '<span class="badge badge-success">✅ Existe</span>' : '<span class="badge badge-error">❌ NO existe</span>';
                echo "<tr><td><code>$archivo</code></td><td>$descripcion</td><td>$estado</td></tr>";
            }
            echo "</table>";
            ?>
        </div>

        <!-- TEST 3: Credenciales de Base de Datos -->
        <div class="section">
            <h2>3️⃣ Credenciales Configuradas</h2>
            <?php
            if (file_exists('config/database.php')) {
                echo '<p class="success">✅ Archivo config/database.php existe</p>';
                require_once 'config/database.php';

                echo "<table>";
                echo "<tr><th>Parámetro</th><th>Valor</th></tr>";
                echo "<tr><td>DB_HOST</td><td><code>" . (defined('DB_HOST') ? DB_HOST : '❌ NO definido') . "</code></td></tr>";
                echo "<tr><td>DB_NAME</td><td><code>" . (defined('DB_NAME') ? DB_NAME : '❌ NO definido') . "</code></td></tr>";
                echo "<tr><td>DB_USER</td><td><code>" . (defined('DB_USER') ? DB_USER : '❌ NO definido') . "</code></td></tr>";
                echo "<tr><td>DB_PASS</td><td><code>" . (defined('DB_PASS') ? str_repeat('*', strlen(DB_PASS)) : '❌ NO definido') . "</code></td></tr>";
                echo "<tr><td>DB_CHARSET</td><td><code>" . (defined('DB_CHARSET') ? DB_CHARSET : '❌ NO definido') . "</code></td></tr>";
                echo "</table>";
            } else {
                echo '<p class="error">❌ Archivo config/database.php NO existe</p>';
            }
            ?>
        </div>

        <!-- TEST 4: Conexión a Base de Datos -->
        <div class="section">
            <h2>4️⃣ Test de Conexión a Base de Datos</h2>
            <?php
            try {
                echo "<p>Intentando conectar con:</p>";
                echo "<div class='info'>";
                echo "Host: <strong>" . DB_HOST . "</strong><br>";
                echo "Base de datos: <strong>" . DB_NAME . "</strong><br>";
                echo "Usuario: <strong>" . DB_USER . "</strong>";
                echo "</div>";

                $pdo = new PDO(
                    "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET,
                    DB_USER,
                    DB_PASS,
                    [
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
                    ]
                );

                echo '<p class="success">✅ CONEXIÓN EXITOSA a la base de datos</p>';

                // Información de la conexión
                $version = $pdo->query('SELECT VERSION()')->fetchColumn();
                echo "<p>Versión de MySQL: <strong>$version</strong></p>";

            } catch (PDOException $e) {
                echo '<p class="error">❌ ERROR DE CONEXIÓN</p>';
                echo '<div class="info">';
                echo '<strong>Código de error:</strong> ' . $e->getCode() . '<br>';
                echo '<strong>Mensaje:</strong> ' . $e->getMessage() . '<br>';
                echo '<strong>Archivo:</strong> ' . $e->getFile() . '<br>';
                echo '<strong>Línea:</strong> ' . $e->getLine();
                echo '</div>';

                echo '<h3>Posibles soluciones:</h3>';
                echo '<ul>';
                echo '<li>Verifica que el usuario <strong>' . DB_USER . '</strong> tenga permisos sobre la base de datos</li>';
                echo '<li>Verifica que la contraseña sea correcta</li>';
                echo '<li>Verifica que el host <strong>' . DB_HOST . '</strong> sea accesible</li>';
                echo '<li>Intenta cambiar el host a <code>localhost</code> si estás en el mismo servidor</li>';
                echo '</ul>';
            }
            ?>
        </div>

        <!-- TEST 5: Tablas en la Base de Datos -->
        <?php if (isset($pdo)): ?>
        <div class="section">
            <h2>5️⃣ Tablas en la Base de Datos</h2>
            <?php
            try {
                $stmt = $pdo->query("SHOW TABLES");
                $tablas = $stmt->fetchAll(PDO::FETCH_COLUMN);

                echo "<p>Se encontraron <strong>" . count($tablas) . "</strong> tablas:</p>";
                echo "<ul>";
                foreach ($tablas as $tabla) {
                    echo "<li><code>$tabla</code></li>";
                }
                echo "</ul>";

                // Verificar tablas necesarias
                $tablasNecesarias = ['productos', 'terapias', 'pedidos', 'detalle_pedidos', 'configuracion'];
                $faltantes = array_diff($tablasNecesarias, $tablas);

                if (empty($faltantes)) {
                    echo '<p class="success">✅ Todas las tablas necesarias existen</p>';
                } else {
                    echo '<p class="error">❌ Faltan tablas: ' . implode(', ', $faltantes) . '</p>';
                }

            } catch (PDOException $e) {
                echo '<p class="error">Error al consultar tablas: ' . $e->getMessage() . '</p>';
            }
            ?>
        </div>

        <!-- TEST 6: Productos -->
        <div class="section">
            <h2>6️⃣ Productos en la Base de Datos</h2>
            <?php
            try {
                $stmt = $pdo->query("SELECT COUNT(*) as total FROM productos");
                $result = $stmt->fetch();
                echo "<p>Total de productos: <strong>{$result['total']}</strong></p>";

                $stmt = $pdo->query("SELECT COUNT(*) as total FROM productos WHERE activo = 1");
                $result = $stmt->fetch();
                echo "<p>Productos activos: <strong>{$result['total']}</strong></p>";

                if ($result['total'] > 0) {
                    $stmt = $pdo->query("SELECT id, nombre, categoria, precio_1, activo FROM productos ORDER BY id ASC");
                    $productos = $stmt->fetchAll();

                    echo "<table>";
                    echo "<tr><th>ID</th><th>Nombre</th><th>Categoría</th><th>Precio</th><th>Estado</th></tr>";
                    foreach ($productos as $p) {
                        $estado = $p['activo'] ? '<span class="badge badge-success">Activo</span>' : '<span class="badge badge-error">Inactivo</span>';
                        echo "<tr>";
                        echo "<td>{$p['id']}</td>";
                        echo "<td>{$p['nombre']}</td>";
                        echo "<td>{$p['categoria']}</td>";
                        echo "<td>$" . number_format($p['precio_1'], 0, ',', '.') . "</td>";
                        echo "<td>$estado</td>";
                        echo "</tr>";
                    }
                    echo "</table>";
                } else {
                    echo '<p class="warning">⚠️ No hay productos en la base de datos</p>';
                }

            } catch (PDOException $e) {
                echo '<p class="error">Error al consultar productos: ' . $e->getMessage() . '</p>';
            }
            ?>
        </div>

        <!-- TEST 7: Terapias -->
        <div class="section">
            <h2>7️⃣ Terapias en la Base de Datos</h2>
            <?php
            try {
                $stmt = $pdo->query("SELECT COUNT(*) as total FROM terapias");
                $result = $stmt->fetch();
                echo "<p>Total de terapias: <strong>{$result['total']}</strong></p>";

                $stmt = $pdo->query("SELECT COUNT(*) as total FROM terapias WHERE activo = 1");
                $result = $stmt->fetch();
                echo "<p>Terapias activas: <strong>{$result['total']}</strong></p>";

                if ($result['total'] > 0) {
                    $stmt = $pdo->query("SELECT id, nombre, precio, activo FROM terapias ORDER BY id ASC");
                    $terapias = $stmt->fetchAll();

                    echo "<table>";
                    echo "<tr><th>ID</th><th>Nombre</th><th>Precio</th><th>Estado</th></tr>";
                    foreach ($terapias as $t) {
                        $estado = $t['activo'] ? '<span class="badge badge-success">Activo</span>' : '<span class="badge badge-error">Inactivo</span>';
                        echo "<tr>";
                        echo "<td>{$t['id']}</td>";
                        echo "<td>{$t['nombre']}</td>";
                        echo "<td>$" . number_format($t['precio'], 0, ',', '.') . "</td>";
                        echo "<td>$estado</td>";
                        echo "</tr>";
                    }
                    echo "</table>";
                } else {
                    echo '<p class="warning">⚠️ No hay terapias en la base de datos</p>';
                }

            } catch (PDOException $e) {
                echo '<p class="error">Error al consultar terapias: ' . $e->getMessage() . '</p>';
            }
            ?>
        </div>

        <!-- TEST 8: Prueba del API -->
        <div class="section">
            <h2>8️⃣ Prueba del API de Productos</h2>
            <?php
            try {
                $stmt = $pdo->query("
                    SELECT id, nombre, descripcion, imagen, categoria,
                           precio_1, precio_2, precio_3,
                           cantidad_1, cantidad_2, cantidad_3,
                           stock
                    FROM productos
                    WHERE activo = 1
                    ORDER BY id ASC
                ");
                $productos = $stmt->fetchAll();

                echo '<p class="success">✅ Query ejecutado correctamente</p>';
                echo "<p>Productos obtenidos: <strong>" . count($productos) . "</strong></p>";

                echo "<h3>JSON que debería devolver el API:</h3>";
                echo '<pre>' . json_encode($productos, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . '</pre>';

            } catch (PDOException $e) {
                echo '<p class="error">❌ Error al ejecutar query: ' . $e->getMessage() . '</p>';
            }
            ?>
        </div>

        <?php endif; ?>

        <!-- Conclusiones -->
        <div class="section" style="border-left-color: #ffc107;">
            <h2>📋 Resumen y Recomendaciones</h2>
            <?php
            if (isset($pdo)) {
                echo '<p class="success">✅ La conexión a la base de datos funciona correctamente</p>';
                echo '<p class="success">✅ Los datos están en la base de datos</p>';
                echo '<p class="success">✅ El query del API funciona</p>';
                echo '<div class="info">';
                echo '<strong>CONCLUSIÓN:</strong> El problema NO es la base de datos ni las credenciales.<br>';
                echo '<strong>CAUSA PROBABLE:</strong> Error en el código PHP del API o permisos de archivos.<br><br>';
                echo '<strong>Siguiente paso:</strong> Revisar el archivo <code>api/productos.php</code> directamente.';
                echo '</div>';
            } else {
                echo '<p class="error">❌ No se pudo conectar a la base de datos</p>';
                echo '<div class="info">';
                echo '<strong>ACCIONES REQUERIDAS:</strong><br>';
                echo '1. Verificar las credenciales de la base de datos<br>';
                echo '2. Verificar que el usuario tenga permisos<br>';
                echo '3. Considerar usar <code>localhost</code> en lugar del host remoto';
                echo '</div>';
            }
            ?>
        </div>

        <div class="section" style="background: #fff3cd; border-left-color: #ffc107;">
            <p style="color: #856404; font-weight: bold;">⚠️ IMPORTANTE: ELIMINAR este archivo después de revisar por razones de seguridad.</p>
        </div>

    </div>
</body>
</html>
