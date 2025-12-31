<?php
// Iniciar sesión al principio del archivo para evitar warnings
if (session_status() === PHP_SESSION_NONE) {
    require_once 'config/session.php';
}

// Por ahora solo tenemos Reiki Karuna
// En el futuro, estos datos vendrán de la base de datos
$taller_id = isset($_GET['id']) ? $_GET['id'] : 'reiki-karuna';

// Datos del taller (temporal - luego vendrá de la BD)
$talleres = [
    'reiki-karuna' => [
        'id' => 1,
        'nombre' => 'Reiki Karuna',
        'subtitulo' => 'Reiki compasivo o del amor',
        'descripcion' => 'Es un sistema de sanación, auto sanación y reequilibrado bioenergético, mediante la transmisión de energía universal curativa a través de la imposición de manos.',
        'precio_presencial' => 65000,
        'precio_online' => 60000,
        'duracion' => 'Sábados por la tarde (14:00 hrs en adelante)',
        'modalidad' => 'Presencial / Online - Personalizado',
        'imagen1' => 'img/talleres/reiki/1000103034.png',
        'imagen2' => 'img/talleres/reiki/1000103056.png',
        'incluye' => [
            'Manual impreso anillado (presencial) / Digital (online)',
            'Diploma de participación impreso (presencial) / Digital (online)'
        ]
    ]
];

// Verificar si el taller existe
if (!isset($talleres[$taller_id])) {
    header('Location: talleres.php');
    exit;
}

