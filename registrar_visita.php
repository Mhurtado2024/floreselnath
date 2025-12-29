<?php
// Archivo para registrar visitas automáticamente
// Incluir este archivo en las páginas principales para contabilizar visitas

require_once __DIR__ . '/config/database.php';

/**
 * Registra una visita en la base de datos
 * @param string $pagina Nombre o ruta de la página visitada
 */
function registrarVisita($pagina = '') {
    // Obtener datos del visitante
    $ip = obtenerIPReal();
    $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? '';
    $fecha = date('Y-m-d');

    // Si no se especifica página, usar la URL actual
    if (empty($pagina)) {
        $pagina = $_SERVER['REQUEST_URI'] ?? 'index';
    }

    try {
        $pdo = getDBConnection();

        // Verificar si ya existe una visita de esta IP en el día actual para evitar duplicados
        $stmt = $pdo->prepare("
            SELECT id FROM visitas
            WHERE ip_address = ? AND fecha = ? AND pagina = ?
            LIMIT 1
        ");
        $stmt->execute([$ip, $fecha, $pagina]);
        $result = $stmt->fetch();

        // Solo registrar si no existe una visita reciente de esta IP a esta página hoy
        if (!$result) {
            $stmt = $pdo->prepare("
                INSERT INTO visitas (fecha, ip_address, user_agent, pagina)
                VALUES (?, ?, ?, ?)
            ");
            $stmt->execute([$fecha, $ip, $userAgent, $pagina]);
        }

    } catch (Exception $e) {
        // Log silencioso, no interrumpir la carga de la página
        error_log("Error al registrar visita: " . $e->getMessage());
    }
}

/**
 * Obtiene la dirección IP real del visitante
 * Considera proxies y balanceadores de carga
 */
function obtenerIPReal() {
    $ip = '';

    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
        $ip = $_SERVER['HTTP_CLIENT_IP'];
    } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
    } else {
        $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    }

    // Si hay múltiples IPs (proxy), tomar la primera
    if (strpos($ip, ',') !== false) {
        $ip = trim(explode(',', $ip)[0]);
    }

    return $ip;
}

// Auto-ejecutar el registro si se incluye el archivo
// Puedes desactivar esto y llamar manualmente a registrarVisita() si prefieres
if (!defined('NO_AUTO_REGISTRO_VISITA')) {
    registrarVisita();
}
