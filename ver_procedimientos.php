<?php
/**
 * Script temporal para ver el código de los procedimientos almacenados
 * cuando no tienes privilegios SUPER en phpMyAdmin
 */

require_once 'config/database.php';

try {
    $pdo = getDBConnection();

    echo "<h1>Procedimientos Almacenados en skycloud_floreselnath</h1>";
    echo "<style>
        body { font-family: monospace; }
        .procedure { margin: 20px 0; padding: 10px; border: 1px solid #ccc; }
        .name { font-size: 18px; font-weight: bold; color: #0066cc; }
        .code { background: #f5f5f5; padding: 10px; white-space: pre-wrap; }
    </style>";

    // Obtener lista de procedimientos
    $stmt = $pdo->query("
        SELECT ROUTINE_NAME
        FROM information_schema.ROUTINES
        WHERE ROUTINE_SCHEMA = 'skycloud_floreselnath'
        AND ROUTINE_TYPE = 'PROCEDURE'
        ORDER BY ROUTINE_NAME
    ");

    $procedures = $stmt->fetchAll(PDO::FETCH_COLUMN);

    if (empty($procedures)) {
        echo "<p>No se encontraron procedimientos almacenados.</p>";
    } else {
        echo "<p>Total de procedimientos: " . count($procedures) . "</p>";

        foreach ($procedures as $procName) {
            echo "<div class='procedure'>";
            echo "<div class='name'>$procName</div>";

            try {
                // Intentar obtener el código del procedimiento
                $stmt = $pdo->query("SHOW CREATE PROCEDURE `skycloud_floreselnath`.`$procName`");
                $row = $stmt->fetch(PDO::FETCH_ASSOC);

                if ($row && isset($row['Create Procedure'])) {
                    echo "<div class='code'>" . htmlspecialchars($row['Create Procedure']) . "</div>";
                } else {
                    echo "<div class='code'>No se pudo obtener el código</div>";
                }
            } catch (PDOException $e) {
                echo "<div class='code' style='color: red;'>Error: " . htmlspecialchars($e->getMessage()) . "</div>";
            }

            echo "</div>";
        }
    }

} catch (Exception $e) {
    echo "<p style='color: red;'>Error de conexión: " . htmlspecialchars($e->getMessage()) . "</p>";
}
?>
