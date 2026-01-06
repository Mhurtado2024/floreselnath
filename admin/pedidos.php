<?php
require_once '../config/session.php';
require_once '../config/database.php';

// Configurar variables para el header
$page_title = 'Gestión de Pedidos';

include 'admin_header.php';
?>

<!-- Contenido de la página -->
<div class="admin-header">
    <div class="container">
        <h1><i class="bi bi-cart-check"></i> Gestión de Pedidos</h1>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <!-- Filtros -->
        <div class="row align-items-end mb-4">
            <div class="col-md-3">
                <label class="form-label">Estado</label>
                <select class="form-select" id="filtro-estado" onchange="cargarPedidos()">
                    <option value="">Todos</option>
                    <option value="pendiente">Pendiente</option>
                    <option value="confirmado">Confirmado</option>
                    <option value="preparando">Preparando</option>
                    <option value="enviado">Enviado</option>
                    <option value="entregado">Entregado</option>
                    <option value="cancelado">Cancelado</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Búsqueda</label>
                <input type="text" class="form-control" id="filtro-busqueda" placeholder="Número de pedido o cliente">
            </div>
            <div class="col-md-2">
                <button class="btn btn-primary w-100" onclick="cargarPedidos()">
                    <i class="bi bi-search"></i> Buscar
                </button>
            </div>
            <div class="col-md-2">
                <button class="btn btn-success w-100" onclick="cargarPedidos()">
                    <i class="bi bi-arrow-clockwise"></i> Actualizar
                </button>
            </div>
        </div>

        <!-- Tabla de pedidos -->
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Pedido</th>
                        <th>Fecha</th>
                        <th>Cliente</th>
                        <th>Contacto</th>
                        <th>Total</th>
                        <th>Entrega</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody id="tabla-pedidos">
                    <tr>
                        <td colspan="8" class="text-center">Cargando pedidos...</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal para ver detalles del pedido -->
<div class="modal fade" id="modalDetallePedido" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detalle del Pedido</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="contenido-detalle-pedido">
                Cargando...
            </div>
        </div>
    </div>
</div>

<?php
$extra_scripts = <<<'EOD'
<script>
// Cargar pedidos al iniciar
document.addEventListener("DOMContentLoaded", function() {
    cargarPedidos();
});

function cargarPedidos() {
    const estado = document.getElementById("filtro-estado").value;
    const busqueda = document.getElementById("filtro-busqueda").value;

    fetch("../api/admin_pedidos.php?estado=" + estado + "&busqueda=" + busqueda)
        .then(response => response.json())
        .then(data => {
            const tbody = document.getElementById("tabla-pedidos");

            if (data.success && data.pedidos && data.pedidos.length > 0) {
                tbody.innerHTML = data.pedidos.map(pedido => `
                    <tr>
                        <td><strong>#${pedido.id}</strong></td>
                        <td>${pedido.fecha_pedido || "N/A"}</td>
                        <td>${pedido.nombre_cliente}</td>
                        <td>
                            ${pedido.email_cliente || "N/A"}<br>
                            <small>${pedido.telefono_cliente || ""}</small>
                        </td>
                        <td><strong>$${Number(pedido.total).toLocaleString("es-CL")}</strong></td>
                        <td>${pedido.tipo_entrega}</td>
                        <td><span class="badge bg-${getBadgeColor(pedido.estado)}">${pedido.estado}</span></td>
                        <td>
                            <button class="btn btn-sm btn-info" onclick="verDetalle(${pedido.id})" title="Ver detalles">
                                <i class="bi bi-eye"></i>
                            </button>
                            <button class="btn btn-sm btn-warning" onclick="cambiarEstado(${pedido.id}, '${pedido.estado}')" title="Cambiar estado">
                                <i class="bi bi-pencil"></i>
                            </button>
                        </td>
                    </tr>
                `).join("");
            } else {
                tbody.innerHTML = "<tr><td colspan=\"8\" class=\"text-center\">No hay pedidos</td></tr>";
            }
        })
        .catch(error => {
            console.error("Error:", error);
            document.getElementById("tabla-pedidos").innerHTML =
                "<tr><td colspan=\"8\" class=\"text-center text-danger\">Error al cargar pedidos</td></tr>";
        });
}

