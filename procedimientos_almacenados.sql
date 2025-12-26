-- =====================================================
-- PROCEDIMIENTOS ALMACENADOS, VISTAS Y TRIGGERS
-- Sistema Flores Elnath
-- =====================================================

USE floreselnath;

-- Cambiar el delimitador para poder crear procedimientos
DELIMITER $$

-- =====================================================
-- VISTAS
-- =====================================================

-- Vista para pedidos con información completa (región, comuna, items)
DROP VIEW IF EXISTS vista_pedidos_completos$$
CREATE VIEW vista_pedidos_completos AS
SELECT
    p.*,
    r.nombre as region_nombre,
    c.nombre as comuna_nombre,
    COUNT(DISTINCT dp.id) as total_items,
    SUM(dp.cantidad) as total_productos
FROM pedidos p
LEFT JOIN regiones r ON p.region_id = r.id
LEFT JOIN comunas c ON p.comuna_id = c.id
LEFT JOIN detalle_pedidos dp ON p.id = dp.pedido_id
GROUP BY p.id$$

-- Vista para estadísticas del dashboard
DROP VIEW IF EXISTS vista_estadisticas_dashboard$$
CREATE VIEW vista_estadisticas_dashboard AS
SELECT
    (SELECT COUNT(*) FROM pedidos WHERE estado = 'pendiente') as pendientes,
    (SELECT COUNT(*) FROM pedidos WHERE estado = 'confirmado') as confirmados,
    (SELECT COALESCE(SUM(total), 0) FROM pedidos
     WHERE MONTH(fecha_pedido) = MONTH(CURRENT_DATE())
     AND YEAR(fecha_pedido) = YEAR(CURRENT_DATE())
     AND estado != 'cancelado') as ingresos_mes,
    (SELECT COUNT(DISTINCT email_cliente) FROM pedidos) as total_clientes$$

-- =====================================================
-- PROCEDIMIENTOS ALMACENADOS - PRODUCTOS
-- =====================================================

-- Obtener todos los productos activos
DROP PROCEDURE IF EXISTS sp_obtener_productos$$
CREATE PROCEDURE sp_obtener_productos()
BEGIN
    SELECT * FROM productos WHERE activo = 1 ORDER BY fecha_creacion DESC;
END$$

-- Obtener un producto por ID
DROP PROCEDURE IF EXISTS sp_obtener_producto_por_id$$
CREATE PROCEDURE sp_obtener_producto_por_id(IN p_id INT)
BEGIN
    SELECT * FROM productos WHERE id = p_id;
END$$

-- =====================================================
-- PROCEDIMIENTOS ALMACENADOS - REGIONES Y COMUNAS
-- =====================================================

-- Obtener todas las regiones
DROP PROCEDURE IF EXISTS sp_obtener_regiones$$
CREATE PROCEDURE sp_obtener_regiones()
BEGIN
    SELECT id, nombre, numero_romano, codigo
    FROM regiones
    ORDER BY nombre;
END$$

-- Obtener comunas por región
DROP PROCEDURE IF EXISTS sp_obtener_comunas_por_region$$
CREATE PROCEDURE sp_obtener_comunas_por_region(IN p_region_id INT)
BEGIN
    SELECT id, nombre
    FROM comunas
    WHERE region_id = p_region_id
    ORDER BY nombre;
END$$

-- =====================================================
-- PROCEDIMIENTOS ALMACENADOS - PEDIDOS
-- =====================================================

