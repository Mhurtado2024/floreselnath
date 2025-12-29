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
    <title>Gestión de Videos - Terapias Elnath</title>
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

        .videos-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }

        .badge-activo {
            background: #4caf50;
            color: white;
            padding: 5px 12px;
            border-radius: 15px;
        }

        .badge-inactivo {
            background: #9e9e9e;
            color: white;
            padding: 5px 12px;
            border-radius: 15px;
        }

        .video-item {
            border: 1px solid #e0e0e0;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 15px;
            background: #fafafa;
        }

        .video-preview {
            max-width: 400px;
            border-radius: 10px;
            overflow: hidden;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar-admin">
        <div class="container-fluid">
            <div class="d-flex justify-content-between align-items-center w-100">
                <h1 class="navbar-title">FLORES ELNATH - Videos Informativos</h1>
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
        <!-- Botón para crear nuevo video -->
        <div class="mb-4">
            <button class="btn btn-primary btn-lg" onclick="mostrarFormularioCrear()">
                <i class="bi bi-plus-circle"></i> Agregar Nuevo Video
            </button>
        </div>

        <!-- Formulario de creación/edición (oculto por defecto) -->
        <div class="videos-card" id="formulario-video" style="display: none;">
            <h3 id="form-titulo">Agregar Nuevo Video</h3>
            <form id="form-video">
                <input type="hidden" id="video-id">

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="titulo" class="form-label">Título del Video *</label>
                            <input type="text" class="form-control" id="titulo" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="categoria" class="form-label">Categoría</label>
                            <select class="form-select" id="categoria">
                                <option value="General">General</option>
                                <option value="Flores de Bach">Flores de Bach</option>
                                <option value="Terapias">Terapias</option>
                                <option value="Testimonios">Testimonios</option>
                                <option value="Tutoriales">Tutoriales</option>
                                <option value="Educativo">Educativo</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="descripcion" class="form-label">Descripción</label>
                    <textarea class="form-control" id="descripcion" rows="3"></textarea>
                </div>

                <div class="mb-3">
                    <label for="video_url" class="form-label">URL del Video (YouTube, Vimeo) *</label>
                    <input type="url" class="form-control" id="video_url" required placeholder="https://www.youtube.com/watch?v=...">
                    <small class="form-text text-muted">Pega la URL completa del video de YouTube o Vimeo</small>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="orden" class="form-label">Orden de Visualización</label>
                            <input type="number" class="form-control" id="orden" value="0" min="0">
                            <small class="form-text text-muted">Los videos con menor número aparecen primero</small>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <div class="form-check mt-4">
                                <input class="form-check-input" type="checkbox" id="activo" checked>
                                <label class="form-check-label" for="activo">
                                    Publicar video (visible en el sitio)
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-check-circle"></i> Guardar
                    </button>
                    <button type="button" class="btn btn-secondary" onclick="cancelarFormulario()">
                        <i class="bi bi-x-circle"></i> Cancelar
                    </button>
                </div>
            </form>
        </div>

        <!-- Lista de videos -->
        <div class="videos-card">
            <h3>Videos Registrados</h3>
            <div id="lista-videos">
                <p class="text-center">Cargando videos...</p>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Cargar videos al inicio
        document.addEventListener('DOMContentLoaded', cargarVideos);

        function mostrarFormularioCrear() {
            document.getElementById('form-titulo').textContent = 'Agregar Nuevo Video';
            document.getElementById('form-video').reset();
            document.getElementById('video-id').value = '';
            document.getElementById('formulario-video').style.display = 'block';
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        function cancelarFormulario() {
            document.getElementById('formulario-video').style.display = 'none';
            document.getElementById('form-video').reset();
        }

        function convertirVideoURL(url) {
            if (!url) return null;

            let videoId = null;

            // YouTube Shorts
            if (url.includes('youtube.com/shorts/')) {
                videoId = url.split('youtube.com/shorts/')[1].split('?')[0];
            }
            // YouTube normal
            else if (url.includes('youtube.com/watch')) {
                const urlParams = new URLSearchParams(url.split('?')[1]);
                videoId = urlParams.get('v');
            } else if (url.includes('youtu.be/')) {
                videoId = url.split('youtu.be/')[1].split('?')[0];
            } else if (url.includes('youtube.com/embed/')) {
                videoId = url.split('embed/')[1].split('?')[0];
            }

            if (videoId) {
                return `https://www.youtube.com/embed/${videoId}`;
            }

            // Vimeo
            if (url.includes('vimeo.com/')) {
                const vimeoId = url.split('vimeo.com/')[1].split('?')[0];
                return `https://player.vimeo.com/video/${vimeoId}`;
            }

            return url;
        }

        async function cargarVideos() {
            try {
                const response = await fetch('../api/admin_videos.php?accion=listar');
                const data = await response.json();

                if (data.success) {
                    mostrarVideos(data.videos);
                } else {
                    document.getElementById('lista-videos').innerHTML =
                        '<p class="text-danger">Error al cargar videos</p>';
                }
            } catch (error) {
                console.error('Error:', error);
                document.getElementById('lista-videos').innerHTML =
                    '<p class="text-danger">Error de conexión</p>';
            }
        }

        function mostrarVideos(videos) {
            const container = document.getElementById('lista-videos');

            if (videos.length === 0) {
                container.innerHTML = '<p class="text-muted">No hay videos registrados</p>';
                return;
            }

            let html = '';
            videos.forEach(v => {
                const estadoBadge = v.activo == 1
                    ? '<span class="badge-activo">Activo</span>'
                    : '<span class="badge-inactivo">Inactivo</span>';

                const embedUrl = convertirVideoURL(v.video_url);
                const videoEmbed = `
                    <div class="video-preview">
                        <iframe
                            width="100%"
                            height="225"
                            src="${embedUrl}"
                            frameborder="0"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                            allowfullscreen>
                        </iframe>
                    </div>
                `;

                html += `
                    <div class="video-item">
                        <div class="row">
                            <div class="col-lg-5">
                                ${videoEmbed}
                            </div>
                            <div class="col-lg-5">
                                <h5>${v.titulo} ${estadoBadge}</h5>
                                <p class="mb-2">${v.descripcion || '<em class="text-muted">Sin descripción</em>'}</p>
                                <small class="text-muted">
                                    <i class="bi bi-tag"></i> ${v.categoria}
                                    | <i class="bi bi-sort-numeric-down"></i> Orden: ${v.orden}
                                    | <i class="bi bi-calendar"></i> ${new Date(v.fecha_creacion).toLocaleDateString('es-ES')}
                                </small>
                            </div>
                            <div class="col-lg-2">
                                <div class="d-flex flex-column gap-2">
                                    <button class="btn btn-sm btn-primary" onclick="editarVideo(${v.id})">
                                        <i class="bi bi-pencil"></i> Editar
                                    </button>
                                    <button class="btn btn-sm ${v.activo == 1 ? 'btn-warning' : 'btn-success'}"
                                            onclick="cambiarEstado(${v.id}, ${v.activo == 1 ? 0 : 1})">
                                        <i class="bi bi-toggle-${v.activo == 1 ? 'off' : 'on'}"></i>
                                        ${v.activo == 1 ? 'Ocultar' : 'Mostrar'}
                                    </button>
                                    <button class="btn btn-sm btn-danger" onclick="eliminarVideo(${v.id}, '${v.titulo}')">
                                        <i class="bi bi-trash"></i> Eliminar
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
            });

            container.innerHTML = html;
        }

        document.getElementById('form-video').addEventListener('submit', async function(e) {
            e.preventDefault();

            const data = {
                titulo: document.getElementById('titulo').value,
                descripcion: document.getElementById('descripcion').value,
                video_url: document.getElementById('video_url').value,
                categoria: document.getElementById('categoria').value,
                orden: parseInt(document.getElementById('orden').value) || 0,
                activo: document.getElementById('activo').checked ? 1 : 0
            };

            const id = document.getElementById('video-id').value;
            let url = '../api/admin_videos.php?accion=';

            if (id) {
                url += 'actualizar';
                data.id = id;
            } else {
                url += 'crear';
            }

            try {
                const response = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(data)
                });

                const result = await response.json();

                if (result.success) {
                    alert(result.message);
                    cancelarFormulario();
                    cargarVideos();
                } else {
                    alert('Error: ' + result.message);
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Error al guardar el video');
            }
        });

        async function editarVideo(id) {
            try {
                const response = await fetch('../api/admin_videos.php?accion=listar');
                const data = await response.json();

                if (data.success) {
                    const video = data.videos.find(v => v.id == id);

                    if (video) {
                        document.getElementById('form-titulo').textContent = 'Editar Video';
                        document.getElementById('video-id').value = video.id;
                        document.getElementById('titulo').value = video.titulo;
                        document.getElementById('descripcion').value = video.descripcion || '';
                        document.getElementById('video_url').value = video.video_url;
                        document.getElementById('categoria').value = video.categoria;
                        document.getElementById('orden').value = video.orden;
                        document.getElementById('activo').checked = video.activo == 1;

                        document.getElementById('formulario-video').style.display = 'block';
                        window.scrollTo({ top: 0, behavior: 'smooth' });
                    }
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Error al cargar el video');
            }
        }

        async function cambiarEstado(id, nuevoEstado) {
            try {
                const response = await fetch(`../api/admin_videos.php?accion=cambiar_estado&id=${id}&activo=${nuevoEstado}`);
                const data = await response.json();

                if (data.success) {
                    cargarVideos();
                } else {
                    alert('Error: ' + data.message);
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Error al cambiar el estado');
            }
        }

        async function eliminarVideo(id, titulo) {
            if (!confirm(`¿Estás seguro de eliminar el video "${titulo}"?`)) {
                return;
            }

            try {
                const response = await fetch(`../api/admin_videos.php?accion=eliminar&id=${id}`);
                const data = await response.json();

                if (data.success) {
                    alert(data.message);
                    cargarVideos();
                } else {
                    alert('Error: ' + data.message);
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Error al eliminar el video');
            }
        }
    </script>
</body>
</html>
