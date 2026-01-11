<?php
/**
 * Script para remover DEFINER de archivos SQL
 * Esto permite importar el backup en bases de datos sin el usuario original
 */

$inputFile = 'backup_skycloud_floreselnath_2026-01-11_17-17-11.sql';
$outputFile = 'backup_skycloud_floreselnath_2026-01-11_17-17-11_FIXED.sql';

echo "Leyendo archivo: {$inputFile}\n";
$content = file_get_contents($inputFile);

if ($content === false) {
    die("Error: No se pudo leer el archivo {$inputFile}\n");
}

echo "Tamaño original: " . strlen($content) . " bytes\n";

// Remover DEFINER de vistas, triggers y procedimientos
$content = preg_replace('/DEFINER=`[^`]+`@`[^`]+`\s+/', '', $content);

// Remover SQL SECURITY DEFINER (cambiarlo por SQL SECURITY INVOKER que es más seguro)
$content = preg_replace('/SQL SECURITY DEFINER/', 'SQL SECURITY INVOKER', $content);

echo "Tamaño después de limpiar: " . strlen($content) . " bytes\n";

// Guardar archivo corregido
$result = file_put_contents($outputFile, $content);

if ($result === false) {
    die("Error: No se pudo escribir el archivo {$outputFile}\n");
}

echo "\n¡Éxito! Archivo corregido creado: {$outputFile}\n";
echo "Ahora puedes importar este archivo en tu base de datos de respaldo.\n";
