<?php
/**
 * Test simple para verificar que el navegador puede cargar PHP
 */

// Configurar timeout
set_time_limit(300);
ini_set('memory_limit', '256M');

// Iniciar sesión
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test de Navegador</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1>🧪 Test de Navegador</h1>
        
        <div class="alert alert-success">
            <h4>✅ PHP Funcionando</h4>
            <p>El servidor PHP está funcionando correctamente.</p>
        </div>
        
        <div class="alert alert-info">
            <h4>📊 Información del Sistema</h4>
            <ul>
                <li><strong>PHP Version:</strong> <?php echo PHP_VERSION; ?></li>
                <li><strong>Memoria:</strong> <?php echo ini_get('memory_limit'); ?></li>
                <li><strong>Timeout:</strong> <?php echo ini_get('max_execution_time'); ?> segundos</li>
                <li><strong>Sesión:</strong> <?php echo session_status() === PHP_SESSION_ACTIVE ? 'Activa' : 'Inactiva'; ?></li>
            </ul>
        </div>
        
        <div class="alert alert-warning">
            <h4>🔧 Test de Base de Datos</h4>
            <?php
            try {
                $pdo = new PDO("mysql:host=localhost;dbname=registro;charset=utf8", "root", "");
                $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                echo "<p class='text-success'>✅ Base de datos conectada correctamente</p>";
            } catch (PDOException $e) {
                echo "<p class='text-danger'>❌ Error de base de datos: " . $e->getMessage() . "</p>";
            }
            ?>
        </div>
        
        <div class="alert alert-primary">
            <h4>📁 Test de Archivos</h4>
            <?php
            $archivos = [
                'public/index.php' => 'Archivo principal',
                'src/controllers/QRController.php' => 'Controlador QR',
                'src/controllers/QRSystemController.php' => 'Sistema QR',
                'config_simple.php' => 'Configuración'
            ];
            
            foreach ($archivos as $archivo => $descripcion) {
                if (file_exists($archivo)) {
                    echo "<p class='text-success'>✅ {$descripcion}: {$archivo}</p>";
                } else {
                    echo "<p class='text-danger'>❌ {$descripcion}: {$archivo} NO existe</p>";
                }
            }
            ?>
        </div>
        
        <div class="alert alert-secondary">
            <h4>🌐 Test de Navegación</h4>
            <p>Si puedes ver esta página, el servidor web está funcionando correctamente.</p>
            <a href="public/index.php" class="btn btn-primary">Probar Archivo Principal</a>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>


