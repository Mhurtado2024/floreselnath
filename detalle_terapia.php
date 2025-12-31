<?php
// Iniciar sesión al principio del archivo para evitar warnings
if (session_status() === PHP_SESSION_NONE) {
    require_once 'config/session.php';
}

require_once 'config/database.php';
require_once 'registrar_visita.php';

$terapia_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

try {
    $pdo = getDBConnection();
    $stmt = $pdo->prepare("SELECT * FROM terapias WHERE id = ? AND activo = 1");
    $stmt->execute([$terapia_id]);
    $terapia = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$terapia) {
        header('Location: terapias.php');
        exit;
    }

    // Registrar visita con el nombre de la terapia
    registrarVisita('terapia: ' . $terapia['nombre']);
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
            margin-bottom: 20px;
        }

        .therapy-title {
            color: #4a5d23;
            font-weight: 800;
            font-size: 2.5rem;
            margin-bottom: 20px;
        }

        .therapy-description {
            font-size: 1.2rem;
            line-height: 1.8;
            color: #555;
            margin-bottom: 30px;
        }

        .info-box {
            background: #f8f9fa;
            padding: 25px;
            border-radius: 15px;
            margin-bottom: 30px;
        }

        .info-item {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 15px;
            font-size: 1.1rem;
        }

        .info-item:last-child {
            margin-bottom: 0;
        }

        .info-item i {
            color: #4a5d23;
            font-size: 1.5rem;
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

        .btn-reservar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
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

        .btn-reservar:hover {
            transform: scale(1.05);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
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

        .payment-section {
            background: #f8f9fa;
            padding: 30px;
            border-radius: 15px;
            margin-top: 30px;
        }

        .form-control, .form-select {
            border-radius: 10px;
            border: 2px solid #e0e0e0;
            padding: 12px;
        }

        .form-control:focus, .form-select:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }

        .form-label {
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
        }

        .payment-method {
            border: 2px solid #e0e0e0;
            padding: 20px;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-bottom: 15px;
        }

        .payment-method:hover {
            border-color: #667eea;
            background: #f8f9ff;
        }

        .payment-method.selected {
            border-color: #667eea;
            background: #f8f9ff;
        }

        .payment-method input[type="radio"] {
            margin-right: 15px;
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
    </style>
</head>
<body>

<?php include 'header.php'; ?>

<main class="container">
    <div class="mt-4">
        <a href="terapias.php" class="btn-volver">
            <i class="bi bi-arrow-left"></i> Volver a Terapias
        </a>
    </div>

    <div class="detail-container">
        <div class="row">
            <div class="col-lg-6">
                <img src="<?= htmlspecialchars($terapia['imagen']) ?>" alt="<?= htmlspecialchars($terapia['nombre']) ?>" class="therapy-image">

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
                        <span><strong>Coordinación:</strong> <?= htmlspecialchars($terapia['coordinacion']) ?></span>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <h1 class="therapy-title"><?= htmlspecialchars($terapia['nombre']) ?></h1>

                <p class="therapy-description">
                    <?= nl2br(htmlspecialchars($terapia['descripcion'])) ?>
                </p>

                <div class="price-box">
                    <div class="price-label">Inversión por sesión</div>
                    <div class="price-amount">$<?= number_format($terapia['precio'], 0, ',', '.') ?></div>
                    <div style="font-size: 1.1rem; margin-top: 5px;">CLP</div>
                </div>

                <div class="text-center mb-4">
                    <button type="button" class="btn btn-reservar" onclick="mostrarFormularioPago()">
                        <i class="bi bi-credit-card"></i>
                        Pagar y Reservar
                    </button>
                </div>

                <!-- Formulario de pago y reserva -->
                <div id="formulario-pago" style="display: none;">
                    <div class="payment-section">
                        <h4 style="color: #667eea; margin-bottom: 25px; text-align: center;">
                            <i class="bi bi-person-fill"></i> Completa tus datos
                        </h4>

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
                                <?php if (strtolower($terapia['nombre']) === 'biomagnetismo'): ?>
                                    <input type="text" class="form-control" value="Presencial" readonly style="background-color: #e9ecef;">
                                    <input type="hidden" id="modalidad" name="modalidad" value="presencial">
                                    <small class="text-muted">Esta terapia solo está disponible de forma presencial</small>
                                <?php else: ?>
                                    <select class="form-select" id="modalidad" required>
                                        <option value="">Selecciona una opción</option>
                                        <option value="presencial" selected>Presencial</option>
                                        <option value="distancia">A distancia</option>
                                    </select>
                                <?php endif; ?>
                            </div>

                            <div class="mb-4">
                                <label class="form-label">Notas Adicionales (Opcional)</label>
                                <textarea class="form-control" id="notas" rows="3" placeholder="Indícanos tu disponibilidad horaria o información adicional..."></textarea>
                            </div>

                            <h5 style="color: #667eea; margin-bottom: 20px; text-align: center;">
                                <i class="bi bi-credit-card-fill"></i> Selecciona Método de Pago
                            </h5>

                            <div class="payment-method" onclick="seleccionarMetodo('mercadopago')">
                                <label style="cursor: pointer; width: 100%; display: flex; align-items: center;">
                                    <input type="radio" name="metodo_pago" value="mercadopago" id="mp-radio">
                                    <div>
                                        <strong style="font-size: 1.1rem;">💳 Mercado Pago</strong>
                                        <div style="color: #666; font-size: 0.9rem; margin-top: 5px;">
                                            Paga con tarjeta de crédito o débito
                                        </div>
                                    </div>
                                </label>
                            </div>

                            <div class="payment-method" onclick="seleccionarMetodo('transferencia')">
                                <label style="cursor: pointer; width: 100%; display: flex; align-items: center;">
                                    <input type="radio" name="metodo_pago" value="transferencia" id="trans-radio">
                                    <div>
                                        <strong style="font-size: 1.1rem;">🏦 Transferencia Bancaria</strong>
                                        <div style="color: #666; font-size: 0.9rem; margin-top: 5px;">
                                            Te enviaremos los datos bancarios
                                        </div>
                                    </div>
                                </label>
                            </div>

                            <div class="text-center mt-4">
                                <button type="button" class="btn btn-reservar" id="btn-procesar" onclick="procesarReserva()">
                                    <i class="bi bi-check-circle"></i>
                                    Confirmar y Proceder al Pago
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="important-note">
                    <h5><i class="bi bi-info-circle-fill"></i> Importante</h5>
                    <p>
                        <strong>Proceso de reserva:</strong><br>
                        1. Completa tus datos y selecciona método de pago<br>
                        2. Realiza el pago de la sesión<br>
                        3. Nos contactaremos contigo en 24 horas para coordinar fecha y hora
                    </p>
                </div>
            </div>
        </div>
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function mostrarFormularioPago() {
        document.getElementById('formulario-pago').style.display = 'block';
        document.getElementById('formulario-pago').scrollIntoView({ behavior: 'smooth', block: 'start' });
    }

    function seleccionarMetodo(metodo) {
        // Remover selección anterior
        document.querySelectorAll('.payment-method').forEach(el => el.classList.remove('selected'));

        // Seleccionar nuevo método
        if (metodo === 'mercadopago') {
            document.getElementById('mp-radio').checked = true;
            document.getElementById('mp-radio').parentElement.parentElement.classList.add('selected');
        } else {
            document.getElementById('trans-radio').checked = true;
            document.getElementById('trans-radio').parentElement.parentElement.classList.add('selected');
        }
    }

    async function procesarReserva() {
        // Validar formulario
        const nombre = document.getElementById('nombre').value.trim();
        const email = document.getElementById('email').value.trim();
        const telefono = document.getElementById('telefono').value.trim();
        const modalidad = document.getElementById('modalidad').value;
        const metodoPago = document.querySelector('input[name="metodo_pago"]:checked');

        if (!nombre || !email || !telefono || !modalidad) {
            alert('Por favor, completa todos los campos obligatorios');
            return;
        }

        if (!metodoPago) {
            alert('Por favor, selecciona un método de pago');
            return;
        }

        // Deshabilitar botón
        const btnProcesar = document.getElementById('btn-procesar');
        btnProcesar.disabled = true;
        btnProcesar.innerHTML = '<i class="bi bi-hourglass-split"></i> Procesando...';

        try {
            const datosReserva = {
                terapia_id: <?= $terapia['id'] ?>,
                terapia_nombre: '<?= addslashes($terapia['nombre']) ?>',
                terapia_precio: <?= $terapia['precio'] ?>,
                nombre: nombre,
                email: email,
                telefono: telefono,
                modalidad: modalidad,
                notas: document.getElementById('notas').value,
                metodo_pago: metodoPago.value
            };

            const response = await fetch('api/procesar_reserva_pago.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(datosReserva)
            });

            const data = await response.json();

            if (data.success) {
                if (data.redirect_url) {
                    // Mercado Pago - redirigir
                    window.location.href = data.redirect_url;
                } else {
                    // Transferencia - ir a confirmación
                    window.location.href = 'confirmacion_servicio.php?reserva=' + data.numero_reserva;
                }
            } else {
                alert('Error al procesar la reserva: ' + (data.message || 'Error desconocido'));
                btnProcesar.disabled = false;
                btnProcesar.innerHTML = '<i class="bi bi-check-circle"></i> Confirmar y Proceder al Pago';
            }
        } catch (error) {
            console.error('Error:', error);
            alert('Error al procesar la reserva. Por favor, intenta nuevamente.');
            btnProcesar.disabled = false;
            btnProcesar.innerHTML = '<i class="bi bi-check-circle"></i> Confirmar y Proceder al Pago';
        }
    }
</script>

<?php include 'footer.php'; ?>

</body>
</html>