-- Crear un nuevo pedido
DROP PROCEDURE IF EXISTS sp_crear_pedido$$
CREATE PROCEDURE sp_crear_pedido(
    IN p_numero_pedido VARCHAR(20),
    IN p_nombre_cliente VARCHAR(255),
    IN p_email_cliente VARCHAR(255),
    IN p_telefono_cliente VARCHAR(50),
    IN p_tipo_entrega ENUM('retiro', 'domicilio'),
    IN p_region_id INT,
    IN p_comuna_id INT,
    IN p_direccion_entrega TEXT,
    IN p_ciudad VARCHAR(100),
    IN p_codigo_postal VARCHAR(20),
    IN p_costo_envio DECIMAL(10,2),
    IN p_subtotal DECIMAL(10,2),
    IN p_total DECIMAL(10,2),
    IN p_notas TEXT,
    IN p_metodo_pago VARCHAR(50),
    OUT p_pedido_id INT
)
BEGIN
    INSERT INTO pedidos (
        numero_pedido, nombre_cliente, email_cliente, telefono_cliente,
        tipo_entrega, region_id, comuna_id, direccion_entrega, ciudad, codigo_postal,
        costo_envio, subtotal, total, estado, estado_pago, notas, metodo_pago
    ) VALUES (
        p_numero_pedido, p_nombre_cliente, p_email_cliente, p_telefono_cliente,
        p_tipo_entrega, p_region_id, p_comuna_id, p_direccion_entrega, p_ciudad, p_codigo_postal,
        p_costo_envio, p_subtotal, p_total, 'pendiente', 'pendiente', p_notas, p_metodo_pago
    );

    SET p_pedido_id = LAST_INSERT_ID();
END$$

-- Agregar item al pedido
DROP PROCEDURE IF EXISTS sp_agregar_item_pedido$$
CREATE PROCEDURE sp_agregar_item_pedido(
    IN p_pedido_id INT,
    IN p_producto_id INT,
    IN p_nombre_producto VARCHAR(255),
    IN p_cantidad INT,
    IN p_precio_unitario DECIMAL(10,2),
    IN p_subtotal DECIMAL(10,2)
)
BEGIN
    INSERT INTO detalle_pedidos (
        pedido_id, producto_id, nombre_producto, cantidad, precio_unitario, subtotal
    ) VALUES (
        p_pedido_id, p_producto_id, p_nombre_producto, p_cantidad, p_precio_unitario, p_subtotal
    );
END$$

-- Obtener pedido por número
DROP PROCEDURE IF EXISTS sp_obtener_pedido_por_numero$$
CREATE PROCEDURE sp_obtener_pedido_por_numero(IN p_numero_pedido VARCHAR(20))
BEGIN
    SELECT * FROM vista_pedidos_completos WHERE numero_pedido = p_numero_pedido;
END$$

-- Obtener items de un pedido
DROP PROCEDURE IF EXISTS sp_obtener_items_pedido$$
CREATE PROCEDURE sp_obtener_items_pedido(IN p_pedido_id INT)
BEGIN
    SELECT * FROM detalle_pedidos WHERE pedido_id = p_pedido_id;
END$$

-- Actualizar estado del pedido
DROP PROCEDURE IF EXISTS sp_actualizar_estado_pedido$$
CREATE PROCEDURE sp_actualizar_estado_pedido(
    IN p_pedido_id INT,
    IN p_nuevo_estado VARCHAR(50)
)
BEGIN
    UPDATE pedidos
    SET estado = p_nuevo_estado,
        fecha_actualizacion = CURRENT_TIMESTAMP
    WHERE id = p_pedido_id;
END$$

-- Actualizar estado de pago
DROP PROCEDURE IF EXISTS sp_actualizar_estado_pago$$
CREATE PROCEDURE sp_actualizar_estado_pago(
    IN p_pedido_id INT,
    IN p_estado_pago VARCHAR(50),
    IN p_mercadopago_id VARCHAR(100)
)
BEGIN
    UPDATE pedidos
    SET estado_pago = p_estado_pago,
        mercadopago_id = p_mercadopago_id,
        fecha_actualizacion = CURRENT_TIMESTAMP
    WHERE id = p_pedido_id;
END$$

-- =====================================================
-- PROCEDIMIENTOS ALMACENADOS - ADMIN
-- =====================================================

