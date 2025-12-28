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
    <title>Gestión de Testimonios - Terapias Elnath</title>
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

        .testimonios-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }

        .badge-aprobado {
            background: #4caf50;
            color: white;
            padding: 5px 12px;
            border-radius: 15px;
        }

        .badge-pendiente {
            background: #ff9800;
            color: white;
            padding: 5px 12px;
            border-radius: 15px;
        }

        .testimonio-item {
            border: 1px solid #e0e0e0;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 15px;
            background: #fafafa;
        }

        .btn-accion {
            margin: 0 5px;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar-admin">
        <div class="container-fluid">
            <div class="d-flex justify-content-between align-items-center w-100">
                <h1 class="navbar-title">FLORES ELNATH - Testimonios</h1>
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
        <!-- Botón para crear nuevo testimonio -->
        <div class="mb-4">
            <button class="btn btn-primary btn-lg" onclick="mostrarFormularioCrear()">
                <i class="bi bi-plus-circle"></i> Crear Nuevo Testimonio
            </button>
        </div>

        <!-- Formulario de creación/edición (oculto por defecto) -->
        <div class="testimonios-card" id="formulario-testimonio" style="display: none;">
            <h3 id="form-titulo">Crear Nuevo Testimonio</h3>
            <form id="form-testimonio">
                <input type="hidden" id="testimonio-id">

                <div class="mb-3">
                    <label for="nombre" class="form-label">Nombre del Cliente *</label>
                    <input type="text" class="form-control" id="nombre" required>
                </div>

                <div class="mb-3">
                    <label for="testimonio" class="form-label">Testimonio *</label>
                    <textarea class="form-control" id="testimonio" rows="5" required></textarea>
                </div>

                <div class="mb-3">
                    <label for="tipo_testimonio" class="form-label">Tipo de Testimonio *</label>
                    <select class="form-select" id="tipo_testimonio" onchange="toggleVideoUrl()">
                        <option value="texto">Solo Texto</option>
                        <option value="video">Solo Video</option>
                        <option value="texto_video">Texto + Video</option>
                    </select>
                </div>

                <div class="mb-3" id="video-url-container" style="display: none;">
                    <label for="video_url" class="form-label">URL del Video (YouTube, Vimeo, etc.)</label>
                    <input type="url" class="form-control" id="video_url" placeholder="https://www.youtube.com/watch?v=...">
                    <small class="form-text text-muted">Ingresa la URL completa del video</small>
                </div>

                <div class="mb-3">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="aprobado" checked>
                        <label class="form-check-label" for="aprobado">
                            Aprobar y publicar inmediatamente
                        </label>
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

        <!-- Lista de testimonios -->
        <div class="testimonios-card">
            <h3>Testimonios Registrados</h3>
            <div id="lista-testimonios">
                <p class="text-center">Cargando testimonios...</p>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        let editandoId = null;

        // Cargar testimonios al inicio
        document.addEventListener('DOMContentLoaded', cargarTestimonios);

        function toggleVideoUrl() {
            const tipo = document.getElementById('tipo_testimonio').value;
            const container = document.getElementById('video-url-container');

            if (tipo === 'video' || tipo === 'texto_video') {
                container.style.display = 'block';
            } else {
                container.style.display = 'none';
            }
        }

        function mostrarFormularioCrear() {
            editandoId = null;
            document.getElementById('form-titulo').textContent = 'Crear Nuevo Testimonio';
            document.getElementById('form-testimonio').reset();
            document.getElementById('testimonio-id').value = '';
            document.getElementById('formulario-testimonio').style.display = 'block';
            toggleVideoUrl();
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        function cancelarFormulario() {
            document.getElementById('formulario-testimonio').style.display = 'none';
            document.getElementById('form-testimonio').reset();
            editandoId = null;
        }

        async function cargarTestimonios() {
            try {
                const response = await fetch('../api/admin_testimonios.php?accion=listar');
                const data = await response.json();

                if (data.success) {
                    mostrarTestimonios(data.testimonios);
                } else {
                    document.getElementById('lista-testimonios').innerHTML =
                        '<p class="text-danger">Error al cargar testimonios</p>';
                }
            } catch (error) {
                console.error('Error:', error);
                document.getElementById('lista-testimonios').innerHTML =
                    '<p class="text-danger">Error de conexión</p>';
            }
        }

        function convertirVideoURL(url) {
            if (!url) return null;

            // Convertir URL de YouTube a embed
            let videoId = null;

            // Formato: https://www.youtube.com/shorts/VIDEO_ID
            if (url.includes('youtube.com/shorts/')) {
                videoId = url.split('youtube.com/shorts/')[1].split('?')[0];
            }
            // Formato: https://www.youtube.com/watch?v=VIDEO_ID
            else if (url.includes('youtube.com/watch')) {
                const urlParams = new URLSearchParams(url.split('?')[1]);
                videoId = urlParams.get('v');
            }
            // Formato: https://youtu.be/VIDEO_ID
            else if (url.includes('youtu.be/')) {
                videoId = url.split('youtu.be/')[1].split('?')[0];
            }
            // Formato: https://www.youtube.com/embed/VIDEO_ID
            else if (url.includes('youtube.com/embed/')) {
                videoId = url.split('embed/')[1].split('?')[0];
            }

            if (videoId) {
                return `https://www.youtube.com/embed/${videoId}`;
            }

            // Si es de Vimeo
            if (url.includes('vimeo.com/')) {
                const vimeoId = url.split('vimeo.com/')[1].split('?')[0];
                return `https://player.vimeo.com/video/${vimeoId}`;
            }

            // Si ya es una URL embed, devolverla tal cual
            return url;
        }

        function mostrarTestimonios(testimonios) {
            const container = document.getElementById('lista-testimonios');

            if (testimonios.length === 0) {
                container.innerHTML = '<p class="text-muted">No hay testimonios registrados</p>';
                return;
            }

            let html = '';
            testimonios.forEach(t => {
                const estadoBadge = t.aprobado == 1
                    ? '<span class="badge-aprobado">Aprobado</span>'
                    : '<span class="badge-pendiente">Pendiente</span>';

                let videoEmbed = '';
                if (t.video_url) {
                    const embedUrl = convertirVideoURL(t.video_url);
                    videoEmbed = `
                        <div class="mt-3 mb-2">
                            <iframe
                                width="100%"
                                height="315"
                                src="${embedUrl}"
                                frameborder="0"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                allowfullscreen
                                style="max-width: 560px; border-radius: 10px;">
                            </iframe>
                        </div>
                    `;
                }

                const testimonioTexto = t.tipo_testimonio !== 'video'
                    ? `<p class="mb-1">${t.testimonio}</p>`
                    : '';

                html += `
                    <div class="testimonio-item">
                        <div class="row">
                            <div class="col-lg-8">
                                <h5>${t.nombre} ${estadoBadge}</h5>
                                ${testimonioTexto}
                                <small class="text-muted">
                                    <i class="bi bi-calendar"></i> ${new Date(t.fecha).toLocaleDateString('es-ES')}
                                    | Tipo: ${t.tipo_testimonio}
                                </small>
                                ${videoEmbed}
                            </div>
                            <div class="col-lg-4">
                                <div class="d-flex flex-column gap-2">
                                    <button class="btn btn-sm btn-primary btn-accion" onclick="editarTestimonio(${t.id})">
                                        <i class="bi bi-pencil"></i> Editar
                                    </button>
                                    <button class="btn btn-sm ${t.aprobado == 1 ? 'btn-warning' : 'btn-success'} btn-accion"
                                            onclick="cambiarEstado(${t.id}, ${t.aprobado == 1 ? 0 : 1})">
                                        <i class="bi bi-toggle-${t.aprobado == 1 ? 'off' : 'on'}"></i>
                                        ${t.aprobado == 1 ? 'Desaprobar' : 'Aprobar'}
                                    </button>
                                    <button class="btn btn-sm btn-danger btn-accion" onclick="eliminarTestimonio(${t.id}, '${t.nombre}')">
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

        document.getElementById('form-testimonio').addEventListener('submit', async function(e) {
            e.preventDefault();

            const data = {
                nombre: document.getElementById('nombre').value,
                testimonio: document.getElementById('testimonio').value,
                tipo_testimonio: document.getElementById('tipo_testimonio').value,
                video_url: document.getElementById('video_url').value || null,
                aprobado: document.getElementById('aprobado').checked ? 1 : 0
            };

            const id = document.getElementById('testimonio-id').value;
            let url = '../api/admin_testimonios.php?accion=';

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
                    cargarTestimonios();
                } else {
                    alert('Error: ' + result.message);
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Error al guardar el testimonio');
            }
        });

        async function editarTestimonio(id) {
            try {
                const response = await fetch('../api/admin_testimonios.php?accion=listar');
                const data = await response.json();

                if (data.success) {
                    const testimonio = data.testimonios.find(t => t.id == id);

                    if (testimonio) {
                        document.getElementById('form-titulo').textContent = 'Editar Testimonio';
                        document.getElementById('testimonio-id').value = testimonio.id;
                        document.getElementById('nombre').value = testimonio.nombre;
                        document.getElementById('testimonio').value = testimonio.testimonio;
                        document.getElementById('tipo_testimonio').value = testimonio.tipo_testimonio;
                        document.getElementById('video_url').value = testimonio.video_url || '';
                        document.getElementById('aprobado').checked = testimonio.aprobado == 1;

                        toggleVideoUrl();
                        document.getElementById('formulario-testimonio').style.display = 'block';
                        window.scrollTo({ top: 0, behavior: 'smooth' });
                    }
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Error al cargar el testimonio');
            }
        }

        async function cambiarEstado(id, nuevoEstado) {
            try {
                const response = await fetch(`../api/admin_testimonios.php?accion=cambiar_estado&id=${id}&aprobado=${nuevoEstado}`);
                const data = await response.json();

                if (data.success) {
                    cargarTestimonios();
                } else {
                    alert('Error: ' + data.message);
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Error al cambiar el estado');
            }
        }

        async function eliminarTestimonio(id, nombre) {
            if (!confirm(`¿Estás seguro de eliminar el testimonio de "${nombre}"?`)) {
                return;
            }

            try {
                const response = await fetch(`../api/admin_testimonios.php?accion=eliminar&id=${id}`);
                const data = await response.json();

                if (data.success) {
                    alert(data.message);
                    cargarTestimonios();
                } else {
                    alert('Error: ' + data.message);
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Error al eliminar el testimonio');
            }
        }
    </script>
</body>
</html>
