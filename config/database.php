<?php
// Configuración de conexión a la base de datos
// IMPORTANTE: Ajusta estos valores según tu configuración de hosting

// Configuración para desarrollo local (XAMPP) - ACTIVA
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'floreselnath');

// Configuración para producción (descomentar cuando se suba al hosting)
// define('DB_HOST', 's470.v2nets.com');
// define('DB_USER', 'admin');
// define('DB_PASS', 'admin.2025');
// define('DB_NAME', 'skycloud_floreselnath');
define('DB_CHARSET', 'utf8mb4');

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
        return $pdo;
    } catch (PDOException $e) {
        error_log("Error de conexión a base de datos: " . $e->getMessage());
        die("Error al conectar con la base de datos. Por favor, intenta más tarde.");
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
