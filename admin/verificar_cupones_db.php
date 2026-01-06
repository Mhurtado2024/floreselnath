<?php
/**
 * Script para verificar y crear la tabla de cupones si no existe
 */

require_once '../config/database.php';

try {
    $pdo = getDBConnection();

    echo "Verificando tabla 'cupones'...\n";

    // Verificar si la tabla existe
    $stmt = $pdo->query("SHOW TABLES LIKE 'cupones'");
    $tableExists = $stmt->fetch();

    if (!$tableExists) {
        echo "La tabla 'cupones' no existe. Creándola...\n";

        // Crear tabla
        $sql = "
        CREATE TABLE IF NOT EXISTS `cupones` (
          `id` INT(11) NOT NULL AUTO_INCREMENT,
          `codigo` VARCHAR(20) NOT NULL,
          `user_id` INT(11) NOT NULL,
          `tipo` ENUM('registro', 'promocion', 'manual') NOT NULL DEFAULT 'registro',
          `descuento_porcentaje` DECIMAL(5,2) NOT NULL DEFAULT 10.00,
          `fecha_creacion` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
          `fecha_expiracion` DATETIME NOT NULL,
          `usado` TINYINT(1) NOT NULL DEFAULT 0,
          `fecha_uso` DATETIME DEFAULT NULL,
          `pedido_id` INT(11) DEFAULT NULL,
          `recordatorio_15_dias` TINYINT(1) NOT NULL DEFAULT 0,
          `recordatorio_7_dias` TINYINT(1) NOT NULL DEFAULT 0,
          `recordatorio_2_dias` TINYINT(1) NOT NULL DEFAULT 0,
          `activo` TINYINT(1) NOT NULL DEFAULT 1,
          PRIMARY KEY (`id`),
          UNIQUE KEY `codigo` (`codigo`),
          KEY `idx_user_id` (`user_id`),
          KEY `idx_codigo_activo` (`codigo`, `activo`),
          KEY `idx_expiracion` (`fecha_expiracion`),
          KEY `idx_recordatorios` (`fecha_expiracion`, `usado`, `activo`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
        ";

        $pdo->exec($sql);

        echo "✓ Tabla 'cupones' creada exitosamente.\n";

        // Intentar agregar la foreign key (puede fallar si ya existe o si hay problemas)
        try {
            $pdo->exec("
                ALTER TABLE `cupones`
                ADD CONSTRAINT `fk_cupones_user`
                FOREIGN KEY (`user_id`) REFERENCES `usuarios`(`id`) ON DELETE CASCADE
            ");
            echo "✓ Foreign key agregada exitosamente.\n";
        } catch (PDOException $e) {
            echo "⚠ Foreign key no se pudo agregar (puede que ya exista): " . $e->getMessage() . "\n";
        }

    } else {
        echo "✓ La tabla 'cupones' ya existe.\n";

        // Verificar estructura
        $stmt = $pdo->query("DESCRIBE cupones");
        $columns = $stmt->fetchAll(PDO::FETCH_COLUMN);

        echo "\nColumnas encontradas:\n";
        foreach ($columns as $column) {
            echo "  - $column\n";
        }

        // Contar registros
        $stmt = $pdo->query("SELECT COUNT(*) FROM cupones");
        $count = $stmt->fetchColumn();

        echo "\nTotal de cupones en la base de datos: $count\n";

        if ($count > 0) {
            // Mostrar estadísticas
            $stmt = $pdo->query("SELECT COUNT(*) FROM cupones WHERE activo = 1 AND usado = 0 AND fecha_expiracion > NOW()");
            $activos = $stmt->fetchColumn();

            $stmt = $pdo->query("SELECT COUNT(*) FROM cupones WHERE usado = 1");
            $usados = $stmt->fetchColumn();

            echo "  - Activos: $activos\n";
            echo "  - Usados: $usados\n";
        }
    }

    echo "\n✓ Verificación completada.\n";

} catch (PDOException $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
    exit(1);
}
?>
