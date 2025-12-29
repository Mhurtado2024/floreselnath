<?php
require_once '../config/session.php';

// Verificar autenticación
if (!isset($_SESSION['admin_logged_in']) || !$_SESSION['admin_logged_in']) {
    header('Location: index.php');
    exit;
}

require_once '../config/database.php';

$mensaje = '';
$error = '';

// Manejar POST (Crear o Actualizar)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion'])) {
    try {
        $pdo = getDBConnection();

        $id = $_POST['id'] ?? null;
        $nombre = $_POST['nombre'] ?? '';
        $descripcion = $_POST['descripcion'] ?? '';
        $precio = floatval($_POST['precio'] ?? 0);
        $duracion = $_POST['duracion'] ?? '1 hora';
        $modalidad = $_POST['modalidad'] ?? 'Presencial o a distancia (coordinación Post-Pago)';
        $slug = $_POST['slug'] ?? '';
        $activo = isset($_POST['activo']) ? 1 : 0;
        $coordinacion = $_POST['coordinacion'] ?? 'Via WhatsApp';

        // Manejar imagen
        $imagen = $_POST['imagen_actual'] ?? '';
        if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
            $allowed = ['jpg', 'jpeg', 'png', 'webp'];
            $ext = strtolower(pathinfo($_FILES['imagen']['name'], PATHINFO_EXTENSION));

            if (in_array($ext, $allowed) && $_FILES['imagen']['size'] <= 2 * 1024 * 1024) {
                $uploadDir = '../img/carrusel/';
                if (!file_exists($uploadDir)) {
                    mkdir($uploadDir, 0755, true);
                }

                // Generar nombre de archivo desde el nombre de la terapia
                $nombreArchivo = strtolower(str_replace(' ', ' ', $nombre));
                $newFilename = $nombreArchivo . '.' . $ext;

                if (move_uploaded_file($_FILES['imagen']['tmp_name'], $uploadDir . $newFilename)) {
                    $imagen = 'img/carrusel/' . $newFilename;

                    // Eliminar imagen anterior si existe y es diferente
                    if ($id && $_POST['imagen_actual'] && $_POST['imagen_actual'] != $imagen && file_exists('../' . $_POST['imagen_actual'])) {
                        unlink('../' . $_POST['imagen_actual']);
                    }
                } else {
                    $error = 'Error al subir la imagen';
                }
            } else {
                $error = 'Formato de imagen no válido o tamaño excedido (máx 2MB)';
            }
        }

        if (!$error) {
            if ($id) {
                // Actualizar
                $stmt = $pdo->prepare("
                    UPDATE terapias
                    SET nombre = ?, descripcion = ?, precio = ?, duracion = ?, modalidad = ?,
                        imagen = ?, slug = ?, activo = ?, coordinacion = ?
                    WHERE id = ?
                ");
                $stmt->execute([$nombre, $descripcion, $precio, $duracion, $modalidad, $imagen, $slug, $activo, $coordinacion, $id]);
                $mensaje = 'Terapia actualizada correctamente';
            } else {
                // Crear
                $stmt = $pdo->prepare("
                    INSERT INTO terapias (nombre, descripcion, precio, duracion, modalidad, imagen, slug, activo, coordinacion)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
                ");
                $stmt->execute([$nombre, $descripcion, $precio, $duracion, $modalidad, $imagen, $slug, $activo, $coordinacion]);
                $mensaje = 'Terapia creada correctamente';
            }
        }
    } catch (Exception $e) {
        $error = 'Error: ' . $e->getMessage();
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

        // Eliminar imagen si existe
        if ($terapia && $terapia['imagen'] && file_exists('../' . $terapia['imagen'])) {
            unlink('../' . $terapia['imagen']);
        }

        $mensaje = 'Terapia eliminada correctamente';
    } catch (Exception $e) {
        $error = 'Error al eliminar: ' . $e->getMessage();
    }
}

// Cargar terapias
try {
    $pdo = getDBConnection();
    $stmt = $pdo->query("SELECT * FROM terapias ORDER BY id");
    $terapias = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $terapias = [];
    $error = 'Error al cargar terapias: ' . $e->getMessage();
}

