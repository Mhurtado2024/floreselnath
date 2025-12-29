<?php
require_once '../config/session.php';

// Verificar autenticación
if (!isset($_SESSION['admin_logged_in']) || !$_SESSION['admin_logged_in']) {
    header('Location: index.php');
    exit;
}

require_once '../config/database.php';

// Manejar acciones
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? null;
    $nombre = $_POST['nombre'] ?? '';
    $descripcion = $_POST['descripcion'] ?? '';
    $duracion = $_POST['duracion'] ?? '1 hora';
    $modalidad = $_POST['modalidad'] ?? 'Presencial o a distancia';
    $precio = floatval($_POST['precio'] ?? 0);
    $activo = isset($_POST['activo']) ? 1 : 0;
    $orden = intval($_POST['orden'] ?? 0);

    try {
        $pdo = getDBConnection();

        // Manejar imagen
        $imagen = $_POST['imagen_actual'] ?? '';
        if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
            $allowed = ['jpg', 'jpeg', 'png', 'webp'];
            $ext = strtolower(pathinfo($_FILES['imagen']['name'], PATHINFO_EXTENSION));

            if (in_array($ext, $allowed) && $_FILES['imagen']['size'] <= 2 * 1024 * 1024) {
                $uploadDir = '../img/';
                if (!file_exists($uploadDir)) {
                    mkdir($uploadDir, 0755, true);
                }
                $newFilename = 'terapia_' . time() . '.' . $ext;
                if (move_uploaded_file($_FILES['imagen']['tmp_name'], $uploadDir . $newFilename)) {
                    $imagen = 'img/' . $newFilename;
                    // Eliminar imagen anterior si existe
                    if ($id && $_POST['imagen_actual'] && file_exists('../' . $_POST['imagen_actual'])) {
                        unlink('../' . $_POST['imagen_actual']);
                    }
                }
            }
        }

        if ($id) {
            // Actualizar
            $stmt = $pdo->prepare("
                UPDATE terapias
                SET nombre = ?, descripcion = ?, imagen = ?, duracion = ?, modalidad = ?, precio = ?, activo = ?, orden = ?
                WHERE id = ?
            ");
            $stmt->execute([$nombre, $descripcion, $imagen, $duracion, $modalidad, $precio, $activo, $orden, $id]);
            $mensaje = "Terapia actualizada correctamente";
        } else {
            // Crear
            $stmt = $pdo->prepare("
                INSERT INTO terapias (nombre, descripcion, imagen, duracion, modalidad, precio, activo, orden)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([$nombre, $descripcion, $imagen, $duracion, $modalidad, $precio, $activo, $orden]);
            $mensaje = "Terapia creada correctamente";
        }
    } catch (Exception $e) {
        $error = "Error: " . $e->getMessage();
    }
}

// Eliminar
if (isset($_GET['eliminar'])) {
    try {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("SELECT imagen FROM terapias WHERE id = ?");
        $stmt->execute([$_GET['eliminar']]);
        $terapia = $stmt->fetch(PDO::FETCH_ASSOC);

        $stmt = $pdo->prepare("DELETE FROM terapias WHERE id = ?");
        $stmt->execute([$_GET['eliminar']]);

        if ($terapia && $terapia['imagen'] && file_exists('../' . $terapia['imagen'])) {
            unlink('../' . $terapia['imagen']);
        }

        $mensaje = "Terapia eliminada";
    } catch (Exception $e) {
        $error = "Error al eliminar: " . $e->getMessage();
    }
}

// Cargar terapias
try {
    $pdo = getDBConnection();
    $stmt = $pdo->query("SELECT * FROM terapias ORDER BY orden, nombre");
    $terapias = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $terapias = [];
    $error = "Error al cargar terapias: " . $e->getMessage();
}

// Cargar terapia para editar
$editando = null;
if (isset($_GET['editar'])) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM terapias WHERE id = ?");
        $stmt->execute([$_GET['editar']]);
        $editando = $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        $error = "Error al cargar terapia: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Terapias - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@700&display=swap" rel="stylesheet">
    <style>
        body { background: #f5f5f5; }
        .navbar-admin {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px 0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.2);
        }
        .navbar-title {
            font-family: 'Dancing Script', cursive;
            font-size: 2rem;
            margin: 0;
        }
        .card-terapia {
            background: white;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        }
        .img-terapia {
            width: 120px;
            height: 120px;
            object-fit: cover;
            border-radius: 10px;
        }
    </style>
