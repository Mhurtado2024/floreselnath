<?php
require_once 'config/session.php';
require_once 'config/database.php';

// Verificar que el usuario esté logueado
if (!isset($_SESSION['user_logged_in']) || !$_SESSION['user_logged_in']) {
    header('Location: login.php?redirect=mi-cuenta.php');
    exit;
}

$page_title = 'Mi Cuenta - Terapias Elnath';
$error = '';
$success = '';

$pdo = getDBConnection();
$user_id = $_SESSION['user_id'];

// Obtener datos del usuario
$stmt = $pdo->prepare("SELECT * FROM usuarios WHERE id = ? LIMIT 1");
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    header('Location: logout.php');
    exit;
}

// Procesar actualización de datos
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $nombre = trim($_POST['nombre'] ?? '');
    $telefono = trim($_POST['telefono'] ?? '');
    $direccion = trim($_POST['direccion'] ?? '');
    $comuna = trim($_POST['comuna'] ?? '');
    $region = trim($_POST['region'] ?? '');

    if (empty($nombre)) {
        $error = 'El nombre es obligatorio.';
    } else {
        $stmt = $pdo->prepare("
            UPDATE usuarios
            SET nombre = ?, telefono = ?, direccion = ?, comuna = ?, region = ?
            WHERE id = ?
        ");

        if ($stmt->execute([$nombre, $telefono, $direccion, $comuna, $region, $user_id])) {
            $_SESSION['user_name'] = $nombre;
            $success = 'Datos actualizados correctamente.';
            // Recargar datos
            $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE id = ? LIMIT 1");
            $stmt->execute([$user_id]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
        } else {
            $error = 'Error al actualizar los datos.';
        }
    }
}

// Procesar cambio de contraseña
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_password'])) {
    $current_password = $_POST['current_password'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    $new_password_confirm = $_POST['new_password_confirm'] ?? '';

    if (empty($current_password) || empty($new_password)) {
        $error = 'Completa todos los campos de contraseña.';
    } elseif (!password_verify($current_password, $user['password'])) {
        $error = 'La contraseña actual es incorrecta.';
    } elseif (strlen($new_password) < 6) {
        $error = 'La nueva contraseña debe tener al menos 6 caracteres.';
    } elseif ($new_password !== $new_password_confirm) {
        $error = 'Las contraseñas nuevas no coinciden.';
    } else {
        $password_hash = password_hash($new_password, PASSWORD_BCRYPT);
        $stmt = $pdo->prepare("UPDATE usuarios SET password = ? WHERE id = ?");

        if ($stmt->execute([$password_hash, $user_id])) {
            $success = 'Contraseña actualizada correctamente.';
        } else {
            $error = 'Error al actualizar la contraseña.';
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
</head>
<body>

<?php include 'header.php'; ?>

<div class="container my-5">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-3 mb-4">
            <div class="card">
                <div class="card-body text-center">
                    <div class="mb-3">
                        <i class="bi bi-person-circle" style="font-size: 5rem; color: #667eea;"></i>
                    </div>
                    <h5><?= htmlspecialchars($user['nombre']) ?></h5>
                    <p class="text-muted small"><?= htmlspecialchars($user['email']) ?></p>
                    <hr>
                    <ul class="list-unstyled text-start">
                        <li class="mb-2">
                            <a href="#datos" class="text-decoration-none">
                                <i class="bi bi-person"></i> Mis Datos
                            </a>
                        </li>
                        <li class="mb-2">
                            <a href="#password" class="text-decoration-none">
                                <i class="bi bi-lock"></i> Cambiar Contraseña
                            </a>
                        </li>
                        <li class="mb-2">
                            <a href="mis-pedidos.php" class="text-decoration-none">
                                <i class="bi bi-box"></i> Mis Pedidos
                            </a>
                        </li>
                        <li class="mb-2">
                            <a href="logout.php" class="text-decoration-none text-danger">
                                <i class="bi bi-box-arrow-right"></i> Cerrar Sesión
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Contenido principal -->
        <div class="col-md-9">
            <?php if ($error): ?>
                <div class="alert alert-danger alert-dismissible fade show">
                    <i class="bi bi-exclamation-triangle"></i> <?= htmlspecialchars($error) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="alert alert-success alert-dismissible fade show">
                    <i class="bi bi-check-circle"></i> <?= htmlspecialchars($success) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <!-- Datos personales -->
            <div class="card mb-4" id="datos">
                <div class="card-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                    <h5 class="text-white mb-0">
                        <i class="bi bi-person"></i> Datos Personales
                    </h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="nombre" class="form-label">Nombre Completo *</label>
                                <input type="text" class="form-control" id="nombre" name="nombre"
                                       value="<?= htmlspecialchars($user['nombre']) ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email"
                                       value="<?= htmlspecialchars($user['email']) ?>" disabled>
                                <small class="text-muted">El email no se puede modificar</small>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="telefono" class="form-label">Teléfono</label>
                                <input type="tel" class="form-control" id="telefono" name="telefono"
                                       value="<?= htmlspecialchars($user['telefono'] ?? '') ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="comuna" class="form-label">Comuna</label>
                                <input type="text" class="form-control" id="comuna" name="comuna"
                                       value="<?= htmlspecialchars($user['comuna'] ?? '') ?>">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="direccion" class="form-label">Dirección</label>
                            <input type="text" class="form-control" id="direccion" name="direccion"
                                   value="<?= htmlspecialchars($user['direccion'] ?? '') ?>">
                        </div>

                        <div class="mb-3">
                            <label for="region" class="form-label">Región</label>
                            <select class="form-select" id="region" name="region">
                                <option value="">Seleccionar región</option>
                                <option value="Región de Valparaíso" <?= ($user['region'] ?? '') === 'Región de Valparaíso' ? 'selected' : '' ?>>Región de Valparaíso</option>
                                <option value="Región Metropolitana" <?= ($user['region'] ?? '') === 'Región Metropolitana' ? 'selected' : '' ?>>Región Metropolitana</option>
                                <!-- Agregar más regiones según necesites -->
                            </select>
                        </div>

                        <button type="submit" name="update_profile" class="btn btn-primary">
                            <i class="bi bi-check-circle"></i> Guardar Cambios
                        </button>
                    </form>
                </div>
            </div>

            <!-- Cambiar contraseña -->
            <div class="card" id="password">
                <div class="card-header bg-warning">
                    <h5 class="mb-0">
                        <i class="bi bi-lock"></i> Cambiar Contraseña
                    </h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="">
                        <div class="mb-3">
                            <label for="current_password" class="form-label">Contraseña Actual *</label>
                            <input type="password" class="form-control" id="current_password" name="current_password" required>
                        </div>

                        <div class="mb-3">
                            <label for="new_password" class="form-label">Nueva Contraseña *</label>
                            <input type="password" class="form-control" id="new_password" name="new_password"
                                   minlength="6" required>
                            <small class="text-muted">Mínimo 6 caracteres</small>
                        </div>

                        <div class="mb-3">
                            <label for="new_password_confirm" class="form-label">Confirmar Nueva Contraseña *</label>
                            <input type="password" class="form-control" id="new_password_confirm" name="new_password_confirm" required>
                        </div>

                        <button type="submit" name="change_password" class="btn btn-warning">
                            <i class="bi bi-key"></i> Cambiar Contraseña
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
