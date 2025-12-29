<?php
require_once '../config/session.php';
require_once '../config/database.php';

// Verificar que el usuario esté autenticado
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: index.php');
    exit;
}

$mensaje = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password_actual = $_POST['password_actual'] ?? '';
    $password_nueva = $_POST['password_nueva'] ?? '';
    $password_confirmar = $_POST['password_confirmar'] ?? '';

    // Validaciones
    if (empty($password_actual) || empty($password_nueva) || empty($password_confirmar)) {
        $error = 'Todos los campos son obligatorios';
    } elseif ($password_nueva !== $password_confirmar) {
        $error = 'Las contraseñas nuevas no coinciden';
    } elseif (strlen($password_nueva) < 12) {
        $error = 'La contraseña debe tener al menos 12 caracteres';
    } elseif (!preg_match('/[A-Z]/', $password_nueva)) {
        $error = 'La contraseña debe contener al menos una mayúscula';
    } elseif (!preg_match('/[a-z]/', $password_nueva)) {
        $error = 'La contraseña debe contener al menos una minúscula';
    } elseif (!preg_match('/[0-9]/', $password_nueva)) {
        $error = 'La contraseña debe contener al menos un número';
    } elseif (!preg_match('/[!@#$%^&*()_+\-=\[\]{};:,.<>?]/', $password_nueva)) {
        $error = 'La contraseña debe contener al menos un símbolo (!@#$%^&*()_+-=[]{}...)';
    } else {
        try {
            $pdo = getDBConnection();

            // Obtener usuario actual
            $stmt = $pdo->prepare("
                SELECT password_hash FROM usuarios_admin
                WHERE id = ?
            ");
            $stmt->execute([$_SESSION['admin_id']]);
            $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

            // Verificar contraseña actual
            if ($usuario && password_verify($password_actual, $usuario['password_hash'])) {
                // Hashear nueva contraseña
                $nuevo_hash = password_hash($password_nueva, PASSWORD_BCRYPT);

                // Actualizar en base de datos
                $stmtUpdate = $pdo->prepare("
                    UPDATE usuarios_admin
                    SET password_hash = ?
                    WHERE id = ?
                ");
                $stmtUpdate->execute([$nuevo_hash, $_SESSION['admin_id']]);

                $mensaje = 'Contraseña actualizada exitosamente';

            } else {
                $error = 'La contraseña actual es incorrecta';
            }

        } catch (PDOException $e) {
            error_log("Error al cambiar contraseña: " . $e->getMessage());
            $error = 'Error al actualizar la contraseña. Intenta nuevamente.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cambiar Contraseña - Terapias Elnath</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 40px 0;
        }
        .container {
            max-width: 600px;
        }
        .card {
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.3);
        }
        .password-requirements {
            font-size: 0.85rem;
            margin-top: 10px;
        }
        .requirement {
            color: #6c757d;
        }
        .requirement.valid {
            color: #28a745;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">
                    <i class="bi bi-key"></i> Cambiar Contraseña
                </h4>
            </div>
            <div class="card-body">
                <?php if ($mensaje): ?>
                    <div class="alert alert-success">
                        <i class="bi bi-check-circle"></i> <?php echo $mensaje; ?>
                    </div>
                <?php endif; ?>

                <?php if ($error): ?>
                    <div class="alert alert-danger">
                        <i class="bi bi-exclamation-triangle"></i> <?php echo $error; ?>
                    </div>
                <?php endif; ?>

                <form method="POST" id="formCambiarPassword">
                    <div class="mb-3">
                        <label class="form-label">Contraseña Actual</label>
                        <input type="password" name="password_actual" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nueva Contraseña</label>
                        <input type="password" name="password_nueva" id="password_nueva" class="form-control" required>

                        <div class="password-requirements">
                            <small class="text-muted">La contraseña debe cumplir:</small>
                            <ul class="mb-0">
                                <li class="requirement" id="req-length">Mínimo 12 caracteres</li>
                                <li class="requirement" id="req-uppercase">Al menos una mayúscula</li>
                                <li class="requirement" id="req-lowercase">Al menos una minúscula</li>
                                <li class="requirement" id="req-number">Al menos un número</li>
                                <li class="requirement" id="req-special">Al menos un símbolo (!@#$%...)</li>
                            </ul>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Confirmar Nueva Contraseña</label>
                        <input type="password" name="password_confirmar" id="password_confirmar" class="form-control" required>
                        <small id="match-message" class="text-muted"></small>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary" id="btnGuardar" disabled>
                            <i class="bi bi-save"></i> Guardar Nueva Contraseña
                        </button>
                        <a href="index.php" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Volver al Panel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Validación en tiempo real
        const passwordNueva = document.getElementById('password_nueva');
        const passwordConfirmar = document.getElementById('password_confirmar');
        const btnGuardar = document.getElementById('btnGuardar');
        const matchMessage = document.getElementById('match-message');

        function validarPassword() {
            const password = passwordNueva.value;

            // Validar requisitos
            const reqLength = password.length >= 12;
            const reqUppercase = /[A-Z]/.test(password);
            const reqLowercase = /[a-z]/.test(password);
            const reqNumber = /[0-9]/.test(password);
            const reqSpecial = /[!@#$%^&*()_+\-=\[\]{};:,.<>?]/.test(password);

            // Actualizar UI
            document.getElementById('req-length').className = reqLength ? 'requirement valid' : 'requirement';
            document.getElementById('req-uppercase').className = reqUppercase ? 'requirement valid' : 'requirement';
            document.getElementById('req-lowercase').className = reqLowercase ? 'requirement valid' : 'requirement';
            document.getElementById('req-number').className = reqNumber ? 'requirement valid' : 'requirement';
            document.getElementById('req-special').className = reqSpecial ? 'requirement valid' : 'requirement';

            // Validar coincidencia
            const match = passwordConfirmar.value && password === passwordConfirmar.value;

            if (passwordConfirmar.value) {
                if (match) {
                    matchMessage.textContent = '✓ Las contraseñas coinciden';
                    matchMessage.className = 'text-success';
                } else {
                    matchMessage.textContent = '✗ Las contraseñas no coinciden';
                    matchMessage.className = 'text-danger';
                }
            } else {
                matchMessage.textContent = '';
            }

            // Habilitar botón solo si todo es válido
            const todosRequisitos = reqLength && reqUppercase && reqLowercase && reqNumber && reqSpecial && match;
            btnGuardar.disabled = !todosRequisitos;
        }

        passwordNueva.addEventListener('input', validarPassword);
        passwordConfirmar.addEventListener('input', validarPassword);
    </script>
</body>
</html>
