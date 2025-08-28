<?php
echo "<h1>🧪 Prueba de Sistema de Peticiones de Eventos</h1>";

try {
    // Conectar a la base de datos
    $pdo = new PDO("mysql:host=localhost;dbname=registro;charset=utf8", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "<p style='color: green;'>✅ Conexión exitosa a la base de datos</p>";
    
    // Verificar si existe la tabla peticiones_evento
    $stmt = $pdo->query("SHOW TABLES LIKE 'peticiones_evento'");
    if ($stmt->rowCount() == 0) {
        echo "<p style='color: red;'>❌ La tabla 'peticiones_evento' no existe</p>";
        echo "<p>Ejecuta primero: <a href='setup_database.php'>setup_database.php</a></p>";
        exit;
    }
    
    echo "<p style='color: green;'>✅ Tabla 'peticiones_evento' existe</p>";
    
    // Verificar si hay docentes en el sistema
    $stmt = $pdo->query("SELECT COUNT(*) FROM persona WHERE tipo_persona = 'DOC'");
    $docentes_count = $stmt->fetchColumn();
    
    if ($docentes_count == 0) {
        echo "<p style='color: orange;'>⚠️ No hay docentes en el sistema</p>";
        echo "<p>Creando un docente de prueba...</p>";
        
        // Crear un docente de prueba
        $stmt = $pdo->prepare("INSERT INTO persona (nom_user, correo_user, contrasena_user, tipo_persona) VALUES (?, ?, ?, ?)");
        $stmt->execute(['Docente Prueba', 'docente@test.com', '123456', 'DOC']);
        $docente_id = $pdo->lastInsertId();
        
        echo "<p style='color: green;'>✅ Docente de prueba creado con ID: $docente_id</p>";
    } else {
        // Obtener el primer docente disponible
        $stmt = $pdo->query("SELECT id_user FROM persona WHERE tipo_persona = 'DOC' LIMIT 1");
        $docente_id = $stmt->fetchColumn();
        echo "<p style='color: green;'>✅ Usando docente existente con ID: $docente_id</p>";
    }
    
    // Verificar si ya existe una petición de prueba
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM peticiones_evento WHERE nombre_evento = 'Evento de Prueba del Sistema'");
    $peticion_existe = $stmt->fetchColumn();
    
    if ($peticion_existe > 0) {
        echo "<p style='color: orange;'>⚠️ Ya existe una petición de prueba</p>";
    } else {
        // Crear una petición de evento de prueba
        $stmt = $pdo->prepare("
            INSERT INTO peticiones_evento (
                docente_id, nombre_evento, descripcion, fecha_propuesta, 
                hora_propuesta, ubicacion, materia, estado
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ");
        
        $stmt->execute([
            $docente_id,
            'Evento de Prueba del Sistema',
            'Este es un evento de prueba para verificar el sistema de aprobación automática',
            date('Y-m-d', strtotime('+7 days')), // 7 días en el futuro
            '14:00:00',
            'Auditorio Principal',
            'MA',
            'PENDIENTE'
        ]);
        
        echo "<p style='color: green;'>✅ Petición de evento de prueba creada exitosamente</p>";
    }
    
    // Mostrar peticiones existentes
    echo "<h3>📋 Peticiones Existentes:</h3>";
    $stmt = $pdo->query("
        SELECT pe.*, p.nom_user as docente_nombre 
        FROM peticiones_evento pe 
        JOIN persona p ON pe.docente_id = p.id_user 
        ORDER BY pe.fecha_peticion DESC
    ");
    $peticiones = $stmt->fetchAll();
    
    if (empty($peticiones)) {
        echo "<p style='color: orange;'>No hay peticiones de eventos</p>";
    } else {
        echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
        echo "<tr style='background-color: #f0f0f0;'>";
        echo "<th>ID</th><th>Evento</th><th>Docente</th><th>Fecha</th><th>Estado</th>";
        echo "</tr>";
        
        foreach ($peticiones as $peticion) {
            echo "<tr>";
            echo "<td>{$peticion['id']}</td>";
            echo "<td>{$peticion['nombre_evento']}</td>";
            echo "<td>{$peticion['docente_nombre']}</td>";
            echo "<td>{$peticion['fecha_propuesta']}</td>";
            echo "<td>{$peticion['estado']}</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
    
    // Mostrar eventos existentes
    echo "<h3>📅 Eventos Existentes:</h3>";
    $stmt = $pdo->query("SELECT * FROM evento ORDER BY fecha_inicio DESC");
    $eventos = $stmt->fetchAll();
    
    if (empty($eventos)) {
        echo "<p style='color: orange;'>No hay eventos creados</p>";
    } else {
        echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
        echo "<tr style='background-color: #f0f0f0;'>";
        echo "<th>Código</th><th>Evento</th><th>Fecha</th><th>Materia</th>";
        echo "</tr>";
        
        foreach ($eventos as $evento) {
            echo "<tr>";
            echo "<td>{$evento['cod_evento']}</td>";
            echo "<td>{$evento['nom_evento']}</td>";
            echo "<td>{$evento['fecha_inicio']}</td>";
            echo "<td>{$evento['materia']}</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
    
    echo "<hr>";
    echo "<h3>🎯 Próximos Pasos:</h3>";
    echo "<ul>";
    echo "<li><a href='index.php?accion=peticiones_eventos_admin'>🔧 Ir a Gestión de Peticiones (Admin)</a></li>";
    echo "<li><a href='test.php'>🧪 Probar PHP</a></li>";
    echo "<li><a href='test_db.php'>🗄️ Probar Base de Datos</a></li>";
    echo "<li><a href='index_simple.php'>🏠 Panel Principal</a></li>";
    echo "</ul>";
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>❌ Error de conexión: " . $e->getMessage() . "</p>";
    echo "<p>Verifica que la base de datos esté configurada correctamente</p>";
}
?>
