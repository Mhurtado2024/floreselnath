<?php
/**
 * Clase para ejecutar procedimientos almacenados
 * Centraliza todas las llamadas a la base de datos
 */

require_once 'database.php';

class StoredProcedures {
    private $pdo;

    public function __construct() {
        $this->pdo = getDBConnection();
    }

    // =====================================================
    // PRODUCTOS
    // =====================================================

    public function obtenerProductos() {
        $stmt = $this->pdo->prepare("CALL sp_obtener_productos()");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerProductoPorId($id) {
        $stmt = $this->pdo->prepare("CALL sp_obtener_producto_por_id(?)");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // =====================================================
    // REGIONES Y COMUNAS
    // =====================================================

    public function obtenerRegiones() {
        $stmt = $this->pdo->prepare("CALL sp_obtener_regiones()");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerComunasPorRegion($regionId) {
        $stmt = $this->pdo->prepare("CALL sp_obtener_comunas_por_region(?)");
        $stmt->execute([$regionId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // =====================================================
    // PEDIDOS
    // =====================================================

    public function crearPedido($datos) {
        // Preparar la llamada con OUT parameter
        $stmt = $this->pdo->prepare("
            CALL sp_crear_pedido(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, @pedido_id)
        ");

        $stmt->execute([
            $datos['numero_pedido'],
            $datos['nombre_cliente'],
            $datos['email_cliente'],
            $datos['telefono_cliente'],
            $datos['tipo_entrega'],
            $datos['region_id'],
            $datos['comuna_id'],
            $datos['direccion_entrega'],
            $datos['ciudad'],
            $datos['codigo_postal'],
            $datos['costo_envio'],
            $datos['subtotal'],
            $datos['total'],
            $datos['notas'],
            $datos['metodo_pago']
        ]);

        // Obtener el ID del pedido creado
        $result = $this->pdo->query("SELECT @pedido_id as pedido_id")->fetch(PDO::FETCH_ASSOC);
        return $result['pedido_id'];
    }

    public function agregarItemPedido($pedidoId, $item) {
        $stmt = $this->pdo->prepare("CALL sp_agregar_item_pedido(?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $pedidoId,
            $item['producto_id'],
            $item['nombre_producto'],
            $item['cantidad'],
            $item['precio_unitario'],
            $item['subtotal']
        ]);
    }

    public function obtenerPedidoPorNumero($numeroPedido) {
        $stmt = $this->pdo->prepare("CALL sp_obtener_pedido_por_numero(?)");
        $stmt->execute([$numeroPedido]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function obtenerItemsPedido($pedidoId) {
        $stmt = $this->pdo->prepare("CALL sp_obtener_items_pedido(?)");
        $stmt->execute([$pedidoId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function actualizarEstadoPedido($pedidoId, $nuevoEstado) {
        $stmt = $this->pdo->prepare("CALL sp_actualizar_estado_pedido(?, ?)");
        $stmt->execute([$pedidoId, $nuevoEstado]);
    }

    public function actualizarEstadoPago($pedidoId, $estadoPago, $mercadopagoId = null) {
        $stmt = $this->pdo->prepare("CALL sp_actualizar_estado_pago(?, ?, ?)");
        $stmt->execute([$pedidoId, $estadoPago, $mercadopagoId]);
    }

    // =====================================================
    // ADMIN - PEDIDOS
    // =====================================================

    public function adminObtenerPedidos($estado = '', $busqueda = '') {
        $stmt = $this->pdo->prepare("CALL sp_admin_obtener_pedidos(?, ?)");
        $stmt->execute([$estado, $busqueda]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function adminObtenerDetallePedido($pedidoId) {
        $stmt = $this->pdo->prepare("CALL sp_admin_obtener_detalle_pedido(?)");
        $stmt->execute([$pedidoId]);

        $pedido = $stmt->fetch(PDO::FETCH_ASSOC);
        $stmt->nextRowset(); // Mover al siguiente resultado
        $items = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return [
            'pedido' => $pedido,
            'items' => $items
        ];
    }

    // =====================================================
    // ADMIN - DASHBOARD
    // =====================================================

    public function adminDashboardEstadisticas() {
        $stmt = $this->pdo->prepare("CALL sp_admin_dashboard_estadisticas()");
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        // Si no hay datos, devolver estructura con valores en 0
        if (!$result) {
            return [
                'pendientes' => 0,
                'confirmados' => 0,
                'ingresos_mes' => 0,
                'total_clientes' => 0
            ];
        }

        return $result;
    }

    public function adminMetodosPago() {
        $stmt = $this->pdo->prepare("CALL sp_admin_metodos_pago()");
        $stmt->execute();
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $result !== false ? $result : [];
    }

    public function adminProductosVendidos() {
        $stmt = $this->pdo->prepare("CALL sp_admin_productos_vendidos()");
        $stmt->execute();
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $result !== false ? $result : [];
    }

    public function adminPedidosRecientes() {
        $stmt = $this->pdo->prepare("CALL sp_admin_pedidos_recientes()");
        $stmt->execute();
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $result !== false ? $result : [];
    }

    // =====================================================
    // REPORTES
    // =====================================================

    public function reporteResumenVentas($fechaDesde, $fechaHasta) {
        $stmt = $this->pdo->prepare("CALL sp_reporte_resumen_ventas(?, ?)");
        $stmt->execute([$fechaDesde, $fechaHasta]);
        $resumen = $stmt->fetch(PDO::FETCH_ASSOC);

        // Obtener productos vendidos
        $stmt->nextRowset();
        $stmt = $this->pdo->prepare("CALL sp_reporte_productos_vendidos(?, ?)");
        $stmt->execute([$fechaDesde, $fechaHasta]);
        $productosVendidos = $stmt->fetch(PDO::FETCH_ASSOC);

        $resumen['productos_vendidos'] = $productosVendidos['total'];

        return $resumen;
    }

    public function reporteVentasDiarias($fechaDesde, $fechaHasta) {
        $stmt = $this->pdo->prepare("CALL sp_reporte_ventas_diarias(?, ?)");
        $stmt->execute([$fechaDesde, $fechaHasta]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function reporteMetodosPago($fechaDesde, $fechaHasta) {
        $stmt = $this->pdo->prepare("CALL sp_reporte_metodos_pago(?, ?)");
        $stmt->execute([$fechaDesde, $fechaHasta]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function reporteTopProductos($fechaDesde, $fechaHasta) {
        $stmt = $this->pdo->prepare("CALL sp_reporte_top_productos(?, ?)");
        $stmt->execute([$fechaDesde, $fechaHasta]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function reporteDetalleVentas($fechaDesde, $fechaHasta) {
        $stmt = $this->pdo->prepare("CALL sp_reporte_detalle_ventas(?, ?)");
        $stmt->execute([$fechaDesde, $fechaHasta]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // =====================================================
    // CLIENTES
    // =====================================================

    public function obtenerClientes($busqueda = '') {
        $stmt = $this->pdo->prepare("CALL sp_obtener_clientes(?)");
        $stmt->execute([$busqueda]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function estadisticasClientes() {
        $stmt = $this->pdo->prepare("CALL sp_estadisticas_clientes()");
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // =====================================================
    // CONFIGURACIÓN
    // =====================================================

    public function obtenerConfiguracion() {
        $stmt = $this->pdo->prepare("CALL sp_obtener_configuracion()");
        $stmt->execute();
        $config = [];
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $config[$row['clave']] = $row['valor'];
        }
        return $config;
    }

    public function obtenerConfigValor($clave) {
        $stmt = $this->pdo->prepare("CALL sp_obtener_config_valor(?)");
        $stmt->execute([$clave]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ? $result['valor'] : null;
    }
}
?>
