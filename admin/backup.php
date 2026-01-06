<?php
require_once '../config/session.php';
require_once '../config/database.php';

$page_title = 'Backup de Base de Datos';
require_once 'admin_header.php';
?>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <h4 class="mb-0">
                    <i class="bi bi-database"></i> Backup y Restauración de Base de Datos
                </h4>
            </div>
            <div class="card-body">

                <!-- Sección: Crear Backup -->
                <div class="mb-5">
                    <h5 class="mb-3">
                        <i class="bi bi-cloud-arrow-down"></i> Crear Nuevo Backup
                    </h5>
                    <p class="text-muted">
                        Genera un respaldo completo de la base de datos incluyendo: tablas, datos, procedimientos almacenados, vistas, triggers y funciones.
                    </p>
                    <div class="btn-group mb-3" role="group">
                        <button id="btn-crear-backup" class="btn btn-success">
                            <i class="bi bi-file-earmark-zip"></i> Crear Backup (Archivo SQL)
                        </button>
                        <button id="btn-crear-backup-db" class="btn btn-primary">
                            <i class="bi bi-database-add"></i> Crear Backup (Base de Datos)
                        </button>
                    </div>
                    <div id="backup-progress" class="mt-3" style="display: none;">
                        <div class="spinner-border spinner-border-sm text-success me-2" role="status">
                            <span class="visually-hidden">Creando backup...</span>
                        </div>
                        <span id="backup-progress-text">Creando backup, por favor espera...</span>
                    </div>
                </div>

                <hr>

                <!-- Sección: Backups como Bases de Datos -->
                <div class="mb-5">
                    <h5 class="mb-3">
                        <i class="bi bi-database-check"></i> Backups en Bases de Datos
                    </h5>
                    <p class="text-muted">
                        Bases de datos de respaldo creadas en el servidor MySQL. Visibles en phpMyAdmin.
                    </p>
                    <button id="btn-refrescar-db" class="btn btn-sm btn-outline-primary mb-3">
                        <i class="bi bi-arrow-clockwise"></i> Refrescar Lista
                    </button>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle" id="tabla-backups-db">
                            <thead class="table-light">
                                <tr>
                                    <th>Nombre de Base de Datos</th>
                                    <th>Fecha de Creación</th>
                                    <th>Tablas</th>
                                    <th>Registros</th>
                                    <th>Tamaño</th>
                                    <th class="text-center">Acciones</th>
                                </tr>
                            </thead>
                            <tbody id="lista-backups-db">
                                <tr>
                                    <td colspan="6" class="text-center">
                                        <div class="spinner-border text-primary" role="status">
                                            <span class="visually-hidden">Cargando...</span>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div id="no-backups-db" style="display: none;" class="alert alert-info">
                        <i class="bi bi-info-circle"></i> No hay backups de bases de datos. Crea uno usando el botón de arriba.
                    </div>
                </div>

                <hr>

                <!-- Sección: Listado de Backups -->
                <div class="mb-4">
                    <h5 class="mb-3">
                        <i class="bi bi-archive"></i> Backups Disponibles
                    </h5>
                    <button id="btn-refrescar-lista" class="btn btn-sm btn-outline-primary mb-3">
                        <i class="bi bi-arrow-clockwise"></i> Refrescar Lista
                    </button>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle" id="tabla-backups">
                            <thead class="table-light">
                                <tr>
                                    <th>Nombre del Archivo</th>
                                    <th>Fecha de Creación</th>
                                    <th>Tamaño</th>
                                    <th class="text-center">Acciones</th>
                                </tr>
                            </thead>
                            <tbody id="lista-backups">
                                <tr>
                                    <td colspan="4" class="text-center">
                                        <div class="spinner-border text-primary" role="status">
                                            <span class="visually-hidden">Cargando...</span>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div id="no-backups" style="display: none;" class="alert alert-info">
                        <i class="bi bi-info-circle"></i> No hay backups disponibles. Crea uno usando el botón de arriba.
                    </div>
                </div>

                <hr>

                <!-- Sección: Información -->
                <div class="alert alert-warning">
                    <h6><i class="bi bi-exclamation-triangle"></i> Información Importante:</h6>
                    <ul class="mb-0">
                        <li>Los backups se guardan en la carpeta <code>backups/</code> del proyecto</li>
                        <li>Cada backup incluye la estructura completa y todos los datos de la base de datos</li>
                        <li>Los backups son archivos SQL que pueden ejecutarse en phpMyAdmin para restaurar</li>
                        <li>Se recomienda crear backups antes de hacer cambios importantes en la base de datos</li>
                        <li>Los backups pueden ocupar espacio considerable dependiendo del tamaño de la base de datos</li>
                    </ul>
                </div>

            </div>
        </div>
    </div>
</div>

<!-- Modal de Confirmación para Eliminar -->
<div class="modal fade" id="modalConfirmarEliminar" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">
                    <i class="bi bi-exclamation-triangle"></i> Confirmar Eliminación
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>¿Estás seguro de que deseas eliminar este backup?</p>
                <p class="fw-bold" id="nombre-backup-eliminar"></p>
                <p class="text-danger mb-0">
                    <i class="bi bi-info-circle"></i> Esta acción no se puede deshacer.
                </p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-danger" id="confirmar-eliminar">
                    <i class="bi bi-trash"></i> Eliminar Backup
                </button>
            </div>
        </div>
    </div>
