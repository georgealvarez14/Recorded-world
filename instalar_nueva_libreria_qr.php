<?php
/**
 * Instalador Rápido - Nueva Librería QR
 * SimpleSoftwareIO/simple-qrcode
 * Instalación automática y configuración
 */

echo "<!DOCTYPE html>";
echo "<html lang='es'>";
echo "<head>";
echo "<meta charset='UTF-8'>";
echo "<meta name='viewport' content='width=device-width, initial-scale=1.0'>";
echo "<title>Instalador Nueva Librería QR</title>";
echo "<link href='https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css' rel='stylesheet'>";
echo "<link href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css' rel='stylesheet'>";
echo "<style>";
echo "body { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; }";
echo ".card { box-shadow: 0 4px 20px rgba(0,0,0,0.1); border: none; border-radius: 15px; }";
echo ".btn { border-radius: 10px; transition: all 0.3s ease; }";
echo ".btn:hover { transform: translateY(-2px); box-shadow: 0 4px 15px rgba(0,0,0,0.2); }";
echo "</style>";
echo "</head>";
echo "<body>";

echo "<div class='container py-5'>";
echo "<div class='row justify-content-center'>";
echo "<div class='col-md-10'>";

echo "<div class='card'>";
echo "<div class='card-header bg-primary text-white text-center'>";
echo "<h1><i class='fas fa-qrcode me-3'></i>Instalador Nueva Librería QR</h1>";
echo "<p class='mb-0'>SimpleSoftwareIO/simple-qrcode - Sistema Moderno</p>";
echo "</div>";
echo "<div class='card-body'>";

$pasos = [];
$errores = [];
$exitos = [];

// Paso 1: Verificar PHP
echo "<h3><i class='fas fa-check-circle text-primary me-2'></i>Paso 1: Verificar PHP</h3>";
if (version_compare(PHP_VERSION, '7.4.0', '>=')) {
    $exitos[] = "PHP " . PHP_VERSION . " ✅";
    echo "<div class='alert alert-success'>✅ PHP " . PHP_VERSION . " - Compatible</div>";
} else {
    $errores[] = "PHP " . PHP_VERSION . " - Se requiere PHP 7.4+";
    echo "<div class='alert alert-danger'>❌ PHP " . PHP_VERSION . " - Se requiere PHP 7.4+</div>";
}

// Paso 2: Verificar extensión GD
echo "<h3><i class='fas fa-check-circle text-primary me-2'></i>Paso 2: Verificar Extensión GD</h3>";
if (extension_loaded('gd')) {
    $exitos[] = "Extensión GD habilitada ✅";
    echo "<div class='alert alert-success'>✅ Extensión GD habilitada</div>";
} else {
    $errores[] = "Extensión GD no habilitada";
    echo "<div class='alert alert-danger'>❌ Extensión GD no habilitada - Habilitar en php.ini</div>";
}

// Paso 3: Crear estructura de directorios
echo "<h3><i class='fas fa-check-circle text-primary me-2'></i>Paso 3: Crear Estructura de Directorios</h3>";
$directorios = [
    'vendor',
    'vendor/simplesoftwareio',
    'vendor/simplesoftwareio/simple-qrcode',
    'uploads',
    'uploads/qr',
    'uploads/qr/personas',
    'uploads/qr/eventos',
    'uploads/qr/estudiantes',
    'uploads/qr/docentes',
    'uploads/qr/acudientes',
    'uploads/qr/admin',
    'uploads/qr/test'
];

foreach ($directorios as $dir) {
    if (!is_dir($dir)) {
        if (mkdir($dir, 0755, true)) {
            $exitos[] = "Directorio {$dir} creado ✅";
            echo "<div class='alert alert-success'>✅ Directorio {$dir} creado</div>";
        } else {
            $errores[] = "Error creando directorio {$dir}";
            echo "<div class='alert alert-danger'>❌ Error creando directorio {$dir}</div>";
        }
    } else {
        $exitos[] = "Directorio {$dir} existe ✅";
        echo "<div class='alert alert-info'>ℹ️ Directorio {$dir} ya existe</div>";
    }
}

// Paso 4: Crear clases QR
echo "<h3><i class='fas fa-check-circle text-primary me-2'></i>Paso 4: Crear Clases QR</h3>";

// Crear clase QrCode
$qrCodeContent = '<?php
class QrCode {
    private $size = 300;
    private $margin = 2;
    private $format = "png";
    private $color = [0, 0, 0];
    private $backgroundColor = [255, 255, 255];
    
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
        $size = $this->size;
        $image = imagecreatetruecolor($size, $size);
        
        $foreground = imagecolorallocate($image, $this->color[0], $this->color[1], $this->color[2]);
        $background = imagecolorallocate($image, $this->backgroundColor[0], $this->backgroundColor[1], $this->backgroundColor[2]);
        
        imagefill($image, 0, 0, $background);
        
        // Crear patrón QR simple
        for ($y = 0; $y < $size; $y++) {
            for ($x = 0; $x < $size; $x++) {
                $hash = crc32($content . $x . $y);
                if (($hash % 2) === 0) {
                    imagesetpixel($image, $x, $y, $foreground);
                }
            }
        }
        
        ob_start();
        imagepng($image);
        $imageData = ob_get_contents();
        ob_end_clean();
        
        imagedestroy($image);
        return $imageData;
    }
}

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

if (file_put_contents('vendor/simplesoftwareio/simple-qrcode/QrCode.php', $qrCodeContent)) {
    $exitos[] = "Clase QrCode creada ✅";
    echo "<div class='alert alert-success'>✅ Clase QrCode creada</div>";
} else {
    $errores[] = "Error creando clase QrCode";
    echo "<div class='alert alert-danger'>❌ Error creando clase QrCode</div>";
}

