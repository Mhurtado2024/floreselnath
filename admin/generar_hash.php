<?php
/**
 * Utilidad para generar hash de contraseñas
 * USO: Ejecutar desde línea de comandos o navegador
 *
 * Navegador: admin/generar_hash.php?password=MiPassword123!
 * Terminal: php admin/generar_hash.php
 */

// Si viene por GET (navegador)
if (isset($_GET['password'])) {
    $password = $_GET['password'];
    $hash = password_hash($password, PASSWORD_BCRYPT);

    echo "<!DOCTYPE html>";
    echo "<html><head><title>Generar Hash</title>";
    echo "<link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css' rel='stylesheet'>";
    echo "</head><body class='p-5'>";
    echo "<div class='container'>";
    echo "<h2>Hash Generado</h2>";
    echo "<div class='alert alert-info'>";
    echo "<strong>Contraseña:</strong> " . htmlspecialchars($password) . "<br>";
    echo "<strong>Hash:</strong> <code>" . $hash . "</code>";
    echo "</div>";
    echo "<h4>Query SQL para insertar usuario:</h4>";
    echo "<pre class='bg-light p-3 rounded'>";
    echo "INSERT INTO usuarios_admin (username, password_hash, nombre, email, activo) VALUES\n";
    echo "('admin', '" . $hash . "', 'Administrador', 'admin@terapiaselnath.cl', 1);";
    echo "</pre>";
    echo "<a href='?' class='btn btn-secondary'>Nueva Contraseña</a>";
    echo "</div></body></html>";
    exit;
}

// Si es ejecución por terminal
if (php_sapi_name() === 'cli') {
    echo "=== Generador de Hash de Contraseñas ===\n\n";
    echo "Ingresa la contraseña: ";
    $password = trim(fgets(STDIN));

    if (empty($password)) {
        echo "Error: La contraseña no puede estar vacía\n";
        exit(1);
    }

    $hash = password_hash($password, PASSWORD_BCRYPT);

    echo "\n--- Resultado ---\n";
    echo "Contraseña: " . $password . "\n";
    echo "Hash: " . $hash . "\n\n";
    echo "--- Query SQL ---\n";
    echo "INSERT INTO usuarios_admin (username, password_hash, nombre, email, activo) VALUES\n";
    echo "('admin', '" . $hash . "', 'Administrador', 'admin@terapiaselnath.cl', 1);\n";
    exit(0);
}

// Formulario HTML por defecto
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Generar Hash de Contraseña</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">Generar Hash de Contraseña</h4>
                    </div>
                    <div class="card-body">
                        <form method="GET">
                            <div class="mb-3">
                                <label class="form-label">Contraseña</label>
                                <input type="text" name="password" class="form-control" required
                                       placeholder="Ingresa la contraseña a hashear">
                                <small class="text-muted">
                                    Usa al menos 12 caracteres, mayúsculas, minúsculas, números y símbolos
                                </small>
                            </div>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-lock"></i> Generar Hash
                            </button>
                        </form>

                        <div class="alert alert-warning mt-4">
                            <strong>⚠️ Seguridad:</strong> Este archivo solo debe usarse en desarrollo.
                            Elimínalo o protégelo antes de ir a producción.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
