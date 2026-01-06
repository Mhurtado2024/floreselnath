<?php
$page_title = 'Gestión de Cupones';
require_once '../config/session.php';
require_once 'admin_header.php';
require_once '../config/cupones.php';
require_once '../config/database.php';

// Obtener estadísticas
try {
    $pdo = getDBConnection();

    // Total cupones activos
    $stmt = $pdo->query("SELECT COUNT(*) FROM cupones WHERE activo = 1 AND usado = 0 AND fecha_expiracion > NOW()");
    $cupones_activos = $stmt->fetchColumn();

    // Total cupones usados
    $stmt = $pdo->query("SELECT COUNT(*) FROM cupones WHERE usado = 1");
    $cupones_usados = $stmt->fetchColumn();

    // Cupones próximos a expirar (7 días)
    $stmt = $pdo->query("SELECT COUNT(*) FROM cupones WHERE activo = 1 AND usado = 0 AND fecha_expiracion BETWEEN NOW() AND DATE_ADD(NOW(), INTERVAL 7 DAY)");
    $cupones_expirando = $stmt->fetchColumn();

    // Total descuentos aplicados
    $stmt = $pdo->query("SELECT COALESCE(SUM(descuento_porcentaje), 0) FROM cupones WHERE usado = 1");
    $total_descuentos = $stmt->fetchColumn();

} catch (Exception $e) {
    error_log("Error al obtener estadísticas: " . $e->getMessage());
    $cupones_activos = 0;
    $cupones_usados = 0;
    $cupones_expirando = 0;
    $total_descuentos = 0;
}
?>

<div class="admin-container">
    <h1 class="mb-4">
        <i class="bi bi-tag-fill"></i> Gestión de Cupones
    </h1>

    <!-- Estadísticas -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card stat-card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h6 class="text-white-50 mb-1">Cupones Activos</h6>
                            <h2 class="mb-0"><?= $cupones_activos ?></h2>
                        </div>
                        <i class="bi bi-check-circle fs-1 opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h6 class="text-white-50 mb-1">Cupones Usados</h6>
                            <h2 class="mb-0"><?= $cupones_usados ?></h2>
                        </div>
                        <i class="bi bi-cart-check fs-1 opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card bg-warning text-dark">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h6 class="opacity-75 mb-1">Por Expirar (7d)</h6>
                            <h2 class="mb-0"><?= $cupones_expirando ?></h2>
                        </div>
                        <i class="bi bi-clock-history fs-1 opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card bg-info text-white">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h6 class="text-white-50 mb-1">Desc. Aplicados</h6>
                            <h2 class="mb-0"><?= number_format($total_descuentos, 0) ?>%</h2>
                        </div>
                        <i class="bi bi-percent fs-1 opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Botones de acción -->
    <div class="mb-3">
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#crearCuponModal">
            <i class="bi bi-plus-circle"></i> Crear Cupón Manual
        </button>
        <button class="btn btn-secondary" onclick="desactivarExpirados()">
            <i class="bi bi-trash"></i> Desactivar Expirados
        </button>
        <button class="btn btn-info text-white" onclick="cargarCupones()">
            <i class="bi bi-arrow-clockwise"></i> Actualizar
        </button>
    </div>

    <!-- Filtros -->
    <div class="card mb-3">
        <div class="card-body">
            <div class="row">
                <div class="col-md-3">
                    <label>Estado</label>
                    <select class="form-select" id="filtroEstado" onchange="cargarCupones()">
                        <option value="todos">Todos</option>
                        <option value="activos" selected>Activos</option>
                        <option value="usados">Usados</option>
                        <option value="expirados">Expirados</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label>Tipo</label>
                    <select class="form-select" id="filtroTipo" onchange="cargarCupones()">
                        <option value="todos">Todos</option>
                        <option value="registro">Registro</option>
                        <option value="promocion">Promoción</option>
                        <option value="manual">Manual</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label>Buscar</label>
                    <input type="text" class="form-control" id="buscarCupon" placeholder="Código, email o nombre de usuario...">
                </div>
            </div>
        </div>
    </div>

    <!-- Tabla de cupones -->
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover" id="tablaCupones">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Código</th>
                            <th>Usuario</th>
                            <th>Tipo</th>
                            <th>Descuento</th>
                            <th>Creación</th>
                            <th>Expiración</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody id="cuponesBody">
                        <tr>
                            <td colspan="9" class="text-center">
                                <div class="spinner-border text-primary" role="status">
                                    <span class="visually-hidden">Cargando...</span>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Crear Cupón -->