</head>
<body>
    <nav class="navbar-admin">
        <div class="container-fluid">
            <div class="d-flex justify-content-between align-items-center w-100">
                <h1 class="navbar-title">TERAPIAS ELNATH - Gestión de Terapias</h1>
                <div>
                    <a href="index.php" class="btn btn-light me-2"><i class="bi bi-arrow-left"></i> Volver</a>
                    <a href="logout.php" class="btn btn-outline-light"><i class="bi bi-box-arrow-right"></i> Salir</a>
                </div>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <?php if (isset($mensaje)): ?>
            <div class="alert alert-success alert-dismissible">
                <?= $mensaje ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (isset($error)): ?>
            <div class="alert alert-danger alert-dismissible">
                <?= $error ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Formulario -->
        <div class="card-terapia mb-4">
            <h3><?= $editando ? 'Editar Terapia' : 'Nueva Terapia' ?></h3>
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?= $editando['id'] ?? '' ?>">
                <input type="hidden" name="imagen_actual" value="<?= $editando['imagen'] ?? '' ?>">

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nombre *</label>
                        <input type="text" name="nombre" class="form-control" value="<?= htmlspecialchars($editando['nombre'] ?? '') ?>" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Precio (CLP) *</label>
                        <input type="number" name="precio" class="form-control" value="<?= $editando['precio'] ?? '' ?>" required step="100">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Descripción *</label>
                    <textarea name="descripcion" class="form-control" rows="3" required><?= htmlspecialchars($editando['descripcion'] ?? '') ?></textarea>
                </div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Duración</label>
                        <input type="text" name="duracion" class="form-control" value="<?= htmlspecialchars($editando['duracion'] ?? '1 hora') ?>">
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Modalidad</label>
                        <input type="text" name="modalidad" class="form-control" value="<?= htmlspecialchars($editando['modalidad'] ?? 'Presencial o a distancia') ?>">
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Orden</label>
                        <input type="number" name="orden" class="form-control" value="<?= $editando['orden'] ?? 0 ?>">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Imagen</label>
                    <input type="file" name="imagen" class="form-control" accept="image/*">
                    <?php if ($editando && $editando['imagen']): ?>
                        <img src="../<?= $editando['imagen'] ?>" class="img-terapia mt-2">
                    <?php endif; ?>
                </div>

                <div class="mb-3">
                    <div class="form-check">
                        <input type="checkbox" name="activo" class="form-check-input" id="activo" <?= ($editando['activo'] ?? 1) ? 'checked' : '' ?>>
                        <label class="form-check-label" for="activo">Activa</label>
                    </div>
                </div>

                <button type="submit" class="btn btn-success"><i class="bi bi-save"></i> Guardar</button>
                <?php if ($editando): ?>
                    <a href="terapias_simple.php" class="btn btn-secondary">Cancelar</a>
                <?php endif; ?>
            </form>
        </div>

        <!-- Lista -->
        <div class="card-terapia">
            <h3>Terapias Registradas (<?= count($terapias) ?>)</h3>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Imagen</th>
                            <th>Nombre</th>
                            <th>Precio</th>
                            <th>Duración</th>
                            <th>Estado</th>
                            <th>Orden</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($terapias as $t): ?>
                            <tr>
                                <td><img src="../<?= $t['imagen'] ?>" class="img-terapia" style="width: 60px; height: 60px;"></td>
                                <td><strong><?= htmlspecialchars($t['nombre']) ?></strong><br><small><?= substr($t['descripcion'], 0, 60) ?>...</small></td>
                                <td><strong>$<?= number_format($t['precio'], 0, ',', '.') ?></strong></td>
                                <td><?= htmlspecialchars($t['duracion']) ?></td>
                                <td>
                                    <?php if ($t['activo']): ?>
                                        <span class="badge bg-success">Activa</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger">Inactiva</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= $t['orden'] ?></td>
                                <td>
                                    <a href="?editar=<?= $t['id'] ?>" class="btn btn-sm btn-primary"><i class="bi bi-pencil"></i></a>
                                    <a href="?eliminar=<?= $t['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Eliminar esta terapia?')"><i class="bi bi-trash"></i></a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
