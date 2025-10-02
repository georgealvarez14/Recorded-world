<?php
require_once 'config_simple.php';

echo "Estructura de la tabla persona:\n";
$stmt = $pdo->query("DESCRIBE persona");
while($row = $stmt->fetch()) {
    echo $row['Field'] . ' - ' . $row['Type'] . "\n";
}

echo "\nDatos de ejemplo de persona:\n";
$stmt = $pdo->query("SELECT * FROM persona LIMIT 1");
while($row = $stmt->fetch()) {
    print_r($row);
}
?>
