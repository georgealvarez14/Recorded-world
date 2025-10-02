<?php
// Verificar que el usuario es administrador
if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
    header('Location: index.php?accion=login');
    exit;
}

// Obtener parámetros de búsqueda y filtros
$buscar = $_GET['buscar'] ?? '';
$estado = $_GET['estado'] ?? '';
$materia = $_GET['materia'] ?? '';

// Construir consulta con filtros
$where_conditions = ["1=1"];
$params = [];

if (!empty($buscar)) {
    $where_conditions[] = "(pe.nombre_evento LIKE ? OR pe.descripcion LIKE ? OR p.nom_user LIKE ?)";
    $params[] = "%$buscar%";
    $params[] = "%$buscar%";
    $params[] = "%$buscar%";
}

if (!empty($estado)) {
    $where_conditions[] = "pe.estado = ?";
    $params[] = $estado;
}

if (!empty($materia)) {
    $where_conditions[] = "pe.materia = ?";
    $params[] = $materia;
}

// Consulta principal
$sql = "
    SELECT pe.*, p.nom_user as docente_nombre, m.descripcion as materia_nombre
    FROM peticiones_evento pe
    LEFT JOIN persona p ON CONVERT(pe.docente_id USING utf8) = CONVERT(p.id_user USING utf8)
    LEFT JOIN materias m ON CONVERT(pe.materia USING utf8) = CONVERT(m.cod_categoria USING utf8)
    WHERE " . implode(" AND ", $where_conditions) . "
    ORDER BY pe.fecha_peticion DESC
";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$peticiones = $stmt->fetchAll();

