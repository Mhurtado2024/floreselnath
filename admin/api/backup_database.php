<?php
/**
 * API para Backup Automático de Base de Datos
 * Genera respaldo completo: tablas, datos, procedimientos, vistas, triggers
 */

require_once '../../config/session.php';
require_once '../../config/database.php';

header('Content-Type: application/json');

// Verificar autenticación de administrador
if (!isset($_SESSION['admin_logged_in']) || !$_SESSION['admin_logged_in']) {
    http_response_code(401);
    echo json_encode(['success' => false, 'error' => 'No autorizado']);
    exit;
}

$accion = $_GET['accion'] ?? $_POST['accion'] ?? '';

try {
    $pdo = getDBConnection();

    switch ($accion) {
        case 'crear_backup':
            crearBackup($pdo);
            break;

        case 'crear_backup_db':
            crearBackupDatabase($pdo);
            break;

        case 'listar_backups':
            listarBackups();
            break;

        case 'listar_backups_db':
            listarBackupsDatabase($pdo);
            break;

        case 'descargar_backup':
            descargarBackup();
            break;

        case 'eliminar_backup':
            eliminarBackup();
            break;

        case 'eliminar_backup_db':
            eliminarBackupDatabase($pdo);
            break;

        default:
            throw new Exception('Acción no válida');
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}

/**
 * Crea un backup completo de la base de datos
 */
function crearBackup($pdo) {
    $dbName = 'skycloud_floreselnath';
    $backupDir = __DIR__ . '/../../backups';

    // Crear directorio de backups si no existe
    if (!is_dir($backupDir)) {
        mkdir($backupDir, 0755, true);
    }

    $timestamp = date('Y-m-d_H-i-s');
    $filename = "backup_{$dbName}_{$timestamp}.sql";
    $filepath = $backupDir . '/' . $filename;

    $sql = generateBackupSQL($pdo, $dbName);

    // Guardar archivo
    if (file_put_contents($filepath, $sql) === false) {
        throw new Exception('Error al guardar el archivo de backup');
    }

    $filesize = filesize($filepath);

    echo json_encode([
        'success' => true,
        'message' => 'Backup creado exitosamente',
        'filename' => $filename,
        'filepath' => $filepath,
        'size' => formatBytes($filesize),
        'timestamp' => $timestamp
    ]);
}

/**
 * Genera el SQL completo del backup
 */
function generateBackupSQL($pdo, $dbName) {
    $sql = "";

    // Header del backup
    $sql .= "-- ============================================\n";
    $sql .= "-- BACKUP AUTOMÁTICO DE BASE DE DATOS\n";
    $sql .= "-- Base de datos: {$dbName}\n";
    $sql .= "-- Fecha: " . date('Y-m-d H:i:s') . "\n";
    $sql .= "-- Generado automáticamente por FloresElnath\n";
    $sql .= "-- ============================================\n\n";

    $sql .= "SET FOREIGN_KEY_CHECKS = 0;\n";
    $sql .= "SET SQL_MODE = \"NO_AUTO_VALUE_ON_ZERO\";\n";
    $sql .= "SET AUTOCOMMIT = 0;\n";
    $sql .= "START TRANSACTION;\n";
    $sql .= "SET time_zone = \"+00:00\";\n\n";

    // Obtener todas las tablas
    $stmt = $pdo->query("SHOW TABLES FROM `{$dbName}`");
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);

    foreach ($tables as $table) {
        $sql .= backupTable($pdo, $dbName, $table);
    }

    // Backup de procedimientos almacenados
    $sql .= backupProcedures($pdo, $dbName);

    // Backup de funciones
    $sql .= backupFunctions($pdo, $dbName);

    // Backup de vistas
    $sql .= backupViews($pdo, $dbName);

    // Backup de triggers
    $sql .= backupTriggers($pdo, $dbName);

    // Footer
    $sql .= "\nCOMMIT;\n";
    $sql .= "SET FOREIGN_KEY_CHECKS = 1;\n";

    return $sql;
}

/**
 * Backup de una tabla específica
 */
