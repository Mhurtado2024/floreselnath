<?php
/**
 * Sistema de Instalación Automática
 * Crea automáticamente todas las tablas y estructuras necesarias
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

try {
    $pdo = getDBConnection();
    $messages = [];
    $tablesCreated = [];

    // ============================================
    // 1. VERIFICAR Y CREAR TABLA tipos_producto
    // ============================================

    $stmt = $pdo->query("SHOW TABLES LIKE 'tipos_producto'");
    if ($stmt->rowCount() == 0) {
        // Crear tabla tipos_producto
        $pdo->exec("
            CREATE TABLE `tipos_producto` (
                `id` INT(11) NOT NULL AUTO_INCREMENT,
                `nombre` VARCHAR(100) NOT NULL,
                `descripcion` TEXT DEFAULT NULL,
                `slug` VARCHAR(100) NOT NULL,
                `orden` INT(11) NOT NULL DEFAULT 0,
                `activo` TINYINT(1) NOT NULL DEFAULT 1,
                `fecha_creacion` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                `fecha_actualizacion` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                PRIMARY KEY (`id`),
                UNIQUE KEY `slug` (`slug`),
                KEY `idx_activo` (`activo`),
                KEY `idx_orden` (`orden`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ");

        $messages[] = "Tabla 'tipos_producto' creada exitosamente";
        $tablesCreated[] = 'tipos_producto';

        // Insertar tipos iniciales
        $pdo->exec("
            INSERT INTO `tipos_producto` (`nombre`, `descripcion`, `slug`, `orden`, `activo`) VALUES
            ('Flores de Bach', 'Esencias florales para equilibrio emocional y bienestar', 'flores-de-bach', 1, 1),
            ('Cremas', 'Cremas naturales y productos de cuidado personal', 'cremas', 2, 1)
        ");

        $messages[] = "Tipos de producto iniciales insertados (Flores de Bach, Cremas)";
    } else {
        $messages[] = "Tabla 'tipos_producto' ya existe";
    }

    // ============================================
    // 2. VERIFICAR Y AGREGAR COLUMNA tipo_producto_id EN productos
    // ============================================

    $stmt = $pdo->query("SHOW COLUMNS FROM `productos` LIKE 'tipo_producto_id'");
    if ($stmt->rowCount() == 0) {
        // Agregar columna tipo_producto_id
        $pdo->exec("
            ALTER TABLE `productos`
            ADD COLUMN `tipo_producto_id` INT(11) DEFAULT NULL AFTER `id`,
            ADD KEY `idx_tipo_producto` (`tipo_producto_id`)
        ");

        $messages[] = "Columna 'tipo_producto_id' agregada a tabla 'productos'";

        // Agregar foreign key
        $pdo->exec("
            ALTER TABLE `productos`
            ADD CONSTRAINT `fk_productos_tipo`
                FOREIGN KEY (`tipo_producto_id`)
                REFERENCES `tipos_producto` (`id`)
                ON DELETE SET NULL
                ON UPDATE CASCADE
        ");

        $messages[] = "Foreign key 'fk_productos_tipo' creada";

        // Migrar productos existentes automáticamente
        $pdo->exec("
            UPDATE `productos` p
            JOIN `tipos_producto` tp ON tp.slug = 'flores-de-bach'
            SET p.tipo_producto_id = tp.id
            WHERE p.nombre LIKE '%Bach%'
               OR p.nombre LIKE '%Flores%'
               OR p.nombre LIKE '%Floral%'
               OR p.categoria LIKE '%Bach%'
               OR p.categoria LIKE '%Flores%'
        ");

        $pdo->exec("
            UPDATE `productos` p
            JOIN `tipos_producto` tp ON tp.slug = 'cremas'
            SET p.tipo_producto_id = tp.id
            WHERE (p.nombre LIKE '%Crema%' OR p.categoria LIKE '%Crema%')
              AND p.tipo_producto_id IS NULL
        ");

        $stmt = $pdo->query("SELECT COUNT(*) as total FROM productos WHERE tipo_producto_id IS NOT NULL");
        $migrated = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

        $messages[] = "Productos migrados automáticamente: {$migrated}";
    } else {
        $messages[] = "Columna 'tipo_producto_id' ya existe en tabla 'productos'";
    }

    // ============================================
    // 3. VERIFICAR Y CREAR DIRECTORIO DE BACKUPS
    // ============================================

    $backupDir = __DIR__ . '/../../backups';

    if (!is_dir($backupDir)) {
        if (mkdir($backupDir, 0755, true)) {
            $messages[] = "Directorio 'backups/' creado exitosamente";
        } else {
            $messages[] = "Advertencia: No se pudo crear directorio 'backups/'";
        }
    } else {
        $messages[] = "Directorio 'backups/' ya existe";
    }

    // Crear .htaccess de protección
    $htaccessPath = $backupDir . '/.htaccess';
    if (is_dir($backupDir) && !file_exists($htaccessPath)) {
        $htaccessContent = "# Protección del directorio de backups\n";
        $htaccessContent .= "Order Deny,Allow\n";
        $htaccessContent .= "Deny from all\n";

        if (file_put_contents($htaccessPath, $htaccessContent)) {
            $messages[] = "Archivo .htaccess de protección creado en backups/";
        }
    }

    // ============================================
    // 4. RESUMEN DE INSTALACIÓN
    // ============================================

    $stmt = $pdo->query("SELECT COUNT(*) as total FROM tipos_producto");
    $totalTipos = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

    $stmt = $pdo->query("
        SELECT COUNT(*) as total
        FROM productos
        WHERE tipo_producto_id IS NOT NULL
    ");
    $productosConTipo = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

    $stmt = $pdo->query("SELECT COUNT(*) as total FROM productos");
    $totalProductos = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

    echo json_encode([
        'success' => true,
        'message' => 'Sistema instalado y configurado correctamente',
        'details' => $messages,
        'tables_created' => $tablesCreated,
        'summary' => [
            'tipos_producto_total' => $totalTipos,
            'productos_total' => $totalProductos,
            'productos_con_tipo' => $productosConTipo,
            'productos_sin_tipo' => $totalProductos - $productosConTipo,
            'backup_dir_exists' => is_dir($backupDir),
            'backup_dir_writable' => is_dir($backupDir) && is_writable($backupDir)
        ]
    ]);

} catch (PDOException $e) {
    // Si hay error de foreign key ya existente, ignorarlo
    if (strpos($e->getMessage(), 'Duplicate key name') !== false ||
        strpos($e->getMessage(), 'fk_productos_tipo') !== false) {

        echo json_encode([
            'success' => true,
            'message' => 'Sistema ya estaba instalado',
            'details' => ['Foreign key ya existe - sistema previamente configurado']
        ]);
    } else {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'error' => $e->getMessage(),
            'details' => $messages
        ]);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage(),
        'details' => $messages
    ]);
}
