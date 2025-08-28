<?php
session_start();

echo "<h1>🐛 Debug Completo: Sistema de QR</h1>";

// Verificar estado de la sesión
echo "<h3>📋 Estado de la Sesión:</h3>";
if (isset($_SESSION['usuario_id'])) {
    echo "<p style='color: green;'>✅ Usuario ID: {$_SESSION['usuario_id']}</p>";
    echo "<p style='color: green;'>✅ Nombre: {$_SESSION['usuario_nombre']}</p>";
    echo "<p style='color: green;'>✅ Tipo: {$_SESSION['usuario_tipo']}</p>";
} else {
    echo "<p style='color: red;'>❌ No hay sesión activa</p>";
}

// Verificar conexión a base de datos
echo "<h3>🗄️ Verificación de Base de Datos:</h3>";
try {
    $pdo = new PDO("mysql:host=localhost;dbname=registro;charset=utf8", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "<p style='color: green;'>✅ Conexión a base de datos exitosa</p>";
    
    // Verificar tablas necesarias
    $tablas = ['persona', 'grado', 'evento', 'materias', 'ciudad'];
    foreach ($tablas as $tabla) {
        try {
            $stmt = $pdo->query("SELECT COUNT(*) as total FROM $tabla");
            $total = $stmt->fetch()['total'];
            echo "<p style='color: green;'>✅ Tabla $tabla: $total registros</p>";
        } catch (Exception $e) {
            echo "<p style='color: red;'>❌ Error en tabla $tabla: " . $e->getMessage() . "</p>";
        }
    }
    
    // Verificar estudiantes por grado
    echo "<h4>👥 Estudiantes por Grado:</h4>";
    $stmt = $pdo->query("SELECT g.descripcion, COUNT(p.id_user) as total FROM grado g LEFT JOIN persona p ON p.cod_grado = g.cod_grado AND p.tipo_persona = 'EST' GROUP BY g.cod_grado");
    $grados = $stmt->fetchAll();
    foreach ($grados as $grado) {
        echo "<p>• {$grado['descripcion']}: {$grado['total']} estudiantes</p>";
    }
    
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Error de conexión: " . $e->getMessage() . "</p>";
    exit;
}

// Verificar librerías QR
echo "<h3>📚 Verificación de Librerías QR:</h3>";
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

// Verificar controlador QR
echo "<h3>🔧 Verificación del Controlador QR:</h3>";
if (file_exists('../src/controllers/QRController.php')) {
    echo "<p style='color: green;'>✅ QRController.php existe</p>";
    
    try {
        require_once '../src/controllers/QRController.php';
        $qrController = new QRController($pdo);
        echo "<p style='color: green;'>✅ QRController instanciado correctamente</p>";
        
        // Verificar directorios QR
        $qr_dir = '../uploads/qr/';
        if (is_dir($qr_dir)) {
            echo "<p style='color: green;'>✅ Directorio QR principal existe</p>";
            
            $subdirs = ['personas', 'eventos', 'estudiantes', 'docentes', 'acudientes'];
            foreach ($subdirs as $subdir) {
                if (is_dir($qr_dir . $subdir)) {
                    echo "<p style='color: green;'>✅ Subdirectorio $subdir existe</p>";
                } else {
                    echo "<p style='color: red;'>❌ Subdirectorio $subdir NO existe</p>";
                }
            }
        } else {
            echo "<p style='color: red;'>❌ Directorio QR principal NO existe</p>";
        }
        
    } catch (Exception $e) {
        echo "<p style='color: red;'>❌ Error instanciando QRController: " . $e->getMessage() . "</p>";
        echo "<p><strong>Stack trace:</strong></p>";
        echo "<pre>" . $e->getTraceAsString() . "</pre>";
    }
    
} else {
    echo "<p style='color: red;'>❌ QRController.php NO existe</p>";
}

// Simular proceso de generación de QR
echo "<h3>🧪 Simulación de Proceso de Generación:</h3>";

if (isset($_SESSION['usuario_id']) && $_SESSION['usuario_tipo'] === 'ADM') {
    echo "<p style='color: green;'>✅ Usuario es administrador, puede proceder</p>";
    
    try {
        // Obtener primer grado disponible
        $stmt = $pdo->query("SELECT * FROM grado ORDER BY descripcion LIMIT 1");
        $primer_grado = $stmt->fetch();
        
        if ($primer_grado) {
            echo "<p><strong>Probando con grado:</strong> {$primer_grado['descripcion']} (código: {$primer_grado['cod_grado']})</p>";
            
            // Verificar estudiantes en este grado
            $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM persona WHERE tipo_persona = 'EST' AND cod_grado = ?");
            $stmt->execute([$primer_grado['cod_grado']]);
            $total_estudiantes = $stmt->fetch()['total'];
            
            echo "<p><strong>Total de estudiantes en este grado:</strong> $total_estudiantes</p>";
            
            if ($total_estudiantes > 0) {
                // Simular generación de QR
                echo "<h4>🚀 Ejecutando generarQRMasivoGrado...</h4>";
                
                if (isset($qrController)) {
                    $resultado = $qrController->generarQRMasivoGrado($primer_grado['cod_grado']);
                    
                    echo "<h4>📊 Resultado de la Generación:</h4>";
                    echo "<pre>";
                    print_r($resultado);
                    echo "</pre>";
                    
                    if ($resultado['success']) {
                        echo "<p style='color: green;'>✅ Generación exitosa: {$resultado['mensaje']}</p>";
                        
                        // Verificar archivos generados
                        $qr_dir = '../uploads/qr/personas/';
                        if (is_dir($qr_dir)) {
                            $archivos = glob($qr_dir . '*.png');
                            echo "<p><strong>Archivos QR en el directorio:</strong> " . count($archivos) . "</p>";
                            
                            if (count($archivos) > 0) {
                                echo "<p><strong>Últimos archivos generados:</strong></p>";
                                echo "<ul>";
                                $ultimos_archivos = array_slice($archivos, -5);
                                foreach ($ultimos_archivos as $archivo) {
                                    $nombre_archivo = basename($archivo);
                                    $tamaño = filesize($archivo);
                                    echo "<li>$nombre_archivo ($tamaño bytes)</li>";
                                }
                                echo "</ul>";
                            }
                        }
                    } else {
                        echo "<p style='color: red;'>❌ Generación fallida: {$resultado['mensaje']}</p>";
                    }
                } else {
                    echo "<p style='color: red;'>❌ QRController no está disponible</p>";
                }
            } else {
                echo "<p style='color: orange;'>⚠️ No hay estudiantes en este grado para generar QR</p>";
            }
        } else {
            echo "<p style='color: red;'>❌ No hay grados en la base de datos</p>";
        }
        
    } catch (Exception $e) {
        echo "<p style='color: red;'>❌ Error durante la simulación: " . $e->getMessage() . "</p>";
        echo "<p><strong>Stack trace:</strong></p>";
        echo "<pre>" . $e->getTraceAsString() . "</pre>";
    }
    
} else {
    echo "<p style='color: red;'>❌ Usuario no es administrador o no está logueado</p>";
}

// Verificar rutas en index.php
echo "<h3>🔍 Verificación de Rutas en index.php:</h3>";
if (file_exists('index.php')) {
    $content = file_get_contents('index.php');
    
    $rutas_qr = [
        'generar_qr_masivo_grado',
        'generar_qr_masivo_tipo',
        'generar_qr_masivo_eventos',
        'generar_qr_persona',
        'generar_qr_evento'
    ];
    
    foreach ($rutas_qr as $ruta) {
        if (strpos($content, "case '$ruta':") !== false) {
            echo "<p style='color: green;'>✅ Ruta '$ruta' encontrada en index.php</p>";
        } else {
            echo "<p style='color: red;'>❌ Ruta '$ruta' NO encontrada en index.php</p>";
        }
    }
} else {
    echo "<p style='color: red;'>❌ index.php no existe</p>";
}

// Enlaces de prueba
echo "<hr>";
echo "<h3>🎯 Enlaces de Prueba:</h3>";
echo "<ul>";
echo "<li><a href='index.php?accion=generar_qr'>🔧 Ir a Sistema de QR (Admin)</a></li>";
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
</style>";
?>
