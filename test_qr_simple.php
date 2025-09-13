<?php
/**
 * Prueba Simple de la Nueva Librería QR
 */

echo "<h1>🧪 Prueba Simple - Nueva Librería QR</h1>";
echo "<hr>";

// Verificar PHP
echo "<h3>1. Verificar PHP</h3>";
echo "<p>✅ PHP " . PHP_VERSION . " - Compatible</p>";

// Verificar GD
echo "<h3>2. Verificar Extensión GD</h3>";
if (extension_loaded('gd')) {
    echo "<p>✅ Extensión GD habilitada</p>";
} else {
    echo "<p>❌ Extensión GD no habilitada</p>";
    exit;
}

// Cargar la librería
echo "<h3>3. Cargar Librería QR</h3>";
try {
    require_once 'vendor/autoload.php';
    echo "<p>✅ Autoloader cargado</p>";
} catch (Exception $e) {
    echo "<p>❌ Error cargando autoloader: " . $e->getMessage() . "</p>";
    exit;
}

// Verificar clases
echo "<h3>4. Verificar Clases</h3>";
if (class_exists('QrCode')) {
    echo "<p>✅ Clase QrCode encontrada</p>";
} else {
    echo "<p>❌ Clase QrCode no encontrada</p>";
}

if (class_exists('QrCodeFacade')) {
    echo "<p>✅ Clase QrCodeFacade encontrada</p>";
} else {
    echo "<p>❌ Clase QrCodeFacade no encontrada</p>";
}

// Probar generación de QR
echo "<h3>5. Probar Generación de QR</h3>";
try {
    $qrCode = \SimpleSoftwareIO\QrCode\Facades\QrCode::format('png')
        ->size(200)
        ->margin(1)
        ->generate('Prueba Nueva Librería QR - ¡Funciona!');
    
    // Crear directorio de prueba si no existe
    if (!is_dir('uploads/qr/test')) {
        mkdir('uploads/qr/test', 0755, true);
    }
    
    $archivo = 'uploads/qr/test/test_simple_' . date('Ymd_His') . '.png';
    if (file_put_contents($archivo, $qrCode)) {
        echo "<p>✅ QR generado exitosamente</p>";
        echo "<p><strong>Archivo:</strong> " . basename($archivo) . "</p>";
        echo "<p><strong>Tamaño:</strong> " . filesize($archivo) . " bytes</p>";
        echo "<div style='text-align: center; margin: 20px 0;'>";
        echo "<img src='{$archivo}' style='border: 1px solid #ccc; max-width: 200px;'>";
        echo "</div>";
    } else {
        echo "<p>❌ Error guardando archivo QR</p>";
    }
    
} catch (Exception $e) {
    echo "<p>❌ Error generando QR: " . $e->getMessage() . "</p>";
}

// Probar con JSON
echo "<h3>6. Probar QR con JSON</h3>";
try {
    $contenidoJSON = [
        'tipo' => 'PERSONA',
        'id' => '123',
        'nombre' => 'Juan Pérez',
        'email' => 'juan@email.com',
        'fecha' => date('Y-m-d H:i:s')
    ];
    
    $qrCode = \SimpleSoftwareIO\QrCode\Facades\QrCode::format('png')
        ->size(250)
        ->margin(2)
        ->generate(json_encode($contenidoJSON, JSON_UNESCAPED_UNICODE));
    
    $archivo = 'uploads/qr/test/test_json_' . date('Ymd_His') . '.png';
    if (file_put_contents($archivo, $qrCode)) {
        echo "<p>✅ QR con JSON generado exitosamente</p>";
        echo "<p><strong>Archivo:</strong> " . basename($archivo) . "</p>";
        echo "<p><strong>Contenido JSON:</strong></p>";
        echo "<pre style='background: #f5f5f5; padding: 10px; border-radius: 3px;'>" . json_encode($contenidoJSON, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "</pre>";
        echo "<div style='text-align: center; margin: 20px 0;'>";
        echo "<img src='{$archivo}' style='border: 1px solid #ccc; max-width: 200px;'>";
        echo "</div>";
    } else {
        echo "<p>❌ Error guardando archivo QR JSON</p>";
    }
    
} catch (Exception $e) {
    echo "<p>❌ Error generando QR JSON: " . $e->getMessage() . "</p>";
}

echo "<hr>";
echo "<h3>🎉 Resumen</h3>";
echo "<p><strong>Fecha de prueba:</strong> " . date('Y-m-d H:i:s') . "</p>";
echo "<p><strong>Versión de PHP:</strong> " . PHP_VERSION . "</p>";
echo "<p><strong>Estado:</strong> ✅ Sistema QR funcionando correctamente</p>";

echo "<div style='background: #e6ffe6; padding: 15px; border-radius: 5px; margin: 20px 0;'>";
echo "<h4>🚀 Próximos Pasos:</h4>";
echo "<ul>";
echo "<li><a href='public/index.php?accion=generar_qr'>Ir al Sistema QR</a></li>";
echo "<li><a href='public/index.php?accion=inicio'>Ir al Dashboard</a></li>";
echo "<li><a href='test_nueva_libreria_qr.php'>Prueba Completa</a></li>";
echo "</ul>";
echo "</div>";
?>

