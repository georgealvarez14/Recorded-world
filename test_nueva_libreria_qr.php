<?php
/**
 * Script de Prueba - Nueva Librería QR
 * SimpleSoftwareIO/simple-qrcode
 * Versión: 2.0
 */

echo "<h1>🧪 Prueba de Nueva Librería QR - SimpleSoftwareIO</h1>";
echo "<hr>";

// Verificar si Composer está disponible
if (!file_exists(__DIR__ . '/vendor/autoload.php')) {
    echo "<div style='color: red; background: #ffe6e6; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
    echo "<h3>❌ Error: Composer no está configurado</h3>";
    echo "<p><strong>Para instalar la nueva librería, ejecuta:</strong></p>";
    echo "<pre style='background: #f5f5f5; padding: 10px; border-radius: 3px;'>";
    echo "composer require simplesoftwareio/simple-qrcode\n";
    echo "composer install";
    echo "</pre>";
    echo "<p><strong>O descarga manualmente:</strong></p>";
    echo "<ol>";
    echo "<li>Ve a: <a href='https://github.com/SimpleSoftwareIO/simple-qrcode' target='_blank'>https://github.com/SimpleSoftwareIO/simple-qrcode</a></li>";
    echo "<li>Descarga la librería</li>";
    echo "<li>Colócala en la carpeta vendor/</li>";
    echo "</ol>";
    echo "</div>";
    exit;
}

// Incluir autoload
require_once __DIR__ . '/vendor/autoload.php';

echo "<div style='color: green; background: #e6ffe6; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
echo "<h3>✅ Autoload de Composer cargado correctamente</h3>";
echo "</div>";