-- Obtener todos los pedidos (con filtros opcionales)
DROP PROCEDURE IF EXISTS sp_admin_obtener_pedidos$$
CREATE PROCEDURE sp_admin_obtener_pedidos(
    IN p_estado VARCHAR(50),
    IN p_busqueda VARCHAR(255)
)
BEGIN
    SELECT
        p.id,
        p.numero_pedido,
        p.nombre_cliente,
        p.email_cliente,
        p.telefono_cliente,
        p.tipo_entrega,
        p.total,
        p.estado,
        p.metodo_pago,
        p.fecha_pedido,
        r.nombre as region_nombre,
        c.nombre as comuna_nombre
    FROM pedidos p
    LEFT JOIN regiones r ON p.region_id = r.id
    LEFT JOIN comunas c ON p.comuna_id = c.id
    WHERE
        (p_estado = '' OR p.estado = p_estado)
        AND (
            p_busqueda = ''
            OR p.numero_pedido LIKE CONCAT('%', p_busqueda, '%')
            OR p.nombre_cliente LIKE CONCAT('%', p_busqueda, '%')
            OR p.email_cliente LIKE CONCAT('%', p_busqueda, '%')
        )
    ORDER BY p.fecha_pedido DESC;
END$$

-- Obtener detalle completo de un pedido (para admin)
DROP PROCEDURE IF EXISTS sp_admin_obtener_detalle_pedido$$
CREATE PROCEDURE sp_admin_obtener_detalle_pedido(IN p_pedido_id INT)
BEGIN
    -- Información del pedido
    SELECT * FROM vista_pedidos_completos WHERE id = p_pedido_id;

    -- Items del pedido
    SELECT * FROM detalle_pedidos WHERE pedido_id = p_pedido_id;
END$$

-- Obtener estadísticas del dashboard
DROP PROCEDURE IF EXISTS sp_admin_dashboard_estadisticas$$
CREATE PROCEDURE sp_admin_dashboard_estadisticas()
BEGIN
    SELECT * FROM vista_estadisticas_dashboard;
END$$

-- Obtener métodos de pago (últimos 30 días)
DROP PROCEDURE IF EXISTS sp_admin_metodos_pago$$
CREATE PROCEDURE sp_admin_metodos_pago()
BEGIN
    SELECT
        metodo_pago,
        COUNT(*) as cantidad,
        SUM(total) as total
    FROM pedidos
    WHERE fecha_pedido >= DATE_SUB(CURRENT_DATE(), INTERVAL 30 DAY)
    AND estado != 'cancelado'
    GROUP BY metodo_pago;
END$$

-- Obtener productos más vendidos
DROP PROCEDURE IF EXISTS sp_admin_productos_vendidos$$
CREATE PROCEDURE sp_admin_productos_vendidos()
BEGIN
    SELECT
        dp.nombre_producto,
        SUM(dp.cantidad) as total_vendido
    FROM detalle_pedidos dp
    INNER JOIN pedidos p ON dp.pedido_id = p.id
    WHERE p.estado != 'cancelado'
    AND p.fecha_pedido >= DATE_SUB(CURRENT_DATE(), INTERVAL 30 DAY)
    GROUP BY dp.nombre_producto
    ORDER BY total_vendido DESC
    LIMIT 5;
END$$

-- Obtener pedidos recientes
DROP PROCEDURE IF EXISTS sp_admin_pedidos_recientes$$
CREATE PROCEDURE sp_admin_pedidos_recientes()
BEGIN
    SELECT
        id, numero_pedido, nombre_cliente, total, estado, fecha_pedido
    FROM pedidos
    ORDER BY fecha_pedido DESC
    LIMIT 10;
END$$

-- =====================================================
-- PROCEDIMIENTOS ALMACENADOS - REPORTES
-- =====================================================

-- Resumen de ventas por período
DROP PROCEDURE IF EXISTS sp_reporte_resumen_ventas$$
CREATE PROCEDURE sp_reporte_resumen_ventas(
    IN p_fecha_desde DATE,
    IN p_fecha_hasta DATE
)
BEGIN
    SELECT
        COALESCE(SUM(total), 0) as total_ventas,
        COUNT(*) as num_pedidos,
        COALESCE(AVG(total), 0) as ticket_promedio
    FROM pedidos
    WHERE DATE(fecha_pedido) BETWEEN p_fecha_desde AND p_fecha_hasta
    AND estado != 'cancelado';
END$$