// Cargar terapia para editar
$editando = null;
if (isset($_GET['editar'])) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM terapias WHERE id = ?");
        $stmt->execute([$_GET['editar']]);
        $editando = $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        $error = 'Error al cargar terapia: ' . $e->getMessage();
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
            padding: 25px;
            margin-bottom: 20px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        }
        .img-terapia {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 10px;
            border: 2px solid #ddd;
        }
        .img-preview {
            max-width: 200px;
            max-height: 200px;
            border-radius: 10px;
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <nav class="navbar-admin">
        <div class="container-fluid">
            <div class="d-flex justify-content-between align-items-center w-100">
                <h1 class="navbar-title">TERAPIAS ELNATH - Gestión de Terapias</h1>
                <div>
                    <a href="index.php" class="btn btn-light me-2">
                        <i class="bi bi-arrow-left"></i> Volver al Dashboard
                    </a>
                    <a href="logout.php" class="btn btn-outline-light">
                        <i class="bi bi-box-arrow-right"></i> Cerrar Sesión
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <?php if ($mensaje): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <i class="bi bi-check-circle"></i> <?= htmlspecialchars($mensaje) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="bi bi-exclamation-triangle"></i> <?= htmlspecialchars($error) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Formulario de Creación/Edición -->
        <div class="card-terapia">
            <h3 class="mb-4">
                <i class="bi bi-<?= $editando ? 'pencil-square' : 'plus-circle' ?>"></i>
                <?= $editando ? 'Editar Terapia' : 'Agregar Nueva Terapia' ?>
            </h3>

            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="accion" value="guardar">
                <input type="hidden" name="id" value="<?= $editando['id'] ?? '' ?>">
                <input type="hidden" name="imagen_actual" value="<?= $editando['imagen'] ?? '' ?>">

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Nombre de la Terapia *</label>
                        <input type="text" name="nombre" class="form-control"
                               value="<?= htmlspecialchars($editando['nombre'] ?? '') ?>"
                               required
                               onkeyup="generarSlug(this.value)">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Slug (URL amigable) *</label>
                        <input type="text" name="slug" id="slug" class="form-control"
                               value="<?= htmlspecialchars($editando['slug'] ?? '') ?>"
                               required>
                        <small class="text-muted">Solo letras minúsculas, números y guiones. Ejemplo: reiki, cruz-de-ankh</small>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Descripción *</label>
                    <textarea name="descripcion" class="form-control" rows="4" required><?= htmlspecialchars($editando['descripcion'] ?? '') ?></textarea>
                    <small class="text-muted">Descripción detallada de la terapia</small>
                </div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Precio (CLP) *</label>
                        <input type="number" name="precio" class="form-control"
                               value="<?= $editando['precio'] ?? '25000' ?>"
                               required step="1000" min="0">
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Duración</label>
                        <input type="text" name="duracion" class="form-control"
                               value="<?= htmlspecialchars($editando['duracion'] ?? '1 hora') ?>">
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Coordinación</label>
                        <input type="text" name="coordinacion" class="form-control"
                               value="<?= htmlspecialchars($editando['coordinacion'] ?? 'Via WhatsApp') ?>">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Modalidad</label>
                    <input type="text" name="modalidad" class="form-control"
                           value="<?= htmlspecialchars($editando['modalidad'] ?? 'Presencial o a distancia (coordinación Post-Pago)') ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Imagen de la Terapia</label>
                    <input type="file" name="imagen" class="form-control" accept="image/*" onchange="previewImage(this)">
                    <small class="text-muted">Formatos: JPG, PNG, WebP (máx. 2MB). Se guardará en img/carrusel/</small>

                    <?php if ($editando && $editando['imagen']): ?>
                        <div class="mt-2">
                            <p class="mb-1"><strong>Imagen actual:</strong></p>
                            <img src="../<?= htmlspecialchars($editando['imagen']) ?>" class="img-preview" alt="Imagen actual">
                            <p class="text-muted small mt-1"><?= htmlspecialchars($editando['imagen']) ?></p>
                        </div>
                    <?php endif; ?>

                    <div id="preview-container"></div>
                </div>

                <div class="mb-4">
                    <div class="form-check form-switch">
                        <input type="checkbox" name="activo" class="form-check-input" id="activo"
                               <?= ($editando['activo'] ?? 1) ? 'checked' : '' ?>>
                        <label class="form-check-label" for="activo">
                            <strong>Terapia Activa</strong> (visible en el sitio público)
                        </label>
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-success btn-lg">
                        <i class="bi bi-save"></i> Guardar Terapia
                    </button>
                    <?php if ($editando): ?>
                        <a href="terapias.php" class="btn btn-secondary btn-lg">
                            <i class="bi bi-x-circle"></i> Cancelar
                        </a>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <!-- Lista de Terapias -->
        <div class="card-terapia">
            <h3 class="mb-4">
                <i class="bi bi-list-ul"></i> Terapias Registradas
                <span class="badge bg-primary"><?= count($terapias) ?></span>
            </h3>

            <?php if (empty($terapias)): ?>
                <div class="alert alert-info">
                    <i class="bi bi-info-circle"></i> No hay terapias registradas. Agrega tu primera terapia usando el formulario de arriba.
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th width="80">ID</th>
                                <th width="100">Imagen</th>
                                <th>Nombre</th>
                                <th>Slug</th>
                                <th>Precio</th>
                                <th>Estado</th>
                                <th width="150">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($terapias as $t): ?>
                                <tr>
                                    <td><strong>#<?= $t['id'] ?></strong></td>
                                    <td>
                                        <?php if ($t['imagen']): ?>
                                            <img src="../<?= htmlspecialchars($t['imagen']) ?>" class="img-terapia" alt="<?= htmlspecialchars($t['nombre']) ?>">
                                        <?php else: ?>
                                            <div class="img-terapia bg-secondary d-flex align-items-center justify-content-center">
                                                <i class="bi bi-image text-white"></i>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <strong><?= htmlspecialchars($t['nombre']) ?></strong>
                                        <br>
                                        <small class="text-muted"><?= substr(htmlspecialchars($t['descripcion']), 0, 80) ?>...</small>
                                    </td>
                                    <td>
                                        <code><?= htmlspecialchars($t['slug']) ?></code>
                                    </td>
                                    <td>
                                        <strong class="text-success">$<?= number_format($t['precio'], 0, ',', '.') ?></strong>
                                    </td>
                                    <td>
                                        <?php if ($t['activo']): ?>
                                            <span class="badge bg-success"><i class="bi bi-check-circle"></i> Activa</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger"><i class="bi bi-x-circle"></i> Inactiva</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="?editar=<?= $t['id'] ?>" class="btn btn-sm btn-primary" title="Editar">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <a href="?eliminar=<?= $t['id'] ?>"
                                               class="btn btn-sm btn-danger"
                                               onclick="return confirm('¿Estás seguro de eliminar la terapia \'<?= htmlspecialchars($t['nombre']) ?>\'?\n\nEsta acción no se puede deshacer.')"
                                               title="Eliminar">
                                                <i class="bi bi-trash"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Generar slug automáticamente desde el nombre
        function generarSlug(nombre) {
            const slug = nombre
                .toLowerCase()
                .normalize('NFD')
                .replace(/[\u0300-\u036f]/g, '') // Remover acentos
                .replace(/[^a-z0-9]+/g, '-') // Reemplazar caracteres especiales con guión
                .replace(/(^-|-$)/g, ''); // Remover guiones al inicio y final

            document.getElementById('slug').value = slug;
        }

        // Previsualizar imagen antes de subir
        function previewImage(input) {
            const container = document.getElementById('preview-container');
            container.innerHTML = '';

            if (input.files && input.files[0]) {
                const file = input.files[0];

                // Validar tamaño
                if (file.size > 2 * 1024 * 1024) {
                    alert('La imagen es muy grande. El tamaño máximo es 2MB.');
                    input.value = '';
                    return;
                }

                const reader = new FileReader();
                reader.onload = function(e) {
                    container.innerHTML = `
                        <div class="mt-2">
                            <p class="mb-1"><strong>Vista previa:</strong></p>
                            <img src="${e.target.result}" class="img-preview" alt="Vista previa">
                        </div>
                    `;
                };
                reader.readAsDataURL(file);
            }
        }

        // Auto-scroll al formulario si estamos editando
        <?php if ($editando): ?>
        window.addEventListener('load', function() {
            document.querySelector('.card-terapia').scrollIntoView({ behavior: 'smooth', block: 'start' });
        });
        <?php endif; ?>
    </script>
</body>
</html>
