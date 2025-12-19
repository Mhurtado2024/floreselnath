<?php
/**
 * Script de diagnóstico para verificar productos en la base de datos
 * Ejecutar este script accediendo a: https://floreselnath.cl/test_productos.php
 * IMPORTANTE: Eliminar este archivo después de usar por seguridad
 */

require_once 'config/database.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Test de Productos - Flores Elnath</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 1200px;
            margin: 50px auto;
            padding: 20px;
            background: #f5f5f5;
        }
        .resultado {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .exito {
            border-left: 5px solid #28a745;
        }
        .error {
            border-left: 5px solid #dc3545;
        }
        .advertencia {
            border-left: 5px solid #ffc107;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #667eea;
            color: white;
        }
        tr:hover {
            background-color: #f5f5f5;
        }
        .badge {
            padding: 5px 10px;
            border-radius: 5px;
            color: white;
            font-size: 0.85em;
        }
        .badge-success {
            background-color: #28a745;
        }
        .badge-danger {
            background-color: #dc3545;
        }
    </style>
</head>
<body>
    <h1>🔍 Diagnóstico de Productos - Flores Elnath</h1>

    <?php
    try {
        // Test 1: Conexión a base de datos
        echo "<div class='resultado exito'>";
        echo "<h2>✅ Test 1: Conexión a Base de Datos</h2>";
        $pdo = getDBConnection();
        echo "<p><strong>Estado:</strong> Conexión exitosa</p>";
        echo "<p><strong>Host:</strong> " . DB_HOST . "</p>";
        echo "<p><strong>Base de datos:</strong> " . DB_NAME . "</p>";
        echo "</div>";

        // Test 2: Verificar tabla productos
        echo "<div class='resultado exito'>";
        echo "<h2>✅ Test 2: Tabla de Productos</h2>";
        $stmt = $pdo->query("SHOW TABLES LIKE 'productos'");
        $tablaExiste = $stmt->fetch();
        if ($tablaExiste) {
            echo "<p><strong>Estado:</strong> La tabla 'productos' existe</p>";
        } else {
            echo "<p class='error'><strong>Estado:</strong> ⚠️ La tabla 'productos' NO existe</p>";
        }
        echo "</div>";

        // Test 3: Contar productos
        echo "<div class='resultado exito'>";
        echo "<h2>📊 Test 3: Cantidad de Productos</h2>";
        $stmt = $pdo->query("SELECT COUNT(*) as total FROM productos");
        $count = $stmt->fetch();
        echo "<p><strong>Total de productos:</strong> " . $count['total'] . "</p>";

        $stmt = $pdo->query("SELECT COUNT(*) as total FROM productos WHERE activo = 1");
        $countActivos = $stmt->fetch();
        echo "<p><strong>Productos activos:</strong> " . $countActivos['total'] . "</p>";
        echo "</div>";

        // Test 4: Listar todos los productos
        echo "<div class='resultado'>";
        echo "<h2>📦 Test 4: Lista de Productos</h2>";

        $stmt = $pdo->query("
            SELECT id, nombre, descripcion, imagen, categoria,
                   precio_1, precio_2, precio_3,
                   cantidad_1, cantidad_2, cantidad_3,
                   stock, activo
            FROM productos
            ORDER BY id ASC
        ");

        $productos = $stmt->fetchAll();

        if (empty($productos)) {
            echo "<div class='advertencia'>";
            echo "<p>⚠️ No hay productos en la base de datos</p>";
            echo "<p><strong>Solución:</strong> Ejecutar el script 'limpiar_y_actualizar_productos.sql' en phpMyAdmin</p>";
            echo "</div>";
        } else {
            echo "<table>";
            echo "<thead>";
            echo "<tr>";
            echo "<th>ID</th>";
            echo "<th>Nombre</th>";
            echo "<th>Categoría</th>";
            echo "<th>Precio 1</th>";
            echo "<th>Precio 2</th>";
            echo "<th>Precio 3</th>";
            echo "<th>Stock</th>";
            echo "<th>Activo</th>";
            echo "</tr>";
            echo "</thead>";
            echo "<tbody>";

            foreach ($productos as $prod) {
                echo "<tr>";
                echo "<td>{$prod['id']}</td>";
                echo "<td>{$prod['nombre']}</td>";
                echo "<td>{$prod['categoria']}</td>";
                echo "<td>$" . number_format($prod['precio_1'], 0, ',', '.') . "</td>";
                echo "<td>$" . number_format($prod['precio_2'], 0, ',', '.') . "</td>";
                echo "<td>$" . number_format($prod['precio_3'], 0, ',', '.') . "</td>";
                echo "<td>{$prod['stock']}</td>";
                echo "<td>";
                if ($prod['activo'] == 1) {
                    echo "<span class='badge badge-success'>Activo</span>";
                } else {
                    echo "<span class='badge badge-danger'>Inactivo</span>";
                }
                echo "</td>";
                echo "</tr>";
            }

            echo "</tbody>";
            echo "</table>";
        }
        echo "</div>";

        // Test 5: Test del API
        echo "<div class='resultado'>";
        echo "<h2>🌐 Test 5: API de Productos</h2>";
        echo "<p>Verificar el API en: <a href='api/productos.php' target='_blank'>api/productos.php</a></p>";

        // Simular llamada al API
        $apiUrl = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") .
                  "://" . $_SERVER['HTTP_HOST'] .
                  dirname($_SERVER['PHP_SELF']) . "/api/productos.php";
        echo "<p><strong>URL del API:</strong> <code>$apiUrl</code></p>";
        echo "</div>";

        // Test 6: Verificar productos duplicados
        echo "<div class='resultado'>";
        echo "<h2>🔍 Test 6: Verificar Duplicados</h2>";
        $stmt = $pdo->query("
            SELECT nombre, COUNT(*) as cantidad
            FROM productos
            GROUP BY nombre
            HAVING COUNT(*) > 1
        ");
        $duplicados = $stmt->fetchAll();

        if (empty($duplicados)) {
            echo "<p class='exito'>✅ No hay productos duplicados</p>";
        } else {
            echo "<div class='advertencia'>";
            echo "<p>⚠️ Se encontraron productos duplicados:</p>";
            echo "<ul>";
            foreach ($duplicados as $dup) {
                echo "<li>{$dup['nombre']} - {$dup['cantidad']} veces</li>";
            }
            echo "</ul>";
            echo "<p><strong>Solución:</strong> Ejecutar el script 'limpiar_y_actualizar_productos.sql'</p>";
            echo "</div>";
        }
        echo "</div>";

    } catch (PDOException $e) {
        echo "<div class='resultado error'>";
        echo "<h2>❌ Error de Base de Datos</h2>";
        echo "<p><strong>Mensaje:</strong> " . $e->getMessage() . "</p>";
        echo "<p><strong>Código:</strong> " . $e->getCode() . "</p>";
        echo "</div>";
    } catch (Exception $e) {
        echo "<div class='resultado error'>";
        echo "<h2>❌ Error General</h2>";
        echo "<p><strong>Mensaje:</strong> " . $e->getMessage() . "</p>";
        echo "</div>";
    }
    ?>

    <div class="resultado advertencia">
        <h2>⚠️ Importante - Seguridad</h2>
        <p><strong>ELIMINAR este archivo (test_productos.php) después de completar las pruebas por razones de seguridad.</strong></p>
    </div>

</body>
</html>
