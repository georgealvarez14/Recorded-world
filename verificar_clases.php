<?php
/**
 * Verificador de Clases QR
 */

echo "<h1>🔍 Verificador de Clases QR</h1>";
echo "<hr>";

echo "<h3>1. Verificar archivos</h3>";
$archivos = [
    'vendor/autoload.php',
    'vendor/simplesoftwareio/simple-qrcode/QrCode.php',
    'vendor/simplesoftwareio/simple-qrcode/autoload.php'
];

foreach ($archivos as $archivo) {
    if (file_exists($archivo)) {
        echo "<p>✅ {$archivo} - Existe</p>";
    } else {
        echo "<p>❌ {$archivo} - No existe</p>";
    }
}

echo "<h3>2. Cargar clases manualmente</h3>";
try {
    // Cargar QrCode.php directamente
    require_once 'vendor/simplesoftwareio/simple-qrcode/QrCode.php';
    echo "<p>✅ QrCode.php cargado directamente</p>";
    
    // Verificar clases
    if (class_exists('QrCode')) {
        echo "<p>✅ Clase QrCode disponible</p>";
    } else {
        echo "<p>❌ Clase QrCode no disponible</p>";
    }
    
    if (class_exists('QrCodeFacade')) {
        echo "<p>✅ Clase QrCodeFacade disponible</p>";
    } else {
        echo "<p>❌ Clase QrCodeFacade no disponible</p>";
    }
    
} catch (Exception $e) {
    echo "<p>❌ Error: " . $e->getMessage() . "</p>";
}

echo "<h3>3. Probar generación directa</h3>";
try {
    $qr = new QrCode();
    $qrData = $qr->size(150)->generate('Prueba directa');
    
    if (!is_dir('uploads/qr/test')) {
        mkdir('uploads/qr/test', 0755, true);
    }
    
    $archivo = 'uploads/qr/test/test_directo_' . date('Ymd_His') . '.png';
    if (file_put_contents($archivo, $qrData)) {
        echo "<p>✅ QR generado directamente</p>";
        echo "<p><strong>Archivo:</strong> " . basename($archivo) . "</p>";
        echo "<p><strong>Tamaño:</strong> " . filesize($archivo) . " bytes</p>";
        echo "<div style='text-align: center; margin: 20px 0;'>";
        echo "<img src='{$archivo}' style='border: 1px solid #ccc; max-width: 150px;'>";
        echo "</div>";
    } else {
        echo "<p>❌ Error guardando archivo</p>";
    }
    
} catch (Exception $e) {
    echo "<p>❌ Error en generación directa: " . $e->getMessage() . "</p>";
}

echo "<h3>4. Probar con Facade</h3>";
try {
    $qrData = QrCodeFacade::format('png')->size(150)->generate('Prueba con Facade');
    
    $archivo = 'uploads/qr/test/test_facade_' . date('Ymd_His') . '.png';
    if (file_put_contents($archivo, $qrData)) {
        echo "<p>✅ QR generado con Facade</p>";
        echo "<p><strong>Archivo:</strong> " . basename($archivo) . "</p>";
        echo "<p><strong>Tamaño:</strong> " . filesize($archivo) . " bytes</p>";
        echo "<div style='text-align: center; margin: 20px 0;'>";
        echo "<img src='{$archivo}' style='border: 1px solid #ccc; max-width: 150px;'>";
        echo "</div>";
    } else {
        echo "<p>❌ Error guardando archivo con Facade</p>";
    }
    
} catch (Exception $e) {
    echo "<p>❌ Error con Facade: " . $e->getMessage() . "</p>";
}

echo "<hr>";
echo "<p><strong>Verificación completada:</strong> " . date('Y-m-d H:i:s') . "</p>";
?>

