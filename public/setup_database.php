<?php
echo "<h1>🔧 Configuración de Base de Datos</h1>";

try {
    // Conectar a MySQL sin especificar base de datos
    $pdo = new PDO("mysql:host=localhost;charset=utf8", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "<p style='color: green;'>✅ Conexión exitosa a MySQL</p>";
    
    // Verificar si la base de datos 'registro' existe
    $stmt = $pdo->query("SHOW DATABASES LIKE 'registro'");
    $db_exists = $stmt->fetch();
    
    if (!$db_exists) {
        echo "<p style='color: orange;'>⚠️ La base de datos 'registro' no existe. Creándola...</p>";
        
        // Crear la base de datos
        $pdo->exec("CREATE DATABASE IF NOT EXISTS registro CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci");
        echo "<p style='color: green;'>✅ Base de datos 'registro' creada exitosamente</p>";
        
        // Seleccionar la base de datos
        $pdo->exec("USE registro");
        
        // Leer y ejecutar el archivo SQL
        $sql_file = '../registro.sql';
        if (file_exists($sql_file)) {
            echo "<p>📖 Leyendo archivo SQL...</p>";
            
            $sql_content = file_get_contents($sql_file);
            
            // Dividir el SQL en consultas individuales
            $queries = explode(';', $sql_content);
            
            $success_count = 0;
            $error_count = 0;
            
            foreach ($queries as $query) {
                $query = trim($query);
                if (!empty($query) && !preg_match('/^--/', $query)) {
                    try {
                        $pdo->exec($query);
                        $success_count++;
                    } catch (PDOException $e) {
                        $error_count++;
                        echo "<p style='color: red;'>❌ Error en consulta: " . $e->getMessage() . "</p>";
                    }
                }
            }
            
            echo "<p style='color: green;'>✅ Consultas ejecutadas: $success_count exitosas, $error_count con errores</p>";
            
        } else {
            echo "<p style='color: red;'>❌ No se encontró el archivo registro.sql</p>";
        }
        
    } else {
        echo "<p style='color: green;'>✅ La base de datos 'registro' ya existe</p>";
        
        // Seleccionar la base de datos
        $pdo->exec("USE registro");
        
        // Verificar tablas
        $stmt = $pdo->query("SHOW TABLES");
        $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
        
        echo "<p>📊 Tablas encontradas:</p>";
        echo "<ul>";
        foreach($tables as $table) {
            echo "<li>$table</li>";
        }
        echo "</ul>";
        
        // Verificar datos en tabla persona
        if(in_array('persona', $tables)) {
            $stmt = $pdo->query("SELECT COUNT(*) FROM persona");
            $count = $stmt->fetchColumn();
            echo "<p>👥 Registros en tabla 'persona': <strong>$count</strong></p>";
        }
    }
    
    echo "<hr>";
    echo "<h3>🎯 Próximos pasos:</h3>";
    echo "<ul>";
    echo "<li><a href='index_simple.php'>🏠 Ir al Panel Principal</a></li>";
    echo "<li><a href='test_db.php'>🧪 Probar Conexión a BD</a></li>";
    echo "<li><a href='index.php?accion=inicio'>🚀 Ir a la Aplicación</a></li>";
    echo "</ul>";
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>❌ Error de conexión: " . $e->getMessage() . "</p>";
    
    echo "<h3>🔧 Soluciones:</h3>";
    echo "<ul>";
    echo "<li>Verifica que XAMPP esté funcionando</li>";
    echo "<li>Verifica que MySQL esté iniciado en XAMPP</li>";
    echo "<li>Verifica que el puerto 3306 esté disponible</li>";
    echo "<li>Verifica las credenciales (usuario: root, contraseña: vacía)</li>";
    echo "</ul>";
}
?>
