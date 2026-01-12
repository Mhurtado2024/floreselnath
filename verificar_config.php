<?php
/**
 * Script de Verificación de Configuración PHP
 * Muestra TODA la configuración relevante para uploads
 */
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Verificación de Configuración PHP</title>
    <style>
        body {
            font-family: 'Courier New', monospace;
            max-width: 1200px;
            margin: 20px auto;
            padding: 20px;
            background: #f5f5f5;
        }
        .seccion {
            background: white;
            padding: 20px;
            margin: 20px 0;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        h1 {
            color: #333;
            border-bottom: 3px solid #007bff;
            padding-bottom: 10px;
        }
        h2 {
            color: #007bff;
            margin-top: 0;
        }
        .ok {
            color: #28a745;
            font-weight: bold;
        }
        .error {
            color: #dc3545;
            font-weight: bold;
        }
        .warning {
            color: #ffc107;
            font-weight: bold;
        }
        .info {
            color: #17a2b8;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 10px 0;
        }
        th, td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background: #f8f9fa;
            font-weight: bold;
        }
        .badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: bold;
        }
        .badge-ok {
            background: #d4edda;
            color: #155724;
        }
        .badge-error {
            background: #f8d7da;
            color: #721c24;
        }
        .badge-warning {
            background: #fff3cd;
            color: #856404;
        }
        code {
            background: #f4f4f4;
            padding: 2px 6px;
            border-radius: 3px;
            font-family: 'Courier New', monospace;
        }
        .instrucciones {
            background: #e7f3ff;
            border-left: 4px solid #007bff;
            padding: 15px;
            margin: 20px 0;
        }
        .timestamp {
            text-align: right;
            color: #6c757d;
            font-size: 12px;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <h1>🔍 Verificación de Configuración PHP para Uploads</h1>

    <div class="timestamp">
        Generado: <?php echo date('Y-m-d H:i:s'); ?> |
        Hora del servidor: <?php echo date('H:i:s'); ?>
    </div>

    <!-- CONFIGURACIÓN PRINCIPAL -->
    <div class="seccion">
        <h2>📋 Configuración Principal de Uploads</h2>
        <table>
            <?php
            $configuraciones = [
                'upload_tmp_dir' => ini_get('upload_tmp_dir'),
                'sys_temp_dir' => ini_get('sys_temp_dir'),
                'file_uploads' => ini_get('file_uploads'),
                'upload_max_filesize' => ini_get('upload_max_filesize'),
                'post_max_size' => ini_get('post_max_size'),
                'max_execution_time' => ini_get('max_execution_time'),
                'max_input_time' => ini_get('max_input_time'),
                'memory_limit' => ini_get('memory_limit'),
            ];

            foreach ($configuraciones as $nombre => $valor) {
                $valorMostrar = $valor ?: '(no configurado)';
                $clase = '';
                $badge = '';

                if ($nombre === 'upload_tmp_dir') {
                    if (empty($valor)) {
                        $clase = 'error';
                        $badge = '<span class="badge badge-error">❌ PROBLEMA</span>';
                    } else {
                        $clase = 'ok';
                        $badge = '<span class="badge badge-ok">✓ CONFIGURADO</span>';
                    }
                } elseif ($nombre === 'file_uploads') {
                    if ($valor == '1' || $valor == 'On') {
                        $clase = 'ok';
                        $badge = '<span class="badge badge-ok">✓ HABILITADO</span>';
                    } else {
                        $clase = 'error';
                        $badge = '<span class="badge badge-error">❌ DESHABILITADO</span>';
                    }
                }

                echo "<tr>";
                echo "<th>$nombre</th>";
                echo "<td class='$clase'>$valorMostrar $badge</td>";
                echo "</tr>";
            }
            ?>
        </table>
    </div>

    <!-- DIRECTORIO TEMPORAL DEL SISTEMA -->
    <div class="seccion">
        <h2>📁 Información de Directorios Temporales</h2>
        <table>
            <tr>
                <th>Función</th>
                <th>Resultado</th>
                <th>Accesible</th>
            </tr>
            <?php
            $directorios = [
                'sys_get_temp_dir()' => sys_get_temp_dir(),
                'TMPDIR (env)' => getenv('TMPDIR'),
                'TEMP (env)' => getenv('TEMP'),
                'TMP (env)' => getenv('TMP'),
            ];

            foreach ($directorios as $nombre => $dir) {
                $dir = $dir ?: '(no configurado)';
                $accesible = '';

                if ($dir !== '(no configurado)' && is_dir($dir)) {
                    if (is_writable($dir)) {
                        $accesible = '<span class="badge badge-ok">✓ ESCRIBIBLE</span>';
                    } else {
                        $accesible = '<span class="badge badge-warning">⚠ SOLO LECTURA</span>';
                    }
                } elseif ($dir !== '(no configurado)') {
                    $accesible = '<span class="badge badge-error">❌ NO EXISTE</span>';
                }

                echo "<tr>";
                echo "<th>$nombre</th>";
                echo "<td>$dir</td>";
                echo "<td>$accesible</td>";
                echo "</tr>";
            }
            ?>
        </table>
    </div>

    <!-- INFORMACIÓN DEL SERVIDOR -->
    <div class="seccion">
        <h2>🖥️ Información del Servidor</h2>
        <table>
            <?php
            $servidor = [
                'PHP Version' => phpversion(),
                'Server Software' => $_SERVER['SERVER_SOFTWARE'] ?? 'No disponible',
                'Server API' => php_sapi_name(),
                'Sistema Operativo' => PHP_OS,
                'Loaded php.ini' => php_ini_loaded_file() ?: 'ninguno',
                'Scan additional .ini' => php_ini_scanned_files() ?: 'ninguno',
                'Document Root' => $_SERVER['DOCUMENT_ROOT'] ?? 'No disponible',
                'Script Filename' => __FILE__,
            ];

            foreach ($servidor as $nombre => $valor) {
                echo "<tr>";
                echo "<th>$nombre</th>";
                echo "<td><code>$valor</code></td>";
                echo "</tr>";
            }
            ?>
        </table>
    </div>

    <!-- ESTADO DEL PROBLEMA -->
    <div class="seccion">
        <h2>🔬 Diagnóstico del Problema</h2>
        <?php
        $uploadTmpDir = ini_get('upload_tmp_dir');
        $fileUploads = ini_get('file_uploads');

        if (empty($uploadTmpDir)) {
            echo "<p class='error'>❌ <strong>PROBLEMA IDENTIFICADO:</strong></p>";
            echo "<p>El valor <code>upload_tmp_dir</code> NO está configurado. Esto causa el error <code>UPLOAD_ERR_NO_TMP_DIR (error 6)</code>.</p>";

            echo "<div class='instrucciones'>";
            echo "<h3>📝 Pasos para Solucionar (en cPanel):</h3>";
            echo "<ol>";
            echo "<li>Ve a <strong>Software > MultiPHP INI Editor</strong></li>";
            echo "<li>Selecciona tu dominio: <strong>terapiascomplementariaselnath.cl</strong></li>";
            echo "<li>Busca la línea que dice <code>upload_tmp_dir</code></li>";
            echo "<li>Si dice <code>C:/xampp/htdocs/FloresElnath/tmp</code> (ruta de Windows), cámbiala a:</li>";
            echo "<li><code>upload_tmp_dir = \"/home/skycloud/tmp\"</code></li>";
            echo "<li>Haz lo mismo con <code>sys_temp_dir</code></li>";
            echo "<li>Haz clic en el botón <strong>Guardar</strong> (azul, abajo a la derecha)</li>";
            echo "<li>Espera 2-3 minutos</li>";
            echo "<li>Recarga esta página para verificar</li>";
            echo "</ol>";
            echo "</div>";
        } elseif ($fileUploads != '1' && $fileUploads != 'On') {
            echo "<p class='error'>❌ <strong>PROBLEMA:</strong> Los uploads están deshabilitados.</p>";
            echo "<p>Habilita <code>file_uploads = On</code> en la configuración de PHP.</p>";
        } else {
            echo "<p class='ok'>✅ <strong>CONFIGURACIÓN CORRECTA:</strong></p>";
            echo "<p>El directorio temporal está configurado: <code>$uploadTmpDir</code></p>";

            // Verificar si el directorio existe
            if (is_dir($uploadTmpDir)) {
                if (is_writable($uploadTmpDir)) {
                    echo "<p class='ok'>✅ El directorio existe y es escribible.</p>";
                    echo "<p class='info'>📋 Los uploads de archivos deberían funcionar correctamente.</p>";
                } else {
                    echo "<p class='warning'>⚠️ El directorio existe pero NO es escribible.</p>";
                    echo "<p>Dale permisos 755 o 777 al directorio desde cPanel File Manager.</p>";
                }
            } else {
                echo "<p class='warning'>⚠️ El directorio configurado NO existe: <code>$uploadTmpDir</code></p>";
                echo "<p>Crea el directorio con permisos 755 desde cPanel File Manager.</p>";
            }
        }
        ?>
    </div>

    <!-- TODAS LAS DIRECTIVAS PHP RELACIONADAS CON UPLOADS -->
    <div class="seccion">
        <h2>⚙️ Todas las Directivas PHP (ini_get_all para uploads)</h2>
        <table>
            <tr>
                <th>Directiva</th>
                <th>Valor Global</th>
                <th>Valor Local</th>
                <th>Nivel de Acceso</th>
            </tr>
            <?php
            $todasDirectivas = ini_get_all();
            $relacionadas = ['upload', 'post', 'file', 'temp', 'tmp'];

            foreach ($todasDirectivas as $nombre => $valores) {
                $relevante = false;
                foreach ($relacionadas as $keyword) {
                    if (stripos($nombre, $keyword) !== false) {
                        $relevante = true;
                        break;
                    }
                }

                if ($relevante) {
                    $global = $valores['global_value'] ?: '(vacío)';
                    $local = $valores['local_value'] ?: '(vacío)';
                    $acceso = $valores['access'];

                    $nivelAcceso = '';
                    switch ($acceso) {
                        case INI_USER:
                            $nivelAcceso = 'Usuario (ini_set)';
                            break;
                        case INI_PERDIR:
                            $nivelAcceso = 'Directorio (.htaccess)';
                            break;
                        case INI_SYSTEM:
                            $nivelAcceso = 'Sistema (php.ini)';
                            break;
                        case INI_ALL:
                            $nivelAcceso = 'Todos';
                            break;
                        default:
                            $nivelAcceso = $acceso;
                    }

                    echo "<tr>";
                    echo "<th><code>$nombre</code></th>";
                    echo "<td>$global</td>";
                    echo "<td>$local</td>";
                    echo "<td>$nivelAcceso</td>";
                    echo "</tr>";
                }
            }
            ?>
        </table>
    </div>

    <!-- BOTÓN DE RECARGA -->
    <div class="seccion" style="text-align: center;">
        <h2>🔄 Verificar Nuevamente</h2>
        <p>Después de hacer cambios en cPanel, espera 2-3 minutos y recarga esta página.</p>
        <button onclick="location.reload()" style="background: #007bff; color: white; border: none; padding: 15px 30px; border-radius: 5px; cursor: pointer; font-size: 16px; font-weight: bold;">
            🔄 Recargar Página
        </button>
        <p style="margin-top: 20px;">
            <a href="test_upload_simple.php" style="color: #007bff;">→ Ir a Test de Upload</a>
        </p>
    </div>

    <div class="timestamp">
        Script: <?php echo __FILE__; ?>
    </div>
</body>
</html>
