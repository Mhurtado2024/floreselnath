<?php
require_once '../config/session.php';
require_once '../config/database.php';

// Configurar variables para el header
$page_title = 'Gestión de Clientes';

// Obtener clientes desde la base de datos
try {
    $pdo = getDBConnection();
    $stmt = $pdo->query("
        SELECT
            nombre_cliente,
            email_cliente as email,
            telefono_cliente as telefono,
            COUNT(*) as total_pedidos,
            SUM(total) as total_gastado,
            MAX(fecha_pedido) as ultima_compra
        FROM pedidos
        GROUP BY email_cliente, nombre_cliente, telefono_cliente
        ORDER BY ultima_compra DESC
    ");
    $clientes = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Calcular estadísticas adicionales
    $total_clientes = count($clientes);

    // Clientes nuevos este mes
    $stmt_mes = $pdo->query("
        SELECT COUNT(DISTINCT email_cliente) as nuevos_mes
        FROM pedidos
        WHERE MONTH(fecha_pedido) = MONTH(CURRENT_DATE())
        AND YEAR(fecha_pedido) = YEAR(CURRENT_DATE())
        AND email_cliente NOT IN (
            SELECT DISTINCT email_cliente
            FROM pedidos
            WHERE fecha_pedido < DATE_FORMAT(CURRENT_DATE(), '%Y-%m-01')
        )
    ");
    $nuevos_mes = $stmt_mes->fetch(PDO::FETCH_ASSOC)['nuevos_mes'] ?? 0;

    // Clientes frecuentes (2+ pedidos)
    $stmt_frecuentes = $pdo->query("
        SELECT COUNT(*) as frecuentes
        FROM (
            SELECT email_cliente
            FROM pedidos
            GROUP BY email_cliente
            HAVING COUNT(*) >= 2
        ) as clientes_frecuentes
    ");
    $clientes_frecuentes = $stmt_frecuentes->fetch(PDO::FETCH_ASSOC)['frecuentes'] ?? 0;

} catch (Exception $e) {
    $error = 'Error al cargar clientes: ' . $e->getMessage();
    $clientes = [];
    $total_clientes = 0;
    $nuevos_mes = 0;
    $clientes_frecuentes = 0;
}

include 'admin_header.php';
?>

<!-- Contenido de la página -->
<div class="admin-header">
    <div class="container">
        <h1><i class="bi bi-people"></i> Gestión de Clientes</h1>
    </div>
</div>

<?php if (isset($error)): ?>
    <div class="alert alert-danger">
        <?= htmlspecialchars($error) ?>
    </div>
<?php endif; ?>

<div class="card">
    <div class="card-body">
        <!-- Búsqueda y Exportar -->
        <div class="row mb-4">
            <div class="col-md-6">
                <input type="text" class="form-control" id="buscar-cliente" placeholder="Buscar por nombre o email...">
            </div>
            <div class="col-md-3">
                <button class="btn btn-primary w-100" onclick="buscarCliente()">
                    <i class="bi bi-search"></i> Buscar
                </button>
            </div>
            <div class="col-md-3">
                <button class="btn btn-success w-100" onclick="exportarClientes()">
                    <i class="bi bi-download"></i> Exportar
                </button>
            </div>
        </div>

        <!-- Estadísticas -->
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card text-white" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                    <div class="card-body text-center">
                        <h2 class="mb-0"><?= $total_clientes ?></h2>
                        <p class="mb-0">Total de Clientes</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-white" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                    <div class="card-body text-center">
                        <h2 class="mb-0"><?= $nuevos_mes ?></h2>
                        <p class="mb-0">Nuevos este Mes</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-white" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                    <div class="card-body text-center">
                        <h2 class="mb-0"><?= $clientes_frecuentes ?></h2>
                        <p class="mb-0">Clientes Frecuentes (2+)</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabla de clientes -->
        <h5 class="mt-4 mb-3"><i class="bi bi-people"></i> Base de Datos de Clientes</h5>
        <div class="table-responsive">
            <table class="table table-hover" id="tabla-clientes">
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
                <tbody>
                    <?php if (empty($clientes)): ?>
                        <tr>
                            <td colspan="7" class="text-center">No hay clientes registrados</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($clientes as $cliente): ?>
                            <tr>
                                <td><?= htmlspecialchars($cliente['nombre_cliente']) ?></td>
                                <td><?= htmlspecialchars($cliente['email']) ?></td>
                                <td><?= htmlspecialchars($cliente['telefono'] ?? 'N/A') ?></td>
                                <td><span class="badge bg-info"><?= $cliente['total_pedidos'] ?></span></td>
                                <td><strong>$<?= number_format($cliente['total_gastado'], 0, ',', '.') ?></strong></td>
                                <td><?= date('d/m/Y', strtotime($cliente['ultima_compra'])) ?></td>
                                <td>
                                    <button class="btn btn-sm btn-info" onclick="verPedidosCliente('<?= htmlspecialchars($cliente['email']) ?>')">
                                        <i class="bi bi-eye"></i> Ver Pedidos
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal para ver pedidos del cliente -->
<div class="modal fade" id="modalPedidosCliente" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Pedidos del Cliente</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="contenido-pedidos-cliente">
                Cargando...
            </div>
        </div>
    </div>
</div>

<?php
$extra_scripts = '
<script>
function buscarCliente() {
    const busqueda = document.getElementById("buscar-cliente").value.toLowerCase();
    const filas = document.querySelectorAll("#tabla-clientes tbody tr");

    filas.forEach(fila => {
        const texto = fila.textContent.toLowerCase();
        fila.style.display = texto.includes(busqueda) ? "" : "none";
    });
}

// Buscar mientras escribe
document.getElementById("buscar-cliente").addEventListener("keyup", buscarCliente);

function exportarClientes() {
    // Crear CSV con los datos de la tabla
    const tabla = document.getElementById("tabla-clientes");
    const filas = tabla.querySelectorAll("tbody tr:not([style*=\'display: none\'])");

    if (filas.length === 0 || (filas.length === 1 && filas[0].cells.length === 1)) {
        alert("No hay clientes para exportar");
        return;
    }

    let csv = "Nombre,Email,Teléfono,Pedidos,Total Gastado,Última Compra\\n";

    filas.forEach(fila => {
        if (fila.cells.length > 1) {
            const celdas = Array.from(fila.cells).slice(0, 6); // Excluir la columna de Acciones
            const linea = celdas.map(celda => {
                let texto = celda.textContent.trim().replace(/"/g, \'"\');
                return `"${texto}"`;
            }).join(",");
            csv += linea + "\\n";
        }
    });

    // Descargar el archivo
    const blob = new Blob([csv], { type: "text/csv;charset=utf-8;" });
    const link = document.createElement("a");
    const url = URL.createObjectURL(blob);
    link.setAttribute("href", url);
    link.setAttribute("download", "clientes_" + new Date().toISOString().split("T")[0] + ".csv");
    link.style.visibility = "hidden";
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
}

function verPedidosCliente(email) {
    fetch("../api/pedidos_cliente.php?email=" + encodeURIComponent(email))
        .then(response => response.json())
        .then(data => {
            const modal = new bootstrap.Modal(document.getElementById("modalPedidosCliente"));
            let html = `<h6>Cliente: ${data.cliente}</h6><hr>`;

            if (data.pedidos && data.pedidos.length > 0) {
                html += `
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Pedido</th>
                                <th>Fecha</th>
                                <th>Total</th>
                                <th>Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            ${data.pedidos.map(p => `
                                <tr>
                                    <td>#${p.id}</td>
                                    <td>${p.fecha}</td>
                                    <td>$${Number(p.total).toLocaleString()}</td>
                                    <td><span class="badge bg-info">${p.estado}</span></td>
                                </tr>
                            `).join("")}
                        </tbody>
                    </table>
                `;
            } else {
                html += "<p>No hay pedidos para este cliente</p>";
            }

            document.getElementById("contenido-pedidos-cliente").innerHTML = html;
            modal.show();
        })
        .catch(error => {
            console.error("Error:", error);
            alert("Error al cargar pedidos del cliente");
        });
}
</script>
';

include 'admin_footer.php';
?>
