<?php
// Iniciar sesión al principio del archivo para evitar warnings
if (session_status() === PHP_SESSION_NONE) {
    require_once 'config/session.php';
}

require_once 'config/database.php';

$terapia_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

try {
    $pdo = getDBConnection();
    $stmt = $pdo->prepare("SELECT * FROM terapias WHERE id = ? AND activo = 1");
    $stmt->execute([$terapia_id]);
    $terapia = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$terapia) {
        header('Location: servicios.php');
        exit;
    }
} catch (Exception $e) {
    $error = "Error al cargar la terapia: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($terapia['nombre']) ?> - Terapias Elnath</title>
    <meta name="description" content="<?= htmlspecialchars($terapia['descripcion']) ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="css/global/header.css">
    <link href="css/styles.css" rel="stylesheet">
    <style>
        main h1 {
            background: none !important;
            background-color: transparent !important;
            padding: 0 !important;
        }

        .detail-container {
            background: white;
            border-radius: 20px;
            padding: 40px;
            margin-top: 30px;
            margin-bottom: 50px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
        }

        .therapy-image {
            width: 100%;
            height: 400px;
            object-fit: cover;
            border-radius: 15px;
            margin-bottom: 30px;
        }

        .therapy-title {
            color: #4a5d23;
            font-weight: 800;
            font-size: 2.5rem;
            margin-bottom: 20px;
        }

        .therapy-description {
            color: #333;
            font-size: 1.2rem;
            line-height: 1.8;
            margin-bottom: 30px;
        }

        .info-box {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            padding: 25px;
            border-radius: 15px;
            margin-bottom: 30px;
        }

        .info-item {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
            font-size: 1.1rem;
        }

        .info-item i {
            font-size: 1.5rem;
            color: #4a5d23;
            margin-right: 15px;
        }

        .price-box {
            background: linear-gradient(135deg, #4a5d23 0%, #6b8e23 100%);
            color: white;
            padding: 30px;
            border-radius: 15px;
            text-align: center;
            margin-bottom: 30px;
        }

        .price-label {
            font-size: 1.2rem;
            margin-bottom: 10px;
        }

        .price-amount {
            font-size: 3rem;
            font-weight: 800;
        }

        .btn-pagar {
            background: #009ee3;
            color: white;
            padding: 18px 50px;
            border-radius: 10px;
            font-weight: 700;
            font-size: 1.2rem;
            border: none;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }

        .btn-pagar:hover {
            background: #0084c2;
            transform: scale(1.05);
            box-shadow: 0 8px 25px rgba(0, 158, 227, 0.4);
            color: white;
        }

        .btn-volver {
            color: #666;
            text-decoration: none;
            font-size: 1.1rem;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
        }

        .btn-volver:hover {
            color: #4a5d23;
            transform: translateX(-5px);
        }

        .important-note {
            background: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 20px;
            border-radius: 10px;
            margin-top: 30px;
        }

        .important-note h5 {
            color: #856404;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .important-note p {
            color: #856404;
            margin-bottom: 0;
        }

        .form-control, .form-select {
            border-radius: 10px;
            border: 2px solid #e0e0e0;
            padding: 12px;
        }

        .form-control:focus, .form-select:focus {
            border-color: #4a5d23;
            box-shadow: 0 0 0 0.2rem rgba(74, 93, 35, 0.25);
        }

        .form-label {
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
        }
    </style>
</head>
<body>

<?php include 'header.php'; ?>

<main class="container">
    <div class="mt-4">
        <a href="servicios.php" class="btn-volver">
            <i class="bi bi-arrow-left"></i> Volver a Servicios
        </a>
    </div>

    <div class="detail-container">
        <div class="row">
            <div class="col-lg-6">
                <img src="<?= htmlspecialchars($terapia['imagen']) ?>" alt="<?= htmlspecialchars($terapia['nombre']) ?>" class="therapy-image">
            </div>

            <div class="col-lg-6">
                <h1 class="therapy-title"><?= htmlspecialchars($terapia['nombre']) ?></h1>

                <p class="therapy-description">
                    <?= htmlspecialchars($terapia['descripcion']) ?>
                </p>

                <div class="info-box">
                    <div class="info-item">
                        <i class="bi bi-clock-fill"></i>
                        <span><strong>Duración:</strong> <?= htmlspecialchars($terapia['duracion']) ?></span>
                    </div>
                    <div class="info-item">
                        <i class="bi bi-geo-alt-fill"></i>
                        <span><strong>Modalidad:</strong> <?= htmlspecialchars($terapia['modalidad']) ?></span>
                    </div>
                    <div class="info-item">
                        <i class="bi bi-calendar-check-fill"></i>
                        <span><strong>Reserva:</strong> Coordinación previa requerida</span>
                    </div>
                </div>

                <div class="price-box">
                    <div class="price-label">Inversión por sesión</div>
                    <div class="price-amount">$<?= number_format($terapia['precio'], 0, ',', '.') ?></div>
                    <div style="font-size: 1.1rem; margin-top: 5px;">CLP</div>
                </div>

                <div class="text-center">
                    <button type="button" class="btn btn-pagar" onclick="mostrarFormulario()">
                        <i class="bi bi-calendar-check"></i>
                        Reservar Sesión
                    </button>
                </div>

                <!-- Formulario de reserva -->
                <div id="formulario-reserva" style="display: none; margin-top: 30px; padding-top: 30px; border-top: 2px solid #e0e0e0;">
                    <h4 style="color: #4a5d23; margin-bottom: 20px;">Datos para la Reserva</h4>
                    <form id="form-reserva">
                        <div class="mb-3">
                            <label class="form-label">Nombre Completo *</label>
                            <input type="text" class="form-control" id="nombre" required>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email *</label>
                                <input type="email" class="form-control" id="email" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Teléfono *</label>
                                <input type="tel" class="form-control" id="telefono" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Modalidad Preferida *</label>
                            <select class="form-select" id="modalidad" required>
                                <option value="">Selecciona una opción</option>
                                <option value="presencial">Presencial</option>
                                <option value="distancia">A distancia</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Notas Adicionales (Opcional)</label>
                            <textarea class="form-control" id="notas" rows="3" placeholder="Indícanos tu disponibilidad horaria o cualquier información adicional que debamos saber..."></textarea>
                        </div>
                        <div class="text-center">
                            <button type="button" class="btn btn-pagar" id="btn-confirmar" onclick="confirmarReserva()">
                                <i class="bi bi-check-circle"></i>
                                Confirmar Reserva
                            </button>
                        </div>
                    </form>
                </div>

                <div class="important-note">
                    <h5><i class="bi bi-info-circle-fill"></i> Importante</h5>
                    <p>Una vez realizada la reserva, nos pondremos en contacto contigo en las próximas 24 horas para coordinar la fecha y hora de tu sesión. Para sesiones a distancia, te enviaremos las instrucciones correspondientes.</p>
                </div>
            </div>
        </div>
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function mostrarFormulario() {
        document.getElementById('formulario-reserva').style.display = 'block';
        // Scroll suave hacia el formulario
        document.getElementById('formulario-reserva').scrollIntoView({ behavior: 'smooth', block: 'start' });
    }

    async function confirmarReserva() {
        // Validar formulario
        const nombre = document.getElementById('nombre').value.trim();
        const email = document.getElementById('email').value.trim();
        const telefono = document.getElementById('telefono').value.trim();
        const modalidad = document.getElementById('modalidad').value;

        if (!nombre || !email || !telefono || !modalidad) {
            alert('Por favor, completa todos los campos obligatorios');
            return;
        }

        // Deshabilitar botón
        const btnConfirmar = document.getElementById('btn-confirmar');
        btnConfirmar.disabled = true;
        btnConfirmar.innerHTML = '<i class="bi bi-hourglass-split"></i> Procesando...';

        try {
            const datosReserva = {
                terapia_id: <?= $terapia['id'] ?>,
                terapia_nombre: '<?= addslashes($terapia['nombre']) ?>',
                terapia_precio: <?= $terapia['precio'] ?>,
                nombre: nombre,
                email: email,
                telefono: telefono,
                modalidad: modalidad,
                notas: document.getElementById('notas').value
            };

            const response = await fetch('api/procesar_reserva.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(datosReserva)
            });

            const data = await response.json();

            if (data.success) {
                // Redirigir a página de confirmación
                window.location.href = 'confirmacion_servicio.php?reserva=' + data.numero_reserva;
            } else {
                alert('Error al procesar la reserva: ' + (data.message || 'Error desconocido'));
                btnConfirmar.disabled = false;
                btnConfirmar.innerHTML = '<i class="bi bi-check-circle"></i> Confirmar Reserva';
            }

        } catch (error) {
            console.error('Error al realizar reserva:', error);
            alert('Error al procesar la reserva. Por favor, intenta nuevamente.');
            btnConfirmar.disabled = false;
            btnConfirmar.innerHTML = '<i class="bi bi-check-circle"></i> Confirmar Reserva';
        }
    }
</script>

<?php include 'footer.php'; ?>

</body>
</html>