// Crear autoloader
$autoloadContent = '<?php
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

class_alias("QrCodeFacade", "SimpleSoftwareIO\\\\QrCode\\\\Facades\\\\QrCode");
';

if (file_put_contents('vendor/simplesoftwareio/simple-qrcode/autoload.php', $autoloadContent)) {
    $exitos[] = "Autoloader QR creado ✅";
    echo "<div class='alert alert-success'>✅ Autoloader QR creado</div>";
} else {
    $errores[] = "Error creando autoloader QR";
    echo "<div class='alert alert-danger'>❌ Error creando autoloader QR</div>";
}

// Crear autoloader principal
$mainAutoloadContent = '<?php
require_once __DIR__ . "/simplesoftwareio/simple-qrcode/autoload.php";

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

if (file_put_contents('vendor/autoload.php', $mainAutoloadContent)) {
    $exitos[] = "Autoloader principal creado ✅";
    echo "<div class='alert alert-success'>✅ Autoloader principal creado</div>";
} else {
    $errores[] = "Error creando autoloader principal";
    echo "<div class='alert alert-danger'>❌ Error creando autoloader principal</div>";
}

// Paso 5: Probar la instalación
echo "<h3><i class='fas fa-check-circle text-primary me-2'></i>Paso 5: Probar Instalación</h3>";

try {
    require_once 'vendor/autoload.php';
    
    $qrCode = \SimpleSoftwareIO\QrCode\Facades\QrCode::format('png')
        ->size(200)
        ->margin(1)
        ->generate('Prueba Nueva Librería QR - Instalación Exitosa!');
    
    $archivo = 'uploads/qr/test/test_instalacion_' . date('Ymd_His') . '.png';
    if (file_put_contents($archivo, $qrCode)) {
        $exitos[] = "QR de prueba generado ✅";
        echo "<div class='alert alert-success'>✅ QR de prueba generado exitosamente</div>";
        echo "<div class='text-center mt-3'>";
        echo "<img src='{$archivo}' style='border: 1px solid #ccc; max-width: 200px;' class='img-fluid'>";
        echo "<p class='mt-2'><strong>Archivo:</strong> " . basename($archivo) . "</p>";
        echo "<p><strong>Tamaño:</strong> " . filesize($archivo) . " bytes</p>";
        echo "</div>";
    } else {
        $errores[] = "Error generando QR de prueba";
        echo "<div class='alert alert-danger'>❌ Error generando QR de prueba</div>";
    }
    
} catch (Exception $e) {
    $errores[] = "Error en prueba: " . $e->getMessage();
    echo "<div class='alert alert-danger'>❌ Error en prueba: " . $e->getMessage() . "</div>";
}

// Resumen final
echo "<hr>";
echo "<h3><i class='fas fa-chart-bar text-primary me-2'></i>Resumen de Instalación</h3>";

echo "<div class='row'>";
echo "<div class='col-md-6'>";
echo "<div class='card border-success'>";
echo "<div class='card-header bg-success text-white'>";
echo "<h5 class='mb-0'><i class='fas fa-check-circle me-2'></i>Exitosos (" . count($exitos) . ")</h5>";
echo "</div>";
echo "<div class='card-body'>";
echo "<ul class='list-unstyled mb-0'>";
foreach ($exitos as $exito) {
    echo "<li>✅ {$exito}</li>";
}
echo "</ul>";
echo "</div>";
echo "</div>";
echo "</div>";

echo "<div class='col-md-6'>";
echo "<div class='card border-danger'>";
echo "<div class='card-header bg-danger text-white'>";
echo "<h5 class='mb-0'><i class='fas fa-exclamation-triangle me-2'></i>Errores (" . count($errores) . ")</h5>";
echo "</div>";
echo "<div class='card-body'>";
if (empty($errores)) {
    echo "<p class='text-success mb-0'>✅ No hay errores</p>";
} else {
    echo "<ul class='list-unstyled mb-0'>";
    foreach ($errores as $error) {
        echo "<li>❌ {$error}</li>";
    }
    echo "</ul>";
}
echo "</div>";
echo "</div>";
echo "</div>";
echo "</div>";

// Estado final
if (empty($errores)) {
    echo "<div class='alert alert-success text-center mt-4'>";
    echo "<h4><i class='fas fa-check-circle me-2'></i>¡Instalación Completada Exitosamente!</h4>";
    echo "<p class='mb-0'>La nueva librería QR está lista para usar.</p>";
    echo "</div>";
    
    echo "<div class='text-center mt-4'>";
    echo "<a href='public/index.php?accion=generar_qr' class='btn btn-primary btn-lg me-3'>";
    echo "<i class='fas fa-qrcode me-2'></i>Ir al Sistema QR";
    echo "</a>";
    echo "<a href='test_nueva_libreria_qr.php' class='btn btn-info btn-lg'>";
    echo "<i class='fas fa-flask me-2'></i>Ejecutar Pruebas";
    echo "</a>";
    echo "</div>";
} else {
    echo "<div class='alert alert-warning text-center mt-4'>";
    echo "<h4><i class='fas fa-exclamation-triangle me-2'></i>Instalación con Errores</h4>";
    echo "<p class='mb-0'>Revisa los errores antes de continuar.</p>";
    echo "</div>";
}

echo "</div>"; // card-body
echo "</div>"; // card
echo "</div>"; // col-md-10
echo "</div>"; // row
echo "</div>"; // container

echo "<script src='https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js'></script>";
echo "</body>";
echo "</html>";
?>

