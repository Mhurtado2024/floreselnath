<?php
/**
 * Autoloader para PHPMailer
 */

spl_autoload_register(function ($class) {
    // Prefijo del namespace de PHPMailer
    $prefix = 'PHPMailer\\PHPMailer\\';

    // Directorio base para el namespace
    $base_dir = __DIR__ . '/phpmailer/phpmailer/src/';

    // Verificar si la clase usa el namespace de PHPMailer
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        // No es una clase de PHPMailer, salir
        return;
    }

    // Obtener el nombre relativo de la clase
    $relative_class = substr($class, $len);

    // Reemplazar el separador de namespace con el separador de directorios
    // y agregar .php al final
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';

    // Si el archivo existe, cargarlo
    if (file_exists($file)) {
        require $file;
    }
});