$taller = $talleres[$taller_id];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($taller['nombre']) ?> - Terapias Elnath</title>
    <meta name="description" content="<?= htmlspecialchars($taller['descripcion']) ?>">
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

        .workshop-image {
            width: 100%;
            height: 400px;
            object-fit: cover;
            border-radius: 15px;
            margin-bottom: 20px;
        }

        .workshop-title {
            color: #4a5d23;
            font-weight: 800;
            font-size: 2.5rem;
            margin-bottom: 10px;
        }

        .workshop-subtitle {
            color: #667eea;
            font-weight: 600;
            font-size: 1.5rem;
            margin-bottom: 20px;
        }

        .workshop-description {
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

        .price-options {
            margin-bottom: 30px;
        }

        .price-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 25px;
            border-radius: 15px;
            text-align: center;
            margin-bottom: 15px;
            cursor: pointer;
            transition: all 0.3s ease;
            border: 3px solid transparent;
        }

        .price-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
        }

        .price-card.selected {
            border-color: #4a5d23;
            box-shadow: 0 8px 25px rgba(74, 93, 35, 0.4);
        }

        .price-label {
            font-size: 1.2rem;
            margin-bottom: 10px;
        }

        .price-amount {
            font-size: 2.5rem;
            font-weight: 800;
        }

        .btn-reservar {
            background: linear-gradient(135deg, #4a5d23 0%, #6b8e23 100%);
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
            box-shadow: 0 8px 25px rgba(74, 93, 35, 0.3);
            color: white;
        }

        .btn-reservar:disabled {
            opacity: 0.6;
            cursor: not-allowed;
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

        .incluye-list {
            list-style: none;
            padding: 0;
        }

        .incluye-list li {
            padding: 10px 0;
            border-bottom: 1px solid #e0e0e0;
        }

        .incluye-list li:last-child {
            border-bottom: none;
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

        .carousel-control-prev,
        .carousel-control-next {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            top: 50%;
            transform: translateY(-50%);
            opacity: 0.8;
            transition: all 0.3s ease;
        }

        .carousel-control-prev:hover,
        .carousel-control-next:hover {
            opacity: 1;
            transform: translateY(-50%) scale(1.1);
        }
    </style>
</head>
<body>

<?php include 'header.php'; ?>

<main class="container">
    <div class="mt-4">
        <a href="talleres.php" class="btn-volver">
            <i class="bi bi-arrow-left"></i> Volver a Talleres
        </a>
    </div>

    <div class="detail-container">
        <div class="row">
            <div class="col-lg-6">
                <!-- Carrusel de imágenes -->
                <div id="tallerCarousel" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-inner">
                        <div class="carousel-item active">
                            <img src="<?= htmlspecialchars($taller['imagen1']) ?>" alt="<?= htmlspecialchars($taller['nombre']) ?>" class="workshop-image d-block w-100">
                        </div>
                        <div class="carousel-item">
                            <img src="<?= htmlspecialchars($taller['imagen2']) ?>" alt="<?= htmlspecialchars($taller['nombre']) ?>" class="workshop-image d-block w-100">
                        </div>
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#tallerCarousel" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Anterior</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#tallerCarousel" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Siguiente</span>
                    </button>
                </div>

                <div class="info-box mt-4">
                    <h5 class="mb-3"><i class="bi bi-check-circle"></i> Incluye:</h5>
                    <ul class="incluye-list">
                        <?php foreach ($taller['incluye'] as $item): ?>
                            <li>📒 <?= htmlspecialchars($item) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>

            <div class="col-lg-6">
                <h1 class="workshop-title">🕉️ <?= htmlspecialchars($taller['nombre']) ?></h1>
                <p class="workshop-subtitle"><?= htmlspecialchars($taller['subtitulo']) ?></p>

                <span class="badge-modalidad" style="display: inline-block; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 10px 20px; border-radius: 25px; font-size: 1rem; font-weight: 600; margin-bottom: 20px;">
                    <?= htmlspecialchars($taller['modalidad']) ?>
                </span>

                <p class="workshop-description">
                    <?= nl2br(htmlspecialchars($taller['descripcion'])) ?>
                </p>

                <div class="info-box">
                    <div class="info-item">
                        <i class="bi bi-calendar-event-fill"></i>
                        <span><strong>Duración:</strong> <?= htmlspecialchars($taller['duracion']) ?></span>
                    </div>
                </div>

                <h4 class="mb-3" style="color: #4a5d23; font-weight: 700;">Selecciona la Modalidad:</h4>

                <div class="price-options">
                    <div class="price-card" id="card-presencial" onclick="seleccionarModalidad('presencial', <?= $taller['precio_presencial'] ?>)">
                        <div class="price-label">💼 Presencial</div>
                        <div class="price-amount">$<?= number_format($taller['precio_presencial'], 0, ',', '.') ?></div>
                        <div style="font-size: 1.1rem; margin-top: 5px;">CLP</div>
                        <div style="font-size: 0.9rem; margin-top: 10px; opacity: 0.9;">
                            Manual impreso + Diploma impreso
                        </div>
                    </div>

                    <div class="price-card" id="card-online" onclick="seleccionarModalidad('online', <?= $taller['precio_online'] ?>)">
                        <div class="price-label">💻 Online</div>
                        <div class="price-amount">$<?= number_format($taller['precio_online'], 0, ',', '.') ?></div>
                        <div style="font-size: 1.1rem; margin-top: 5px;">CLP</div>
                        <div style="font-size: 0.9rem; margin-top: 10px; opacity: 0.9;">
                            Manual digital + Diploma digital
                        </div>
                    </div>
                </div>

                <div class="text-center mb-4">
                    <button type="button" class="btn btn-reservar" id="btn-agregar-carrito" onclick="agregarAlCarrito()" disabled>
                        <i class="bi bi-cart-plus"></i>
                        Agregar al Carrito
                    </button>
                </div>

                <div class="important-note">
                    <h5><i class="bi bi-info-circle-fill"></i> Importante</h5>
                    <p>
                        <strong>Proceso de inscripción:</strong><br>
                        1. Selecciona la modalidad (Presencial u Online)<br>
                        2. Agrega el taller al carrito<br>
                        3. Procede al pago<br>
                        4. Nos contactaremos contigo en 24 horas para coordinar fecha y hora
                    </p>
                </div>
            </div>
        </div>
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    let modalidadSeleccionada = null;
    let precioSeleccionado = 0;

    function seleccionarModalidad(modalidad, precio) {
        // Remover selección anterior
        document.getElementById('card-presencial').classList.remove('selected');
        document.getElementById('card-online').classList.remove('selected');

        // Seleccionar nueva modalidad
        modalidadSeleccionada = modalidad;
        precioSeleccionado = precio;

        if (modalidad === 'presencial') {
            document.getElementById('card-presencial').classList.add('selected');
        } else {
            document.getElementById('card-online').classList.add('selected');
        }

        // Habilitar botón de agregar al carrito
        document.getElementById('btn-agregar-carrito').disabled = false;
    }

    async function agregarAlCarrito() {
        if (!modalidadSeleccionada) {
            alert('Por favor, selecciona una modalidad (Presencial u Online)');
            return;
        }

        const btnAgregar = document.getElementById('btn-agregar-carrito');
        btnAgregar.disabled = true;
        btnAgregar.innerHTML = '<i class="bi bi-hourglass-split"></i> Agregando...';

        try {
            const response = await fetch('api/carrito.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    accion: 'agregar',
                    tipo: 'taller',
                    id: <?= $taller['id'] ?>,
                    nombre: '<?= addslashes($taller['nombre']) ?>',
                    modalidad: modalidadSeleccionada,
                    precio: precioSeleccionado,
                    cantidad: 1
                })
            });

            const data = await response.json();

            if (data.success) {
                // Mostrar mensaje de éxito
                alert('¡Taller agregado al carrito exitosamente!');

                // Actualizar contador del carrito en el header
                actualizarContadorCarrito();

                // Preguntar si quiere ir al carrito o seguir comprando
                if (confirm('¿Deseas ir al carrito para finalizar tu compra?')) {
                    window.location.href = 'carrito.php';
                } else {
                    // Resetear selección
                    document.getElementById('card-presencial').classList.remove('selected');
                    document.getElementById('card-online').classList.remove('selected');
                    modalidadSeleccionada = null;
                    precioSeleccionado = 0;
                    btnAgregar.disabled = true;
                    btnAgregar.innerHTML = '<i class="bi bi-cart-plus"></i> Agregar al Carrito';
                }
            } else {
                alert('Error al agregar al carrito: ' + (data.message || 'Error desconocido'));
                btnAgregar.disabled = false;
                btnAgregar.innerHTML = '<i class="bi bi-cart-plus"></i> Agregar al Carrito';
            }
        } catch (error) {
            console.error('Error:', error);
            alert('Error al agregar al carrito. Por favor, intenta nuevamente.');
            btnAgregar.disabled = false;
            btnAgregar.innerHTML = '<i class="bi bi-cart-plus"></i> Agregar al Carrito';
        }
    }

    function actualizarContadorCarrito() {
        // Recargar la página para actualizar el contador del header
        // En una implementación más sofisticada, podrías hacer esto con AJAX
        location.reload();
    }
</script>

<?php include 'footer.php'; ?>

</body>
</html>
