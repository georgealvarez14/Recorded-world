<?php
// Verificar autenticación
if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
    header('Location: index.php?accion=login');
    exit;
}

// Obtener filtros
$filtro_estado = $_GET['estado'] ?? 'todos';
$filtro_fecha = $_GET['fecha'] ?? 'todos';
$buscar = $_GET['buscar'] ?? '';

// Construir consulta con filtros
$where_conditions = [];
$params = [];

if ($filtro_estado !== 'todos') {
    $where_conditions[] = "estado = ?";
    $params[] = $filtro_estado;
}

if ($filtro_fecha !== 'todos') {
    switch ($filtro_fecha) {
        case 'hoy':
            $where_conditions[] = "DATE(fecha_peticion) = CURDATE()";
            break;
        case 'semana':
            $where_conditions[] = "fecha_peticion >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)";
            break;
        case 'mes':
            $where_conditions[] = "fecha_peticion >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)";
            break;
    }
}

if (!empty($buscar)) {
    $where_conditions[] = "(nombre_evento LIKE ? OR descripcion LIKE ? OR ubicacion LIKE ?)";
    $params[] = "%$buscar%";
    $params[] = "%$buscar%";
    $params[] = "%$buscar%";
}

$where_clause = !empty($where_conditions) ? 'WHERE ' . implode(' AND ', $where_conditions) : '';

