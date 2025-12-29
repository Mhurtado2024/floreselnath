<?php
require_once '../config/session.php';
require_once '../config/database.php';

// Sistema de autenticación con base de datos y contraseñas hasheadas
if (!isset($_SESSION['admin_logged_in'])) {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $username = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';

        try {
            $pdo = getDBConnection();

            // Buscar usuario en la base de datos
            $stmt = $pdo->prepare("
                SELECT id, username, password_hash, nombre, activo
                FROM usuarios_admin
                WHERE username = ? AND activo = 1
            ");
            $stmt->execute([$username]);
            $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

            // Verificar usuario y contraseña
            if ($usuario && password_verify($password, $usuario['password_hash'])) {
                // SEGURIDAD: Regenerar session ID para prevenir session fixation
                session_regenerate_id(true);

                // Guardar información de sesión
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['admin_id'] = $usuario['id'];
                $_SESSION['admin_username'] = $usuario['username'];
                $_SESSION['admin_nombre'] = $usuario['nombre'];

                // SEGURIDAD: Guardar IP y user agent para validación
                $_SESSION['admin_ip'] = $_SERVER['REMOTE_ADDR'];
                $_SESSION['admin_user_agent'] = $_SERVER['HTTP_USER_AGENT'];

                // Actualizar último acceso
                $stmtUpdate = $pdo->prepare("
                    UPDATE usuarios_admin
                    SET ultimo_acceso = NOW()
                    WHERE id = ?
                ");
                $stmtUpdate->execute([$usuario['id']]);

            } else {
                $error = 'Usuario o contraseña incorrectos';
            }
        } catch (PDOException $e) {
            error_log("Error en login: " . $e->getMessage());
            $error = 'Error al procesar el login. Intenta nuevamente.';
        }
    }

    if (!isset($_SESSION['admin_logged_in'])) {
        ?>
        <!DOCTYPE html>
        <html lang="es">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Administración - Terapias Elnath</title>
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
                        <label class="form-label">Usuario</label>
                        <input type="text" name="username" class="form-control" required autofocus autocomplete="username">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Contraseña</label>
                        <input type="password" name="password" class="form-control" required autocomplete="current-password">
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
    <title>Panel de Administración - Terapias Elnath</title>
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
                <h1 class="navbar-title text-white">Panel de Administración - Terapias Elnath</h1>
                <div>
                    <span class="text-white me-3">
                        <i class="bi bi-person-circle"></i> <?php echo htmlspecialchars($_SESSION['admin_nombre'] ?? 'Admin'); ?>
                    </span>
                    <a href="../index.php" class="btn btn-light me-2">
                        <i class="bi bi-house"></i> Ver Sitio
                    </a>
                    <a href="cambiar_password.php" class="btn btn-warning me-2">
                        <i class="bi bi-key"></i> Cambiar Contraseña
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
                <button class="nav-link" id="visitas-tab" data-bs-toggle="tab" data-bs-target="#visitas" type="button">
                    <i class="bi bi-eye"></i> Visitas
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
                <a class="nav-link" href="terapias.php">
                    <i class="bi bi-heart-pulse"></i> Terapias
                </a>
            </li>
            <li class="nav-item" role="presentation">
                <a class="nav-link" href="talleres.php">
                    <i class="bi bi-clipboard-check"></i> Talleres
                </a>
            </li>
            <li class="nav-item" role="presentation">
                <a class="nav-link" href="tienda.php">
                    <i class="bi bi-shop"></i> Tienda
                </a>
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
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="carrusel-tab" data-bs-toggle="tab" data-bs-target="#carrusel" type="button">
                    <i class="bi bi-images"></i> Carrusel
                </button>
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

            <!-- TAB: VISITAS -->
            <div class="tab-pane fade" id="visitas" role="tabpanel">
                <!-- Estadísticas principales de visitas -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="stats-card" style="border: 2px solid #ff5722;">
                            <i class="bi bi-eye-fill" style="font-size: 2rem; color: #ff5722;"></i>
                            <h3 id="stat-visitas-hoy" style="color: #ff5722;">0</h3>
                            <p class="text-muted mb-0">Visitas Únicas Hoy</p>
                            <small class="text-muted" id="stat-total-visitas-hoy">0 visitas totales</small>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stats-card" style="border: 2px solid #ff9800;">
                            <i class="bi bi-calendar-week" style="font-size: 2rem; color: #ff9800;"></i>
                            <h3 id="stat-visitas-semana" style="color: #ff9800;">0</h3>
                            <p class="text-muted mb-0">Visitas Últimos 7 Días</p>
                            <small class="text-muted" id="stat-promedio-diario">Promedio: 0/día</small>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stats-card" style="border: 2px solid #4caf50;">
                            <i class="bi bi-calendar-month" style="font-size: 2rem; color: #4caf50;"></i>
                            <h3 id="stat-visitas-mes" style="color: #4caf50;">0</h3>
                            <p class="text-muted mb-0">Visitas Este Mes</p>
                            <small class="text-muted" id="stat-dias-mes">0 días</small>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stats-card" style="border: 2px solid #00bcd4;">
                            <i class="bi bi-graph-up-arrow" style="font-size: 2rem; color: #00bcd4;"></i>
                            <h3 id="stat-visitantes-unicos" style="color: #00bcd4;">0</h3>
                            <p class="text-muted mb-0">Visitantes Únicos Totales</p>
                            <small class="text-muted" id="stat-dias-registrados">0 días registrados</small>
                        </div>
                    </div>
                </div>

                <!-- Gráfico de visitas históricas -->
                <div class="row mb-4">
                    <div class="col-md-12">
                        <div class="pedidos-table">
                            <h5><i class="bi bi-graph-up"></i> Historial de Visitas (Últimos 30 Días)</h5>
                            <canvas id="chartVisitasHistorico" height="80"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Páginas más visitadas y tabla de visitas detalladas -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <div class="pedidos-table">
                            <h5><i class="bi bi-eye"></i> Páginas Más Visitadas Hoy</h5>
                            <div id="paginas-populares">Cargando...</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="pedidos-table">
                            <h5><i class="bi bi-calendar-range"></i> Resumen por Período</h5>
                            <div class="mb-3">
                                <label class="form-label">Ver últimos:</label>
                                <div class="btn-group w-100" role="group">
                                    <button type="button" class="btn btn-outline-primary" onclick="cargarResumenVisitas(7)">7 días</button>
                                    <button type="button" class="btn btn-outline-primary active" onclick="cargarResumenVisitas(30)">30 días</button>
                                    <button type="button" class="btn btn-outline-primary" onclick="cargarResumenVisitas(90)">90 días</button>
                                </div>
                            </div>
                            <div id="resumen-periodo">
                                <div class="list-group">
                                    <div class="list-group-item d-flex justify-content-between">
                                        <span>Total de visitas:</span>
                                        <strong id="resumen-total">0</strong>
                                    </div>
                                    <div class="list-group-item d-flex justify-content-between">
                                        <span>Visitantes únicos:</span>
                                        <strong id="resumen-unicos">0</strong>
                                    </div>
                                    <div class="list-group-item d-flex justify-content-between">
                                        <span>Promedio diario:</span>
                                        <strong id="resumen-promedio">0</strong>
                                    </div>
                                    <div class="list-group-item d-flex justify-content-between">
                                        <span>Días con visitas:</span>
                                        <strong id="resumen-dias">0</strong>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tabla detallada de visitas por día -->
                <div class="pedidos-table">
                    <h5><i class="bi bi-table"></i> Detalle de Visitas por Día (Últimos 30 días)</h5>
                    <div class="table-responsive">
                        <table class="table table-hover table-sm">
                            <thead>
                                <tr>
                                    <th>Fecha</th>
                                    <th>Visitas Únicas</th>
                                    <th>Visitas Totales</th>
                                    <th>Promedio por Visitante</th>
                                </tr>
                            </thead>
                            <tbody id="tabla-visitas-detalle">
                                <tr><td colspan="4" class="text-center">Cargando...</td></tr>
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

            <!-- TAB: CARRUSEL -->
            <div class="tab-pane fade" id="carrusel" role="tabpanel">
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="pedidos-table">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h5><i class="bi bi-images"></i> Gestión de Carrusel</h5>
                                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalNuevoSlide">
                                    <i class="bi bi-plus-circle"></i> Agregar Imagen
                                </button>
                            </div>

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
                </div>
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
                            <small class="text-muted">Formatos permitidos: JPG, PNG, GIF, WEBP</small>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Título</label>
                            <input type="text" name="titulo" class="form-control" placeholder="Ej: Bienvenido a Terapias Elnath">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Descripción</label>
                            <textarea name="descripcion" class="form-control" rows="2" placeholder="Descripción corta"></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Enlace (opcional)</label>
                            <input type="text" name="enlace" class="form-control" placeholder="Ej: terapias.php">
                            <small class="text-muted">Deja vacío si no quieres que la imagen tenga enlace</small>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Orden</label>
                            <input type="number" name="orden" class="form-control" value="0" min="0">
                            <small class="text-muted">Las imágenes se ordenan de menor a mayor</small>
                        </div>
                        <div class="mb-3 form-check">
                            <input type="checkbox" name="activo" class="form-check-input" id="checkActivo" value="1" checked>
                            <label class="form-check-label" for="checkActivo">Activar inmediatamente</label>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary">Guardar Imagen</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Editar Slide -->
    <div class="modal fade" id="modalEditarSlide" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Editar Imagen del Carrusel</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="formEditarSlide">
                    <input type="hidden" name="id" id="edit-id">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Sección *</label>
                            <select name="seccion" id="edit-seccion" class="form-select" required>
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
                        <div class="mb-3">
                            <label class="form-label">Imagen actual</label>
                            <img id="edit-imagen-preview" src="" alt="Preview" class="img-fluid mb-2" style="max-height: 200px;">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Título</label>
                            <input type="text" name="titulo" id="edit-titulo" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Descripción</label>
                            <textarea name="descripcion" id="edit-descripcion" class="form-control" rows="2"></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Enlace</label>
                            <input type="text" name="enlace" id="edit-enlace" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Orden</label>
                            <input type="number" name="orden" id="edit-orden" class="form-control" min="0">
                        </div>
                        <div class="mb-3 form-check">
                            <input type="checkbox" name="activo" id="edit-activo" class="form-check-input" value="1">
                            <label class="form-check-label" for="edit-activo">Activo</label>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary">Actualizar</button>
                    </div>
                </form>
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

            // Cargar estadísticas de visitas
            cargarEstadisticasVisitas();
        }

        let chartVisitasHistorico = null;

        async function cargarEstadisticasVisitas() {
            try {
                const response = await fetch('../api/admin_visitas.php');
                const data = await response.json();

                if (data.success) {
                    // Actualizar visitas de hoy
                    document.getElementById('stat-visitas-hoy').textContent = data.visitas_hoy.visitas_unicas || 0;
                    document.getElementById('stat-total-visitas-hoy').textContent = (data.visitas_hoy.total_visitas || 0) + ' visitas totales';

                    // Actualizar visitas de la semana
                    document.getElementById('stat-visitas-semana').textContent = data.visitas_semana.visitas_unicas || 0;
                    document.getElementById('stat-promedio-diario').textContent = 'Promedio: ' + (data.visitas_semana.promedio_diario || 0) + '/día';

                    // Actualizar visitas del mes
                    document.getElementById('stat-visitas-mes').textContent = data.visitas_mes.visitas_unicas || 0;
                    document.getElementById('stat-dias-mes').textContent = (data.visitas_mes.dias_con_visitas || 0) + ' días con visitas';

                    // Actualizar estadísticas generales
                    document.getElementById('stat-visitantes-unicos').textContent = data.estadisticas_generales.visitantes_unicos || 0;
                    document.getElementById('stat-dias-registrados').textContent = (data.estadisticas_generales.dias_registrados || 0) + ' días registrados';

                    // Mostrar páginas más visitadas
                    mostrarPaginasPopulares(data.paginas_populares);

                    // Mostrar gráfico histórico
                    cargarGraficoHistoricoVisitas(data.visitas_historico);

                    // Mostrar tabla de visitas detallada
                    mostrarTablaVisitasDetalle(data.visitas_historico);

                    // Cargar resumen inicial (30 días)
                    cargarResumenVisitas(30);
                }
            } catch (error) {
                console.error('Error al cargar estadísticas de visitas:', error);
            }
        }

        function mostrarTablaVisitasDetalle(visitasHistorico) {
            const tbody = document.getElementById('tabla-visitas-detalle');

            if (!visitasHistorico || visitasHistorico.length === 0) {
                tbody.innerHTML = '<tr><td colspan="4" class="text-center">No hay datos</td></tr>';
                return;
            }

            let html = '';
            // Mostrar en orden inverso (más recientes primero)
            visitasHistorico.slice().reverse().forEach(visita => {
                const fecha = new Date(visita.fecha + 'T00:00:00');
                const fechaFormateada = fecha.toLocaleDateString('es-CL', {
                    weekday: 'short',
                    year: 'numeric',
                    month: 'short',
                    day: 'numeric'
                });
                const promedio = visita.visitas_unicas > 0
                    ? (visita.total_visitas / visita.visitas_unicas).toFixed(1)
                    : '0';

                html += `
                    <tr>
                        <td>${fechaFormateada}</td>
                        <td><span class="badge bg-primary">${visita.visitas_unicas}</span></td>
                        <td><span class="badge bg-info">${visita.total_visitas}</span></td>
                        <td>${promedio} páginas/visitante</td>
                    </tr>
                `;
            });

            tbody.innerHTML = html;
        }

        async function cargarResumenVisitas(dias) {
            try {
                // Actualizar botones activos
                document.querySelectorAll('.btn-group .btn').forEach(btn => {
                    btn.classList.remove('active');
                });
                event.target.classList.add('active');

                const fechaHasta = new Date();
                const fechaDesde = new Date();
                fechaDesde.setDate(fechaHasta.getDate() - dias);

                const params = new URLSearchParams({
                    fecha_desde: fechaDesde.toISOString().split('T')[0],
                    fecha_hasta: fechaHasta.toISOString().split('T')[0]
                });

                const response = await fetch('../api/admin_visitas.php?' + params.toString());
                const data = await response.json();

                if (data.success && data.visitas_periodo) {
                    let totalVisitas = 0;
                    let visitantesUnicos = new Set();
                    let diasConVisitas = 0;

                    data.visitas_periodo.forEach(v => {
                        totalVisitas += parseInt(v.total_visitas);
                        diasConVisitas++;
                        // Nota: esto es una aproximación, en realidad necesitaríamos contar IPs únicas del período
                    });

                    const promedioDiario = dias > 0 ? (totalVisitas / dias).toFixed(1) : 0;

                    document.getElementById('resumen-total').textContent = totalVisitas;
                    document.getElementById('resumen-unicos').textContent = data.visitas_periodo.length > 0
                        ? data.visitas_periodo.reduce((sum, v) => sum + parseInt(v.visitas_unicas), 0)
                        : 0;
                    document.getElementById('resumen-promedio').textContent = promedioDiario;
                    document.getElementById('resumen-dias').textContent = diasConVisitas;
                }
            } catch (error) {
                console.error('Error al cargar resumen de visitas:', error);
            }
        }

        function cargarGraficoHistoricoVisitas(visitasHistorico) {
            const ctx = document.getElementById('chartVisitasHistorico');

            if (!ctx) {
                console.error('Canvas element chartVisitasHistorico not found');
                return;
            }

            if (chartVisitasHistorico) {
                chartVisitasHistorico.destroy();
            }

            // Verificar si hay datos
            if (!visitasHistorico || visitasHistorico.length === 0) {
                ctx.parentElement.innerHTML = '<p class="text-muted text-center">No hay datos históricos de visitas</p>';
                return;
            }

            const labels = visitasHistorico.map(v => {
                const fecha = new Date(v.fecha + 'T00:00:00');
                return fecha.toLocaleDateString('es-CL', { day: '2-digit', month: 'short' });
            });
            const visitasUnicas = visitasHistorico.map(v => parseInt(v.visitas_unicas));
            const visitasTotales = visitasHistorico.map(v => parseInt(v.total_visitas));

            try {
                chartVisitasHistorico = new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: labels,
                        datasets: [
                            {
                                label: 'Visitas Únicas',
                                data: visitasUnicas,
                                borderColor: '#ff5722',
                                backgroundColor: 'rgba(255, 87, 34, 0.1)',
                                tension: 0.4,
                                fill: true
                            },
                            {
                                label: 'Visitas Totales',
                                data: visitasTotales,
                                borderColor: '#00bcd4',
                                backgroundColor: 'rgba(0, 188, 212, 0.1)',
                                tension: 0.4,
                                fill: true
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: true,
                        plugins: {
                            legend: {
                                position: 'top',
                                labels: {
                                    usePointStyle: true,
                                    padding: 15
                                }
                            },
                            tooltip: {
                                mode: 'index',
                                intersect: false,
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    stepSize: 1
                                }
                            },
                            x: {
                                ticks: {
                                    maxRotation: 45,
                                    minRotation: 45
                                }
                            }
                        }
                    }
                });
            } catch (error) {
                console.error('Error al crear gráfico de visitas históricas:', error);
                ctx.parentElement.innerHTML = '<p class="text-muted text-center">Error al cargar gráfico</p>';
            }
        }

        function mostrarPaginasPopulares(paginas) {
            const container = document.getElementById('paginas-populares');

            if (!container) {
                console.error('Container paginas-populares no encontrado');
                return;
            }

            if (!paginas || paginas.length === 0) {
                container.innerHTML = '<p class="text-muted">No hay datos de hoy</p>';
                return;
            }

            // Mapeo de nombres de páginas a nombres amigables
            const nombresPaginas = {
                'index': 'Inicio',
                'productos.php': 'Productos',
                'terapias.php': 'Terapias',
                'carrito.php': 'Carrito',
                'checkout.php': 'Checkout',
                'nosotros.php': 'Nosotros',
                'contacto.php': 'Contacto',
                'testimonios.php': 'Testimonios',
                'videos.php': 'Videos'
            };

            let html = '<div class="list-group">';
            paginas.slice(0, 8).forEach((pag, index) => {
                const nombreAmigable = nombresPaginas[pag.pagina] || pag.pagina;
                const porcentaje = paginas.length > 0 ? Math.round((pag.visitas / paginas[0].visitas) * 100) : 0;

                html += `
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <strong>${index + 1}.</strong> ${nombreAmigable}
                            <div class="progress mt-1" style="height: 5px; width: 150px;">
                                <div class="progress-bar bg-info" role="progressbar" style="width: ${porcentaje}%"></div>
                            </div>
                        </div>
                        <span class="badge bg-info rounded-pill">${pag.visitas}</span>
                    </div>
                `;
            });
            html += '</div>';

            container.innerHTML = html;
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

            // Cargar configuración de secciones de carrusel
            cargarConfigSeccionesCarrusel();

            // Cargar carrusel
            cargarCarrusel();

            // Configurar fechas por defecto para reportes (último mes)
            const hoy = new Date();
            const hace30dias = new Date();
            hace30dias.setDate(hoy.getDate() - 30);

            document.getElementById('fecha-desde').valueAsDate = hace30dias;
            document.getElementById('fecha-hasta').valueAsDate = hoy;

            // Event listener para cuando se cambia de tab a carrusel
            const carruselTab = document.getElementById('carrusel-tab');
            if (carruselTab) {
                carruselTab.addEventListener('shown.bs.tab', function() {
                    cargarConfigSeccionesCarrusel();
                    cargarCarrusel();
                });
            }
        });

        // ==================== FUNCIONES DE CARRUSEL ====================

        // Cargar configuración de secciones
        async function cargarConfigSeccionesCarrusel() {
            try {
                const response = await fetch('../api/admin_carrusel_secciones.php');
                const data = await response.json();

                if (data.success) {
                    mostrarConfigSecciones(data.secciones);
                }
            } catch (error) {
                console.error('Error al cargar configuración de secciones:', error);
            }
        }

        function mostrarConfigSecciones(secciones) {
            const container = document.getElementById('config-secciones-carrusel');

            if (!secciones || secciones.length === 0) {
                container.innerHTML = '<div class="col-12"><p class="text-muted">No hay secciones configuradas</p></div>';
                return;
            }

            let html = '';
            secciones.forEach(seccion => {
                const checked = seccion.habilitado == 1 ? 'checked' : '';
                const badgeClass = seccion.habilitado == 1 ? 'bg-success' : 'bg-secondary';
                const estadoTexto = seccion.habilitado == 1 ? 'Habilitado' : 'Deshabilitado';

                html += `
                    <div class="col-md-3 mb-2">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox"
                                   id="switch-${seccion.seccion}"
                                   ${checked}
                                   onchange="toggleSeccionCarrusel('${seccion.seccion}', this.checked)">
                            <label class="form-check-label" for="switch-${seccion.seccion}">
                                <strong>${seccion.nombre_display}</strong>
                                <span class="badge ${badgeClass} ms-2" style="font-size: 0.7em;">${estadoTexto}</span>
                            </label>
                        </div>
                    </div>
                `;
            });

            container.innerHTML = html;
        }

        async function toggleSeccionCarrusel(seccion, habilitado) {
            try {
                const response = await fetch('../api/admin_carrusel_secciones.php', {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: new URLSearchParams({
                        seccion: seccion,
                        habilitado: habilitado ? 1 : 0
                    }).toString()
                });

                const data = await response.json();

                if (data.success) {
                    // Recargar configuración para actualizar badges
                    cargarConfigSeccionesCarrusel();
                } else {
                    alert('Error: ' + data.message);
                    // Revertir el switch
                    document.getElementById('switch-' + seccion).checked = !habilitado;
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Error al actualizar configuración');
                // Revertir el switch
                document.getElementById('switch-' + seccion).checked = !habilitado;
            }
        }

        async function cargarCarrusel() {
            try {
                const seccion = document.getElementById('filtro-seccion-carrusel').value;
                const url = seccion ? `../api/admin_carrusel.php?seccion=${seccion}` : '../api/admin_carrusel.php';

                const response = await fetch(url);
                const data = await response.json();

                if (data.success) {
                    mostrarCarrusel(data.slides);
                }
            } catch (error) {
                console.error('Error al cargar carrusel:', error);
            }
        }

        function mostrarCarrusel(slides) {
            const tbody = document.getElementById('tabla-carrusel');

            if (!slides || slides.length === 0) {
                tbody.innerHTML = '<tr><td colspan="8" class="text-center">No hay imágenes en el carrusel</td></tr>';
                return;
            }

            let html = '';
            slides.forEach(slide => {
                const estadoBadge = slide.activo == 1
                    ? '<span class="badge bg-success">Activo</span>'
                    : '<span class="badge bg-secondary">Inactivo</span>';

                const descripcionCorta = slide.descripcion
                    ? (slide.descripcion.length > 50 ? slide.descripcion.substring(0, 50) + '...' : slide.descripcion)
                    : '-';

                html += `
                    <tr>
                        <td>
                            <img src="../${slide.imagen}" alt="${slide.titulo}" style="width: 100px; height: 60px; object-fit: cover; border-radius: 5px;">
                        </td>
                        <td><span class="badge bg-info">${slide.seccion}</span></td>
                        <td>${slide.titulo || '-'}</td>
                        <td>${descripcionCorta}</td>
                        <td>${slide.enlace || '-'}</td>
                        <td>${slide.orden}</td>
                        <td>${estadoBadge}</td>
                        <td>
                            <button class="btn btn-sm btn-primary" onclick="editarSlide(${slide.id})">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <button class="btn btn-sm btn-danger" onclick="eliminarSlide(${slide.id})">
                                <i class="bi bi-trash"></i>
                            </button>
                        </td>
                    </tr>
                `;
            });

            tbody.innerHTML = html;
        }

        // Formulario nuevo slide
        document.getElementById('formNuevoSlide').addEventListener('submit', async (e) => {
            e.preventDefault();

            const formData = new FormData(e.target);

            try {
                const response = await fetch('../api/admin_carrusel.php', {
                    method: 'POST',
                    body: formData
                });

                const data = await response.json();

                if (data.success) {
                    alert('Imagen agregada exitosamente');
                    bootstrap.Modal.getInstance(document.getElementById('modalNuevoSlide')).hide();
                    e.target.reset();
                    cargarCarrusel();
                } else {
                    alert('Error: ' + data.message);
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Error al guardar la imagen');
            }
        });

        // Editar slide
        async function editarSlide(id) {
            try {
                const response = await fetch('../api/admin_carrusel.php');
                const data = await response.json();

                if (data.success) {
                    const slide = data.slides.find(s => s.id == id);

                    if (slide) {
                        document.getElementById('edit-id').value = slide.id;
                        document.getElementById('edit-seccion').value = slide.seccion;
                        document.getElementById('edit-titulo').value = slide.titulo || '';
                        document.getElementById('edit-descripcion').value = slide.descripcion || '';
                        document.getElementById('edit-enlace').value = slide.enlace || '';
                        document.getElementById('edit-orden').value = slide.orden;
                        document.getElementById('edit-activo').checked = slide.activo == 1;
                        document.getElementById('edit-imagen-preview').src = '../' + slide.imagen;

                        new bootstrap.Modal(document.getElementById('modalEditarSlide')).show();
                    }
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Error al cargar datos del slide');
            }
        }

        // Formulario editar slide
        document.getElementById('formEditarSlide').addEventListener('submit', async (e) => {
            e.preventDefault();

            const formData = new FormData(e.target);
            const data = {};
            formData.forEach((value, key) => {
                if (key === 'activo') {
                    data[key] = document.getElementById('edit-activo').checked ? 1 : 0;
                } else {
                    data[key] = value;
                }
            });

            try {
                const response = await fetch('../api/admin_carrusel.php', {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: new URLSearchParams(data).toString()
                });

                const result = await response.json();

                if (result.success) {
                    alert('Slide actualizado exitosamente');
                    bootstrap.Modal.getInstance(document.getElementById('modalEditarSlide')).hide();
                    cargarCarrusel();
                } else {
                    alert('Error: ' + result.message);
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Error al actualizar el slide');
            }
        });

        // Eliminar slide
        async function eliminarSlide(id) {
            if (!confirm('¿Estás seguro de eliminar esta imagen del carrusel?')) {
                return;
            }

            try {
                const response = await fetch('../api/admin_carrusel.php', {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: new URLSearchParams({ id: id }).toString()
                });

                const data = await response.json();

                if (data.success) {
                    alert('Imagen eliminada exitosamente');
                    cargarCarrusel();
                } else {
                    alert('Error: ' + data.message);
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Error al eliminar la imagen');
            }
        }

        // Actualizar cada 30 segundos
        setInterval(() => {
            cargarDashboard();
            cargarPedidos();
        }, 30000);
    </script>
</body>
</html>
