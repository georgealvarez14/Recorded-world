<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Asistencia - Estudiante</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
                <div class="card bg-info text-white">
                    <div class="card-body text-center">
                        <h2><i class="fas fa-chart-bar"></i> Mi Historial de Asistencia</h2>
                        <p class="mb-0">Revisa tu rendimiento y estadísticas de asistencia</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Estadísticas generales -->
        <div class="row mb-4">
            <?php
            // Obtener estadísticas del estudiante
            $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM participante WHERE id_user = ?");
            $stmt->execute([$_SESSION['usuario_id']]);
            $total_eventos = $stmt->fetch()['total'];
            
            $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM registro_participante WHERE id_user = ?");
            $stmt->execute([$_SESSION['usuario_id']]);
            $asistencias = $stmt->fetch()['total'];
            
            $faltas = $total_eventos - $asistencias;
            $porcentaje = $total_eventos > 0 ? round(($asistencias / $total_eventos) * 100) : 0;
            
            // Obtener eventos de este mes
            $stmt = $pdo->prepare("
                SELECT COUNT(*) as total 
                FROM participante p 
                INNER JOIN evento e ON p.cod_evento = e.cod_evento 
                WHERE p.id_user = ? AND MONTH(e.fecha_inicio) = MONTH(CURDATE()) AND YEAR(e.fecha_inicio) = YEAR(CURDATE())
            ");
            $stmt->execute([$_SESSION['usuario_id']]);
            $eventos_mes = $stmt->fetch()['total'];
            
            // Obtener asistencias de este mes
            $stmt = $pdo->prepare("
                SELECT COUNT(*) as total 
                FROM registro_participante rp 
                INNER JOIN evento e ON rp.cod_evento = e.cod_evento 
                WHERE rp.id_user = ? AND MONTH(e.fecha_inicio) = MONTH(CURDATE()) AND YEAR(e.fecha_inicio) = YEAR(CURDATE())
            ");
            $stmt->execute([$_SESSION['usuario_id']]);
            $asistencias_mes = $stmt->fetch()['total'];
            ?>
            
            <div class="col-md-3 mb-4">
                <div class="card bg-primary text-white shadow-sm">
                    <div class="card-body text-center">
                        <h2><i class="fas fa-calendar-check"></i> <?php echo $total_eventos; ?></h2>
                        <p class="mb-0"><strong>Total Eventos</strong></p>
                        <small>Eventos inscritos</small>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3 mb-4">
                <div class="card bg-success text-white shadow-sm">
                    <div class="card-body text-center">
                        <h2><i class="fas fa-check-circle"></i> <?php echo $asistencias; ?></h2>
                        <p class="mb-0"><strong>Asistencias</strong></p>
                        <small>Eventos asistidos</small>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3 mb-4">
                <div class="card bg-danger text-white shadow-sm">
                    <div class="card-body text-center">
                        <h2><i class="fas fa-times-circle"></i> <?php echo $faltas; ?></h2>
                        <p class="mb-0"><strong>Faltas</strong></p>
                        <small>Eventos no asistidos</small>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3 mb-4">
                <div class="card bg-info text-white shadow-sm">
                    <div class="card-body text-center">
                        <?php
                        $icono = $porcentaje >= 80 ? 'fas fa-trophy' : ($porcentaje >= 60 ? 'fas fa-medal' : 'fas fa-chart-line');
                        ?>
                        <h2><i class="<?php echo $icono; ?>"></i> <?php echo $porcentaje; ?>%</h2>
                        <p class="mb-0"><strong>Asistencia</strong></p>
                        <small><?php echo $porcentaje >= 80 ? '¡Excelente!' : ($porcentaje >= 60 ? 'Bueno' : 'Puedes mejorar'); ?></small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Gráfico de asistencia -->
        <div class="row mb-4">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="fas fa-chart-pie"></i> Gráfico de Asistencia</h5>
                    </div>
                    <div class="card-body">
                        <canvas id="asistenciaChart" width="400" height="200"></canvas>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0"><i class="fas fa-calendar-alt"></i> Este Mes</h5>
                    </div>
                    <div class="card-body">
                        <div class="text-center mb-3">
                            <h3 class="text-primary"><?php echo $eventos_mes; ?></h3>
                            <p class="mb-0">Eventos del Mes</p>
                        </div>
                        
                        <div class="text-center mb-3">
                            <h3 class="text-success"><?php echo $asistencias_mes; ?></h3>
                            <p class="mb-0">Asistencias del Mes</p>
                        </div>
                        
                        <?php
                        $porcentaje_mes = $eventos_mes > 0 ? round(($asistencias_mes / $eventos_mes) * 100) : 0;
                        ?>
                        <div class="progress mb-3" style="height: 20px;">
                            <div class="progress-bar bg-success" role="progressbar" 
                                 style="width: <?php echo $porcentaje_mes; ?>%" 
                                 aria-valuenow="<?php echo $porcentaje_mes; ?>" 
                                 aria-valuemin="0" aria-valuemax="100">
                                <?php echo $porcentaje_mes; ?>%
                            </div>
                        </div>
                        
                        <p class="text-center small text-muted">
                            Asistencia del mes actual
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Historial detallado -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-warning text-white">
                        <h5 class="mb-0"><i class="fas fa-list"></i> Historial Detallado</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Evento</th>
                                        <th>Fecha</th>
                                        <th>Hora</th>
                                        <th>Ubicación</th>
                                        <th>Estado</th>
                                        <th>Hora de Llegada</th>
                                        <th>Hora de Salida</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $stmt = $pdo->prepare("
                                        SELECT e.*, p.id_user, rp.fecha_llegada, rp.hora_salida
                                        FROM evento e 
                                        INNER JOIN participante p ON e.cod_evento = p.cod_evento 
                                        LEFT JOIN registro_participante rp ON e.cod_evento = rp.cod_evento AND p.id_user = rp.id_user
                                        WHERE p.id_user = ?
                                        ORDER BY e.fecha_inicio DESC
                                    ");
                                    $stmt->execute([$_SESSION['usuario_id']]);
                                    $historial = $stmt->fetchAll();
                                    
                                    if (empty($historial)) {
                                        echo "<tr><td colspan='7' class='text-center text-muted'>No tienes eventos registrados</td></tr>";
                                    } else {
                                        foreach ($historial as $evento) {
                                            $fecha = new DateTime($evento['fecha_inicio']);
                                            $hoy = new DateTime();
                                            
                                            // Determinar estado
                                            if ($evento['fecha_llegada']) {
                                                $estado = '<span class="badge bg-success"><i class="fas fa-check"></i> Asistió</span>';
                                            } else {
                                                if ($fecha < $hoy) {
                                                    $estado = '<span class="badge bg-danger"><i class="fas fa-times"></i> No asistió</span>';
                                                } else {
                                                    $estado = '<span class="badge bg-warning"><i class="fas fa-clock"></i> Pendiente</span>';
                                                }
                                            }
                                            
                                            echo '<tr>';
                                            echo '<td><strong>' . htmlspecialchars($evento['nom_evento']) . '</strong><br><small class="text-muted">' . $evento['cod_evento'] . '</small></td>';
                                            echo '<td>' . $fecha->format('d/m/Y') . '</td>';
                                            echo '<td>' . $evento['hora'] . '</td>';
                                            echo '<td>' . ($evento['ubicacion'] ?? 'Por definir') . '</td>';
                                            echo '<td>' . $estado . '</td>';
                                            echo '<td>' . ($evento['fecha_llegada'] ? (new DateTime($evento['fecha_llegada']))->format('H:i') : '-') . '</td>';
                                            echo '<td>' . ($evento['hora_salida'] ?? '-') . '</td>';
                                            echo '</tr>';
                                        }
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recomendaciones -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0"><i class="fas fa-lightbulb"></i> Recomendaciones</h5>
                    </div>
                    <div class="card-body">
                        <?php if ($porcentaje >= 80): ?>
                        <div class="alert alert-success">
                            <h6><i class="fas fa-trophy"></i> ¡Excelente Rendimiento!</h6>
                            <p class="mb-0">Tu porcentaje de asistencia es excelente. ¡Sigue así!</p>
                        </div>
                        <?php elseif ($porcentaje >= 60): ?>
                        <div class="alert alert-warning">
                            <h6><i class="fas fa-medal"></i> Buen Rendimiento</h6>
                            <p class="mb-0">Tu asistencia es buena, pero puedes mejorar. Intenta asistir a más eventos.</p>
                        </div>
                        <?php else: ?>
                        <div class="alert alert-danger">
                            <h6><i class="fas fa-exclamation-triangle"></i> Necesitas Mejorar</h6>
                            <p class="mb-0">Tu porcentaje de asistencia es bajo. Te recomendamos asistir a más eventos para mejorar tu rendimiento académico.</p>
                        </div>
                        <?php endif; ?>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <h6><i class="fas fa-calendar-plus text-primary"></i> Próximos Pasos:</h6>
                                <ul>
                                    <li>Revisa los eventos disponibles para inscribirte</li>
                                    <li>Mantén un registro de tus eventos programados</li>
                                    <li>Llega puntual a los eventos</li>
                                    <li>Registra tu asistencia usando el código QR</li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <h6><i class="fas fa-target text-success"></i> Objetivos:</h6>
                                <ul>
                                    <li>Mantener una asistencia superior al 80%</li>
                                    <li>Participar activamente en los eventos</li>
                                    <li>Completar todos los eventos inscritos</li>
                                    <li>Obtener certificados de participación</li>
                                </ul>
                            </div>
                        </div>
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

    <script>
        // Gráfico de asistencia
        const ctx = document.getElementById('asistenciaChart').getContext('2d');
        const asistenciaChart = new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['Asistencias', 'Faltas'],
                datasets: [{
                    data: [<?php echo $asistencias; ?>, <?php echo $faltas; ?>],
                    backgroundColor: [
                        '#28a745',
                        '#dc3545'
                    ],
                    borderWidth: 2,
                    borderColor: '#fff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 20,
                            usePointStyle: true
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                const percentage = ((context.parsed / total) * 100).toFixed(1);
                                return context.label + ': ' + context.parsed + ' (' + percentage + '%)';
                            }
                        }
                    }
                }
            }
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
