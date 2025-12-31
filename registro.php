<?php
require_once 'config/session.php';

// Si ya está logueado, redirigir al inicio
if (isset($_SESSION['user_logged_in']) && $_SESSION['user_logged_in']) {
    header('Location: index');
    exit;
}

$page_title = 'Registrarse - Terapias Elnath';
$error = '';
$success = '';

// Procesar registro
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['register'])) {
    $nombre = trim($_POST['nombre'] ?? '');
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    $telefono = trim($_POST['telefono'] ?? '');
    $password = $_POST['password'] ?? '';
    $password_confirm = $_POST['password_confirm'] ?? '';
    $acepta_terminos = isset($_POST['acepta_terminos']);

    // Validaciones
    if (empty($nombre) || empty($email) || empty($password)) {
        $error = 'Por favor, completa todos los campos obligatorios.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Por favor, ingresa un email válido.';
    } elseif (strlen($password) < 6) {
        $error = 'La contraseña debe tener al menos 6 caracteres.';
    } elseif ($password !== $password_confirm) {
        $error = 'Las contraseñas no coinciden.';
    } elseif (!$acepta_terminos) {
        $error = 'Debes aceptar los términos y condiciones.';
    } else {
        try {
            require_once 'config/database.php';
            $pdo = getDBConnection();

            // Verificar si el email ya existe
            $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE email = ? LIMIT 1");
            $stmt->execute([$email]);

            if ($stmt->fetch()) {
                $error = 'Este email ya está registrado. <a href="login">Inicia sesión aquí</a>.';
            } else {
                // Crear usuario
                $password_hash = password_hash($password, PASSWORD_BCRYPT);

                $stmt = $pdo->prepare("
                    INSERT INTO usuarios (nombre, email, telefono, password, fecha_registro, activo)
                    VALUES (?, ?, ?, ?, NOW(), 1)
                ");

                if ($stmt->execute([$nombre, $email, $telefono, $password_hash])) {
                    $user_id = $pdo->lastInsertId();

                    // Crear cupón de bienvenida
                    require_once 'config/cupones.php';
                    $cupon = crearCuponBienvenida($user_id);

                    // Enviar email de bienvenida con cupón
                    if ($cupon) {
                        require_once 'config/email_cupones.php';
                        enviarEmailBienvenidaCupon(
                            $email,
                            $nombre,
                            $cupon['codigo'],
                            $cupon['descuento'],
                            $cupon['fecha_expiracion']
                        );
                    }

                    // Login automático después del registro
                    $_SESSION['user_logged_in'] = true;
                    $_SESSION['user_id'] = $user_id;
                    $_SESSION['user_name'] = $nombre;
                    $_SESSION['user_email'] = $email;

                    // Redirigir al inicio con mensaje de bienvenida
                    header('Location: index?registro=exitoso');
                    exit;
                } else {
                    $error = 'Error al crear la cuenta. Por favor, intenta nuevamente.';
                }
            }
        } catch (Exception $e) {
            $error = 'Error al procesar el registro. Por favor, intenta nuevamente.';
        }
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
        .register-container {
            min-height: 80vh;
            padding: 3rem 0;
        }
        .register-card {
            max-width: 600px;
            width: 100%;
        }
        .divider {
            display: flex;
            align-items: center;
            text-align: center;
            margin: 1.5rem 0;
        }
        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            border-bottom: 1px solid #dee2e6;
        }
        .divider span {
            padding: 0 1rem;
            color: #6c757d;
            font-weight: 500;
        }
        .btn-google {
            background: white;
            border: 1px solid #ddd;
            color: #333;
            font-weight: 600;
            padding: 0.7rem;
            transition: all 0.3s ease;
        }
        .btn-google:hover {
            background: #f8f9fa;
            border-color: #667eea;
            color: #667eea;
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(102, 126, 234, 0.2);
        }
        .btn-google img {
            width: 20px;
            height: 20px;
            margin-right: 0.5rem;
        }
        .password-strength {
            height: 5px;
            margin-top: 0.5rem;
            background: #e9ecef;
            border-radius: 3px;
            overflow: hidden;
        }
        .password-strength-bar {
            height: 100%;
            transition: all 0.3s ease;
            border-radius: 3px;
        }
    </style>
</head>
<body>

<?php include 'header.php'; ?>

<div class="register-container">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8">
                <div class="card register-card shadow-lg border-0 mx-auto">
                    <div class="card-header text-center py-4" style="background: linear-gradient(135deg, #4a5d23 0%, #6b8e23 100%);">
                        <h2 class="text-white mb-0">
                            <i class="bi bi-person-plus"></i> Crear Cuenta
                        </h2>
                    </div>
                    <div class="card-body p-4">

                        <?php if ($error): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="bi bi-exclamation-triangle"></i> <?= $error ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>

                        <!-- Registro con Google -->
                        <button class="btn btn-google w-100 mb-3" onclick="registerWithGoogle()">
                            <img src="https://www.google.com/favicon.ico" alt="Google">
                            Registrarse con Google
                        </button>

                        <div class="divider">
                            <span>O regístrate con tu email</span>
                        </div>

                        <!-- Formulario de registro -->
                        <form method="POST" action="" id="registerForm">
                            <div class="mb-3">
                                <label for="nombre" class="form-label">
                                    <i class="bi bi-person"></i> Nombre Completo <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control" id="nombre" name="nombre"
                                       placeholder="Tu nombre" required
                                       value="<?= htmlspecialchars($_POST['nombre'] ?? '') ?>">
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label">
                                    <i class="bi bi-envelope"></i> Correo Electrónico <span class="text-danger">*</span>
                                </label>
                                <input type="email" class="form-control" id="email" name="email"
                                       placeholder="tucorreo@ejemplo.com" required
                                       value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                            </div>

                            <div class="mb-3">
                                <label for="telefono" class="form-label">
                                    <i class="bi bi-phone"></i> Teléfono (opcional)
                                </label>
                                <input type="tel" class="form-control" id="telefono" name="telefono"
                                       placeholder="+56 9 1234 5678"
                                       value="<?= htmlspecialchars($_POST['telefono'] ?? '') ?>">
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label">
                                    <i class="bi bi-lock"></i> Contraseña <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <input type="password" class="form-control" id="password" name="password"
                                           placeholder="Mínimo 6 caracteres" required
                                           oninput="checkPasswordStrength()">
                                    <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('password')">
                                        <i class="bi bi-eye" id="toggleIcon1"></i>
                                    </button>
                                </div>
                                <div class="password-strength">
                                    <div class="password-strength-bar" id="strengthBar"></div>
                                </div>
                                <small id="strengthText" class="text-muted"></small>
                            </div>

                            <div class="mb-3">
                                <label for="password_confirm" class="form-label">
                                    <i class="bi bi-lock-fill"></i> Confirmar Contraseña <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <input type="password" class="form-control" id="password_confirm" name="password_confirm"
                                           placeholder="Repite tu contraseña" required>
                                    <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('password_confirm')">
                                        <i class="bi bi-eye" id="toggleIcon2"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="mb-3 form-check">
                                <input type="checkbox" class="form-check-input" id="acepta_terminos" name="acepta_terminos" required>
                                <label class="form-check-label" for="acepta_terminos">
                                    Acepto los <a href="terminos.php" target="_blank">Términos y Condiciones</a>
                                    y la <a href="politica-privacidad.php" target="_blank">Política de Privacidad</a>
                                </label>
                            </div>

                            <button type="submit" name="register" class="btn btn-success w-100 mb-3">
                                <i class="bi bi-person-plus"></i> Crear Cuenta
                            </button>
                        </form>

                        <hr class="my-4">

                        <div class="text-center">
                            <p class="mb-0">
                                ¿Ya tienes una cuenta?
                                <a href="login.php" class="fw-bold text-decoration-none">
                                    Inicia sesión aquí
                                </a>
                            </p>
                        </div>
                    </div>
                </div>

                <div class="text-center mt-3">
                    <a href="index.php" class="text-decoration-none">
                        <i class="bi bi-arrow-left"></i> Volver al inicio
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function togglePassword(fieldId) {
    const passwordInput = document.getElementById(fieldId);
    const iconId = fieldId === 'password' ? 'toggleIcon1' : 'toggleIcon2';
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

function checkPasswordStrength() {
    const password = document.getElementById('password').value;
    const strengthBar = document.getElementById('strengthBar');
    const strengthText = document.getElementById('strengthText');

    let strength = 0;
    let text = '';
    let color = '';

    if (password.length >= 6) strength++;
    if (password.length >= 10) strength++;
    if (/[a-z]/.test(password) && /[A-Z]/.test(password)) strength++;
    if (/\d/.test(password)) strength++;
    if (/[^a-zA-Z0-9]/.test(password)) strength++;

    switch(strength) {
        case 0:
        case 1:
            text = 'Muy débil';
            color = '#dc3545';
            break;
        case 2:
            text = 'Débil';
            color = '#fd7e14';
            break;
        case 3:
            text = 'Aceptable';
            color = '#ffc107';
            break;
        case 4:
            text = 'Fuerte';
            color = '#28a745';
            break;
        case 5:
            text = 'Muy fuerte';
            color = '#20c997';
            break;
    }

    strengthBar.style.width = (strength * 20) + '%';
    strengthBar.style.backgroundColor = color;
    strengthText.textContent = text;
    strengthText.style.color = color;
}

function registerWithGoogle() {
    // TODO: Implementar Google OAuth 2.0
    alert('Función de registro con Google próximamente. Por ahora usa el formulario de email.');

    // Cuando implementes Google OAuth, aquí irá el código:
    // window.location.href = 'auth/google-register.php';
}

// Validación en tiempo real
document.getElementById('registerForm').addEventListener('submit', function(e) {
    const password = document.getElementById('password').value;
    const passwordConfirm = document.getElementById('password_confirm').value;

    if (password !== passwordConfirm) {
        e.preventDefault();
        alert('Las contraseñas no coinciden.');
        return false;
    }

    if (password.length < 6) {
        e.preventDefault();
        alert('La contraseña debe tener al menos 6 caracteres.');
        return false;
    }
});
</script>

<?php include 'footer.php'; ?>
