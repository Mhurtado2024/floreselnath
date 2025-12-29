-- Tabla para registrar visitas al sitio web
CREATE TABLE IF NOT EXISTS `visitas` (
  `id` int NOT NULL AUTO_INCREMENT,
  `fecha` date NOT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text,
  `pagina` varchar(255) DEFAULT NULL,
  `fecha_hora` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_fecha` (`fecha`),
  KEY `idx_ip_fecha` (`ip_address`, `fecha`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Vista para estadísticas de visitas diarias
CREATE OR REPLACE VIEW `vista_visitas_diarias` AS
SELECT
    fecha,
    COUNT(DISTINCT ip_address) as visitas_unicas,
    COUNT(*) as total_visitas
FROM visitas
GROUP BY fecha
ORDER BY fecha DESC;

-- Procedimiento almacenado para obtener visitas del día
DELIMITER //
CREATE PROCEDURE `sp_obtener_visitas_dia`(IN p_fecha DATE)
BEGIN
    SELECT
        COUNT(DISTINCT ip_address) as visitas_unicas,
        COUNT(*) as total_visitas
    FROM visitas
    WHERE fecha = p_fecha;
END//
DELIMITER ;

-- Procedimiento almacenado para obtener visitas de un período
DELIMITER //
CREATE PROCEDURE `sp_obtener_visitas_periodo`(
    IN p_fecha_desde DATE,
    IN p_fecha_hasta DATE
)
BEGIN
    SELECT
        fecha,
        COUNT(DISTINCT ip_address) as visitas_unicas,
        COUNT(*) as total_visitas
    FROM visitas
    WHERE fecha BETWEEN p_fecha_desde AND p_fecha_hasta
    GROUP BY fecha
    ORDER BY fecha;
END//
DELIMITER ;
