<?php
require_once '../config/session.php';
require_once '../config/database.php';

// Configurar variables para el header
$page_title = 'Gestión de Carrusel';

include 'admin_header.php';
?>

<!-- Contenido de la página -->
<div class="admin-header">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <h1><i class="bi bi-images"></i> Gestión de Carrusel</h1>
            <button class="btn btn-light" data-bs-toggle="modal" data-bs-target="#modalNuevoSlide">
                <i class="bi bi-plus-circle"></i> Agregar Imagen
            </button>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <!-- Configuración de secciones -->
        <div class="alert alert-info mb-4">
            <h6 class="mb-3"><i class="bi bi-gear"></i> Habilitar/Deshabilitar Carruseles por Sección</h6>
            <div id="config-secciones-carrusel" class="row">
                <div class="col-12">
                    <small class="text-muted">Cargando configuración...</small>
                </div>
            </div>
        </div>

        <!-- Filtro por sección -->
        <div class="mb-3">
            <label class="form-label">Filtrar por sección:</label>
            <select id="filtro-seccion-carrusel" class="form-select" onchange="cargarCarrusel()">
                <option value="">Todas las secciones</option>
                <option value="index">Página Principal (index)</option>
                <option value="tienda">Tienda</option>
                <option value="terapias">Terapias</option>
                <option value="talleres">Talleres</option>
                <optgroup label="Detalle de Terapias">
                    <option value="detalle_flores">Flores de Bach</option>
                    <option value="detalle_geometria">Geometría Sagrada</option>
                    <option value="detalle_reiki">Reiki</option>
                    <option value="detalle_cruzankh">Cruz de Ankh</option>
                    <option value="detalle_bio">Biomagnetismo</option>
                    <option value="detalle_tameana">Tameana</option>
                </optgroup>
            </select>
        </div>

        <!-- Tabla de slides -->
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Vista Previa</th>
                        <th>Sección</th>
                        <th>Título</th>
                        <th>Descripción</th>
                        <th>Enlace</th>
                        <th>Orden</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody id="tabla-carrusel">
                    <tr><td colspan="8" class="text-center">Cargando...</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Nuevo Slide -->
<div class="modal fade" id="modalNuevoSlide" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Agregar Nueva Imagen al Carrusel</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="formNuevoSlide" enctype="multipart/form-data">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Sección *</label>
                        <select name="seccion" class="form-select" required>
                            <option value="index">Página Principal (index)</option>
                            <option value="tienda">Tienda</option>
                            <option value="terapias">Terapias</option>
                            <option value="talleres">Talleres</option>
                            <optgroup label="Detalle de Terapias">
                                <option value="detalle_flores">Flores de Bach</option>
                                <option value="detalle_geometria">Geometría Sagrada</option>
                                <option value="detalle_reiki">Reiki</option>
                                <option value="detalle_cruzankh">Cruz de Ankh</option>
                                <option value="detalle_bio">Biomagnetismo</option>
                                <option value="detalle_tameana">Tameana</option>
                            </optgroup>
                        </select>
                        <small class="text-muted">Selecciona en qué página se mostrará esta imagen</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Imagen *</label>
                        <input type="file" name="imagen" class="form-control" accept="image/*" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Título (opcional)</label>
                        <input type="text" name="titulo" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Descripción (opcional)</label>
                        <textarea name="descripcion" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Enlace (opcional)</label>
                        <input type="text" name="enlace" class="form-control" placeholder="Ej: terapias.php">
                        <small class="text-muted">Deja vacío si no quieres que la imagen tenga enlace</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Orden</label>
                        <input type="number" name="orden" class="form-control" value="0" min="0">
                        <small class="text-muted">Número menor = aparece primero</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Guardar</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php
$extra_scripts = <<<'EOT'
<script>
// Cargar carrusel al iniciar
document.addEventListener("DOMContentLoaded", function() {
    cargarCarrusel();
    cargarConfigSecciones();
});

