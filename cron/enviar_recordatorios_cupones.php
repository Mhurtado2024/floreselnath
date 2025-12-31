<?php
/**
 * Script CRON para enviar recordatorios de cupones
 * Debe ejecutarse diariamente
 *
 * Configurar en crontab:
 * 0 9 * * * /usr/bin/php /ruta/a/FloresElnath/cron/enviar_recordatorios_cupones.php
 */

require_once dirname(__DIR__) . '/config/cupones.php';
require_once dirname(__DIR__) . '/config/email_cupones.php';

echo "=== INICIO: Envío de recordatorios de cupones ===\n";
echo "Fecha: " . date('Y-m-d H:i:s') . "\n\n";

$total_enviados = 0;
$total_errores = 0;

// Recordatorios a 15 días
echo "--- Procesando recordatorios a 15 días ---\n";
$cupones_15 = obtenerCuponesParaRecordatorio(15);
echo "Cupones encontrados: " . count($cupones_15) . "\n";

foreach ($cupones_15 as $cupon) {
    echo "Enviando a: {$cupon['email']} (Cupón: {$cupon['codigo']})... ";

    $enviado = enviarRecordatorioCupon(
        $cupon['email'],
        $cupon['nombre'],
        $cupon['codigo'],
        $cupon['descuento_porcentaje'],
        $cupon['fecha_expiracion'],
        15
    );

    if ($enviado) {
        marcarRecordatorioEnviado($cupon['id'], 15);
        echo "✓ Enviado\n";
        $total_enviados++;
    } else {
        echo "✗ Error\n";
        $total_errores++;
    }
}

// Recordatorios a 7 días
echo "\n--- Procesando recordatorios a 7 días ---\n";
$cupones_7 = obtenerCuponesParaRecordatorio(7);
echo "Cupones encontrados: " . count($cupones_7) . "\n";

foreach ($cupones_7 as $cupon) {
    echo "Enviando a: {$cupon['email']} (Cupón: {$cupon['codigo']})... ";

    $enviado = enviarRecordatorioCupon(
        $cupon['email'],
        $cupon['nombre'],
        $cupon['codigo'],
        $cupon['descuento_porcentaje'],
        $cupon['fecha_expiracion'],
        7
    );

    if ($enviado) {
        marcarRecordatorioEnviado($cupon['id'], 7);
        echo "✓ Enviado\n";
        $total_enviados++;
    } else {
        echo "✗ Error\n";
        $total_errores++;
    }
}

// Recordatorios a 2 días
echo "\n--- Procesando recordatorios a 2 días ---\n";
$cupones_2 = obtenerCuponesParaRecordatorio(2);
echo "Cupones encontrados: " . count($cupones_2) . "\n";

foreach ($cupones_2 as $cupon) {
    echo "Enviando a: {$cupon['email']} (Cupón: {$cupon['codigo']})... ";

    $enviado = enviarRecordatorioCupon(
        $cupon['email'],
        $cupon['nombre'],
        $cupon['codigo'],
        $cupon['descuento_porcentaje'],
        $cupon['fecha_expiracion'],
        2
    );

    if ($enviado) {
        marcarRecordatorioEnviado($cupon['id'], 2);
        echo "✓ Enviado\n";
        $total_enviados++;
    } else {
        echo "✗ Error\n";
        $total_errores++;
    }
}

// Desactivar cupones expirados
echo "\n--- Desactivando cupones expirados ---\n";
$desactivados = desactivarCuponesExpirados();
echo "Cupones desactivados: $desactivados\n";

// Resumen
echo "\n=== RESUMEN ===\n";
echo "Total recordatorios enviados: $total_enviados\n";
echo "Total errores: $total_errores\n";
echo "Total cupones desactivados: $desactivados\n";
echo "Fecha fin: " . date('Y-m-d H:i:s') . "\n";
echo "=== FIN ===\n";
?>
