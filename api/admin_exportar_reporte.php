<?php
require_once '../config/stored_procedures.php';

try {
    $sp = new StoredProcedures();

    $fechaDesde = $_GET['fecha_desde'] ?? date('Y-m-d', strtotime('-30 days'));
    $fechaHasta = $_GET['fecha_hasta'] ?? date('Y-m-d');

    // Consultar pedidos usando procedimiento almacenado
    $pedidos = $sp->reporteDetalleVentas($fechaDesde, $fechaHasta);

    // Configurar headers para descarga CSV
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=reporte_ventas_' . $fechaDesde . '_a_' . $fechaHasta . '.csv');

    // Crear archivo CSV
    $output = fopen('php://output', 'w');

    // BOM para UTF-8
    fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

    // Encabezados
    fputcsv($output, [
        'Número Pedido',
        'Fecha',
        'Cliente',
        'Email',
        'Teléfono',
        'Método Pago',
        'Tipo Entrega',
        'Subtotal',
        'Envío',
        'Total',
        'Estado'
    ]);

    // Datos
    foreach ($pedidos as $pedido) {
        fputcsv($output, [
            $pedido['numero_pedido'],
            $pedido['fecha_pedido'],
            $pedido['nombre_cliente'],
            $pedido['email_cliente'],
            $pedido['telefono_cliente'],
            $pedido['metodo_pago'] === 'transferencia' ? 'Transferencia Bancaria' : 'Mercado Pago',
            $pedido['tipo_entrega'],
            $pedido['subtotal'],
            $pedido['costo_envio'],
            $pedido['total'],
            $pedido['estado']
        ]);
    }

    fclose($output);

} catch (Exception $e) {
    echo 'Error al exportar reporte: ' . $e->getMessage();
}
