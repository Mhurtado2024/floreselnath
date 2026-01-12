<?php
/**
 * Archivo que se ejecuta ANTES de cualquier script PHP
 * Para configurar el directorio temporal dinámicamente
 */

// Configurar directorio temporal
$tmpDir = __DIR__ . '/tmp';

// Crear directorio si no existe
if (!file_exists($tmpDir)) {
    @mkdir($tmpDir, 0755, true);
}

// Intentar configurar en tiempo de ejecución
@ini_set('upload_tmp_dir', $tmpDir);
@ini_set('sys_temp_dir', $tmpDir);

// Configurar variables de entorno
if (function_exists('putenv')) {
    putenv('TMPDIR=' . $tmpDir);
    putenv('TEMP=' . $tmpDir);
    putenv('TMP=' . $tmpDir);
}
