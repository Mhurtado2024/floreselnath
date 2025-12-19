<?php
require_once 'config/database.php';

try {
    $pdo = getDBConnection();

    // Crear tabla terapias
    $sql = "CREATE TABLE IF NOT EXISTS terapias (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nombre VARCHAR(100) NOT NULL,
        descripcion TEXT NOT NULL,
        precio DECIMAL(10,2) NOT NULL,
        duracion VARCHAR(50) NOT NULL,
        modalidad VARCHAR(200) NOT NULL,
        imagen VARCHAR(255) NOT NULL,
        slug VARCHAR(100) NOT NULL,
        activo TINYINT(1) DEFAULT 1,
        fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

    $pdo->exec($sql);
    echo "Tabla 'terapias' creada exitosamente.<br>";

    // Verificar si ya existen terapias
    $stmt = $pdo->query("SELECT COUNT(*) FROM terapias");
    $count = $stmt->fetchColumn();

    if ($count == 0) {
        // Insertar las 4 terapias
        $terapias = [
            [
                'nombre' => 'Cruz de Ankh',
                'descripcion' => 'La terapia de Cruz de Ankh es una técnica ancestral egipcia que trabaja con la energía vital. Esta sesión te ayudará a equilibrar tus centros energéticos, liberando bloqueos y armonizando cuerpo, mente y espíritu.',
                'precio' => 25000,
                'duracion' => '1 hora',
                'modalidad' => 'Presencial o a distancia (coordinación previa)',
                'imagen' => 'img/carrusel/cruz de ankh.png',
                'slug' => 'cruz-de-ankh'
            ],
            [
                'nombre' => 'Biomagnetismo',
                'descripcion' => 'El biomagnetismo es una terapia que utiliza imanes de mediana intensidad para equilibrar el pH del organismo, ayudando a eliminar virus, bacterias, hongos y parásitos. Ideal para fortalecer el sistema inmunológico y recuperar la salud.',
                'precio' => 25000,
                'duracion' => '1 hora',
                'modalidad' => 'Presencial o a distancia (coordinación previa)',
                'imagen' => 'img/carrusel/biomagnetismo.png',
                'slug' => 'biomagnetismo'
            ],
            [
                'nombre' => 'Reiki',
                'descripcion' => 'El Reiki es una técnica japonesa de sanación energética que canaliza la energía universal a través de las manos. Esta sesión te brindará relajación profunda, reducción del estrés y activación de los procesos naturales de sanación del cuerpo.',
                'precio' => 25000,
                'duracion' => '1 hora',
                'modalidad' => 'Presencial o a distancia (coordinación previa)',
                'imagen' => 'img/carrusel/reiki.png',
                'slug' => 'reiki'
            ],
            [
                'nombre' => 'Tameana',
                'descripcion' => 'Tameana es una técnica de sanación energética que combina geometría sagrada, sonidos y colores para activar y equilibrar los chakras. Esta terapia te ayudará a liberar patrones limitantes y conectar con tu esencia divina.',
                'precio' => 25000,
                'duracion' => '1 hora',
                'modalidad' => 'Presencial o a distancia (coordinación previa)',
                'imagen' => 'img/carrusel/tameana.png',
                'slug' => 'tameana'
            ]
        ];

        $stmt = $pdo->prepare("INSERT INTO terapias (nombre, descripcion, precio, duracion, modalidad, imagen, slug)
                               VALUES (:nombre, :descripcion, :precio, :duracion, :modalidad, :imagen, :slug)");

        foreach ($terapias as $terapia) {
            $stmt->execute($terapia);
            echo "Terapia '{$terapia['nombre']}' insertada exitosamente.<br>";
        }

        echo "<br><strong>¡Todas las terapias han sido agregadas exitosamente!</strong><br>";
    } else {
        echo "<br>La tabla ya contiene {$count} terapia(s). No se insertaron nuevos registros.<br>";
    }

    echo "<br><a href='servicios.php'>Ver Servicios</a>";

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
