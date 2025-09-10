<?php
session_start();

echo "<h1>🧪 Prueba Completa del Sistema QR</h1>";

// Incluir autoload de Composer
if (file_exists('../vendor/autoload.php')) {
    require_once '../vendor/autoload.php';
    echo "<p style='color: green;'>✅ Autoload de Composer cargado</p>";
} else {
    echo "<p style='color: red;'>❌ Autoload de Composer no encontrado en ../vendor/autoload.php</p>";
    // Intentar con ruta absoluta
    if (file_exists(__DIR__ . '/../vendor/autoload.php')) {
        require_once __DIR__ . '/../vendor/autoload.php';
        echo "<p style='color: green;'>✅ Autoload de Composer cargado con ruta absoluta</p>";
    } else {
        echo "<p style='color: red;'>❌ Autoload de Composer no encontrado en ninguna ruta</p>";
        exit;
    }
}

// Conectar a la base de datos
try {
    $pdo = new PDO("mysql:host=localhost;dbname=registro;charset=utf8", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "<p style='color: green;'>✅ Conexión a base de datos exitosa</p>";
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Error de conexión: " . $e->getMessage() . "</p>";
    exit;
}

// Verificar librerías QR
echo "<h3>📚 Verificación de Librerías:</h3>";
if (class_exists('Endroid\QrCode\QrCode')) {
    echo "<p style='color: green;'>✅ Librería Endroid QrCode encontrada</p>";
} else {
    echo "<p style='color: red;'>❌ Librería Endroid QrCode NO encontrada</p>";
    exit;
}

if (class_exists('Endroid\QrCode\Writer\PngWriter')) {
    echo "<p style='color: green;'>✅ PngWriter encontrado</p>";
} else {
    echo "<p style='color: red;'>❌ PngWriter NO encontrado</p>";
    exit;
}

// Verificar controladores
echo "<h3>🔧 Verificación de Controladores:</h3>";
if (file_exists(__DIR__ . '/../src/controllers/QRController.php')) {
    require_once __DIR__ . '/../src/controllers/QRController.php';
    echo "<p style='color: green;'>✅ QRController cargado</p>";
} else {
    echo "<p style='color: red;'>❌ QRController no encontrado en " . __DIR__ . "/../src/controllers/QRController.php</p>";
    exit;
}

if (file_exists(__DIR__ . '/../src/controllers/QRSimpleController.php')) {
    require_once __DIR__ . '/../src/controllers/QRSimpleController.php';
    echo "<p style='color: green;'>✅ QRSimpleController cargado</p>";
} else {
    echo "<p style='color: red;'>❌ QRSimpleController no encontrado en " . __DIR__ . "/../src/controllers/QRSimpleController.php</p>";
    exit;
}

// Instanciar controladores
try {
    $qrController = new QRController($pdo);
    $qrSimpleController = new QRSimpleController($pdo);
    echo "<p style='color: green;'>✅ Controladores instanciados correctamente</p>";
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Error instanciando controladores: " . $e->getMessage() . "</p>";
    exit;
}

// Verificar directorios
echo "<h3>📁 Verificación de Directorios:</h3>";
$directorios = [
    '../uploads/qr/',
    '../uploads/qr/personas/',
    '../uploads/qr/eventos/',
    '../uploads/qr/estudiantes/',
    '../uploads/qr/docentes/',
    '../uploads/qr/acudientes/'
];

foreach ($directorios as $dir) {
    if (is_dir($dir)) {
        echo "<p style='color: green;'>✅ Directorio $dir existe</p>";
    } else {
        echo "<p style='color: red;'>❌ Directorio $dir NO existe</p>";
    }
}

// Probar generación de QR simple
echo "<h3>🧪 Prueba de Generación de QR:</h3>";
$contenido_prueba = json_encode([
    'tipo' => 'test',
    'id' => '999',
    'nombre' => 'Usuario de Prueba',
    'fecha' => date('Y-m-d H:i:s')
]);

$archivo_prueba = '../uploads/qr/personas/test_sistema_' . date('YmdHis') . '.png';

try {
    // Probar con QRController
    $reflection = new ReflectionClass($qrController);
    $method = $reflection->getMethod('generarQR');
    $method->setAccessible(true);
    
    echo "<p>🚀 Generando QR con QRController...</p>";
    $method->invoke($qrController, $contenido_prueba, $archivo_prueba);
    
    if (file_exists($archivo_prueba)) {
        echo "<p style='color: green;'>✅ QR generado exitosamente con QRController</p>";
        echo "<p><strong>Archivo:</strong> " . basename($archivo_prueba) . "</p>";
        echo "<p><strong>Tamaño:</strong> " . filesize($archivo_prueba) . " bytes</p>";
        
        // Mostrar la imagen
        echo "<p><strong>Vista previa:</strong></p>";
        echo "<img src='../uploads/qr/personas/" . basename($archivo_prueba) . "' alt='QR de prueba' style='border: 1px solid #ccc; max-width: 200px;'>";
    } else {
        echo "<p style='color: red;'>❌ QR no se generó con QRController</p>";
    }
    
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Error con QRController: " . $e->getMessage() . "</p>";
}

// Probar con QRSimpleController
$archivo_prueba2 = '../uploads/qr/personas/test_simple_' . date('YmdHis') . '.png';

try {
    echo "<p>🚀 Generando QR con QRSimpleController...</p>";
    $reflection2 = new ReflectionClass($qrSimpleController);
    $method2 = $reflection2->getMethod('generarQRConLibreria');
    $method2->setAccessible(true);
    
    $resultado = $method2->invoke($qrSimpleController, $contenido_prueba, $archivo_prueba2);
    
    if ($resultado && file_exists($archivo_prueba2)) {
        echo "<p style='color: green;'>✅ QR generado exitosamente con QRSimpleController</p>";
        echo "<p><strong>Archivo:</strong> " . basename($archivo_prueba2) . "</p>";
        echo "<p><strong>Tamaño:</strong> " . filesize($archivo_prueba2) . " bytes</p>";
        
        // Mostrar la imagen
        echo "<p><strong>Vista previa:</strong></p>";
        echo "<img src='../uploads/qr/personas/" . basename($archivo_prueba2) . "' alt='QR de prueba' style='border: 1px solid #ccc; max-width: 200px;'>";
    } else {
        echo "<p style='color: red;'>❌ QR no se generó con QRSimpleController</p>";
    }
    
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Error con QRSimpleController: " . $e->getMessage() . "</p>";
}

// Verificar datos de prueba en la base de datos
echo "<h3>🗄️ Verificación de Datos de Prueba:</h3>";

// Verificar estudiantes
$stmt = $pdo->query("SELECT COUNT(*) as total FROM persona WHERE tipo_persona = 'EST'");
$total_estudiantes = $stmt->fetch()['total'];
echo "<p><strong>Total de estudiantes:</strong> $total_estudiantes</p>";

// Verificar grados
$stmt = $pdo->query("SELECT COUNT(*) as total FROM grado");
$total_grados = $stmt->fetch()['total'];
echo "<p><strong>Total de grados:</strong> $total_grados</p>";

// Verificar eventos
$stmt = $pdo->query("SELECT COUNT(*) as total FROM evento");
$total_eventos = $stmt->fetch()['total'];
echo "<p><strong>Total de eventos:</strong> $total_eventos</p>";

// Probar generación masiva si hay datos
if ($total_estudiantes > 0 && $total_grados > 0) {
    echo "<h3>🚀 Prueba de Generación Masiva:</h3>";
    
    // Obtener primer grado
    $stmt = $pdo->query("SELECT * FROM grado ORDER BY descripcion LIMIT 1");
    $primer_grado = $stmt->fetch();
    
    if ($primer_grado) {
        echo "<p><strong>Probando con grado:</strong> {$primer_grado['descripcion']}</p>";
        
        // Verificar estudiantes en este grado
        $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM persona WHERE tipo_persona = 'EST' AND cod_grado = ?");
        $stmt->execute([$primer_grado['cod_grado']]);
        $estudiantes_grado = $stmt->fetch()['total'];
        
        echo "<p><strong>Estudiantes en este grado:</strong> $estudiantes_grado</p>";
        
        if ($estudiantes_grado > 0) {
            try {
                echo "<p>🚀 Ejecutando generación masiva...</p>";
                $resultado = $qrController->generarQRMasivoGrado($primer_grado['cod_grado']);
                
                echo "<h4>📊 Resultado:</h4>";
                echo "<pre>";
                print_r($resultado);
                echo "</pre>";
                
                if ($resultado['success']) {
                    echo "<p style='color: green;'>✅ Generación masiva exitosa: {$resultado['mensaje']}</p>";
                } else {
                    echo "<p style='color: red;'>❌ Generación masiva fallida: {$resultado['mensaje']}</p>";
                }
                
            } catch (Exception $e) {
                echo "<p style='color: red;'>❌ Error en generación masiva: " . $e->getMessage() . "</p>";
            }
        } else {
            echo "<p style='color: orange;'>⚠️ No hay estudiantes en este grado para probar</p>";
        }
    }
}

// Enlaces de prueba
echo "<hr>";
echo "<h3>🎯 Enlaces de Prueba:</h3>";
echo "<ul>";
echo "<li><a href='index.php?accion=generar_qr'>🔧 Sistema QR (Admin)</a></li>";
echo "<li><a href='debug_qr_completo.php'>🐛 Debug QR Completo</a></li>";
echo "<li><a href='test_qr_with_autoload.php'>✅ Prueba con Autoload</a></li>";
echo "<li><a href='index_simple.php'>🏠 Dashboard Simple</a></li>";
echo "</ul>";

// Estilos
echo "<style>
body { font-family: Arial, sans-serif; margin: 20px; }
h1, h3, h4 { color: #2c3e50; }
p { margin: 10px 0; }
pre { background: #f8f9fa; padding: 10px; border-radius: 5px; overflow-x: auto; }
ul { margin: 10px 0; }
img { max-width: 200px; }
</style>";
?>