<div class="modal fade" id="crearCuponModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Crear Cupón Manual</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="formCrearCupon">
                    <div class="mb-3">
                        <label class="form-label">Usuario (Email)</label>
                        <input type="email" class="form-control" id="userEmail" required>
                        <div class="form-text">Email del usuario registrado</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Código del Cupón</label>
                        <div class="input-group">
                            <input type="text" class="form-control" id="codigoCupon" required maxlength="20">
                            <button class="btn btn-outline-secondary" type="button" onclick="generarCodigoAleatorio()">
                                <i class="bi bi-shuffle"></i> Generar
                            </button>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Descuento (%)</label>
                        <input type="number" class="form-control" id="descuento" min="1" max="100" value="10" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Días de Vigencia</label>
                        <input type="number" class="form-control" id="diasVigencia" min="1" max="365" value="30" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tipo</label>
                        <select class="form-select" id="tipoCupon">
                            <option value="manual">Manual</option>
                            <option value="promocion">Promoción</option>
                        </select>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="crearCupon()">
                    <i class="bi bi-save"></i> Crear Cupón
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Ver Detalles -->
<div class="modal fade" id="detallesCuponModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detalles del Cupón</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="detallesCuponBody">
                <!-- Se llenará dinámicamente -->
            </div>
        </div>
    </div>
</div>

<style>
.stat-card {
    border: none;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    transition: transform 0.3s ease;
}

.stat-card:hover {
    transform: translateY(-5px);
}

.badge-tipo {
    font-size: 0.75rem;
    padding: 0.35em 0.65em;
}

.table th {
    background-color: #f8f9fa;
    font-weight: 600;
}

.btn-icon {
    padding: 0.25rem 0.5rem;
    font-size: 0.875rem;
}
</style>

<script>
let cuponesData = [];

// Cargar cupones al iniciar
document.addEventListener('DOMContentLoaded', () => {
    cargarCupones();

    // Buscar en tiempo real
    document.getElementById('buscarCupon').addEventListener('input', filtrarCupones);
});

async function cargarCupones() {
    const estado = document.getElementById('filtroEstado').value;
    const tipo = document.getElementById('filtroTipo').value;

    try {
        const response = await fetch(`api/cupones.php?estado=${estado}&tipo=${tipo}`);
        const data = await response.json();

        if (data.success) {
            cuponesData = data.cupones;
            mostrarCupones(cuponesData);
        } else {
            mostrarError('Error al cargar cupones: ' + (data.message || 'Error desconocido'));
        }
    } catch (error) {
        console.error('Error:', error);
        mostrarError('Error de conexión al cargar cupones');
    }
}

function mostrarCupones(cupones) {
    const tbody = document.getElementById('cuponesBody');

    if (cupones.length === 0) {
        tbody.innerHTML = '<tr><td colspan="9" class="text-center text-muted py-4">No se encontraron cupones</td></tr>';
        return;
    }

    tbody.innerHTML = cupones.map(cupon => {
        const estado = obtenerEstadoCupon(cupon);
        const badgeEstado = obtenerBadgeEstado(estado);
        const badgeTipo = obtenerBadgeTipo(cupon.tipo);

        return `
            <tr>
                <td>${cupon.id}</td>
                <td>
                    <code class="text-primary fw-bold">${cupon.codigo}</code>
                </td>
                <td>
                    <div>${cupon.nombre_usuario || 'N/A'}</div>
                    <small class="text-muted">${cupon.email_usuario || 'N/A'}</small>
                </td>
                <td>${badgeTipo}</td>
                <td><strong>${cupon.descuento_porcentaje}%</strong></td>
                <td><small>${formatearFecha(cupon.fecha_creacion)}</small></td>
                <td><small>${formatearFecha(cupon.fecha_expiracion)}</small></td>
                <td>${badgeEstado}</td>
                <td>
                    <button class="btn btn-sm btn-info btn-icon" onclick="verDetalles(${cupon.id})" title="Ver detalles">
                        <i class="bi bi-eye"></i>
                    </button>
                    ${estado === 'Activo' ? `
                        <button class="btn btn-sm btn-danger btn-icon" onclick="desactivarCupon(${cupon.id})" title="Desactivar">
                            <i class="bi bi-x-circle"></i>
                        </button>
                    ` : ''}
                </td>
            </tr>
        `;
    }).join('');
}