function backupTable($pdo, $dbName, $table) {
    $sql = "\n-- ============================================\n";
    $sql .= "-- Tabla: {$table}\n";
    $sql .= "-- ============================================\n\n";

    // Estructura de la tabla
    $sql .= "DROP TABLE IF EXISTS `{$table}`;\n";

    $stmt = $pdo->query("SHOW CREATE TABLE `{$dbName}`.`{$table}`");
    $row = $stmt->fetch(PDO::FETCH_NUM);
    if ($row && isset($row[1])) {
        $sql .= $row[1] . ";\n\n";
    }

    // Datos de la tabla
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM `{$dbName}`.`{$table}`");
    $count = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

    if ($count > 0) {
        $sql .= "-- Datos de la tabla `{$table}` ({$count} registros)\n";

        $stmt = $pdo->query("SELECT * FROM `{$dbName}`.`{$table}`");

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $columns = array_keys($row);
            $values = array_map(function($val) use ($pdo) {
                if ($val === null) return 'NULL';
                return $pdo->quote($val);
            }, array_values($row));

            $sql .= "INSERT INTO `{$table}` (`" . implode('`, `', $columns) . "`) VALUES (" . implode(', ', $values) . ");\n";
        }

        $sql .= "\n";
    }

    return $sql;
}

/**
 * Backup de procedimientos almacenados
 */
