<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Historial - Estudiante</title>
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
                <a class="nav-link" href="index.php?accion=dashboard_estudiante">
                    <i class="fas fa-home"></i> Dashboard
                </a>
                <a class="nav-link" href="index.php?accion=logout">
                    <i class="fas fa-sign-out-alt"></i> Cerrar Sesión
                </a>
            </div>
        </div>
    </nav>

    <!-- Contenido principal -->
    <div class="container mt-4">
        
        <!-- Título -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card bg-secondary text-white">
                    <div class="card-body text-center">
                        <h2><i class="fas fa-history"></i> Mi Historial de Actividad</h2>
                        <p class="mb-0">Revisa toda tu actividad en el sistema de eventos</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filtros -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-filter"></i> Filtrar Actividad</h5>
                    </div>
                    <div class="card-body">
                        <form method="GET" action="index.php">
                            <input type="hidden" name="accion" value="mi_historial">
                            <div class="row">
                                <div class="col-md-3">
                                    <label for="tipo" class="form-label">Tipo de Actividad:</label>
                                    <select class="form-select" id="tipo" name="tipo">
                                        <option value="">Todos</option>
                                        <option value="inscripcion" <?php echo ($_GET['tipo'] ?? '') === 'inscripcion' ? 'selected' : ''; ?>>Inscripciones</option>
                                        <option value="asistencia" <?php echo ($_GET['tipo'] ?? '') === 'asistencia' ? 'selected' : ''; ?>>Asistencias</option>
                                        <option value="perfil" <?php echo ($_GET['tipo'] ?? '') === 'perfil' ? 'selected' : ''; ?>>Cambios de Perfil</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label for="fecha_desde" class="form-label">Fecha Desde:</label>
                                    <input type="date" class="form-control" id="fecha_desde" name="fecha_desde" 
                                           value="<?php echo $_GET['fecha_desde'] ?? ''; ?>">
                                </div>
                                <div class="col-md-3">
                                    <label for="fecha_hasta" class="form-label">Fecha Hasta:</label>
                                    <input type="date" class="form-control" id="fecha_hasta" name="fecha_hasta" 
                                           value="<?php echo $_GET['fecha_hasta'] ?? ''; ?>">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">&nbsp;</label>
                                    <div class="d-grid">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-search"></i> Filtrar
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Resumen de actividad -->
        <div class="row mb-4">
            <?php
            // Obtener estadísticas de actividad
            $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM participante WHERE id_user = ?");
            $stmt->execute([$_SESSION['usuario_id']]);
            $total_inscripciones = $stmt->fetch()['total'];
            
            $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM registro_participante WHERE id_user = ?");
            $stmt->execute([$_SESSION['usuario_id']]);
            $total_asistencias = $stmt->fetch()['total'];
            
            // Actividad del último mes
            $stmt = $pdo->prepare("
                SELECT COUNT(*) as total 
                FROM participante p 
                INNER JOIN evento e ON p.cod_evento = e.cod_evento 
                WHERE p.id_user = ? AND e.fecha_inicio >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
            ");
            $stmt->execute([$_SESSION['usuario_id']]);
            $actividad_mes = $stmt->fetch()['total'];
            
            // Días activos
            $stmt = $pdo->prepare("
                SELECT COUNT(DISTINCT DATE(fecha_llegada)) as total 
                FROM registro_participante 
                WHERE id_user = ?
            ");
            $stmt->execute([$_SESSION['usuario_id']]);
            $dias_activos = $stmt->fetch()['total'];
            ?>
            
            <div class="col-md-3 mb-4">
                <div class="card bg-primary text-white shadow-sm">
                    <div class="card-body text-center">
                        <h2><i class="fas fa-user-plus"></i> <?php echo $total_inscripciones; ?></h2>
                        <p class="mb-0"><strong>Inscripciones</strong></p>
                        <small>Total de eventos inscritos</small>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3 mb-4">
                <div class="card bg-success text-white shadow-sm">
                    <div class="card-body text-center">
                        <h2><i class="fas fa-check-circle"></i> <?php echo $total_asistencias; ?></h2>
                        <p class="mb-0"><strong>Asistencias</strong></p>
                        <small>Eventos completados</small>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3 mb-4">
                <div class="card bg-warning text-white shadow-sm">
                    <div class="card-body text-center">
                        <h2><i class="fas fa-calendar-alt"></i> <?php echo $actividad_mes; ?></h2>
                        <p class="mb-0"><strong>Último Mes</strong></p>
                        <small>Eventos en 30 días</small>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3 mb-4">
                <div class="card bg-info text-white shadow-sm">
                    <div class="card-body text-center">
                        <h2><i class="fas fa-calendar-day"></i> <?php echo $dias_activos; ?></h2>
                        <p class="mb-0"><strong>Días Activos</strong></p>
                        <small>Días con actividad</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Timeline de actividad -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0"><i class="fas fa-timeline"></i> Timeline de Actividad</h5>
                    </div>
                    <div class="card-body">
                        <div class="timeline">
                            <?php
                            // Construir consulta con filtros
                            $where_conditions = ["p.id_user = ?"];
                            $params = [$_SESSION['usuario_id']];
                            
                            if (!empty($_GET['tipo'])) {
                                switch ($_GET['tipo']) {
                                    case 'inscripcion':
                                        // Solo inscripciones (no filtramos por fecha específica)
                                        break;
                                    case 'asistencia':
                                        $where_conditions[] = "rp.fecha_llegada IS NOT NULL";
                                        break;
                                }
                            }
                            
                            if (!empty($_GET['fecha_desde'])) {
                                $where_conditions[] = "e.fecha_inicio >= ?";
                                $params[] = $_GET['fecha_desde'];
                            }
                            
                            if (!empty($_GET['fecha_hasta'])) {
                                $where_conditions[] = "e.fecha_inicio <= ?";
                                $params[] = $_GET['fecha_hasta'];
                            }
                            
                            $sql = "
                                SELECT e.*, p.id_user, rp.fecha_llegada, rp.hora_salida,
                                       CASE 
                                           WHEN rp.fecha_llegada IS NOT NULL THEN 'asistencia'
                                           ELSE 'inscripcion'
                                       END as tipo_actividad
                                FROM evento e 
                                INNER JOIN participante p ON e.cod_evento = p.cod_evento 
                                LEFT JOIN registro_participante rp ON e.cod_evento = rp.cod_evento AND p.id_user = rp.id_user
                                WHERE " . implode(" AND ", $where_conditions) . "
                                ORDER BY e.fecha_inicio DESC
                                LIMIT 50
                            ";
                            
                            $stmt = $pdo->prepare($sql);
                            $stmt->execute($params);
                            $actividades = $stmt->fetchAll();
                            
                            if (empty($actividades)) {
                                echo '<div class="text-center py-4">';
                                echo '<i class="fas fa-history fa-3x text-muted mb-3"></i>';
                                echo '<p class="text-muted">No hay actividad registrada con los filtros seleccionados.</p>';
                                echo '</div>';
                            } else {
                                foreach ($actividades as $actividad) {
                                    $fecha = new DateTime($actividad['fecha_inicio']);
                                    
                                    if ($actividad['tipo_actividad'] === 'asistencia') {
                                        $icono = 'fas fa-check-circle';
                                        $color = 'success';
                                        $titulo = 'Asistencia Registrada';
                                        $fecha_llegada = new DateTime($actividad['fecha_llegada']);
                                        $descripcion = 'Asististe al evento el ' . $fecha_llegada->format('d/m/Y') . ' a las ' . $fecha_llegada->format('H:i');
                                    } else {
                                        $icono = 'fas fa-user-plus';
                                        $color = 'primary';
                                        $titulo = 'Inscripción';
                                        $descripcion = 'Te inscribiste en el evento';
                                    }
                                    
                                    echo '<div class="timeline-item mb-4">';
                                    echo '<div class="row">';
                                    echo '<div class="col-md-1 text-center">';
                                    echo '<div class="timeline-marker bg-' . $color . ' text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">';
                                    echo '<i class="' . $icono . '"></i>';
                                    echo '</div>';
                                    echo '</div>';
                                    echo '<div class="col-md-11">';
                                    echo '<div class="card border-' . $color . '">';
                                    echo '<div class="card-body">';
                                    echo '<div class="d-flex justify-content-between align-items-start">';
                                    echo '<div>';
                                    echo '<h6 class="card-title text-' . $color . '">' . $titulo . '</h6>';
                                    echo '<h5 class="mb-1">' . htmlspecialchars($actividad['nom_evento']) . '</h5>';
                                    echo '<p class="text-muted mb-1">' . $descripcion . '</p>';
                                    echo '<small class="text-muted">';
                                    echo '<i class="fas fa-calendar"></i> ' . $fecha->format('d/m/Y') . ' ';
                                    echo '<i class="fas fa-clock"></i> ' . $actividad['hora'] . ' ';
                                    echo '<i class="fas fa-map-marker-alt"></i> ' . ($actividad['ubicacion'] ?? 'Por definir');
                                    echo '</small>';
                                    echo '</div>';
                                    echo '<div class="text-end">';
                                    echo '<span class="badge bg-' . $color . '">' . $actividad['cod_evento'] . '</span>';
                                    echo '</div>';
                                    echo '</div>';
                                    echo '</div>';
                                    echo '</div>';
                                    echo '</div>';
                                    echo '</div>';
                                }
                            }
                            ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Actividad por mes -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-warning text-white">
                        <h5 class="mb-0"><i class="fas fa-chart-bar"></i> Actividad por Mes</h5>
                    </div>
                    <div class="card-body">
                        <?php
                        $stmt = $pdo->prepare("
                            SELECT 
                                DATE_FORMAT(e.fecha_inicio, '%Y-%m') as mes,
                                COUNT(*) as total_eventos,
                                COUNT(rp.fecha_llegada) as asistencias
                            FROM evento e 
                            INNER JOIN participante p ON e.cod_evento = p.cod_evento 
                            LEFT JOIN registro_participante rp ON e.cod_evento = rp.cod_evento AND p.id_user = rp.id_user
                            WHERE p.id_user = ? AND e.fecha_inicio >= DATE_SUB(CURDATE(), INTERVAL 12 MONTH)
                            GROUP BY DATE_FORMAT(e.fecha_inicio, '%Y-%m')
                            ORDER BY mes DESC
                        ");
                        $stmt->execute([$_SESSION['usuario_id']]);
                        $actividad_mensual = $stmt->fetchAll();
                        
                        if (empty($actividad_mensual)) {
                            echo '<p class="text-muted text-center">No hay actividad registrada en los últimos 12 meses.</p>';
                        } else {
                            echo '<div class="table-responsive">';
                            echo '<table class="table table-striped">';
                            echo '<thead><tr><th>Mes</th><th>Eventos</th><th>Asistencias</th><th>Porcentaje</th><th>Progreso</th></tr></thead>';
                            echo '<tbody>';
                            foreach ($actividad_mensual as $mes) {
                                $fecha_mes = new DateTime($mes['mes'] . '-01');
                                $porcentaje = $mes['total_eventos'] > 0 ? round(($mes['asistencias'] / $mes['total_eventos']) * 100) : 0;
                                
                                echo '<tr>';
                                echo '<td><strong>' . $fecha_mes->format('F Y') . '</strong></td>';
                                echo '<td><span class="badge bg-primary">' . $mes['total_eventos'] . '</span></td>';
                                echo '<td><span class="badge bg-success">' . $mes['asistencias'] . '</span></td>';
                                echo '<td><strong>' . $porcentaje . '%</strong></td>';
                                echo '<td>';
                                echo '<div class="progress" style="height: 20px;">';
                                echo '<div class="progress-bar bg-success" role="progressbar" style="width: ' . $porcentaje . '%" aria-valuenow="' . $porcentaje . '" aria-valuemin="0" aria-valuemax="100">';
                                echo $porcentaje . '%';
                                echo '</div>';
                                echo '</div>';
                                echo '</td>';
                                echo '</tr>';
                            }
                            echo '</tbody></table></div>';
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Botón volver -->
        <div class="mt-3">
            <a href="index.php?accion=dashboard_estudiante" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Volver al Dashboard
            </a>
        </div>
    </div>

    <style>
        .timeline-item {
            position: relative;
        }
        
        .timeline-item:not(:last-child)::after {
            content: '';
            position: absolute;
            left: 19px;
            top: 40px;
            width: 2px;
            height: calc(100% + 1rem);
            background-color: #dee2e6;
        }
        
        .timeline-marker {
            position: relative;
            z-index: 1;
        }
    </style>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
