<?php
/**
 * Vista de Generación Masiva de QR
 * Diseño sencillo y limpio
 */

// Incluir controlador
require_once __DIR__ . '/../../controllers/QRSystemController.php';
$qrSystem = new QRSystemController($pdo);

// Obtener datos necesarios
$grados = $qrSystem->obtenerGrados();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Generación Masiva QR - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .main-container {
            background: white;
            border-radius: 8px;
            margin: 20px;
            padding: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .header-section {
            text-align: center;
            margin-bottom: 40px;
            padding: 30px;
            background: #28a745;
            border-radius: 8px;
            color: white;
        }

        .header-title {
            font-size: 2.2rem;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .header-subtitle {
            font-size: 1rem;
            opacity: 0.9;
        }

        .generation-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }

        .generation-card {
            background: white;
            border-radius: 8px;
            padding: 25px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            border-left: 4px solid #28a745;
            transition: all 0.3s ease;
        }

        .generation-card:hover {
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }

        .card-header {
            text-align: center;
            margin-bottom: 20px;
        }

        .card-icon {
            font-size: 3rem;
            margin-bottom: 10px;
            display: block;
        }

        .card-title {
            font-size: 1.3rem;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 8px;
        }

        .card-description {
            color: #6c757d;
            font-size: 0.9rem;
            line-height: 1.4;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            font-weight: 500;
            color: #2c3e50;
            margin-bottom: 6px;
        }

        .form-select {
            border-radius: 6px;
            border: 1px solid #ced4da;
            padding: 10px 12px;
            transition: all 0.3s ease;
        }

        .form-select:focus {
            border-color: #28a745;
            box-shadow: 0 0 0 0.2rem rgba(40,167,69,0.25);
        }

        .btn-generation {
            border-radius: 6px;
            padding: 12px 20px;
            font-weight: 500;
            transition: all 0.3s ease;
            border: none;
            width: 100%;
        }

        .btn-generation:hover {
            transform: translateY(-1px);
        }

        .btn-primary {
            background: #007bff;
        }

        .btn-primary:hover {
            background: #0056b3;
        }

        .btn-success {
            background: #28a745;
        }

        .btn-success:hover {
            background: #1e7e34;
        }

        .btn-warning {
            background: #ffc107;
            color: #212529;
        }

        .btn-warning:hover {
            background: #e0a800;
        }

        .btn-info {
            background: #17a2b8;
        }

        .btn-info:hover {
            background: #138496;
        }

        .info-section {
            background: white;
            border-radius: 8px;
            padding: 25px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .section-title {
            font-size: 1.4rem;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
        }

        .section-title i {
            margin-right: 10px;
            color: #28a745;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
        }

        .info-card h6 {
            color: #2c3e50;
            font-weight: 600;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
        }

        .info-card h6 i {
            margin-right: 8px;
            color: #28a745;
        }

        .info-card ul {
            list-style: none;
            padding: 0;
        }

        .info-card li {
            padding: 6px 0;
            color: #6c757d;
            border-bottom: 1px solid #f1f3f4;
            font-size: 0.9rem;
        }

        .info-card li:last-child {
            border-bottom: none;
        }

        .info-card li::before {
            content: '•';
            color: #28a745;
            font-weight: bold;
            margin-right: 8px;
        }

        @media (max-width: 768px) {
            .generation-grid {
                grid-template-columns: 1fr;
            }
            
            .header-title {
                font-size: 1.8rem;
            }
            
            .main-container {
                margin: 10px;
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <!-- Navegación -->
    <?php include __DIR__ . '/../../includes/qr_navigation.php'; ?>
    
    <div class="main-container">
        <!-- Header -->
        <div class="header-section">
            <h1 class="header-title">
                <i class="fas fa-users me-2"></i>
                Generación Masiva de QR
            </h1>
            <p class="header-subtitle">Genera códigos QR para múltiples personas o eventos</p>
        </div>
        
        <!-- Generación por Grado -->
        <div class="generation-grid">
            <div class="generation-card">
                <div class="card-header">
                    <i class="fas fa-graduation-cap text-primary card-icon"></i>
                    <h4 class="card-title">Por Grado</h4>
                    <p class="card-description">Genera QR para todos los estudiantes de un grado específico</p>
                </div>
                
                <form method="POST" action="index.php">
                    <input type="hidden" name="accion" value="qr_generar_masivo_grado">
                    <div class="form-group">
                        <label for="grado" class="form-label">Seleccionar Grado:</label>
                        <select class="form-select" name="grado_id" id="grado" required>
                            <option value="">Selecciona un grado...</option>
                            <?php foreach ($grados as $grado): ?>
                                <?php
                                $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM persona WHERE tipo_persona = 'EST' AND id_grado = ?");
                                $stmt->execute([$grado['id_grado']]);
                                $total_estudiantes = $stmt->fetch()['total'];
                                ?>
                                <option value="<?php echo $grado['id_grado']; ?>">
                                    <?php echo $grado['nombre_grado']; ?> (<?php echo $total_estudiantes; ?> estudiantes)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary btn-generation">
                        <i class="fas fa-qrcode me-2"></i>Generar QR para el Grado
                    </button>
                </form>
            </div>
            
            <!-- Generación por Tipo -->
            <div class="generation-card">
                <div class="card-header">
                    <i class="fas fa-layer-group text-success card-icon"></i>
                    <h4 class="card-title">Por Tipo de Persona</h4>
                    <p class="card-description">Genera QR para todas las personas de un tipo específico</p>
                </div>
                
                <form method="POST" action="index.php">
                    <input type="hidden" name="accion" value="qr_generar_masivo_tipo">
                    <div class="form-group">
                        <label for="tipo_persona" class="form-label">Seleccionar Tipo:</label>
                        <select class="form-select" name="tipo_persona" id="tipo_persona" required>
                            <option value="">Selecciona un tipo...</option>
                            <option value="EST">Estudiantes</option>
                            <option value="DOC">Docentes</option>
                            <option value="ACU">Acudientes</option>
                            <option value="ADM">Administradores</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-success btn-generation">
                        <i class="fas fa-qrcode me-2"></i>Generar QR para el Tipo
                    </button>
                </form>
            </div>
            
            <!-- Generación Completa -->
            <div class="generation-card">
                <div class="card-header">
                    <i class="fas fa-globe text-warning card-icon"></i>
                    <h4 class="card-title">Todos los Estudiantes</h4>
                    <p class="card-description">Genera QR para todos los estudiantes del sistema</p>
                </div>
                
                <form method="POST" action="index.php" onsubmit="return confirm('¿Estás seguro de generar QR para TODOS los estudiantes?')">
                    <input type="hidden" name="accion" value="qr_generar_masivo_todos_estudiantes">
                    <button type="submit" class="btn btn-warning btn-generation">
                        <i class="fas fa-qrcode me-2"></i>Generar QR para Todos los Estudiantes
                    </button>
                </form>
            </div>
            
            <div class="generation-card">
                <div class="card-header">
                    <i class="fas fa-calendar text-info card-icon"></i>
                    <h4 class="card-title">Todos los Eventos</h4>
                    <p class="card-description">Genera QR para todos los eventos del sistema</p>
                </div>
                
                <form method="POST" action="index.php">
                    <input type="hidden" name="accion" value="qr_generar_masivo_todos_eventos">
                    <button type="submit" class="btn btn-info btn-generation">
                        <i class="fas fa-qrcode me-2"></i>Generar QR para Todos los Eventos
                    </button>
                </form>
            </div>
        </div>
        
        <!-- Información Adicional -->
        <div class="info-section">
            <h3 class="section-title">
                <i class="fas fa-info-circle"></i>
                Información sobre Generación Masiva
            </h3>
            <div class="info-grid">
                <div class="info-card">
                    <h6><i class="fas fa-clock"></i>Tiempo de Procesamiento:</h6>
                    <ul>
                        <li><strong>Por Grado:</strong> 1-3 segundos por estudiante</li>
                        <li><strong>Por Tipo:</strong> 1-3 segundos por persona</li>
                        <li><strong>Todos los Estudiantes:</strong> 2-5 minutos</li>
                        <li><strong>Todos los Eventos:</strong> 10-30 segundos</li>
                    </ul>
                </div>
                <div class="info-card">
                    <h6><i class="fas fa-exclamation-triangle"></i>Consideraciones:</h6>
                    <ul>
                        <li>La generación masiva puede tomar tiempo</li>
                        <li>No cierres el navegador durante el proceso</li>
                        <li>Los QR se guardan automáticamente</li>
                        <li>Se actualiza la base de datos en tiempo real</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>