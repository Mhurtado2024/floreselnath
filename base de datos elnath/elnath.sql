-- --------------------------------------------------------
-- Host:                         s470.v2nets.com
-- Versión del servidor:         8.0.44-cll-lve - MySQL Community Server - GPL
-- SO del servidor:              Linux
-- HeidiSQL Versión:             12.10.0.7000
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Volcando estructura de base de datos para skycloud_floreselnath
CREATE DATABASE IF NOT EXISTS `skycloud_floreselnath` /*!40100 DEFAULT CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `skycloud_floreselnath`;

-- Volcando estructura para tabla skycloud_floreselnath.comunas
CREATE TABLE IF NOT EXISTS `comunas` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) NOT NULL,
  `region_id` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_comunas_region` (`region_id`),
  CONSTRAINT `comunas_ibfk_1` FOREIGN KEY (`region_id`) REFERENCES `regiones` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=347 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Volcando datos para la tabla skycloud_floreselnath.comunas: ~346 rows (aproximadamente)
INSERT INTO `comunas` (`id`, `nombre`, `region_id`) VALUES
	(1, 'Arica', 1),
	(2, 'Camarones', 1),
	(3, 'Putre', 1),
	(4, 'General Lagos', 1),
	(5, 'Iquique', 2),
	(6, 'Alto Hospicio', 2),
	(7, 'Pozo Almonte', 2),
	(8, 'Camiña', 2),
	(9, 'Colchane', 2),
	(10, 'Huara', 2),
	(11, 'Pica', 2),
	(12, 'Antofagasta', 3),
	(13, 'Mejillones', 3),
	(14, 'Sierra Gorda', 3),
	(15, 'Taltal', 3),
	(16, 'Calama', 3),
	(17, 'Ollagüe', 3),
	(18, 'San Pedro de Atacama', 3),
	(19, 'Tocopilla', 3),
	(20, 'María Elena', 3),
	(21, 'Copiapó', 4),
	(22, 'Caldera', 4),
	(23, 'Tierra Amarilla', 4),
	(24, 'Chañaral', 4),
	(25, 'Diego de Almagro', 4),
	(26, 'Vallenar', 4),
	(27, 'Alto del Carmen', 4),
	(28, 'Freirina', 4),
	(29, 'Huasco', 4),
	(30, 'La Serena', 5),
	(31, 'Coquimbo', 5),
	(32, 'Andacollo', 5),
	(33, 'La Higuera', 5),
	(34, 'Paiguano', 5),
	(35, 'Vicuña', 5),
	(36, 'Illapel', 5),
	(37, 'Canela', 5),
	(38, 'Los Vilos', 5),
	(39, 'Salamanca', 5),
	(40, 'Ovalle', 5),
	(41, 'Combarbalá', 5),
	(42, 'Monte Patria', 5),
	(43, 'Punitaqui', 5),
	(44, 'Río Hurtado', 5),
	(45, 'Valparaíso', 6),
	(46, 'Casablanca', 6),
	(47, 'Concón', 6),
	(48, 'Juan Fernández', 6),
	(49, 'Puchuncaví', 6),
	(50, 'Quintero', 6),
	(51, 'Viña del Mar', 6),
	(52, 'Isla de Pascua', 6),
	(53, 'Los Andes', 6),
	(54, 'Calle Larga', 6),
	(55, 'Rinconada', 6),
	(56, 'San Esteban', 6),
	(57, 'La Ligua', 6),
	(58, 'Cabildo', 6),
	(59, 'Papudo', 6),
	(60, 'Petorca', 6),
	(61, 'Zapallar', 6),
	(62, 'Quillota', 6),
	(63, 'Calera', 6),
	(64, 'Hijuelas', 6),
	(65, 'La Cruz', 6),
	(66, 'Nogales', 6),
	(67, 'San Antonio', 6),
	(68, 'Algarrobo', 6),
	(69, 'Cartagena', 6),
	(70, 'El Quisco', 6),
	(71, 'El Tabo', 6),
	(72, 'Santo Domingo', 6),
	(73, 'San Felipe', 6),
	(74, 'Catemu', 6),
	(75, 'Llaillay', 6),
	(76, 'Panquehue', 6),
	(77, 'Putaendo', 6),
	(78, 'Santa María', 6),
	(79, 'Quilpué', 6),
	(80, 'Limache', 6),
	(81, 'Olmué', 6),
	(82, 'Villa Alemana', 6),
	(83, 'Cerrillos', 7),
	(84, 'Cerro Navia', 7),
	(85, 'Conchalí', 7),
	(86, 'El Bosque', 7),
	(87, 'Estación Central', 7),
	(88, 'Huechuraba', 7),
	(89, 'Independencia', 7),
	(90, 'La Cisterna', 7),
	(91, 'La Florida', 7),
	(92, 'La Granja', 7),
	(93, 'La Pintana', 7),
	(94, 'La Reina', 7),
	(95, 'Las Condes', 7),
	(96, 'Lo Barnechea', 7),
	(97, 'Lo Espejo', 7),
	(98, 'Lo Prado', 7),
	(99, 'Macul', 7),
	(100, 'Maipú', 7),
	(101, 'Ñuñoa', 7),
	(102, 'Pedro Aguirre Cerda', 7),
	(103, 'Peñalolén', 7),
	(104, 'Providencia', 7),
	(105, 'Pudahuel', 7),
	(106, 'Quilicura', 7),
	(107, 'Quinta Normal', 7),
	(108, 'Recoleta', 7),
	(109, 'Renca', 7),
	(110, 'Santiago', 7),
	(111, 'San Joaquín', 7),
	(112, 'San Miguel', 7),
	(113, 'San Ramón', 7),
	(114, 'Vitacura', 7),
	(115, 'Puente Alto', 7),
	(116, 'Pirque', 7),
	(117, 'San José de Maipo', 7),
	(118, 'Colina', 7),
	(119, 'Lampa', 7),
	(120, 'Tiltil', 7),
	(121, 'San Bernardo', 7),
	(122, 'Buin', 7),
	(123, 'Calera de Tango', 7),
	(124, 'Paine', 7),
	(125, 'Melipilla', 7),
	(126, 'Alhué', 7),
	(127, 'Curacaví', 7),
	(128, 'María Pinto', 7),
	(129, 'San Pedro', 7),
	(130, 'Talagante', 7),
	(131, 'El Monte', 7),
	(132, 'Isla de Maipo', 7),
	(133, 'Padre Hurtado', 7),
	(134, 'Peñaflor', 7),
	(135, 'Rancagua', 8),
	(136, 'Codegua', 8),
	(137, 'Coinco', 8),
	(138, 'Coltauco', 8),
	(139, 'Doñihue', 8),
	(140, 'Graneros', 8),
	(141, 'Las Cabras', 8),
	(142, 'Machalí', 8),
	(143, 'Malloa', 8),
	(144, 'Mostazal', 8),
	(145, 'Olivar', 8),
	(146, 'Peumo', 8),
	(147, 'Pichidegua', 8),
	(148, 'Quinta de Tilcoco', 8),
	(149, 'Rengo', 8),
	(150, 'Requínoa', 8),
	(151, 'San Vicente', 8),
	(152, 'Pichilemu', 8),
	(153, 'La Estrella', 8),
	(154, 'Litueche', 8),
	(155, 'Marchihue', 8),
	(156, 'Navidad', 8),
	(157, 'Paredones', 8),
	(158, 'San Fernando', 8),
	(159, 'Chépica', 8),
	(160, 'Chimbarongo', 8),
	(161, 'Lolol', 8),
	(162, 'Nancagua', 8),
	(163, 'Palmilla', 8),
	(164, 'Peralillo', 8),
	(165, 'Placilla', 8),
	(166, 'Pumanque', 8),
	(167, 'Santa Cruz', 8),
	(168, 'Talca', 9),
	(169, 'Constitución', 9),
	(170, 'Curepto', 9),
	(171, 'Empedrado', 9),
	(172, 'Maule', 9),
	(173, 'Pelarco', 9),
	(174, 'Pencahue', 9),
	(175, 'Río Claro', 9),
	(176, 'San Clemente', 9),
	(177, 'San Rafael', 9),
	(178, 'Cauquenes', 9),
	(179, 'Chanco', 9),
	(180, 'Pelluhue', 9),
	(181, 'Curicó', 9),
	(182, 'Hualañé', 9),
	(183, 'Licantén', 9),
	(184, 'Molina', 9),
	(185, 'Rauco', 9),
	(186, 'Romeral', 9),
	(187, 'Sagrada Familia', 9),
	(188, 'Teno', 9),
	(189, 'Vichuquén', 9),
	(190, 'Linares', 9),
	(191, 'Colbún', 9),
	(192, 'Longaví', 9),
	(193, 'Parral', 9),
	(194, 'Retiro', 9),
	(195, 'San Javier', 9),
	(196, 'Villa Alegre', 9),
	(197, 'Yerbas Buenas', 9),
	(198, 'Chillán', 10),
	(199, 'Bulnes', 10),
	(200, 'Chillán Viejo', 10),
	(201, 'El Carmen', 10),
	(202, 'Pemuco', 10),
	(203, 'Pinto', 10),
	(204, 'Quillón', 10),
	(205, 'San Ignacio', 10),
	(206, 'Yungay', 10),
	(207, 'Quirihue', 10),
	(208, 'Cobquecura', 10),
	(209, 'Coelemu', 10),
	(210, 'Ninhue', 10),
	(211, 'Portezuelo', 10),
	(212, 'Ranquil', 10),
	(213, 'Treguaco', 10),
	(214, 'San Carlos', 10),
	(215, 'Coihueco', 10),
	(216, 'Ñiquén', 10),
	(217, 'San Fabián', 10),
	(218, 'San Nicolás', 10),
	(219, 'Concepción', 11),
	(220, 'Coronel', 11),
	(221, 'Chiguayante', 11),
	(222, 'Florida', 11),
	(223, 'Hualqui', 11),
	(224, 'Lota', 11),
	(225, 'Penco', 11),
	(226, 'San Pedro de la Paz', 11),
	(227, 'Santa Juana', 11),
	(228, 'Talcahuano', 11),
	(229, 'Tomé', 11),
	(230, 'Hualpén', 11),
	(231, 'Lebu', 11),
	(232, 'Arauco', 11),
	(233, 'Cañete', 11),
	(234, 'Contulmo', 11),
	(235, 'Curanilahue', 11),
	(236, 'Los Álamos', 11),
	(237, 'Tirúa', 11),
	(238, 'Los Ángeles', 11),
	(239, 'Antuco', 11),
	(240, 'Cabrero', 11),
	(241, 'Laja', 11),
	(242, 'Mulchén', 11),
	(243, 'Nacimiento', 11),
	(244, 'Negrete', 11),
	(245, 'Quilaco', 11),
	(246, 'Quilleco', 11),
	(247, 'San Rosendo', 11),
	(248, 'Santa Bárbara', 11),
	(249, 'Tucapel', 11),
	(250, 'Yumbel', 11),
	(251, 'Alto Biobío', 11),
	(252, 'Temuco', 12),
	(253, 'Carahue', 12),
	(254, 'Cunco', 12),
	(255, 'Curarrehue', 12),
	(256, 'Freire', 12),
	(257, 'Galvarino', 12),
	(258, 'Gorbea', 12),
	(259, 'Lautaro', 12),
	(260, 'Loncoche', 12),
	(261, 'Melipeuco', 12),
	(262, 'Nueva Imperial', 12),
	(263, 'Padre Las Casas', 12),
	(264, 'Perquenco', 12),
	(265, 'Pitrufquén', 12),
	(266, 'Pucón', 12),
	(267, 'Saavedra', 12),
	(268, 'Teodoro Schmidt', 12),
	(269, 'Toltén', 12),
	(270, 'Vilcún', 12),
	(271, 'Villarrica', 12),
	(272, 'Cholchol', 12),
	(273, 'Angol', 12),
	(274, 'Collipulli', 12),
	(275, 'Curacautín', 12),
	(276, 'Ercilla', 12),
	(277, 'Lonquimay', 12),
	(278, 'Los Sauces', 12),
	(279, 'Lumaco', 12),
	(280, 'Purén', 12),
	(281, 'Renaico', 12),
	(282, 'Traiguén', 12),
	(283, 'Victoria', 12),
	(284, 'Valdivia', 13),
	(285, 'Corral', 13),
	(286, 'Lanco', 13),
	(287, 'Los Lagos', 13),
	(288, 'Máfil', 13),
	(289, 'Mariquina', 13),
	(290, 'Paillaco', 13),
	(291, 'Panguipulli', 13),
	(292, 'La Unión', 13),
	(293, 'Futrono', 13),
	(294, 'Lago Ranco', 13),
	(295, 'Río Bueno', 13),
	(296, 'Puerto Montt', 14),
	(297, 'Calbuco', 14),
	(298, 'Cochamó', 14),
	(299, 'Fresia', 14),
	(300, 'Frutillar', 14),
	(301, 'Los Muermos', 14),
	(302, 'Llanquihue', 14),
	(303, 'Maullín', 14),
	(304, 'Puerto Varas', 14),
	(305, 'Castro', 14),
	(306, 'Ancud', 14),
	(307, 'Chonchi', 14),
	(308, 'Curaco de Vélez', 14),
	(309, 'Dalcahue', 14),
	(310, 'Puqueldón', 14),
	(311, 'Queilén', 14),
	(312, 'Quellón', 14),
	(313, 'Quemchi', 14),
	(314, 'Quinchao', 14),
	(315, 'Osorno', 14),
	(316, 'Puerto Octay', 14),
	(317, 'Purranque', 14),
	(318, 'Puyehue', 14),
	(319, 'Río Negro', 14),
	(320, 'San Juan de la Costa', 14),
	(321, 'San Pablo', 14),
	(322, 'Chaitén', 14),
	(323, 'Futaleufú', 14),
	(324, 'Hualaihué', 14),
	(325, 'Palena', 14),
	(326, 'Coyhaique', 15),
	(327, 'Lago Verde', 15),
	(328, 'Aysén', 15),
	(329, 'Cisnes', 15),
	(330, 'Guaitecas', 15),
	(331, 'Cochrane', 15),
	(332, 'O\'Higgins', 15),
	(333, 'Tortel', 15),
	(334, 'Chile Chico', 15),
	(335, 'Río Ibáñez', 15),
	(336, 'Punta Arenas', 16),
	(337, 'Laguna Blanca', 16),
	(338, 'Río Verde', 16),
	(339, 'San Gregorio', 16),
	(340, 'Cabo de Hornos', 16),
	(341, 'Antártica', 16),
	(342, 'Porvenir', 16),
	(343, 'Primavera', 16),
	(344, 'Timaukel', 16),
	(345, 'Natales', 16),
	(346, 'Torres del Paine', 16);

-- Volcando estructura para tabla skycloud_floreselnath.configuracion
CREATE TABLE IF NOT EXISTS `configuracion` (
  `id` int NOT NULL AUTO_INCREMENT,
  `clave` varchar(100) NOT NULL,
  `valor` text,
  `descripcion` varchar(255) DEFAULT NULL,
  `fecha_actualizacion` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `clave` (`clave`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Volcando datos para la tabla skycloud_floreselnath.configuracion: ~9 rows (aproximadamente)
INSERT INTO `configuracion` (`id`, `clave`, `valor`, `descripcion`, `fecha_actualizacion`) VALUES
	(1, 'costo_envio_base', '5000', 'Costo base de envío a domicilio', '2025-12-18 15:30:33'),
	(2, 'costo_envio_por_km', '500', 'Costo adicional por kilómetro', '2025-12-18 15:30:33'),
	(3, 'envio_gratis_desde', '50000', 'Monto mínimo para envío gratis', '2025-12-18 15:30:33'),
	(7, 'email_notificaciones', 'ventas@floreselnath.cl', 'Email para recibir notificaciones de pedidos', '2025-12-24 16:44:56'),
	(8, 'punto_retiro_direccion', 'Dirección del punto de retiro', 'Dirección para retiro en punto', '2025-12-18 15:30:33'),
	(9, 'punto_retiro_horario', 'Lunes a Viernes 9:00 - 18:00', 'Horario de atención para retiro', '2025-12-18 15:30:33'),
	(11, 'mercadopago_public_key', 'APP_USR-0585da78-9b08-4c99-98d7-0fc746e59565', 'Public Key de Mercado Pago (para frontend)', '2025-12-20 02:46:00'),
	(12, 'mercadopago_access_token', 'APP_USR-3274962976121911-121922-a9842cacd3bdb41e662cfeabe5391d4e-159046186', 'Access Token de Mercado Pago (para backend)', '2025-12-20 02:46:00'),
	(13, 'mercadopago_activo', '1', 'Mercado Pago activo (1) o inactivo (0)', '2025-12-20 02:46:00');

-- Volcando estructura para tabla skycloud_floreselnath.detalle_pedidos
CREATE TABLE IF NOT EXISTS `detalle_pedidos` (
  `id` int NOT NULL AUTO_INCREMENT,
  `pedido_id` int NOT NULL,
  `producto_id` int NOT NULL,
  `nombre_producto` varchar(255) NOT NULL,
  `cantidad` int NOT NULL,
  `precio_unitario` decimal(10,2) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_detalle_pedido` (`pedido_id`),
  KEY `idx_detalle_producto` (`producto_id`),
  CONSTRAINT `detalle_pedidos_ibfk_1` FOREIGN KEY (`pedido_id`) REFERENCES `pedidos` (`id`) ON DELETE CASCADE,
  CONSTRAINT `detalle_pedidos_ibfk_2` FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=43 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Volcando datos para la tabla skycloud_floreselnath.detalle_pedidos: ~18 rows (aproximadamente)
INSERT INTO `detalle_pedidos` (`id`, `pedido_id`, `producto_id`, `nombre_producto`, `cantidad`, `precio_unitario`, `subtotal`) VALUES
	(1, 1, 1, 'Flores de Bach Uso General (1 unidades)', 1, 10000.00, 10000.00),
	(2, 1, 1, 'Flores de Bach Uso General (3 unidades)', 1, 20000.00, 20000.00),
	(3, 2, 1, 'Flores de Bach Uso General (1 unidades)', 1, 10000.00, 10000.00),
	(4, 3, 1, 'Flores de Bach Uso General (1 unidades)', 1, 10000.00, 10000.00),
	(5, 3, 1, 'Flores de Bach Uso General (3 unidades)', 1, 20000.00, 20000.00),
	(6, 3, 2, 'Flores de Bach Según Sello Astrológico (3 unidades)', 3, 20000.00, 60000.00),
	(7, 4, 1, 'Flores de Bach Uso General (1 unidades)', 1, 10000.00, 10000.00),
	(8, 4, 2, 'Flores de Bach Según Sello Astrológico (1 unidades)', 1, 10000.00, 10000.00),
	(9, 4, 2, 'Flores de Bach Según Sello Astrológico (3 unidades)', 1, 20000.00, 20000.00),
	(10, 4, 4, 'Crema Facial 50ml Base de Flores (3 unidades)', 1, 20000.00, 20000.00),
	(11, 5, 2, 'Flores de Bach Según Sello Astrológico (1 unidades)', 1, 10000.00, 10000.00),
	(12, 5, 1, 'Flores de Bach Uso General (1 unidades)', 1, 10000.00, 10000.00),
	(13, 6, 2, 'Flores de Bach Según Sello Astrológico (1 unidades)', 1, 10000.00, 10000.00),
	(14, 6, 1, 'Flores de Bach Uso General (1 unidades)', 1, 10000.00, 10000.00),
	(15, 7, 2, 'Flores de Bach Según Sello Astrológico (3 unidades)', 1, 20000.00, 20000.00),
	(16, 8, 2, 'Flores de Bach Según Sello Astrológico (1 unidades)', 1, 10000.00, 10000.00),
	(17, 8, 1, 'Flores de Bach Uso General (3 unidades)', 1, 20000.00, 20000.00),
	(18, 8, 4, 'Crema Facial 50ml Base de Flores (3 unidades)', 1, 20000.00, 20000.00),
	(19, 9, 1, 'Flores de Bach Uso General (1 unidades)', 1, 10000.00, 10000.00),
	(20, 9, 2, 'Flores de Bach Según Sello Astrológico (1 unidades)', 1, 10000.00, 10000.00),
	(21, 10, 2, 'Flores de Bach Según Sello Astrológico (1 unidades)', 2, 10000.00, 20000.00),
	(22, 10, 1, 'Flores de Bach Uso General (1 unidades)', 1, 10000.00, 10000.00),
	(23, 11, 1, 'Flores de Bach Uso General (1 unidades)', 1, 1000.00, 1000.00),
	(24, 12, 1, 'Flores de Bach Uso General (1 unidades)', 1, 1000.00, 1000.00),
	(25, 13, 1, 'Flores de Bach Uso General (1 unidades)', 1, 1000.00, 1000.00),
	(26, 14, 1, 'Flores de Bach Uso General (1 unidades)', 1, 1000.00, 1000.00),
	(27, 15, 2, 'Biomagnetismo - Sesión de 1 hora', 1, 25000.00, 25000.00),
	(28, 16, 2, 'Flores de Bach Según Sello Astrológico (1 unidades)', 2, 10000.00, 20000.00),
	(29, 17, 1, 'Flores de Bach Uso General (1 unidades)', 1, 10000.00, 10000.00),
	(30, 17, 2, 'Flores de Bach Según Sello Astrológico (3 unidades)', 1, 20000.00, 20000.00),
	(31, 18, 2, 'Biomagnetismo - Sesión de 1 hora', 1, 25000.00, 25000.00),
	(32, 19, 2, 'Biomagnetismo - Sesión de 1 hora', 1, 25000.00, 25000.00),
	(33, 20, 2, 'Biomagnetismo - Sesión de 1 hora', 1, 25000.00, 25000.00),
	(34, 21, 2, 'Biomagnetismo - Sesión de 1 hora', 1, 25000.00, 25000.00),
	(35, 22, 1, 'Cruz de Ankh - Sesión de 1 hora', 1, 25000.00, 25000.00),
	(36, 23, 1, 'Flores de Bach Uso General (1 unidades)', 3, 10000.00, 30000.00),
	(37, 23, 2, 'Flores de Bach Según Sello Astrológico (3 unidades)', 2, 20000.00, 40000.00),
	(38, 24, 2, 'Flores de Bach Según Sello Astrológico (1 unidades)', 1, 10000.00, 10000.00),
	(39, 24, 1, 'Flores de Bach Uso General (1 unidades)', 1, 10000.00, 10000.00),
	(40, 25, 2, 'Biomagnetismo - Sesión de 1 hora', 1, 25000.00, 25000.00),
	(41, 26, 2, 'Flores de Bach Según Sello Astrológico (1 unidades)', 2, 10000.00, 20000.00),
	(42, 27, 1, 'Cruz de Ankh - Sesión de 1 hora', 1, 25000.00, 25000.00);

-- Volcando estructura para tabla skycloud_floreselnath.pedidos
CREATE TABLE IF NOT EXISTS `pedidos` (
  `id` int NOT NULL AUTO_INCREMENT,
  `numero_pedido` varchar(20) NOT NULL,
  `nombre_cliente` varchar(255) NOT NULL,
  `email_cliente` varchar(255) NOT NULL,
  `telefono_cliente` varchar(50) NOT NULL,
  `tipo_entrega` enum('retiro','domicilio') NOT NULL,
  `region_id` int DEFAULT NULL,
  `comuna_id` int DEFAULT NULL,
  `direccion_entrega` text,
  `ciudad` varchar(100) DEFAULT NULL,
  `codigo_postal` varchar(20) DEFAULT NULL,
  `costo_envio` decimal(10,2) DEFAULT '0.00',
  `subtotal` decimal(10,2) NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `estado` enum('pendiente','confirmado','preparando','enviado','entregado','cancelado') DEFAULT 'pendiente',
  `metodo_pago` varchar(50) DEFAULT 'mercadopago',
  `estado_pago` enum('pendiente','aprobado','rechazado') DEFAULT 'pendiente',
  `mercadopago_id` varchar(100) DEFAULT NULL,
  `notas` text,
  `fecha_pedido` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `fecha_actualizacion` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `numero_pedido` (`numero_pedido`),
  KEY `region_id` (`region_id`),
  KEY `comuna_id` (`comuna_id`),
  KEY `idx_pedidos_estado` (`estado`),
  KEY `idx_pedidos_fecha` (`fecha_pedido`),
  KEY `idx_pedidos_numero` (`numero_pedido`),
  KEY `idx_pedidos_email` (`email_cliente`),
  CONSTRAINT `pedidos_ibfk_1` FOREIGN KEY (`region_id`) REFERENCES `regiones` (`id`),
  CONSTRAINT `pedidos_ibfk_2` FOREIGN KEY (`comuna_id`) REFERENCES `comunas` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=28 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Volcando datos para la tabla skycloud_floreselnath.pedidos: ~26 rows (aproximadamente)
INSERT INTO `pedidos` (`id`, `numero_pedido`, `nombre_cliente`, `email_cliente`, `telefono_cliente`, `tipo_entrega`, `region_id`, `comuna_id`, `direccion_entrega`, `ciudad`, `codigo_postal`, `costo_envio`, `subtotal`, `total`, `estado`, `metodo_pago`, `estado_pago`, `mercadopago_id`, `notas`, `fecha_pedido`, `fecha_actualizacion`) VALUES
	(1, 'ORD-20251219-602792', 'Marco', 'marco.hurtado312@hotmail.com', '56962896799', 'domicilio', NULL, NULL, 'frodden 01640', 'quilpue', '', 5000.00, 30000.00, 35000.00, 'pendiente', 'mercadopago', 'pendiente', NULL, '', '2025-12-19 20:24:20', '2025-12-19 20:24:20'),
	(2, 'ORD-20251220-894409', 'marco', 'marco.hurtado312@hotmail.com', '345534', 'retiro', NULL, NULL, '', '', '', 0.00, 10000.00, 10000.00, 'pendiente', 'mercadopago', 'pendiente', NULL, '', '2025-12-20 00:03:03', '2025-12-20 00:03:03'),
	(3, 'ORD-20251220-104E46', 'sfgsd', 'marco.hurtado312@hotmail.com', '34534', 'retiro', NULL, NULL, '', '', '', 0.00, 90000.00, 90000.00, 'pendiente', 'mercadopago', 'pendiente', NULL, '', '2025-12-20 00:20:31', '2025-12-20 00:20:31'),
	(4, 'ORD-20251219-778BD8', 'marco', 'marco.hurtado312@hotmail.com', '234234', 'retiro', NULL, NULL, '', '', '', 0.00, 60000.00, 60000.00, 'pendiente', 'mercadopago', 'pendiente', NULL, '', '2025-12-20 00:53:11', '2025-12-20 00:53:11'),
	(5, 'ORD-20251219-7BCC1F', 'Marco', 'marco.hurtado312@hotmail.com', '321654', 'retiro', NULL, NULL, '', '', '', 0.00, 20000.00, 20000.00, 'pendiente', 'mercadopago', 'pendiente', NULL, '', '2025-12-20 02:16:23', '2025-12-20 02:16:23'),
	(6, 'ORD-20251220-DDF61C', 'Marco', 'marco.hurtado312@hotmail.com', '1234654', 'retiro', NULL, NULL, '', '', '', 0.00, 20000.00, 20000.00, 'pendiente', 'mercadopago', 'pendiente', NULL, '', '2025-12-20 02:18:20', '2025-12-20 02:18:20'),
	(7, 'ORD-20251220-A4C49B', 'fgdsfg', 'marco.hurtado312@hotmail.com', '34534', 'retiro', NULL, NULL, '', '', '', 0.00, 20000.00, 20000.00, 'pendiente', 'mercadopago', 'pendiente', NULL, '', '2025-12-20 02:22:32', '2025-12-20 02:22:32'),
	(8, 'ORD-20251219-42450A', 'marco', 'marco.hurtado312@hotmail.com', '654987', 'retiro', NULL, NULL, '', '', '', 0.00, 50000.00, 50000.00, 'pendiente', 'mercadopago', 'pendiente', NULL, '', '2025-12-20 02:53:08', '2025-12-20 02:53:08'),
	(9, 'ORD-20251219-BE859C', 'CARLA', 'carlawestermayer87@hotmail.com', '946894771', 'retiro', NULL, NULL, '', '', '', 0.00, 20000.00, 20000.00, 'pendiente', 'mercadopago', 'pendiente', NULL, '', '2025-12-20 02:57:31', '2025-12-20 02:57:31'),
	(10, 'ORD-20251220-DE1630', 'ewrt', 'wert', '34534', 'retiro', NULL, NULL, '', '', '', 0.00, 30000.00, 30000.00, 'pendiente', 'mercadopago', 'pendiente', NULL, '', '2025-12-20 03:14:21', '2025-12-20 03:14:21'),
	(11, 'ORD-20251220-AA6308', 'Marco', 'marco.hurtado312@hotmail.com', '962896799', 'retiro', NULL, NULL, '', '', '', 0.00, 1000.00, 1000.00, 'pendiente', 'mercadopago', 'pendiente', NULL, '', '2025-12-20 03:20:58', '2025-12-20 03:20:58'),
	(12, 'ORD-20251220-0848E3', 'Marco', 'marco.hurtado312@hotmail.com', '234', 'retiro', NULL, NULL, '', '', '', 0.00, 1000.00, 1000.00, 'pendiente', 'mercadopago', 'pendiente', NULL, '', '2025-12-20 03:31:42', '2025-12-20 03:31:42'),
	(13, 'ORD-20251220-5515DD', 'Marco', 'marco.hurtado312@hotmail.com', '456465', 'retiro', NULL, NULL, '', '', '', 0.00, 1000.00, 1000.00, 'pendiente', 'mercadopago', 'pendiente', NULL, '', '2025-12-20 03:37:09', '2025-12-20 03:37:09'),
	(14, 'ORD-20251220-17A2D0', 'drtg', 'dfg', '345', 'retiro', NULL, NULL, '', '', '', 0.00, 1000.00, 1000.00, 'pendiente', 'mercadopago', 'pendiente', NULL, '', '2025-12-20 03:42:09', '2025-12-20 03:42:09'),
	(15, 'RES-20251220-197261', 'Marco', 'marco.hurtado312@hotmail.com', '7946467', '', NULL, NULL, NULL, NULL, NULL, 0.00, 25000.00, 25000.00, 'pendiente', 'mercadopago', 'pendiente', NULL, 'RESERVA DE TERAPIA\nTerapia: Biomagnetismo\nModalidad: Presencial\nFecha y hora: A COORDINAR\nNotas del cliente: Hola tienen disponibilidad para mañana a las 17 hrs?', '2025-12-20 03:56:49', '2025-12-20 03:56:49'),
	(16, 'ORD-20251220-C01947', 'Marco', 'marco.hurtado312@hotmail.com', '7946467', 'retiro', NULL, NULL, '', '', '', 0.00, 20000.00, 20000.00, 'pendiente', 'mercadopago', 'pendiente', NULL, '', '2025-12-20 05:17:00', '2025-12-20 05:17:00'),
	(17, 'ORD-20251222-D2E4D6', 'Marco', 'marco.hurtado312@hotmail.com', '2434345', 'retiro', NULL, NULL, '', '', '', 0.00, 30000.00, 30000.00, 'pendiente', 'mercadopago', 'pendiente', NULL, '', '2025-12-22 15:41:17', '2025-12-22 15:41:17'),
	(18, 'RES-20251222-8EA12E', 'Marco', 'marco.hurtado312@hotmail.com', '2434345', '', NULL, NULL, NULL, NULL, NULL, 0.00, 25000.00, 25000.00, 'pendiente', 'mercadopago', 'pendiente', NULL, 'RESERVA DE TERAPIA\nTerapia: Biomagnetismo\nModalidad: Presencial\nFecha y hora: A COORDINAR\nNotas del cliente: esto es una prueba', '2025-12-22 21:03:01', '2025-12-22 21:03:01'),
	(19, 'RES-20251222-BC937F', 'Marco', 'marco.hurtado312@hotmail.com', '2434345', '', NULL, NULL, NULL, NULL, NULL, 0.00, 25000.00, 25000.00, 'pendiente', 'mercadopago', 'pendiente', NULL, 'RESERVA DE TERAPIA\nTerapia: Biomagnetismo\nModalidad: Presencial\nFecha y hora: A COORDINAR\nNotas del cliente: esto es una prueba', '2025-12-22 21:03:20', '2025-12-22 21:03:20'),
	(20, 'RES-20251222-8DC540', 'Marco', 'marco.hurtado312@hotmail.com', '2434345', '', NULL, NULL, NULL, NULL, NULL, 0.00, 25000.00, 25000.00, 'pendiente', 'mercadopago', 'pendiente', NULL, 'RESERVA DE TERAPIA\nTerapia: Biomagnetismo\nModalidad: Presencial\nFecha y hora: A COORDINAR\nNotas del cliente: esto es una prueba', '2025-12-22 21:24:05', '2025-12-22 21:24:05'),
	(21, 'RES-20251222-74E2C7', 'Marco', 'marco.hurtado312@hotmail.com', '2434345', '', NULL, NULL, NULL, NULL, NULL, 0.00, 25000.00, 25000.00, 'pendiente', 'transferencia', 'pendiente', NULL, 'RESERVA DE TERAPIA\nTerapia: Biomagnetismo\nModalidad: Presencial\nFecha y hora: A COORDINAR\n', '2025-12-22 22:51:31', '2025-12-22 22:51:31'),
	(22, 'RES-20251222-3BD0AA', 'Marco', 'marco.hurtado312@hotmail.com', '2434345', '', NULL, NULL, NULL, NULL, NULL, 0.00, 25000.00, 25000.00, 'confirmado', 'mercadopago', 'pendiente', NULL, 'RESERVA DE TERAPIA\nTerapia: Cruz de Ankh\nModalidad: Presencial\nFecha y hora: A COORDINAR\n', '2025-12-22 22:53:04', '2025-12-24 16:41:49'),
	(23, 'ORD-20251223-C81877', 'Marco', 'marco.hurtado312@hotmail.com', '2434345', 'retiro', NULL, NULL, '', '', '', 0.00, 70000.00, 70000.00, 'confirmado', 'transferencia', 'pendiente', NULL, '', '2025-12-23 21:32:55', '2025-12-24 16:41:42'),
	(24, 'ORD-20251223-B43ED4', 'Marco', 'marco.hurtado312@hotmail.com', '2434345', 'retiro', NULL, NULL, '', '', '', 0.00, 20000.00, 20000.00, 'confirmado', 'transferencia', 'pendiente', NULL, '', '2025-12-23 21:44:06', '2025-12-24 16:41:34'),
	(25, 'RES-20251223-35945F', 'Marco', 'marco.hurtado312@hotmail.com', '2434345', '', NULL, NULL, NULL, NULL, NULL, 0.00, 25000.00, 25000.00, 'confirmado', 'transferencia', 'pendiente', NULL, 'RESERVA DE TERAPIA\nTerapia: Biomagnetismo\nModalidad: Presencial\nFecha y hora: A COORDINAR\n', '2025-12-23 21:51:58', '2025-12-24 16:41:15'),
	(26, 'ORD-20251223-9EA028', 'Fundación Teletón', 'marco.hurtado312@hotmail.com', '2434345', 'retiro', NULL, NULL, '', '', '', 0.00, 20000.00, 20000.00, 'confirmado', 'transferencia', 'pendiente', NULL, '', '2025-12-23 21:54:44', '2025-12-24 16:41:05'),
	(27, 'RES-20251226-0D6150', 'Marco', 'marco.hurtado312@hotmail.com', '2434345', '', NULL, NULL, NULL, NULL, NULL, 0.00, 25000.00, 25000.00, 'pendiente', 'transferencia', 'pendiente', NULL, 'RESERVA DE TERAPIA\nTerapia: Cruz de Ankh\nModalidad: Distancia\nFecha y hora: A COORDINAR\n', '2025-12-26 21:22:18', '2025-12-26 21:22:18');

-- Volcando estructura para tabla skycloud_floreselnath.productos
CREATE TABLE IF NOT EXISTS `productos` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nombre` varchar(255) NOT NULL,
  `descripcion` text,
  `imagen` varchar(255) DEFAULT NULL,
  `categoria` varchar(100) DEFAULT NULL,
  `precio_1` decimal(10,2) NOT NULL,
  `precio_2` decimal(10,2) DEFAULT NULL,
  `precio_3` decimal(10,2) DEFAULT NULL,
  `cantidad_1` int DEFAULT '1',
  `cantidad_2` int DEFAULT '2',
  `cantidad_3` int DEFAULT '3',
  `stock` int DEFAULT '100',
  `activo` tinyint(1) DEFAULT '1',
  `fecha_creacion` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `fecha_actualizacion` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Volcando datos para la tabla skycloud_floreselnath.productos: ~4 rows (aproximadamente)
INSERT INTO `productos` (`id`, `nombre`, `descripcion`, `imagen`, `categoria`, `precio_1`, `precio_2`, `precio_3`, `cantidad_1`, `cantidad_2`, `cantidad_3`, `stock`, `activo`, `fecha_creacion`, `fecha_actualizacion`) VALUES
	(1, 'Flores de Bach Uso General', 'Flores de Bach para uso general. Formulación personalizada según tus necesidades emocionales.', 'img/productos/flores-bach-general2.jpg', 'Flores de Bach', 10000.00, 15000.00, 20000.00, 1, 2, 3, 99, 1, '2025-12-19 18:32:15', '2025-12-26 21:22:18'),
	(2, 'Flores de Bach Según Sello Astrológico', 'Flores de Bach específicamente seleccionadas según tu sello astrológico para trabajar aspectos personales profundos.', 'img/productos/flores-bach-astrologico.png', 'Flores de Bach', 10000.00, 15000.00, 20000.00, 1, 2, 3, 100, 1, '2025-12-19 18:32:15', '2025-12-19 20:20:08'),
	(3, 'Crema Corporal 100ml Base de Flores', 'Crema corporal de 100ml elaborada con base de flores de Bach. Hidratación profunda con beneficios emocionales.', 'img/productos/crema-corporal.png', 'Cremas', 10000.00, 15000.00, 20000.00, 1, 2, 3, 100, 1, '2025-12-19 18:32:15', '2025-12-19 20:17:07'),
	(4, 'Crema Facial 50ml Base de Flores', 'Crema facial de 50ml con base de flores de Bach. Cuidado facial natural con propiedades energéticas.', 'img/productos/crema-facial.png', 'Cremas', 10000.00, 15000.00, 20000.00, 1, 2, 3, 100, 1, '2025-12-19 18:32:15', '2025-12-19 20:16:50');

-- Volcando estructura para tabla skycloud_floreselnath.regiones
CREATE TABLE IF NOT EXISTS `regiones` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) NOT NULL,
  `numero_romano` varchar(10) DEFAULT NULL,
  `codigo` varchar(10) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Volcando datos para la tabla skycloud_floreselnath.regiones: ~16 rows (aproximadamente)
INSERT INTO `regiones` (`id`, `nombre`, `numero_romano`, `codigo`) VALUES
	(1, 'Región de Arica y Parinacota', 'XV', 'AP'),
	(2, 'Región de Tarapacá', 'I', 'TA'),
	(3, 'Región de Antofagasta', 'II', 'AN'),
	(4, 'Región de Atacama', 'III', 'AT'),
	(5, 'Región de Coquimbo', 'IV', 'CO'),
	(6, 'Región de Valparaíso', 'V', 'VA'),
	(7, 'Región Metropolitana', 'RM', 'RM'),
	(8, 'Región del Libertador Bernardo O\'Higgins', 'VI', 'OH'),
	(9, 'Región del Maule', 'VII', 'MA'),
	(10, 'Región de Ñuble', 'XVI', 'NB'),
	(11, 'Región del Biobío', 'VIII', 'BI'),
	(12, 'Región de La Araucanía', 'IX', 'AR'),
	(13, 'Región de Los Ríos', 'XIV', 'LR'),
	(14, 'Región de Los Lagos', 'X', 'LL'),
	(15, 'Región de Aysén', 'XI', 'AI'),
	(16, 'Región de Magallanes', 'XII', 'MA');

-- Volcando estructura para tabla skycloud_floreselnath.terapias
CREATE TABLE IF NOT EXISTS `terapias` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `descripcion` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `precio` decimal(10,2) NOT NULL,
  `duracion` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `modalidad` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `imagen` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `activo` tinyint(1) DEFAULT '1',
  `fecha_creacion` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `coordinacion` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_slug` (`slug`),
  KEY `idx_activo` (`activo`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla skycloud_floreselnath.terapias: ~4 rows (aproximadamente)
INSERT INTO `terapias` (`id`, `nombre`, `descripcion`, `precio`, `duracion`, `modalidad`, `imagen`, `slug`, `activo`, `fecha_creacion`, `coordinacion`) VALUES
	(1, 'Cruz de Ankh', 'La terapia de Cruz de Ankh es una técnica ancestral egipcia que trabaja con la energía vital. Esta sesión te ayudará a equilibrar tus centros energéticos, liberando bloqueos y armonizando cuerpo, mente y espíritu.', 25000.00, '1 hora', 'Presencial o a distancia (coordinación Post-Pago)', 'img/carrusel/cruz de ankh.png', 'cruz-de-ankh', 1, '2025-12-19 18:12:19', 'Vía WhatsApp'),
	(2, 'Biomagnetismo', 'El biomagnetismo es una terapia que utiliza imanes de mediana intensidad para equilibrar el pH del organismo, ayudando a eliminar virus, bacterias, hongos y parásitos. Ideal para fortalecer el sistema inmunológico y recuperar la salud.', 25000.00, '1 hora', 'Solo presencial (coordinación Post-Pago)', 'img/carrusel/biomagnetismo.png', 'biomagnetismo', 1, '2025-12-19 18:12:19', 'Vía WhatsApp'),
	(3, 'Reiki', 'El Reiki es una técnica japonesa de sanación energética que canaliza la energía universal a través de las manos. Esta sesión te brindará relajación profunda, reducción del estrés y activación de los procesos naturales de sanación del cuerpo.', 25000.00, '1 hora', 'Presencial o a distancia (coordinación Post-Pago)', 'img/carrusel/reiki.png', 'reiki', 1, '2025-12-19 18:12:19', 'Vía WhatsApp'),
	(4, 'Tameana', 'Tameana es una técnica de sanación energética que combina geometría sagrada, sonidos y colores para activar y equilibrar los chakras. Esta terapia te ayudará a liberar patrones limitantes y conectar con tu esencia divina.', 25000.00, '1 hora', 'Presencial o a distancia (coordinación Post-Pago)', 'img/carrusel/tameana.png', 'tameana', 1, '2025-12-19 18:12:19', 'Vía WhatsApp');

-- Volcando estructura para tabla skycloud_floreselnath.testimonios
CREATE TABLE IF NOT EXISTS `testimonios` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `testimonio` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `video_url` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tipo_testimonio` enum('texto','video','texto_video') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'texto',
  `fecha` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `aprobado` tinyint(1) NOT NULL DEFAULT '0',
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_aprobado` (`aprobado`),
  KEY `idx_fecha` (`fecha`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla skycloud_floreselnath.testimonios: ~6 rows (aproximadamente)
INSERT INTO `testimonios` (`id`, `nombre`, `testimonio`, `video_url`, `tipo_testimonio`, `fecha`, `aprobado`, `ip_address`) VALUES
	(1, 'Ana Duque', 'Hola, soy Ana María, y quiero compartir lo que ha significado para mí este camino de sanación. Desde que comencé con las terapias, han sido una verdadera bendición tanto para mí como para mi familia.\nHemos experimentado una transformación profunda, nuestra energía ha cambiado, la armonía en el hogar se ha fortalecido y enfrentamos la vida con una nueva mirada, más clara y serena.\nLas cargas emocionales y los bloqueos que antes nos pesaban han ido desapareciendo poco a poco, dejando espacio para la paz, la claridad y el bienestar.\nEstoy profundamente agradecida por su dedicación, su guía y el amor con el que realiza cada sesión.\nGracias a su acompañamiento, he aprendido a cuidar mi energía, a proteger a mis seres queridos y a vivir con mayor conciencia, equilibrio y tranquilidad.\nEste proceso ha sido un verdadero renacer. Me siento plena, en paz y profundamente agradecida por todo lo que hemos recibido. ✨🤍', NULL, 'texto', '2025-07-12 13:57:22', 1, '186.78.148.212'),
	(2, 'Ninozka Vargas', '“Gracias Carlita por todo el proceso.\nTe tengo mucho cariño y mucha fe por todo lo que has hecho por mí.\nSiempre te tengo presente en mis momentos.” ❤️', NULL, 'texto', '2025-04-03 13:01:51', 1, '186.78.148.212'),
	(7, 'Jocelyn Sepúlveda', '“Tienes una energía muy linda… Gracias a ti por todo lo que transmites y por acompañarme en este proceso.” 🌹', NULL, 'texto', '2025-08-22 15:15:35', 1, '186.78.148.212'),
	(8, 'Lorena Valencia', 'Fue una experiencia muy bonita donde sentí paz y amor, te ponen una meditación que ayuda mucho a concentrarse para que todo fluya muy bien', NULL, 'texto', '2025-12-22 14:32:18', 1, '201.215.30.5'),
	(9, 'Mariela Torres', 'Recomiendo a Carla como terapeuta de cortes energéticos y cruz de ank quedé en muy buenas condiciones descansada y de mejor ánimo 100% recomebdable 💖', NULL, 'texto', '2025-12-22 21:47:27', 1, '186.78.148.212'),
	(11, 'Claudia Morán', '', 'https://youtu.be/0WrJLn2U5k4?si=CNiDjoTzN1xFitLZ', 'texto', '2025-07-13 02:00:11', 1, NULL),
	(12, 'Nicole Tapia', 'Mi experiencia con Carla fue algo diferente y muy especial para mí, porque era la primera vez que vivía algo así. La verdad es que me ayudó mucho; el hecho de experimentarlo me dio calma y, de alguna manera, me acompañó en el proceso de duelo que estoy atravesando.\n\nLa sentí muy sincera y genuina, no como en otros lugares donde a veces parece que inventan cosas. Con ella todo se sintió real y honesto. Estoy muy agradecida por haber vivido esta experiencia.\n\nEs muy profesional y la verdad de acompaña en cada momento. Recomiendo vivir la experiencia 💖', NULL, 'texto', '2025-12-27 17:17:07', 1, '186.189.77.43');

-- Volcando estructura para tabla skycloud_floreselnath.videos
CREATE TABLE IF NOT EXISTS `videos` (
  `id` int NOT NULL AUTO_INCREMENT,
  `titulo` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `descripcion` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `video_url` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `categoria` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'General',
  `orden` int DEFAULT '0',
  `fecha_creacion` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`),
  KEY `idx_activo` (`activo`),
  KEY `idx_categoria` (`categoria`),
  KEY `idx_orden` (`orden`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla skycloud_floreselnath.videos: ~2 rows (aproximadamente)
INSERT INTO `videos` (`id`, `titulo`, `descripcion`, `video_url`, `categoria`, `orden`, `fecha_creacion`, `activo`) VALUES
	(5, 'Reiki', 'Aquí encontrarás una breve descripción de la terapia complementaria Reiki', 'https://youtu.be/l8vBhQ4n52Q?si=LwezVh9yAafXk5ln', 'Terapias', 2, '2025-12-27 18:18:24', 1),
	(6, 'Cruz de Ankh ', 'Breve descripción de la terapia complementaria Cruz de Ankh ', 'https://youtube.com/shorts/ATIfpXNw_04?si=RSBpGO3Ea6ljYa0S', 'Educativo', 1, '2025-12-27 18:19:38', 1),
	(7, 'Flores de Bach', 'Terapia Floral de Bach Presencial ', 'https://youtube.com/shorts/FbkHa8gbj2k?si=Hjh4WxUtpUtY11I9', 'Educativo', 3, '2025-12-27 18:23:36', 1),
	(8, 'Sesión de Tameana a distancia ', 'Sesión de Tameana a distancia, la cual se realiza con una plantilla, codigos vibracionales y cristales, misma efectividad que una sesión presencial', 'https://youtube.com/shorts/xgrcVos4FGE?si=ANxhYHPATPhKW3I0', 'Educativo', 4, '2025-12-27 18:25:52', 1),
	(9, 'Sesión de Tameana Presencial ', 'Sesión de Tameana Presencial \nAtención en Quilpué', 'https://youtube.com/shorts/GS24WDNjOZc?si=e9w2gWCXu7a5eF81', 'Educativo', 5, '2025-12-27 18:27:11', 1);

-- Volcando estructura para vista skycloud_floreselnath.vista_estadisticas_dashboard
-- Creando tabla temporal para superar errores de dependencia de VIEW
CREATE TABLE `vista_estadisticas_dashboard` (
	`pendientes` BIGINT NULL,
	`confirmados` BIGINT NULL,
	`ingresos_mes` DECIMAL(32,2) NULL,
	`total_clientes` BIGINT NULL
) ENGINE=MyISAM;

-- Volcando estructura para vista skycloud_floreselnath.vista_pedidos_completos
-- Creando tabla temporal para superar errores de dependencia de VIEW
CREATE TABLE `vista_pedidos_completos` (
	`id` INT NOT NULL,
	`numero_pedido` VARCHAR(1) NOT NULL COLLATE 'utf8mb4_0900_ai_ci',
	`nombre_cliente` VARCHAR(1) NOT NULL COLLATE 'utf8mb4_0900_ai_ci',
	`email_cliente` VARCHAR(1) NOT NULL COLLATE 'utf8mb4_0900_ai_ci',
	`telefono_cliente` VARCHAR(1) NOT NULL COLLATE 'utf8mb4_0900_ai_ci',
	`tipo_entrega` ENUM('retiro','domicilio') NOT NULL COLLATE 'utf8mb4_0900_ai_ci',
	`region_id` INT NULL,
	`comuna_id` INT NULL,
	`direccion_entrega` TEXT NULL COLLATE 'utf8mb4_0900_ai_ci',
	`ciudad` VARCHAR(1) NULL COLLATE 'utf8mb4_0900_ai_ci',
	`codigo_postal` VARCHAR(1) NULL COLLATE 'utf8mb4_0900_ai_ci',
	`costo_envio` DECIMAL(10,2) NULL,
	`subtotal` DECIMAL(10,2) NOT NULL,
	`total` DECIMAL(10,2) NOT NULL,
	`estado` ENUM('pendiente','confirmado','preparando','enviado','entregado','cancelado') NULL COLLATE 'utf8mb4_0900_ai_ci',
	`metodo_pago` VARCHAR(1) NULL COLLATE 'utf8mb4_0900_ai_ci',
	`estado_pago` ENUM('pendiente','aprobado','rechazado') NULL COLLATE 'utf8mb4_0900_ai_ci',
	`mercadopago_id` VARCHAR(1) NULL COLLATE 'utf8mb4_0900_ai_ci',
	`notas` TEXT NULL COLLATE 'utf8mb4_0900_ai_ci',
	`fecha_pedido` TIMESTAMP NULL,
	`fecha_actualizacion` TIMESTAMP NULL,
	`region_nombre` VARCHAR(1) NULL COLLATE 'utf8mb4_0900_ai_ci',
	`comuna_nombre` VARCHAR(1) NULL COLLATE 'utf8mb4_0900_ai_ci',
	`total_items` BIGINT NOT NULL,
	`total_productos` DECIMAL(32,0) NULL
) ENGINE=MyISAM;

-- Volcando estructura para procedimiento skycloud_floreselnath.sp_actualizar_estado_pago
DELIMITER //
CREATE PROCEDURE `sp_actualizar_estado_pago`(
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
END//
DELIMITER ;

-- Volcando estructura para procedimiento skycloud_floreselnath.sp_actualizar_estado_pedido
DELIMITER //
CREATE PROCEDURE `sp_actualizar_estado_pedido`(
    IN p_pedido_id INT,
    IN p_nuevo_estado VARCHAR(50)
)
BEGIN
    UPDATE pedidos
    SET estado = p_nuevo_estado,
        fecha_actualizacion = CURRENT_TIMESTAMP
    WHERE id = p_pedido_id;
END//
DELIMITER ;

-- Volcando estructura para procedimiento skycloud_floreselnath.sp_admin_dashboard_estadisticas
DELIMITER //
CREATE PROCEDURE `sp_admin_dashboard_estadisticas`()
BEGIN
    SELECT * FROM vista_estadisticas_dashboard;
END//
DELIMITER ;

-- Volcando estructura para procedimiento skycloud_floreselnath.sp_admin_metodos_pago
DELIMITER //
CREATE PROCEDURE `sp_admin_metodos_pago`()
BEGIN
    SELECT
        metodo_pago,
        COUNT(*) as cantidad,
        SUM(total) as total
    FROM pedidos
    WHERE fecha_pedido >= DATE_SUB(CURRENT_DATE(), INTERVAL 30 DAY)
    AND estado != 'cancelado'
    GROUP BY metodo_pago;
END//
DELIMITER ;

-- Volcando estructura para procedimiento skycloud_floreselnath.sp_admin_obtener_detalle_pedido
DELIMITER //
CREATE PROCEDURE `sp_admin_obtener_detalle_pedido`(IN p_pedido_id INT)
BEGIN
    -- Información del pedido
    SELECT * FROM vista_pedidos_completos WHERE id = p_pedido_id;

    -- Items del pedido
    SELECT * FROM detalle_pedidos WHERE pedido_id = p_pedido_id;
END//
DELIMITER ;

-- Volcando estructura para procedimiento skycloud_floreselnath.sp_admin_obtener_pedidos
DELIMITER //
CREATE PROCEDURE `sp_admin_obtener_pedidos`(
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
END//
DELIMITER ;

-- Volcando estructura para procedimiento skycloud_floreselnath.sp_admin_pedidos_recientes
DELIMITER //
CREATE PROCEDURE `sp_admin_pedidos_recientes`()
BEGIN
    SELECT
        id, numero_pedido, nombre_cliente, total, estado, fecha_pedido
    FROM pedidos
    ORDER BY fecha_pedido DESC
    LIMIT 10;
END//
DELIMITER ;

-- Volcando estructura para procedimiento skycloud_floreselnath.sp_admin_productos_vendidos
DELIMITER //
CREATE PROCEDURE `sp_admin_productos_vendidos`()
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
END//
DELIMITER ;

-- Volcando estructura para procedimiento skycloud_floreselnath.sp_agregar_item_pedido
DELIMITER //
CREATE PROCEDURE `sp_agregar_item_pedido`(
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
END//
DELIMITER ;

-- Volcando estructura para procedimiento skycloud_floreselnath.sp_crear_pedido
DELIMITER //
CREATE PROCEDURE `sp_crear_pedido`(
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
END//
DELIMITER ;

-- Volcando estructura para procedimiento skycloud_floreselnath.sp_estadisticas_clientes
DELIMITER //
CREATE PROCEDURE `sp_estadisticas_clientes`()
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
END//
DELIMITER ;

-- Volcando estructura para procedimiento skycloud_floreselnath.sp_obtener_clientes
DELIMITER //
CREATE PROCEDURE `sp_obtener_clientes`(IN p_busqueda VARCHAR(255))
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
END//
DELIMITER ;

-- Volcando estructura para procedimiento skycloud_floreselnath.sp_obtener_comunas_por_region
DELIMITER //
CREATE PROCEDURE `sp_obtener_comunas_por_region`(IN p_region_id INT)
BEGIN
    SELECT id, nombre
    FROM comunas
    WHERE region_id = p_region_id
    ORDER BY nombre;
END//
DELIMITER ;

-- Volcando estructura para procedimiento skycloud_floreselnath.sp_obtener_configuracion
DELIMITER //
CREATE PROCEDURE `sp_obtener_configuracion`()
BEGIN
    SELECT clave, valor FROM configuracion;
END//
DELIMITER ;

-- Volcando estructura para procedimiento skycloud_floreselnath.sp_obtener_config_valor
DELIMITER //
CREATE PROCEDURE `sp_obtener_config_valor`(IN p_clave VARCHAR(100))
BEGIN
    SELECT valor FROM configuracion WHERE clave = p_clave;
END//
DELIMITER ;

-- Volcando estructura para procedimiento skycloud_floreselnath.sp_obtener_items_pedido
DELIMITER //
CREATE PROCEDURE `sp_obtener_items_pedido`(IN p_pedido_id INT)
BEGIN
    SELECT * FROM detalle_pedidos WHERE pedido_id = p_pedido_id;
END//
DELIMITER ;

-- Volcando estructura para procedimiento skycloud_floreselnath.sp_obtener_pedido_por_numero
DELIMITER //
CREATE PROCEDURE `sp_obtener_pedido_por_numero`(IN p_numero_pedido VARCHAR(20))
BEGIN
    SELECT * FROM vista_pedidos_completos WHERE numero_pedido = p_numero_pedido;
END//
DELIMITER ;

-- Volcando estructura para procedimiento skycloud_floreselnath.sp_obtener_productos
DELIMITER //
CREATE PROCEDURE `sp_obtener_productos`()
BEGIN
    SELECT * FROM productos WHERE activo = 1 ORDER BY fecha_creacion DESC;
END//
DELIMITER ;

-- Volcando estructura para procedimiento skycloud_floreselnath.sp_obtener_producto_por_id
DELIMITER //
CREATE PROCEDURE `sp_obtener_producto_por_id`(IN p_id INT)
BEGIN
    SELECT * FROM productos WHERE id = p_id;
END//
DELIMITER ;

-- Volcando estructura para procedimiento skycloud_floreselnath.sp_obtener_regiones
DELIMITER //
CREATE PROCEDURE `sp_obtener_regiones`()
BEGIN
    SELECT id, nombre, numero_romano, codigo
    FROM regiones
    ORDER BY nombre;
END//
DELIMITER ;

-- Volcando estructura para procedimiento skycloud_floreselnath.sp_reporte_detalle_ventas
DELIMITER //
CREATE PROCEDURE `sp_reporte_detalle_ventas`(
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
END//
DELIMITER ;

-- Volcando estructura para procedimiento skycloud_floreselnath.sp_reporte_metodos_pago
DELIMITER //
CREATE PROCEDURE `sp_reporte_metodos_pago`(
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
END//
DELIMITER ;

-- Volcando estructura para procedimiento skycloud_floreselnath.sp_reporte_productos_vendidos
DELIMITER //
CREATE PROCEDURE `sp_reporte_productos_vendidos`(
    IN p_fecha_desde DATE,
    IN p_fecha_hasta DATE
)
BEGIN
    SELECT COALESCE(SUM(dp.cantidad), 0) as total
    FROM detalle_pedidos dp
    INNER JOIN pedidos p ON dp.pedido_id = p.id
    WHERE DATE(p.fecha_pedido) BETWEEN p_fecha_desde AND p_fecha_hasta
    AND p.estado != 'cancelado';
END//
DELIMITER ;

-- Volcando estructura para procedimiento skycloud_floreselnath.sp_reporte_resumen_ventas
DELIMITER //
CREATE PROCEDURE `sp_reporte_resumen_ventas`(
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
END//
DELIMITER ;

-- Volcando estructura para procedimiento skycloud_floreselnath.sp_reporte_top_productos
DELIMITER //
CREATE PROCEDURE `sp_reporte_top_productos`(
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
END//
DELIMITER ;

-- Volcando estructura para procedimiento skycloud_floreselnath.sp_reporte_ventas_diarias
DELIMITER //
CREATE PROCEDURE `sp_reporte_ventas_diarias`(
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
END//
DELIMITER ;

-- Volcando estructura para disparador skycloud_floreselnath.tr_actualizar_stock_pedido
SET @OLDTMP_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION';
DELIMITER //
CREATE TRIGGER `tr_actualizar_stock_pedido` AFTER INSERT ON `detalle_pedidos` FOR EACH ROW BEGIN
    UPDATE productos
    SET stock = stock - NEW.cantidad
    WHERE id = NEW.producto_id
    AND stock >= NEW.cantidad;
END//
DELIMITER ;
SET SQL_MODE=@OLDTMP_SQL_MODE;

-- Volcando estructura para disparador skycloud_floreselnath.tr_pedido_fecha_actualizacion
SET @OLDTMP_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION';
DELIMITER //
CREATE TRIGGER `tr_pedido_fecha_actualizacion` BEFORE UPDATE ON `pedidos` FOR EACH ROW BEGIN
    SET NEW.fecha_actualizacion = CURRENT_TIMESTAMP;
END//
DELIMITER ;
SET SQL_MODE=@OLDTMP_SQL_MODE;

-- Eliminando tabla temporal y crear estructura final de VIEW
DROP TABLE IF EXISTS `vista_estadisticas_dashboard`;
CREATE ALGORITHM=UNDEFINED SQL SECURITY DEFINER VIEW `vista_estadisticas_dashboard` AS select (select count(0) from `pedidos` where (`pedidos`.`estado` = 'pendiente')) AS `pendientes`,(select count(0) from `pedidos` where (`pedidos`.`estado` = 'confirmado')) AS `confirmados`,(select coalesce(sum(`pedidos`.`total`),0) from `pedidos` where ((month(`pedidos`.`fecha_pedido`) = month(curdate())) and (year(`pedidos`.`fecha_pedido`) = year(curdate())) and (`pedidos`.`estado` <> 'cancelado'))) AS `ingresos_mes`,(select count(distinct `pedidos`.`email_cliente`) from `pedidos`) AS `total_clientes`
;

-- Eliminando tabla temporal y crear estructura final de VIEW
DROP TABLE IF EXISTS `vista_pedidos_completos`;
CREATE ALGORITHM=UNDEFINED SQL SECURITY DEFINER VIEW `vista_pedidos_completos` AS select `p`.`id` AS `id`,`p`.`numero_pedido` AS `numero_pedido`,`p`.`nombre_cliente` AS `nombre_cliente`,`p`.`email_cliente` AS `email_cliente`,`p`.`telefono_cliente` AS `telefono_cliente`,`p`.`tipo_entrega` AS `tipo_entrega`,`p`.`region_id` AS `region_id`,`p`.`comuna_id` AS `comuna_id`,`p`.`direccion_entrega` AS `direccion_entrega`,`p`.`ciudad` AS `ciudad`,`p`.`codigo_postal` AS `codigo_postal`,`p`.`costo_envio` AS `costo_envio`,`p`.`subtotal` AS `subtotal`,`p`.`total` AS `total`,`p`.`estado` AS `estado`,`p`.`metodo_pago` AS `metodo_pago`,`p`.`estado_pago` AS `estado_pago`,`p`.`mercadopago_id` AS `mercadopago_id`,`p`.`notas` AS `notas`,`p`.`fecha_pedido` AS `fecha_pedido`,`p`.`fecha_actualizacion` AS `fecha_actualizacion`,`r`.`nombre` AS `region_nombre`,`c`.`nombre` AS `comuna_nombre`,count(distinct `dp`.`id`) AS `total_items`,sum(`dp`.`cantidad`) AS `total_productos` from (((`pedidos` `p` left join `regiones` `r` on((`p`.`region_id` = `r`.`id`))) left join `comunas` `c` on((`p`.`comuna_id` = `c`.`id`))) left join `detalle_pedidos` `dp` on((`p`.`id` = `dp`.`pedido_id`))) group by `p`.`id`
;

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
