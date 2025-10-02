<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Estudiante - Sistema de Eventos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <!-- Navegación -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-success">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-graduation-cap"></i> Sistema de Eventos - ESTUDIANTE
            </a>
            
            <div class="navbar-nav ms-auto">
                <span class="nav-link">
                    <i class="fas fa-user"></i> <?php echo $_SESSION['usuario_nombre']; ?>
                </span>
                <a class="nav-link" href="index.php?accion=logout">
                    <i class="fas fa-sign-out-alt"></i> Cerrar Sesión
                </a>
            </div>
        </div>
    </nav>

    <!-- Contenido principal -->
    <div class="container mt-4">
        
        <!-- Título de bienvenida -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card bg-success text-white">
                    <div class="card-body text-center">
                        <h2><i class="fas fa-user-graduate"></i> ¡Bienvenido, <?php echo $_SESSION['usuario_nombre']; ?>!</h2>
                        <p class="mb-0">Gestiona tus eventos y actividades académicas</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Información del estudiante -->
        <div class="row mb-4">
            <div class="col-md-8 mx-auto">
                <div class="card">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0"><i class="fas fa-info-circle"></i> Mi Información</h5>
                    </div>
                    <div class="card-body">
                        <?php
                        $stmt = $pdo->prepare("SELECT p.*, g.descripcion as nombre_grado FROM persona p LEFT JOIN grado g ON p.cod_grado = g.cod_grado WHERE p.id_user = ?");
                        $stmt->execute([$_SESSION['usuario_id']]);
                        $estudiante = $stmt->fetch();
                        ?>
                        <div class="row">
                            <div class="col-md-6">
                                <p><strong><i class="fas fa-id-card"></i> ID:</strong> <?php echo $estudiante['id_user']; ?></p>
                                <p><strong><i class="fas fa-user"></i> Nombre:</strong> <?php echo htmlspecialchars($estudiante['nom_user']); ?></p>
                                <p><strong><i class="fas fa-envelope"></i> Email:</strong> <?php echo htmlspecialchars($estudiante['correo_user']); ?></p>
                            </div>
                            <div class="col-md-6">
                                <p><strong><i class="fas fa-graduation-cap"></i> Grado:</strong> <?php echo $estudiante['nombre_grado'] ?? 'No asignado'; ?></p>
                                <p><strong><i class="fas fa-phone"></i> Teléfono:</strong> <?php echo $estudiante['telef_user'] ?? 'No registrado'; ?></p>
                                <p><strong><i class="fas fa-map-marker-alt"></i> Ciudad:</strong> <?php echo $estudiante['ciudad'] ?? 'No registrada'; ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Funcionalidades principales organizadas -->
        <div class="row">
            <!-- Gestión de Eventos -->
            <div class="col-md-4 mb-4">
                <div class="card h-100 border-primary">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="fas fa-calendar-alt"></i> Gestión de Eventos</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <a href="index.php?accion=mis_eventos" class="btn btn-outline-primary">
                                <i class="fas fa-list"></i> Mis Eventos Inscritos
                            </a>
                            <a href="index.php?accion=eventos_disponibles" class="btn btn-outline-success">
                                <i class="fas fa-plus-circle"></i> Inscribirse en Eventos
                            </a>
                            <a href="index.php?accion=mi_qr" class="btn btn-outline-info">
                                <i class="fas fa-qrcode"></i> Mi Código QR
                            </a>
                        </div>
                        <hr>
                        <small class="text-muted">
                            <i class="fas fa-info-circle"></i> Inscríbete en eventos y consulta tu código QR personal
                        </small>
                    </div>
                </div>
            </div>
            
            <!-- Mi Progreso Académico -->
            <div class="col-md-4 mb-4">
                <div class="card h-100 border-info">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0"><i class="fas fa-chart-line"></i> Mi Progreso</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <a href="index.php?accion=mi_asistencia" class="btn btn-outline-info">
                                <i class="fas fa-clipboard-check"></i> Historial de Asistencia
                            </a>
                            <a href="index.php?accion=mi_historial" class="btn btn-outline-secondary">
                                <i class="fas fa-history"></i> Mi Actividad
                            </a>
                            <a href="index.php?accion=mis_certificados" class="btn btn-outline-success">
                                <i class="fas fa-certificate"></i> Mis Certificados
                            </a>
                        </div>
                        <hr>
                        <small class="text-muted">
                            <i class="fas fa-info-circle"></i> Revisa tu rendimiento y logros académicos
                        </small>
                    </div>
                </div>
            </div>
            
            <!-- Configuración Personal -->
            <div class="col-md-4 mb-4">
                <div class="card h-100 border-success">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0"><i class="fas fa-user-cog"></i> Mi Cuenta</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <a href="index.php?accion=mi_perfil" class="btn btn-outline-dark">
                                <i class="fas fa-user-edit"></i> Editar Perfil
                            </a>
                            <a href="index.php?accion=mi_qr" class="btn btn-outline-primary">
                                <i class="fas fa-qrcode"></i> Mi Código QR
                            </a>
                            <a href="index.php?accion=ayuda_estudiante" class="btn btn-outline-info">
                                <i class="fas fa-question-circle"></i> Ayuda y Soporte
                            </a>
                        </div>
                        <hr>
                        <small class="text-muted">
                            <i class="fas fa-info-circle"></i> Personaliza tu cuenta y obtén ayuda
                        </small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Estadísticas mejoradas -->
        <div class="row">
            <div class="col-md-3 mb-4">
                <div class="card bg-primary text-white shadow-sm">
                    <div class="card-body text-center">
                        <?php
                        $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM participante WHERE id_user = ?");
                        $stmt->execute([$_SESSION['usuario_id']]);
                        $total_eventos = $stmt->fetch()['total'];
                        ?>
                        <h2><i class="fas fa-calendar-check"></i> <?php echo $total_eventos; ?></h2>
                        <p class="mb-0"><strong>Eventos Inscritos</strong></p>
                        <small>Total de eventos en los que participas</small>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3 mb-4">
                <div class="card bg-success text-white shadow-sm">
                    <div class="card-body text-center">
                        <?php
                        $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM registro_participante WHERE id_user = ?");
                        $stmt->execute([$_SESSION['usuario_id']]);
                        $asistencias = $stmt->fetch()['total'];
                        ?>
                        <h2><i class="fas fa-check-circle"></i> <?php echo $asistencias; ?></h2>
                        <p class="mb-0"><strong>Asistencias Registradas</strong></p>
                        <small>Eventos a los que has asistido</small>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3 mb-4">
                <div class="card bg-warning text-white shadow-sm">
                    <div class="card-body text-center">
                        <?php
                        $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM participante p INNER JOIN evento e ON p.cod_evento = e.cod_evento WHERE p.id_user = ? AND e.fecha_inicio >= CURDATE()");
                        $stmt->execute([$_SESSION['usuario_id']]);
                        $proximos = $stmt->fetch()['total'];
                        ?>
                        <h2><i class="fas fa-clock"></i> <?php echo $proximos; ?></h2>
                        <p class="mb-0"><strong>Próximos Eventos</strong></p>
                        <small>Eventos programados para el futuro</small>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3 mb-4">
                <div class="card bg-info text-white shadow-sm">
                    <div class="card-body text-center">
                        <?php
                        $porcentaje = $total_eventos > 0 ? round(($asistencias / $total_eventos) * 100) : 0;
                        $color_icono = $porcentaje >= 80 ? 'fas fa-trophy' : ($porcentaje >= 60 ? 'fas fa-medal' : 'fas fa-chart-line');
                        ?>
                        <h2><i class="<?php echo $color_icono; ?>"></i> <?php echo $porcentaje; ?>%</h2>
                        <p class="mb-0"><strong>Porcentaje de Asistencia</strong></p>
                        <small><?php echo $porcentaje >= 80 ? '¡Excelente!' : ($porcentaje >= 60 ? 'Bueno' : 'Puedes mejorar'); ?></small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Próximos eventos y actividad reciente -->
        <div class="row">
            <!-- Próximos eventos -->
            <div class="col-md-8">
                <div class="card shadow-sm">
                    <div class="card-header bg-warning text-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="fas fa-calendar-day"></i> Mis Próximos Eventos</h5>
                        <a href="index.php?accion=mis_eventos" class="btn btn-sm btn-light">
                            <i class="fas fa-eye"></i> Ver Todos
                        </a>
                    </div>
                    <div class="card-body">
                        <?php
                        $stmt = $pdo->prepare("
                            SELECT e.*, p.id_user 
                            FROM evento e 
                            INNER JOIN participante p ON e.cod_evento = p.cod_evento 
                            WHERE p.id_user = ? AND e.fecha_inicio >= CURDATE()
                            ORDER BY e.fecha_inicio ASC 
                            LIMIT 5
                        ");
                        $stmt->execute([$_SESSION['usuario_id']]);
                        $proximos_eventos = $stmt->fetchAll();
                        
                        if (empty($proximos_eventos)) {
                            echo '<div class="text-center py-4">';
                            echo '<i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>';
                            echo '<p class="text-muted">No tienes eventos próximos programados.</p>';
                            echo '<a href="index.php?accion=eventos_disponibles" class="btn btn-primary">';
                            echo '<i class="fas fa-plus"></i> Ver Eventos Disponibles';
                            echo '</a>';
                            echo '</div>';
                        } else {
                            echo '<div class="list-group list-group-flush">';
                            foreach ($proximos_eventos as $evento) {
                                $fecha = new DateTime($evento['fecha_inicio']);
                                $hoy = new DateTime();
                                $diferencia = $hoy->diff($fecha);
                                
                                if ($diferencia->days == 0) {
                                    $estado = '<span class="badge bg-danger">Hoy</span>';
                                    $icono = 'fas fa-exclamation-triangle';
                                } elseif ($diferencia->days == 1) {
                                    $estado = '<span class="badge bg-warning">Mañana</span>';
                                    $icono = 'fas fa-clock';
                                } else {
                                    $estado = '<span class="badge bg-info">En ' . $diferencia->days . ' días</span>';
                                    $icono = 'fas fa-calendar';
                                }
                                
                                echo '<div class="list-group-item d-flex justify-content-between align-items-center">';
                                echo '<div>';
                                echo '<h6 class="mb-1"><i class="' . $icono . '"></i> ' . htmlspecialchars($evento['nom_evento']) . '</h6>';
                                echo '<p class="mb-1 text-muted">';
                                echo '<i class="fas fa-calendar"></i> ' . $fecha->format('d/m/Y') . ' ';
                                echo '<i class="fas fa-clock"></i> ' . $evento['hora'] . ' ';
                                echo '<i class="fas fa-map-marker-alt"></i> ' . ($evento['ubicacion'] ?? 'Por definir');
                                echo '</p>';
                                echo '</div>';
                                echo '<div class="text-end">';
                                echo $estado;
                                echo '<br><small class="text-muted">' . $evento['cod_evento'] . '</small>';
                                echo '</div>';
                                echo '</div>';
                            }
                            echo '</div>';
                        }
                        ?>
                    </div>
                </div>
            </div>
            
            <!-- Panel de actividad reciente -->
            <div class="col-md-4">
                <div class="card shadow-sm">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0"><i class="fas fa-history"></i> Actividad Reciente</h5>
                    </div>
                    <div class="card-body">
                        <?php
                        // Obtener las últimas asistencias registradas
                        $stmt = $pdo->prepare("
                            SELECT e.nom_evento, rp.fecha_llegada
                            FROM registro_participante rp
                            INNER JOIN evento e ON rp.cod_evento = e.cod_evento
                            WHERE rp.id_user = ?
                            ORDER BY rp.fecha_llegada DESC
                            LIMIT 5
                        ");
                        $stmt->execute([$_SESSION['usuario_id']]);
                        $actividad_reciente = $stmt->fetchAll();
                        
                        if (empty($actividad_reciente)) {
                            echo '<div class="text-center py-3">';
                            echo '<i class="fas fa-clipboard-list fa-2x text-muted mb-2"></i>';
                            echo '<p class="text-muted small">No hay actividad reciente</p>';
                            echo '</div>';
                        } else {
                            echo '<div class="list-group list-group-flush">';
                            foreach ($actividad_reciente as $actividad) {
                                $fecha = new DateTime($actividad['fecha_llegada']);
                                echo '<div class="list-group-item px-0 py-2">';
                                echo '<div class="d-flex align-items-center">';
                                echo '<i class="fas fa-check-circle text-success me-2"></i>';
                                echo '<div>';
                                echo '<h6 class="mb-0 small">' . htmlspecialchars($actividad['nom_evento']) . '</h6>';
                                echo '<small class="text-muted">';
                                echo $fecha->format('d/m/Y') . ' a las ' . $fecha->format('H:i');
                                echo '</small>';
                                echo '</div>';
                                echo '</div>';
                                echo '</div>';
                            }
                            echo '</div>';
                        }
                        ?>
                        
                        <hr>
                        
                        <!-- Acciones rápidas -->
                        <div class="d-grid gap-2">
                            <a href="index.php?accion=mi_asistencia" class="btn btn-sm btn-info">
                                <i class="fas fa-chart-bar"></i> Ver Estadísticas
                            </a>
                            <a href="index.php?accion=mi_qr" class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-qrcode"></i> Mi Código QR
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Botón volver -->
        <div class="mt-3">
            <a href="index.php?accion=inicio" class="btn btn-secondary">
                <i class="fas fa-home"></i> Volver al Inicio
            </a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 