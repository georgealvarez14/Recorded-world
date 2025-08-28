<?php
echo "<h1>🧪 Prueba del Sistema de QR</h1>";

try {
    // Conectar a la base de datos
    $pdo = new PDO("mysql:host=localhost;dbname=registro;charset=utf8", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "<p style='color: green;'>✅ Conexión exitosa a la base de datos</p>";
    
    // Verificar si existe la tabla persona
    $stmt = $pdo->query("SHOW TABLES LIKE 'persona'");
    if ($stmt->rowCount() == 0) {
        echo "<p style='color: red;'>❌ La tabla 'persona' no existe</p>";
        echo "<p>Ejecuta primero: <a href='setup_database.php'>setup_database.php</a></p>";
        exit;
    }
    
    echo "<p style='color: green;'>✅ Tabla 'persona' existe</p>";
    
    // Verificar si existe la tabla evento
    $stmt = $pdo->query("SHOW TABLES LIKE 'evento'");
    if ($stmt->rowCount() == 0) {
        echo "<p style='color: red;'>❌ La tabla 'evento' no existe</p>";
        echo "<p>Ejecuta primero: <a href='setup_database.php'>setup_database.php</a></p>";
        exit;
    }
    
    echo "<p style='color: green;'>✅ Tabla 'evento' existe</p>";
    
    // Verificar si existe la tabla grado
    $stmt = $pdo->query("SHOW TABLES LIKE 'grado'");
    if ($stmt->rowCount() == 0) {
        echo "<p style='color: red;'>❌ La tabla 'grado' no existe</p>";
        echo "<p>Ejecuta primero: <a href='setup_database.php'>setup_database.php</a></p>";
        exit;
    }
    
    echo "<p style='color: green;'>✅ Tabla 'grado' existe</p>";
    
    // Verificar si existe la tabla materias
    $stmt = $pdo->query("SHOW TABLES LIKE 'materias'");
    if ($stmt->rowCount() == 0) {
        echo "<p style='color: red;'>❌ La tabla 'materias' no existe</p>";
        echo "<p>Ejecuta primero: <a href='setup_database.php'>setup_database.php</a></p>";
        exit;
    }
    
    echo "<p style='color: green;'>✅ Tabla 'materias' existe</p>";
    
    // Verificar si existe la tabla ciudad
    $stmt = $pdo->query("SHOW TABLES LIKE 'ciudad'");
    if ($stmt->rowCount() == 0) {
        echo "<p style='color: red;'>❌ La tabla 'ciudad' no existe</p>";
        echo "<p>Ejecuta primero: <a href='setup_database.php'>setup_database.php</a></p>";
        exit;
    }
    
    echo "<p style='color: green;'>✅ Tabla 'ciudad' existe</p>";
    
    // Verificar si hay personas en el sistema
    $stmt = $pdo->query("SELECT COUNT(*) FROM persona");
    $personas_count = $stmt->fetchColumn();
    
    if ($personas_count == 0) {
        echo "<p style='color: orange;'>⚠️ No hay personas en el sistema</p>";
        echo "<p>Ejecuta primero: <a href='setup_database.php'>setup_database.php</a></p>";
        exit;
    }
    
    echo "<p style='color: green;'>✅ Hay $personas_count personas en el sistema</p>";
    
    // Verificar si hay eventos en el sistema
    $stmt = $pdo->query("SELECT COUNT(*) FROM evento");
    $eventos_count = $stmt->fetchColumn();
    
    if ($eventos_count == 0) {
        echo "<p style='color: orange;'>⚠️ No hay eventos en el sistema</p>";
        echo "<p>Ejecuta primero: <a href='setup_database.php'>setup_database.php</a></p>";
        exit;
    }
    
    echo "<p style='color: green;'>✅ Hay $eventos_count eventos en el sistema</p>";
    
    // Verificar si hay grados en el sistema
    $stmt = $pdo->query("SELECT COUNT(*) FROM grado");
    $grados_count = $stmt->fetchColumn();
    
    if ($grados_count == 0) {
        echo "<p style='color: orange;'>⚠️ No hay grados en el sistema</p>";
        echo "<p>Ejecuta primero: <a href='setup_database.php'>setup_database.php</a></p>";
        exit;
    }
    
    echo "<p style='color: green;'>✅ Hay $grados_count grados en el sistema</p>";
    
    // Verificar si hay materias en el sistema
    $stmt = $pdo->query("SELECT COUNT(*) FROM materias");
    $materias_count = $stmt->fetchColumn();
    
    if ($materias_count == 0) {
        echo "<p style='color: orange;'>⚠️ No hay materias en el sistema</p>";
        echo "<p>Ejecuta primero: <a href='setup_database.php'>setup_database.php</a></p>";
        exit;
    }
    
    echo "<p style='color: green;'>✅ Hay $materias_count materias en el sistema</p>";
    
    // Verificar si hay ciudades en el sistema
    $stmt = $pdo->query("SELECT COUNT(*) FROM ciudad");
    $ciudades_count = $stmt->fetchColumn();
    
    if ($ciudades_count == 0) {
        echo "<p style='color: orange;'>⚠️ No hay ciudades en el sistema</p>";
        echo "<p>Ejecuta primero: <a href='setup_database.php'>setup_database.php</a></p>";
        exit;
    }
    
    echo "<p style='color: green;'>✅ Hay $ciudades_count ciudades en el sistema</p>";
    
    // Verificar si existe el controlador QR
    if (!file_exists('../src/controllers/QRController.php')) {
        echo "<p style='color: red;'>❌ El controlador QRController.php no existe</p>";
        exit;
    }
    
    echo "<p style='color: green;'>✅ Controlador QRController.php existe</p>";
    
    // Verificar si existe la vista de generar QR
    if (!file_exists('../src/vistas/admin/generar_qr.php')) {
        echo "<p style='color: red;'>❌ La vista generar_qr.php no existe</p>";
        exit;
    }
    
    echo "<p style='color: green;'>✅ Vista generar_qr.php existe</p>";
    
    // Verificar directorios de uploads
    $directorios = [
        '../uploads/',
        '../uploads/qr/',
        '../uploads/qr/personas/',
        '../uploads/qr/eventos/',
        '../uploads/qr/estudiantes/',
        '../uploads/qr/docentes/',
        '../uploads/qr/acudientes/'
    ];
    
    foreach ($directorios as $dir) {
        if (!is_dir($dir)) {
            echo "<p style='color: orange;'>⚠️ Creando directorio: $dir</p>";
            mkdir($dir, 0777, true);
        } else {
            echo "<p style='color: green;'>✅ Directorio existe: $dir</p>";
        }
    }
    
    // Mostrar estadísticas actuales
    echo "<h3>📊 Estadísticas Actuales del Sistema:</h3>";
    
    // Personas por tipo
    $stmt = $pdo->query("
        SELECT tipo_persona, COUNT(*) as total 
        FROM persona 
        GROUP BY tipo_persona
    ");
    $tipos_persona = $stmt->fetchAll();
    
    echo "<table border='1' style='border-collapse: collapse; width: 100%; margin: 10px 0;'>";
    echo "<tr style='background-color: #f0f0f0;'>";
    echo "<th>Tipo de Persona</th><th>Total</th>";
    echo "</tr>";
    
    foreach ($tipos_persona as $tipo) {
        echo "<tr>";
        echo "<td>{$tipo['tipo_persona']}</td>";
        echo "<td>{$tipo['total']}</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    // Grados disponibles
    $stmt = $pdo->query("SELECT cod_grado, descripcion FROM grado ORDER BY cod_grado");
    $grados = $stmt->fetchAll();
    
    echo "<h4>📚 Grados Disponibles:</h4>";
    echo "<table border='1' style='border-collapse: collapse; width: 100%; margin: 10px 0;'>";
    echo "<tr style='background-color: #f0f0f0;'>";
    echo "<th>Código</th><th>Descripción</th>";
    echo "</tr>";
    
    foreach ($grados as $grado) {
        echo "<tr>";
        echo "<td>{$grado['cod_grado']}</td>";
        echo "<td>{$grado['descripcion']}</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    // Materias disponibles
    $stmt = $pdo->query("SELECT cod_categoria, descripcion FROM materias ORDER BY cod_categoria");
    $materias = $stmt->fetchAll();
    
    echo "<h4>📖 Materias Disponibles:</h4>";
    echo "<table border='1' style='border-collapse: collapse; width: 100%; margin: 10px 0;'>";
    echo "<tr style='background-color: #f0f0f0;'>";
    echo "<th>Código</th><th>Descripción</th>";
    echo "</tr>";
    
    foreach ($materias as $materia) {
        echo "<tr>";
        echo "<td>{$materia['cod_categoria']}</td>";
        echo "<td>{$materia['descripcion']}</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    // Ciudades disponibles
    $stmt = $pdo->query("SELECT cod_ciudad, descripcion FROM ciudad ORDER BY cod_ciudad");
    $ciudades = $stmt->fetchAll();
    
    echo "<h4>🏙️ Ciudades Disponibles:</h4>";
    echo "<table border='1' style='border-collapse: collapse; width: 100%; margin: 10px 0;'>";
    echo "<tr style='background-color: #f0f0f0;'>";
    echo "<th>Código</th><th>Descripción</th>";
    echo "</tr>";
    
    foreach ($ciudades as $ciudad) {
        echo "<tr>";
        echo "<td>{$ciudad['cod_ciudad']}</td>";
        echo "<td>{$ciudad['descripcion']}</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    echo "<hr>";
    echo "<h3>🎯 Próximos Pasos para Probar el Sistema QR:</h3>";
    echo "<ul>";
    echo "<li><a href='index.php?accion=generar_qr'>🔧 Ir a Sistema de QR (Admin)</a></li>";
    echo "<li><a href='index.php?accion=crud_personas'>👥 Gestionar Personas</a></li>";
    echo "<li><a href='index.php?accion=crud_eventos'>📅 Gestionar Eventos</a></li>";
    echo "<li><a href='test_peticion_evento.php'>📋 Probar Peticiones de Eventos</a></li>";
    echo "<li><a href='test.php'>🧪 Probar PHP</a></li>";
    echo "<li><a href='test_db.php'>🗄️ Probar Base de Datos</a></li>";
    echo "<li><a href='index_simple.php'>🏠 Panel Principal</a></li>";
    echo "</ul>";
    
    echo "<h4>🔑 Funcionalidades QR Disponibles:</h4>";
    echo "<ul>";
    echo "<li><strong>Generar QR Individual:</strong> Para personas y eventos específicos</li>";
    echo "<li><strong>Generar QR Masivo por Grado:</strong> Para todos los estudiantes de un grado</li>";
    echo "<li><strong>Generar QR Masivo por Tipo:</strong> Para todos los estudiantes, docentes, etc.</li>";
    echo "<li><strong>Generar QR para Todos los Eventos:</strong> Genera QR para todos los eventos del sistema</li>";
    echo "<li><strong>Eliminar QR:</strong> Elimina QR específicos de personas</li>";
    echo "</ul>";
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>❌ Error de conexión: " . $e->getMessage() . "</p>";
    echo "<p>Verifica que la base de datos esté configurada correctamente</p>";
}
?>
