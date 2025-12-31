<?php
require_once 'config/session.php';

$page_title = 'Términos y Condiciones - Terapias Elnath';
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
                <div class="card-header bg-gradient text-white text-center py-4" style="background: linear-gradient(135deg, #4a5d23 0%, #6b8e23 100%);">
                    <h1 class="mb-0"><i class="bi bi-file-text"></i> Términos y Condiciones</h1>
                    <p class="mb-0 mt-2">Última actualización: <?= date('d/m/Y') ?></p>
                </div>
                <div class="card-body p-5">

                    <div class="alert alert-warning">
                        <i class="bi bi-exclamation-triangle"></i>
                        Por favor, lee atentamente estos Términos y Condiciones antes de utilizar nuestro sitio web y adquirir nuestros productos o servicios.
                    </div>

                    <h3 class="mt-4 mb-3"><i class="bi bi-info-circle"></i> 1. Información General</h3>
                    <p><strong>Terapias Complementarias Elnath</strong> es un sitio web dedicado a la venta de productos relacionados con terapias complementarias, así como a la prestación de servicios de terapias holísticas y talleres formativos.</p>
                    <p><strong>Domicilio:</strong> Quilpué, Región de Valparaíso, Chile<br>
                    <strong>Contacto:</strong> <a href="https://wa.me/56946894771">+56 9 4689 4771</a></p>

                    <h3 class="mt-4 mb-3"><i class="bi bi-check2-square"></i> 2. Aceptación de los Términos</h3>
                    <p>Al acceder y utilizar este sitio web, aceptas estar sujeto a estos Términos y Condiciones, a nuestra <a href="politica-privacidad.php">Política de Privacidad</a> y a todas las leyes y regulaciones aplicables en Chile.</p>
                    <p>Si no estás de acuerdo con alguno de estos términos, no deberás utilizar este sitio web.</p>

                    <h3 class="mt-4 mb-3"><i class="bi bi-cart-check"></i> 3. Productos y Servicios</h3>

                    <h5><i class="bi bi-box"></i> 3.1 Productos</h5>
                    <ul>
                        <li>Ofrecemos productos relacionados con terapias complementarias (Flores de Bach, cristales, aceites esenciales, etc.)</li>
                        <li>Las imágenes de los productos son referenciales y pueden variar ligeramente</li>
                        <li>Los precios están expresados en pesos chilenos (CLP) e incluyen IVA cuando corresponda</li>
                        <li>Nos reservamos el derecho de modificar precios sin previo aviso</li>
                        <li>La disponibilidad de productos está sujeta a stock</li>
                    </ul>

                    <h5><i class="bi bi-heart-pulse"></i> 3.2 Terapias</h5>
                    <ul>
                        <li>Ofrecemos servicios de terapias complementarias: Flores de Bach, Reiki, Geometría Sagrada, Biomagnetismo, entre otras</li>
                        <li>Las terapias son de carácter complementario y no sustituyen tratamientos médicos convencionales</li>
                        <li>Es responsabilidad del cliente consultar con su médico antes de cualquier terapia</li>
                        <li>Las sesiones deben ser agendadas con anticipación</li>
                        <li>Política de cancelación: Notificar con al menos 24 horas de anticipación</li>
                    </ul>

                    <h5><i class="bi bi-book"></i> 3.3 Talleres</h5>
                    <ul>
                        <li>Ofrecemos talleres formativos sobre diversas terapias complementarias</li>
                        <li>Los cupos son limitados y se asignan por orden de inscripción</li>
                        <li>El material didáctico puede ser físico o digital según cada taller</li>
                        <li>Nos reservamos el derecho de cancelar o reprogramar talleres con previo aviso</li>
                    </ul>

                    <h3 class="mt-4 mb-3"><i class="bi bi-credit-card"></i> 4. Proceso de Compra y Pago</h3>
                    <ul>
                        <li>Los pedidos se confirman mediante el formulario de checkout del sitio web</li>
                        <li>Recibirás un correo electrónico de confirmación con los detalles de tu pedido</li>
                        <li>Métodos de pago aceptados: Transferencia bancaria, Webpay, Mercado Pago (según disponibilidad)</li>
                        <li>El pedido se procesará una vez confirmado el pago</li>
                        <li>Los datos de pago son procesados de forma segura</li>
                    </ul>

                    <h3 class="mt-4 mb-3"><i class="bi bi-truck"></i> 5. Envíos y Despacho</h3>
                    <ul>
                        <li><strong>Cobertura:</strong> Realizamos envíos a todo Chile</li>
                        <li><strong>Tiempo de entrega:</strong> 3 a 7 días hábiles (puede variar según zona geográfica)</li>
                        <li><strong>Costo de envío:</strong> Calculado según destino y peso del pedido</li>
                        <li><strong>Retiro en tienda:</strong> Disponible en Quilpué (sin costo adicional)</li>
                        <li><strong>Responsabilidad:</strong> No nos hacemos responsables por retrasos de empresas de envío</li>
                        <li><strong>Dirección incorrecta:</strong> El cliente asume los costos adicionales de re-envío</li>
                    </ul>

                    <h3 class="mt-4 mb-3"><i class="bi bi-arrow-counterclockwise"></i> 6. Cambios y Devoluciones</h3>
                    <p>De acuerdo con la Ley del Consumidor de Chile (Ley N° 19.496):</p>

                    <h5>6.1 Productos con Defecto o Error</h5>
                    <ul>
                        <li>Tienes <strong>3 meses de garantía legal</strong> para productos con defectos de fabricación</li>
                        <li>Si recibes un producto equivocado o dañado, contáctanos dentro de las primeras 48 horas</li>
                        <li>Realizaremos el cambio o devolución sin costo adicional</li>
                    </ul>

                    <h5>6.2 Derecho a Retracto (Compras Online)</h5>
                    <ul>
                        <li>Tienes <strong>10 días corridos</strong> desde la recepción del producto para ejercer tu derecho a retracto</li>
                        <li>El producto debe estar en perfectas condiciones, sin uso y con embalaje original</li>
                        <li>Los costos de devolución son responsabilidad del cliente</li>
                        <li>Productos excluidos: artículos personalizados, productos de higiene personal una vez abiertos</li>
                    </ul>

                    <h5>6.3 Servicios y Talleres</h5>
                    <ul>
                        <li>Las sesiones de terapias pueden cancelarse con 24 horas de anticipación</li>
                        <li>Los talleres pueden cancelarse hasta 48 horas antes del inicio para obtener reembolso</li>
                        <li>Cancelaciones fuera de plazo: Se otorgará un vale por el valor pagado</li>
                    </ul>

                    <h3 class="mt-4 mb-3"><i class="bi bi-exclamation-octagon"></i> 7. Limitación de Responsabilidad</h3>
                    <ul>
                        <li>Las terapias complementarias NO sustituyen diagnósticos ni tratamientos médicos</li>
                        <li>No nos hacemos responsables por resultados individuales de las terapias</li>
                        <li>El cliente debe informar de condiciones médicas previas antes de recibir terapias</li>
                        <li>No nos hacemos responsables por alergias o reacciones a productos naturales</li>
                        <li>La información del sitio web es de carácter informativo y educativo</li>
                    </ul>

                    <h3 class="mt-4 mb-3"><i class="bi bi-shield-check"></i> 8. Propiedad Intelectual</h3>
                    <ul>
                        <li>Todo el contenido del sitio web (textos, imágenes, logos, diseños) es propiedad de Terapias Elnath</li>
                        <li>Queda prohibida la reproducción total o parcial sin autorización previa</li>
                        <li>Las marcas mencionadas son propiedad de sus respectivos dueños</li>
                    </ul>

                    <h3 class="mt-4 mb-3"><i class="bi bi-person-lock"></i> 9. Privacidad y Protección de Datos</h3>
                    <p>El tratamiento de tus datos personales se rige por nuestra <a href="politica-privacidad.php">Política de Privacidad</a>, que forma parte integral de estos Términos y Condiciones.</p>
                    <p>Al utilizar este sitio web, aceptas el tratamiento de tus datos según lo establecido en dicha política.</p>

                    <h3 class="mt-4 mb-3"><i class="bi bi-person-check"></i> 10. Cuentas de Usuario</h3>
                    <ul>
                        <li>Puedes crear una cuenta para facilitar tus compras futuras</li>
                        <li>Eres responsable de mantener la confidencialidad de tu contraseña</li>
                        <li>Debes notificarnos inmediatamente si detectas uso no autorizado de tu cuenta</li>
                        <li>No compartiremos tu contraseña con terceros</li>
                        <li>Puedes solicitar la eliminación de tu cuenta en cualquier momento</li>
                    </ul>

                    <h3 class="mt-4 mb-3"><i class="bi bi-link-45deg"></i> 11. Enlaces a Sitios Externos</h3>
                    <p>Nuestro sitio web puede contener enlaces a sitios de terceros (redes sociales, servicios de pago, etc.).</p>
                    <p>No nos hacemos responsables del contenido, políticas de privacidad o prácticas de estos sitios externos.</p>

                    <h3 class="mt-4 mb-3"><i class="bi bi-pencil"></i> 12. Modificaciones</h3>
                    <p>Nos reservamos el derecho de modificar estos Términos y Condiciones en cualquier momento.</p>
                    <p>Las modificaciones entrarán en vigor desde su publicación en el sitio web.</p>
                    <p>Es tu responsabilidad revisar periódicamente estos términos.</p>

                    <h3 class="mt-4 mb-3"><i class="bi bi-globe"></i> 13. Legislación Aplicable</h3>
                    <p>Estos Términos y Condiciones se rigen por las leyes de la República de Chile, específicamente:</p>
                    <ul>
                        <li>Ley N° 19.496 sobre Protección de los Derechos de los Consumidores</li>
                        <li>Ley N° 19.628 sobre Protección de Datos Personales</li>
                        <li>Código Civil y Comercial de Chile</li>
                    </ul>

                    <h3 class="mt-4 mb-3"><i class="bi bi-envelope-at"></i> 14. Contacto y Reclamos</h3>
                    <p>Para consultas, reclamos o sugerencias, puedes contactarnos:</p>
                    <div class="alert alert-info">
                        <p class="mb-2"><i class="bi bi-whatsapp"></i> <strong>WhatsApp:</strong> <a href="https://wa.me/56946894771?text=Hola,%20tengo%20una%20consulta" target="_blank">+56 9 4689 4771</a></p>
                        <p class="mb-2"><i class="bi bi-envelope"></i> <strong>Formulario:</strong> <a href="contacto.php">Enviar mensaje</a></p>
                        <p class="mb-2"><i class="bi bi-geo-alt"></i> <strong>Ubicación:</strong> Quilpué, Región de Valparaíso, Chile</p>
                        <p class="mb-0"><i class="bi bi-clock"></i> <strong>Horario de atención:</strong> Lunes a Viernes, 9:00 - 18:00 hrs</p>
                    </div>
                    <p>También puedes presentar reclamos ante el SERNAC (Servicio Nacional del Consumidor): <a href="https://www.sernac.cl" target="_blank">www.sernac.cl</a></p>

                    <hr class="my-4">

                    <div class="alert alert-success text-center">
                        <i class="bi bi-check-circle fs-3"></i>
                        <p class="mb-0 mt-2">
                            Al utilizar nuestro sitio web y realizar compras, aceptas estos Términos y Condiciones.<br>
                            <small class="text-muted">Última actualización: <?= date('d/m/Y') ?></small>
                        </p>
                    </div>

                    <div class="text-center mt-4">
                        <a href="index.php" class="btn btn-success btn-lg">
                            <i class="bi bi-house"></i> Volver al Inicio
                        </a>
                        <a href="politica-privacidad.php" class="btn btn-outline-primary btn-lg">
                            <i class="bi bi-shield-check"></i> Ver Política de Privacidad
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
