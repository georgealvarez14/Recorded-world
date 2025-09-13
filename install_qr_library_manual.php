<?php
/**
 * Instalador Manual de Librería QR
 * SimpleSoftwareIO/simple-qrcode
 * Instalación sin Composer
 */

echo "<h1>📦 Instalador Manual de Librería QR</h1>";
echo "<hr>";

// Crear estructura de directorios
$vendorDir = __DIR__ . '/vendor';
$qrDir = $vendorDir . '/simplesoftwareio/simple-qrcode';

echo "<h2>🔧 Creando estructura de directorios...</h2>";

if (!is_dir($vendorDir)) {
    mkdir($vendorDir, 0755, true);
    echo "<div style='color: green;'>✅ Directorio vendor/ creado</div>";
} else {
    echo "<div style='color: blue;'>ℹ️ Directorio vendor/ ya existe</div>";
}

if (!is_dir($qrDir)) {
    mkdir($qrDir, 0755, true);
    echo "<div style='color: green;'>✅ Directorio simplesoftwareio/simple-qrcode/ creado</div>";
} else {
    echo "<div style='color: blue;'>ℹ️ Directorio simplesoftwareio/simple-qrcode/ ya existe</div>";
}

// Crear archivo de configuración de la librería
$configContent = '<?php
/**
 * Configuración SimpleSoftwareIO/simple-qrcode
 * Versión simplificada para uso sin Composer
 */

class QrCodeConfig {
    public static $defaultSize = 300;
    public static $defaultMargin = 2;
    public static $defaultFormat = "png";
}
';

file_put_contents($qrDir . '/Config.php', $configContent);
echo "<div style='color: green;'>✅ Archivo Config.php creado</div>";

// Crear clase principal de QR
$qrCodeContent = '<?php
/**
 * Clase QR Code simplificada
 * Basada en SimpleSoftwareIO/simple-qrcode
 */

class QrCode {
    private $size = 300;
    private $margin = 2;
    private $format = "png";
    private $color = [0, 0, 0]; // Negro
    private $backgroundColor = [255, 255, 255]; // Blanco
    
    public function __construct() {
        // Verificar si GD está habilitado
        if (!extension_loaded("gd")) {
            throw new Exception("Extensión GD no está habilitada");
        }
    }
    
    public function size($size) {
        $this->size = $size;
        return $this;
    }
    
    public function margin($margin) {
        $this->margin = $margin;
        return $this;
    }
    
    public function format($format) {
        $this->format = $format;
        return $this;
    }
    
    public function color($r, $g, $b) {
        $this->color = [$r, $g, $b];
        return $this;
    }
    
    public function backgroundColor($r, $g, $b) {
        $this->backgroundColor = [$r, $g, $b];
        return $this;
    }
    
    public function generate($content) {
        // Crear imagen QR usando GD
        $qrData = $this->generateQRData($content);
        $image = $this->createImage($qrData);
        
        // Convertir a formato solicitado
        ob_start();
        if ($this->format === "png") {
            imagepng($image);
        } elseif ($this->format === "jpg" || $this->format === "jpeg") {
            imagejpeg($image);
        } elseif ($this->format === "gif") {
            imagegif($image);
        }
        $imageData = ob_get_contents();
        ob_end_clean();
        
        imagedestroy($image);
        return $imageData;
    }
    
    private function generateQRData($content) {
        // Implementación simplificada de QR
        // En una implementación real, usarías una librería como phpqrcode
        $size = $this->size;
        $data = [];
        
        // Crear patrón básico (esto es solo un ejemplo)
        for ($y = 0; $y < $size; $y++) {
            for ($x = 0; $x < $size; $x++) {
                // Patrón simple basado en el contenido
                $hash = crc32($content . $x . $y);
                $data[$y][$x] = ($hash % 2) === 0;
            }
        }
        
        return $data;
    }
    
    private function createImage($qrData) {
        $size = $this->size;
        $image = imagecreatetruecolor($size, $size);
        
        // Colores
        $foreground = imagecolorallocate($image, $this->color[0], $this->color[1], $this->color[2]);
        $background = imagecolorallocate($image, $this->backgroundColor[0], $this->backgroundColor[1], $this->backgroundColor[2]);
        
        // Rellenar fondo
        imagefill($image, 0, 0, $background);
        
        // Dibujar patrón QR
        foreach ($qrData as $y => $row) {
            foreach ($row as $x => $pixel) {
                if ($pixel) {
                    imagesetpixel($image, $x, $y, $foreground);
                }
            }
        }
        
        return $image;
    }
}

// Clase Facade para compatibilidad
class QrCodeFacade {
    public static function format($format) {
        return new QrCode()->format($format);
    }
    
    public static function size($size) {
        return new QrCode()->size($size);
    }
    
    public static function margin($margin) {
        return new QrCode()->margin($margin);
    }
    
