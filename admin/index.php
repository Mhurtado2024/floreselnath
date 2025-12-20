<?php
require_once '../config/session.php';

// Sistema de autenticación simple (mejorar en producción)
$admin_password = 'admin123'; // CAMBIAR en producción

if (!isset($_SESSION['admin_logged_in'])) {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if ($_POST['password'] === $admin_password) {
            $_SESSION['admin_logged_in'] = true;
        } else {
            $error = 'Contraseña incorrecta';
        }
    }

    if (!isset($_SESSION['admin_logged_in'])) {
        ?>
        <!DOCTYPE html>
        <html lang="es">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Administración - Flores Elnath</title>
            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
            <style>
                body {
                    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                    min-height: 100vh;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                }
                .login-container {
                    background: white;
                    padding: 40px;
                    border-radius: 20px;
                    box-shadow: 0 10px 40px rgba(0,0,0,0.3);
                    max-width: 400px;
                    width: 100%;
                }
                .login-title {
                    font-family: 'Dancing Script', cursive;
                    font-size: 2.5rem;
                    color: #4a148c;
                    text-align: center;
                    margin-bottom: 30px;
                }
            </style>
            <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@700&display=swap" rel="stylesheet">
        </head>
        <body>
            <div class="login-container">
                <h1 class="login-title">Administración</h1>
                <?php if (isset($error)): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Contraseña de Administrador</label>
                        <input type="password" name="password" class="form-control" required autofocus>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Ingresar</button>
                </form>
            </div>
        </body>
        </html>
        <?php
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Administración - Flores Elnath</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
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

        .stats-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 20px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
            text-align: center;
        }

        .stats-card h3 {
            font-size: 2.5rem;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .stats-card.pendientes h3 {
            color: #ff9800;
        }

        .stats-card.confirmados h3 {
            color: #4caf50;
        }

        .stats-card.total h3 {
            color: #2196f3;
        }

        .pedidos-table {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        }

        .badge-estado {
            padding: 8px 15px;
            border-radius: 20px;
            font-size: 0.85rem;
        }

        .badge-pendiente {
            background: #fff3e0;
            color: #e65100;
        }

        .badge-confirmado {
            background: #e8f5e9;
            color: #2e7d32;
        }

        .badge-preparando {
            background: #e3f2fd;
            color: #1565c0;
        }

        .badge-enviado {
            background: #f3e5f5;
            color: #6a1b9a;
        }

        .badge-entregado {
            background: #c8e6c9;
            color: #1b5e20;
        }

        .badge-cancelado {
            background: #ffebee;
            color: #c62828;
        }

        .btn-accion {
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.85rem;
            margin: 2px;
        }

        .filtros {
            background: white;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        }
    </style>
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@700&display=swap" rel="stylesheet">
</head>
<body>
    <nav class="navbar-admin">
        <div class="container-fluid">
            <div class="d-flex justify-content-between align-items-center w-100">
                <h1 class="navbar-title text-white">Panel de Administración - Flores Elnath</h1>
                <div>
                    <a href="../index.php" class="btn btn-light me-2">
                        <i class="bi bi-house"></i> Ver Sitio
                    </a>
                    <a href="logout.php" class="btn btn-outline-light">
                        <i class="bi bi-box-arrow-right"></i> Cerrar Sesión
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <div class="admin-container">
        <!-- Estadísticas -->
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="stats-card pendientes">
                    <h3 id="stat-pendientes">0</h3>
                    <p class="text-muted mb-0">Pedidos Pendientes</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stats-card confirmados">
                    <h3 id="stat-confirmados">0</h3>
                    <p class="text-muted mb-0">Pedidos Confirmados</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stats-card total">
                    <h3 id="stat-total">0</h3>
                    <p class="text-muted mb-0">Total de Pedidos</p>
                </div>
            </div>
        </div>

        <!-- Filtros -->
        <div class="filtros">
            <div class="row align-items-end">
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
        </div>

        <!-- Tabla de pedidos -->
        <div class="pedidos-table">
            <h3 class="mb-4"><i class="bi bi-cart-check"></i> Gestión de Pedidos</h3>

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

    <!-- Modal de detalles -->
    <div class="modal fade" id="modalDetalle" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Detalles del Pedido</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="modal-body-detalle">
                    <!-- El contenido se cargará dinámicamente -->
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        async function cargarPedidos() {
            const estado = document.getElementById('filtro-estado').value;
            const busqueda = document.getElementById('filtro-busqueda').value;

            try {
                const params = new URLSearchParams();
                if (estado) params.append('estado', estado);
                if (busqueda) params.append('busqueda', busqueda);

                const response = await fetch('../api/admin_pedidos.php?' + params.toString());
                const data = await response.json();

                if (data.success) {
                    mostrarPedidos(data.pedidos);
                    actualizarEstadisticas(data.estadisticas);
                }

            } catch (error) {
                console.error('Error al cargar pedidos:', error);
                alert('Error al cargar pedidos');
            }
        }

        function mostrarPedidos(pedidos) {
            const tbody = document.getElementById('tabla-pedidos');

            if (pedidos.length === 0) {
                tbody.innerHTML = '<tr><td colspan="8" class="text-center">No hay pedidos</td></tr>';
                return;
            }

            let html = '';

            pedidos.forEach(pedido => {
                const badgeClass = `badge-${pedido.estado}`;
                const fecha = new Date(pedido.fecha_pedido).toLocaleDateString('es-CL');

                html += `
                    <tr>
                        <td><strong>${pedido.numero_pedido}</strong></td>
                        <td>${fecha}</td>
                        <td>${pedido.nombre_cliente}</td>
                        <td>
                            <small>${pedido.email_cliente}</small><br>
                            <small>${pedido.telefono_cliente}</small>
                        </td>
                        <td><strong>$${formatearPrecio(pedido.total)}</strong></td>
                        <td>
                            <span class="badge ${pedido.tipo_entrega === 'retiro' ? 'bg-info' : 'bg-primary'}">
                                ${pedido.tipo_entrega === 'retiro' ? 'Retiro' : 'Domicilio'}
                            </span>
                        </td>
                        <td><span class="badge-estado ${badgeClass}">${capitalizar(pedido.estado)}</span></td>
                        <td>
                            <button class="btn btn-sm btn-accion btn-info" onclick="verDetalle(${pedido.id})">
                                <i class="bi bi-eye"></i> Ver
                            </button>
                            <button class="btn btn-sm btn-accion btn-success" onclick="cambiarEstado(${pedido.id}, 'confirmado')">
                                <i class="bi bi-check"></i>
                            </button>
                        </td>
                    </tr>
                `;
            });

            tbody.innerHTML = html;
        }

        function actualizarEstadisticas(stats) {
            document.getElementById('stat-pendientes').textContent = stats.pendientes || 0;
            document.getElementById('stat-confirmados').textContent = stats.confirmados || 0;
            document.getElementById('stat-total').textContent = stats.total || 0;
        }

        async function verDetalle(pedidoId) {
            try {
                const response = await fetch(`../api/admin_pedido_detalle.php?id=${pedidoId}`);
                const data = await response.json();

                if (data.success) {
                    mostrarModalDetalle(data.pedido, data.items);
                }

            } catch (error) {
                console.error('Error al cargar detalle:', error);
                alert('Error al cargar detalles del pedido');
            }
        }

        function mostrarModalDetalle(pedido, items) {
            let html = `
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h6>Información del Cliente</h6>
                        <p><strong>Nombre:</strong> ${pedido.nombre_cliente}<br>
                        <strong>Email:</strong> ${pedido.email_cliente}<br>
                        <strong>Teléfono:</strong> ${pedido.telefono_cliente}</p>
                    </div>
                    <div class="col-md-6">
                        <h6>Información de Entrega</h6>
                        <p><strong>Tipo:</strong> ${pedido.tipo_entrega === 'retiro' ? 'Retiro en Punto' : 'Envío a Domicilio'}<br>
            `;

            if (pedido.tipo_entrega === 'domicilio') {
                html += `<strong>Dirección:</strong> ${pedido.direccion_entrega}<br>
                         <strong>Ciudad:</strong> ${pedido.ciudad}`;
            }

            html += `</p></div></div>`;

            html += `<h6>Productos</h6><table class="table table-sm">
                <thead><tr><th>Producto</th><th>Cantidad</th><th>Precio</th><th>Subtotal</th></tr></thead>
                <tbody>`;

            items.forEach(item => {
                html += `<tr>
                    <td>${item.nombre_producto}</td>
                    <td>${item.cantidad}</td>
                    <td>$${formatearPrecio(item.precio_unitario)}</td>
                    <td>$${formatearPrecio(item.subtotal)}</td>
                </tr>`;
            });

            html += `</tbody></table>`;

            html += `<div class="row mt-3">
                <div class="col-md-6 offset-md-6">
                    <table class="table">
                        <tr><td>Subtotal:</td><td class="text-end"><strong>$${formatearPrecio(pedido.subtotal)}</strong></td></tr>
                        <tr><td>Envío:</td><td class="text-end"><strong>$${formatearPrecio(pedido.costo_envio)}</strong></td></tr>
                        <tr class="table-active"><td><strong>Total:</strong></td><td class="text-end"><strong>$${formatearPrecio(pedido.total)}</strong></td></tr>
                    </table>
                </div>
            </div>`;

            if (pedido.notas) {
                html += `<div class="alert alert-info"><strong>Notas:</strong> ${pedido.notas}</div>`;
            }

            html += `<div class="mt-3">
                <label class="form-label">Cambiar Estado:</label>
                <select class="form-select" id="nuevo-estado">
                    <option value="pendiente" ${pedido.estado === 'pendiente' ? 'selected' : ''}>Pendiente</option>
                    <option value="confirmado" ${pedido.estado === 'confirmado' ? 'selected' : ''}>Confirmado</option>
                    <option value="preparando" ${pedido.estado === 'preparando' ? 'selected' : ''}>Preparando</option>
                    <option value="enviado" ${pedido.estado === 'enviado' ? 'selected' : ''}>Enviado</option>
                    <option value="entregado" ${pedido.estado === 'entregado' ? 'selected' : ''}>Entregado</option>
                    <option value="cancelado" ${pedido.estado === 'cancelado' ? 'selected' : ''}>Cancelado</option>
                </select>
                <button class="btn btn-primary mt-2 w-100" onclick="cambiarEstadoDesdeModal(${pedido.id})">
                    Actualizar Estado
                </button>
            </div>`;

            document.getElementById('modal-body-detalle').innerHTML = html;
            new bootstrap.Modal(document.getElementById('modalDetalle')).show();
        }

        async function cambiarEstado(pedidoId, nuevoEstado) {
            if (!confirm('¿Cambiar el estado del pedido?')) return;

            try {
                const response = await fetch('../api/admin_actualizar_estado.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        pedido_id: pedidoId,
                        nuevo_estado: nuevoEstado
                    })
                });

                const data = await response.json();

                if (data.success) {
                    alert('Estado actualizado');
                    cargarPedidos();
                } else {
                    alert('Error: ' + data.message);
                }

            } catch (error) {
                console.error('Error:', error);
                alert('Error al actualizar estado');
            }
        }

        function cambiarEstadoDesdeModal(pedidoId) {
            const nuevoEstado = document.getElementById('nuevo-estado').value;
            cambiarEstado(pedidoId, nuevoEstado);
            bootstrap.Modal.getInstance(document.getElementById('modalDetalle')).hide();
        }

        function formatearPrecio(precio) {
            return new Intl.NumberFormat('es-CL').format(precio);
        }

        function capitalizar(str) {
            return str.charAt(0).toUpperCase() + str.slice(1);
        }

        // Cargar pedidos al iniciar
        document.addEventListener('DOMContentLoaded', cargarPedidos);

        // Actualizar cada 30 segundos
        setInterval(cargarPedidos, 30000);
    </script>
</body>
</html>