// Obtener materias para el filtro
$stmt_materias = $pdo->query("SELECT * FROM materias ORDER BY descripcion");
$materias = $stmt_materias->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Peticiones de Eventos - Administrador</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #3498db;
            --success-color: #27ae60;
            --warning-color: #f39c12;
            --danger-color: #e74c3c;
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

        .content-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        .btn-primary {
            background: linear-gradient(45deg, var(--primary-color), var(--secondary-color));
            border: none;
            border-radius: 8px;
            padding: 0.5rem 1.5rem;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        .btn-success {
            background: linear-gradient(45deg, var(--success-color), #2ecc71);
            border: none;
            border-radius: 8px;
        }

        .btn-warning {
            background: linear-gradient(45deg, var(--warning-color), #f1c40f);
            border: none;
            border-radius: 8px;
        }

        .btn-danger {
            background: linear-gradient(45deg, var(--danger-color), #c0392b);
            border: none;
            border-radius: 8px;
        }

        .table {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .table thead th {
            background: var(--primary-color);
            color: white;
            border: none;
            font-weight: 600;
        }

        .table tbody tr:hover {
            background-color: rgba(52, 152, 219, 0.1);
        }

        .search-box {
            background: white;
            border-radius: 10px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .estado-badge {
            padding: 0.4rem 0.8rem;
            border-radius: 15px;
            font-weight: 600;
            font-size: 0.8rem;
        }

        .estado-PENDIENTE { background: linear-gradient(45deg, #f39c12, #f1c40f); color: white; }
        .estado-APROBADA { background: linear-gradient(45deg, #27ae60, #2ecc71); color: white; }
        .estado-RECHAZADA { background: linear-gradient(45deg, #e74c3c, #c0392b); color: white; }

        .peticion-card {
            background: white;
            border-radius: 10px;
            padding: 1.5rem;
            margin-bottom: 1rem;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
            border-left: 4px solid var(--secondary-color);
        }

        .peticion-header {
            display: flex;
            justify-content: between;
            align-items: center;
            margin-bottom: 1rem;
        }

        .peticion-info {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 1rem;
        }

        .info-item {
            display: flex;
            flex-direction: column;
        }

        .info-label {
            font-weight: 600;
            color: var(--primary-color);
            font-size: 0.9rem;
        }

        .info-value {
            color: #666;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php?accion=dashboard">
                <i class="fas fa-arrow-left me-2"></i>Gestión de Peticiones de Eventos
            </a>
            
            <div class="navbar-nav ms-auto">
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

        <div class="content-card">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2><i class="fas fa-clipboard-list me-2"></i>Gestión de Peticiones de Eventos</h2>
                <div class="d-flex gap-2">
                    <span class="badge bg-warning">Pendientes: <?php echo count(array_filter($peticiones, fn($p) => $p['estado'] === 'PENDIENTE')); ?></span>
                    <span class="badge bg-success">Aprobadas: <?php echo count(array_filter($peticiones, fn($p) => $p['estado'] === 'APROBADA')); ?></span>
                    <span class="badge bg-danger">Rechazadas: <?php echo count(array_filter($peticiones, fn($p) => $p['estado'] === 'RECHAZADA')); ?></span>
                </div>
            </div>

            <!-- Filtros -->
            <div class="search-box">
                <form method="GET" class="row g-3">
                    <input type="hidden" name="accion" value="crud_peticiones_eventos">
                    <div class="col-md-4">
                        <input type="text" class="form-control" name="buscar" placeholder="Buscar por nombre, descripción o docente..." value="<?php echo htmlspecialchars($buscar); ?>">
                    </div>
                    <div class="col-md-3">
                        <select class="form-select" name="estado">
                            <option value="">Todos los estados</option>
                            <option value="PENDIENTE" <?php echo $estado === 'PENDIENTE' ? 'selected' : ''; ?>>Pendiente</option>
                            <option value="APROBADA" <?php echo $estado === 'APROBADA' ? 'selected' : ''; ?>>Aprobada</option>
                            <option value="RECHAZADA" <?php echo $estado === 'RECHAZADA' ? 'selected' : ''; ?>>Rechazada</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select class="form-select" name="materia">
                            <option value="">Todas las materias</option>
                            <?php foreach ($materias as $mat): ?>
                                <option value="<?php echo $mat['cod_categoria']; ?>" <?php echo $materia === $mat['cod_categoria'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($mat['descripcion']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-search me-2"></i>Filtrar
                        </button>
                    </div>
                </form>
            </div>

            <!-- Lista de Peticiones -->
            <?php if (!empty($peticiones)): ?>
                <?php foreach ($peticiones as $peticion): ?>
                    <div class="peticion-card">
                        <div class="peticion-header">
                            <div>
                                <h5 class="mb-1"><?php echo htmlspecialchars($peticion['nombre_evento']); ?></h5>
                                <small class="text-muted">Solicitado por: <?php echo htmlspecialchars($peticion['docente_nombre'] ?? 'Docente no encontrado'); ?></small>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <span class="estado-badge estado-<?php echo $peticion['estado']; ?>">
                                    <?php echo $peticion['estado']; ?>
                                </span>
                                <?php if ($peticion['estado'] === 'PENDIENTE'): ?>
                                    <button type="button" class="btn btn-success btn-sm" onclick="aprobarPeticion(<?php echo $peticion['id']; ?>)">
                                        <i class="fas fa-check"></i> Aprobar
                                    </button>
                                    <button type="button" class="btn btn-danger btn-sm" onclick="rechazarPeticion(<?php echo $peticion['id']; ?>)">
                                        <i class="fas fa-times"></i> Rechazar
                                    </button>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="peticion-info">
                            <div class="info-item">
                                <span class="info-label">Descripción</span>
                                <span class="info-value"><?php echo htmlspecialchars($peticion['descripcion']); ?></span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Fecha Propuesta</span>
                                <span class="info-value"><?php echo date('d/m/Y', strtotime($peticion['fecha_propuesta'])); ?></span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Hora Propuesta</span>
                                <span class="info-value"><?php echo date('H:i', strtotime($peticion['hora_propuesta'])); ?></span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Ubicación</span>
                                <span class="info-value"><?php echo htmlspecialchars($peticion['ubicacion']); ?></span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Materia</span>
                                <span class="info-value"><?php echo htmlspecialchars($peticion['materia_nombre'] ?? $peticion['materia']); ?></span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Fecha de Solicitud</span>
                                <span class="info-value"><?php echo date('d/m/Y H:i', strtotime($peticion['fecha_peticion'])); ?></span>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="text-center text-muted py-5">
                    <i class="fas fa-inbox fa-3x mb-3"></i>
                    <h5>No se encontraron peticiones</h5>
                    <p>No hay peticiones que coincidan con los filtros seleccionados.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Modal Aprobar Petición -->
    <div class="modal fade" id="modalAprobar" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-check me-2"></i>Aprobar Petición de Evento</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="index.php" method="POST">
                    <input type="hidden" name="accion" value="aprobar_peticion_evento">
                    <input type="hidden" id="aprobar_peticion_id" name="peticion_id">
                    <div class="modal-body">
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>
                            <strong>Importante:</strong> Al aprobar esta petición, se creará automáticamente un nuevo evento en el sistema.
                        </div>
                        <div class="mb-3">
                            <label for="cod_evento" class="form-label">Código del Evento *</label>
                            <input type="text" class="form-control" id="cod_evento" name="cod_evento" maxlength="6" required>
                            <div class="form-text">Ingrese un código único para el evento (ej: EVT004)</div>
                        </div>
                        <div class="mb-3">
                            <label for="aforo_max" class="form-label">Aforo Máximo *</label>
                            <input type="number" class="form-control" id="aforo_max" name="aforo_max" min="1" max="999" required>
                        </div>
                        <div class="mb-3">
                            <label for="duracion" class="form-label">Duración *</label>
                            <input type="text" class="form-control" id="duracion" name="duracion" placeholder="ej: 2 horas" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-success">Aprobar y Crear Evento</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Rechazar Petición -->
    <div class="modal fade" id="modalRechazar" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-times me-2"></i>Rechazar Petición de Evento</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="index.php" method="POST">
                    <input type="hidden" name="accion" value="rechazar_peticion_evento">
                    <input type="hidden" id="rechazar_peticion_id" name="peticion_id">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="motivo_rechazo" class="form-label">Motivo del Rechazo</label>
                            <textarea class="form-control" id="motivo_rechazo" name="motivo_rechazo" rows="3" placeholder="Explique brevemente el motivo del rechazo..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-danger">Rechazar Petición</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function aprobarPeticion(peticionId) {
            document.getElementById('aprobar_peticion_id').value = peticionId;
            new bootstrap.Modal(document.getElementById('modalAprobar')).show();
        }

        function rechazarPeticion(peticionId) {
            document.getElementById('rechazar_peticion_id').value = peticionId;
            new bootstrap.Modal(document.getElementById('modalRechazar')).show();
        }
    </script>
</body>
</html>
