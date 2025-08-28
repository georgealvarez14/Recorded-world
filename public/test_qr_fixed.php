<?php
session_start();

echo "<h1>🧪 Prueba: Generación de QR Corregida</h1>";

// Verificar si las librerías están disponibles
echo "<h3>📚 Verificación de Librerías:</h3>";

if (class_exists('Endroid\QrCode\QrCode')) {
    echo "<p style='color: green;'>✅ Librería Endroid QrCode encontrada</p>";
} else {
    echo "<p style='color: red;'>❌ Librería Endroid QrCode NO encontrada</p>";
}

if (class_exists('Endroid\QrCode\Writer\PngWriter')) {
    echo "<p style='color: green;'>✅ PngWriter encontrado</p>";
} else {
    echo "<p style='color: red;'>❌ PngWriter NO encontrado</p>";
}

// Verificar si el controlador existe
echo "<h3>🔧 Verificación del Controlador:</h3>";
if (file_exists('../src/controllers/QRController.php')) {
    echo "<p style='color: green;'>✅ QRController.php existe</p>";
    
    // Incluir el controlador
    require_once '../src/controllers/QRController.php';
    
    try {
        // Conectar a la base de datos
        $pdo = new PDO("mysql:host=localhost;dbname=registro;charset=utf8", "root", "");
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        echo "<p style='color: green;'>✅ Conexión a base de datos exitosa</p>";
        
        // Instanciar el controlador
        $qrController = new QRController($pdo);
        echo "<p style='color: green;'>✅ QRController instanciado correctamente</p>";
        
        // Verificar que los directorios se crearon
        $qr_dir = '../uploads/qr/';
        if (is_dir($qr_dir)) {
            echo "<p style='color: green;'>✅ Directorio QR principal creado</p>";
            
            $subdirs = ['personas', 'eventos', 'estudiantes', 'docentes', 'acudientes'];
            foreach ($subdirs as $subdir) {
                if (is_dir($qr_dir . $subdir)) {
                    echo "<p style='color: green;'>✅ Subdirectorio {$subdir} creado</p>";
                } else {
                    echo "<p style='color: red;'>❌ Subdirectorio {$subdir} NO creado</p>";
                }
            }
        } else {
            echo "<p style='color: red;'>❌ Directorio QR principal NO creado</p>";
        }
        
        // Probar generación de QR simple
        echo "<h3>🧪 Prueba de Generación de QR:</h3>";
        
        // Crear un contenido de prueba
        $contenido_prueba = "TEST_QR_" . date('YmdHis');
        $archivo_prueba = $qr_dir . 'personas/test_' . date('YmdHis') . '.png';
        
        echo "<p><strong>Contenido de prueba:</strong> {$contenido_prueba}</p>";
        echo "<p><strong>Archivo de prueba:</strong> {$archivo_prueba}</p>";
        
        // Intentar generar un QR de prueba
        try {
            if (class_exists('Endroid\QrCode\QrCode')) {
                $qrCode = new \Endroid\QrCode\QrCode($contenido_prueba);
                $qrCode->setSize(300);
                $qrCode->setMargin(10);
                
                $writer = new \Endroid\QrCode\Writer\PngWriter();
                $result = $writer->write($qrCode);
                
                // Guardar el archivo
                $result->saveToFile($archivo_prueba);
                
                if (file_exists($archivo_prueba)) {
                    echo "<p style='color: green;'>✅ QR de prueba generado exitosamente</p>";
                    echo "<p><strong>Tamaño del archivo:</strong> " . filesize($archivo_prueba) . " bytes</p>";
                    
                    // Mostrar la imagen
                    echo "<p><strong>Vista previa del QR:</strong></p>";
                    echo "<img src='../uploads/qr/personas/" . basename($archivo_prueba) . "' alt='QR de prueba' style='border: 1px solid #ccc;'>";
                } else {
                    echo "<p style='color: red;'>❌ El archivo QR no se creó</p>";
                }
            } else {
                echo "<p style='color: orange;'>⚠️ Usando fallback de QR simple</p>";
                // Usar el método fallback
                $qrController->generarQRSimple($contenido_prueba, $archivo_prueba);
                
                if (file_exists($archivo_prueba)) {
                    echo "<p style='color: green;'>✅ QR simple generado exitosamente</p>";
                    echo "<p><strong>Tamaño del archivo:</strong> " . filesize($archivo_prueba) . " bytes</p>";
                } else {
                    echo "<p style='color: red;'>❌ El archivo QR simple no se creó</p>";
                }
            }
        } catch (Exception $e) {
            echo "<p style='color: red;'>❌ Error generando QR de prueba: " . $e->getMessage() . "</p>";
        }
        
    } catch (Exception $e) {
        echo "<p style='color: red;'>❌ Error: " . $e->getMessage() . "</p>";
    }
    
} else {
    echo "<p style='color: red;'>❌ QRController.php NO existe</p>";
}

// Enlaces de prueba
echo "<hr>";
echo "<h3>🎯 Enlaces de Prueba:</h3>";
echo "<ul>";
echo "<li><a href='index.php?accion=generar_qr'>🔧 Ir a Sistema de QR (Admin)</a></li>";
echo "<li><a href='test_qr_system.php'>📱 Probar Sistema QR</a></li>";
echo "<li><a href='index_simple.php'>🏠 Dashboard Simple</a></li>";
echo "</ul>";

// Estilos
echo "<style>
body { font-family: Arial, sans-serif; margin: 20px; }
h1, h3 { color: #2c3e50; }
p { margin: 10px 0; }
img { max-width: 300px; }
</style>";
?>
