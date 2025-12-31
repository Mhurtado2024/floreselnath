<?php
/**
 * Funciones para enviar emails relacionados con cupones
 */

require_once __DIR__ . '/email.php';

/**
 * Envía email de bienvenida con cupón de descuento
 */
function enviarEmailBienvenidaCupon($destinatario, $nombre_usuario, $codigo_cupon, $descuento, $fecha_expiracion) {
    $fecha_exp_formateada = date('d/m/Y', strtotime($fecha_expiracion));
    $asunto = "¡Bienvenido a Terapias Elnath! 🎁 Tu cupón de $descuento% te espera";

    $mensaje_html = "
    <!DOCTYPE html>
    <html lang='es'>
    <head>
        <meta charset='UTF-8'>
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
            .container { max-width: 600px; margin: 20px auto; background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
            .header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 40px 30px; text-align: center; }
            .header h1 { color: white; margin: 0; font-size: 28px; }
            .content { padding: 40px 30px; }
            .cupon-box { background: linear-gradient(135deg, #FFD700 0%, #FFA500 100%); padding: 30px; border-radius: 15px; text-align: center; margin: 30px 0; box-shadow: 0 8px 20px rgba(255,215,0,0.3); }
            .cupon-code { font-size: 32px; font-weight: bold; color: #333; letter-spacing: 3px; margin: 15px 0; font-family: 'Courier New', monospace; }
            .discount { font-size: 48px; font-weight: bold; color: #fff; text-shadow: 2px 2px 4px rgba(0,0,0,0.3); }
            .button { display: inline-block; padding: 15px 40px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white !important; text-decoration: none; border-radius: 50px; font-weight: bold; margin: 20px 0; }
            .info-box { background: #f8f9fa; border-left: 4px solid #667eea; padding: 20px; margin: 20px 0; }
            .footer { background: #f8f9fa; padding: 20px 30px; text-align: center; font-size: 12px; color: #6c757d; }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <h1>🌸 ¡Bienvenido/a a Terapias Elnath! 🌸</h1>
            </div>

            <div class='content'>
                <p>Hola <strong>" . htmlspecialchars($nombre_usuario) . "</strong>,</p>

                <p>¡Estamos muy felices de tenerte con nosotros! 🎉</p>

                <p>Como agradecimiento por unirte a nuestra comunidad, queremos regalarte un cupón especial de bienvenida:</p>

                <div class='cupon-box'>
                    <div class='discount'>$descuento% OFF</div>
                    <p style='margin: 15px 0 10px 0; font-size: 18px; color: #333;'><strong>Tu código de descuento:</strong></p>
                    <div class='cupon-code'>$codigo_cupon</div>
                    <p style='margin: 15px 0 0 0; font-size: 14px; color: #555;'>
                        Válido hasta el <strong>$fecha_exp_formateada</strong>
                    </p>
                </div>

                <div class='info-box'>
                    <p style='margin: 0;'><strong>✨ ¿Dónde puedes usar tu cupón?</strong></p>
                    <ul style='margin: 10px 0 0 20px; padding: 0;'>
                        <li>En <strong>todos los productos</strong> de nuestra tienda</li>
                        <li>En <strong>todas las terapias</strong> disponibles</li>
                        <li><strong>Una sola vez</strong> durante los próximos 30 días</li>
                    </ul>
                </div>

                <p>Para usar tu cupón, simplemente:</p>
                <ol style='line-height: 1.8;'>
                    <li>Elige tus productos o agenda tu terapia</li>
                    <li>Ingresa el código <strong>$codigo_cupon</strong> al finalizar tu compra</li>
                    <li>¡Disfruta de tu $descuento% de descuento!</li>
                </ol>

                <center>
                    <a href='http://floreselnath.cl/tienda' class='button'>Ver Productos 🛍️</a>
                    <a href='http://floreselnath.cl/terapias' class='button'>Ver Terapias 🌿</a>
                </center>

                <p style='margin-top: 30px;'><strong>⏰ Recuerda:</strong> Tu cupón expira el <strong>$fecha_exp_formateada</strong>. Te enviaremos recordatorios para que no lo olvides.</p>

                <p>Si tienes alguna duda, estamos aquí para ayudarte.</p>

                <p>¡Gracias por elegirnos para acompañarte en tu camino hacia el bienestar!</p>

                <p>Con cariño,<br>
                <strong>Equipo de Terapias Elnath</strong> 💜</p>
            </div>

            <div class='footer'>
                <p><strong>Terapias Complementarias Elnath</strong></p>
                <p>Flores de Bach | Reiki | Geometría Sagrada</p>
                <p>Quilpué, Región de Valparaíso, Chile</p>
                <p><a href='https://floreselnath.cl'>www.floreselnath.cl</a> | ventas@floreselnath.cl | +56 9 4689 4771</p>
            </div>
        </div>
    </body>
    </html>
    ";

    return enviarCorreo($destinatario, $asunto, $mensaje_html, true);
}

/**
 * Envía recordatorio de cupón próximo a expirar
 */
function enviarRecordatorioCupon($destinatario, $nombre_usuario, $codigo_cupon, $descuento, $fecha_expiracion, $dias_restantes) {
    $fecha_exp_formateada = date('d/m/Y', strtotime($fecha_expiracion));
    $asunto = "⏰ Tu cupón de $descuento% expira en $dias_restantes días - Terapias Elnath";

    $urgencia_color = $dias_restantes <= 2 ? '#dc3545' : ($dias_restantes <= 7 ? '#ffc107' : '#667eea');
    $urgencia_texto = $dias_restantes <= 2 ? '¡ÚLTIMA OPORTUNIDAD!' : ($dias_restantes <= 7 ? '¡Apúrate!' : 'Recordatorio');

    $mensaje_html = "
    <!DOCTYPE html>
    <html lang='es'>
    <head>
        <meta charset='UTF-8'>
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
            .container { max-width: 600px; margin: 20px auto; background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
            .header { background: $urgencia_color; padding: 40px 30px; text-align: center; }
            .header h1 { color: white; margin: 0; font-size: 28px; }
            .content { padding: 40px 30px; }
            .cupon-box { background: linear-gradient(135deg, #FFD700 0%, #FFA500 100%); padding: 30px; border-radius: 15px; text-align: center; margin: 30px 0; box-shadow: 0 8px 20px rgba(255,215,0,0.3); }
            .cupon-code { font-size: 32px; font-weight: bold; color: #333; letter-spacing: 3px; margin: 15px 0; font-family: 'Courier New', monospace; }
            .countdown { font-size: 48px; font-weight: bold; color: $urgencia_color; margin: 20px 0; }
            .button { display: inline-block; padding: 15px 40px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white !important; text-decoration: none; border-radius: 50px; font-weight: bold; margin: 20px 0; }
            .warning-box { background: #fff3cd; border-left: 4px solid #ffc107; padding: 20px; margin: 20px 0; }
            .footer { background: #f8f9fa; padding: 20px 30px; text-align: center; font-size: 12px; color: #6c757d; }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <h1>⏰ $urgencia_texto</h1>
            </div>

            <div class='content'>
                <p>Hola <strong>" . htmlspecialchars($nombre_usuario) . "</strong>,</p>

                <p>Te escribimos para recordarte que tienes un cupón de descuento que está por expirar:</p>

                <div class='countdown'>⏱️ $dias_restantes días restantes</div>

                <div class='cupon-box'>
                    <p style='margin: 0 0 10px 0; font-size: 20px; color: #333;'><strong>Tu código de descuento:</strong></p>
                    <div class='cupon-code'>$codigo_cupon</div>
                    <p style='margin: 15px 0 0 0; font-size: 18px; color: #555;'>
                        <strong>$descuento% de descuento</strong>
                    </p>
                    <p style='margin: 10px 0 0 0; font-size: 14px; color: #d32f2f;'>
                        ⚠️ Expira el <strong>$fecha_exp_formateada</strong>
                    </p>
                </div>

                <div class='warning-box'>
                    <p style='margin: 0;'><strong>¡No dejes pasar esta oportunidad!</strong></p>
                    <p style='margin: 10px 0 0 0;'>Tu cupón de $descuento% de descuento es válido en:</p>
                    <ul style='margin: 10px 0 0 20px;'>
                        <li>Todos los productos de nuestra tienda</li>
                        <li>Todas las terapias disponibles</li>
                    </ul>
                </div>

                <center>
                    <a href='http://floreselnath.cl/tienda' class='button'>Usar mi cupón ahora 🛍️</a>
                </center>

                <p style='margin-top: 30px;'>¿Necesitas ayuda para decidir? Contáctanos y te asesoramos con gusto.</p>

                <p>Saludos,<br>
                <strong>Equipo de Terapias Elnath</strong></p>
            </div>

            <div class='footer'>
                <p><strong>Terapias Complementarias Elnath</strong></p>
                <p>www.floreselnath.cl | ventas@floreselnath.cl | +56 9 4689 4771</p>
            </div>
        </div>
    </body>
    </html>
    ";

    return enviarCorreo($destinatario, $asunto, $mensaje_html, true);
}
?>
