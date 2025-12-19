-- ============================================================
-- Script SQL para Base de Datos en PRODUCCIÓN
-- Flores Elnath - floreselnath.cl
-- Base de datos: skycloud_floreselnath
-- ============================================================

-- NOTA: Este script crea todas las tablas necesarias para la aplicación
-- Ejecutar este script en phpMyAdmin o MySQL Workbench en el servidor de producción

USE skycloud_floreselnath;

-- ============================================================
-- CREAR TABLAS
-- ============================================================

-- Tabla de productos
CREATE TABLE IF NOT EXISTS productos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(255) NOT NULL,
    descripcion TEXT,
    imagen VARCHAR(255),
    categoria VARCHAR(100),
    precio_1 DECIMAL(10,2) NOT NULL,
    precio_2 DECIMAL(10,2),
    precio_3 DECIMAL(10,2),
    cantidad_1 INT DEFAULT 1,
    cantidad_2 INT DEFAULT 2,
    cantidad_3 INT DEFAULT 3,
    stock INT DEFAULT 100,
    activo TINYINT(1) DEFAULT 1,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    fecha_actualizacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_categoria (categoria),
    INDEX idx_activo (activo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla de terapias (servicios)
CREATE TABLE IF NOT EXISTS terapias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    descripcion TEXT NOT NULL,
    precio DECIMAL(10,2) NOT NULL,
    duracion VARCHAR(50) NOT NULL,
    modalidad VARCHAR(200) NOT NULL,
    imagen VARCHAR(255) NOT NULL,
    slug VARCHAR(100) NOT NULL,
    activo TINYINT(1) DEFAULT 1,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_slug (slug),
    INDEX idx_activo (activo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla de pedidos (incluye pedidos de productos y reservas de terapias)
CREATE TABLE IF NOT EXISTS pedidos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    numero_pedido VARCHAR(20) UNIQUE NOT NULL,
    nombre_cliente VARCHAR(255) NOT NULL,
    email_cliente VARCHAR(255) NOT NULL,
    telefono_cliente VARCHAR(50) NOT NULL,
    tipo_entrega ENUM('retiro', 'domicilio') NOT NULL,
    direccion_entrega TEXT,
    ciudad VARCHAR(100),
    codigo_postal VARCHAR(20),
    costo_envio DECIMAL(10,2) DEFAULT 0,
    subtotal DECIMAL(10,2) NOT NULL,
    total DECIMAL(10,2) NOT NULL,
    estado ENUM('pendiente', 'confirmado', 'preparando', 'enviado', 'entregado', 'cancelado') DEFAULT 'pendiente',
    metodo_pago VARCHAR(50) DEFAULT 'mercadopago',
    estado_pago ENUM('pendiente', 'aprobado', 'rechazado') DEFAULT 'pendiente',
    mercadopago_id VARCHAR(100),
    notas TEXT,
    fecha_pedido TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    fecha_actualizacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_numero_pedido (numero_pedido),
    INDEX idx_estado (estado),
    INDEX idx_estado_pago (estado_pago),
    INDEX idx_fecha_pedido (fecha_pedido)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla de detalle de pedidos
CREATE TABLE IF NOT EXISTS detalle_pedidos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pedido_id INT NOT NULL,
    producto_id INT NOT NULL,
    nombre_producto VARCHAR(255) NOT NULL,
    cantidad INT NOT NULL,
    precio_unitario DECIMAL(10,2) NOT NULL,
    subtotal DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (pedido_id) REFERENCES pedidos(id) ON DELETE CASCADE,
    FOREIGN KEY (producto_id) REFERENCES productos(id),
    INDEX idx_pedido_id (pedido_id),
    INDEX idx_producto_id (producto_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla de configuración del sistema
CREATE TABLE IF NOT EXISTS configuracion (
    id INT AUTO_INCREMENT PRIMARY KEY,
    clave VARCHAR(100) UNIQUE NOT NULL,
    valor TEXT,
    descripcion VARCHAR(255),
    fecha_actualizacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_clave (clave)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- INSERTAR DATOS INICIALES
-- ============================================================

-- Productos de Flores de Bach y Cremas
INSERT INTO productos (nombre, descripcion, imagen, categoria, precio_1, precio_2, precio_3, cantidad_1, cantidad_2, cantidad_3) VALUES
('Flores de Bach Uso General', 'Flores de Bach para uso general. Formulación personalizada según tus necesidades emocionales.', 'img/productos/flores-bach-general.jpg', 'Flores de Bach', 10000, 15000, 20000, 1, 2, 3),
('Flores de Bach Según Sello Astrológico', 'Flores de Bach específicamente seleccionadas según tu sello astrológico para trabajar aspectos personales profundos.', 'img/productos/flores-bach-astrologico.png', 'Flores de Bach', 10000, 15000, 20000, 1, 2, 3),
('Crema Corporal 100ml Base de Flores', 'Crema corporal de 100ml elaborada con base de flores de Bach. Hidratación profunda con beneficios emocionales.', 'img/productos/crema-corporal.png', 'Cremas', 10000, 15000, 20000, 1, 2, 3),
('Crema Facial 50ml Base de Flores', 'Crema facial de 50ml con base de flores de Bach. Cuidado facial natural con propiedades energéticas.', 'img/productos/crema-facial.png', 'Cremas', 10000, 15000, 20000, 1, 2, 3)
ON DUPLICATE KEY UPDATE nombre=nombre;

-- Terapias/Servicios
INSERT INTO terapias (nombre, descripcion, precio, duracion, modalidad, imagen, slug) VALUES
('Cruz de Ankh', 'La terapia de Cruz de Ankh es una técnica ancestral egipcia que trabaja con la energía vital. Esta sesión te ayudará a equilibrar tus centros energéticos, liberando bloqueos y armonizando cuerpo, mente y espíritu.', 25000, '1 hora', 'Presencial o a distancia (coordinación previa)', 'img/carrusel/cruz de ankh.png', 'cruz-de-ankh'),
('Biomagnetismo', 'El biomagnetismo es una terapia que utiliza imanes de mediana intensidad para equilibrar el pH del organismo, ayudando a eliminar virus, bacterias, hongos y parásitos. Ideal para fortalecer el sistema inmunológico y recuperar la salud.', 25000, '1 hora', 'Presencial o a distancia (coordinación previa)', 'img/carrusel/biomagnetismo.png', 'biomagnetismo'),
('Reiki', 'El Reiki es una técnica japonesa de sanación energética que canaliza la energía universal a través de las manos. Esta sesión te brindará relajación profunda, reducción del estrés y activación de los procesos naturales de sanación del cuerpo.', 25000, '1 hora', 'Presencial o a distancia (coordinación previa)', 'img/carrusel/reiki.png', 'reiki'),
('Tameana', 'Tameana es una técnica de sanación energética que combina geometría sagrada, sonidos y colores para activar y equilibrar los chakras. Esta terapia te ayudará a liberar patrones limitantes y conectar con tu esencia divina.', 25000, '1 hora', 'Presencial o a distancia (coordinación previa)', 'img/carrusel/tameana.png', 'tameana')
ON DUPLICATE KEY UPDATE nombre=nombre;

-- Configuración del sistema
INSERT INTO configuracion (clave, valor, descripcion) VALUES
('costo_envio_base', '5000', 'Costo base de envío a domicilio'),
('costo_envio_por_km', '500', 'Costo adicional por kilómetro'),
('envio_gratis_desde', '50000', 'Monto mínimo para envío gratis'),
('mercadopago_public_key', '', 'Mercado Pago Public Key - CONFIGURAR'),
('mercadopago_access_token', '', 'Mercado Pago Access Token - CONFIGURAR'),
('mercadopago_activo', '0', 'Activar/desactivar Mercado Pago (1 = activo, 0 = inactivo)'),
('email_notificaciones', 'ventas@floreselnath.cl', 'Email para recibir notificaciones de pedidos'),
('punto_retiro_direccion', 'Dirección del punto de retiro', 'Dirección para retiro en punto - CONFIGURAR'),
('punto_retiro_horario', 'Lunes a Viernes 9:00 - 18:00', 'Horario de atención para retiro - CONFIGURAR')
ON DUPLICATE KEY UPDATE descripcion=descripcion;

-- ============================================================
-- FIN DEL SCRIPT
-- ============================================================

-- NOTAS IMPORTANTES:
-- 1. Después de ejecutar este script, configurar las credenciales de Mercado Pago en la tabla 'configuracion'
-- 2. Actualizar la dirección y horario del punto de retiro en la tabla 'configuracion'
-- 3. Verificar que todas las imágenes estén correctamente subidas al servidor
-- 4. Asegurarse de que el certificado SSL esté activo para floreselnath.cl (https)
-- 5. Verificar que los permisos de archivos y carpetas sean correctos en el servidor

-- Para activar Mercado Pago, ejecutar:
-- UPDATE configuracion SET valor = '1' WHERE clave = 'mercadopago_activo';

-- Para configurar las credenciales de Mercado Pago, ejecutar:
-- UPDATE configuracion SET valor = 'TU_PUBLIC_KEY' WHERE clave = 'mercadopago_public_key';
-- UPDATE configuracion SET valor = 'TU_ACCESS_TOKEN' WHERE clave = 'mercadopago_access_token';
