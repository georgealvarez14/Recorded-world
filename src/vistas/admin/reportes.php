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
    
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM evento WHERE fecha_inicio >= CURDATE()");
    $eventos_activos = $stmt->fetch()['total'];
    
    // Estadísticas de participación
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM participante");
    $total_participaciones = $stmt->fetch()['total'];
    
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM registro_participante");
    $total_asistencias = $stmt->fetch()['total'];
    
    // Estadísticas de QR
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM persona WHERE codigo_qr IS NOT NULL AND codigo_qr != ''");
    $qr_personas = $stmt->fetch()['total'];
    
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM evento WHERE codigo_qr IS NOT NULL AND codigo_qr != ''");
    $qr_eventos = $stmt->fetch()['total'];
    
    // Top eventos más populares
    $stmt = $pdo->query("
        SELECT e.nom_evento, e.fecha_inicio, COUNT(p.id_user) as participantes
        FROM evento e
        LEFT JOIN participante p ON e.cod_evento = p.cod_evento
        GROUP BY e.cod_evento, e.nom_evento, e.fecha_inicio
        ORDER BY participantes DESC
        LIMIT 5
    ");
    $top_eventos = $stmt->fetchAll();
    
    // Distribución por grados
    $stmt = $pdo->query("
        SELECT g.descripcion as grado, COUNT(p.id_user) as total
        FROM grado g
        LEFT JOIN persona p ON g.cod_grado = p.cod_grado AND p.tipo_persona = 'EST'
        GROUP BY g.cod_grado, g.descripcion
        ORDER BY total DESC
    ");
    $distribucion_grados = $stmt->fetchAll();
    
    // Eventos por mes (últimos 6 meses)
    $stmt = $pdo->query("
        SELECT 
            DATE_FORMAT(fecha_inicio, '%Y-%m') as mes,
            COUNT(*) as total
        FROM evento 
        WHERE fecha_inicio >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
        GROUP BY DATE_FORMAT(fecha_inicio, '%Y-%m')
        ORDER BY mes
    ");
    $eventos_por_mes = $stmt->fetchAll();
    
} catch (Exception $e) {
    $error_stats = "Error al cargar estadísticas: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reportes y Estadísticas - Administrador</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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

        .chart-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        .table-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        .table {
            margin-bottom: 0;
        }

        .table th {
            border-top: none;
            font-weight: 600;
            color: var(--primary-color);
            background: rgba(52, 152, 219, 0.05);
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
        <!-- Header de la página -->
        <div class="page-header">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1 class="mb-2">
                        <i class="fas fa-chart-bar me-3"></i>Reportes y Estadísticas
                    </h1>
                    <p class="text-muted mb-0">Análisis completo del sistema educativo</p>
                </div>
                <div class="col-md-4 text-end">
                    <button class="btn btn-primary btn-lg" onclick="window.print()">
                        <i class="fas fa-print me-2"></i>Imprimir Reporte
                    </button>
                </div>
            </div>
        </div>

        <!-- Estadísticas Generales -->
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

        <!-- Estadísticas de Participación -->
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="stats-card text-center">
                    <div class="stats-icon mx-auto" style="background: linear-gradient(45deg, var(--info-color), #3498db);">
                        <i class="fas fa-user-check"></i>
                    </div>
                    <div class="stats-number text-info"><?php echo $total_participaciones; ?></div>
                    <div class="stats-label">Participaciones</div>
                </div>
            </div>
            
            <div class="col-md-4 mb-4">
                <div class="stats-card text-center">
                    <div class="stats-icon mx-auto" style="background: linear-gradient(45deg, var(--success-color), #2ecc71);">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="stats-number text-success"><?php echo $total_asistencias; ?></div>
                    <div class="stats-label">Asistencias</div>
                </div>
            </div>
            
            <div class="col-md-4 mb-4">
                <div class="stats-card text-center">
                    <div class="stats-icon mx-auto" style="background: linear-gradient(45deg, var(--secondary-color), #3498db);">
                        <i class="fas fa-qrcode"></i>
                    </div>
                    <div class="stats-number text-primary"><?php echo $qr_personas + $qr_eventos; ?></div>
                    <div class="stats-label">Códigos QR</div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Gráfico de Distribución por Grados -->
            <div class="col-md-6 mb-4">
                <div class="chart-card">
                    <h4 class="mb-4">
                        <i class="fas fa-chart-pie me-2"></i>Distribución por Grados
                    </h4>
                    <canvas id="gradosChart" width="400" height="300"></canvas>
                </div>
            </div>

            <!-- Gráfico de Eventos por Mes -->
            <div class="col-md-6 mb-4">
                <div class="chart-card">
                    <h4 class="mb-4">
                        <i class="fas fa-chart-line me-2"></i>Eventos por Mes
                    </h4>
                    <canvas id="eventosChart" width="400" height="300"></canvas>
                </div>
            </div>
        </div>

        <!-- Top Eventos -->
        <div class="row">
            <div class="col-md-6 mb-4">
                <div class="table-card">
                    <h4 class="mb-4">
                        <i class="fas fa-trophy me-2"></i>Top 5 Eventos Más Populares
                    </h4>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Evento</th>
                                    <th>Fecha</th>
                                    <th>Participantes</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($top_eventos as $evento): ?>
                                    <tr>
                                        <td>
                                            <strong><?php echo htmlspecialchars($evento['nom_evento']); ?></strong>
                                        </td>
                                        <td><?php echo date('d/m/Y', strtotime($evento['fecha_inicio'])); ?></td>
                                        <td>
                                            <span class="badge bg-primary"><?php echo $evento['participantes']; ?></span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Progreso de QR -->
            <div class="col-md-6 mb-4">
                <div class="table-card">
                    <h4 class="mb-4">
                        <i class="fas fa-qrcode me-2"></i>Progreso de Códigos QR
                    </h4>
                    
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <span>Personas con QR</span>
                            <span><?php echo $qr_personas; ?> / <?php echo $total_personas; ?></span>
                        </div>
                        <div class="progress">
                            <div class="progress-bar bg-success" style="width: <?php echo $total_personas > 0 ? ($qr_personas / $total_personas) * 100 : 0; ?>%"></div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <span>Eventos con QR</span>
                            <span><?php echo $qr_eventos; ?> / <?php echo $total_eventos; ?></span>
                        </div>
                        <div class="progress">
                            <div class="progress-bar bg-info" style="width: <?php echo $total_eventos > 0 ? ($qr_eventos / $total_eventos) * 100 : 0; ?>%"></div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <span>Tasa de Asistencia</span>
                            <span><?php echo $total_participaciones > 0 ? round(($total_asistencias / $total_participaciones) * 100, 1) : 0; ?>%</span>
                        </div>
                        <div class="progress">
                            <div class="progress-bar bg-warning" style="width: <?php echo $total_participaciones > 0 ? ($total_asistencias / $total_participaciones) * 100 : 0; ?>%"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Botón volver -->
        <div class="text-center mt-4">
            <a href="index.php?accion=inicio" class="btn btn-secondary btn-lg">
                <i class="fas fa-arrow-left me-2"></i>Volver al Dashboard
            </a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Gráfico de distribución por grados
        const gradosCtx = document.getElementById('gradosChart').getContext('2d');
        const gradosData = <?php echo json_encode($distribucion_grados); ?>;
        
        new Chart(gradosCtx, {
            type: 'doughnut',
            data: {
                labels: gradosData.map(item => item.grado),
                datasets: [{
                    data: gradosData.map(item => item.total),
                    backgroundColor: [
                        '#3498db',
                        '#2ecc71',
                        '#f39c12',
                        '#e74c3c',
                        '#9b59b6',
                        '#1abc9c',
                        '#34495e'
                    ]
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });

        // Gráfico de eventos por mes
        const eventosCtx = document.getElementById('eventosChart').getContext('2d');
        const eventosData = <?php echo json_encode($eventos_por_mes); ?>;
        
        new Chart(eventosCtx, {
            type: 'line',
            data: {
                labels: eventosData.map(item => {
                    const date = new Date(item.mes + '-01');
                    return date.toLocaleDateString('es-ES', { month: 'short', year: 'numeric' });
                }),
                datasets: [{
                    label: 'Eventos',
                    data: eventosData.map(item => item.total),
                    borderColor: '#3498db',
                    backgroundColor: 'rgba(52, 152, 219, 0.1)',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>
</body>
</html>
