<?php
require_once '../config/database.php';

try {
    $pdo = getDBConnection();

    $fechaDesde = $_GET['fecha_desde'] ?? date('Y-m-d', strtotime('-30 days'));
    $fechaHasta = $_GET['fecha_hasta'] ?? date('Y-m-d');

    // Consultar pedidos
    $stmt = $pdo->prepare("
        SELECT
            numero_pedido,
            fecha_pedido,
            nombre_cliente,
            email_cliente,
            telefono_cliente,
            metodo_pago,
            tipo_entrega,
            subtotal,
            costo_envio,
            total,
            estado
        FROM pedidos
        WHERE DATE(fecha_pedido) BETWEEN ? AND ?
        ORDER BY fecha_pedido DESC
    ");
    $stmt->execute([$fechaDesde, $fechaHasta]);
    $pedidos = $stmt->fetchAll(PDO::FETCH_ASSOC);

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
