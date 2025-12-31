<?php
require_once 'config/session.php';
require_once 'config/database.php';

// Verificar que el usuario esté logueado
if (!isset($_SESSION['user_logged_in']) || !$_SESSION['user_logged_in']) {
    header('Location: login.php?redirect=mis-pedidos.php');
    exit;
}

$page_title = 'Mis Pedidos - Terapias Elnath';

$pdo = getDBConnection();
$user_email = $_SESSION['user_email'];

// Obtener pedidos del usuario
$stmt = $pdo->prepare("
    SELECT *
    FROM pedidos
    WHERE email_cliente = ?
    ORDER BY fecha_pedido DESC
");
$stmt->execute([$user_email]);
$pedidos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page_title ?></title>
    <link rel="icon" type="image/png" href="img/logo3.png"/>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="css/global/header.css">
    <link rel="stylesheet" href="css/global/styles.css">
    <style>
        .order-card {
            transition: all 0.3s ease;
            border-left: 4px solid #667eea;
        }
        .order-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }
        .status-badge {
            font-size: 0.85rem;
            padding: 0.4rem 0.8rem;
        }
    </style>
</head>
<body>

<?php include 'header.php'; ?>

<div class="container my-5">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-3 mb-4">
            <div class="card">
                <div class="card-body text-center">
                    <div class="mb-3">
                        <i class="bi bi-person-circle" style="font-size: 5rem; color: #667eea;"></i>
                    </div>
                    <h5><?= htmlspecialchars($_SESSION['user_name']) ?></h5>
                    <p class="text-muted small"><?= htmlspecialchars($_SESSION['user_email']) ?></p>
                    <hr>
                    <ul class="list-unstyled text-start">
                        <li class="mb-2">
                            <a href="mi-cuenta.php" class="text-decoration-none">
                                <i class="bi bi-person"></i> Mis Datos
                            </a>
                        </li>
                        <li class="mb-2">
                            <a href="mis-pedidos.php" class="text-decoration-none fw-bold">
                                <i class="bi bi-box"></i> Mis Pedidos
                            </a>
                        </li>
                        <li class="mb-2">
                            <a href="logout.php" class="text-decoration-none text-danger">
                                <i class="bi bi-box-arrow-right"></i> Cerrar Sesión
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Contenido principal -->
        <div class="col-md-9">
            <div class="card">
                <div class="card-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                    <h4 class="text-white mb-0">
                        <i class="bi bi-box"></i> Mis Pedidos
                    </h4>
                </div>
                <div class="card-body">
                    <?php if (empty($pedidos)): ?>
                        <div class="text-center py-5">
                            <i class="bi bi-inbox" style="font-size: 5rem; color: #dee2e6;"></i>
                            <h5 class="mt-3 text-muted">No tienes pedidos aún</h5>
                            <p class="text-muted">Explora nuestra tienda y realiza tu primera compra</p>
                            <a href="tienda.php" class="btn btn-primary mt-3">
                                <i class="bi bi-shop"></i> Ir a la Tienda
                            </a>
                        </div>
                    <?php else: ?>
                        <div class="row">
                            <?php foreach ($pedidos as $pedido): ?>
                                <?php
                                $statusColors = [
                                    'pendiente' => 'warning',
                                    'confirmado' => 'info',
                                    'preparando' => 'primary',
                                    'enviado' => 'secondary',
                                    'entregado' => 'success',
                                    'cancelado' => 'danger'
                                ];
                                $statusColor = $statusColors[$pedido['estado']] ?? 'secondary';
                                ?>
                                <div class="col-12 mb-3">
                                    <div class="card order-card">
                                        <div class="card-body">
                                            <div class="row align-items-center">
                                                <div class="col-md-2">
                                                    <h5 class="mb-0">#<?= $pedido['id'] ?></h5>
                                                    <small class="text-muted">
                                                        <?= date('d/m/Y', strtotime($pedido['fecha_pedido'])) ?>
                                                    </small>
                                                </div>
                                                <div class="col-md-3">
                                                    <span class="badge bg-<?= $statusColor ?> status-badge">
                                                        <?= ucfirst($pedido['estado']) ?>
                                                    </span>
                                                </div>
                                                <div class="col-md-2">
                                                    <strong>$<?= number_format($pedido['total'], 0, ',', '.') ?></strong>
                                                </div>
                                                <div class="col-md-3">
                                                    <small class="text-muted">
                                                        <i class="bi bi-truck"></i>
                                                        <?= ucfirst($pedido['tipo_entrega']) ?>
                                                    </small>
                                                </div>
                                                <div class="col-md-2 text-end">
                                                    <button class="btn btn-sm btn-outline-primary"
                                                            onclick="verDetallePedido(<?= $pedido['id'] ?>)">
                                                        <i class="bi bi-eye"></i> Ver
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal para detalle del pedido -->
<div class="modal fade" id="modalDetallePedido" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detalle del Pedido</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="contenido-detalle">
                <div class="text-center py-4">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Cargando...</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function verDetallePedido(id) {
    const modal = new bootstrap.Modal(document.getElementById('modalDetallePedido'));
    const contenido = document.getElementById('contenido-detalle');

    contenido.innerHTML = `
        <div class="text-center py-4">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Cargando...</span>
            </div>
        </div>
    `;

    modal.show();

    fetch('api/admin_pedido_detalle.php?id=' + id)
        .then(response => response.json())
        .then(data => {
            if (data.success === false) {
                contenido.innerHTML = `
                    <div class="alert alert-danger">
                        <i class="bi bi-exclamation-triangle"></i> No se pudo cargar el pedido
                    </div>
                `;
                return;
            }

            let html = `
                <div class="row mb-3">
                    <div class="col-md-6">
                        <h6><i class="bi bi-person"></i> Información del Cliente</h6>
                        <p class="mb-1"><strong>Nombre:</strong> ${data.nombre_cliente}</p>
                        <p class="mb-1"><strong>Email:</strong> ${data.email}</p>
                        <p class="mb-1"><strong>Teléfono:</strong> ${data.telefono || 'N/A'}</p>
                    </div>
                    <div class="col-md-6">
                        <h6><i class="bi bi-truck"></i> Información de Entrega</h6>
                        <p class="mb-1"><strong>Tipo:</strong> ${data.tipo_entrega}</p>
                        <p class="mb-1"><strong>Dirección:</strong> ${data.direccion || 'N/A'}</p>
                        <p class="mb-1"><strong>Comuna:</strong> ${data.comuna || 'N/A'}</p>
                    </div>
                </div>
                <hr>
                <h6><i class="bi bi-box"></i> Productos/Servicios</h6>
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Producto/Servicio</th>
                                <th>Cantidad</th>
                                <th>Precio</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
            `;

            if (data.items && data.items.length > 0) {
                data.items.forEach(item => {
                    html += `
                        <tr>
                            <td>${item.nombre}</td>
                            <td>${item.cantidad}</td>
                            <td>$${Number(item.precio).toLocaleString()}</td>
                            <td>$${Number(item.subtotal).toLocaleString()}</td>
                        </tr>
                    `;
                });
            }

            html += `
                        </tbody>
                    </table>
                </div>
                <div class="text-end mt-3">
                    <h5>Total: $${Number(data.total).toLocaleString()}</h5>
                </div>
            `;

            contenido.innerHTML = html;
        })
        .catch(error => {
            contenido.innerHTML = `
                <div class="alert alert-danger">
                    <i class="bi bi-exclamation-triangle"></i> Error al cargar el pedido
                </div>
            `;
        });
}
</script>

<?php include 'footer.php'; ?>
