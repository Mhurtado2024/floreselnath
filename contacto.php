<?php
// Iniciar sesión al principio del archivo para evitar warnings
if (session_status() === PHP_SESSION_NONE) {
    require_once 'config/session.php';
}
require_once 'registrar_visita.php';
registrarVisita('contacto.php');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contacto - Terapias Elnath</title>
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

        .page-title {
            color: #000000 !important;
            font-weight: 800;
            font-size: 3rem;
            text-shadow: 2px 2px 4px rgba(255, 255, 255, 0.8), 0 0 10px rgba(255, 255, 255, 0.6);
            margin-bottom: 20px;
            text-align: center;
            background: none !important;
            background-color: transparent !important;
            padding: 0 !important;
            border: none !important;
            box-shadow: none !important;
        }

        .page-subtitle {
            color: #1e3a8a;
            font-size: 1.5rem;
            text-shadow: 1px 1px 2px rgba(255, 255, 255, 0.8);
            margin-bottom: 50px;
            text-align: center;
        }

        .contact-card {
            background: white;
            border-radius: 20px;
            padding: 40px;
            margin-bottom: 30px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1);
            transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
            border: 2px solid transparent;
            position: relative;
            overflow: hidden;
        }

        .contact-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            transform: scaleX(0);
            transition: transform 0.4s ease;
        }

        .contact-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 50px rgba(102, 126, 234, 0.25);
            border-color: rgba(102, 126, 234, 0.3);
        }

        .contact-card:hover::before {
            transform: scaleX(1);
        }

        .contact-info-box {
            background: linear-gradient(135deg, #f5f7fa 0%, #e8eaf6 100%);
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 30px;
        }

        .contact-item {
            display: flex;
            align-items: center;
            margin-bottom: 25px;
            font-size: 1.1rem;
        }

        .contact-item:last-child {
            margin-bottom: 0;
        }

        .contact-item i {
            font-size: 2rem;
            color: #4a5d23;
            margin-right: 20px;
            min-width: 40px;
            text-align: center;
        }

        .contact-item a {
            color: #333;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .contact-item a:hover {
            color: #4a5d23;
        }

        .form-control, .form-select, textarea {
            border-radius: 10px;
            border: 2px solid #e0e0e0;
            padding: 12px;
        }

        .form-control:focus, .form-select:focus, textarea:focus {
            border-color: #4a5d23;
            box-shadow: 0 0 0 0.2rem rgba(74, 93, 35, 0.25);
        }

        .form-label {
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
        }

        .btn-enviar {
            background: linear-gradient(135deg, #4a5d23 0%, #6b8e23 100%);
            color: white;
            padding: 15px 50px;
            border-radius: 10px;
            font-weight: 700;
            font-size: 1.1rem;
            border: none;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }

        .btn-enviar:hover {
            transform: scale(1.05);
            box-shadow: 0 8px 25px rgba(74, 93, 35, 0.4);
            color: white;
        }

        .section-title {
            color: #4a5d23;
            font-weight: 700;
            font-size: 1.8rem;
            margin-bottom: 25px;
        }

        .social-links {
            display: flex;
            gap: 20px;
            margin-top: 20px;
        }

        .social-link {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .social-link:hover {
            transform: scale(1.1);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
            color: white;
        }

        @media (max-width: 768px) {
            .page-title {
                font-size: 2rem;
            }

            .contact-card {
                padding: 25px;
            }
        }
    </style>
</head>
<body>
    <?php include "header.php"; ?>

    <main class="container mt-5 text-center">
        <h1 class="page-title">CONTACTO</h1>
        <p class="page-subtitle">Estamos aquí para ayudarte</p>

        <div class="row">
            <!-- Información de Contacto -->
            <div class="col-lg-5 mb-4">
                <div class="contact-card text-start">
                    <h2 class="section-title">
                        <i class="bi bi-geo-alt-fill"></i> Información de Contacto
                    </h2>

                    <div class="contact-info-box">
                        <div class="contact-item">
                            <i class="bi bi-telephone-fill"></i>
                            <div>
                                <strong>Teléfono</strong><br>
                                <a href="tel:+56946894771">+56 9 4689 4771</a>
                            </div>
                        </div>
                        <!--
                        <div class="contact-item">
                            <i class="bi bi-envelope-fill"></i>
                            <div>
                                <strong>Email</strong><br>
                                <a href="mailto:contacto@floreselnath.cl">contacto@floreselnath.cl</a>
                            </div>
                        </div>
                        -->
                        <div class="contact-item">
                            <i class="bi bi-clock-fill"></i>
                            <div>
                                <strong>Horario de Atención</strong><br>
                                Lunes a Viernes: 9:00 - 19:00<br>
                                Sábado: 10:00 - 14:00
                            </div>
                        </div>
                        <div class="contact-item">
                            <i class="bi bi-geo-alt-fill"></i>
                            <div>
                                <strong>Ubicación</strong><br>
                                Quilpué, Región de Valparaíso
                            </div>
                        </div>
                    </div>

                    <h3 class="section-title mt-4">
                        <i class="bi bi-share-fill"></i> Síguenos
                    </h3>

                    <div class="social-links">
                        <a href="https://www.instagram.com/floreselnath?igsh=OTVlZjQ3dG1uMW1q" target="_blank" class="social-link" title="Instagram">
                            <i class="bi bi-instagram"></i>
                        </a>
                        <!--
                        <a href="https://www.facebook.com/floreselnath" target="_blank" class="social-link" title="Facebook">
                            <i class="bi bi-facebook"></i>
                        </a>
                        -->
                        <a href="https://wa.me/56946894771" target="_blank" class="social-link" title="WhatsApp">
                            <i class="bi bi-whatsapp"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Formulario de Contacto -->
            <div class="col-lg-7 mb-4">
                <div class="contact-card text-start">
                    <h2 class="section-title">
                        <i class="bi bi-envelope-paper-fill"></i> Envíanos un Mensaje
                    </h2>

                    <form id="form-contacto">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nombre Completo *</label>
                                <input type="text" class="form-control" id="nombre" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email *</label>
                                <input type="email" class="form-control" id="email" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Teléfono *</label>
                                <input type="tel" class="form-control" id="telefono" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Asunto *</label>
                                <select class="form-select" id="asunto" required>
                                    <option value="">Selecciona una opción</option>
                                    <option value="consulta-general">Consulta General</option>
                                    <option value="terapias">Información sobre Terapias</option>
                                    <option value="productos">Consulta sobre Productos</option>
                                    <option value="reservas">Reservas y Horarios</option>
                                    <option value="otro">Otro</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Mensaje *</label>
                            <textarea class="form-control" id="mensaje" rows="6" required placeholder="Escribe tu mensaje aquí..."></textarea>
                        </div>

                        <div class="text-center">
                            <button type="submit" class="btn btn-enviar" id="btn-enviar">
                                <i class="bi bi-send-fill"></i>
                                Enviar Mensaje
                            </button>
                        </div>
                    </form>

                    <div id="mensaje-resultado" class="mt-4" style="display: none;"></div>
                </div>
            </div>
        </div>
    </main>

    <?php include "footer.php"; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('form-contacto').addEventListener('submit', async function(e) {
            e.preventDefault();

            const nombre = document.getElementById('nombre').value.trim();
            const email = document.getElementById('email').value.trim();
            const telefono = document.getElementById('telefono').value.trim();
            const asunto = document.getElementById('asunto').value;
            const mensaje = document.getElementById('mensaje').value.trim();

            if (!nombre || !email || !telefono || !asunto || !mensaje) {
                mostrarMensaje('Por favor, completa todos los campos obligatorios', 'danger');
                return;
            }

            const btnEnviar = document.getElementById('btn-enviar');
            btnEnviar.disabled = true;
            btnEnviar.innerHTML = '<i class="bi bi-hourglass-split"></i> Enviando...';

            try {
                const response = await fetch('api/procesar_contacto.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        nombre: nombre,
                        email: email,
                        telefono: telefono,
                        asunto: asunto,
                        mensaje: mensaje
                    })
                });

                const data = await response.json();

                if (data.success) {
                    mostrarMensaje('¡Mensaje enviado exitosamente! Te contactaremos pronto.', 'success');
                    document.getElementById('form-contacto').reset();
                } else {
                    mostrarMensaje('Error al enviar el mensaje: ' + (data.message || 'Error desconocido'), 'danger');
                }

            } catch (error) {
                console.error('Error:', error);
                mostrarMensaje('Error al enviar el mensaje. Por favor, intenta nuevamente.', 'danger');
            } finally {
                btnEnviar.disabled = false;
                btnEnviar.innerHTML = '<i class="bi bi-send-fill"></i> Enviar Mensaje';
            }
        });

        function mostrarMensaje(texto, tipo) {
            const mensajeDiv = document.getElementById('mensaje-resultado');
            mensajeDiv.className = `alert alert-${tipo}`;
            mensajeDiv.textContent = texto;
            mensajeDiv.style.display = 'block';

            setTimeout(() => {
                mensajeDiv.style.display = 'none';
            }, 5000);
        }
    </script>
</body>
</html>
