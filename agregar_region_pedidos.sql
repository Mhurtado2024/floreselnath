-- Actualizar tabla de pedidos para usar regiones y comunas de la base de datos
-- Ejecutar este script DESPUÉS de ejecutar regiones_comunas_chile.sql

USE floreselnath;

-- Agregar columnas para región_id y comuna_id
ALTER TABLE pedidos
ADD COLUMN region_id INT AFTER tipo_entrega,
ADD COLUMN comuna_id INT AFTER region_id,
ADD FOREIGN KEY (region_id) REFERENCES regiones(id),
ADD FOREIGN KEY (comuna_id) REFERENCES comunas(id);

-- Nota: El campo 'ciudad' existente se mantendrá por compatibilidad con pedidos antiguos
-- pero los nuevos pedidos usarán comuna_id
