-- Base de datos para Flores Elnath
-- Ejecutar este script en phpMyAdmin

CREATE DATABASE IF NOT EXISTS floreselnath CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE floreselnath;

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
    fecha_actualizacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabla de pedidos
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
    fecha_actualizacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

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
    FOREIGN KEY (producto_id) REFERENCES productos(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabla de configuración
CREATE TABLE IF NOT EXISTS configuracion (
    id INT AUTO_INCREMENT PRIMARY KEY,
    clave VARCHAR(100) UNIQUE NOT NULL,
    valor TEXT,
    descripcion VARCHAR(255),
    fecha_actualizacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insertar productos basados en las imágenes
INSERT INTO productos (nombre, descripcion, imagen, categoria, precio_1, precio_2, precio_3, cantidad_1, cantidad_2, cantidad_3) VALUES
('Flores de Bach Uso General', 'Flores de Bach para uso general. Formulación personalizada según tus necesidades emocionales.', 'img/productos/flores-bach-general.jpg', 'Flores de Bach', 10000, 15000, 20000, 1, 2, 3),
('Flores de Bach Según Sello Astrológico', 'Flores de Bach específicamente seleccionadas según tu sello astrológico para trabajar aspectos personales profundos.', 'img/productos/flores-bach-astrologico.jpg', 'Flores de Bach', 10000, 15000, 20000, 1, 2, 3),
('Crema Corporal 100ml Base de Flores', 'Crema corporal de 100ml elaborada con base de flores de Bach. Hidratación profunda con beneficios emocionales.', 'img/productos/crema-corporal.jpg', 'Cremas', 10000, 15000, 20000, 1, 2, 3),
('Crema Facial 50ml Base de Flores', 'Crema facial de 50ml con base de flores de Bach. Cuidado facial natural con propiedades energéticas.', 'img/productos/crema-facial.jpg', 'Cremas', 10000, 15000, 20000, 1, 2, 3);

-- Insertar configuración inicial
INSERT INTO configuracion (clave, valor, descripcion) VALUES
('costo_envio_base', '5000', 'Costo base de envío a domicilio'),
('costo_envio_por_km', '500', 'Costo adicional por kilómetro'),
('envio_gratis_desde', '50000', 'Monto mínimo para envío gratis'),
('mercadopago_public_key', '', 'Mercado Pago Public Key'),
('mercadopago_access_token', '', 'Mercado Pago Access Token'),
('mercadopago_activo', '0', 'Activar/desactivar Mercado Pago'),
('email_notificaciones', 'contacto@floreselnath.com', 'Email para recibir notificaciones de pedidos'),
('punto_retiro_direccion', 'Dirección del punto de retiro', 'Dirección para retiro en punto'),
('punto_retiro_horario', 'Lunes a Viernes 9:00 - 18:00', 'Horario de atención para retiro');
