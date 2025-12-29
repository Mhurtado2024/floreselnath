<?php
/**
 * Cargador simple de variables de entorno desde archivo .env
 * No requiere dependencias externas
 */

class DotEnv {
    private static $loaded = false;

    /**
     * Carga las variables de entorno desde el archivo .env
     * @param string $path Ruta al directorio que contiene el archivo .env
     */
    public static function load($path) {
        if (self::$loaded) {
            return; // Ya está cargado
        }

        $filePath = rtrim($path, '/') . '/.env';

        if (!file_exists($filePath)) {
            // Si no existe .env, intentar cargar desde variables del servidor
            // Útil para hosting que configura variables de entorno directamente
            return;
        }

        if (!is_readable($filePath)) {
            throw new RuntimeException("El archivo .env no es legible: $filePath");
        }

        $lines = file($filePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

        foreach ($lines as $line) {
            // Ignorar comentarios
            if (strpos(trim($line), '#') === 0) {
                continue;
            }

            // Parsear línea KEY=VALUE
            if (strpos($line, '=') !== false) {
                list($name, $value) = explode('=', $line, 2);

                $name = trim($name);
                $value = trim($value);

                // Remover comillas si existen
                $value = trim($value, '"\'');

                // No sobrescribir si ya existe en $_ENV o $_SERVER
                if (!array_key_exists($name, $_ENV)) {
                    $_ENV[$name] = $value;
                }

                if (!array_key_exists($name, $_SERVER)) {
                    $_SERVER[$name] = $value;
                }

                // También usar putenv para compatibilidad
                putenv("$name=$value");
            }
        }

        self::$loaded = true;
    }

    /**
     * Obtiene el valor de una variable de entorno
     * @param string $key Nombre de la variable
     * @param mixed $default Valor por defecto si no existe
     * @return mixed
     */
    public static function get($key, $default = null) {
        // Buscar en $_ENV primero
        if (array_key_exists($key, $_ENV)) {
            return $_ENV[$key];
        }

        // Luego en $_SERVER
        if (array_key_exists($key, $_SERVER)) {
            return $_SERVER[$key];
        }

        // Finalmente usar getenv
        $value = getenv($key);
        if ($value !== false) {
            return $value;
        }

        return $default;
    }

    /**
     * Verifica si una variable de entorno existe
     * @param string $key Nombre de la variable
     * @return bool
     */
    public static function has($key) {
        return array_key_exists($key, $_ENV)
            || array_key_exists($key, $_SERVER)
            || getenv($key) !== false;
    }
}
?>