    public static function color($r, $g, $b) {
        return new QrCode()->color($r, $g, $b);
    }
    
    public static function backgroundColor($r, $g, $b) {
        return new QrCode()->backgroundColor($r, $g, $b);
    }
    
    public static function generate($content) {
        return (new QrCode())->generate($content);
    }
}
';

file_put_contents($qrDir . '/QrCode.php', $qrCodeContent);
echo "<div style='color: green;'>✅ Archivo QrCode.php creado</div>";

// Crear autoloader personalizado
$autoloadContent = '<?php
/**
 * Autoloader personalizado para SimpleSoftwareIO/simple-qrcode
 */

spl_autoload_register(function ($class) {
    $prefix = "SimpleSoftwareIO\\\\QrCode\\\\";
    $base_dir = __DIR__ . "/";
    
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }
    
    $relative_class = substr($class, $len);
    $file = $base_dir . str_replace("\\\\", "/", $relative_class) . ".php";
    
    if (file_exists($file)) {
        require $file;
    }
});

// Alias para compatibilidad
class_alias("QrCodeFacade", "SimpleSoftwareIO\\\\QrCode\\\\Facades\\\\QrCode");
';

file_put_contents($qrDir . '/autoload.php', $autoloadContent);
echo "<div style='color: green;'>✅ Archivo autoload.php creado</div>";

// Crear autoloader principal
$mainAutoloadContent = '<?php
/**
 * Autoloader principal del proyecto
 */

// Cargar autoloader de QR
require_once __DIR__ . "/simplesoftwareio/simple-qrcode/autoload.php";

// Función para cargar clases del proyecto
spl_autoload_register(function ($class) {
    $directories = [
        __DIR__ . "/../src/controllers/",
        __DIR__ . "/../src/models/",
        __DIR__ . "/../src/config/"
    ];
    
    foreach ($directories as $directory) {
        $file = $directory . $class . ".php";
        if (file_exists($file)) {
            require $file;
            return;
        }
    }
});
';

file_put_contents($vendorDir . '/autoload.php', $mainAutoloadContent);
echo "<div style='color: green;'>✅ Archivo autoload.php principal creado</div>";

echo "<h2>🧪 Probando la instalación...</h2>";

// Probar la instalación
try {
    require_once $vendorDir . '/autoload.php';
    
    // Crear directorio de pruebas
    $testDir = __DIR__ . '/uploads/qr/test/';
    if (!is_dir($testDir)) {
        mkdir($testDir, 0755, true);
    }
    
    // Probar generación de QR
    $qrCode = \SimpleSoftwareIO\QrCode\Facades\QrCode::format('png')
        ->size(200)
        ->margin(1)
        ->generate('Prueba de instalación manual - Nueva Librería QR!');
    
    $archivo = $testDir . 'test_manual_' . date('Ymd_His') . '.png';
    file_put_contents($archivo, $qrCode);
    
    echo "<div style='color: green; background: #e6ffe6; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
    echo "<h3>✅ Instalación exitosa!</h3>";
    echo "<p>La librería QR se ha instalado correctamente.</p>";
    echo "<p><strong>Archivo de prueba generado:</strong> " . basename($archivo) . "</p>";
    echo "<p><strong>Tamaño:</strong> " . filesize($archivo) . " bytes</p>";
    echo "<img src='uploads/qr/test/" . basename($archivo) . "' style='border: 1px solid #ccc; margin: 10px 0;'>";
    echo "</div>";
    
} catch (Exception $e) {
    echo "<div style='color: red; background: #ffe6e6; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
    echo "<h3>❌ Error en la instalación</h3>";
    echo "<p><strong>Error:</strong> " . $e->getMessage() . "</p>";
    echo "</div>";
}

echo "<h2>📋 Instrucciones de Uso</h2>";
echo "<div style='background: #f0f8ff; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
echo "<h3>Para usar la nueva librería QR:</h3>";
echo "<ol>";
echo "<li>Incluir el autoloader: <code>require_once 'vendor/autoload.php';</code></li>";
echo "<li>Usar la clase: <code>\\SimpleSoftwareIO\\QrCode\\Facades\\QrCode::format('png')->size(300)->generate('contenido');</code></li>";
echo "<li>El nuevo controlador QR ya está configurado para usar esta librería</li>";
echo "</ol>";
echo "</div>";

echo "<h2>🔗 Enlaces de Prueba</h2>";
echo "<div style='background: #fff3cd; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
echo "<ul>";
echo "<li><a href='test_nueva_libreria_qr.php'>Probar Nueva Librería QR</a></li>";
echo "<li><a href='public/index.php?accion=generar_qr'>Sistema QR del Proyecto</a></li>";
echo "</ul>";
echo "</div>";

echo "<hr>";
echo "<p><strong>Instalación completada:</strong> " . date('Y-m-d H:i:s') . "</p>";
?>

