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
        $slug = $_POST['slug'] ?? '';
        $emoji = $_POST['emoji'] ?? '';
        $subtitulo = $_POST['subtitulo'] ?? '';

        // Procesar modalidad (select o custom)
        $modalidad_select = $_POST['modalidad_select'] ?? '';
        if ($modalidad_select === 'otra') {
            $modalidad = $_POST['modalidad_custom'] ?? '';
        } else {
            $modalidad = $modalidad_select;
        }

        $descripcion_que_es = $_POST['descripcion_que_es'] ?? '';
        $significado_rei = $_POST['significado_rei'] ?? '';
        $significado_ki = $_POST['significado_ki'] ?? '';
        $significado_reiki = $_POST['significado_reiki'] ?? '';
        $precio_presencial = floatval($_POST['precio_presencial'] ?? 0);
        $precio_online = floatval($_POST['precio_online'] ?? 0);
        $horario_presencial = $_POST['horario_presencial'] ?? '';
        $horario_online = $_POST['horario_online'] ?? '';
        $ubicacion = $_POST['ubicacion'] ?? '';
        $web = $_POST['web'] ?? '';
        $activo = isset($_POST['activo']) ? 1 : 0;

        // Procesar beneficios (textarea → JSON array)
        $beneficios_raw = $_POST['beneficios'] ?? '';
        $beneficios_array = array_filter(array_map('trim', explode("\n", $beneficios_raw)));
        $beneficios = json_encode($beneficios_array, JSON_UNESCAPED_UNICODE);

        // Procesar incluye (textarea → JSON array)
        $incluye_raw = $_POST['incluye'] ?? '';
        $incluye_array = array_filter(array_map('trim', explode("\n", $incluye_raw)));
        $incluye = json_encode($incluye_array, JSON_UNESCAPED_UNICODE);

        // Procesar significados (campos dinámicos → JSON array)
        $significados = [];
        if (isset($_POST['significado_titulo'])) {
            for ($i = 0; $i < count($_POST['significado_titulo']); $i++) {
                if (!empty($_POST['significado_titulo'][$i])) {
                    $significados[] = [
                        'titulo' => $_POST['significado_titulo'][$i],
                        'descripcion' => $_POST['significado_descripcion'][$i] ?? ''
                    ];
                }
            }
        }
        $significados_json = json_encode($significados, JSON_UNESCAPED_UNICODE);

        // Procesar niveles (campos dinámicos → JSON array)
        $niveles = [];
        if (isset($_POST['nivel_titulo'])) {
            for ($i = 0; $i < count($_POST['nivel_titulo']); $i++) {
                if (!empty($_POST['nivel_titulo'][$i])) {
                    $niveles[] = [
                        'titulo' => $_POST['nivel_titulo'][$i],
                        'descripcion' => $_POST['nivel_descripcion'][$i] ?? ''
                    ];
                }
            }
        }
        $niveles_json = json_encode($niveles, JSON_UNESCAPED_UNICODE);

        // Manejar imágenes del carrusel
        $imagenes = json_decode($_POST['imagenes_actuales'] ?? '[]', true);

        // Procesar nuevas imágenes
        if (isset($_FILES['imagenes']) && !empty($_FILES['imagenes']['name'][0])) {
            $allowed = ['jpg', 'jpeg', 'png', 'webp'];
            $uploadDir = '../img/talleres/';

            // Crear directorio específico del taller
            $tallerDir = $uploadDir . strtolower(str_replace(' ', '-', $nombre)) . '/';
            if (!file_exists($tallerDir)) {
                mkdir($tallerDir, 0755, true);
            }

            foreach ($_FILES['imagenes']['tmp_name'] as $key => $tmp_name) {
                if ($_FILES['imagenes']['error'][$key] === UPLOAD_ERR_OK) {
                    $ext = strtolower(pathinfo($_FILES['imagenes']['name'][$key], PATHINFO_EXTENSION));

                    if (in_array($ext, $allowed) && $_FILES['imagenes']['size'][$key] <= 2 * 1024 * 1024) {
                        $newFilename = time() . '_' . $key . '.' . $ext;

                        if (move_uploaded_file($tmp_name, $tallerDir . $newFilename)) {
                            $imagenes[] = 'img/talleres/' . strtolower(str_replace(' ', '-', $nombre)) . '/' . $newFilename;
                        }
                    }
                }
            }
        }
        $imagenes_json = json_encode($imagenes, JSON_UNESCAPED_UNICODE);

        if (!$error) {
            if ($id) {
                // Actualizar
                $stmt = $pdo->prepare("
                    UPDATE talleres
                    SET nombre = ?, slug = ?, emoji = ?, subtitulo = ?, modalidad = ?,
                        descripcion_que_es = ?, significados = ?,
                        beneficios = ?, niveles = ?,
                        precio_presencial = ?, precio_online = ?,
                        horario_presencial = ?, horario_online = ?,
                        incluye = ?, ubicacion = ?, web = ?, imagenes = ?, activo = ?
                    WHERE id = ?
                ");
                $stmt->execute([
                    $nombre, $slug, $emoji, $subtitulo, $modalidad,
                    $descripcion_que_es, $significados_json,
                    $beneficios, $niveles_json,
                    $precio_presencial, $precio_online,
                    $horario_presencial, $horario_online,
                    $incluye, $ubicacion, $web, $imagenes_json, $activo,
                    $id
                ]);
                $mensaje = 'Taller actualizado correctamente';
            } else {
                // Crear
                $stmt = $pdo->prepare("
                    INSERT INTO talleres (
                        nombre, slug, emoji, subtitulo, modalidad,
                        descripcion_que_es, significados,
                        beneficios, niveles,
                        precio_presencial, precio_online,
                        horario_presencial, horario_online,
                        incluye, ubicacion, web, imagenes, activo
                    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                ");
                $stmt->execute([
                    $nombre, $slug, $emoji, $subtitulo, $modalidad,
                    $descripcion_que_es, $significados_json,
                    $beneficios, $niveles_json,
                    $precio_presencial, $precio_online,
                    $horario_presencial, $horario_online,
                    $incluye, $ubicacion, $web, $imagenes_json, $activo
                ]);
                $mensaje = 'Taller creado correctamente';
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
        $stmt = $pdo->prepare("SELECT imagenes FROM talleres WHERE id = ?");
        $stmt->execute([$_GET['eliminar']]);
        $taller = $stmt->fetch(PDO::FETCH_ASSOC);

        $stmt = $pdo->prepare("DELETE FROM talleres WHERE id = ?");
        $stmt->execute([$_GET['eliminar']]);

        // Eliminar imágenes si existen
        if ($taller && $taller['imagenes']) {
            $imagenes = json_decode($taller['imagenes'], true);
            foreach ($imagenes as $img) {
                if (file_exists('../' . $img)) {
                    unlink('../' . $img);
                }
            }
        }

        $mensaje = 'Taller eliminado correctamente';
    } catch (Exception $e) {
        $error = 'Error al eliminar: ' . $e->getMessage();
    }
}

// Obtener taller para editar
$tallerEditar = null;
if (isset($_GET['editar'])) {
    try {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("SELECT * FROM talleres WHERE id = ?");
        $stmt->execute([$_GET['editar']]);
        $tallerEditar = $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        $error = 'Error al cargar taller: ' . $e->getMessage();
    }
}

// Listar todos los talleres
try {
    $pdo = getDBConnection();
    $stmt = $pdo->query("SELECT * FROM talleres ORDER BY fecha_creacion DESC");
    $talleres = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $error = 'Error al cargar talleres: ' . $e->getMessage();
    $talleres = [];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administración de Talleres - Admin Elnath</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .admin-header {
            background: linear-gradient(135deg, #4a5d23 0%, #6b8e23 100%);
            color: white;
            padding: 20px 0;
            margin-bottom: 30px;
        }
        .card {
            border: none;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        .nivel-item {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 10px;
            border-left: 3px solid #667eea;
        }
        .btn-add-nivel {
            background: #667eea;
            color: white;
        }
        .imagen-preview {
            max-width: 200px;
            margin: 10px;
            border-radius: 8px;
        }
    </style>
</head>
<body>

<div class="admin-header">
    <div class="container">
        <h1><i class="bi bi-clipboard-check"></i> Administración de Talleres</h1>
        <a href="index.php" class="btn btn-light btn-sm"><i class="bi bi-arrow-left"></i> Volver al Panel</a>
    </div>
</div>

<div class="container">
    <?php if ($mensaje): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?= htmlspecialchars($mensaje) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <?= htmlspecialchars($error) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Formulario Crear/Editar -->
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">
                <i class="bi bi-<?= $tallerEditar ? 'pencil' : 'plus-circle' ?>"></i>
                <?= $tallerEditar ? 'Editar Taller' : 'Crear Nuevo Taller' ?>
            </h5>
        </div>
        <div class="card-body">
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="accion" value="<?= $tallerEditar ? 'actualizar' : 'crear' ?>">
                <input type="hidden" name="id" value="<?= $tallerEditar['id'] ?? '' ?>">
                <input type="hidden" name="imagenes_actuales" value='<?= $tallerEditar['imagenes'] ?? '[]' ?>'>

                <div class="row">
                    <!-- Información Básica -->
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Nombre del Taller *</label>
                            <input type="text" class="form-control" name="nombre"
                                   value="<?= htmlspecialchars($tallerEditar['nombre'] ?? '') ?>"
                                   required onkeyup="generarSlug(this.value)">
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="mb-3">
                            <label class="form-label">Slug (URL amigable) *</label>
                            <input type="text" class="form-control" name="slug" id="slug"
                                   value="<?= htmlspecialchars($tallerEditar['slug'] ?? '') ?>" required>
                            <small class="text-muted">Solo letras, números y guiones. Ejemplo: reiki-karuna</small>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="mb-3">
                            <label class="form-label">Emoji</label>
                            <input type="text" class="form-control" name="emoji"
                                   value="<?= htmlspecialchars($tallerEditar['emoji'] ?? '') ?>"
                                   placeholder="🕉️">
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Subtítulo</label>
                            <input type="text" class="form-control" name="subtitulo"
                                   value="<?= htmlspecialchars($tallerEditar['subtitulo'] ?? '') ?>"
                                   placeholder="Ej: Reiki compasivo o del amor">
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Modalidad</label>
                            <select class="form-control" name="modalidad_select" id="modalidad_select" onchange="toggleModalidadCustom()">
                                <option value="">-- Seleccionar modalidad --</option>
                                <option value="Presencial" <?= ($tallerEditar['modalidad'] ?? '') == 'Presencial' ? 'selected' : '' ?>>Presencial</option>
                                <option value="Online" <?= ($tallerEditar['modalidad'] ?? '') == 'Online' ? 'selected' : '' ?>>Online</option>
                                <option value="Presencial / Online" <?= ($tallerEditar['modalidad'] ?? '') == 'Presencial / Online' ? 'selected' : '' ?>>Presencial / Online</option>
                                <option value="Presencial / Online - Personalizado" <?= ($tallerEditar['modalidad'] ?? '') == 'Presencial / Online - Personalizado' ? 'selected' : '' ?>>Presencial / Online - Personalizado</option>
                                <option value="Solo presencial (coordinación Post-Pago)" <?= ($tallerEditar['modalidad'] ?? '') == 'Solo presencial (coordinación Post-Pago)' ? 'selected' : '' ?>>Solo presencial (coordinación Post-Pago)</option>
                                <option value="otra" <?php
                                    $modalidades_predefinidas = ['Presencial', 'Online', 'Presencial / Online', 'Presencial / Online - Personalizado', 'Solo presencial (coordinación Post-Pago)'];
                                    echo (!empty($tallerEditar['modalidad']) && !in_array($tallerEditar['modalidad'], $modalidades_predefinidas)) ? 'selected' : '';
                                ?>>Otra (personalizar)</option>
                            </select>
                        </div>
                        <div class="mb-3" id="modalidad_custom_container" style="display: none;">
                            <label class="form-label">Modalidad Personalizada</label>
                            <input type="text" class="form-control" name="modalidad_custom" id="modalidad_custom"
                                   value="<?php
                                       $modalidades_predefinidas = ['Presencial', 'Online', 'Presencial / Online', 'Presencial / Online - Personalizado', 'Solo presencial (coordinación Post-Pago)'];
                                       echo (!empty($tallerEditar['modalidad']) && !in_array($tallerEditar['modalidad'], $modalidades_predefinidas)) ? htmlspecialchars($tallerEditar['modalidad']) : '';
                                   ?>"
                                   placeholder="Escribe tu modalidad personalizada">
                        </div>
                        <input type="hidden" name="modalidad" id="modalidad_final" value="<?= htmlspecialchars($tallerEditar['modalidad'] ?? '') ?>">
                    </div>

                    <!-- ¿Qué es? -->
                    <div class="col-12">
                        <div class="mb-3">
                            <label class="form-label">¿Qué es? (Descripción principal)</label>
                            <textarea class="form-control" name="descripcion_que_es" rows="3"><?= htmlspecialchars($tallerEditar['descripcion_que_es'] ?? '') ?></textarea>
                        </div>
                    </div>

                    <!-- Significados -->
                    <div class="col-12">
                        <h6 class="mt-3 mb-3 border-bottom pb-2">Significado (Opcional para talleres tipo Reiki)</h6>
                        <div id="significados-container">
                            <?php
                            $significados = [];
                            if ($tallerEditar && $tallerEditar['significados']) {
                                $significados = json_decode($tallerEditar['significados'], true);
                            }

                            if (empty($significados)) {
                                $significados = [['titulo' => '', 'descripcion' => '']];
                            }

                            foreach ($significados as $index => $significado):
                            ?>
                            <div class="nivel-item">
                                <div class="row">
                                    <div class="col-md-3">
                                        <input type="text" class="form-control" name="significado_titulo[]"
                                               placeholder="Ej: Rei"
                                               value="<?= htmlspecialchars($significado['titulo']) ?>">
                                    </div>
                                    <div class="col-md-8">
                                        <input type="text" class="form-control" name="significado_descripcion[]"
                                               placeholder="Descripción del significado"
                                               value="<?= htmlspecialchars($significado['descripcion']) ?>">
                                    </div>
                                    <div class="col-md-1">
                                        <button type="button" class="btn btn-danger btn-sm w-100" onclick="this.parentElement.parentElement.parentElement.remove()">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <button type="button" class="btn btn-add-nivel btn-sm mt-2" onclick="agregarSignificado()">
                            <i class="bi bi-plus-circle"></i> Agregar Significado
                        </button>
                    </div>

                    <!-- Beneficios -->
                    <div class="col-12">
                        <div class="mb-3">
                            <label class="form-label">Beneficios (uno por línea)</label>
                            <textarea class="form-control" name="beneficios" rows="6" placeholder="Sanación a nivel físico, emocional, mental y espiritual&#10;Nos ayuda a avanzar en nuestro camino de evolución&#10;..."><?php
if ($tallerEditar && $tallerEditar['beneficios']) {
    $beneficios_array = json_decode($tallerEditar['beneficios'], true);
    echo htmlspecialchars(implode("\n", $beneficios_array));
}
?></textarea>
                        </div>
                    </div>

                    <!-- Niveles -->
                    <div class="col-12">
                        <h6 class="mt-3 mb-3 border-bottom pb-2">Niveles del Taller</h6>
                        <div id="niveles-container">
                            <?php
                            $niveles = [];
                            if ($tallerEditar && $tallerEditar['niveles']) {
                                $niveles = json_decode($tallerEditar['niveles'], true);
                            }

                            if (empty($niveles)) {
                                $niveles = [['titulo' => '', 'descripcion' => '']];
                            }

                            foreach ($niveles as $index => $nivel):
                            ?>
                            <div class="nivel-item">
                                <div class="row">
                                    <div class="col-md-4">
                                        <input type="text" class="form-control" name="nivel_titulo[]"
                                               placeholder="Ej: 📘 Primer Nivel"
                                               value="<?= htmlspecialchars($nivel['titulo']) ?>">
                                    </div>
                                    <div class="col-md-7">
                                        <input type="text" class="form-control" name="nivel_descripcion[]"
                                               placeholder="Descripción del nivel"
                                               value="<?= htmlspecialchars($nivel['descripcion']) ?>">
                                    </div>
                                    <div class="col-md-1">
                                        <button type="button" class="btn btn-danger btn-sm w-100" onclick="this.parentElement.parentElement.parentElement.remove()">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <button type="button" class="btn btn-add-nivel btn-sm mt-2" onclick="agregarNivel()">
                            <i class="bi bi-plus-circle"></i> Agregar Nivel
                        </button>
                    </div>

                    <!-- Precios y Horarios -->
                    <div class="col-12">
                        <h6 class="mt-4 mb-3 border-bottom pb-2">Precios y Horarios</h6>
                    </div>

                    <div class="col-md-3">
                        <div class="mb-3">
                            <label class="form-label">Precio Presencial (CLP)</label>
                            <input type="number" class="form-control" name="precio_presencial"
                                   value="<?= $tallerEditar['precio_presencial'] ?? '' ?>"
                                   step="1000" min="0">
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="mb-3">
                            <label class="form-label">Precio Online (CLP)</label>
                            <input type="number" class="form-control" name="precio_online"
                                   value="<?= $tallerEditar['precio_online'] ?? '' ?>"
                                   step="1000" min="0">
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="mb-3">
                            <label class="form-label">Horario Presencial</label>
                            <textarea class="form-control" name="horario_presencial" rows="2"><?= htmlspecialchars($tallerEditar['horario_presencial'] ?? '') ?></textarea>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="mb-3">
                            <label class="form-label">Horario Online</label>
                            <textarea class="form-control" name="horario_online" rows="2"><?= htmlspecialchars($tallerEditar['horario_online'] ?? '') ?></textarea>
                        </div>
                    </div>

                    <!-- Lo que incluye -->
                    <div class="col-12">
                        <div class="mb-3">
                            <label class="form-label">Incluye (uno por línea)</label>
                            <textarea class="form-control" name="incluye" rows="4" placeholder="📒 Manual impreso anillado (presencial) / Digital (online)&#10;📜 Diploma de participación&#10;..."><?php
if ($tallerEditar && $tallerEditar['incluye']) {
    $incluye_array = json_decode($tallerEditar['incluye'], true);
    echo htmlspecialchars(implode("\n", $incluye_array));
}
?></textarea>
                        </div>
                    </div>

                    <!-- Ubicación -->
                    <div class="col-md-8">
                        <div class="mb-3">
                            <label class="form-label">Ubicación (Presencial)</label>
                            <input type="text" class="form-control" name="ubicacion"
                                   value="<?= htmlspecialchars($tallerEditar['ubicacion'] ?? '') ?>">
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="mb-3">
                            <label class="form-label">Sitio Web</label>
                            <input type="url" class="form-control" name="web"
                                   value="<?= htmlspecialchars($tallerEditar['web'] ?? '') ?>">
                        </div>
                    </div>

                    <!-- Imágenes del Carrusel -->
                    <div class="col-12">
                        <div class="mb-3">
                            <label class="form-label">Imágenes del Carrusel</label>
                            <input type="file" class="form-control" name="imagenes[]" multiple accept="image/jpeg,image/png,image/webp">
                            <small class="text-muted">Formatos: JPG, PNG, WebP (máx. 2MB). Se guardarán en img/talleres/</small>

                            <?php if ($tallerEditar && $tallerEditar['imagenes']): ?>
                                <div class="mt-3">
                                    <strong>Imágenes actuales:</strong>
                                    <div class="d-flex flex-wrap">
                                        <?php
                                        $imagenes = json_decode($tallerEditar['imagenes'], true);
                                        foreach ($imagenes as $img):
                                        ?>
                                            <img src="../<?= htmlspecialchars($img) ?>" class="imagen-preview" alt="Imagen del taller">
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Estado -->
                    <div class="col-12">
                        <div class="form-check mb-3">
                            <input type="checkbox" class="form-check-input" name="activo" id="activo"
                                   <?= (!$tallerEditar || $tallerEditar['activo']) ? 'checked' : '' ?>>
                            <label class="form-check-label" for="activo">Taller Activo</label>
                        </div>
                    </div>

                    <div class="col-12">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save"></i> <?= $tallerEditar ? 'Actualizar' : 'Crear' ?> Taller
                        </button>
                        <?php if ($tallerEditar): ?>
                            <a href="talleres.php" class="btn btn-secondary">Cancelar</a>
                        <?php endif; ?>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Lista de Talleres -->
    <div class="card">
        <div class="card-header bg-success text-white">
            <h5 class="mb-0"><i class="bi bi-list-ul"></i> Talleres Registrados</h5>
        </div>
        <div class="card-body">
            <?php if (empty($talleres)): ?>
                <p class="text-center text-muted">No hay talleres registrados</p>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nombre</th>
                                <th>Modalidad</th>
                                <th>Precio Presencial</th>
                                <th>Precio Online</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($talleres as $taller): ?>
                                <tr>
                                    <td><?= $taller['id'] ?></td>
                                    <td>
                                        <?= htmlspecialchars($taller['emoji']) ?>
                                        <strong><?= htmlspecialchars($taller['nombre']) ?></strong>
                                        <br><small class="text-muted"><?= htmlspecialchars($taller['subtitulo']) ?></small>
                                    </td>
                                    <td><?= htmlspecialchars($taller['modalidad']) ?></td>
                                    <td>$<?= number_format($taller['precio_presencial'], 0, ',', '.') ?></td>
                                    <td>$<?= number_format($taller['precio_online'], 0, ',', '.') ?></td>
                                    <td>
                                        <?php if ($taller['activo']): ?>
                                            <span class="badge bg-success">Activo</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">Inactivo</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <a href="?editar=<?= $taller['id'] ?>" class="btn btn-sm btn-warning">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <a href="?eliminar=<?= $taller['id'] ?>"
                                           class="btn btn-sm btn-danger"
                                           onclick="return confirm('¿Estás seguro de eliminar este taller?')">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
function generarSlug(texto) {
    const slug = texto
        .toLowerCase()
        .normalize('NFD')
        .replace(/[\u0300-\u036f]/g, '')
        .replace(/[^a-z0-9]+/g, '-')
        .replace(/(^-|-$)/g, '');
    document.getElementById('slug').value = slug;
}

function toggleModalidadCustom() {
    const select = document.getElementById('modalidad_select');
    const customContainer = document.getElementById('modalidad_custom_container');
    const customInput = document.getElementById('modalidad_custom');
    const modalidadFinal = document.getElementById('modalidad_final');

    if (select.value === 'otra') {
        customContainer.style.display = 'block';
        modalidadFinal.value = customInput.value;
        // Actualizar el valor final cuando se escriba en el campo custom
        customInput.addEventListener('input', function() {
            modalidadFinal.value = this.value;
        });
    } else {
        customContainer.style.display = 'none';
        modalidadFinal.value = select.value;
    }
}

// Ejecutar al cargar la página para mostrar el campo custom si es necesario
document.addEventListener('DOMContentLoaded', function() {
    toggleModalidadCustom();
});

function agregarSignificado() {
    const container = document.getElementById('significados-container');
    const div = document.createElement('div');
    div.className = 'nivel-item';
    div.innerHTML = `
        <div class="row">
            <div class="col-md-3">
                <input type="text" class="form-control" name="significado_titulo[]" placeholder="Ej: Rei">
            </div>
            <div class="col-md-8">
                <input type="text" class="form-control" name="significado_descripcion[]" placeholder="Descripción del significado">
            </div>
            <div class="col-md-1">
                <button type="button" class="btn btn-danger btn-sm w-100" onclick="this.parentElement.parentElement.parentElement.remove()">
                    <i class="bi bi-trash"></i>
                </button>
            </div>
        </div>
    `;
    container.appendChild(div);
}

function agregarNivel() {
    const container = document.getElementById('niveles-container');
    const div = document.createElement('div');
    div.className = 'nivel-item';
    div.innerHTML = `
        <div class="row">
            <div class="col-md-4">
                <input type="text" class="form-control" name="nivel_titulo[]" placeholder="Ej: 📘 Primer Nivel">
            </div>
            <div class="col-md-7">
                <input type="text" class="form-control" name="nivel_descripcion[]" placeholder="Descripción del nivel">
            </div>
            <div class="col-md-1">
                <button type="button" class="btn btn-danger btn-sm w-100" onclick="this.parentElement.parentElement.parentElement.remove()">
                    <i class="bi bi-trash"></i>
                </button>
            </div>
        </div>
    `;
    container.appendChild(div);
}
</script>

</body>
</html>
