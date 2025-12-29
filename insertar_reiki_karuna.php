<?php
/**
 * Script para insertar el taller de Reiki Karuna
 * Datos extraídos de talleres.php
 */

require_once 'config/database.php';

try {
    $pdo = getDBConnection();

    // Datos del taller Reiki Karuna
    $datos = [
        'nombre' => 'Reiki Karuna',
        'slug' => 'reiki-karuna',
        'emoji' => '🕉️',
        'subtitulo' => 'Reiki compasivo o del amor',
        'modalidad' => 'Presencial / Online - Personalizado',

        // ¿Qué es Reiki?
        'descripcion_que_es' => 'Es un sistema de sanación, auto sanación y reequilibrado bioenergético, mediante la transmisión de energía universal curativa a través de la imposición de manos.',

        // Significado
        'significado_rei' => 'es la energía universal, divina omnipresente en todo el universo.',
        'significado_ki' => 'fuerza vital, es la fuerza de naturaleza divina que posibilita la vida.',
        'significado_reiki' => 'energía universal vital, dirigida o guiada espiritualmente.',

        // Beneficios (JSON)
        'beneficios' => json_encode([
            'Sanación a nivel físico, emocional, mental y espiritual',
            'Nos ayuda a avanzar en nuestro camino de evolución',
            'Nos conecta con nuestra esencia luminosa de amor divino',
            'Sanación de heridas y traumas',
            'Sanación a nivel celular, logrando un buen equilibrio vital',
            'Elevación de nuestra vibración'
        ], JSON_UNESCAPED_UNICODE),

        // Niveles (JSON)
        'niveles' => json_encode([
            [
                'titulo' => '📘 Primer Nivel',
                'descripcion' => 'Se brindan conocimientos teóricos y propios de la vivencia de la compasión como acción. Se enseñan los primeros cuatro símbolos.'
            ],
            [
                'titulo' => '📗 Segundo Nivel',
                'descripcion' => 'Se brindan conocimientos teóricos hacia el amor universal. Se enseñan los siguientes 4 símbolos.'
            ],
            [
                'titulo' => '📕 Maestría',
                'descripcion' => 'Se enseñan las técnicas y métodos de sanación, se ven los símbolos correspondientes al nivel y como transferir esta enseñanza.'
            ]
        ], JSON_UNESCAPED_UNICODE),

        // Precios
        'precio_presencial' => 65000.00,
        'precio_online' => 60000.00,

        // Horarios
        'horario_presencial' => '🗓️ Sábados por la tarde previa coordinación<br>🕐 14:00 horas en adelante',
        'horario_online' => '💻 Días y horarios a coordinar',

        // Incluye (JSON)
        'incluye' => json_encode([
            '📒 Manual impreso anillado (presencial) / Digital (online)',
            '📜 Diploma de participación impreso (presencial) / Digital (online)'
        ], JSON_UNESCAPED_UNICODE),

        // Ubicación
        'ubicacion' => 'Calle Buenos Aires #1056, entre calle Thompson y Errázuriz, Quilpué, V región',
        'web' => 'https://www.terapiascomplementariaselnath.cl',

        // Imágenes del carrusel (JSON)
        'imagenes' => json_encode([
            'img/talleres/reiki/1000103034.png',
            'img/talleres/reiki/1000103056.png'
        ], JSON_UNESCAPED_UNICODE),

        'activo' => 1
    ];

    // Preparar la consulta
    $stmt = $pdo->prepare("
        INSERT INTO talleres (
            nombre, slug, emoji, subtitulo, modalidad,
            descripcion_que_es, significado_rei, significado_ki, significado_reiki,
            beneficios, niveles,
            precio_presencial, precio_online,
            horario_presencial, horario_online,
            incluye, ubicacion, web, imagenes, activo
        ) VALUES (
            :nombre, :slug, :emoji, :subtitulo, :modalidad,
            :descripcion_que_es, :significado_rei, :significado_ki, :significado_reiki,
            :beneficios, :niveles,
            :precio_presencial, :precio_online,
            :horario_presencial, :horario_online,
            :incluye, :ubicacion, :web, :imagenes, :activo
        )
    ");

    $stmt->execute($datos);

    echo "✅ Taller 'Reiki Karuna' insertado exitosamente con ID: " . $pdo->lastInsertId() . "\n";

} catch (Exception $e) {
    echo "❌ Error al insertar el taller: " . $e->getMessage() . "\n";
}
