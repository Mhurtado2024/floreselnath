<?php
/**
 * Script de Instalación Automática del Sistema de Backup
 * Crea el directorio de backups automáticamente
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
    $backupDir = __DIR__ . '/../../backups';
    $messages = [];
    $success = true;

    // Crear directorio de backups si no existe
    if (!is_dir($backupDir)) {
        if (mkdir($backupDir, 0755, true)) {
            $messages[] = "Directorio 'backups/' creado exitosamente";
        } else {
            throw new Exception("No se pudo crear el directorio 'backups/'. Verifica los permisos.");
        }
    } else {
        $messages[] = "Directorio 'backups/' ya existe";
    }

    // Verificar permisos de escritura
    if (!is_writable($backupDir)) {
        throw new Exception("El directorio 'backups/' no tiene permisos de escritura");
    } else {
        $messages[] = "Permisos de escritura verificados";
    }

    // Crear archivo .htaccess para proteger el directorio
    $htaccessPath = $backupDir . '/.htaccess';
    if (!file_exists($htaccessPath)) {
        $htaccessContent = "# Protección del directorio de backups\n";
        $htaccessContent .= "Order Deny,Allow\n";
        $htaccessContent .= "Deny from all\n";

        if (file_put_contents($htaccessPath, $htaccessContent)) {
            $messages[] = "Archivo .htaccess de protección creado";
        } else {
            $messages[] = "Advertencia: No se pudo crear .htaccess de protección";
        }
    } else {
        $messages[] = "Archivo .htaccess ya existe";
    }

    // Crear archivo README en el directorio
    $readmePath = $backupDir . '/README.txt';
    if (!file_exists($readmePath)) {
        $readmeContent = "DIRECTORIO DE BACKUPS - FloresElnath\n";
        $readmeContent .= "====================================\n\n";
        $readmeContent .= "Este directorio contiene los backups automáticos de la base de datos.\n\n";
        $readmeContent .= "IMPORTANTE:\n";
        $readmeContent .= "- NO eliminar archivos manualmente desde aquí\n";
        $readmeContent .= "- Usar el panel de administración para gestionar backups\n";
        $readmeContent .= "- Los archivos .sql contienen datos sensibles\n";
        $readmeContent .= "- Mantener este directorio protegido\n\n";
        $readmeContent .= "Generado automáticamente: " . date('Y-m-d H:i:s') . "\n";

        if (file_put_contents($readmePath, $readmeContent)) {
            $messages[] = "Archivo README.txt creado";
        }
    }

    echo json_encode([
        'success' => true,
        'message' => 'Sistema de backup configurado correctamente',
        'details' => $messages,
        'backup_dir' => $backupDir
    ]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
