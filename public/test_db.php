<?php
echo "<h1>Prueba de Conexión a Base de Datos</h1>";

try {
    // Intentar conectar a la base de datos
    $pdo = new PDO("mysql:host=localhost;dbname=registro;charset=utf8", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "<p style='color: green;'>✅ Conexión exitosa a la base de datos</p>";
    
    // Verificar si la base de datos existe
    $stmt = $pdo->query("SELECT DATABASE()");
    $db_name = $stmt->fetchColumn();
    echo "<p>Base de datos actual: <strong>$db_name</strong></p>";
    
    // Verificar tablas
    $stmt = $pdo->query("SHOW TABLES");
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    echo "<p>Tablas encontradas:</p>";
    echo "<ul>";
    foreach($tables as $table) {
        echo "<li>$table</li>";
    }
    echo "</ul>";
    
    // Verificar si la tabla persona existe y tiene datos
    if(in_array('persona', $tables)) {
        $stmt = $pdo->query("SELECT COUNT(*) FROM persona");
        $count = $stmt->fetchColumn();
        echo "<p>Registros en tabla 'persona': <strong>$count</strong></p>";
    }
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>❌ Error de conexión: " . $e->getMessage() . "</p>";
    
    // Sugerencias de solución
    echo "<h3>Posibles soluciones:</h3>";
    echo "<ul>";
    echo "<li>Verifica que XAMPP esté funcionando</li>";
    echo "<li>Verifica que MySQL esté iniciado</li>";
    echo "<li>Verifica que la base de datos 'registro' exista</li>";
    echo "<li>Verifica las credenciales (usuario: root, contraseña: vacía)</li>";
    echo "</ul>";
}
?>