</div>

<script>
let backupAEliminar = null;

// Cargar lista de backups al cargar la página
document.addEventListener('DOMContentLoaded', function() {
    // Ejecutar setup automático primero
    setupBackupSystem().then(() => {
        cargarListaBackups();
        cargarListaBackupsDB();
    });
});

// Ejecutar setup automático del sistema de backup
async function setupBackupSystem() {
    try {
        const response = await fetch('api/setup_backup.php');
        const data = await response.json();

        if (data.success) {
            console.log('Sistema de backup configurado:', data.details);
        } else {
            console.error('Error en setup:', data.error);
        }
    } catch (error) {
        console.error('Error al configurar sistema de backup:', error);
    }
}

// Crear nuevo backup
document.getElementById('btn-crear-backup').addEventListener('click', function() {
    const btn = this;
    const progress = document.getElementById('backup-progress');

    btn.disabled = true;
    progress.style.display = 'block';

    fetch('api/backup_database.php?accion=crear_backup', {
        method: 'POST'
    })
    .then(response => {
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.text();
    })
    .then(text => {
        try {
            return JSON.parse(text);
        } catch (e) {
            console.error('Response text:', text);
            throw new Error('La respuesta del servidor no es JSON válido. Revisa la consola para más detalles.');
        }
    })
    .then(data => {
        if (data.success) {
            Swal.fire({
                icon: 'success',
                title: 'Backup Creado',
                html: `
                    <p><strong>Archivo:</strong> ${data.filename}</p>
                    <p><strong>Tamaño:</strong> ${data.size}</p>
                    <p class="text-muted mb-0">El backup se creó exitosamente</p>
                `,
                confirmButtonColor: '#667eea'
            });
            cargarListaBackups();
        } else {
            throw new Error(data.error || 'Error al crear backup');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: error.message || 'No se pudo crear el backup',
            confirmButtonColor: '#667eea'
        });
    })
    .finally(() => {
        btn.disabled = false;
        progress.style.display = 'none';
    });
});

// Refrescar lista de backups
document.getElementById('btn-refrescar-lista').addEventListener('click', function() {
    cargarListaBackups();
});

// Función para cargar lista de backups
function cargarListaBackups() {
    const tbody = document.getElementById('lista-backups');
    const noBackups = document.getElementById('no-backups');

    tbody.innerHTML = `
        <tr>
            <td colspan="4" class="text-center">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Cargando...</span>
                </div>
            </td>
        </tr>
    `;

    fetch('api/backup_database.php?accion=listar_backups')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                if (data.backups.length === 0) {
                    tbody.innerHTML = '';
                    noBackups.style.display = 'block';
                    document.getElementById('tabla-backups').style.display = 'none';
                } else {
                    noBackups.style.display = 'none';
                    document.getElementById('tabla-backups').style.display = 'table';

                    tbody.innerHTML = data.backups.map(backup => `
                        <tr>
                            <td>
                                <i class="bi bi-file-earmark-zip text-primary"></i>
                                <code>${backup.filename}</code>
                            </td>
                            <td>
                                <i class="bi bi-calendar3"></i>
                                ${backup.date}
                            </td>
                            <td>
                                <span class="badge bg-info">
                                    <i class="bi bi-hdd"></i> ${backup.size}
                                </span>
                            </td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-success me-1" onclick="descargarBackup('${backup.filename}')" title="Descargar">
                                    <i class="bi bi-download"></i>
                                </button>
                                <button class="btn btn-sm btn-danger" onclick="confirmarEliminar('${backup.filename}')" title="Eliminar">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>
                    `).join('');
                }
            } else {
                throw new Error(data.error || 'Error al cargar backups');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            tbody.innerHTML = `
                <tr>
                    <td colspan="4" class="text-center text-danger">
                        <i class="bi bi-exclamation-circle"></i>
                        Error al cargar backups: ${error.message}
                    </td>
                </tr>
            `;
        });
}

// Descargar backup
function descargarBackup(filename) {
    window.location.href = `api/backup_database.php?accion=descargar_backup&filename=${encodeURIComponent(filename)}`;
}

// Confirmar eliminación
function confirmarEliminar(filename) {
    backupAEliminar = filename;
    document.getElementById('nombre-backup-eliminar').textContent = filename;
    const modal = new bootstrap.Modal(document.getElementById('modalConfirmarEliminar'));
    modal.show();
}

// Eliminar backup confirmado
document.getElementById('confirmar-eliminar').addEventListener('click', function() {
    if (!backupAEliminar) return;

    const btn = this;
    btn.disabled = true;

    fetch('api/backup_database.php?accion=eliminar_backup', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({
            filename: backupAEliminar
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            Swal.fire({
                icon: 'success',
                title: 'Backup Eliminado',
                text: 'El backup se eliminó correctamente',
                confirmButtonColor: '#667eea',
                timer: 2000
            });

            // Cerrar modal
            const modal = bootstrap.Modal.getInstance(document.getElementById('modalConfirmarEliminar'));
            modal.hide();

            // Recargar lista
            cargarListaBackups();
            backupAEliminar = null;
        } else {
            throw new Error(data.error || 'Error al eliminar backup');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: error.message || 'No se pudo eliminar el backup',
            confirmButtonColor: '#667eea'
        });
    })
    .finally(() => {
        btn.disabled = false;
    });
});

