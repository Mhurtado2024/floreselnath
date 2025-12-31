<?php
/**
 * Funciones para gestión de cupones de descuento
 */

require_once __DIR__ . '/database.php';

/**
 * Genera un código de cupón único
 */
function generarCodigoCupon($prefijo = 'ELNATH') {
    $codigo = $prefijo . strtoupper(bin2hex(random_bytes(4)));
    return $codigo;
}

/**
 * Crea un cupón de bienvenida para un usuario nuevo
 */
function crearCuponBienvenida($user_id) {
    try {
        $pdo = getDBConnection();

        // Generar código único
        do {
            $codigo = generarCodigoCupon('BIENVENIDA');
            $stmt = $pdo->prepare("SELECT id FROM cupones WHERE codigo = ?");
            $stmt->execute([$codigo]);
        } while ($stmt->fetch());

        // Fecha de expiración: 30 días desde ahora
        $fecha_expiracion = date('Y-m-d H:i:s', strtotime('+30 days'));

        // Crear cupón
        $stmt = $pdo->prepare("
            INSERT INTO cupones (
                codigo, user_id, tipo, descuento_porcentaje,
                fecha_expiracion, activo
            ) VALUES (?, ?, 'registro', 10.00, ?, 1)
        ");

        $stmt->execute([$codigo, $user_id, $fecha_expiracion]);

        return [
            'codigo' => $codigo,
            'descuento' => 10,
            'fecha_expiracion' => $fecha_expiracion
        ];
    } catch (Exception $e) {
        error_log("Error al crear cupón de bienvenida: " . $e->getMessage());
        return false;
    }
}

/**
 * Obtiene cupones activos de un usuario
 */
function obtenerCuponesUsuario($user_id) {
    try {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("
            SELECT * FROM cupones
            WHERE user_id = ?
            AND activo = 1
            AND usado = 0
            AND fecha_expiracion > NOW()
            ORDER BY fecha_expiracion ASC
        ");
        $stmt->execute([$user_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        error_log("Error al obtener cupones: " . $e->getMessage());
        return [];
    }
}

/**
 * Valida y aplica un cupón
 */
function validarCupon($codigo, $user_id) {
    try {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("
            SELECT * FROM cupones
            WHERE codigo = ?
            AND user_id = ?
            AND activo = 1
            AND usado = 0
            AND fecha_expiracion > NOW()
            LIMIT 1
        ");
        $stmt->execute([$codigo, $user_id]);
        $cupon = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($cupon) {
            return [
                'valido' => true,
                'descuento' => (float)$cupon['descuento_porcentaje'],
                'cupon_id' => $cupon['id']
            ];
        }

        return ['valido' => false, 'error' => 'Cupón inválido o expirado'];
    } catch (Exception $e) {
        error_log("Error al validar cupón: " . $e->getMessage());
        return ['valido' => false, 'error' => 'Error al validar cupón'];
    }
}

/**
 * Marca un cupón como usado
 */
function usarCupon($cupon_id, $pedido_id = null) {
    try {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("
            UPDATE cupones
            SET usado = 1, fecha_uso = NOW(), pedido_id = ?
            WHERE id = ? AND usado = 0
        ");
        return $stmt->execute([$pedido_id, $cupon_id]);
    } catch (Exception $e) {
        error_log("Error al marcar cupón como usado: " . $e->getMessage());
        return false;
    }
}

/**
 * Obtiene cupones que necesitan recordatorio
 */
function obtenerCuponesParaRecordatorio($dias) {
    try {
        $pdo = getDBConnection();

        $campo_recordatorio = "recordatorio_{$dias}_dias";
        $fecha_limite = date('Y-m-d H:i:s', strtotime("+{$dias} days"));

        $stmt = $pdo->prepare("
            SELECT c.*, u.nombre, u.email
            FROM cupones c
            INNER JOIN usuarios u ON c.user_id = u.id
            WHERE c.activo = 1
            AND c.usado = 0
            AND c.$campo_recordatorio = 0
            AND c.fecha_expiracion <= ?
            AND c.fecha_expiracion > NOW()
            AND u.activo = 1
        ");
        $stmt->execute([$fecha_limite]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        error_log("Error al obtener cupones para recordatorio: " . $e->getMessage());
        return [];
    }
}

/**
 * Marca recordatorio como enviado
 */
function marcarRecordatorioEnviado($cupon_id, $dias) {
    try {
        $pdo = getDBConnection();
        $campo_recordatorio = "recordatorio_{$dias}_dias";

        $stmt = $pdo->prepare("
            UPDATE cupones
            SET $campo_recordatorio = 1
            WHERE id = ?
        ");
        return $stmt->execute([$cupon_id]);
    } catch (Exception $e) {
        error_log("Error al marcar recordatorio: " . $e->getMessage());
        return false;
    }
}

/**
 * Desactiva cupones expirados
 */
function desactivarCuponesExpirados() {
    try {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("
            UPDATE cupones
            SET activo = 0
            WHERE fecha_expiracion < NOW()
            AND activo = 1
            AND usado = 0
        ");
        $stmt->execute();
        return $stmt->rowCount();
    } catch (Exception $e) {
        error_log("Error al desactivar cupones expirados: " . $e->getMessage());
        return 0;
    }
}
?>
