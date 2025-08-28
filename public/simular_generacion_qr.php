<?php
session_start();

echo "<h1>🧪 Simulación Completa: Generación de QR</h1>";

// Verificar si el usuario está logueado como admin
if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
    echo "<p style='color: red;'>❌ Debes estar logueado como administrador para probar esto</p>";
    echo "<p><a href='index.php?accion=login'>🔐 Ir a Login</a></p>";
    exit;
}

echo "<p style='color: green;'>✅ Usuario logueado como administrador: {$_SESSION['usuario_nombre']}</p>";

// Simular el proceso completo
echo "<h3>🔄 Simulando Proceso de Generación de QR por Grado</h3>";

try {
    // Conectar a la base de datos
    $pdo = new PDO("mysql:host=localhost;dbname=registro;charset=utf8", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "<p style='color: green;'>✅ Conexión a base de datos exitosa</p>";
    
    // Incluir el controlador
    require_once '../src/controllers/QRController.php';
    $qrController = new QRController($pdo);
    echo "<p style='color: green;'>✅ QRController cargado</p>";
    
    // Obtener grados disponibles
    $stmt = $pdo->query("SELECT * FROM grado ORDER BY descripcion LIMIT 1");
    $grados = $stmt->fetchAll();
    
    if (empty($grados)) {
        echo "<p style='color: red;'>❌ No hay grados en la base de datos</p>";
        exit;
    }
    
    $primer_grado = $grados[0];
    echo "<p><strong>Probando con grado:</strong> {$primer_grado['descripcion']} (código: {$primer_grado['cod_grado']})</p>";
    
    // Verificar estudiantes en este grado
    $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM persona WHERE tipo_persona = 'EST' AND cod_grado = ?");
    $stmt->execute([$primer_grado['cod_grado']]);
    $total_estudiantes = $stmt->fetch()['total'];
    
    echo "<p><strong>Total de estudiantes en este grado:</strong> {$total_estudiantes}</p>";
    
    if ($total_estudiantes == 0) {
        echo "<p style='color: orange;'>⚠️ No hay estudiantes en este grado para generar QR</p>";
        echo "<p><a href='verificar_tablas_qr.php'>🔍 Verificar Tablas QR</a></p>";
        exit;
    }
    
    // Simular la generación de QR
    echo "<h4>🚀 Ejecutando generarQRMasivoGrado...</h4>";
    
    $resultado = $qrController->generarQRMasivoGrado($primer_grado['cod_grado']);
    
    echo "<h4>📊 Resultado de la Generación:</h4>";
    echo "<pre>";
    print_r($resultado);
    echo "</pre>";
    
    if ($resultado['success']) {
        echo "<p style='color: green;'>✅ Generación exitosa: {$resultado['mensaje']}</p>";
        echo "<ul>";
        echo "<li><strong>Total de estudiantes:</strong> {$resultado['total']}</li>";
        echo "<li><strong>QR generados:</strong> {$resultado['generados']}</li>";
        if (!empty($resultado['errores'])) {
            echo "<li><strong>Errores:</strong> " . implode(', ', $resultado['errores']) . "</li>";
        }
        echo "</ul>";
        
        // Verificar que se actualizó la base de datos
        $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM persona WHERE tipo_persona = 'EST' AND cod_grado = ? AND codigo_qr IS NOT NULL");
        $stmt->execute([$primer_grado['cod_grado']]);
        $total_con_qr = $stmt->fetch()['total'];
        
        echo "<p><strong>Estudiantes con QR en la base de datos:</strong> {$total_con_qr}</p>";
        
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
                    echo "<li>{$nombre_archivo} ({$tamaño} bytes)</li>";
                }
                echo "</ul>";
            }
        }
        
    } else {
        echo "<p style='color: red;'>❌ Generación fallida: {$resultado['mensaje']}</p>";
    }
    
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Error durante la simulación: " . $e->getMessage() . "</p>";
    echo "<p><strong>Stack trace:</strong></p>";
    echo "<pre>" . $e->getTraceAsString() . "</pre>";
}

// Ahora simular el proceso de redirección
echo "<hr>";
echo "<h3>🔄 Simulando Proceso de Redirección</h3>";

echo "<p><strong>Paso 1:</strong> Usuario hace clic en 'Generar QR para el Grado'</p>";
echo "<p><strong>Paso 2:</strong> Formulario envía POST a index.php con accion=generar_qr_masivo_grado</p>";
echo "<p><strong>Paso 3:</strong> Sistema procesa la acción y genera los QR</p>";
echo "<p><strong>Paso 4:</strong> Sistema redirige a index.php?accion=generar_qr</p>";

echo "<h4>🧪 Prueba de Redirección:</h4>";
echo "<p>Haz clic en el siguiente enlace para probar si la redirección funciona:</p>";
echo "<a href='index.php?accion=generar_qr' class='btn btn-primary'>🔧 Ir a Sistema de QR</a>";

echo "<h4>🔍 Verificación de Estado:</h4>";
echo "<p>Después de la generación, verifica:</p>";
echo "<ul>";
echo "<li>¿Se muestran los mensajes de éxito/error?</li>";
echo "<li>¿Se generaron los archivos QR?</li>";
echo "<li>¿Se actualizó la base de datos?</li>";
echo "<li>¿Permaneciste en la página de QR?</li>";
echo "</ul>";

echo "<hr>";
echo "<h3>🎯 Enlaces de Prueba:</h3>";
echo "<ul>";
echo "<li><a href='test_redireccion_qr.php'>🔄 Debug Redirección QR</a></li>";
echo "<li><a href='verificar_tablas_qr.php'>🔍 Verificar Tablas QR</a></li>";
echo "<li><a href='debug_qr_form.php'>🐛 Debug QR Formulario</a></li>";
echo "<li><a href='index_simple.php'>🏠 Dashboard Simple</a></li>";
echo "</ul>";

// Estilos para los botones
echo "<style>
.btn {
    display: inline-block;
    padding: 10px 20px;
    background-color: #007bff;
    color: white;
    text-decoration: none;
    border-radius: 5px;
    margin: 5px;
}
.btn:hover {
    background-color: #0056b3;
    color: white;
    text-decoration: none;
}
</style>";
?>