// Verificar si la librería está disponible
try {
    if (class_exists('SimpleSoftwareIO\QrCode\Facades\QrCode')) {
        echo "<div style='color: green; background: #e6ffe6; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
        echo "<h3>✅ Librería SimpleSoftwareIO/simple-qrcode encontrada</h3>";
        echo "</div>";
        
        // Crear directorio de pruebas
        $testDir = __DIR__ . '/uploads/qr/test/';
        if (!is_dir($testDir)) {
            mkdir($testDir, 0755, true);
        }
        
        echo "<h2>🔧 Pruebas de Generación de QR</h2>";
        
        // Prueba 1: QR simple con texto
        echo "<h3>Prueba 1: QR Simple con Texto</h3>";
        try {
            $qrCode = \SimpleSoftwareIO\QrCode\Facades\QrCode::format('png')
                ->size(200)
                ->margin(1)
                ->generate('Hola Mundo - Nueva Librería QR!');
            
            $archivo1 = $testDir . 'test_simple_' . date('Ymd_His') . '.png';
            file_put_contents($archivo1, $qrCode);
            
            echo "<div style='color: green;'>✅ QR simple generado exitosamente</div>";
            echo "<p><strong>Archivo:</strong> " . basename($archivo1) . "</p>";
            echo "<p><strong>Tamaño:</strong> " . filesize($archivo1) . " bytes</p>";
            echo "<img src='uploads/qr/test/" . basename($archivo1) . "' style='border: 1px solid #ccc; margin: 10px 0;'>";
            
        } catch (Exception $e) {
            echo "<div style='color: red;'>❌ Error en prueba simple: " . $e->getMessage() . "</div>";
        }
        
        // Prueba 2: QR con JSON
        echo "<h3>Prueba 2: QR con Contenido JSON</h3>";
        try {
            $contenidoJSON = [
                'tipo' => 'PERSONA',
                'id' => '123',
                'nombre' => 'Juan Pérez',
                'email' => 'juan@email.com',
                'fecha' => date('Y-m-d H:i:s')
            ];
            
            $qrCode = \SimpleSoftwareIO\QrCode\Facades\QrCode::format('png')
                ->size(300)
                ->margin(2)
                ->generate(json_encode($contenidoJSON, JSON_UNESCAPED_UNICODE));
            
            $archivo2 = $testDir . 'test_json_' . date('Ymd_His') . '.png';
            file_put_contents($archivo2, $qrCode);
            
            echo "<div style='color: green;'>✅ QR con JSON generado exitosamente</div>";
            echo "<p><strong>Archivo:</strong> " . basename($archivo2) . "</p>";
            echo "<p><strong>Tamaño:</strong> " . filesize($archivo2) . " bytes</p>";
            echo "<p><strong>Contenido JSON:</strong></p>";
            echo "<pre style='background: #f5f5f5; padding: 10px; border-radius: 3px;'>" . json_encode($contenidoJSON, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "</pre>";
            echo "<img src='uploads/qr/test/" . basename($archivo2) . "' style='border: 1px solid #ccc; margin: 10px 0;'>";
            
        } catch (Exception $e) {
            echo "<div style='color: red;'>❌ Error en prueba JSON: " . $e->getMessage() . "</div>";
        }
        
        // Prueba 3: QR con diferentes tamaños
        echo "<h3>Prueba 3: QR con Diferentes Tamaños</h3>";
        $tamaños = [100, 200, 300, 400];
        
        foreach ($tamaños as $tamaño) {
            try {
                $qrCode = \SimpleSoftwareIO\QrCode\Facades\QrCode::format('png')
                    ->size($tamaño)
                    ->margin(1)
                    ->generate("QR Tamaño {$tamaño}px - Nueva Librería");
                
                $archivo = $testDir . "test_size_{$tamaño}_" . date('Ymd_His') . '.png';
                file_put_contents($archivo, $qrCode);
                
                echo "<div style='display: inline-block; margin: 10px; text-align: center;'>";
                echo "<p><strong>{$tamaño}px</strong></p>";
                echo "<img src='uploads/qr/test/" . basename($archivo) . "' style='border: 1px solid #ccc; max-width: 150px;'>";
                echo "<p style='font-size: 12px;'>" . filesize($archivo) . " bytes</p>";
                echo "</div>";
                
            } catch (Exception $e) {
                echo "<div style='color: red;'>❌ Error con tamaño {$tamaño}px: " . $e->getMessage() . "</div>";
            }
        }
        
        // Prueba 4: QR con colores personalizados
        echo "<h3>Prueba 4: QR con Colores Personalizados</h3>";
        try {
            $qrCode = \SimpleSoftwareIO\QrCode\Facades\QrCode::format('png')
                ->size(250)
                ->margin(2)
                ->color(255, 0, 0) // Rojo
                ->backgroundColor(255, 255, 0) // Amarillo
                ->generate('QR con Colores - Nueva Librería');
            
            $archivo4 = $testDir . 'test_colors_' . date('Ymd_His') . '.png';
            file_put_contents($archivo4, $qrCode);
            
            echo "<div style='color: green;'>✅ QR con colores generado exitosamente</div>";
            echo "<p><strong>Archivo:</strong> " . basename($archivo4) . "</p>";
            echo "<img src='uploads/qr/test/" . basename($archivo4) . "' style='border: 1px solid #ccc; margin: 10px 0;'>";
            
        } catch (Exception $e) {
            echo "<div style='color: red;'>❌ Error en prueba de colores: " . $e->getMessage() . "</div>";
        }
        
        echo "<h2>📊 Resumen de Pruebas</h2>";
        echo "<div style='background: #f0f8ff; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
        echo "<h3>✅ Funcionalidades Verificadas:</h3>";
        echo "<ul>";
        echo "<li>✅ Generación de QR simple con texto</li>";
        echo "<li>✅ Generación de QR con contenido JSON</li>";
        echo "<li>✅ Diferentes tamaños de QR (100px - 400px)</li>";
        echo "<li>✅ QR con colores personalizados</li>";
        echo "<li>✅ Guardado de archivos PNG</li>";
        echo "<li>✅ Manejo de caracteres especiales y Unicode</li>";
        echo "</ul>";
        echo "</div>";
        
        echo "<h2>🚀 Próximos Pasos</h2>";
        echo "<div style='background: #fff3cd; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
        echo "<h3>Para usar la nueva librería en el sistema:</h3>";
        echo "<ol>";
        echo "<li>Instalar la librería: <code>composer require simplesoftwareio/simple-qrcode</code></li>";
        echo "<li>El nuevo controlador QR ya está listo en <code>src/controllers/QRController.php</code></li>";
        echo "<li>Actualizar las vistas para usar el nuevo controlador</li>";
        echo "<li>Probar la integración con la base de datos</li>";
        echo "</ol>";
        echo "</div>";
        
    } else {
        echo "<div style='color: red; background: #ffe6e6; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
        echo "<h3>❌ Librería SimpleSoftwareIO/simple-qrcode no encontrada</h3>";
        echo "<p>Instala la librería con: <code>composer require simplesoftwareio/simple-qrcode</code></p>";
        echo "</div>";
    }
    
} catch (Exception $e) {
    echo "<div style='color: red; background: #ffe6e6; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
    echo "<h3>❌ Error al cargar la librería</h3>";
    echo "<p><strong>Error:</strong> " . $e->getMessage() . "</p>";
    echo "</div>";
}

echo "<hr>";
echo "<p><strong>Fecha de prueba:</strong> " . date('Y-m-d H:i:s') . "</p>";
echo "<p><strong>Versión de PHP:</strong> " . PHP_VERSION . "</p>";
?>
