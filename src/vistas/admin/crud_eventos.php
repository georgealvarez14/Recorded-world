<?php
// Verificar que el usuario es administrador
if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
    header('Location: index.php?accion=login');
    exit;
}

// Obtener parámetros de búsqueda
$buscar = $_GET['buscar'] ?? '';
$materia = $_GET['materia'] ?? '';
$fecha_desde = $_GET['fecha_desde'] ?? '';
$fecha_hasta = $_GET['fecha_hasta'] ?? '';

// Construir consulta con filtros
$where_conditions = ["1=1"];
$params = [];

if (!empty($buscar)) {
    $where_conditions[] = "(e.nom_evento LIKE ? OR e.descripcion LIKE ? OR e.ubicacion LIKE ?)";
    $params[] = "%$buscar%";
    $params[] = "%$buscar%";
    $params[] = "%$buscar%";
}

if (!empty($materia)) {
    $where_conditions[] = "e.materia = ?";
    $params[] = $materia;
}

if (!empty($fecha_desde)) {
    $where_conditions[] = "e.fecha_inicio >= ?";
    $params[] = $fecha_desde;
}

if (!empty($fecha_hasta)) {
    $where_conditions[] = "e.fecha_inicio <= ?";
    $params[] = $fecha_hasta;
}

// Consulta principal
$sql = "
    SELECT e.*, m.descripcion as nombre_materia,
           (SELECT COUNT(*) FROM participante p WHERE p.cod_evento = e.cod_evento) as total_participantes,
           (SELECT COUNT(*) FROM registro_participante rp WHERE rp.cod_evento = e.cod_evento) as total_asistentes
    FROM evento e 
    LEFT JOIN materias m ON CONVERT(e.materia USING utf8) = CONVERT(m.cod_categoria USING utf8)
    WHERE " . implode(" AND ", $where_conditions) . "
    ORDER BY e.fecha_inicio DESC
    LIMIT 100
";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$eventos = $stmt->fetchAll();

// Verificar QR para cada evento
foreach ($eventos as &$evento) {
    $tiene_qr = false;
    $ruta_qr_correcta = '';
    
    if (isset($evento['qr']) && !empty($evento['qr'])) {
        $rutas_posibles = [
            $evento['qr'],
            '../' . $evento['qr'],
            __DIR__ . '/../../' . $evento['qr'],
            'uploads/qr/eventos/' . basename($evento['qr'])
        ];
        
        foreach ($rutas_posibles as $ruta) {
            if (file_exists($ruta)) {
                $tiene_qr = true;
                $ruta_qr_correcta = $ruta;
                break;
            }
        }
    }
    
    $evento['tiene_qr'] = $tiene_qr;
    $evento['ruta_qr'] = $ruta_qr_correcta;
}

