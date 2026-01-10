<?php
require_once 'config/database.php';

$pdo = getDBConnection();
$stmt = $pdo->query('SELECT id, nombre FROM productos ORDER BY id DESC LIMIT 10');
$productos = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "<h3>Últimos 10 Productos:</h3>";
echo "<ul>";
foreach ($productos as $p) {
    echo "<li>ID: {$p['id']} - {$p['nombre']}</li>";
}
echo "</ul>";
?>
