<?php
session_start();
require_once '../src/config/database.php';

echo "<h1>🧪 Prueba Específica: Generar QR por Grado</h1>";

try {
    $pdo = new PDO("mysql:host=localhost;dbname=registro;charset=utf8", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "<p style='color: green;'>✅ Conexión exitosa a la base de datos</p>";
    
    // Verificar que el controlador existe
    if (file_exists('../src/controllers/QRController.php')) {
        echo "<p style='color: green;'>✅ QRController.php existe</p>";
        require_once '../src/controllers/QRController.php';
        $qrController = new QRController($pdo);
        echo "<p style='color: green;'>✅ QRController instanciado correctamente</p>";
    } else {
        echo "<p style='color: red;'>❌ QRController.php no existe</p>";
        exit;
    }
    
    // Verificar estructura de la tabla grado
    echo "<h3>📊 Verificación de la Tabla Grado:</h3>";
    $stmt = $pdo->query("DESCRIBE grado");
    $columnas = $stmt->fetchAll();
    echo "<table border='1' style='border-collapse: collapse; margin: 10px 0;'>";
    echo "<tr><th>Campo</th><th>Tipo</th><th>Nulo</th><th>Llave</th><th>Default</th><th>Extra</th></tr>";
    foreach ($columnas as $col) {
        echo "<tr>";
        echo "<td>{$col['Field']}</td>";
        echo "<td>{$col['Type']}</td>";
        echo "<td>{$col['Null']}</td>";
        echo "<td>{$col['Key']}</td>";
        echo "<td>{$col['Default']}</td>";
        echo "<td>{$col['Extra']}</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    // Verificar datos en la tabla grado
    echo "<h3>📋 Datos en la Tabla Grado:</h3>";
    $stmt = $pdo->query("SELECT * FROM grado ORDER BY cod_grado");
    $grados = $stmt->fetchAll();
    if (empty($grados)) {
        echo "<p style='color: red;'>❌ No hay grados en la base de datos</p>";
    } else {
        echo "<table border='1' style='border-collapse: collapse; margin: 10px 0;'>";
        echo "<tr><th>Código</th><th>Descripción</th></tr>";
        foreach ($grados as $grado) {
            echo "<tr>";
            echo "<td>{$grado['cod_grado']}</td>";
            echo "<td>{$grado['descripcion']}</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
    
    // Verificar estudiantes por grado
    echo "<h3>👥 Estudiantes por Grado:</h3>";
    foreach ($grados as $grado) {
        $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM persona WHERE tipo_persona = 'EST' AND cod_grado = ?");
        $stmt->execute([$grado['cod_grado']]);
        $total = $stmt->fetch()['total'];
        echo "<p><strong>{$grado['descripcion']}</strong>: {$total} estudiantes</p>";
    }
    
    // Verificar estructura de la tabla persona
    echo "<h3>📊 Verificación de la Tabla Persona:</h3>";
    $stmt = $pdo->query("DESCRIBE persona");
    $columnas = $stmt->fetchAll();
    echo "<table border='1' style='border-collapse: collapse; margin: 10px 0;'>";
    echo "<tr><th>Campo</th><th>Tipo</th><th>Nulo</th><th>Llave</th><th>Default</th><th>Extra</th></tr>";
    foreach ($columnas as $col) {
        echo "<tr>";
        echo "<td>{$col['Field']}</td>";
        echo "<td>{$col['Type']}</td>";
        echo "<td>{$col['Null']}</td>";
        echo "<td>{$col['Key']}</td>";
        echo "<td>{$col['Default']}</td>";
        echo "<td>{$col['Extra']}</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    // Verificar directorios QR
    echo "<h3>📁 Verificación de Directorios QR:</h3>";
    $qr_dir = '../uploads/qr/';
    $directorios = [
        $qr_dir,
        $qr_dir . 'personas/',
        $qr_dir . 'eventos/',
        $qr_dir . 'grados/',
        $qr_dir . 'tipos/'
    ];
    
    foreach ($directorios as $dir) {
        if (is_dir($dir)) {
            echo "<p style='color: green;'>✅ {$dir} existe</p>";
        } else {
            echo "<p style='color: red;'>❌ {$dir} no existe</p>";
        }
    }
    
    // Probar generación de QR para un grado específico
    if (!empty($grados)) {
        $primer_grado = $grados[0]['cod_grado'];
        echo "<h3>🧪 Prueba de Generación de QR para Grado: {$primer_grado}</h3>";
        
        try {
            $resultado = $qrController->generarQRMasivoGrado($primer_grado);
            if ($resultado['success']) {
                echo "<p style='color: green;'>✅ Prueba exitosa: {$resultado['mensaje']}</p>";
                echo "<p><strong>Detalles:</strong></p>";
                echo "<ul>";
                echo "<li>Total de estudiantes: {$resultado['total']}</li>";
                echo "<li>QR generados: {$resultado['generados']}</li>";
                if (!empty($resultado['errores'])) {
                    echo "<li>Errores: " . implode(', ', $resultado['errores']) . "</li>";
                }
                echo "</ul>";
            } else {
                echo "<p style='color: red;'>❌ Prueba fallida: {$resultado['mensaje']}</p>";
            }
        } catch (Exception $e) {
            echo "<p style='color: red;'>❌ Error en la prueba: " . $e->getMessage() . "</p>";
        }
    }
    
    // Verificar formulario
    echo "<h3>🔍 Verificación del Formulario:</h3>";
    echo "<p>El formulario debe enviar <code>cod_grado</code> (ya corregido)</p>";
    echo "<p>El controlador espera <code>\$_POST['cod_grado']</code></p>";
    
    // Enlaces de prueba
    echo "<h3>🎯 Enlaces de Prueba:</h3>";
    echo "<ul>";
    echo "<li><a href='index.php?accion=generar_qr'>🔧 Ir a Sistema de QR (Admin)</a></li>";
    echo "<li><a href='test_qr_system.php'>📱 Prueba Completa del Sistema QR</a></li>";
    echo "<li><a href='index_simple.php'>🏠 Dashboard Simple</a></li>";
    echo "</ul>";
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>❌ Error de conexión: " . $e->getMessage() . "</p>";
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Error general: " . $e->getMessage() . "</p>";
}
?>
