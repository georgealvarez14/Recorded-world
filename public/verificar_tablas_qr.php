<?php
session_start();

echo "<h1>🔍 Verificación de Tablas para Sistema QR</h1>";

try {
    $pdo = new PDO("mysql:host=localhost;dbname=registro;charset=utf8", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "<p style='color: green;'>✅ Conexión exitosa a la base de datos</p>";
    
    // Verificar tabla persona
    echo "<h3>📊 Tabla PERSONA:</h3>";
    $stmt = $pdo->query("DESCRIBE persona");
    $columnas = $stmt->fetchAll();
    
    echo "<table border='1' style='border-collapse: collapse; margin: 10px 0;'>";
    echo "<tr><th>Campo</th><th>Tipo</th><th>Nulo</th><th>Llave</th><th>Default</th><th>Extra</th></tr>";
    foreach ($columnas as $col) {
        $highlight = '';
        if (in_array($col['Field'], ['id_user', 'cod_grado', 'tipo_persona', 'codigo_qr'])) {
            $highlight = 'style="background-color: #e8f5e8;"';
        }
        echo "<tr {$highlight}>";
        echo "<td>{$col['Field']}</td>";
        echo "<td>{$col['Type']}</td>";
        echo "<td>{$col['Null']}</td>";
        echo "<td>{$col['Key']}</td>";
        echo "<td>{$col['Default']}</td>";
        echo "<td>{$col['Extra']}</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    // Verificar tabla grado
    echo "<h3>📊 Tabla GRADO:</h3>";
    $stmt = $pdo->query("DESCRIBE grado");
    $columnas = $stmt->fetchAll();
    
    echo "<table border='1' style='border-collapse: collapse; margin: 10px 0;'>";
    echo "<tr><th>Campo</th><th>Tipo</th><th>Nulo</th><th>Llave</th><th>Default</th><th>Extra</th></tr>";
    foreach ($columnas as $col) {
        $highlight = '';
        if (in_array($col['Field'], ['cod_grado', 'descripcion'])) {
            $highlight = 'style="background-color: #e8f5e8;"';
        }
        echo "<tr {$highlight}>";
        echo "<td>{$col['Field']}</td>";
        echo "<td>{$col['Type']}</td>";
        echo "<td>{$col['Null']}</td>";
        echo "<td>{$col['Key']}</td>";
        echo "<td>{$col['Default']}</td>";
        echo "<td>{$col['Extra']}</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    // Verificar tabla evento
    echo "<h3>📊 Tabla EVENTO:</h3>";
    $stmt = $pdo->query("DESCRIBE evento");
    $columnas = $stmt->fetchAll();
    
    echo "<table border='1' style='border-collapse: collapse; margin: 10px 0;'>";
    echo "<tr><th>Campo</th><th>Tipo</th><th>Nulo</th><th>Llave</th><th>Default</th><th>Extra</th></tr>";
    foreach ($columnas as $col) {
        $highlight = '';
        if (in_array($col['Field'], ['cod_evento', 'nom_evento', 'qr'])) {
            $highlight = 'style="background-color: #e8f5e8;"';
        }
        echo "<tr {$highlight}>";
        echo "<td>{$col['Field']}</td>";
        echo "<td>{$col['Type']}</td>";
        echo "<td>{$col['Null']}</td>";
        echo "<td>{$col['Key']}</td>";
        echo "<td>{$col['Default']}</td>";
        echo "<td>{$col['Extra']}</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    // Verificar datos de ejemplo
    echo "<h3>📋 Datos de Ejemplo:</h3>";
    
    // Estudiantes por grado
    echo "<h4>👥 Estudiantes por Grado:</h4>";
    $stmt = $pdo->query("
        SELECT g.descripcion as grado, COUNT(p.id_user) as total_estudiantes
        FROM grado g 
        LEFT JOIN persona p ON g.cod_grado = p.cod_grado AND p.tipo_persona = 'EST'
        GROUP BY g.cod_grado, g.descripcion
        ORDER BY g.cod_grado
    ");
    $estudiantes_por_grado = $stmt->fetchAll();
    
    if (empty($estudiantes_por_grado)) {
        echo "<p style='color: red;'>❌ No hay datos de estudiantes por grado</p>";
    } else {
        echo "<table border='1' style='border-collapse: collapse; margin: 10px 0;'>";
        echo "<tr><th>Grado</th><th>Total Estudiantes</th></tr>";
        foreach ($estudiantes_por_grado as $row) {
            echo "<tr>";
            echo "<td>{$row['grado']}</td>";
            echo "<td>{$row['total_estudiantes']}</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
    
    // Personas con QR
    echo "<h4>📱 Personas con QR:</h4>";
    $stmt = $pdo->query("
        SELECT tipo_persona, COUNT(*) as total
        FROM persona 
        WHERE codigo_qr IS NOT NULL
        GROUP BY tipo_persona
    ");
    $personas_con_qr = $stmt->fetchAll();
    
    if (empty($personas_con_qr)) {
        echo "<p style='color: orange;'>⚠️ No hay personas con QR generado</p>";
    } else {
        echo "<table border='1' style='border-collapse: collapse; margin: 10px 0;'>";
        echo "<tr><th>Tipo</th><th>Total con QR</th></tr>";
        foreach ($personas_con_qr as $row) {
            echo "<tr>";
            echo "<td>{$row['tipo_persona']}</td>";
            echo "<td>{$row['total']}</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
    
    // Verificar si hay estudiantes en algún grado
    echo "<h4>🔍 Verificación de Estudiantes:</h4>";
    $stmt = $pdo->query("
        SELECT p.id_user, p.nom_user, p.cod_grado, g.descripcion as grado_nombre
        FROM persona p 
        LEFT JOIN grado g ON p.cod_grado = g.cod_grado
        WHERE p.tipo_persona = 'EST'
        LIMIT 5
    ");
    $estudiantes = $stmt->fetchAll();
    
    if (empty($estudiantes)) {
        echo "<p style='color: red;'>❌ No hay estudiantes en la base de datos</p>";
    } else {
        echo "<p style='color: green;'>✅ Se encontraron estudiantes:</p>";
        echo "<table border='1' style='border-collapse: collapse; margin: 10px 0;'>";
        echo "<tr><th>ID</th><th>Nombre</th><th>Código Grado</th><th>Grado</th></tr>";
        foreach ($estudiantes as $est) {
            echo "<tr>";
            echo "<td>{$est['id_user']}</td>";
            echo "<td>{$est['nom_user']}</td>";
            echo "<td>{$est['cod_grado']}</td>";
            echo "<td>{$est['grado_nombre']}</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
    
    // Verificar estructura de directorios
    echo "<h3>📁 Estructura de Directorios QR:</h3>";
    $qr_dir = '../uploads/qr/';
    $directorios = [
        $qr_dir,
        $qr_dir . 'personas/',
        $qr_dir . 'eventos/'
    ];
    
    foreach ($directorios as $dir) {
        if (is_dir($dir)) {
            echo "<p style='color: green;'>✅ {$dir} existe</p>";
            if (is_writable($dir)) {
                echo "<p style='color: green;'>✅ {$dir} es escribible</p>";
            } else {
                echo "<p style='color: red;'>❌ {$dir} no es escribible</p>";
            }
        } else {
            echo "<p style='color: red;'>❌ {$dir} no existe</p>";
        }
    }
    
    echo "<hr>";
    echo "<h3>🎯 Enlaces de Prueba:</h3>";
    echo "<ul>";
    echo "<li><a href='debug_qr_form.php'>🐛 Debug QR Formulario</a></li>";
    echo "<li><a href='test_qr_grado.php'>🧪 Probar QR por Grado</a></li>";
    echo "<li><a href='index.php?accion=generar_qr'>🔧 Sistema de QR</a></li>";
    echo "<li><a href='index_simple.php'>🏠 Dashboard Simple</a></li>";
    echo "</ul>";
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>❌ Error de conexión: " . $e->getMessage() . "</p>";
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Error general: " . $e->getMessage() . "</p>";
}
?>
