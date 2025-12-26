<?php
require_once '../config/stored_procedures.php';

try {
    $sp = new StoredProcedures();

    // Consultar clientes usando procedimiento almacenado
    $clientes = $sp->obtenerClientes('');

    // Configurar headers para descarga CSV
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=clientes_' . date('Y-m-d') . '.csv');

    // Crear archivo CSV
    $output = fopen('php://output', 'w');

    // BOM para UTF-8
    fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

    // Encabezados
    fputcsv($output, [
        'Nombre',
        'Email',
        'Teléfono',
        'Total Pedidos',
        'Total Gastado',
        'Primera Compra',
        'Última Compra'
    ]);

    // Datos
    foreach ($clientes as $cliente) {
        fputcsv($output, [
            $cliente['nombre'],
            $cliente['email'],
            $cliente['telefono'],
            $cliente['total_pedidos'],
            $cliente['total_gastado'],
            $cliente['primera_compra'],
            $cliente['ultima_compra']
        ]);
    }

    fclose($output);

} catch (Exception $e) {
    echo 'Error al exportar clientes: ' . $e->getMessage();
}