try {
    // Obtener estadísticas
    $stmt = $pdo->prepare("
        SELECT 
            COUNT(*) as total,
            COUNT(CASE WHEN estado = 'PENDIENTE' THEN 1 END) as pendientes,
            COUNT(CASE WHEN estado = 'APROBADA' THEN 1 END) as aprobadas,
            COUNT(CASE WHEN estado = 'RECHAZADA' THEN 1 END) as rechazadas
        FROM peticiones_evento
    ");
    $stmt->execute();
    $estadisticas = $stmt->fetch(PDO::FETCH_ASSOC);
    
    // Obtener peticiones
    $stmt = $pdo->prepare("
        SELECT 
            pe.*,
            p.nom_user as docente_nombre,
            p.correo_user as docente_email
        FROM peticiones_evento pe
        LEFT JOIN persona p ON CONVERT(pe.docente_id USING utf8) = CONVERT(p.id_user USING utf8)
        $where_clause
        ORDER BY pe.fecha_peticion DESC
        LIMIT 50
    ");
    $stmt->execute($params);
    $peticiones = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
} catch (Exception $e) {
    $estadisticas = [
        'total' => 0,
        'pendientes' => 0,
        'aprobadas' => 0,
        'rechazadas' => 0
    ];
    $peticiones = [];
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Peticiones de Eventos - Administrador</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .navbar {
            background-color: #007bff !important;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .navbar-brand {
            font-weight: 600;
            color: white !important;
        }

        .navbar-nav .nav-link {
            color: rgba(255,255,255,0.9) !important;
        }

        .navbar-nav .nav-link:hover {
            color: white !important;
        }

        .card {
            border: 1px solid #dee2e6;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .card-header {
            background-color: #007bff;
            color: white;
            border-bottom: 1px solid #dee2e6;
            font-weight: 600;
        }

        .btn {
            border-radius: 4px;
            font-weight: 500;
        }

        .table {
            border: 1px solid #dee2e6;
        }

        .table thead th {
            background-color: #6c757d;
            color: white;
            border: none;
            font-weight: 600;
        }

        .badge {
            font-size: 0.8rem;
            padding: 0.4rem 0.6rem;
        }

        .modal-header {
            background-color: #007bff;
            color: white;
        }

        .form-control, .form-select {
            border: 1px solid #ced4da;
        }

        .form-control:focus, .form-select:focus {
            border-color: #007bff;
            box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
        }

        .page-header {
            background-color: white;
            padding: 1.5rem;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            margin-bottom: 1.5rem;
        }

        .stats-card {
            background-color: white;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 1rem;
            text-align: center;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .stats-number {
            font-size: 2rem;
            font-weight: bold;
            color: #007bff;
        }

        .stats-label {
            color: #6c757d;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>
    <!-- Navegación -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php?accion=dashboard">
                <i class="fas fa-calendar-plus me-2"></i>Peticiones de Eventos
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?accion=dashboard">
                            <i class="fas fa-home me-1"></i>Inicio
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

<div class="container-fluid mt-4">
    <div class="row">
        <div class="col-12">
            <!-- Header -->
            <div class="page-header">
                <h2 class="mb-0">
                    <i class="fas fa-calendar-plus text-primary me-2"></i> 
                    Peticiones de Eventos
                </h2>
                <p class="text-muted mb-0">Gestionar peticiones de eventos de los docentes</p>
            </div>
                <div class="d-flex gap-2">
                    <button class="btn btn-success" onclick="aprobarTodasPendientes()">
                        <i class="fas fa-check-double"></i> Aprobar Todas Pendientes
                    </button>
                    <button class="btn btn-info" onclick="cargarPeticiones()">
                        <i class="fas fa-sync-alt"></i> Actualizar
                    </button>
                </div>
            </div>

            <!-- Estadísticas -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card bg-primary text-white">
                        <div class="card-body text-center">
                            <h3><?php echo $estadisticas['total']; ?></h3>
                            <small>Total Peticiones</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-warning text-white">
                        <div class="card-body text-center">
                            <h3><?php echo $estadisticas['pendientes']; ?></h3>
                            <small>Pendientes</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-success text-white">
                        <div class="card-body text-center">
                            <h3><?php echo $estadisticas['aprobadas']; ?></h3>
                            <small>Aprobadas</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-danger text-white">
                        <div class="card-body text-center">
                            <h3><?php echo $estadisticas['rechazadas']; ?></h3>
                            <small>Rechazadas</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filtros -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5><i class="fas fa-filter"></i> Filtros</h5>
                </div>
                <div class="card-body">
                    <form method="GET" class="row g-3">
                        <input type="hidden" name="accion" value="peticiones_eventos_admin">
                        
                        <div class="col-md-3">
                            <label for="estado" class="form-label">Estado</label>
                            <select class="form-select" name="estado" id="estado">
                                <option value="todos" <?php echo $filtro_estado === 'todos' ? 'selected' : ''; ?>>Todos</option>
                                <option value="PENDIENTE" <?php echo $filtro_estado === 'PENDIENTE' ? 'selected' : ''; ?>>Pendientes</option>
                                <option value="APROBADA" <?php echo $filtro_estado === 'APROBADA' ? 'selected' : ''; ?>>Aprobadas</option>
                                <option value="RECHAZADA" <?php echo $filtro_estado === 'RECHAZADA' ? 'selected' : ''; ?>>Rechazadas</option>
                            </select>
                        </div>
                        
                        <div class="col-md-3">
                            <label for="fecha" class="form-label">Fecha</label>
                            <select class="form-select" name="fecha" id="fecha">
                                <option value="todos" <?php echo $filtro_fecha === 'todos' ? 'selected' : ''; ?>>Todos</option>
                                <option value="hoy" <?php echo $filtro_fecha === 'hoy' ? 'selected' : ''; ?>>Hoy</option>
                                <option value="semana" <?php echo $filtro_fecha === 'semana' ? 'selected' : ''; ?>>Esta Semana</option>
                                <option value="mes" <?php echo $filtro_fecha === 'mes' ? 'selected' : ''; ?>>Este Mes</option>
                            </select>
                        </div>
                        
                        <div class="col-md-4">
                            <label for="buscar" class="form-label">Buscar</label>
                            <input type="text" class="form-control" name="buscar" id="buscar" 
                                   value="<?php echo htmlspecialchars($buscar); ?>" 
                                   placeholder="Nombre del evento, descripción o ubicación...">
                        </div>
                        
                        <div class="col-md-2">
                            <label class="form-label">&nbsp;</label>
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-search"></i> Filtrar
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Lista de Peticiones -->
            <div class="card">
                <div class="card-header">
                    <h5><i class="fas fa-list"></i> Peticiones de Eventos</h5>
                </div>
                <div class="card-body">
                    <?php if (empty($peticiones)): ?>
                        <div class="text-center text-muted py-5">
                            <i class="fas fa-calendar-plus fa-3x mb-3"></i>
                            <p>No hay peticiones que coincidan con los filtros seleccionados</p>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-dark">
                                    <tr>
                                        <th>Estado</th>
                                        <th>Evento</th>
                                        <th>Docente</th>
                                        <th>Fecha Propuesta</th>
                                        <th>Materia</th>
                                        <th>Fecha Petición</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($peticiones as $peticion): ?>
                                    <tr class="<?php echo $peticion['estado'] === 'PENDIENTE' ? 'table-warning' : ''; ?>">
                                        <td>
                                            <?php
                                            $estadoClass = '';
                                            $estadoIcon = '';
                                            switch($peticion['estado']) {
                                                case 'PENDIENTE':
                                                    $estadoClass = 'warning';
                                                    $estadoIcon = 'clock';
                                                    break;
                                                case 'APROBADA':
                                                    $estadoClass = 'success';
                                                    $estadoIcon = 'check-circle';
                                                    break;
                                                case 'RECHAZADA':
                                                    $estadoClass = 'danger';
                                                    $estadoIcon = 'times-circle';
                                                    break;
                                            }
                                            ?>
                                            <span class="badge bg-<?php echo $estadoClass; ?>">
                                                <i class="fas fa-<?php echo $estadoIcon; ?>"></i>
                                                <?php echo $peticion['estado']; ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div>
                                                <strong><?php echo htmlspecialchars($peticion['nombre_evento']); ?></strong>
                                                <br>
                                                <small class="text-muted">
                                                    <?php echo substr(htmlspecialchars($peticion['descripcion']), 0, 50); ?>
                                                    <?php if (strlen($peticion['descripcion']) > 50): ?>...<?php endif; ?>
                                                </small>
                                                <br>
                                                <small class="text-muted">
                                                    <i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($peticion['ubicacion']); ?>
                                                </small>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <i class="fas fa-user-tie text-primary me-2"></i>
                                                <div>
                                                    <strong><?php echo htmlspecialchars($peticion['docente_nombre']); ?></strong>
                                                    <br>
                                                    <small class="text-muted"><?php echo htmlspecialchars($peticion['docente_email']); ?></small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div>
                                                <strong><?php echo date('d/m/Y', strtotime($peticion['fecha_propuesta'])); ?></strong>
                                                <br>
                                                <small class="text-muted"><?php echo date('H:i', strtotime($peticion['hora_propuesta'])); ?></small>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-info"><?php echo htmlspecialchars($peticion['materia']); ?></span>
                                        </td>
                                        <td>
                                            <div>
                                                <strong><?php echo date('d/m/Y', strtotime($peticion['fecha_peticion'])); ?></strong>
                                                <br>
                                                <small class="text-muted"><?php echo date('H:i', strtotime($peticion['fecha_peticion'])); ?></small>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <button class="btn btn-outline-primary" onclick="verPeticion(<?php echo $peticion['id']; ?>)">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                                <?php if ($peticion['estado'] === 'PENDIENTE'): ?>
                                                <button class="btn btn-outline-success" onclick="aprobarPeticion(<?php echo $peticion['id']; ?>, '<?php echo htmlspecialchars($peticion['nombre_evento']); ?>')">
                                                    <i class="fas fa-check"></i>
                                                </button>
                                                <button class="btn btn-outline-danger" onclick="rechazarPeticion(<?php echo $peticion['id']; ?>, '<?php echo htmlspecialchars($peticion['nombre_evento']); ?>')">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal para ver petición -->
<div class="modal fade" id="modalVerPeticion" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-calendar-plus"></i> Ver Petición de Evento
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="contenidoPeticion">
                <!-- Contenido dinámico -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                <div id="botonesAccionPeticion">
                    <!-- Botones dinámicos -->
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal para aprobar petición -->
<div class="modal fade" id="modalAprobarPeticion" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-check"></i> Aprobar Petición
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="formAprobarPeticion">
                <div class="modal-body">
                    <input type="hidden" name="id" id="aprobar_peticion_id">
                    
                    <div class="alert alert-success">
                        <i class="fas fa-info-circle"></i>
                        <strong>¿Está seguro de que desea aprobar esta petición?</strong>
                        <br>
                        <small>Al aprobar, se creará el evento en el sistema.</small>
                    </div>
                    
                    <div class="mb-3">
                        <label for="observaciones_aprobacion" class="form-label">Observaciones (opcional)</label>
                        <textarea class="form-control" name="observaciones" id="observaciones_aprobacion" rows="3" 
                                  placeholder="Observaciones sobre la aprobación..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-check"></i> Aprobar Petición
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal para rechazar petición -->
<div class="modal fade" id="modalRechazarPeticion" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-times"></i> Rechazar Petición
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="formRechazarPeticion">
                <div class="modal-body">
                    <input type="hidden" name="id" id="rechazar_peticion_id">
                    
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-triangle"></i>
                        <strong>¿Está seguro de que desea rechazar esta petición?</strong>
                        <br>
                        <small>Esta acción no se puede deshacer.</small>
                    </div>
                    
                    <div class="mb-3">
                        <label for="motivo_rechazo" class="form-label">Motivo del rechazo *</label>
                        <textarea class="form-control" name="motivo" id="motivo_rechazo" rows="3" 
                                  placeholder="Explique el motivo del rechazo..." required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-times"></i> Rechazar Petición
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Función para cargar peticiones
function cargarPeticiones() {
    location.reload();
}

// Función para ver petición
function verPeticion(id) {
    fetch(`index.php?accion=ver_peticion_evento&id=${id}`)
    .then(response => response.text())
    .then(html => {
        document.getElementById('contenidoPeticion').innerHTML = html;
        
        // Agregar botones de acción si está pendiente
        const botonesAccion = document.getElementById('botonesAccionPeticion');
        if (botonesAccion) {
            botonesAccion.innerHTML = `
                <button class="btn btn-success" onclick="aprobarPeticion(${id}, '${id}')">
                    <i class="fas fa-check"></i> Aprobar
                </button>
                <button class="btn btn-danger" onclick="rechazarPeticion(${id}, '${id}')">
                    <i class="fas fa-times"></i> Rechazar
                </button>
            `;
        }
        
        const modal = new bootstrap.Modal(document.getElementById('modalVerPeticion'));
        modal.show();
    })
    .catch(error => {
        console.error('Error:', error);
    });
}

// Función para aprobar petición
function aprobarPeticion(id, nombre) {
    document.getElementById('aprobar_peticion_id').value = id;
    const modal = new bootstrap.Modal(document.getElementById('modalAprobarPeticion'));
    modal.show();
}

// Función para enviar aprobación
document.getElementById('formAprobarPeticion').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    
    fetch('index.php?accion=aprobar_peticion_admin', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error de conexión');
    });
});

// Función para rechazar petición
function rechazarPeticion(id, nombre) {
    document.getElementById('rechazar_peticion_id').value = id;
    const modal = new bootstrap.Modal(document.getElementById('modalRechazarPeticion'));
    modal.show();
}

// Función para enviar rechazo
document.getElementById('formRechazarPeticion').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    
    fetch('index.php?accion=rechazar_peticion_admin', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error de conexión');
    });
});

// Función para aprobar todas las pendientes
function aprobarTodasPendientes() {
    if (confirm('¿Está seguro de que desea aprobar todas las peticiones pendientes?')) {
        fetch('index.php?accion=aprobar_todas_peticiones', {
            method: 'POST'
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error de conexión');
        });
    }
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
