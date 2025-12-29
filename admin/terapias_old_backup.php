<?php
require_once '../config/session.php';

// Verificar autenticación
if (!isset($_SESSION['admin_logged_in']) || !$_SESSION['admin_logged_in']) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Terapias - Terapias Elnath</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@700&display=swap" rel="stylesheet">
    <style>
        body {
            background: #f5f5f5;
        }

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

        .admin-container {
            max-width: 1400px;
            margin: 30px auto;
            padding: 0 20px;
        }

        .terapias-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }

        .terapia-item {
            border: 1px solid #e0e0e0;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 15px;
            background: #fafafa;
            display: flex;
            gap: 20px;
            align-items: start;
        }

        .terapia-imagen {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 10px;
            border: 2px solid #ddd;
        }

        .terapia-icono {
            font-size: 3rem;
            text-align: center;
            width: 100px;
        }

        .terapia-info {
            flex: 1;
        }

        .terapia-acciones {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .badge-activo {
            background: #4caf50;
            color: white;
            padding: 5px 12px;
            border-radius: 15px;
        }

        .badge-inactivo {
            background: #f44336;
            color: white;
            padding: 5px 12px;
            border-radius: 15px;
        }

        .color-preview {
            width: 40px;
            height: 40px;
            border-radius: 8px;
            border: 2px solid #ddd;
            cursor: pointer;
            display: inline-block;
        }

        .preview-imagen {
            max-width: 200px;
            max-height: 200px;
            margin-top: 10px;
            border-radius: 10px;
            border: 2px solid #ddd;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar-admin">
        <div class="container-fluid">
            <div class="d-flex justify-content-between align-items-center w-100">
                <h1 class="navbar-title">TERAPIAS ELNATH - Terapias</h1>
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

    <div class="admin-container">
        <!-- Botón para crear nueva terapia -->
        <div class="mb-4">
            <button class="btn btn-primary btn-lg" onclick="mostrarFormularioCrear()">
                <i class="bi bi-plus-circle"></i> Agregar Nueva Terapia
            </button>
        </div>

        <!-- Formulario de creación/edición (oculto por defecto) -->
        <div class="terapias-card" id="formulario-terapia" style="display: none;">
            <h3 id="form-titulo">Agregar Nueva Terapia</h3>
            <form id="form-terapia" enctype="multipart/form-data">
                <input type="hidden" id="terapia-id">

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="nombre" class="form-label">Nombre de la Terapia *</label>
                            <input type="text" class="form-control" id="nombre" required>
                        </div>

                        <div class="mb-3">
                            <label for="slug" class="form-label">Slug (URL amigable) *</label>
                            <input type="text" class="form-control" id="slug" required>
                            <small class="form-text text-muted">Ejemplo: flores-de-bach, reiki, biomagnetismo</small>
                        </div>

                        <div class="mb-3">
                            <label for="descripcion_corta" class="form-label">Descripción Corta *</label>
                            <textarea class="form-control" id="descripcion_corta" rows="2" required></textarea>
                            <small class="form-text text-muted">Aparece en tarjetas y listados</small>
                        </div>

                        <div class="mb-3">
                            <label for="descripcion_larga" class="form-label">Descripción Larga</label>
                            <textarea class="form-control" id="descripcion_larga" rows="4"></textarea>
                            <small class="form-text text-muted">Aparece en la página de detalle</small>
                        </div>

                        <div class="mb-3">
                            <label for="icono" class="form-label">Icono (Emoji)</label>
                            <input type="text" class="form-control" id="icono" placeholder="🌸">
                            <small class="form-text text-muted">Emoji que representa la terapia</small>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="imagen" class="form-label">Imagen de la Terapia</label>
                            <input type="file" class="form-control" id="imagen" accept="image/*" onchange="previsualizarImagen(event)">
                            <small class="form-text text-muted">JPG, PNG, WebP (máx. 2MB)</small>
                            <div id="preview-container"></div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="color_primario" class="form-label">Color Primario</label>
                                <div class="d-flex align-items-center gap-2">
                                    <input type="color" class="form-control form-control-color" id="color_primario" value="#667eea">
                                    <input type="text" class="form-control" id="color_primario_text" value="#667eea" readonly>
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="color_secundario" class="form-label">Color Secundario</label>
                                <div class="d-flex align-items-center gap-2">
                                    <input type="color" class="form-control form-control-color" id="color_secundario" value="#764ba2">
                                    <input type="text" class="form-control" id="color_secundario_text" value="#764ba2" readonly>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="precio" class="form-label">Precio (CLP)</label>
                            <input type="number" class="form-control" id="precio" step="100" placeholder="20000">
                        </div>

                        <div class="mb-3">
                            <label for="duracion_minutos" class="form-label">Duración (minutos)</label>
                            <input type="number" class="form-control" id="duracion_minutos" value="60">
                        </div>

                        <div class="mb-3">
                            <label for="orden" class="form-label">Orden de Visualización</label>
                            <input type="number" class="form-control" id="orden" value="0">
                            <small class="form-text text-muted">Menor número aparece primero</small>
                        </div>

                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="activo" checked>
                                <label class="form-check-label" for="activo">
                                    Terapia activa
                                </label>
                            </div>
                        </div>

                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="mostrar_en_home" checked>
                                <label class="form-check-label" for="mostrar_en_home">
                                    Mostrar en página principal
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <hr>

                <h5>SEO (Opcional)</h5>
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="meta_title" class="form-label">Meta Title</label>
                            <input type="text" class="form-control" id="meta_title" maxlength="60">
                            <small class="form-text text-muted">Título para motores de búsqueda (máx. 60 caracteres)</small>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="meta_description" class="form-label">Meta Description</label>
                            <textarea class="form-control" id="meta_description" rows="2" maxlength="160"></textarea>
                            <small class="form-text text-muted">Descripción para motores de búsqueda (máx. 160 caracteres)</small>
                        </div>
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-check-circle"></i> Guardar Terapia
                    </button>
                    <button type="button" class="btn btn-secondary" onclick="cancelarFormulario()">
                        <i class="bi bi-x-circle"></i> Cancelar
                    </button>
                </div>
            </form>
        </div>

        <!-- Lista de terapias -->
        <div class="terapias-card">
            <h3>Terapias Registradas</h3>
            <div id="lista-terapias">
                <div class="text-center py-5">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Cargando...</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Sincronizar color picker con input de texto
        document.getElementById('color_primario').addEventListener('input', function(e) {
            document.getElementById('color_primario_text').value = e.target.value;
        });

        document.getElementById('color_secundario').addEventListener('input', function(e) {
            document.getElementById('color_secundario_text').value = e.target.value;
        });

        // Cargar terapias al cargar la página
        document.addEventListener('DOMContentLoaded', function() {
            cargarTerapias();
        });

        // Generar slug automáticamente desde el nombre
        document.getElementById('nombre').addEventListener('input', function(e) {
            const slug = e.target.value
                .toLowerCase()
                .normalize('NFD')
                .replace(/[\u0300-\u036f]/g, '')
                .replace(/[^a-z0-9]+/g, '-')
                .replace(/(^-|-$)/g, '');
            document.getElementById('slug').value = slug;
        });

        // Mostrar formulario de creación
        function mostrarFormularioCrear() {
            document.getElementById('formulario-terapia').style.display = 'block';
            document.getElementById('form-titulo').textContent = 'Agregar Nueva Terapia';
            document.getElementById('form-terapia').reset();
            document.getElementById('terapia-id').value = '';
            document.getElementById('preview-container').innerHTML = '';
            document.getElementById('activo').checked = true;
            document.getElementById('mostrar_en_home').checked = true;
            document.getElementById('color_primario').value = '#667eea';
            document.getElementById('color_secundario').value = '#764ba2';
            document.getElementById('color_primario_text').value = '#667eea';
            document.getElementById('color_secundario_text').value = '#764ba2';
        }

        // Cancelar formulario
        function cancelarFormulario() {
            document.getElementById('formulario-terapia').style.display = 'none';
            document.getElementById('form-terapia').reset();
            document.getElementById('preview-container').innerHTML = '';
        }

        // Previsualizar imagen
        function previsualizarImagen(event) {
            const file = event.target.files[0];
            const previewContainer = document.getElementById('preview-container');

            if (file) {
                if (file.size > 2 * 1024 * 1024) {
                    alert('La imagen es muy grande. El tamaño máximo es 2MB.');
                    event.target.value = '';
                    previewContainer.innerHTML = '';
                    return;
                }

                const reader = new FileReader();
                reader.onload = function(e) {
                    previewContainer.innerHTML = `<img src="${e.target.result}" class="preview-imagen" alt="Vista previa">`;
                };
                reader.readAsDataURL(file);
            } else {
                previewContainer.innerHTML = '';
            }
        }

        // Guardar terapia
        document.getElementById('form-terapia').addEventListener('submit', function(e) {
            e.preventDefault();

            const formData = new FormData();
            const terapiaId = document.getElementById('terapia-id').value;

            formData.append('id', terapiaId);
            formData.append('nombre', document.getElementById('nombre').value);
            formData.append('slug', document.getElementById('slug').value);
            formData.append('descripcion_corta', document.getElementById('descripcion_corta').value);
            formData.append('descripcion_larga', document.getElementById('descripcion_larga').value);
            formData.append('icono', document.getElementById('icono').value);
            formData.append('color_primario', document.getElementById('color_primario').value);
            formData.append('color_secundario', document.getElementById('color_secundario').value);
            formData.append('precio', document.getElementById('precio').value || 0);
            formData.append('duracion_minutos', document.getElementById('duracion_minutos').value);
            formData.append('orden', document.getElementById('orden').value);
            formData.append('activo', document.getElementById('activo').checked ? 1 : 0);
            formData.append('mostrar_en_home', document.getElementById('mostrar_en_home').checked ? 1 : 0);
            formData.append('meta_title', document.getElementById('meta_title').value);
            formData.append('meta_description', document.getElementById('meta_description').value);

            const imagenInput = document.getElementById('imagen');
            if (imagenInput.files.length > 0) {
                formData.append('imagen', imagenInput.files[0]);
            }

            fetch('../api/terapias_admin.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert(terapiaId ? 'Terapia actualizada correctamente' : 'Terapia agregada correctamente');
                    cancelarFormulario();
                    cargarTerapias();
                } else {
                    alert('Error: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error al guardar la terapia');
            });
        });

        // Cargar terapias
        function cargarTerapias() {
            fetch('../api/terapias_admin.php')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        mostrarTerapias(data.terapias);
                    } else {
                        document.getElementById('lista-terapias').innerHTML =
                            '<div class="alert alert-warning">No se pudieron cargar las terapias</div>';
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    document.getElementById('lista-terapias').innerHTML =
                        '<div class="alert alert-danger">Error al cargar las terapias</div>';
                });
        }

        // Mostrar terapias
        function mostrarTerapias(terapias) {
            const listaTerapias = document.getElementById('lista-terapias');

            if (terapias.length === 0) {
                listaTerapias.innerHTML = '<div class="alert alert-info">No hay terapias registradas. Agrega tu primera terapia.</div>';
                return;
            }

            let html = '';
            terapias.forEach(terapia => {
                const imagenUrl = terapia.imagen ? `../${terapia.imagen}` : null;
                const badgeEstado = terapia.activo == 1
                    ? '<span class="badge-activo">Activa</span>'
                    : '<span class="badge-inactivo">Inactiva</span>';
                const badgeHome = terapia.mostrar_en_home == 1
                    ? '<span class="badge bg-info text-white ms-2">En Home</span>'
                    : '';

                html += `
                    <div class="terapia-item">
                        ${imagenUrl
                            ? `<img src="${imagenUrl}" alt="${terapia.nombre}" class="terapia-imagen">`
                            : `<div class="terapia-icono">${terapia.icono || '🔹'}</div>`
                        }
                        <div class="terapia-info">
                            <h5>${terapia.nombre} ${badgeEstado}${badgeHome}</h5>
                            <p class="mb-2"><strong>Slug:</strong> ${terapia.slug}</p>
                            <p class="mb-2">${terapia.descripcion_corta}</p>
                            <div class="mb-2">
                                <strong>Colores:</strong>
                                <span class="color-preview" style="background: ${terapia.color_primario};" title="${terapia.color_primario}"></span>
                                <span class="color-preview ms-2" style="background: ${terapia.color_secundario};" title="${terapia.color_secundario}"></span>
                            </div>
                            <p class="mb-0">
                                <strong>Precio:</strong> ${terapia.precio > 0 ? '$' + formatearNumero(terapia.precio) : 'No especificado'} |
                                <strong>Duración:</strong> ${terapia.duracion_minutos} min |
                                <strong>Orden:</strong> ${terapia.orden}
                            </p>
                        </div>
                        <div class="terapia-acciones">
                            <button class="btn btn-sm btn-primary" onclick="editarTerapia(${terapia.id})">
                                <i class="bi bi-pencil"></i> Editar
                            </button>
                            <button class="btn btn-sm btn-${terapia.activo == 1 ? 'warning' : 'success'}"
                                    onclick="toggleEstado(${terapia.id}, ${terapia.activo})">
                                <i class="bi bi-toggle-${terapia.activo == 1 ? 'on' : 'off'}"></i>
                                ${terapia.activo == 1 ? 'Desactivar' : 'Activar'}
                            </button>
                            <button class="btn btn-sm btn-danger" onclick="eliminarTerapia(${terapia.id})">
                                <i class="bi bi-trash"></i> Eliminar
                            </button>
                        </div>
                    </div>
                `;
            });

            listaTerapias.innerHTML = html;
        }

        // Formatear número
        function formatearNumero(numero) {
            return new Intl.NumberFormat('es-CL').format(numero);
        }

        // Editar terapia
        function editarTerapia(id) {
            fetch(`../api/terapias_admin.php?id=${id}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success && data.terapia) {
                        const t = data.terapia;

                        document.getElementById('form-titulo').textContent = 'Editar Terapia';
                        document.getElementById('terapia-id').value = t.id;
                        document.getElementById('nombre').value = t.nombre;
                        document.getElementById('slug').value = t.slug;
                        document.getElementById('descripcion_corta').value = t.descripcion_corta || '';
                        document.getElementById('descripcion_larga').value = t.descripcion_larga || '';
                        document.getElementById('icono').value = t.icono || '';
                        document.getElementById('color_primario').value = t.color_primario || '#667eea';
                        document.getElementById('color_secundario').value = t.color_secundario || '#764ba2';
                        document.getElementById('color_primario_text').value = t.color_primario || '#667eea';
                        document.getElementById('color_secundario_text').value = t.color_secundario || '#764ba2';
                        document.getElementById('precio').value = t.precio || '';
                        document.getElementById('duracion_minutos').value = t.duracion_minutos || 60;
                        document.getElementById('orden').value = t.orden || 0;
                        document.getElementById('activo').checked = t.activo == 1;
                        document.getElementById('mostrar_en_home').checked = t.mostrar_en_home == 1;
                        document.getElementById('meta_title').value = t.meta_title || '';
                        document.getElementById('meta_description').value = t.meta_description || '';

                        if (t.imagen) {
                            document.getElementById('preview-container').innerHTML =
                                `<img src="../${t.imagen}" class="preview-imagen" alt="Imagen actual">
                                 <small class="d-block mt-1 text-muted">Imagen actual (sube una nueva para reemplazarla)</small>`;
                        }

                        document.getElementById('formulario-terapia').style.display = 'block';
                        document.getElementById('formulario-terapia').scrollIntoView({ behavior: 'smooth' });
                    }
                })
                .catch(error => console.error('Error:', error));
        }

        // Toggle estado
        function toggleEstado(id, estadoActual) {
            if (confirm('¿Estás seguro de cambiar el estado de esta terapia?')) {
                fetch('../api/terapias_admin.php', {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        id: id,
                        activo: estadoActual == 1 ? 0 : 1
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        cargarTerapias();
                    } else {
                        alert('Error al cambiar el estado');
                    }
                })
                .catch(error => console.error('Error:', error));
            }
        }

        // Eliminar terapia
        function eliminarTerapia(id) {
            if (confirm('¿Estás seguro de eliminar esta terapia? Esta acción no se puede deshacer.')) {
                fetch('../api/terapias_admin.php', {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ id: id })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Terapia eliminada correctamente');
                        cargarTerapias();
                    } else {
                        alert('Error al eliminar la terapia');
                    }
                })
                .catch(error => console.error('Error:', error));
            }
        }
    </script>
</body>
</html>