// Obtener materias para el filtro
$stmt_materias = $pdo->query("SELECT * FROM materias ORDER BY descripcion");
$materias = $stmt_materias->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Eventos - Administrador</title>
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

        .search-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        .table-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            padding: 2rem;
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

        .table td {
            vertical-align: middle;
        }

        .badge {
            font-size: 0.75rem;
            padding: 0.5rem 0.75rem;
        }

        .btn-action {
            padding: 0.375rem 0.75rem;
            margin: 0 0.125rem;
            border-radius: 6px;
            font-size: 0.875rem;
        }

        .event-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            padding: 1.5rem;
            margin-bottom: 1rem;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }

        .event-card:hover {
            transform: translateY(-2px);
        }

        .event-title {
            color: var(--primary-color);
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .event-meta {
            color: #6c757d;
            font-size: 0.9rem;
        }

        .stats-row {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        .stat-item {
            text-align: center;
            padding: 1rem;
        }

        .stat-number {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .stat-label {
            color: #6c757d;
            font-size: 0.9rem;
        }

        .event-status {
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 500;
        }

        .status-activo {
            background: rgba(39, 174, 96, 0.1);
            color: var(--success-color);
        }

        .status-finalizado {
            background: rgba(108, 117, 125, 0.1);
            color: #6c757d;
        }

        .status-proximo {
            background: rgba(243, 156, 18, 0.1);
            color: var(--warning-color);
        }

        .event-card.sin-qr {
            border-left: 4px solid #e74c3c;
            background: rgba(231, 76, 60, 0.05);
        }

        .event-card.sin-qr .event-title {
            color: #e74c3c;
        }

        .qr-status {
            padding: 0.25rem 0.5rem;
            border-radius: 12px;
            font-size: 0.7rem;
            font-weight: 500;
            margin-left: 0.5rem;
        }

        .qr-status.sin-qr {
            background: rgba(231, 76, 60, 0.1);
            color: #e74c3c;
        }

        .qr-status.con-qr {
            background: rgba(39, 174, 96, 0.1);
            color: #27ae60;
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

        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-triangle me-2"></i><?php echo $_SESSION['error']; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>

        <!-- Header de la página -->
        <div class="page-header">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1 class="mb-2">
                        <i class="fas fa-calendar-alt me-3"></i>Gestión de Eventos
                    </h1>
                    <p class="text-muted mb-0">Administra todos los eventos del sistema educativo</p>
                </div>
                <div class="col-md-4 text-end">
                    <a href="index.php?accion=crear_evento_admin" class="btn btn-primary btn-lg">
                        <i class="fas fa-calendar-plus me-2"></i>Nuevo Evento
                    </a>
                </div>
            </div>
        </div>

        <!-- Estadísticas -->
        <div class="stats-row">
            <div class="row">
                <div class="col-md-3">
                    <div class="stat-item">
                        <div class="stat-number text-primary"><?php echo count($eventos); ?></div>
                        <div class="stat-label">Eventos Mostrados</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-item">
                        <div class="stat-number text-success">
                            <?php 
                            $eventos_activos = array_filter($eventos, function($e) {
                                return strtotime($e['fecha_inicio']) >= time();
                            });
                            echo count($eventos_activos);
                            ?>
                        </div>
                        <div class="stat-label">Eventos Activos</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-item">
                        <div class="stat-number text-info">
                            <?php echo array_sum(array_column($eventos, 'total_participantes')); ?>
                        </div>
                        <div class="stat-label">Total Participantes</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-item">
                        <div class="stat-number text-warning">
                            <?php echo array_sum(array_column($eventos, 'total_asistentes')); ?>
                        </div>
                        <div class="stat-label">Total Asistentes</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Búsqueda y Filtros -->
        <div class="search-card">
            <form method="GET" action="index.php">
                <input type="hidden" name="accion" value="crud_eventos">
                <div class="row g-3">
                    <div class="col-md-3">
                        <label for="buscar" class="form-label">Buscar</label>
                        <input type="text" class="form-control" id="buscar" name="buscar" 
                               value="<?php echo htmlspecialchars($buscar); ?>" 
                               placeholder="Nombre, descripción o ubicación...">
                    </div>
                    <div class="col-md-2">
                        <label for="materia" class="form-label">Materia</label>
                        <select class="form-select" id="materia" name="materia">
                            <option value="">Todas las materias</option>
                            <?php foreach ($materias as $materia_item): ?>
                                <option value="<?php echo $materia_item['cod_categoria']; ?>" 
                                        <?php echo $materia === $materia_item['cod_categoria'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($materia_item['descripcion']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label for="fecha_desde" class="form-label">Desde</label>
                        <input type="date" class="form-control" id="fecha_desde" name="fecha_desde" 
                               value="<?php echo htmlspecialchars($fecha_desde); ?>">
                    </div>
                    <div class="col-md-2">
                        <label for="fecha_hasta" class="form-label">Hasta</label>
                        <input type="date" class="form-control" id="fecha_hasta" name="fecha_hasta" 
                               value="<?php echo htmlspecialchars($fecha_hasta); ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">&nbsp;</label>
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-search me-2"></i>Buscar
                            </button>
                            <a href="index.php?accion=crud_eventos" class="btn btn-outline-secondary">
                                <i class="fas fa-times me-2"></i>Limpiar
                            </a>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <!-- Lista de Eventos -->
        <div class="table-card">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0">
                    <i class="fas fa-list me-2"></i>Lista de Eventos
                </h5>
                <span class="badge bg-secondary"><?php echo count($eventos); ?> registros</span>
            </div>

            <?php if (empty($eventos)): ?>
                <div class="text-center text-muted py-5">
                    <i class="fas fa-calendar-times fa-3x mb-3"></i>
                    <h5>No se encontraron eventos</h5>
                    <p>No hay eventos que coincidan con los criterios de búsqueda</p>
                    <a href="index.php?accion=crear_evento_admin" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>Crear Primer Evento
                    </a>
                </div>
            <?php else: ?>
                <div class="row">
                    <?php foreach ($eventos as $evento): ?>
                        <?php
                        $fecha_evento = strtotime($evento['fecha_inicio']);
                        $hoy = time();
                        
                        if ($fecha_evento < $hoy) {
                            $status = 'finalizado';
                            $status_text = 'Finalizado';
                        } elseif ($fecha_evento <= $hoy + (7 * 24 * 60 * 60)) {
                            $status = 'proximo';
                            $status_text = 'Próximo';
                        } else {
                            $status = 'activo';
                            $status_text = 'Activo';
                        }
                        ?>
                        <div class="col-md-6 col-lg-4 mb-3">
                            <div class="event-card <?php echo !$evento['tiene_qr'] ? 'sin-qr' : ''; ?>">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <h6 class="event-title mb-0"><?php echo htmlspecialchars($evento['nom_evento']); ?></h6>
                                    <div class="d-flex align-items-center">
                                        <span class="event-status status-<?php echo $status; ?>">
                                            <?php echo $status_text; ?>
                                        </span>
                                        <span class="qr-status <?php echo $evento['tiene_qr'] ? 'con-qr' : 'sin-qr'; ?>">
                                            <?php echo $evento['tiene_qr'] ? 'QR ✓' : 'Sin QR'; ?>
                                        </span>
                                    </div>
                                </div>
                                
                                <p class="event-meta mb-2">
                                    <i class="fas fa-calendar me-1"></i>
                                    <?php echo date('d/m/Y', $fecha_evento); ?>
                                    <?php if ($evento['hora']): ?>
                                        - <?php echo $evento['hora']; ?>
                                    <?php endif; ?>
                                </p>
                                
                                <?php if ($evento['ubicacion']): ?>
                                    <p class="event-meta mb-2">
                                        <i class="fas fa-map-marker-alt me-1"></i>
                                        <?php echo htmlspecialchars($evento['ubicacion']); ?>
                                    </p>
                                <?php endif; ?>
                                
                                <?php if ($evento['nombre_materia']): ?>
                                    <p class="event-meta mb-2">
                                        <i class="fas fa-book me-1"></i>
                                        <?php echo htmlspecialchars($evento['nombre_materia']); ?>
                                    </p>
                                <?php endif; ?>
                                
                                <div class="row text-center mb-3">
                                    <div class="col-6">
                                        <div class="stat-number text-info" style="font-size: 1.2rem;">
                                            <?php echo $evento['total_participantes']; ?>
                                        </div>
                                        <div class="stat-label" style="font-size: 0.8rem;">Participantes</div>
                                    </div>
                                    <div class="col-6">
                                        <div class="stat-number text-success" style="font-size: 1.2rem;">
                                            <?php echo $evento['total_asistentes']; ?>
                                        </div>
                                        <div class="stat-label" style="font-size: 0.8rem;">Asistentes</div>
                                    </div>
                                </div>
                                
                                <div class="btn-group w-100" role="group">
                                    <a href="index.php?accion=ver_evento_admin&id=<?php echo $evento['cod_evento']; ?>" 
                                       class="btn btn-info btn-sm" title="Ver detalles">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="index.php?accion=editar_evento_admin&id=<?php echo $evento['cod_evento']; ?>" 
                                       class="btn btn-warning btn-sm" title="Editar">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="index.php?accion=evento_responsables&id=<?php echo $evento['cod_evento']; ?>" 
                                       class="btn btn-secondary btn-sm" title="Responsables">
                                        <i class="fas fa-users-cog"></i>
                                    </a>
                                    <a href="index.php?accion=registro_participantes&id=<?php echo $evento['cod_evento']; ?>" 
                                       class="btn btn-info btn-sm" title="Participantes">
                                        <i class="fas fa-users"></i>
                                    </a>
                                    <?php if ($evento['tiene_qr']): ?>
                                        <a href="<?php echo $evento['ruta_qr']; ?>" 
                                           class="btn btn-success btn-sm" title="Ver QR" target="_blank">
                                            <i class="fas fa-qrcode"></i>
                                        </a>
                                    <?php else: ?>
                                        <button type="button" class="btn btn-danger btn-sm" 
                                                onclick="generarQREvento('<?php echo $evento['cod_evento']; ?>', '<?php echo htmlspecialchars($evento['nom_evento']); ?>')"
                                                title="Generar QR">
                                            <i class="fas fa-qrcode"></i>
                                        </button>
                                    <?php endif; ?>
                                    <button type="button" class="btn btn-outline-danger btn-sm" 
                                            onclick="confirmarEliminar('<?php echo $evento['cod_evento']; ?>', '<?php echo htmlspecialchars($evento['nom_evento']); ?>')"
                                            title="Eliminar">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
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
        function confirmarEliminar(id, nombre) {
            if (confirm(`¿Estás seguro de eliminar el evento "${nombre}"?\n\nEsta acción no se puede deshacer.`)) {
                window.location.href = `index.php?accion=eliminar_evento_admin&id=${id}`;
            }
        }

        function generarQREvento(codEvento, nombreEvento) {
            if (confirm(`¿Desea generar un código QR para el evento "${nombreEvento}"?`)) {
                // Mostrar indicador de carga
                const button = event.target.closest('button');
                const originalHTML = button.innerHTML;
                button.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
                button.disabled = true;
                
                // Redirigir a la generación de QR
                window.location.href = `index.php?accion=generar_qr_evento&id=${codEvento}`;
            }
        }
    </script>
</body>
</html>