-- Total de productos vendidos por período
DROP PROCEDURE IF EXISTS sp_reporte_productos_vendidos$$
CREATE PROCEDURE sp_reporte_productos_vendidos(
    IN p_fecha_desde DATE,
    IN p_fecha_hasta DATE
)
BEGIN
    SELECT COALESCE(SUM(dp.cantidad), 0) as total
    FROM detalle_pedidos dp
    INNER JOIN pedidos p ON dp.pedido_id = p.id
    WHERE DATE(p.fecha_pedido) BETWEEN p_fecha_desde AND p_fecha_hasta
    AND p.estado != 'cancelado';
END$$

-- Ventas por día
DROP PROCEDURE IF EXISTS sp_reporte_ventas_diarias$$
CREATE PROCEDURE sp_reporte_ventas_diarias(
    IN p_fecha_desde DATE,
    IN p_fecha_hasta DATE
)
BEGIN
    SELECT
        DATE(fecha_pedido) as fecha,
        SUM(total) as total,
        COUNT(*) as cantidad
    FROM pedidos
    WHERE DATE(fecha_pedido) BETWEEN p_fecha_desde AND p_fecha_hasta
    AND estado != 'cancelado'
    GROUP BY DATE(fecha_pedido)
    ORDER BY fecha;
END$$

-- Métodos de pago por período
DROP PROCEDURE IF EXISTS sp_reporte_metodos_pago$$
CREATE PROCEDURE sp_reporte_metodos_pago(
    IN p_fecha_desde DATE,
    IN p_fecha_hasta DATE
)
BEGIN
    SELECT
        metodo_pago,
        COUNT(*) as cantidad,
        SUM(total) as total
    FROM pedidos
    WHERE DATE(fecha_pedido) BETWEEN p_fecha_desde AND p_fecha_hasta
    AND estado != 'cancelado'
    GROUP BY metodo_pago;
END$$

-- Top productos por período
DROP PROCEDURE IF EXISTS sp_reporte_top_productos$$
CREATE PROCEDURE sp_reporte_top_productos(
    IN p_fecha_desde DATE,
    IN p_fecha_hasta DATE
)
BEGIN
    SELECT
        dp.nombre_producto,
        SUM(dp.cantidad) as total_vendido,
        SUM(dp.subtotal) as total_ingresos
    FROM detalle_pedidos dp
    INNER JOIN pedidos p ON dp.pedido_id = p.id
    WHERE DATE(p.fecha_pedido) BETWEEN p_fecha_desde AND p_fecha_hasta
    AND p.estado != 'cancelado'
    GROUP BY dp.nombre_producto
    ORDER BY total_vendido DESC
    LIMIT 10;
END$$

-- Detalle de ventas
DROP PROCEDURE IF EXISTS sp_reporte_detalle_ventas$$
CREATE PROCEDURE sp_reporte_detalle_ventas(
    IN p_fecha_desde DATE,
    IN p_fecha_hasta DATE
)
BEGIN
    SELECT
        p.numero_pedido,
        p.nombre_cliente,
        p.fecha_pedido,
        p.total,
        p.estado,
        p.metodo_pago,
        r.nombre as region,
        c.nombre as comuna
    FROM pedidos p
    LEFT JOIN regiones r ON p.region_id = r.id
    LEFT JOIN comunas c ON p.comuna_id = c.id
    WHERE DATE(p.fecha_pedido) BETWEEN p_fecha_desde AND p_fecha_hasta
    AND p.estado != 'cancelado'
    ORDER BY p.fecha_pedido DESC;
END$$

-- =====================================================
-- PROCEDIMIENTOS ALMACENADOS - CLIENTES
-- =====================================================

-- Obtener base de datos de clientes
DROP PROCEDURE IF EXISTS sp_obtener_clientes$$
CREATE PROCEDURE sp_obtener_clientes(IN p_busqueda VARCHAR(255))
BEGIN
    SELECT
        nombre_cliente as nombre,
        email_cliente as email,
        telefono_cliente as telefono,
        COUNT(*) as total_pedidos,
        SUM(total) as total_gastado,
        MAX(fecha_pedido) as ultima_compra
    FROM pedidos
    WHERE
        p_busqueda = ''
        OR nombre_cliente LIKE CONCAT('%', p_busqueda, '%')
        OR email_cliente LIKE CONCAT('%', p_busqueda, '%')
        OR telefono_cliente LIKE CONCAT('%', p_busqueda, '%')
    GROUP BY email_cliente
    ORDER BY ultima_compra DESC;