function filtrarCupones() {
    const busqueda = document.getElementById('buscarCupon').value.toLowerCase();

    if (!busqueda) {
        mostrarCupones(cuponesData);
        return;
    }

    const filtrados = cuponesData.filter(cupon => {
        return cupon.codigo.toLowerCase().includes(busqueda) ||
               (cupon.email_usuario && cupon.email_usuario.toLowerCase().includes(busqueda)) ||
               (cupon.nombre_usuario && cupon.nombre_usuario.toLowerCase().includes(busqueda));
    });

    mostrarCupones(filtrados);
}

function obtenerEstadoCupon(cupon) {
    if (cupon.usado == 1) return 'Usado';
    if (cupon.activo == 0) return 'Desactivado';

    const ahora = new Date();
    const expiracion = new Date(cupon.fecha_expiracion);

    if (expiracion < ahora) return 'Expirado';
    return 'Activo';
}

function obtenerBadgeEstado(estado) {
    const badges = {
        'Activo': '<span class="badge bg-success">Activo</span>',
        'Usado': '<span class="badge bg-primary">Usado</span>',
        'Expirado': '<span class="badge bg-danger">Expirado</span>',
        'Desactivado': '<span class="badge bg-secondary">Desactivado</span>'
    };
    return badges[estado] || '<span class="badge bg-secondary">Desconocido</span>';
}

function obtenerBadgeTipo(tipo) {
    const badges = {
        'registro': '<span class="badge bg-info badge-tipo">Registro</span>',
        'promocion': '<span class="badge bg-warning text-dark badge-tipo">Promoción</span>',
        'manual': '<span class="badge bg-secondary badge-tipo">Manual</span>'
    };
    return badges[tipo] || '<span class="badge bg-secondary badge-tipo">' + tipo + '</span>';
}

function formatearFecha(fecha) {
    const d = new Date(fecha);
    return d.toLocaleDateString('es-CL', {
        year: 'numeric',
        month: '2-digit',
        day: '2-digit',
        hour: '2-digit',
        minute: '2-digit'
    });
}

function generarCodigoAleatorio() {
    const prefijo = 'ELNATH';
    const random = Math.random().toString(36).substring(2, 10).toUpperCase();
    document.getElementById('codigoCupon').value = prefijo + random;
}

async function crearCupon() {
    const email = document.getElementById('userEmail').value;
    const codigo = document.getElementById('codigoCupon').value;
    const descuento = document.getElementById('descuento').value;
    const diasVigencia = document.getElementById('diasVigencia').value;
    const tipo = document.getElementById('tipoCupon').value;

    if (!email || !codigo || !descuento || !diasVigencia) {
        alert('Por favor completa todos los campos');
        return;
    }

    try {
        const response = await fetch('api/cupones.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                accion: 'crear',
                email, codigo, descuento, diasVigencia, tipo
            })
        });

        const data = await response.json();

        if (data.success) {
            bootstrap.Modal.getInstance(document.getElementById('crearCuponModal')).hide();
            document.getElementById('formCrearCupon').reset();
            mostrarExito('Cupón creado exitosamente');
            cargarCupones();
            location.reload(); // Recargar para actualizar estadísticas
        } else {
            mostrarError(data.message || 'Error al crear cupón');
        }
    } catch (error) {
        console.error('Error:', error);
        mostrarError('Error de conexión');
    }
}

