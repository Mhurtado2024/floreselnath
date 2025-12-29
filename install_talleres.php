<?php
/**
 * Script de instalación para la tabla de talleres
 * Ejecutar solo UNA VEZ
 */

require_once 'config/database.php';

try {
    $pdo = getDBConnection();

    // Leer el archivo SQL
    $sql = file_get_contents('database_talleres.sql');

    // Ejecutar la creación de la tabla
    $pdo->exec($sql);

    echo "✅ Tabla 'talleres' creada exitosamente\n";

} catch (Exception $e) {
    echo "❌ Error al crear la tabla: " . $e->getMessage() . "\n";
}
