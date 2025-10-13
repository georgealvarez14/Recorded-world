<?php
// Verificar que el usuario es administrador
if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
    header('Location: index.php?accion=login');
    exit;
}

// Obtener estadísticas generales
try {
    // Estadísticas de personas
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM persona");
    $total_personas = $stmt->fetch()['total'];
    
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM persona WHERE tipo_persona = 'EST'");
    $total_estudiantes = $stmt->fetch()['total'];
    
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM persona WHERE tipo_persona = 'DOC'");
    $total_docentes = $stmt->fetch()['total'];
    
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM persona WHERE tipo_persona = 'ACU'");
    $total_acudientes = $stmt->fetch()['total'];
    
    // Estadísticas de eventos
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM evento");
    $total_eventos = $stmt->fetch()['total'];
    
    // Eventos recientes
    $stmt = $pdo->query("SELECT * FROM evento ORDER BY fecha_inicio DESC LIMIT 5");
    $eventos_recientes = $stmt->fetchAll();
    
    // Personas recientes
    $stmt = $pdo->query("SELECT * FROM persona ORDER BY id_user DESC LIMIT 5");
    $personas_recientes = $stmt->fetchAll();
    
} catch (Exception $e) {
    $error_stats = "Error al cargar estadísticas: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Administrador - Sistema de Eventos</title>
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
            background: linear-gradient(135deg, #f0d71bff 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .navbar {
            background: rgba(44, 62, 80, 0.95) !important;
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 20px rgba(0,0,0,0.1);
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
        }

        .main-container {
            margin-top: 2rem;
        }

        .stats-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border: none;
        }

        .stats-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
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

        .quick-actions {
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
        }

        .action-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            color: white;
        }

        .recent-activity {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        .activity-item {
            padding: 1rem;
            border-left: 4px solid var(--secondary-color);
            margin-bottom: 1rem;
            background: rgba(52, 152, 219, 0.05);
            border-radius: 0 10px 10px 0;
        }

        .welcome-section {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            text-align: center;
        }

        .welcome-title {
            color: var(--primary-color);
            font-weight: 700;
            margin-bottom: 1rem;
        }

        .welcome-subtitle {
            color: #6c757d;
            font-size: 1.1rem;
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
                <span class="navbar-text me-3">
                    <i class="fas fa-user-shield me-2"></i>
                    Bienvenido, <?php echo htmlspecialchars($_SESSION['usuario_nombre']); ?>
                </span>
                <a class="nav-link" href="index.php?accion=logout">
                    <i class="fas fa-sign-out-alt me-2"></i>Cerrar Sesión
                </a>
            </div>
        </div>
    </nav>

    <div class="container main-container">
        <!-- Mensajes -->
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i><?php echo $_SESSION['success']; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>

        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-triangle me-2"></i><?php echo $_SESSION['error']; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>

        <!-- Sección de Bienvenida -->
        <div class="welcome-section">
            <h1 class="welcome-title">
                <i class="fas fa-tachometer-alt me-3"></i>Panel de Administración
            </h1>
            <p class="welcome-subtitle">
                Gestiona todos los aspectos del sistema de eventos educativos
            </p>
        </div>

        <!-- Estadísticas -->
        <div class="row">
            <div class="col-md-3 mb-4">
                <div class="stats-card text-center">
                    <div class="stats-icon mx-auto" style="background: linear-gradient(45deg, var(--primary-color), var(--secondary-color));">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stats-number text-primary"><?php echo $total_personas; ?></div>
                    <div class="stats-label">Total Personas</div>
                </div>
            </div>
            
            <div class="col-md-3 mb-4">
                <div class="stats-card text-center">
                    <div class="stats-icon mx-auto" style="background: linear-gradient(45deg, var(--success-color), #2ecc71);">
                        <i class="fas fa-user-graduate"></i>
                    </div>
                    <div class="stats-number text-success"><?php echo $total_estudiantes; ?></div>
                    <div class="stats-label">Estudiantes</div>
                </div>
            </div>
            
            <div class="col-md-3 mb-4">
                <div class="stats-card text-center">
                    <div class="stats-icon mx-auto" style="background: linear-gradient(45deg, var(--info-color), #3498db);">
                        <i class="fas fa-chalkboard-teacher"></i>
                    </div>
                    <div class="stats-number text-info"><?php echo $total_docentes; ?></div>
                    <div class="stats-label">Docentes</div>
                </div>
            </div>
            
            <div class="col-md-3 mb-4">
                <div class="stats-card text-center">
                    <div class="stats-icon mx-auto" style="background: linear-gradient(45deg, var(--warning-color), #f1c40f);">
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                    <div class="stats-number text-warning"><?php echo $total_eventos; ?></div>
                    <div class="stats-label">Eventos</div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Acciones Rápidas -->
            <div class="col-md-6 mb-4">
                <div class="quick-actions">
                    <h4 class="mb-4">
                        <i class="fas fa-bolt me-2"></i>Acciones Rápidas
                    </h4>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <a href="index.php?accion=crud_personas" class="action-btn w-100">
                                <i class="fas fa-users"></i>Gestionar Personas
                            </a>
                        </div>
                        <div class="col-md-6">
                            <a href="index.php?accion=crud_eventos" class="action-btn w-100">
                                <i class="fas fa-calendar-plus"></i>Gestionar Eventos
                            </a>
                        </div>
                        <div class="col-md-6">
                            <a href="index.php?accion=qr_dashboard" class="action-btn w-100">
                                <i class="fas fa-qrcode"></i>Sistema QR
                            </a>
                        </div>
                        <div class="col-md-6">
                            <a href="index.php?accion=reportes" class="action-btn w-100">
                                <i class="fas fa-chart-bar"></i>Reportes
                            </a>
                        </div>
                        <div class="col-md-6">
                            <a href="index.php?accion=crud_materias" class="action-btn w-100">
                                <i class="fas fa-book"></i>Materias
                            </a>
                        </div>
                        <div class="col-md-6">
                            <a href="index.php?accion=crud_grados" class="action-btn w-100">
                                <i class="fas fa-graduation-cap"></i>Grados
                            </a>
                        </div>
                        <div class="col-md-6">
                            <a href="index.php?accion=crud_ciudades" class="action-btn w-100">
                                <i class="fas fa-city"></i>Ciudades
                            </a>
                        </div>
                        <div class="col-md-6">
                            <a href="index.php?accion=crud_tipos_persona" class="action-btn w-100">
                                <i class="fas fa-users-cog"></i>Tipos de Persona
                            </a>
                        </div>
                        <div class="col-md-6">
                            <a href="index.php?accion=crud_tipos_jornada" class="action-btn w-100">
                                <i class="fas fa-clock"></i>Tipos de Jornada
                            </a>
                        </div>
                        <div class="col-md-6">
                            <a href="index.php?accion=crud_participantes" class="action-btn w-100">
                                <i class="fas fa-users"></i>Participantes
                            </a>
                        </div>
                        <div class="col-md-6">
                            <a href="index.php?accion=crud_peticiones_eventos" class="action-btn w-100">
                                <i class="fas fa-clipboard-list"></i>Peticiones de Eventos
                            </a>
                        </div>
                        <div class="col-md-6">
                            <a href="index.php?accion=crud_mensajes_contacto" class="action-btn w-100">
                                <i class="fas fa-envelope"></i>Mensajes de Contacto
                            </a>
                        </div>
                        <div class="col-md-6">
                            <a href="index.php?accion=control_entrada" class="action-btn w-100" style="background: linear-gradient(45deg, var(--success-color), #2ecc71);">
                                <i class="fas fa-door-open"></i>Entrada a la Institución
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Actividad Reciente -->
            <div class="col-md-6 mb-4">
                <div class="recent-activity">
                    <h4 class="mb-4">
                        <i class="fas fa-clock me-2"></i>Actividad Reciente
                    </h4>
                    
                    <h6 class="text-muted mb-3">Últimos Eventos</h6>
                    <?php if (!empty($eventos_recientes)): ?>
                        <?php foreach ($eventos_recientes as $evento): ?>
                            <div class="activity-item">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <strong><?php echo htmlspecialchars($evento['nom_evento']); ?></strong>
                                        <br><small class="text-muted"><?php echo date('d/m/Y', strtotime($evento['fecha_inicio'])); ?></small>
                                    </div>
                                    <span class="badge bg-primary">Evento</span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-muted">No hay eventos recientes</p>
                    <?php endif; ?>

                    <h6 class="text-muted mb-3 mt-4">Últimas Personas Registradas</h6>
                    <?php if (!empty($personas_recientes)): ?>
                        <?php foreach ($personas_recientes as $persona): ?>
                            <div class="activity-item">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <strong><?php echo htmlspecialchars($persona['nom_user']); ?></strong>
                                        <br><small class="text-muted"><?php echo $persona['correo_user']; ?></small>
                                    </div>
                                    <span class="badge bg-<?php echo $persona['tipo_persona'] === 'EST' ? 'success' : ($persona['tipo_persona'] === 'DOC' ? 'info' : 'warning'); ?>">
                                        <?php echo $persona['tipo_persona']; ?>
                                    </span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-muted">No hay personas registradas</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