function cargarCarrusel() {
    const seccion = document.getElementById("filtro-seccion-carrusel").value;

    fetch("../api/admin_carrusel.php?seccion=" + seccion)
        .then(response => response.json())
        .then(data => {
            const tbody = document.getElementById("tabla-carrusel");

            if (data.slides && data.slides.length > 0) {
                tbody.innerHTML = data.slides.map(slide => `
                    <tr>
                        <td><img src="../${slide.imagen}" style="width: 80px; height: 50px; object-fit: cover; border-radius: 5px;"></td>
                        <td>${slide.seccion}</td>
                        <td>${slide.titulo || "-"}</td>
                        <td>${slide.descripcion || "-"}</td>
                        <td>${slide.enlace || "-"}</td>
                        <td>${slide.orden}</td>
                        <td><span class="badge ${slide.activo == 1 ? "bg-success" : "bg-secondary"}">${slide.activo == 1 ? "Activo" : "Inactivo"}</span></td>
                        <td>
                            <button class="btn btn-sm btn-warning" onclick="editarSlide(${slide.id})">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <button class="btn btn-sm btn-danger" onclick="eliminarSlide(${slide.id})">
                                <i class="bi bi-trash"></i>
                            </button>
                        </td>
                    </tr>
                `).join("");
            } else {
                tbody.innerHTML = "<tr><td colspan=\"8\" class=\"text-center\">No hay imágenes en el carrusel</td></tr>";
            }
        })
        .catch(error => {
            console.error("Error:", error);
            document.getElementById("tabla-carrusel").innerHTML =
                "<tr><td colspan=\"8\" class=\"text-center text-danger\">Error al cargar carrusel</td></tr>";
        });
}

function cargarConfigSecciones() {
    fetch("../api/admin_carrusel_secciones.php")
        .then(response => response.json())
        .then(data => {
            const container = document.getElementById("config-secciones-carrusel");

            if (data.success && data.secciones) {
                // Mapeo de nombres amigables para las secciones
                const nombresSeccion = {
                    'index': 'Página Principal',
                    'tienda': 'Tienda',
                    'terapias': 'Terapias',
                    'talleres': 'Talleres',
                    'detalle_flores': 'Flores de Bach',
                    'detalle_geometria': 'Geometría Sagrada',
                    'detalle_reiki': 'Reiki',
                    'detalle_cruzankh': 'Cruz de Ankh',
                    'detalle_bio': 'Biomagnetismo',
                    'detalle_tameana': 'Tameana'
                };

                let html = '';
                data.secciones.forEach(seccion => {
                    const checked = seccion.habilitado == 1 ? 'checked' : '';
                    const nombreAmigable = seccion.nombre || nombresSeccion[seccion.seccion] || seccion.seccion;
                    html += `
                        <div class="col-md-3 mb-2">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="toggle-${seccion.seccion}"
                                       ${checked} onchange="toggleSeccionCarrusel('${seccion.seccion}', this.checked)">
                                <label class="form-check-label" for="toggle-${seccion.seccion}">
                                    ${nombreAmigable}
                                </label>
                            </div>
                        </div>
                    `;
                });
                container.innerHTML = html;
            } else {
                container.innerHTML = '<div class="col-12"><small class="text-danger">Error al cargar configuración</small></div>';
            }
        })
        .catch(error => {
            console.error('Error:', error);
            document.getElementById("config-secciones-carrusel").innerHTML =
                '<div class="col-12"><small class="text-danger">Error al cargar configuración</small></div>';
        });
}

function toggleSeccionCarrusel(seccion, habilitado) {
    fetch("../api/admin_carrusel_secciones.php", {
        method: "PUT",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded"
        },
        body: "seccion=" + encodeURIComponent(seccion) + "&habilitado=" + (habilitado ? 1 : 0)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            console.log("Configuración actualizada");
        } else {
            alert("Error al actualizar configuración: " + (data.message || "Unknown error"));
        }
    })
    .catch(error => {
        console.error("Error:", error);
        alert("Error al actualizar configuración");
    });
}

// Enviar formulario
document.getElementById("formNuevoSlide").addEventListener("submit", function(e) {
    e.preventDefault();

    const formData = new FormData(this);

    fetch("../api/admin_guardar_slide.php", {
        method: "POST",
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert("Imagen guardada correctamente");
            bootstrap.Modal.getInstance(document.getElementById("modalNuevoSlide")).hide();
            this.reset();
            cargarCarrusel();
        } else {
            alert("Error: " + data.message);
        }
    })
    .catch(error => {
        console.error("Error:", error);
        alert("Error al guardar la imagen");
    });
});

function editarSlide(id) {
    alert("Función de edición por implementar");
}

function eliminarSlide(id) {
    if (confirm("¿Estás seguro de eliminar esta imagen?")) {
        fetch("../api/admin_eliminar_slide.php?id=" + id)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert("Imagen eliminada");
                    cargarCarrusel();
                } else {
                    alert("Error al eliminar");
                }
            });
    }
}
</script>
EOT;

include 'admin_footer.php';
?>
