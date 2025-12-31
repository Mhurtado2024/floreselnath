<?php
require_once 'config/session.php';
require_once 'config/database.php';

// Si ya está logueado, redirigir al inicio
if (isset($_SESSION['user_logged_in']) && $_SESSION['user_logged_in']) {
    header('Location: index');
    exit;
}

$page_title = 'Recuperar Contraseña - Terapias Elnath';
$error = '';
$success = '';
$step = isset($_GET['token']) ? 'reset' : 'request';
$token = $_GET['token'] ?? '';

// Paso 1: Solicitar recuperación de contraseña
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['request_reset'])) {
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);

    if (empty($email)) {
        $error = 'Por favor, ingresa tu correo electrónico.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Por favor, ingresa un correo electrónico válido.';
    } else {
        try {
            $pdo = getDBConnection();

            // Verificar si el email existe
            $stmt = $pdo->prepare("SELECT id, nombre FROM usuarios WHERE email = ? AND activo = 1 LIMIT 1");
            $stmt->execute([$email]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user) {
                // Generar token único
                $reset_token = bin2hex(random_bytes(32));
                $expires = date('Y-m-d H:i:s', strtotime('+1 hour'));

                // Guardar token en la base de datos
                $stmt = $pdo->prepare("
                    UPDATE usuarios
                    SET reset_token = ?, reset_token_expires = ?
                    WHERE id = ?
                ");
                $stmt->execute([$reset_token, $expires, $user['id']]);

                // Generar enlace de recuperación
                $reset_link = "http://" . $_SERVER['HTTP_HOST'] . "/floreselnath/recuperar-password?token=" . $reset_token;

                // Enviar email de recuperación
                require_once 'config/email_recovery.php';
                $email_enviado = enviarEmailRecuperacion($email, $user['nombre'], $reset_link);

                if ($email_enviado) {
                    $success = "Se ha enviado un enlace de recuperación a tu correo electrónico. Por favor, revisa tu bandeja de entrada y también la carpeta de spam.";

                    // En desarrollo local, mostrar también el enlace
                    if ($_SERVER['HTTP_HOST'] === 'localhost' || strpos($_SERVER['HTTP_HOST'], '127.0.0.1') !== false) {
                        $success .= "<br><br><small class='text-muted'><strong>MODO DESARROLLO:</strong> <a href='$reset_link' target='_blank'>Click aquí para recuperar</a></small>";
                    }
                } else {
                    $success = "Se ha enviado un enlace de recuperación si el correo existe en nuestro sistema.<br><br>
                               <small class='text-muted'><strong>DESARROLLO:</strong> <a href='$reset_link' target='_blank'>Click aquí para recuperar</a></small>";
                }
            } else {
                // Por seguridad, no revelamos si el email existe o no
                $success = "Si el correo existe en nuestro sistema, recibirás un enlace de recuperación.";
            }
        } catch (Exception $e) {
            $error = 'Error al procesar la solicitud. Por favor, intenta nuevamente.';
        }
    }
}

