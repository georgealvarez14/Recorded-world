<?php
session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Gestión de Eventos - Recorded World</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #f5f5f5;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
        }
        h1 {
            color: #2c3e50;
            text-align: center;
            margin-bottom: 30px;
        }
        .section {
            margin-bottom: 30px;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 8px;
            background: #fafafa;
        }
        .section h2 {
            color: #34495e;
            border-bottom: 2px solid #3498db;
            padding-bottom: 10px;
        }
        .link-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 15px;
            margin-top: 15px;
        }
        .link-item {
            background: white;
            padding: 15px;
            border-radius: 5px;
            border: 1px solid #ddd;
            text-decoration: none;
            color: #2c3e50;
            transition: all 0.3s ease;
        }
        .link-item:hover {
            background: #3498db;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        .status {
            padding: 10px;
            border-radius: 5px;
            margin: 10px 0;
            font-weight: bold;
        }
        .status.success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .status.warning {
            background: #fff3cd;
            color: #856404;
            border: 1px solid #ffeaa7;
        }
        .status.error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🚀 Sistema de Gestión de Eventos - Recorded World</h1>
        
        <!-- Estado del Sistema -->
        <div class="section">
            <h2>📊 Estado del Sistema</h2>
            <div class="status success">
                ✅ Apache funcionando (puerto 80)
            </div>
            <div class="status success">
                ✅ MySQL funcionando
            </div>
            <div class="status warning">
                ⚠️ Verificar base de datos 'registro'
            </div>
        </div>

        <!-- Pruebas del Sistema -->
        <div class="section">
            <h2>🧪 Pruebas del Sistema</h2>
            <div class="link-grid">
                <a href="test.php" class="link-item">
                    🔧 Probar PHP
                </a>
                <a href="test_db.php" class="link-item">
                    🗄️ Probar Base de Datos
                </a>
                <a href="test_peticion_evento.php" class="link-item">
                    📋 Probar Peticiones de Eventos
                </a>
                <a href="test_qr_system.php" class="link-item">
                    📱 Probar Sistema QR
                </a>
                <a href="test_qr_grado.php" class="link-item">
                    🎓 Probar QR por Grado
                </a>
                <a href="debug_qr_form.php" class="link-item">
                    🐛 Debug QR Formulario
                </a>
                <a href="verificar_tablas_qr.php" class="link-item">
                    🔍 Verificar Tablas QR
                </a>
                <a href="test_redireccion_qr.php" class="link-item">
                    🔄 Debug Redirección QR
                </a>
                <a href="simular_generacion_qr.php" class="link-item">
                    🧪 Simular Generación QR
                </a>
                <a href="test_qr_fixed.php" class="link-item">
                    ✅ QR Corregido
                </a>
                <a href="debug_qr_completo.php" class="link-item">
                    🐛 Debug QR Completo
                </a>
                <a href="test_qr_with_autoload.php" class="link-item">
                    📚 QR con Autoload
                </a>
            </div>
        </div>

        <!-- Acceso Principal -->
        <div class="section">
            <h2>🏠 Acceso Principal</h2>
            <div class="link-grid">
                <a href="index.php?accion=inicio" class="link-item">
                    🏠 Página Principal
                </a>
                <a href="index.php?accion=login" class="link-item">
                    🔐 Iniciar Sesión
                </a>
            </div>
        </div>

        <!-- Funcionalidades del Sistema -->
        <div class="section">
            <h2>⚙️ Funcionalidades del Sistema</h2>
            <div class="link-grid">
                <a href="index.php?accion=crud_personas" class="link-item">
                    👥 Gestión de Personas
                </a>
                <a href="index.php?accion=crear_persona_admin" class="link-item">
                    ➕ Crear Persona
                </a>
                <a href="index.php?accion=eventos" class="link-item">
                    📅 Gestión de Eventos
                </a>
                <a href="index.php?accion=crear_evento" class="link-item">
                    ➕ Crear Evento
                </a>
            </div>
        </div>

        <!-- Documentación -->
        <div class="section">
            <h2>📚 Documentación</h2>
            <div class="link-grid">
                <a href="../README.md" class="link-item">
                    📖 README Principal
                </a>
                <a href="../FUNCIONALIDADES_COMPLETAS.md" class="link-item">
                    📋 Funcionalidades Completas
                </a>
                <a href="../GUIA_EXPOSICION.md" class="link-item">
                    🎯 Guía de Exposición
                </a>
            </div>
        </div>

        <!-- Información del Proyecto -->
        <div class="section">
            <h2>ℹ️ Información del Proyecto</h2>
            <p><strong>Ubicación:</strong> <?php echo __DIR__; ?></p>
            <p><strong>Versión de PHP:</strong> <?php echo phpversion(); ?></p>
            <p><strong>Fecha:</strong> <?php echo date('Y-m-d H:i:s'); ?></p>
        </div>
    </div>
</body>
</html>
