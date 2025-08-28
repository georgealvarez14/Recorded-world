<?php
session_start();

echo "<h1>🐛 Debug: Formulario QR por Grado</h1>";

// Simular datos POST
$_POST['accion'] = 'generar_qr_masivo_grado';
$_POST['cod_grado'] = '001'; // Simular un código de grado

echo "<h3>📋 Datos POST Simulados:</h3>";
echo "<pre>";
print_r($_POST);
echo "</pre>";

// Verificar que el controlador existe
if (file_exists('../src/controllers/QRController.php')) {
    echo "<p style='color: green;'>✅ QRController.php existe</p>";
    
    // Conectar a la base de datos
    try {
        $pdo = new PDO("mysql:host=localhost;dbname=registro;charset=utf8", "root", "");
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        echo "<p style='color: green;'>✅ Conexión a base de datos exitosa</p>";
        
        // Incluir y probar el controlador
        require_once '../src/controllers/QRController.php';
        $qrController = new QRController($pdo);
        echo "<p style='color: green;'>✅ QRController instanciado</p>";
        
        // Probar la función directamente
        echo "<h3>🧪 Prueba Directa de generarQRMasivoGrado:</h3>";
        $cod_grado = $_POST['cod_grado'];
        echo "<p>Probando con código de grado: <strong>{$cod_grado}</strong></p>";
        
        try {
            $resultado = $qrController->generarQRMasivoGrado($cod_grado);
            echo "<p><strong>Resultado:</strong></p>";
            echo "<pre>";
            print_r($resultado);
            echo "</pre>";
            
            if ($resultado['success']) {
                echo "<p style='color: green;'>✅ Función ejecutada exitosamente</p>";
            } else {
                echo "<p style='color: red;'>❌ Función falló: {$resultado['mensaje']}</p>";
            }
            
        } catch (Exception $e) {
            echo "<p style='color: red;'>❌ Excepción: " . $e->getMessage() . "</p>";
            echo "<p><strong>Stack trace:</strong></p>";
            echo "<pre>" . $e->getTraceAsString() . "</pre>";
        }
        
    } catch (PDOException $e) {
        echo "<p style='color: red;'>❌ Error de base de datos: " . $e->getMessage() . "</p>";
    }
    
} else {
    echo "<p style='color: red;'>❌ QRController.php no existe</p>";
}

// Verificar directorios
echo "<h3>📁 Verificación de Directorios:</h3>";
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

// Verificar permisos de escritura
echo "<h3>🔐 Verificación de Permisos:</h3>";
$test_file = $qr_dir . 'test_write.txt';
try {
    if (file_put_contents($test_file, 'test') !== false) {
        echo "<p style='color: green;'>✅ Se puede escribir en {$qr_dir}</p>";
        unlink($test_file); // Limpiar archivo de prueba
    } else {
        echo "<p style='color: red;'>❌ No se puede escribir en {$qr_dir}</p>";
    }
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Error de escritura: " . $e->getMessage() . "</p>";
}

echo "<hr>";
echo "<h3>🎯 Enlaces de Prueba:</h3>";
echo "<ul>";
echo "<li><a href='test_qr_grado.php'>🧪 Probar QR por Grado</a></li>";
echo "<li><a href='index.php?accion=generar_qr'>🔧 Sistema de QR</a></li>";
echo "<li><a href='index_simple.php'>🏠 Dashboard Simple</a></li>";
echo "</ul>";
?>