function backupProcedures($pdo, $dbName) {
    $sql = "\n-- ============================================\n";
    $sql .= "-- PROCEDIMIENTOS ALMACENADOS\n";
    $sql .= "-- ============================================\n\n";

    $stmt = $pdo->query("
        SELECT ROUTINE_NAME
        FROM information_schema.ROUTINES
        WHERE ROUTINE_SCHEMA = '{$dbName}'
        AND ROUTINE_TYPE = 'PROCEDURE'
    ");

    $procedures = $stmt->fetchAll(PDO::FETCH_COLUMN);

    if (count($procedures) > 0) {
        $sql .= "DELIMITER $$\n\n";

        foreach ($procedures as $proc) {
            $sql .= "DROP PROCEDURE IF EXISTS `{$proc}`$$\n";

            $stmt = $pdo->query("SHOW CREATE PROCEDURE `{$dbName}`.`{$proc}`");
            $row = $stmt->fetch(PDO::FETCH_NUM);

            if ($row && isset($row[2])) {
                $createProc = $row[2];
                // Comentar DEFINER para evitar problemas de permisos al restaurar
                $createProc = str_replace('CREATE DEFINER=', 'CREATE /*DEFINER=', $createProc);
                $createProc = preg_replace('/CREATE DEFINER=`[^`]+`@`[^`]+`/', 'CREATE', $createProc);
                $sql .= $createProc . "$$\n\n";
            }
        }

        $sql .= "DELIMITER ;\n\n";
    }

    return $sql;
}

/**
 * Backup de funciones
 */
function backupFunctions($pdo, $dbName) {
    $sql = "\n-- ============================================\n";
    $sql .= "-- FUNCIONES\n";
    $sql .= "-- ============================================\n\n";

    $stmt = $pdo->query("
        SELECT ROUTINE_NAME
        FROM information_schema.ROUTINES
        WHERE ROUTINE_SCHEMA = '{$dbName}'
        AND ROUTINE_TYPE = 'FUNCTION'
    ");

    $functions = $stmt->fetchAll(PDO::FETCH_COLUMN);

    if (count($functions) > 0) {
        $sql .= "DELIMITER $$\n\n";

        foreach ($functions as $func) {
            $sql .= "DROP FUNCTION IF EXISTS `{$func}`$$\n";

            $stmt = $pdo->query("SHOW CREATE FUNCTION `{$dbName}`.`{$func}`");
            $row = $stmt->fetch(PDO::FETCH_NUM);

            if ($row && isset($row[2])) {
                $sql .= $row[2] . "$$\n\n";
            }
        }

        $sql .= "DELIMITER ;\n\n";
    }

    return $sql;
}

/**
 * Backup de vistas
 */
function backupViews($pdo, $dbName) {
    $sql = "\n-- ============================================\n";
    $sql .= "-- VISTAS\n";
    $sql .= "-- ============================================\n\n";

    $stmt = $pdo->query("
        SELECT TABLE_NAME
        FROM information_schema.VIEWS
        WHERE TABLE_SCHEMA = '{$dbName}'
    ");

    $views = $stmt->fetchAll(PDO::FETCH_COLUMN);

    foreach ($views as $view) {
        $sql .= "DROP VIEW IF EXISTS `{$view}`;\n";

        $stmt = $pdo->query("SHOW CREATE VIEW `{$dbName}`.`{$view}`");
        $row = $stmt->fetch(PDO::FETCH_NUM);

        if ($row && isset($row[1])) {
            $createView = $row[1];
            // Remover DEFINER para evitar problemas de permisos al restaurar
            $createView = preg_replace('/DEFINER=`[^`]+`@`[^`]+`\s+/', '', $createView);
            $sql .= $createView . ";\n\n";
        }
    }

    return $sql;
}

/**
 * Backup de triggers
 */
function backupTriggers($pdo, $dbName) {
    $sql = "\n-- ============================================\n";
    $sql .= "-- TRIGGERS\n";
    $sql .= "-- ============================================\n\n";

    $stmt = $pdo->query("
        SELECT TRIGGER_NAME, EVENT_OBJECT_TABLE
        FROM information_schema.TRIGGERS
        WHERE TRIGGER_SCHEMA = '{$dbName}'
    ");

    $triggers = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (count($triggers) > 0) {
        $sql .= "DELIMITER $$\n\n";

        foreach ($triggers as $trigger) {
            $triggerName = $trigger['TRIGGER_NAME'];

            $sql .= "DROP TRIGGER IF EXISTS `{$triggerName}`$$\n";

            $stmt = $pdo->query("SHOW CREATE TRIGGER `{$dbName}`.`{$triggerName}`");
            $row = $stmt->fetch(PDO::FETCH_NUM);

            if ($row && isset($row[2])) {
                $createTrigger = $row[2];
                // Remover DEFINER para evitar problemas de permisos al restaurar
                $createTrigger = preg_replace('/DEFINER=`[^`]+`@`[^`]+`\s+/', '', $createTrigger);
                $sql .= $createTrigger . "$$\n\n";
            }
        }

        $sql .= "DELIMITER ;\n\n";
    }

    return $sql;
}

/**
 * Lista todos los backups disponibles
 */
function listarBackups() {
    $backupDir = __DIR__ . '/../../backups';

    if (!is_dir($backupDir)) {
        echo json_encode(['success' => true, 'backups' => []]);
        return;
    }

    $files = glob($backupDir . '/backup_*.sql');
    $backups = [];

    foreach ($files as $file) {
        $backups[] = [
            'filename' => basename($file),
            'filepath' => $file,
            'size' => formatBytes(filesize($file)),
            'date' => date('Y-m-d H:i:s', filemtime($file)),
            'timestamp' => filemtime($file)
        ];
    }

    // Ordenar por fecha descendente
    usort($backups, function($a, $b) {
        return $b['timestamp'] - $a['timestamp'];
    });

    echo json_encode(['success' => true, 'backups' => $backups]);
}

/**
 * Descarga un backup
 */
function descargarBackup() {
    $filename = $_GET['filename'] ?? '';
    $backupDir = __DIR__ . '/../../backups';
    $filepath = $backupDir . '/' . basename($filename);

    if (!file_exists($filepath)) {
        throw new Exception('Archivo de backup no encontrado');
    }

    header('Content-Type: application/sql');
    header('Content-Disposition: attachment; filename="' . basename($filepath) . '"');
    header('Content-Length: ' . filesize($filepath));
    readfile($filepath);
    exit;
}

/**
 * Elimina un backup
 */
function eliminarBackup() {
    $input = json_decode(file_get_contents('php://input'), true);
    $filename = $input['filename'] ?? '';

    $backupDir = __DIR__ . '/../../backups';
    $filepath = $backupDir . '/' . basename($filename);

    if (!file_exists($filepath)) {
        throw new Exception('Archivo de backup no encontrado');
    }

    if (!unlink($filepath)) {
        throw new Exception('Error al eliminar el archivo de backup');
    }

    echo json_encode([
        'success' => true,
        'message' => 'Backup eliminado exitosamente'
    ]);
}

/**
 * Crea un backup como base de datos en MySQL
 */
function crearBackupDatabase($pdo) {
    $dbName = 'skycloud_floreselnath';
    $timestamp = date('Ymd_His');
    $backupDbName = "skycloud_floreselnath_backup_{$timestamp}";

    // Crear nueva base de datos
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$backupDbName}`
                DEFAULT CHARACTER SET utf8mb4
                COLLATE utf8mb4_unicode_ci");

    // Obtener todas las tablas de la BD original
    $stmt = $pdo->query("SHOW TABLES FROM `{$dbName}`");
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);

    $tablesCopied = 0;
    $totalRecords = 0;

    foreach ($tables as $table) {
        // Copiar estructura de la tabla
        $pdo->exec("CREATE TABLE `{$backupDbName}`.`{$table}`
                    LIKE `{$dbName}`.`{$table}`");

        // Copiar datos de la tabla
        $pdo->exec("INSERT INTO `{$backupDbName}`.`{$table}`
                    SELECT * FROM `{$dbName}`.`{$table}`");

        // Contar registros copiados
        $stmt = $pdo->query("SELECT COUNT(*) as total FROM `{$backupDbName}`.`{$table}`");
        $count = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
        $totalRecords += $count;
        $tablesCopied++;
    }

    echo json_encode([
        'success' => true,
        'message' => 'Base de datos de respaldo creada exitosamente',
        'database_name' => $backupDbName,
        'tables_copied' => $tablesCopied,
        'total_records' => $totalRecords,
        'timestamp' => $timestamp
    ]);
}

/**
 * Lista todas las bases de datos de backup
 */
function listarBackupsDatabase($pdo) {
    $stmt = $pdo->query("SHOW DATABASES LIKE 'skycloud_floreselnath_backup_%'");
    $databases = $stmt->fetchAll(PDO::FETCH_COLUMN);

    $backups = [];
    foreach ($databases as $dbName) {
        // Obtener información de cada base de datos
        $stmt = $pdo->query("
            SELECT
                COUNT(*) as tables,
                SUM(TABLE_ROWS) as records,
                ROUND(SUM(DATA_LENGTH + INDEX_LENGTH) / 1024 / 1024, 2) as size_mb
            FROM information_schema.TABLES
            WHERE TABLE_SCHEMA = '{$dbName}'
        ");
        $info = $stmt->fetch(PDO::FETCH_ASSOC);

        // Extraer timestamp del nombre
        preg_match('/_backup_(\d{8}_\d{6})$/', $dbName, $matches);
        $timestamp = $matches[1] ?? '';
        $fecha = '';
        if ($timestamp) {
            $fecha = substr($timestamp, 0, 4) . '-' . substr($timestamp, 4, 2) . '-' . substr($timestamp, 6, 2) . ' ' .
                     substr($timestamp, 9, 2) . ':' . substr($timestamp, 11, 2) . ':' . substr($timestamp, 13, 2);
        }

        $backups[] = [
            'database_name' => $dbName,
            'fecha' => $fecha,
            'tables' => $info['tables'],
            'records' => $info['records'],
            'size_mb' => $info['size_mb'],
            'timestamp' => $timestamp
        ];
    }

    // Ordenar por timestamp descendente
    usort($backups, function($a, $b) {
        return strcmp($b['timestamp'], $a['timestamp']);
    });

    echo json_encode([
        'success' => true,
        'backups' => $backups
    ]);
}

/**
 * Elimina una base de datos de backup
 */
function eliminarBackupDatabase($pdo) {
    $input = json_decode(file_get_contents('php://input'), true);
    $dbName = $input['database_name'] ?? '';

    // Validar que sea una base de datos de backup
    if (!preg_match('/^skycloud_floreselnath_backup_\d{8}_\d{6}$/', $dbName)) {
        throw new Exception('Nombre de base de datos no válido');
    }

    // Verificar que existe
    $stmt = $pdo->query("SHOW DATABASES LIKE '{$dbName}'");
    if ($stmt->rowCount() == 0) {
        throw new Exception('Base de datos de backup no encontrada');
    }

    // Eliminar base de datos
    $pdo->exec("DROP DATABASE `{$dbName}`");

    echo json_encode([
        'success' => true,
        'message' => 'Base de datos de respaldo eliminada exitosamente'
    ]);
}

/**
 * Formatea bytes a tamaño legible
 */
function formatBytes($bytes, $precision = 2) {
    $units = ['B', 'KB', 'MB', 'GB'];

    for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
        $bytes /= 1024;
    }

    return round($bytes, $precision) . ' ' . $units[$i];
}