-- ============================================
-- Agregar columna para videos de Instagram en testimonios
-- Flores Elnath
-- ============================================

-- Agregar columna para URL de video (Instagram, YouTube, etc.)
ALTER TABLE `testimonios`
ADD COLUMN `video_url` varchar(500) DEFAULT NULL AFTER `testimonio`,
ADD COLUMN `tipo_testimonio` enum('texto','video','texto_video') DEFAULT 'texto' AFTER `video_url`;

-- ============================================
-- Notas:
-- - video_url: URL del video de Instagram, YouTube, etc.
-- - tipo_testimonio:
--   * 'texto' = solo texto
--   * 'video' = solo video
--   * 'texto_video' = texto + video
-- ============================================

-- Ejemplo de cómo insertar un testimonio con video de Instagram:
-- INSERT INTO testimonios (nombre, testimonio, video_url, tipo_testimonio, aprobado)
-- VALUES ('Ana María', 'Excelente terapia!', 'https://www.instagram.com/p/ABC123/', 'texto_video', 1);
