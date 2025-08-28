<?php
session_start();

echo "<h1>🧪 Prueba: QR con Autoload Explícito</h1>";

// Incluir explícitamente el autoload de Composer
echo "<h3>📚 Cargando Autoload de Composer:</h3>";
$autoload_path = '../vendor/autoload.php';

if (file_exists($autoload_path)) {
    echo "<p style='color: green;'>✅ Autoload encontrado en: $autoload_path</p>";
    
    try {
        require_once $autoload_path;
        echo "<p style='color: green;'>✅ Autoload cargado exitosamente</p>";
    } catch (Exception $e) {
        echo "<p style='color: red;'>❌ Error cargando autoload: " . $e->getMessage() . "</p>";
    }
} else {
    echo "<p style='color: red;'>❌ Autoload NO encontrado en: $autoload_path</p>";
}

// Verificar librerías después del autoload
echo "<h3>🔍 Verificación de Librerías después del Autoload:</h3>";

if (class_exists('Endroid\QrCode\QrCode')) {
    echo "<p style='color: green;'>✅ Librería Endroid QrCode encontrada</p>";
    
    // Probar instanciación
    try {
        $qrCode = new \Endroid\QrCode\QrCode("TEST");
        echo "<p style='color: green;'>✅ QrCode instanciado correctamente</p>";
    } catch (Exception $e) {
        echo "<p style='color: red;'>❌ Error instanciando QrCode: " . $e->getMessage() . "</p>";
    }
} else {
    echo "<p style='color: red;'>❌ Librería Endroid QrCode NO encontrada</p>";
}

if (class_exists('Endroid\QrCode\Writer\PngWriter')) {
    echo "<p style='color: green;'>✅ PngWriter encontrado</p>";
    
    // Probar instanciación
    try {
        $writer = new \Endroid\QrCode\Writer\PngWriter();
        echo "<p style='color: green;'>✅ PngWriter instanciado correctamente</p>";
    } catch (Exception $e) {
        echo "<p style='color: red;'>❌ Error instanciando PngWriter: " . $e->getMessage() . "</p>";
    }
} else {
    echo "<p style='color: red;'>❌ PngWriter NO encontrado</p>";
}

// Verificar controlador QR
echo "<h3>🔧 Verificación del Controlador QR:</h3>";
if (file_exists('../src/controllers/QRController.php')) {
    echo "<p style='color: green;'>✅ QRController.php existe</p>";
    
    try {
        // Conectar a la base de datos
        $pdo = new PDO("mysql:host=localhost;dbname=registro;charset=utf8", "root", "");
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        echo "<p style='color: green;'>✅ Conexión a base de datos exitosa</p>";
        
        // Incluir el controlador
        require_once '../src/controllers/QRController.php';
        $qrController = new QRController($pdo);
        echo "<p style='color: green;'>✅ QRController instanciado correctamente</p>";
        
        // Probar generación de QR simple
        echo "<h4>🧪 Prueba de Generación de QR:</h4>";
        
        $contenido_prueba = "TEST_QR_" . date('YmdHis');
        $archivo_prueba = '../uploads/qr/personas/test_' . date('YmdHis') . '.png';
        
        echo "<p><strong>Contenido de prueba:</strong> $contenido_prueba</p>";
        echo "<p><strong>Archivo de prueba:</strong> $archivo_prueba</p>";
        
        // Usar el método privado mediante reflexión para probar
        try {
            $reflection = new ReflectionClass($qrController);
            $method = $reflection->getMethod('generarQR');
            $method->setAccessible(true);
            
            echo "<p>🚀 Ejecutando generarQR mediante reflexión...</p>";
            $method->invoke($qrController, $contenido_prueba, $archivo_prueba);
            
            if (file_exists($archivo_prueba)) {
                echo "<p style='color: green;'>✅ QR de prueba generado exitosamente</p>";
                echo "<p><strong>Tamaño del archivo:</strong> " . filesize($archivo_prueba) . " bytes</p>";
                
                // Mostrar la imagen
                echo "<p><strong>Vista previa del QR:</strong></p>";
                echo "<img src='../uploads/qr/personas/" . basename($archivo_prueba) . "' alt='QR de prueba' style='border: 1px solid #ccc;'>";
            } else {
                echo "<p style='color: red;'>❌ El archivo QR no se creó</p>";
            }
            
        } catch (Exception $e) {
            echo "<p style='color: red;'>❌ Error en generación de QR: " . $e->getMessage() . "</p>";
            echo "<p><strong>Stack trace:</strong></p>";
            echo "<pre>" . $e->getTraceAsString() . "</pre>";
        }
        
    } catch (Exception $e) {
        echo "<p style='color: red;'>❌ Error: " . $e->getMessage() . "</p>";
    }
    
} else {
    echo "<p style='color: red;'>❌ QRController.php NO existe</p>";
}

// Verificar si hay errores en los logs de PHP
echo "<h3>📋 Verificación de Logs de PHP:</h3>";
$error_log_path = ini_get('error_log');
if ($error_log_path && file_exists($error_log_path)) {
    echo "<p><strong>Ruta del log de errores:</strong> $error_log_path</p>";
    
    // Leer las últimas líneas del log
    $lines = file($error_log_path);
    if ($lines) {
        $last_lines = array_slice($lines, -10);
        echo "<p><strong>Últimas 10 líneas del log:</strong></p>";
        echo "<pre>";
        foreach ($last_lines as $line) {
            echo htmlspecialchars($line);
        }
        echo "</pre>";
    }
} else {
    echo "<p style='color: orange;'>⚠️ No se puede acceder al log de errores</p>";
}

// Enlaces de prueba
echo "<hr>";
echo "<h3>🎯 Enlaces de Prueba:</h3>";
echo "<ul>";
echo "<li><a href='debug_qr_completo.php'>🐛 Debug QR Completo</a></li>";
echo "<li><a href='test_qr_fixed.php'>✅ Probar QR Corregido</a></li>";
echo "<li><a href='index_simple.php'>🏠 Dashboard Simple</a></li>";
echo "</ul>";

// Estilos
echo "<style>
body { font-family: Arial, sans-serif; margin: 20px; }
h1, h3, h4 { color: #2c3e50; }
p { margin: 10px 0; }
pre { background: #f8f9fa; padding: 10px; border-radius: 5px; overflow-x: auto; }
ul { margin: 10px 0; }
img { max-width: 300px; }
</style>";
?>
