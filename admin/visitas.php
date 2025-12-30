<?php
require_once '../config/session.php';
require_once '../config/database.php';

// Configurar variables para el header
$page_title = 'Estadísticas de Visitas';

// Estilos adicionales para gráficos
$extra_styles = '
<style>
.stats-card {
    background: white;
    padding: 1.5rem;
    border-radius: 10px;
    text-align: center;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    transition: transform 0.2s;
}

.stats-card:hover {
    transform: translateY(-5px);
}

.stats-card h3 {
    font-size: 2.5rem;
    margin: 0.5rem 0;
    font-weight: bold;
}

.stats-card p {
    margin-bottom: 0;
    font-size: 0.9rem;
}

.pedidos-table {
    background: white;
    padding: 1.5rem;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.pedidos-table h5 {
    margin-bottom: 1rem;
    color: #333;
}
</style>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
';

include 'admin_header.php';
?>

<!-- Contenido de la página -->
<div class="admin-header">
    <div class="container">
        <h1><i class="bi bi-eye"></i> Estadísticas de Visitas</h1>
    </div>
</div>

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

<?php
$extra_scripts = '
<script>
let chartVisitasHistorico = null;

// Cargar estadísticas al iniciar
document.addEventListener("DOMContentLoaded", function() {
    cargarEstadisticasVisitas();
});

async function cargarEstadisticasVisitas() {
    try {
        const response = await fetch("../api/admin_visitas.php");
        const data = await response.json();

        if (data.success) {
            // Actualizar visitas de hoy
            document.getElementById("stat-visitas-hoy").textContent = data.visitas_hoy.visitas_unicas || 0;
            document.getElementById("stat-total-visitas-hoy").textContent = (data.visitas_hoy.total_visitas || 0) + " visitas totales";

            // Actualizar visitas de la semana
            document.getElementById("stat-visitas-semana").textContent = data.visitas_semana.visitas_unicas || 0;
            document.getElementById("stat-promedio-diario").textContent = "Promedio: " + (data.visitas_semana.promedio_diario || 0) + "/día";

            // Actualizar visitas del mes
            document.getElementById("stat-visitas-mes").textContent = data.visitas_mes.visitas_unicas || 0;
            document.getElementById("stat-dias-mes").textContent = (data.visitas_mes.dias_con_visitas || 0) + " días con visitas";

            // Actualizar estadísticas generales
            document.getElementById("stat-visitantes-unicos").textContent = data.estadisticas_generales.visitantes_unicos || 0;
            document.getElementById("stat-dias-registrados").textContent = (data.estadisticas_generales.dias_registrados || 0) + " días registrados";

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
        console.error("Error al cargar estadísticas de visitas:", error);
    }
}

function mostrarTablaVisitasDetalle(visitasHistorico) {
    const tbody = document.getElementById("tabla-visitas-detalle");

    if (!visitasHistorico || visitasHistorico.length === 0) {
        tbody.innerHTML = "<tr><td colspan=\"4\" class=\"text-center\">No hay datos</td></tr>";
        return;
    }

    let html = "";
    // Mostrar en orden inverso (más recientes primero)
    visitasHistorico.slice().reverse().forEach(visita => {
        const fecha = new Date(visita.fecha + "T00:00:00");
        const fechaFormateada = fecha.toLocaleDateString("es-CL", {
            weekday: "short",
            year: "numeric",
            month: "short",
            day: "numeric"
        });
        const promedio = visita.visitas_unicas > 0
            ? (visita.total_visitas / visita.visitas_unicas).toFixed(1)
            : "0";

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
        document.querySelectorAll(".btn-group .btn").forEach(btn => {
            btn.classList.remove("active");
        });
        event.target.classList.add("active");

        const fechaHasta = new Date();
        const fechaDesde = new Date();
        fechaDesde.setDate(fechaHasta.getDate() - dias);

        const params = new URLSearchParams({
            fecha_desde: fechaDesde.toISOString().split("T")[0],
            fecha_hasta: fechaHasta.toISOString().split("T")[0]
        });

        const response = await fetch("../api/admin_visitas.php?" + params.toString());
        const data = await response.json();

        if (data.success && data.visitas_periodo) {
            let totalVisitas = 0;
            let visitantesUnicos = new Set();
            let diasConVisitas = 0;

            data.visitas_periodo.forEach(v => {
                totalVisitas += parseInt(v.total_visitas);
                diasConVisitas++;
            });

            const promedioDiario = dias > 0 ? (totalVisitas / dias).toFixed(1) : 0;

            document.getElementById("resumen-total").textContent = totalVisitas;
            document.getElementById("resumen-unicos").textContent = data.visitas_periodo.length > 0
                ? data.visitas_periodo.reduce((sum, v) => sum + parseInt(v.visitas_unicas), 0)
                : 0;
            document.getElementById("resumen-promedio").textContent = promedioDiario;
            document.getElementById("resumen-dias").textContent = diasConVisitas;
        }
    } catch (error) {
        console.error("Error al cargar resumen de visitas:", error);
    }
}

function cargarGraficoHistoricoVisitas(visitasHistorico) {
    const ctx = document.getElementById("chartVisitasHistorico");

    if (!ctx) {
        console.error("Canvas element chartVisitasHistorico not found");
        return;
    }

    if (chartVisitasHistorico) {
        chartVisitasHistorico.destroy();
    }

    // Verificar si hay datos
    if (!visitasHistorico || visitasHistorico.length === 0) {
        ctx.parentElement.innerHTML = "<p class=\"text-muted text-center\">No hay datos históricos de visitas</p>";
        return;
    }

    const labels = visitasHistorico.map(v => {
        const fecha = new Date(v.fecha + "T00:00:00");
        return fecha.toLocaleDateString("es-CL", { day: "2-digit", month: "short" });
    });
    const visitasUnicas = visitasHistorico.map(v => parseInt(v.visitas_unicas));
    const visitasTotales = visitasHistorico.map(v => parseInt(v.total_visitas));

    try {
        chartVisitasHistorico = new Chart(ctx, {
            type: "line",
            data: {
                labels: labels,
                datasets: [
                    {
                        label: "Visitas Únicas",
                        data: visitasUnicas,
                        borderColor: "#ff5722",
                        backgroundColor: "rgba(255, 87, 34, 0.1)",
                        tension: 0.4,
                        fill: true
                    },
                    {
                        label: "Visitas Totales",
                        data: visitasTotales,
                        borderColor: "#00bcd4",
                        backgroundColor: "rgba(0, 188, 212, 0.1)",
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
                        position: "top",
                        labels: {
                            usePointStyle: true,
                            padding: 15
                        }
                    },
                    tooltip: {
                        mode: "index",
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
        console.error("Error al crear gráfico de visitas históricas:", error);
        ctx.parentElement.innerHTML = "<p class=\"text-muted text-center\">Error al cargar gráfico</p>";
    }
}

function mostrarPaginasPopulares(paginas) {
    const container = document.getElementById("paginas-populares");

    if (!container) {
        console.error("Container paginas-populares no encontrado");
        return;
    }

    if (!paginas || paginas.length === 0) {
        container.innerHTML = "<p class=\"text-muted\">No hay datos de hoy</p>";
        return;
    }

    // Mapeo de nombres de páginas a nombres amigables
    const nombresPaginas = {
        "index": "Inicio",
        "productos.php": "Productos",
        "terapias.php": "Terapias",
        "carrito.php": "Carrito",
        "checkout.php": "Checkout",
        "nosotros.php": "Nosotros",
        "contacto.php": "Contacto",
        "testimonios.php": "Testimonios",
        "videos.php": "Videos"
    };

    let html = "<div class=\"list-group\">";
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
    html += "</div>";

    container.innerHTML = html;
}
</script>
';

include 'admin_footer.php';
?>