async function verDetalles(cuponId) {
    const cupon = cuponesData.find(c => c.id == cuponId);
    if (!cupon) return;

    const estado = obtenerEstadoCupon(cupon);
    const diasRestantes = Math.ceil((new Date(cupon.fecha_expiracion) - new Date()) / (1000 * 60 * 60 * 24));

    document.getElementById('detallesCuponBody').innerHTML = `
        <div class="row">
            <div class="col-md-6 mb-3">
                <strong>Código:</strong><br>
                <code class="fs-5 text-primary">${cupon.codigo}</code>
            </div>
            <div class="col-md-6 mb-3">
                <strong>Estado:</strong><br>
                ${obtenerBadgeEstado(estado)}
            </div>
            <div class="col-md-6 mb-3">
                <strong>Usuario:</strong><br>
                ${cupon.nombre_usuario || 'N/A'}<br>
                <small class="text-muted">${cupon.email_usuario || 'N/A'}</small>
            </div>
            <div class="col-md-6 mb-3">
                <strong>Tipo:</strong><br>
                ${obtenerBadgeTipo(cupon.tipo)}
            </div>
            <div class="col-md-6 mb-3">
                <strong>Descuento:</strong><br>
                <span class="fs-4 text-success">${cupon.descuento_porcentaje}%</span>
            </div>
            <div class="col-md-6 mb-3">
                <strong>Días restantes:</strong><br>
                <span class="${diasRestantes > 0 ? 'text-primary' : 'text-danger'}">${diasRestantes > 0 ? diasRestantes : 0} días</span>
            </div>
            <div class="col-md-6 mb-3">
                <strong>Fecha creación:</strong><br>
                ${formatearFecha(cupon.fecha_creacion)}
            </div>
            <div class="col-md-6 mb-3">
                <strong>Fecha expiración:</strong><br>
                ${formatearFecha(cupon.fecha_expiracion)}
            </div>
            ${cupon.usado == 1 ? `
                <div class="col-md-6 mb-3">
                    <strong>Fecha uso:</strong><br>
                    ${formatearFecha(cupon.fecha_uso)}
                </div>
                <div class="col-md-6 mb-3">
                    <strong>Pedido ID:</strong><br>
                    ${cupon.pedido_id || 'N/A'}
                </div>
            ` : ''}
            <div class="col-12 mb-3">
                <strong>Recordatorios enviados:</strong><br>
                <span class="badge ${cupon.recordatorio_15_dias == 1 ? 'bg-success' : 'bg-secondary'}">15 días</span>
                <span class="badge ${cupon.recordatorio_7_dias == 1 ? 'bg-success' : 'bg-secondary'}">7 días</span>
                <span class="badge ${cupon.recordatorio_2_dias == 1 ? 'bg-success' : 'bg-secondary'}">2 días</span>
            </div>
        </div>
    `;

    new bootstrap.Modal(document.getElementById('detallesCuponModal')).show();
}

async function desactivarCupon(cuponId) {
    if (!confirm('¿Estás seguro de desactivar este cupón?')) return;

    try {
        const response = await fetch('api/cupones.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ accion: 'desactivar', cupon_id: cuponId })
        });

        const data = await response.json();

        if (data.success) {
            mostrarExito('Cupón desactivado');
            cargarCupones();
            location.reload();
        } else {
            mostrarError(data.message || 'Error al desactivar');
        }
    } catch (error) {
        console.error('Error:', error);
        mostrarError('Error de conexión');
    }
}

async function desactivarExpirados() {
    if (!confirm('¿Desactivar todos los cupones expirados?')) return;

    try {
        const response = await fetch('api/cupones.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ accion: 'desactivar_expirados' })
        });

        const data = await response.json();

        if (data.success) {
            mostrarExito(`${data.cantidad} cupones desactivados`);
            cargarCupones();
            location.reload();
        } else {
            mostrarError(data.message || 'Error');
        }
    } catch (error) {
        console.error('Error:', error);
        mostrarError('Error de conexión');
    }
}

function mostrarExito(mensaje) {
    alert(mensaje); // Puedes reemplazar con un toast más elegante
}

function mostrarError(mensaje) {
    alert('Error: ' + mensaje);
}
</script>

<?php require_once 'admin_footer.php'; ?>
