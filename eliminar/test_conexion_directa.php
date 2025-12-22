<?php
/**
 * Test de conexión directa a la base de datos
 * ELIMINAR después de verificar
 */

// Mostrar errores
ini_set('display_errors', 1);
error_reporting(E_ALL);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Test de Conexión - Flores Elnath</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
        }
        .success { color: green; font-weight: bold; }
        .error { color: red; font-weight: bold; }
        .info { background: #e3f2fd; padding: 15px; border-left: 4px solid #2196f3; margin: 10px 0; }
        pre { background: #f5f5f5; padding: 10px; overflow-x: auto; }
    </style>
</head>
<body>
    <h1>🔍 Test de Conexión a Base de Datos</h1>

    <?php
    echo "<h2>1. Información del Servidor</h2>";
    echo "<div class='info'>";
    echo "PHP Version: " . phpversion() . "<br>";
    echo "PDO MySQL: " . (extension_loaded('pdo_mysql') ? '✅ Disponible' : '❌ NO disponible') . "<br>";
    echo "</div>";

    echo "<h2>2. Credenciales Configuradas</h2>";
    echo "<div class='info'>";
    echo "Host: <code>s470.v2nets.com</code><br>";
    echo "Database: <code>skycloud_floreselnath</code><br>";
    echo "User: <code>admin</code><br>";
    echo "Password: <code>admin.2025</code><br>";
    echo "</div>";

    echo "<h2>3. Test de Conexión Directa</h2>";

    try {
        $pdo = new PDO(
            "mysql:host=s470.v2nets.com;dbname=skycloud_floreselnath;charset=utf8mb4",
            "admin",
            "admin.2025",
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
            ]
        );

        echo "<p class='success'>✅ Conexión exitosa a la base de datos</p>";

        // Test: Contar productos
        echo "<h2>4. Test: Productos en la BD</h2>";
        $stmt = $pdo->query("SELECT COUNT(*) as total FROM productos");
        $result = $stmt->fetch();
        echo "<p>Total de productos: <strong>{$result['total']}</strong></p>";

        $stmt = $pdo->query("SELECT COUNT(*) as total FROM productos WHERE activo = 1");
        $result = $stmt->fetch();
        echo "<p>Productos activos: <strong>{$result['total']}</strong></p>";

        // Test: Listar productos
        echo "<h2>5. Test: Listado de Productos</h2>";
        $stmt = $pdo->query("
            SELECT id, nombre, categoria, precio_1, activo
            FROM productos
            WHERE activo = 1
            ORDER BY id ASC
        ");
        $productos = $stmt->fetchAll();

        if (count($productos) > 0) {
            echo "<table border='1' cellpadding='10' style='border-collapse: collapse; width: 100%;'>";
            echo "<tr><th>ID</th><th>Nombre</th><th>Categoría</th><th>Precio</th><th>Activo</th></tr>";
            foreach ($productos as $p) {
                echo "<tr>";
                echo "<td>{$p['id']}</td>";
                echo "<td>{$p['nombre']}</td>";
                echo "<td>{$p['categoria']}</td>";
                echo "<td>$" . number_format($p['precio_1'], 0, ',', '.') . "</td>";
                echo "<td>" . ($p['activo'] ? '✅' : '❌') . "</td>";
                echo "</tr>";
            }
            echo "</table>";
        } else {
            echo "<p class='error'>⚠️ No hay productos activos en la base de datos</p>";
        }

        // Test: JSON del API
        echo "<h2>6. Test: Simular API</h2>";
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

        echo "<p>JSON que debería devolver el API:</p>";
        echo "<pre>" . json_encode($productos, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "</pre>";

        echo "<h2>7. ✅ Diagnóstico Completo</h2>";
        echo "<div class='info'>";
        echo "<p>✅ La conexión a la base de datos funciona correctamente</p>";
        echo "<p>✅ Hay " . count($productos) . " productos activos</p>";
        echo "<p>✅ El query del API funciona correctamente</p>";
        echo "<p><strong>Conclusión:</strong> El problema NO es la conexión ni la base de datos.</p>";
        echo "<p><strong>Posible causa:</strong> Error en la ruta del archivo config/database.php o permisos de archivos.</p>";
        echo "</div>";

    } catch (PDOException $e) {
        echo "<p class='error'>❌ Error de conexión</p>";
        echo "<div class='info'>";
        echo "<p><strong>Mensaje de error:</strong> " . $e->getMessage() . "</p>";
        echo "<p><strong>Código:</strong> " . $e->getCode() . "</p>";
        echo "</div>";

        echo "<h2>Posibles Causas:</h2>";
        echo "<ul>";
        echo "<li>❌ Las credenciales son incorrectas</li>";
        echo "<li>❌ El usuario 'admin' no tiene permisos sobre la base de datos</li>";
        echo "<li>❌ El host 's470.v2nets.com' no es accesible desde el servidor</li>";
        echo "<li>❌ Firewall bloqueando la conexión</li>";
        echo "</ul>";
    } catch (Exception $e) {
        echo "<p class='error'>❌ Error general: " . $e->getMessage() . "</p>";
    }
    ?>

    <hr>
    <p style="color: red; font-weight: bold;">⚠️ ELIMINAR este archivo después de verificar</p>

</body>
</html>
