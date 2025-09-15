<?php
// Verificar que el usuario es administrador
if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
    header('Location: index.php?accion=login');
    exit;
}

// Obtener estadísticas de QR
try {
    // Contar QRs generados
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM persona WHERE codigo_qr IS NOT NULL AND codigo_qr != ''");
    $qr_personas = $stmt->fetch()['total'];
    
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM evento WHERE qr IS NOT NULL AND qr != ''");
    $qr_eventos = $stmt->fetch()['total'];
    
    // Personas sin QR
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM persona WHERE codigo_qr IS NULL OR codigo_qr = ''");
    $sin_qr_personas = $stmt->fetch()['total'];
    
    // Eventos sin QR
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM evento WHERE qr IS NULL OR qr = ''");
    $sin_qr_eventos = $stmt->fetch()['total'];
    
    // QRs por tipo de persona
    $stmt = $pdo->query("
        SELECT tipo_persona, COUNT(*) as total 
        FROM persona 
        WHERE codigo_qr IS NOT NULL AND codigo_qr != ''
        GROUP BY tipo_persona
    ");
    $qr_por_tipo = $stmt->fetchAll();
    
} catch (Exception $e) {
    $error_stats = "Error al cargar estadísticas: " . $e->getMessage();
}

// Obtener grados para generación masiva
$stmt_grados = $pdo->query("SELECT * FROM grado ORDER BY descripcion");
$grados = $stmt_grados->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema QR - Administrador</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #3498db;
            --success-color: #27ae60;
            --warning-color: #f39c12;
            --danger-color: #e74c3c;
            --info-color: #17a2b8;
        }

        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .navbar {
            background: rgba(44, 62, 80, 0.95) !important;
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 20px rgba(0,0,0,0.1);
        }

        .main-container {
            margin-top: 2rem;
        }

        .page-header {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        .stats-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }

        .stats-card:hover {
            transform: translateY(-5px);
        }

        .stats-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: white;
            margin-bottom: 1rem;
        }

        .stats-number {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .stats-label {
            color: #6c757d;
            font-weight: 500;
        }

        .action-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        .action-btn {
            background: linear-gradient(45deg, var(--secondary-color), var(--info-color));
            border: none;
            border-radius: 10px;
            padding: 1rem 1.5rem;
            color: white;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s ease;
            font-weight: 500;
            width: 100%;
            justify-content: center;
        }

        .action-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            color: white;
        }

        .qr-preview {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            text-align: center;
        }

        .qr-code {
            max-width: 200px;
            border: 2px solid #dee2e6;
            border-radius: 10px;
            margin: 1rem auto;
        }

        .progress-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        .progress {
            height: 8px;
            border-radius: 10px;
        }

        .progress-bar {
            border-radius: 10px;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-crown me-2"></i>Sistema de Eventos - ADMIN
            </a>
            
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="index.php?accion=inicio">
                    <i class="fas fa-home me-2"></i>Dashboard
                </a>
                <span class="navbar-text me-3">
                    <i class="fas fa-user-shield me-2"></i>
                    <?php echo htmlspecialchars($_SESSION['usuario_nombre']); ?>
                </span>
                <a class="nav-link" href="index.php?accion=logout">
                    <i class="fas fa-sign-out-alt me-2"></i>Cerrar Sesión
                </a>
            </div>
        </div>
    </nav>

    <div class="container main-container">
        <!-- Mensajes -->
        <?php if (isset($_SESSION['mensaje_exito'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i><?php echo $_SESSION['mensaje_exito']; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['mensaje_exito']); ?>
        <?php endif; ?>

        <?php if (isset($_SESSION['mensaje_error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-triangle me-2"></i><?php echo $_SESSION['mensaje_error']; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['mensaje_error']); ?>
        <?php endif; ?>

        <!-- Header de la página -->
        <div class="page-header">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1 class="mb-2">
                        <i class="fas fa-qrcode me-3"></i>Sistema de Códigos QR
                    </h1>
                    <p class="text-muted mb-0">Genera y gestiona códigos QR para personas y eventos</p>
                </div>
                <div class="col-md-4 text-end">
                    <a href="index.php?accion=escanear_qr" class="btn btn-success btn-lg me-2">
                        <i class="fas fa-qrcode me-2"></i>Escanear QR
                    </a>
                    <a href="index.php?accion=qr_lista" class="btn btn-primary btn-lg">
                        <i class="fas fa-list me-2"></i>Ver Todos los QR
                    </a>
                </div>
            </div>
        </div>

        <!-- Estadísticas -->
        <div class="row">
            <div class="col-md-3 mb-4">
                <div class="stats-card text-center">
                    <div class="stats-icon mx-auto" style="background: linear-gradient(45deg, var(--success-color), #2ecc71);">
                        <i class="fas fa-qrcode"></i>
                    </div>
                    <div class="stats-number text-success"><?php echo $qr_personas; ?></div>
                    <div class="stats-label">QRs de Personas</div>
                </div>
            </div>
            
            <div class="col-md-3 mb-4">
                <div class="stats-card text-center">
                    <div class="stats-icon mx-auto" style="background: linear-gradient(45deg, var(--info-color), #3498db);">
                        <i class="fas fa-calendar-qrcode"></i>
                    </div>
                    <div class="stats-number text-info"><?php echo $qr_eventos; ?></div>
                    <div class="stats-label">QRs de Eventos</div>
                </div>
            </div>
            
            <div class="col-md-3 mb-4">
                <div class="stats-card text-center">
                    <div class="stats-icon mx-auto" style="background: linear-gradient(45deg, var(--warning-color), #f1c40f);">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                    <div class="stats-number text-warning"><?php echo $sin_qr_personas; ?></div>
                    <div class="stats-label">Personas sin QR</div>
                </div>
            </div>
            
            <div class="col-md-3 mb-4">
                <div class="stats-card text-center">
                    <div class="stats-icon mx-auto" style="background: linear-gradient(45deg, var(--danger-color), #e67e22);">
                        <i class="fas fa-calendar-times"></i>
                    </div>
                    <div class="stats-number text-danger"><?php echo $sin_qr_eventos; ?></div>
                    <div class="stats-label">Eventos sin QR</div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Generación Individual -->
            <div class="col-md-6 mb-4">
                <div class="action-card">
                    <h4 class="mb-4">
                        <i class="fas fa-user-plus me-2"></i>Generación Individual
                    </h4>
                    <div class="row g-3">
                        <div class="col-12">
                            <a href="index.php?accion=qr_generar" class="action-btn">
                                <i class="fas fa-qrcode"></i>Generar QR Individual
                            </a>
                        </div>
                        <div class="col-12">
                            <a href="index.php?accion=crud_personas" class="action-btn">
                                <i class="fas fa-users"></i>Gestionar Personas
                            </a>
                        </div>
                        <div class="col-12">
                            <a href="index.php?accion=crud_eventos" class="action-btn">
                                <i class="fas fa-calendar-alt"></i>Gestionar Eventos
                            </a>
                        </div>
                        <div class="col-12">
                            <a href="index.php?accion=escanear_qr" class="action-btn" style="background: linear-gradient(45deg, var(--success-color), #2ecc71);">
                                <i class="fas fa-qrcode"></i>Escanear QR para Asistencia
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Generación Masiva -->
            <div class="col-md-6 mb-4">
                <div class="action-card">
                    <h4 class="mb-4">
                        <i class="fas fa-layer-group me-2"></i>Generación Masiva
                    </h4>
                    
                    <form method="POST" action="index.php?accion=generar_qr_masivo_grado">
                        <div class="mb-3">
                            <label for="grado_id" class="form-label">Generar QR por Grado</label>
                            <select class="form-select" id="grado_id" name="grado_id" required>
                                <option value="">Seleccionar grado...</option>
                                <?php foreach ($grados as $grado): ?>
                                    <option value="<?php echo $grado['cod_grado']; ?>">
                                        <?php echo htmlspecialchars($grado['descripcion']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <button type="submit" class="action-btn">
                            <i class="fas fa-graduation-cap"></i>Generar QR por Grado
                        </button>
                    </form>

                    <hr class="my-3">

                    <div class="row g-2">
                        <div class="col-6">
                            <form method="POST" action="index.php?accion=qr_generar_masivo_todos_estudiantes">
                                <button type="submit" class="action-btn" onclick="return confirm('¿Generar QR para todos los estudiantes?')">
                                    <i class="fas fa-user-graduate"></i>Todos los Estudiantes
                                </button>
                            </form>
                        </div>
                        <div class="col-6">
                            <form method="POST" action="index.php?accion=qr_generar_masivo_todos_acudientes">
                                <button type="submit" class="action-btn" onclick="return confirm('¿Generar QR para todos los acudientes?')">
                                    <i class="fas fa-user-friends"></i>Todos los Acudientes
                                </button>
                            </form>
                        </div>
                        <div class="col-6">
                            <form method="POST" action="index.php?accion=generar_qr_masivo_tipo">
                                <input type="hidden" name="tipo_persona" value="DOC">
                                <button type="submit" class="action-btn" onclick="return confirm('¿Generar QR para todos los docentes?')">
                                    <i class="fas fa-chalkboard-teacher"></i>Todos los Docentes
                                </button>
                            </form>
                        </div>
                        <div class="col-6">
                            <form method="POST" action="index.php?accion=qr_generar_masivo_todos_eventos">
                                <button type="submit" class="action-btn" onclick="return confirm('¿Generar QR para todos los eventos?')">
                                    <i class="fas fa-calendar-qrcode"></i>Todos los Eventos
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Progreso de Generación -->
        <div class="progress-card">
            <h4 class="mb-4">
                <i class="fas fa-chart-pie me-2"></i>Progreso de Generación
            </h4>
            
            <div class="row">
                <div class="col-md-6">
                    <h6>Personas con QR</h6>
                    <?php 
                    $total_personas = $qr_personas + $sin_qr_personas;
                    $porcentaje_personas = $total_personas > 0 ? ($qr_personas / $total_personas) * 100 : 0;
                    ?>
                    <div class="progress mb-2">
                        <div class="progress-bar bg-success" style="width: <?php echo $porcentaje_personas; ?>%"></div>
                    </div>
                    <small class="text-muted"><?php echo $qr_personas; ?> de <?php echo $total_personas; ?> personas</small>
                </div>
                
                <div class="col-md-6">
                    <h6>Eventos con QR</h6>
                    <?php 
                    $total_eventos = $qr_eventos + $sin_qr_eventos;
                    $porcentaje_eventos = $total_eventos > 0 ? ($qr_eventos / $total_eventos) * 100 : 0;
                    ?>
                    <div class="progress mb-2">
                        <div class="progress-bar bg-info" style="width: <?php echo $porcentaje_eventos; ?>%"></div>
                    </div>
                    <small class="text-muted"><?php echo $qr_eventos; ?> de <?php echo $total_eventos; ?> eventos</small>
                </div>
            </div>
        </div>

        <!-- Distribución por Tipo -->
        <?php if (!empty($qr_por_tipo)): ?>
        <div class="progress-card">
            <h4 class="mb-4">
                <i class="fas fa-chart-bar me-2"></i>QRs por Tipo de Persona
            </h4>
            
            <div class="row">
                <?php foreach ($qr_por_tipo as $tipo): ?>
                    <?php
                    $tipo_colors = [
                        'ADM' => 'danger',
                        'DOC' => 'info',
                        'EST' => 'success',
                        'ACU' => 'warning'
                    ];
                    $tipo_labels = [
                        'ADM' => 'Administradores',
                        'DOC' => 'Docentes',
                        'EST' => 'Estudiantes',
                        'ACU' => 'Acudientes'
                    ];
                    $color = $tipo_colors[$tipo['tipo_persona']] ?? 'secondary';
                    $label = $tipo_labels[$tipo['tipo_persona']] ?? $tipo['tipo_persona'];
                    ?>
                    <div class="col-md-3 mb-3">
                        <div class="text-center">
                            <div class="stats-number text-<?php echo $color; ?>" style="font-size: 2rem;">
                                <?php echo $tipo['total']; ?>
                            </div>
                            <div class="stats-label"><?php echo $label; ?></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

        <!-- Botón volver -->
        <div class="text-center mt-4">
            <a href="index.php?accion=inicio" class="btn btn-secondary btn-lg">
                <i class="fas fa-arrow-left me-2"></i>Volver al Dashboard
            </a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