function getBadgeColor(estado) {
    const colores = {
        "pendiente": "warning",
        "confirmado": "info",
        "preparando": "primary",
        "enviado": "secondary",
        "entregado": "success",
        "cancelado": "danger"
    };
    return colores[estado] || "secondary";
}

function verDetalle(id) {
    fetch("../api/admin_pedido_detalle.php?id=" + id)
        .then(response => response.json())
        .then(data => {
            const modal = new bootstrap.Modal(document.getElementById("modalDetallePedido"));
            document.getElementById("contenido-detalle-pedido").innerHTML = generarHTMLDetalle(data);
            modal.show();
        });
}

function generarHTMLDetalle(pedido) {
    return `
        <div class="row">
            <div class="col-md-6">
                <h6>Información del Cliente</h6>
                <p><strong>Nombre:</strong> ${pedido.nombre_cliente}</p>
                <p><strong>Email:</strong> ${pedido.email}</p>
                <p><strong>Teléfono:</strong> ${pedido.telefono || "N/A"}</p>
            </div>
            <div class="col-md-6">
                <h6>Información de Entrega</h6>
                <p><strong>Tipo:</strong> ${pedido.tipo_entrega}</p>
                <p><strong>Dirección:</strong> ${pedido.direccion || "N/A"}</p>
                <p><strong>Comuna:</strong> ${pedido.comuna || "N/A"}</p>
            </div>
        </div>
        <hr>
        <h6>Productos</h6>
        <table class="table table-sm">
            <thead>
                <tr>
                    <th>Producto</th>
                    <th>Cantidad</th>
                    <th>Precio</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                ${pedido.items.map(item => `
                    <tr>
                        <td>${item.nombre}</td>
                        <td>${item.cantidad}</td>
                        <td>$${Number(item.precio).toLocaleString()}</td>
                        <td>$${Number(item.subtotal).toLocaleString()}</td>
                    </tr>
                `).join("")}
            </tbody>
        </table>
        <div class="text-end">
            <h5>Total: $${Number(pedido.total).toLocaleString()}</h5>
        </div>
    `;
}

function cambiarEstado(id, estadoActual) {
    // Mostrar opciones de estado
    const estados = [
        { value: 'pendiente', label: 'Pendiente', color: 'warning' },
        { value: 'confirmado', label: 'Confirmado', color: 'info' },
        { value: 'preparando', label: 'Preparando', color: 'primary' },
        { value: 'enviado', label: 'Enviado', color: 'secondary' },
        { value: 'entregado', label: 'Entregado', color: 'success' },
        { value: 'cancelado', label: 'Cancelado', color: 'danger' }
    ];

    let opciones = estados.map(e =>
        `<button class="btn btn-${e.color} btn-sm m-1" onclick="actualizarEstado(${id}, '${e.value}')">${e.label}</button>`
    ).join('');

    const contenido = `
        <p><strong>Estado actual:</strong> <span class="badge bg-${getBadgeColor(estadoActual)}">${estadoActual}</span></p>
        <p>Selecciona el nuevo estado:</p>
        ${opciones}
    `;

    document.getElementById('contenido-detalle-pedido').innerHTML = contenido;
    const modal = new bootstrap.Modal(document.getElementById('modalDetallePedido'));
    document.querySelector('#modalDetallePedido .modal-title').textContent = 'Cambiar Estado del Pedido #' + id;
    modal.show();
}

function actualizarEstado(id, nuevoEstado) {
    if (!confirm(`¿Confirmar cambio de estado a "${nuevoEstado}"?`)) {
        return;
    }

    fetch('../api/admin_actualizar_estado.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ pedido_id: id, nuevo_estado: nuevoEstado })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Estado actualizado correctamente');
            bootstrap.Modal.getInstance(document.getElementById('modalDetallePedido')).hide();
            cargarPedidos();
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(error => {
        alert('Error al actualizar estado');
        console.error(error);
    });
}
</script>
EOD;

include 'admin_footer.php';
?>
