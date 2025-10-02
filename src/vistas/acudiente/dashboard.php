<?php
// Verificar que el usuario sea acudiente
if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ACU') {
    header('Location: index.php?accion=login');
    exit;
}

// Incluir el controlador de acudientes
require_once '../src/controllers/AcudienteController.php';
$acudienteController = new AcudienteController();

// Obtener información del acudiente
$acudiente = $acudienteController->getInformacionAcudiente($_SESSION['usuario_id']);

// Obtener resumen de estudiantes
$resumen = $acudienteController->getResumenAcudiente($_SESSION['usuario_id']);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Acudiente - Sistema de Eventos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="../../public/assets/css/unified-design-system.css?v=<?php echo time(); ?>" rel="stylesheet">
    <style>
        /* Diseño mejorado para acudiente - Colores elegantes y modernos */
        .acudiente-theme {
            --acudiente-primary: #2c5aa0;
            --acudiente-secondary: #4a90e2;
            --acudiente-accent: #7bb3f0;
            --acudiente-gradient: linear-gradient(135deg, #2c5aa0 0%, #4a90e2 50%, #7bb3f0 100%);
            --acudiente-gradient-hover: linear-gradient(135deg, #1e3f73 0%, #2c5aa0 50%, #4a90e2 100%);
            --acudiente-shadow: 0 15px 35px rgba(44, 90, 160, 0.3);
            --acudiente-glow: 0 0 20px rgba(44, 90, 160, 0.4);
            --acudiente-bg: linear-gradient(135deg, #f8fbff 0%, #e8f4fd 100%);
        }
        
        .acudiente-theme body {
            background: var(--acudiente-bg) !important;
            min-height: 100vh;
        }
        
        .acudiente-theme .navbar-unified {
            background: var(--acudiente-gradient) !important;
            box-shadow: var(--acudiente-shadow);
            border-bottom: 3px solid rgba(255, 255, 255, 0.2);
        }
        
        .acudiente-theme .navbar-unified .navbar-brand {
            color: white !important;
            font-weight: 700;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
        }
        
        .acudiente-theme .navbar-unified .nav-link {
            color: rgba(255, 255, 255, 0.9) !important;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .acudiente-theme .navbar-unified .nav-link:hover {
            color: white !important;
            background-color: rgba(255, 255, 255, 0.1);
            border-radius: 8px;
        }
        
        .acudiente-theme .stats-card {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            text-align: center;
            box-shadow: 0 10px 30px rgba(44, 90, 160, 0.1);
            border: 1px solid rgba(44, 90, 160, 0.1);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .acudiente-theme .stats-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: var(--acudiente-gradient);
        }
        
        .acudiente-theme .stats-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(44, 90, 160, 0.15);
        }
        
        .acudiente-theme .stats-card .stats-icon {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            color: white;
            margin: 0 auto 1.5rem;
            background: var(--acudiente-gradient);
            box-shadow: 0 8px 20px rgba(44, 90, 160, 0.3);
        }
        
        .acudiente-theme .stats-card .stats-number {
            font-size: 3rem;
            font-weight: 700;
            color: var(--acudiente-primary);
            margin-bottom: 0.5rem;
        }
        
        .acudiente-theme .stats-card .stats-label {
            color: #6c757d;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-size: 0.9rem;
        }
        
        .acudiente-theme .card-unified {
            background: white;
            border-radius: 20px;
            border: none;
            box-shadow: 0 10px 30px rgba(44, 90, 160, 0.1);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .acudiente-theme .card-unified::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: var(--acudiente-gradient);
        }
        
        .acudiente-theme .card-unified:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 35px rgba(44, 90, 160, 0.15);
        }
        
        .acudiente-theme .card-unified .card-header {
            background: var(--acudiente-gradient);
            color: white;
            border: none;
            padding: 1.5rem;
            font-weight: 600;
            border-radius: 20px 20px 0 0;
        }
        
        .acudiente-theme .card-unified .card-body {
            padding: 2rem;
        }
        
        .acudiente-theme .btn-warning-unified {
            background: var(--acudiente-gradient);
            border: none;
            border-radius: 12px;
            padding: 0.75rem 2rem;
            font-weight: 600;
            color: white;
            box-shadow: 0 8px 20px rgba(44, 90, 160, 0.3);
            transition: all 0.3s ease;
        }
        
        .acudiente-theme .btn-warning-unified:hover {
            background: var(--acudiente-gradient-hover);
            box-shadow: 0 12px 25px rgba(44, 90, 160, 0.4);
            transform: translateY(-2px);
            color: white;
        }
        
        .acudiente-theme .btn-primary-unified {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            border: none;
            border-radius: 12px;
            padding: 0.75rem 2rem;
            font-weight: 600;
            color: white;
            box-shadow: 0 8px 20px rgba(40, 167, 69, 0.3);
            transition: all 0.3s ease;
        }
        
        .acudiente-theme .btn-primary-unified:hover {
            background: linear-gradient(135deg, #218838 0%, #1ea085 100%);
            box-shadow: 0 12px 25px rgba(40, 167, 69, 0.4);
            transform: translateY(-2px);
            color: white;
        }
        
        .acudiente-theme .neon-text {
            color: white;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
        }
        
        .acudiente-theme .text-gradient {
            background: var(--acudiente-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-weight: 600;
        }
        
        .acudiente-theme .student-card-enhanced {
            background: white;
            border-radius: 20px;
            box-shadow: 0 8px 25px rgba(44, 90, 160, 0.1);
            transition: all 0.3s ease;
            border: 1px solid rgba(44, 90, 160, 0.1);
        }
        
        .acudiente-theme .student-card-enhanced:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(44, 90, 160, 0.15);
        }
        
        .acudiente-theme .student-avatar-enhanced {
            background: var(--acudiente-gradient);
            box-shadow: 0 6px 15px rgba(44, 90, 160, 0.3);
        }
        
        .acudiente-theme .student-name-enhanced {
            color: var(--acudiente-primary);
            font-weight: 600;
        }
        
        .acudiente-theme .glass-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(44, 90, 160, 0.1);
        }
        
        .acudiente-theme .glass-card:hover {
            background: rgba(255, 255, 255, 1);
            border-color: rgba(44, 90, 160, 0.2);
        }
    </style>
</head>
<body class="acudiente-theme">
    <!-- Navegación Principal para Acudientes -->
    <nav class="navbar navbar-expand-lg navbar-unified">
        <div class="container">
            <a class="navbar-brand" href="index.php?accion=dashboard_acudiente">
                <i class="fas fa-users"></i> Panel de Acudiente
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarAcudiente">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarAcudiente">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="index.php?accion=dashboard_acudiente">
                            <i class="fas fa-home"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?accion=eventos">
                            <i class="fas fa-calendar"></i> Eventos
                        </a>
                    </li>
                </ul>
                
                <ul class="navbar-nav">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="perfilDropdown" role="button" data-bs-toggle="dropdown">
                    <i class="fas fa-user"></i> <?php echo htmlspecialchars($_SESSION['usuario_nombre']); ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="index.php?accion=editar_perfil_acudiente">
                                <i class="fas fa-user-edit"></i> Editar Perfil
                            </a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="index.php?accion=logout">
                    <i class="fas fa-sign-out-alt"></i> Cerrar Sesión
                            </a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Mensajes de notificación -->
    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success-face alert-with-face alert-dismissible fade show" role="alert">
            <div class="container">
                <span class="face-icon face-happy">😊</span>
                <span><?php echo $_SESSION['success']; ?></span>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        </div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger-face alert-with-face alert-dismissible fade show" role="alert">
            <div class="container">
                <span class="face-icon face-sad">😢</span>
                <span><?php echo $_SESSION['error']; ?></span>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        </div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>


    <!-- Contenido principal -->
    <div class="container main-container">
        
        <!-- Mensaje de bienvenida -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card-unified glass-card">
                    <div class="card-header">
                        <h2 class="mb-0 neon-text"><i class="fas fa-users"></i> Panel de Acudiente</h2>
                    </div>
                    <div class="card-body text-center">
                        <h4 class="text-gradient">¡Bienvenido, <?php echo htmlspecialchars($_SESSION['usuario_nombre']); ?>!</h4>
                        <p class="mb-0 fs-5">Gestiona la información de tus estudiantes y monitorea su participación en eventos</p>
                        <div class="mt-3">
                            <div class="d-flex justify-content-center">
                                <div class="stats-icon me-3" style="width: 40px; height: 40px; font-size: 1rem;">
                                    <i class="fas fa-star"></i>
                                </div>
                                <div class="stats-icon me-3" style="width: 40px; height: 40px; font-size: 1rem;">
                                    <i class="fas fa-heart"></i>
                                </div>
                                <div class="stats-icon" style="width: 40px; height: 40px; font-size: 1rem;">
                                    <i class="fas fa-graduation-cap"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Estadísticas rápidas -->
        <div class="row mb-4">
            <div class="col-md-4 mb-3">
                <div class="stats-card">
                    <div class="stats-icon">
                        <i class="fas fa-user-graduate"></i>
                    </div>
                    <div class="stats-number"><?php echo $resumen['total_estudiantes']; ?></div>
                    <div class="stats-label">Estudiantes a Cargo</div>
                </div>
            </div>
            
            <div class="col-md-4 mb-3">
                <div class="stats-card">
                    <div class="stats-icon">
                        <i class="fas fa-calendar-check"></i>
                    </div>
                    <div class="stats-number"><?php echo $resumen['total_eventos']; ?></div>
                    <div class="stats-label">Total Eventos Inscritos</div>
                </div>
            </div>
            
            <div class="col-md-4 mb-3">
                <div class="stats-card">
                    <div class="stats-icon">
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                    <div class="stats-number"><?php echo $resumen['eventos_proximos']; ?></div>
                    <div class="stats-label">Próximos Eventos</div>
                </div>
            </div>
        </div>

        <!-- Lista de estudiantes -->
        <div class="row">
            <div class="col-12">
                <div class="card-unified">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-user-graduate"></i> Mis Estudiantes
                        </h5>
                    </div>
                    <div class="card-body">
                        <?php if (empty($resumen['estudiantes'])): ?>
                            <div class="text-center py-5">
                                <div class="stats-icon mx-auto mb-4" style="background: linear-gradient(135deg, #6c757d 0%, #495057 100%);">
                                    <i class="fas fa-info-circle"></i>
                                </div>
                                <h5 class="text-muted">No tienes estudiantes asignados</h5>
                                <p class="text-muted">Contacta con la administración para que te asignen estudiantes.</p>
                            </div>
                        <?php else: ?>
                            <div class="row">
                                        <?php foreach ($resumen['estudiantes'] as $item): ?>
                                            <?php $estudiante = $item['estudiante']; ?>
                                            <?php $estadisticas = $item['estadisticas']; ?>
                                    <div class="col-md-6 col-lg-4 mb-4">
                                        <div class="card-unified glass-card student-card-enhanced">
                                            <div class="card-body">
                                                <div class="d-flex align-items-center mb-3">
                                                    <div class="stats-icon me-3 student-avatar-enhanced" style="width: 50px; height: 50px; font-size: 1.2rem;">
                                                        <i class="fas fa-user-graduate"></i>
                                                    </div>
                                                    <div>
                                                        <h5 class="mb-1 student-name-enhanced"><?php echo htmlspecialchars($estudiante['nom_user']); ?></h5>
                                                        <small class="text-muted">
                                                            <i class="fas fa-graduation-cap"></i>
                                                            <?php echo htmlspecialchars($estudiante['grado_nombre'] ?? 'Sin grado'); ?>
                                                        </small>
                                                    </div>
                                                </div>
                                                
                                                <div class="row text-center mb-3">
                                                    <div class="col-4">
                                                        <div class="text-primary">
                                                            <h6 class="mb-0 fw-bold"><?php echo $estadisticas['total_eventos']; ?></h6>
                                                            <small class="text-muted">Eventos</small>
                                                        </div>
                                                    </div>
                                                    <div class="col-4">
                                                        <div class="text-success">
                                                            <h6 class="mb-0 fw-bold"><?php echo $estadisticas['eventos_asistidos']; ?></h6>
                                                            <small class="text-muted">Asistidos</small>
                                                        </div>
                                                    </div>
                                                    <div class="col-4">
                                                        <div class="text-warning">
                                                            <h6 class="mb-0 fw-bold"><?php echo $estadisticas['proximos_eventos']; ?></h6>
                                                            <small class="text-muted">Próximos</small>
                                                        </div>
                                                    </div>
                                                </div>
                                                
                                                <div class="d-flex justify-content-between">
                                                    <a href="index.php?accion=ver_estudiante_acudiente&id=<?php echo $estudiante['id_user']; ?>" 
                                                       class="btn btn-unified btn-primary-unified btn-sm">
                                                        <i class="fas fa-eye"></i> Ver Detalles
                                                    </a>
                                                    <a href="index.php?accion=eventos_estudiante_acudiente&id=<?php echo $estudiante['id_user']; ?>" 
                                                       class="btn btn-unified btn-warning-unified btn-sm">
                                                        <i class="fas fa-calendar"></i> Eventos
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                                    </div>
                                        <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Información del acudiente -->
        <div class="row mt-4">
            <div class="col-md-6 mb-3">
                <div class="card-unified">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-user"></i> Mi Información
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-12 mb-3">
                                <div class="d-flex align-items-center">
                                    <div class="stats-icon me-3" style="width: 50px; height: 50px; font-size: 1.2rem;">
                                        <i class="fas fa-user"></i>
                                    </div>
                                    <div>
                                        <h6 class="mb-1"><?php echo htmlspecialchars($acudiente['nom_user'] ?? $_SESSION['usuario_nombre']); ?></h6>
                                        <small class="text-muted">Acudiente</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-6">
                                <p class="mb-2"><strong>Email:</strong><br>
                                    <small class="text-muted"><?php echo htmlspecialchars($acudiente['correo_user'] ?? $_SESSION['usuario_email']); ?></small>
                                </p>
                            </div>
                            <div class="col-6">
                                <p class="mb-2"><strong>Teléfono:</strong><br>
                                    <small class="text-muted"><?php echo $acudiente['telef_user'] ?? 'No registrado'; ?></small>
                                </p>
                            </div>
                        </div>
                        
                        <div class="text-center mt-3">
                            <a href="index.php?accion=editar_perfil_acudiente" class="btn btn-unified btn-warning-unified">
                                <i class="fas fa-edit"></i> Editar Perfil
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6 mb-3">
                <div class="card-unified">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-info-circle"></i> Funcionalidades Disponibles
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-6 mb-3">
                                <div class="text-center">
                                    <div class="stats-icon mx-auto mb-2" style="width: 40px; height: 40px; font-size: 1rem;">
                                        <i class="fas fa-users"></i>
                                    </div>
                                    <h6>Gestión de Estudiantes</h6>
                                    <small class="text-muted">Ver información y eventos</small>
                                </div>
                            </div>
                            <div class="col-6 mb-3">
                                <div class="text-center">
                                    <div class="stats-icon mx-auto mb-2" style="width: 40px; height: 40px; font-size: 1rem;">
                                        <i class="fas fa-calendar"></i>
                                    </div>
                                    <h6>Seguimiento de Eventos</h6>
                                    <small class="text-muted">Monitorear participación</small>
                                </div>
                            </div>
                            <div class="col-6 mb-3">
                                <div class="text-center">
                                    <div class="stats-icon mx-auto mb-2" style="width: 40px; height: 40px; font-size: 1rem;">
                                        <i class="fas fa-chart-bar"></i>
                                    </div>
                                    <h6>Estadísticas</h6>
                                    <small class="text-muted">Ver reportes de asistencia</small>
                                </div>
                            </div>
                            <div class="col-6 mb-3">
                                <div class="text-center">
                                    <div class="stats-icon mx-auto mb-2" style="width: 40px; height: 40px; font-size: 1rem;">
                                        <i class="fas fa-user-edit"></i>
                                    </div>
                                    <h6>Perfil Personal</h6>
                                    <small class="text-muted">Actualizar información</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="mt-5 py-4" style="background: rgba(44, 62, 80, 0.95); color: white; margin-top: 3rem !important;">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h6><i class="fas fa-users"></i> Panel de Acudiente</h6>
                    <p class="mb-0">Sistema de gestión de eventos escolares</p>
                </div>
                <div class="col-md-6 text-end">
                    <p class="mb-0">© 2024 Sistema de Eventos</p>
                    <small>Versión 1.0 - Panel de Acudiente</small>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // JavaScript simplificado sin animaciones
        document.addEventListener('DOMContentLoaded', function() {
            console.log('Dashboard del acudiente cargado correctamente');
        });
    </script>
</body>
</html> 