<?php
/**
 * Script para configurar el directorio temporal
 * Ejecutar este archivo en el servidor de producción
 */

echo "<h1>Configuración de Directorio Temporal</h1>";
echo "<hr>";

// 1. Verificar configuración actual
echo "<h2>1. Configuración PHP Actual:</h2>";
$uploadTmpDir = ini_get('upload_tmp_dir');
echo "<p><strong>upload_tmp_dir:</strong> " . ($uploadTmpDir ?: '<em>(no configurado)</em>') . "</p>";

// 2. Crear directorio temporal en el proyecto
echo "<h2>2. Creando directorio temporal:</h2>";
$tmpDir = __DIR__ . '/tmp';

if (!file_exists($tmpDir)) {
    if (mkdir($tmpDir, 0777, true)) {
        chmod($tmpDir, 0777); // Asegurar permisos completos
        echo "<p style='color: green;'>✓ Directorio creado: <code>$tmpDir</code></p>";
        echo "<p style='color: blue;'>Permisos establecidos: 0777 (completo acceso)</p>";
    } else {
        echo "<p style='color: red;'>✗ No se pudo crear el directorio</p>";
        echo "<p>Intenta crear manualmente via FTP/cPanel</p>";
    }
} else {
    echo "<p style='color: green;'>✓ Directorio ya existe: <code>$tmpDir</code></p>";
    // Verificar y ajustar permisos
    $permsActuales = substr(sprintf('%o', fileperms($tmpDir)), -4);
    echo "<p>Permisos actuales: <code>$permsActuales</code></p>";

    if ($permsActuales !== '0777') {
        if (@chmod($tmpDir, 0777)) {
            echo "<p style='color: green;'>✓ Permisos actualizados a 0777</p>";
        } else {
            echo "<p style='color: orange;'>⚠️ No se pudieron cambiar permisos automáticamente. Cámbialos manualmente a 777</p>";
        }
    }
}

// 3. Verificar permisos
echo "<h2>3. Verificando permisos:</h2>";
if (is_writable($tmpDir)) {
    echo "<p style='color: green;'>✓ El directorio es escribible</p>";
} else {
    echo "<p style='color: red;'>✗ El directorio NO es escribible</p>";
    echo "<p>Intenta cambiar permisos a 755 o 775</p>";
}

// 4. Crear archivo de protección
echo "<h2>4. Protegiendo directorio:</h2>";
$htaccessContent = "# Proteger directorio temporal\nRequire all denied\n";
$htaccessFile = $tmpDir . '/.htaccess';

if (file_put_contents($htaccessFile, $htaccessContent)) {
    echo "<p style='color: green;'>✓ Archivo .htaccess creado</p>";
} else {
    echo "<p style='color: orange;'>⚠️ No se pudo crear .htaccess (no crítico)</p>";
}

$indexContent = "<?php\nhttp_response_code(403);\nexit('Acceso denegado');\n";
$indexFile = $tmpDir . '/index.php';

if (file_put_contents($indexFile, $indexContent)) {
    echo "<p style='color: green;'>✓ Archivo index.php creado</p>";
} else {
    echo "<p style='color: orange;'>⚠️ No se pudo crear index.php (no crítico)</p>";
}

// 5. Intentar establecer upload_tmp_dir en runtime
echo "<h2>5. Configurando upload_tmp_dir:</h2>";
if (@ini_set('upload_tmp_dir', $tmpDir)) {
    echo "<p style='color: green;'>✓ upload_tmp_dir configurado en runtime</p>";
    echo "<p><strong>Nuevo valor:</strong> <code>" . ini_get('upload_tmp_dir') . "</code></p>";
} else {
    echo "<p style='color: orange;'>⚠️ No se pudo cambiar via ini_set (intentar con .htaccess o php.ini)</p>";
}

// 6. Test de escritura
echo "<h2>6. Test de escritura:</h2>";
$testFile = $tmpDir . '/test_' . time() . '.txt';
if (file_put_contents($testFile, 'test')) {
    echo "<p style='color: green;'>✓ Se puede escribir en el directorio</p>";
    unlink($testFile);
    echo "<p style='color: green;'>✓ Se puede eliminar del directorio</p>";
} else {
    echo "<p style='color: red;'>✗ No se puede escribir en el directorio</p>";
}

// 7. Verificar sys_get_temp_dir()
echo "<h2>7. Directorio temporal del sistema:</h2>";
$sysTempDir = sys_get_temp_dir();
echo "<p><strong>sys_get_temp_dir():</strong> <code>$sysTempDir</code></p>";

if (is_writable($sysTempDir)) {
    echo "<p style='color: green;'>✓ El directorio del sistema es escribible</p>";
} else {
    echo "<p style='color: red;'>✗ El directorio del sistema NO es escribible</p>";
}

// 8. Resumen y recomendaciones
echo "<hr>";
echo "<h2>Resumen:</h2>";
echo "<div style='background: #e3f2fd; padding: 20px; border-left: 4px solid #2196F3;'>";

if (is_writable($tmpDir)) {
    echo "<h3 style='color: green;'>✅ Configuración Exitosa</h3>";
    echo "<p>El directorio temporal está configurado y funcional.</p>";
    echo "<p><strong>Pasos siguientes:</strong></p>";
    echo "<ol>";
    echo "<li>Asegúrate de subir toda la carpeta <code>tmp/</code> al servidor</li>";
    echo "<li>Sube el archivo <code>.htaccess</code> actualizado</li>";
    echo "<li>Sube el archivo <code>php.ini</code> (si tu servidor lo permite)</li>";
    echo "<li>Intenta crear un producto nuevo con imagen</li>";
    echo "</ol>";
} else {
    echo "<h3 style='color: orange;'>⚠️ Requiere Acción</h3>";
    echo "<p>El directorio temporal necesita permisos de escritura.</p>";
    echo "<p><strong>Soluciones:</strong></p>";
    echo "<ol>";
    echo "<li>Cambia permisos del directorio <code>tmp/</code> a 755 o 775 via FTP/cPanel</li>";
    echo "<li>Contacta con tu proveedor de hosting para configurar <code>upload_tmp_dir</code></li>";
    echo "<li>Usa el directorio del sistema: <code>$sysTempDir</code> (si es escribible)</li>";
    echo "</ol>";
}

echo "</div>";

echo "<hr>";
echo "<p><a href='admin/tienda.php' style='display: inline-block; padding: 10px 20px; background: #2196F3; color: white; text-decoration: none; border-radius: 5px;'>← Volver al Panel Admin</a></p>";
?>