// Paso 2: Restablecer contraseña con token
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reset_password'])) {
    $token = $_POST['token'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    $new_password_confirm = $_POST['new_password_confirm'] ?? '';

    if (empty($token) || empty($new_password)) {
        $error = 'Todos los campos son obligatorios.';
    } elseif (strlen($new_password) < 6) {
        $error = 'La contraseña debe tener al menos 6 caracteres.';
    } elseif ($new_password !== $new_password_confirm) {
        $error = 'Las contraseñas no coinciden.';
    } else {
        try {
            $pdo = getDBConnection();

            // Verificar token válido y no expirado
            $stmt = $pdo->prepare("
                SELECT id, nombre, email
                FROM usuarios
                WHERE reset_token = ?
                AND reset_token_expires > NOW()
                AND activo = 1
                LIMIT 1
            ");
            $stmt->execute([$token]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user) {
                // Actualizar contraseña y limpiar token
                $password_hash = password_hash($new_password, PASSWORD_BCRYPT);
                $stmt = $pdo->prepare("
                    UPDATE usuarios
                    SET password = ?, reset_token = NULL, reset_token_expires = NULL
                    WHERE id = ?
                ");
                $stmt->execute([$password_hash, $user['id']]);

                // Login automático después de restablecer
                $_SESSION['user_logged_in'] = true;
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['nombre'];
                $_SESSION['user_email'] = $user['email'];

                header('Location: index?password_reset=exitoso');
                exit;
            } else {
                $error = 'El enlace de recuperación es inválido o ha expirado. Por favor, solicita uno nuevo.';
                $step = 'request'; // Volver al paso 1
            }
        } catch (Exception $e) {
            $error = 'Error al restablecer la contraseña. Por favor, intenta nuevamente.';
        }
    }
}

// Si hay token en la URL, verificar que sea válido
if ($step === 'reset' && !empty($token)) {
    try {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("
            SELECT id FROM usuarios
            WHERE reset_token = ?
            AND reset_token_expires > NOW()
            AND activo = 1
            LIMIT 1
        ");
        $stmt->execute([$token]);

        if (!$stmt->fetch()) {
            $error = 'El enlace de recuperación es inválido o ha expirado.';
            $step = 'request';
        }
    } catch (Exception $e) {
        $error = 'Error al validar el token.';
        $step = 'request';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page_title ?></title>
    <link rel="icon" type="image/png" href="img/logo3.png"/>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="css/global/header.css">
    <link rel="stylesheet" href="css/global/styles.css">
    <style>
        .recovery-container {
            min-height: 80vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .recovery-card {
            max-width: 500px;
            width: 100%;
        }
        .password-strength {
            height: 5px;
            margin-top: 0.5rem;
            border-radius: 3px;
            background: #e9ecef;
        }
        .password-strength.weak { background: #dc3545; }
        .password-strength.medium { background: #ffc107; }
        .password-strength.strong { background: #28a745; }
    </style>
</head>
<body>

<?php include 'header.php'; ?>

<div class="recovery-container">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-5 col-md-7">
                <div class="card recovery-card shadow-lg border-0">
                    <div class="card-header text-center py-4" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                        <h2 class="text-white mb-0">
                            <i class="bi bi-key"></i>
                            <?= $step === 'request' ? 'Recuperar Contraseña' : 'Nueva Contraseña' ?>
                        </h2>
                    </div>
                    <div class="card-body p-4">

                        <?php if ($error): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="bi bi-exclamation-triangle"></i> <?= $error ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>

                        <?php if ($success): ?>
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="bi bi-check-circle"></i> <?= $success ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>

                        <?php if ($step === 'request'): ?>
                            <!-- Paso 1: Solicitar recuperación -->
                            <p class="text-muted mb-4">
                                Ingresa tu correo electrónico y te enviaremos un enlace para restablecer tu contraseña.
                            </p>

                            <form method="POST" action="">
                                <div class="mb-3">
                                    <label for="email" class="form-label">
                                        <i class="bi bi-envelope"></i> Correo Electrónico
                                    </label>
                                    <input type="email" class="form-control" id="email" name="email"
                                           placeholder="tucorreo@ejemplo.com" required
                                           value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                                </div>

                                <button type="submit" name="request_reset" class="btn btn-primary w-100 mb-3">
                                    <i class="bi bi-send"></i> Enviar Enlace de Recuperación
                                </button>

                                <div class="text-center">
                                    <a href="login" class="text-decoration-none">
                                        <i class="bi bi-arrow-left"></i> Volver a Iniciar Sesión
                                    </a>
                                </div>
                            </form>

                        <?php else: ?>
                            <!-- Paso 2: Restablecer contraseña -->
                            <p class="text-muted mb-4">
                                Ingresa tu nueva contraseña.
                            </p>

                            <form method="POST" action="" id="resetForm">
                                <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">

                                <div class="mb-3">
                                    <label for="new_password" class="form-label">
                                        <i class="bi bi-lock"></i> Nueva Contraseña
                                    </label>
                                    <div class="input-group">
                                        <input type="password" class="form-control" id="new_password" name="new_password"
                                               placeholder="Mínimo 6 caracteres" required>
                                        <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('new_password', 'toggleIcon1')">
                                            <i class="bi bi-eye" id="toggleIcon1"></i>
                                        </button>
                                    </div>
                                    <div class="password-strength" id="passwordStrength"></div>
                                    <small class="text-muted" id="strengthText"></small>
                                </div>

                                <div class="mb-3">
                                    <label for="new_password_confirm" class="form-label">
                                        <i class="bi bi-lock-fill"></i> Confirmar Nueva Contraseña
                                    </label>
                                    <div class="input-group">
                                        <input type="password" class="form-control" id="new_password_confirm" name="new_password_confirm"
                                               placeholder="Repite tu contraseña" required>
                                        <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('new_password_confirm', 'toggleIcon2')">
                                            <i class="bi bi-eye" id="toggleIcon2"></i>
                                        </button>
                                    </div>
                                </div>

                                <button type="submit" name="reset_password" class="btn btn-primary w-100 mb-3">
                                    <i class="bi bi-check-circle"></i> Restablecer Contraseña
                                </button>

                                <div class="text-center">
                                    <a href="login" class="text-decoration-none">
                                        <i class="bi bi-arrow-left"></i> Volver a Iniciar Sesión
                                    </a>
                                </div>
                            </form>
                        <?php endif; ?>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function togglePassword(inputId, iconId) {
    const passwordInput = document.getElementById(inputId);
    const toggleIcon = document.getElementById(iconId);

    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        toggleIcon.classList.remove('bi-eye');
        toggleIcon.classList.add('bi-eye-slash');
    } else {
        passwordInput.type = 'password';
        toggleIcon.classList.remove('bi-eye-slash');
        toggleIcon.classList.add('bi-eye');
    }
}

// Validador de fortaleza de contraseña
const passwordInput = document.getElementById('new_password');
if (passwordInput) {
    passwordInput.addEventListener('input', function() {
        const password = this.value;
        const strengthBar = document.getElementById('passwordStrength');
        const strengthText = document.getElementById('strengthText');

        let strength = 0;
        if (password.length >= 6) strength++;
        if (password.length >= 8) strength++;
        if (/[a-z]/.test(password) && /[A-Z]/.test(password)) strength++;
        if (/\d/.test(password)) strength++;
        if (/[^a-zA-Z0-9]/.test(password)) strength++;

        strengthBar.className = 'password-strength';
        if (strength <= 2) {
            strengthBar.classList.add('weak');
            strengthText.textContent = 'Contraseña débil';
            strengthText.className = 'text-danger small';
        } else if (strength <= 4) {
            strengthBar.classList.add('medium');
            strengthText.textContent = 'Contraseña media';
            strengthText.className = 'text-warning small';
        } else {
            strengthBar.classList.add('strong');
            strengthText.textContent = 'Contraseña fuerte';
            strengthText.className = 'text-success small';
        }
    });
}

// Validar que las contraseñas coincidan
const form = document.getElementById('resetForm');
if (form) {
    form.addEventListener('submit', function(e) {
        const pass1 = document.getElementById('new_password').value;
        const pass2 = document.getElementById('new_password_confirm').value;

        if (pass1 !== pass2) {
            e.preventDefault();
            alert('Las contraseñas no coinciden');
        }
    });
}
</script>

<?php include 'footer.php'; ?>