END$$

-- Estadísticas de clientes
DROP PROCEDURE IF EXISTS sp_estadisticas_clientes$$
CREATE PROCEDURE sp_estadisticas_clientes()
BEGIN
    SELECT
        COUNT(DISTINCT email_cliente) as total,
        (SELECT COUNT(DISTINCT email_cliente)
         FROM pedidos
         WHERE MONTH(fecha_pedido) = MONTH(CURRENT_DATE())
         AND YEAR(fecha_pedido) = YEAR(CURRENT_DATE())) as nuevos_mes,
        (SELECT COUNT(DISTINCT email_cliente)
         FROM pedidos
         GROUP BY email_cliente
         HAVING COUNT(*) >= 2) as frecuentes
    FROM pedidos;
END$$

-- =====================================================
-- PROCEDIMIENTOS ALMACENADOS - CONFIGURACIÓN
-- =====================================================

-- Obtener configuración
DROP PROCEDURE IF EXISTS sp_obtener_configuracion$$
CREATE PROCEDURE sp_obtener_configuracion()
BEGIN
    SELECT clave, valor FROM configuracion;
END$$

-- Obtener valor de configuración específico
DROP PROCEDURE IF EXISTS sp_obtener_config_valor$$
CREATE PROCEDURE sp_obtener_config_valor(IN p_clave VARCHAR(100))
BEGIN
    SELECT valor FROM configuracion WHERE clave = p_clave;
END$$

-- =====================================================
-- TRIGGERS
-- =====================================================

-- Trigger: Actualizar stock al crear un pedido
DROP TRIGGER IF EXISTS tr_actualizar_stock_pedido$$
CREATE TRIGGER tr_actualizar_stock_pedido
AFTER INSERT ON detalle_pedidos
FOR EACH ROW
BEGIN
    UPDATE productos
    SET stock = stock - NEW.cantidad
    WHERE id = NEW.producto_id
    AND stock >= NEW.cantidad;
END$$

-- Trigger: Registrar fecha de actualización en pedidos
DROP TRIGGER IF EXISTS tr_pedido_fecha_actualizacion$$
CREATE TRIGGER tr_pedido_fecha_actualizacion
BEFORE UPDATE ON pedidos
FOR EACH ROW
BEGIN
    SET NEW.fecha_actualizacion = CURRENT_TIMESTAMP;
END$$

-- Restaurar el delimitador
DELIMITER ;

-- =====================================================
-- ÍNDICES PARA OPTIMIZACIÓN
-- =====================================================

-- Índices en pedidos
CREATE INDEX idx_pedidos_estado ON pedidos(estado);
CREATE INDEX idx_pedidos_fecha ON pedidos(fecha_pedido);
CREATE INDEX idx_pedidos_numero ON pedidos(numero_pedido);
CREATE INDEX idx_pedidos_email ON pedidos(email_cliente);

-- Índices en detalle_pedidos
CREATE INDEX idx_detalle_pedido ON detalle_pedidos(pedido_id);
CREATE INDEX idx_detalle_producto ON detalle_pedidos(producto_id);

-- Índices en comunas
CREATE INDEX idx_comunas_region ON comunas(region_id);

-- =====================================================
-- GRANTS (Permisos para usuario de la aplicación)
-- =====================================================

-- Crear usuario específico para la aplicación (opcional, más seguro)
-- CREATE USER IF NOT EXISTS 'flores_app'@'localhost' IDENTIFIED BY 'password_seguro';
-- GRANT EXECUTE ON floreselnath.* TO 'flores_app'@'localhost';
-- GRANT SELECT ON floreselnath.vista_pedidos_completos TO 'flores_app'@'localhost';
-- GRANT SELECT ON floreselnath.vista_estadisticas_dashboard TO 'flores_app'@'localhost';
-- FLUSH PRIVILEGES;

-- =====================================================
-- FIN DEL SCRIPT
-- =====================================================

SELECT 'Procedimientos almacenados, vistas y triggers creados exitosamente' AS resultado;
