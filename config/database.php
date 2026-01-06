<?php
/**
 * Configuración de conexión a la base de datos
 * Las credenciales se cargan desde variables de entorno (.env)
 * por seguridad y para facilitar el despliegue en diferentes ambientes
 */

// Cargar variables de entorno
require_once __DIR__ . '/env.php';
DotEnv::load(__DIR__ . '/..');

// Definir constantes desde variables de entorno
// Si no existen variables de entorno, usar valores por defecto (producción actual)
define('DB_HOST', DotEnv::get('DB_HOST', 's470.v2nets.com'));
define('DB_USER', DotEnv::get('DB_USER', 'skycloud_admin'));
define('DB_PASS', DotEnv::get('DB_PASS', 'admin.2025'));
define('DB_NAME', DotEnv::get('DB_NAME', 'skycloud_floreselnath'));
define('DB_CHARSET', DotEnv::get('DB_CHARSET', 'utf8mb4'));

// Crear conexión
function getDBConnection() {
    try {
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);

        // Establecer collation para evitar conflictos
        $pdo->exec("SET NAMES utf8mb4 COLLATE utf8mb4_0900_ai_ci");

        return $pdo;
    } catch (PDOException $e) {
        error_log("Error de conexión a base de datos: " . $e->getMessage());
        // Lanzar la excepción para que sea manejada por el código que llama
        throw $e;
    }
}

// Función auxiliar para obtener configuración
function getConfigValue($key, $default = '') {
    try {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("SELECT valor FROM configuracion WHERE clave = ?");
        $stmt->execute([$key]);
        $result = $stmt->fetch();
        return $result ? $result['valor'] : $default;
    } catch (PDOException $e) {
        error_log("Error al obtener configuración: " . $e->getMessage());
        return $default;
    }
}

// Función auxiliar para actualizar configuración
function setConfigValue($key, $value) {
    try {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("UPDATE configuracion SET valor = ? WHERE clave = ?");
        return $stmt->execute([$value, $key]);
    } catch (PDOException $e) {
        error_log("Error al actualizar configuración: " . $e->getMessage());
        return false;
    }
}
?>
