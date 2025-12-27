<?php
require_once '../config/session.php';

// Sistema de autenticación simple (mejorar en producción)
$admin_password = 'bonjovi1962'; // CAMBIAR en producción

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
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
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
        <!-- Navegación por pestañas -->
        <ul class="nav nav-tabs mb-4" id="adminTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="dashboard-tab" data-bs-toggle="tab" data-bs-target="#dashboard" type="button">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="pedidos-tab" data-bs-toggle="tab" data-bs-target="#pedidos" type="button">
                    <i class="bi bi-cart-check"></i> Pedidos
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="reportes-tab" data-bs-toggle="tab" data-bs-target="#reportes" type="button">
                    <i class="bi bi-graph-up"></i> Reportes de Ventas
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="clientes-tab" data-bs-toggle="tab" data-bs-target="#clientes" type="button">
                    <i class="bi bi-people"></i> Clientes
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <a class="nav-link" href="testimonios.php">
                    <i class="bi bi-chat-quote"></i> Testimonios
                </a>
            </li>
            <li class="nav-item" role="presentation">
                <a class="nav-link" href="videos.php">
                    <i class="bi bi-play-circle"></i> Videos
                </a>
            </li>
        </ul>

        <!-- Contenido de las pestañas -->
        <div class="tab-content" id="adminTabsContent">

            <!-- TAB: DASHBOARD -->
            <div class="tab-pane fade show active" id="dashboard" role="tabpanel">
                <!-- Estadísticas principales -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="stats-card pendientes">
                            <i class="bi bi-clock-history" style="font-size: 2rem; color: #ff9800;"></i>
                            <h3 id="stat-pendientes">0</h3>
                            <p class="text-muted mb-0">Pedidos Pendientes</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stats-card confirmados">
                            <i class="bi bi-check-circle" style="font-size: 2rem; color: #4caf50;"></i>
                            <h3 id="stat-confirmados">0</h3>
                            <p class="text-muted mb-0">Pedidos Confirmados</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stats-card total">
                            <i class="bi bi-cash-stack" style="font-size: 2rem; color: #2196f3;"></i>
                            <h3 id="stat-ingresos-mes">$0</h3>
                            <p class="text-muted mb-0">Ingresos del Mes</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stats-card" style="border: 2px solid #9c27b0;">
                            <i class="bi bi-people-fill" style="font-size: 2rem; color: #9c27b0;"></i>
                            <h3 id="stat-clientes" style="color: #9c27b0;">0</h3>
                            <p class="text-muted mb-0">Total Clientes</p>
                        </div>
                    </div>
                </div>

                <!-- Gráficos y datos recientes -->
                <div class="row">
                    <div class="col-md-6">
                        <div class="pedidos-table mb-4">
                            <h5><i class="bi bi-pie-chart"></i> Ventas por Método de Pago</h5>
                            <canvas id="chartMetodosPago" height="200"></canvas>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="pedidos-table mb-4">
                            <h5><i class="bi bi-bar-chart"></i> Productos Más Vendidos</h5>
                            <div id="productos-vendidos">Cargando...</div>
                        </div>
                    </div>
                </div>

                <div class="pedidos-table">
                    <h5><i class="bi bi-clock-history"></i> Pedidos Recientes</h5>
                    <div class="table-responsive">
                        <table class="table table-hover table-sm">
                            <thead>
                                <tr>
                                    <th>Pedido</th>
                                    <th>Cliente</th>
                                    <th>Total</th>
                                    <th>Estado</th>
                                    <th>Fecha</th>
                                </tr>
                            </thead>
                            <tbody id="tabla-pedidos-recientes">
                                <tr><td colspan="5" class="text-center">Cargando...</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- TAB: PEDIDOS -->
            <div class="tab-pane fade" id="pedidos" role="tabpanel">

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

            <!-- TAB: REPORTES -->
            <div class="tab-pane fade" id="reportes" role="tabpanel">
                <div class="filtros mb-4">
                    <h4><i class="bi bi-calendar-range"></i> Filtros de Fecha</h4>
                    <div class="row align-items-end">
                        <div class="col-md-3">
                            <label class="form-label">Fecha Desde</label>
                            <input type="date" class="form-control" id="fecha-desde">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Fecha Hasta</label>
                            <input type="date" class="form-control" id="fecha-hasta">
                        </div>
                        <div class="col-md-2">
                            <button class="btn btn-primary w-100" onclick="generarReporte()">
                                <i class="bi bi-search"></i> Generar
                            </button>
                        </div>
                        <div class="col-md-2">
                            <button class="btn btn-success w-100" onclick="exportarReporte()">
                                <i class="bi bi-file-earmark-excel"></i> Exportar
                            </button>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-md-12">
                            <button class="btn btn-outline-secondary btn-sm me-2" onclick="filtroRapido('hoy')">Hoy</button>
                            <button class="btn btn-outline-secondary btn-sm me-2" onclick="filtroRapido('semana')">Esta Semana</button>
                            <button class="btn btn-outline-secondary btn-sm me-2" onclick="filtroRapido('mes')">Este Mes</button>
                            <button class="btn btn-outline-secondary btn-sm" onclick="filtroRapido('ano')">Este Año</button>
                        </div>
                    </div>
                </div>

                <!-- Resumen de ventas -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="stats-card">
                            <h3 id="reporte-total-ventas">$0</h3>
                            <p class="text-muted mb-0">Total Ventas</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stats-card">
                            <h3 id="reporte-num-pedidos">0</h3>
                            <p class="text-muted mb-0">Número de Pedidos</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stats-card">
                            <h3 id="reporte-ticket-promedio">$0</h3>
                            <p class="text-muted mb-0">Ticket Promedio</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stats-card">
                            <h3 id="reporte-productos-vendidos">0</h3>
                            <p class="text-muted mb-0">Productos Vendidos</p>
                        </div>
                    </div>
                </div>

                <!-- Gráfico de ventas por día -->
                <div class="pedidos-table mb-4">
                    <h5><i class="bi bi-graph-up"></i> Ventas por Día</h5>
                    <canvas id="chartVentasDiarias" height="80"></canvas>
                </div>

                <!-- Detalles por método de pago -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <div class="pedidos-table">
                            <h5><i class="bi bi-credit-card"></i> Ventas por Método de Pago</h5>
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Método</th>
                                        <th>Pedidos</th>
                                        <th>Total</th>
                                    </tr>
                                </thead>
                                <tbody id="tabla-metodos-pago">
                                    <tr><td colspan="3" class="text-center">Sin datos</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="pedidos-table">
                            <h5><i class="bi bi-box-seam"></i> Top 10 Productos</h5>
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Producto</th>
                                        <th>Cantidad</th>
                                        <th>Total</th>
                                    </tr>
                                </thead>
                                <tbody id="tabla-top-productos">
                                    <tr><td colspan="3" class="text-center">Sin datos</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Lista detallada de ventas -->
                <div class="pedidos-table">
                    <h5><i class="bi bi-list-ul"></i> Detalle de Ventas</h5>
                    <div class="table-responsive">
                        <table class="table table-hover table-sm">
                            <thead>
                                <tr>
                                    <th>Fecha</th>
                                    <th>Pedido</th>
                                    <th>Cliente</th>
                                    <th>Método Pago</th>
                                    <th>Total</th>
                                    <th>Estado</th>
                                </tr>
                            </thead>
                            <tbody id="tabla-detalle-ventas">
                                <tr><td colspan="6" class="text-center">Sin datos</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- TAB: CLIENTES -->
            <div class="tab-pane fade" id="clientes" role="tabpanel">
                <div class="filtros mb-4">
                    <div class="row align-items-end">
                        <div class="col-md-4">
                            <label class="form-label">Buscar Cliente</label>
                            <input type="text" class="form-control" id="buscar-cliente" placeholder="Nombre, email o teléfono">
                        </div>
                        <div class="col-md-2">
                            <button class="btn btn-primary w-100" onclick="buscarClientes()">
                                <i class="bi bi-search"></i> Buscar
                            </button>
                        </div>
                        <div class="col-md-2">
                            <button class="btn btn-success w-100" onclick="exportarClientes()">
                                <i class="bi bi-file-earmark-excel"></i> Exportar
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Estadísticas de clientes -->
                <div class="row mb-4">
                    <div class="col-md-4">
                        <div class="stats-card">
                            <h3 id="total-clientes-count">0</h3>
                            <p class="text-muted mb-0">Total de Clientes</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="stats-card">
                            <h3 id="clientes-mes">0</h3>
                            <p class="text-muted mb-0">Nuevos este Mes</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="stats-card">
                            <h3 id="clientes-frecuentes">0</h3>
                            <p class="text-muted mb-0">Clientes Frecuentes (2+)</p>
                        </div>
                    </div>
                </div>

                <!-- Lista de clientes -->
                <div class="pedidos-table">
                    <h5><i class="bi bi-people"></i> Base de Datos de Clientes</h5>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Nombre</th>
                                    <th>Email</th>
                                    <th>Teléfono</th>
                                    <th>Pedidos</th>
                                    <th>Total Gastado</th>
                                    <th>Última Compra</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody id="tabla-clientes">
                                <tr><td colspan="7" class="text-center">Cargando clientes...</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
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
                } else {
                    console.error('Error del servidor:', data.message);
                    alert('Error al cargar pedidos: ' + (data.message || 'Error desconocido'));
                }

            } catch (error) {
                console.error('Error al cargar pedidos:', error);
                alert('Error al cargar pedidos: ' + error.message);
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
            // Esta función no se usa porque las estadísticas se obtienen del dashboard
            // Las estadísticas se muestran en el dashboard, no en la pestaña de pedidos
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
                html += `${pedido.region_nombre ? `<strong>Región:</strong> ${pedido.region_nombre}<br>` : ''}
                         ${pedido.comuna_nombre ? `<strong>Comuna:</strong> ${pedido.comuna_nombre}<br>` : (pedido.ciudad ? `<strong>Comuna:</strong> ${pedido.ciudad}<br>` : '')}
                         <strong>Dirección:</strong> ${pedido.direccion_entrega}`;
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

        // ===================
        // DASHBOARD
        // ===================
        let chartMetodosPago = null;

        async function cargarDashboard() {
            try {
                console.log('Iniciando carga del dashboard...');
                const response = await fetch('../api/admin_dashboard.php');

                console.log('Response status:', response.status);
                const text = await response.text();
                console.log('Response text:', text);

                const data = JSON.parse(text);
                console.log('Dashboard data:', data);

                if (data.success) {
                    // Actualizar estadísticas
                    document.getElementById('stat-pendientes').textContent = data.estadisticas.pendientes || 0;
                    document.getElementById('stat-confirmados').textContent = data.estadisticas.confirmados || 0;
                    document.getElementById('stat-ingresos-mes').textContent = '$' + formatearPrecio(data.estadisticas.ingresos_mes || 0);
                    document.getElementById('stat-clientes').textContent = data.estadisticas.total_clientes || 0;

                    console.log('Métodos de pago:', data.metodos_pago);
                    console.log('Productos vendidos:', data.productos_vendidos);
                    console.log('Pedidos recientes:', data.pedidos_recientes);

                    // Cargar gráfico de métodos de pago
                    cargarGraficoMetodosPago(data.metodos_pago);

                    // Cargar productos más vendidos
                    mostrarProductosVendidos(data.productos_vendidos);

                    // Cargar pedidos recientes
                    mostrarPedidosRecientes(data.pedidos_recientes);
                } else {
                    console.error('Dashboard API error:', data.message);
                    alert('Error al cargar dashboard: ' + data.message);
                }
            } catch (error) {
                console.error('Error al cargar dashboard:', error);
                console.error('Error stack:', error.stack);
                alert('Error detallado al cargar dashboard: ' + error.message);
            }
        }

        function cargarGraficoMetodosPago(metodosPago) {
            const ctx = document.getElementById('chartMetodosPago');

            if (!ctx) {
                console.error('Canvas element not found');
                return;
            }

            if (chartMetodosPago) {
                chartMetodosPago.destroy();
            }

            // Verificar si hay datos
            if (!metodosPago || metodosPago.length === 0) {
                ctx.parentElement.innerHTML = '<p class="text-muted text-center">No hay datos de ventas</p>';
                return;
            }

            const labels = metodosPago.map(m => m.metodo_pago === 'transferencia' ? 'Transferencia' : 'Mercado Pago');
            const valores = metodosPago.map(m => parseInt(m.total));

            try {
                chartMetodosPago = new Chart(ctx, {
                    type: 'doughnut',
                    data: {
                        labels: labels,
                        datasets: [{
                            data: valores,
                            backgroundColor: ['#4caf50', '#2196f3', '#ff9800'],
                            borderWidth: 2
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: true,
                        plugins: {
                            legend: {
                                position: 'bottom'
                            }
                        }
                    }
                });
            } catch (error) {
                console.error('Error al crear gráfico:', error);
                ctx.parentElement.innerHTML = '<p class="text-muted text-center">Error al cargar gráfico</p>';
            }
        }

        function mostrarProductosVendidos(productos) {
            console.log('mostrarProductosVendidos llamado con:', productos);
            const container = document.getElementById('productos-vendidos');

            if (!container) {
                console.error('Container productos-vendidos no encontrado');
                return;
            }

            if (!productos || productos.length === 0) {
                console.log('No hay productos para mostrar');
                container.innerHTML = '<p class="text-muted">No hay datos</p>';
                return;
            }

            let html = '<div class="list-group">';
            productos.slice(0, 5).forEach((prod, index) => {
                html += `
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <span><strong>${index + 1}.</strong> ${prod.nombre_producto}</span>
                        <span class="badge bg-primary rounded-pill">${prod.total_vendido} vendidos</span>
                    </div>
                `;
            });
            html += '</div>';

            container.innerHTML = html;
            console.log('Productos mostrados correctamente');
        }

        function mostrarPedidosRecientes(pedidos) {
            console.log('mostrarPedidosRecientes llamado con:', pedidos);
            const tbody = document.getElementById('tabla-pedidos-recientes');

            if (!tbody) {
                console.error('Tabla tabla-pedidos-recientes no encontrada');
                return;
            }

            if (!pedidos || pedidos.length === 0) {
                console.log('No hay pedidos recientes para mostrar');
                tbody.innerHTML = '<tr><td colspan="5" class="text-center">No hay pedidos recientes</td></tr>';
                return;
            }

            let html = '';
            pedidos.forEach(pedido => {
                const badgeClass = `badge-${pedido.estado}`;
                const fecha = new Date(pedido.fecha_pedido).toLocaleDateString('es-CL');

                html += `
                    <tr>
                        <td><strong>${pedido.numero_pedido}</strong></td>
                        <td>${pedido.nombre_cliente}</td>
                        <td>$${formatearPrecio(pedido.total)}</td>
                        <td><span class="badge-estado ${badgeClass}">${capitalizar(pedido.estado)}</span></td>
                        <td>${fecha}</td>
                    </tr>
                `;
            });

            tbody.innerHTML = html;
            console.log('Pedidos recientes mostrados correctamente');
        }

        // ===================
        // REPORTES
        // ===================
        let chartVentasDiarias = null;

        function filtroRapido(periodo) {
            const hoy = new Date();
            let fechaDesde = new Date();

            switch(periodo) {
                case 'hoy':
                    fechaDesde = hoy;
                    break;
                case 'semana':
                    fechaDesde.setDate(hoy.getDate() - 7);
                    break;
                case 'mes':
                    fechaDesde.setMonth(hoy.getMonth() - 1);
                    break;
                case 'ano':
                    fechaDesde.setFullYear(hoy.getFullYear() - 1);
                    break;
            }

            document.getElementById('fecha-desde').valueAsDate = fechaDesde;
            document.getElementById('fecha-hasta').valueAsDate = hoy;
            generarReporte();
        }

        async function generarReporte() {
            const fechaDesde = document.getElementById('fecha-desde').value;
            const fechaHasta = document.getElementById('fecha-hasta').value;

            if (!fechaDesde || !fechaHasta) {
                alert('Debes seleccionar un rango de fechas');
                return;
            }

            try {
                const params = new URLSearchParams({
                    fecha_desde: fechaDesde,
                    fecha_hasta: fechaHasta
                });

                const response = await fetch('../api/admin_reportes.php?' + params.toString());
                const data = await response.json();

                if (data.success) {
                    // Actualizar resumen
                    document.getElementById('reporte-total-ventas').textContent = '$' + formatearPrecio(data.resumen.total_ventas);
                    document.getElementById('reporte-num-pedidos').textContent = data.resumen.num_pedidos;
                    document.getElementById('reporte-ticket-promedio').textContent = '$' + formatearPrecio(data.resumen.ticket_promedio);
                    document.getElementById('reporte-productos-vendidos').textContent = data.resumen.productos_vendidos;

                    // Cargar gráfico de ventas diarias
                    cargarGraficoVentasDiarias(data.ventas_diarias);

                    // Cargar tabla de métodos de pago
                    mostrarTablaMetodosPago(data.metodos_pago);

                    // Cargar top productos
                    mostrarTopProductos(data.top_productos);

                    // Cargar detalle de ventas
                    mostrarDetalleVentas(data.detalle_ventas);
                }
            } catch (error) {
                console.error('Error al generar reporte:', error);
                alert('Error al generar reporte');
            }
        }

        function cargarGraficoVentasDiarias(ventasDiarias) {
            const ctx = document.getElementById('chartVentasDiarias');

            if (!ctx) {
                console.error('Canvas element chartVentasDiarias not found');
                return;
            }

            if (chartVentasDiarias) {
                chartVentasDiarias.destroy();
            }

            // Verificar si hay datos
            if (!ventasDiarias || ventasDiarias.length === 0) {
                ctx.parentElement.innerHTML = '<p class="text-muted text-center">No hay datos de ventas para este período</p>';
                return;
            }

            const labels = ventasDiarias.map(v => new Date(v.fecha).toLocaleDateString('es-CL'));
            const valores = ventasDiarias.map(v => parseInt(v.total));

            try {
                chartVentasDiarias = new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: labels,
                        datasets: [{
                            label: 'Ventas Diarias',
                            data: valores,
                            borderColor: '#4caf50',
                            backgroundColor: 'rgba(76, 175, 80, 0.1)',
                            tension: 0.4,
                            fill: true
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: true,
                        plugins: {
                            legend: {
                                display: false
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    callback: function(value) {
                                        return '$' + formatearPrecio(value);
                                    }
                                }
                            }
                        }
                    }
                });
            } catch (error) {
                console.error('Error al crear gráfico de ventas diarias:', error);
                ctx.parentElement.innerHTML = '<p class="text-muted text-center">Error al cargar gráfico</p>';
            }
        }

        function mostrarTablaMetodosPago(metodosPago) {
            const tbody = document.getElementById('tabla-metodos-pago');

            if (!metodosPago || metodosPago.length === 0) {
                tbody.innerHTML = '<tr><td colspan="3" class="text-center">Sin datos</td></tr>';
                return;
            }

            let html = '';
            metodosPago.forEach(metodo => {
                const nombre = metodo.metodo_pago === 'transferencia' ? 'Transferencia Bancaria' : 'Mercado Pago';
                html += `
                    <tr>
                        <td>${nombre}</td>
                        <td>${metodo.cantidad}</td>
                        <td><strong>$${formatearPrecio(metodo.total)}</strong></td>
                    </tr>
                `;
            });

            tbody.innerHTML = html;
        }

        function mostrarTopProductos(productos) {
            const tbody = document.getElementById('tabla-top-productos');

            if (!productos || productos.length === 0) {
                tbody.innerHTML = '<tr><td colspan="3" class="text-center">Sin datos</td></tr>';
                return;
            }

            let html = '';
            productos.forEach(prod => {
                html += `
                    <tr>
                        <td>${prod.nombre_producto}</td>
                        <td>${prod.total_vendido}</td>
                        <td><strong>$${formatearPrecio(prod.total_ingresos)}</strong></td>
                    </tr>
                `;
            });

            tbody.innerHTML = html;
        }

        function mostrarDetalleVentas(ventas) {
            const tbody = document.getElementById('tabla-detalle-ventas');

            if (!ventas || ventas.length === 0) {
                tbody.innerHTML = '<tr><td colspan="6" class="text-center">Sin datos</td></tr>';
                return;
            }

            let html = '';
            ventas.forEach(venta => {
                const badgeClass = `badge-${venta.estado}`;
                const fecha = new Date(venta.fecha_pedido).toLocaleDateString('es-CL');
                const metodoPago = venta.metodo_pago === 'transferencia' ? 'Transferencia' : 'Mercado Pago';

                html += `
                    <tr>
                        <td>${fecha}</td>
                        <td><strong>${venta.numero_pedido}</strong></td>
                        <td>${venta.nombre_cliente}</td>
                        <td>${metodoPago}</td>
                        <td><strong>$${formatearPrecio(venta.total)}</strong></td>
                        <td><span class="badge-estado ${badgeClass}">${capitalizar(venta.estado)}</span></td>
                    </tr>
                `;
            });

            tbody.innerHTML = html;
        }

        function exportarReporte() {
            const fechaDesde = document.getElementById('fecha-desde').value;
            const fechaHasta = document.getElementById('fecha-hasta').value;

            if (!fechaDesde || !fechaHasta) {
                alert('Debes generar un reporte primero');
                return;
            }

            window.open(`../api/admin_exportar_reporte.php?fecha_desde=${fechaDesde}&fecha_hasta=${fechaHasta}`, '_blank');
        }

        // ===================
        // CLIENTES
        // ===================
        async function buscarClientes() {
            const busqueda = document.getElementById('buscar-cliente').value;

            try {
                const params = new URLSearchParams();
                if (busqueda) params.append('busqueda', busqueda);

                const response = await fetch('../api/admin_clientes.php?' + params.toString());
                const data = await response.json();

                if (data.success) {
                    mostrarClientes(data.clientes);
                    actualizarEstadisticasClientes(data.estadisticas);
                }
            } catch (error) {
                console.error('Error al cargar clientes:', error);
                alert('Error al cargar clientes');
            }
        }

        function mostrarClientes(clientes) {
            const tbody = document.getElementById('tabla-clientes');

            if (!clientes || clientes.length === 0) {
                tbody.innerHTML = '<tr><td colspan="7" class="text-center">No se encontraron clientes</td></tr>';
                return;
            }

            let html = '';
            clientes.forEach(cliente => {
                const ultimaCompra = cliente.ultima_compra ? new Date(cliente.ultima_compra).toLocaleDateString('es-CL') : 'N/A';

                html += `
                    <tr>
                        <td><strong>${cliente.nombre}</strong></td>
                        <td>${cliente.email}</td>
                        <td>${cliente.telefono}</td>
                        <td><span class="badge bg-primary">${cliente.total_pedidos}</span></td>
                        <td><strong>$${formatearPrecio(cliente.total_gastado)}</strong></td>
                        <td>${ultimaCompra}</td>
                        <td>
                            <button class="btn btn-sm btn-info" onclick="verHistorialCliente('${cliente.email}')">
                                <i class="bi bi-clock-history"></i> Historial
                            </button>
                        </td>
                    </tr>
                `;
            });

            tbody.innerHTML = html;
        }

        function actualizarEstadisticasClientes(stats) {
            document.getElementById('total-clientes-count').textContent = stats.total || 0;
            document.getElementById('clientes-mes').textContent = stats.nuevos_mes || 0;
            document.getElementById('clientes-frecuentes').textContent = stats.frecuentes || 0;
        }

        function verHistorialCliente(email) {
            alert('Función de historial en desarrollo. Cliente: ' + email);
        }

        function exportarClientes() {
            window.open('../api/admin_exportar_clientes.php', '_blank');
        }

        // ===================
        // INICIALIZACIÓN
        // ===================
        document.addEventListener('DOMContentLoaded', function() {
            // Cargar dashboard al iniciar
            cargarDashboard();

            // Cargar pedidos
            cargarPedidos();

            // Cargar clientes
            buscarClientes();

            // Configurar fechas por defecto para reportes (último mes)
            const hoy = new Date();
            const hace30dias = new Date();
            hace30dias.setDate(hoy.getDate() - 30);

            document.getElementById('fecha-desde').valueAsDate = hace30dias;
            document.getElementById('fecha-hasta').valueAsDate = hoy;
        });

        // Actualizar cada 30 segundos
        setInterval(() => {
            cargarDashboard();
            cargarPedidos();
        }, 30000);
    </script>
</body>
</html>