// ============================================
// FUNCIONES PARA BACKUPS DE BASES DE DATOS
// ============================================

// Crear backup como base de datos
document.getElementById('btn-crear-backup-db').addEventListener('click', function() {
    const btn = this;
    const progress = document.getElementById('backup-progress');
    const progressText = document.getElementById('backup-progress-text');

    btn.disabled = true;
    progress.style.display = 'block';
    progressText.textContent = 'Creando base de datos de respaldo, por favor espera...';

    fetch('api/backup_database.php?accion=crear_backup_db', {
        method: 'POST'
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            Swal.fire({
                icon: 'success',
                title: 'Base de Datos de Respaldo Creada',
                html: `
                    <p><strong>Base de Datos:</strong> <code>${data.database_name}</code></p>
                    <p><strong>Tablas copiadas:</strong> ${data.tables_copied}</p>
                    <p><strong>Registros totales:</strong> ${data.total_records.toLocaleString()}</p>
                    <p class="text-success mb-0"><i class="bi bi-check-circle"></i> Visible en phpMyAdmin</p>
                `,
                confirmButtonColor: '#667eea'
            });
            cargarListaBackupsDB();
        } else {
            throw new Error(data.error || 'Error al crear backup de base de datos');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: error.message || 'No se pudo crear el backup de base de datos',
            confirmButtonColor: '#667eea'
        });
    })
    .finally(() => {
        btn.disabled = false;
        progress.style.display = 'none';
    });
});

// Refrescar lista de backups DB
document.getElementById('btn-refrescar-db').addEventListener('click', function() {
    cargarListaBackupsDB();
});

// Función para cargar lista de backups de bases de datos
function cargarListaBackupsDB() {
    const tbody = document.getElementById('lista-backups-db');
    const noBackups = document.getElementById('no-backups-db');

    tbody.innerHTML = `
        <tr>
            <td colspan="6" class="text-center">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Cargando...</span>
                </div>
            </td>
        </tr>
    `;

    fetch('api/backup_database.php?accion=listar_backups_db')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                if (data.backups.length === 0) {
                    tbody.innerHTML = '';
                    noBackups.style.display = 'block';
                    document.getElementById('tabla-backups-db').style.display = 'none';
                } else {
                    noBackups.style.display = 'none';
                    document.getElementById('tabla-backups-db').style.display = 'table';

                    tbody.innerHTML = data.backups.map(backup => `
                        <tr>
                            <td>
                                <i class="bi bi-database-fill-check text-primary"></i>
                                <code>${backup.database_name}</code>
                            </td>
                            <td>
                                <i class="bi bi-calendar3"></i>
                                ${backup.fecha}
                            </td>
                            <td>
                                <span class="badge bg-secondary">${backup.tables} tablas</span>
                            </td>
                            <td>
                                <span class="badge bg-info">${parseInt(backup.records).toLocaleString()} registros</span>
                            </td>
                            <td>
                                <span class="badge bg-warning text-dark">${backup.size_mb} MB</span>
                            </td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-danger" onclick="confirmarEliminarDB('${backup.database_name}')" title="Eliminar">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>
                    `).join('');
                }
            } else {
                throw new Error(data.error || 'Error al cargar backups de bases de datos');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            tbody.innerHTML = `
                <tr>
                    <td colspan="6" class="text-center text-danger">
                        <i class="bi bi-exclamation-circle"></i>
                        Error al cargar backups: ${error.message}
                    </td>
                </tr>
            `;
        });
}

// Confirmar eliminación de backup DB
function confirmarEliminarDB(dbName) {
    Swal.fire({
        title: '¿Eliminar Base de Datos?',
        html: `
            <p>¿Estás seguro de eliminar esta base de datos de respaldo?</p>
            <p class="fw-bold text-danger"><code>${dbName}</code></p>
            <p class="text-muted">Esta acción no se puede deshacer.</p>
        `,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            eliminarBackupDB(dbName);
        }
    });
}

// Eliminar backup DB
function eliminarBackupDB(dbName) {
    fetch('api/backup_database.php?accion=eliminar_backup_db', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({
            database_name: dbName
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            Swal.fire({
                icon: 'success',
                title: 'Base de Datos Eliminada',
                text: 'La base de datos de respaldo se eliminó correctamente',
                confirmButtonColor: '#667eea',
                timer: 2000
            });

            // Recargar lista
            cargarListaBackupsDB();
        } else {
            throw new Error(data.error || 'Error al eliminar backup de base de datos');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: error.message || 'No se pudo eliminar el backup de base de datos',
            confirmButtonColor: '#667eea'
        });
    });
}
</script>

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php require_once 'admin_footer.php'; ?>
