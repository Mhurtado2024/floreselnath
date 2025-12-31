<?php
require_once 'config/session.php';

$page_title = 'Política de Privacidad - Terapias Elnath';
$hide_cart_badge = false;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page_title ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="css/global/header.css">
    <link rel="stylesheet" href="css/global/styles.css">
</head>
<body>

<?php include 'header.php'; ?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card shadow-lg border-0">
                <div class="card-header bg-gradient text-white text-center py-4" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                    <h1 class="mb-0"><i class="bi bi-shield-check"></i> Política de Privacidad</h1>
                    <p class="mb-0 mt-2">Última actualización: <?= date('d/m/Y') ?></p>
                </div>
                <div class="card-body p-5">

                    <div class="alert alert-info">
                        <i class="bi bi-info-circle"></i>
                        <strong>Terapias Complementarias Elnath</strong> se compromete a proteger tu privacidad y tus datos personales.
                    </div>

                    <h3 class="mt-4 mb-3"><i class="bi bi-building"></i> 1. Responsable del Tratamiento de Datos</h3>
                    <p><strong>Razón Social:</strong> Terapias Complementarias Elnath<br>
                    <strong>Domicilio:</strong> Quilpué, Región de Valparaíso, Chile<br>
                    <strong>Contacto:</strong> <a href="https://wa.me/56946894771">+56 9 4689 4771</a> | <a href="contacto.php">Formulario de contacto</a></p>

                    <h3 class="mt-4 mb-3"><i class="bi bi-database"></i> 2. Datos que Recopilamos</h3>
                    <p>Recopilamos los siguientes tipos de información:</p>
                    <ul>
                        <li><strong>Datos de navegación:</strong> Dirección IP, páginas visitadas, fecha y hora de acceso, tipo de navegador, sistema operativo.</li>
                        <li><strong>Datos de pedidos:</strong> Nombre, email, teléfono, dirección de envío (solo cuando realizas un pedido).</li>
                        <li><strong>Datos de contacto:</strong> Nombre, email, teléfono y mensaje (cuando usas el formulario de contacto).</li>
                        <li><strong>Datos de cuenta de usuario:</strong> Nombre, email, contraseña encriptada (si te registras).</li>
                        <li><strong>Cookies y sesiones:</strong> Para mantener tu sesión activa y recordar tu carrito de compras.</li>
                    </ul>

                    <h3 class="mt-4 mb-3"><i class="bi bi-bullseye"></i> 3. Finalidad del Tratamiento de Datos</h3>
                    <p>Utilizamos tus datos para:</p>
                    <ul>
                        <li>Procesar y gestionar tus pedidos de productos, terapias y talleres</li>
                        <li>Mejorar la experiencia de usuario en el sitio web</li>
                        <li>Realizar análisis estadísticos de visitas y navegación</li>
                        <li>Responder a tus consultas y solicitudes de información</li>
                        <li>Garantizar la seguridad del sitio web y prevenir fraudes</li>
                        <li>Cumplir con obligaciones legales y fiscales</li>
                        <li>Enviar información sobre tus pedidos (confirmación, estado de envío, etc.)</li>
                    </ul>

                    <h3 class="mt-4 mb-3"><i class="bi bi-balance-scale"></i> 4. Base Legal del Tratamiento</h3>
                    <p>Tratamos tus datos personales con base en:</p>
                    <ul>
                        <li><strong>Ejecución de un contrato:</strong> Cuando realizas un pedido</li>
                        <li><strong>Consentimiento:</strong> Cuando aceptas nuestra política de privacidad</li>
                        <li><strong>Interés legítimo:</strong> Para análisis estadísticos y mejora del servicio</li>
                        <li><strong>Obligación legal:</strong> Para cumplir con normativas fiscales y comerciales</li>
                    </ul>

                    <h3 class="mt-4 mb-3"><i class="bi bi-clock-history"></i> 5. Plazo de Conservación de Datos</h3>
                    <ul>
                        <li><strong>Datos de navegación:</strong> Se conservan por un máximo de 2 años</li>
                        <li><strong>Datos de pedidos:</strong> Se conservan durante 5 años (obligación fiscal)</li>
                        <li><strong>Datos de cuenta de usuario:</strong> Hasta que solicites su eliminación</li>
                        <li><strong>Datos de contacto:</strong> Se eliminan después de 1 año de inactividad</li>
                    </ul>

                    <h3 class="mt-4 mb-3"><i class="bi bi-share"></i> 6. Compartir Datos con Terceros</h3>
                    <p>NO vendemos, alquilamos ni compartimos tus datos personales con terceros con fines comerciales.</p>
                    <p>Únicamente compartimos datos con:</p>
                    <ul>
                        <li><strong>Servicios de envío:</strong> Para la entrega de productos (nombre, dirección, teléfono)</li>
                        <li><strong>Procesadores de pago:</strong> Para procesar transacciones (cuando aplique)</li>
                        <li><strong>Autoridades competentes:</strong> Cuando sea requerido por ley</li>
                    </ul>

                    <h3 class="mt-4 mb-3"><i class="bi bi-person-check"></i> 7. Tus Derechos</h3>
                    <p>De acuerdo con la Ley N° 19.628 de Protección de Datos Personales de Chile, tienes derecho a:</p>
                    <ul>
                        <li><i class="bi bi-check-circle text-success"></i> <strong>Acceso:</strong> Solicitar una copia de tus datos personales</li>
                        <li><i class="bi bi-check-circle text-success"></i> <strong>Rectificación:</strong> Corregir datos inexactos o incompletos</li>
                        <li><i class="bi bi-check-circle text-success"></i> <strong>Eliminación:</strong> Solicitar la eliminación de tus datos (derecho al olvido)</li>
                        <li><i class="bi bi-check-circle text-success"></i> <strong>Oposición:</strong> Oponerte al tratamiento de tus datos</li>
                        <li><i class="bi bi-check-circle text-success"></i> <strong>Limitación:</strong> Limitar el uso de tus datos</li>
                        <li><i class="bi bi-check-circle text-success"></i> <strong>Portabilidad:</strong> Recibir tus datos en formato estructurado</li>
                    </ul>
                    <p>Para ejercer estos derechos, contáctanos a través de:</p>
                    <ul>
                        <li>WhatsApp: <a href="https://wa.me/56946894771">+56 9 4689 4771</a></li>
                        <li><a href="contacto.php">Formulario de contacto</a></li>
                    </ul>

                    <h3 class="mt-4 mb-3"><i class="bi bi-cookie"></i> 8. Cookies y Tecnologías Similares</h3>
                    <p>Utilizamos cookies y tecnologías similares para:</p>
                    <ul>
                        <li>Mantener tu sesión activa mientras navegas</li>
                        <li>Recordar los productos en tu carrito de compras</li>
                        <li>Recordar tus preferencias de navegación</li>
                        <li>Realizar análisis estadísticos de visitas</li>
                    </ul>
                    <p>Puedes desactivar las cookies desde la configuración de tu navegador, aunque esto puede afectar la funcionalidad del sitio.</p>

                    <h3 class="mt-4 mb-3"><i class="bi bi-shield-lock"></i> 9. Seguridad de los Datos</h3>
                    <p>Implementamos medidas de seguridad técnicas y organizativas para proteger tus datos personales:</p>
                    <ul>
                        <li>Encriptación de contraseñas (hash bcrypt)</li>
                        <li>Conexión segura HTTPS (cuando está disponible)</li>
                        <li>Acceso restringido a datos personales</li>
                        <li>Copias de seguridad periódicas</li>
                        <li>Monitoreo de accesos no autorizados</li>
                    </ul>

                    <h3 class="mt-4 mb-3"><i class="bi bi-google"></i> 10. Inicio de Sesión con Google</h3>
                    <p>Si decides iniciar sesión con tu cuenta de Google, recibiremos de Google únicamente:</p>
                    <ul>
                        <li>Tu nombre</li>
                        <li>Tu dirección de email</li>
                        <li>Tu foto de perfil (si está disponible)</li>
                    </ul>
                    <p>No tenemos acceso a tu contraseña de Google ni a ninguna otra información de tu cuenta.</p>

                    <h3 class="mt-4 mb-3"><i class="bi bi-pencil-square"></i> 11. Modificaciones a esta Política</h3>
                    <p>Nos reservamos el derecho de actualizar esta Política de Privacidad en cualquier momento. La fecha de la última actualización se mostrará al inicio de este documento. Te notificaremos de cambios significativos mediante un aviso destacado en el sitio web.</p>

                    <h3 class="mt-4 mb-3"><i class="bi bi-envelope"></i> 12. Contacto</h3>
                    <p>Si tienes preguntas sobre esta Política de Privacidad o sobre el tratamiento de tus datos personales, puedes contactarnos:</p>
                    <div class="alert alert-primary">
                        <p class="mb-2"><i class="bi bi-whatsapp"></i> <strong>WhatsApp:</strong> <a href="https://wa.me/56946894771?text=Hola,%20tengo%20una%20consulta%20sobre%20privacidad" target="_blank">+56 9 4689 4771</a></p>
                        <p class="mb-2"><i class="bi bi-envelope"></i> <strong>Formulario:</strong> <a href="contacto.php">Enviar mensaje</a></p>
                        <p class="mb-0"><i class="bi bi-geo-alt"></i> <strong>Ubicación:</strong> Quilpué, Región de Valparaíso, Chile</p>
                    </div>

                    <hr class="my-4">

                    <div class="alert alert-success text-center">
                        <i class="bi bi-check-circle fs-3"></i>
                        <p class="mb-0 mt-2">
                            Al utilizar nuestro sitio web, aceptas esta Política de Privacidad.<br>
                            <small class="text-muted">Última actualización: <?= date('d/m/Y') ?></small>
                        </p>
                    </div>

                    <div class="text-center mt-4">
                        <a href="index.php" class="btn btn-primary btn-lg">
                            <i class="bi bi-house"></i> Volver al Inicio
                        </a>
                        <a href="terminos.php" class="btn btn-outline-secondary btn-lg">
                            <i class="bi bi-file-text"></i> Ver Términos y Condiciones
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
