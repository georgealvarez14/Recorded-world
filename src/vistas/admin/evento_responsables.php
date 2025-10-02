<?php
// Verificar autenticación
if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
    header('Location: index.php?accion=login');
    exit;
}

// Obtener el ID del evento
$cod_evento = $_GET['id'] ?? null;

if (!$cod_evento) {
    echo '<div class="alert alert-danger">ID de evento requerido</div>';
    exit;
}

try {
    // Obtener información del evento
    $stmt = $pdo->prepare("
        SELECT e.*, m.descripcion as materia_descripcion, tj.descripcion as jornada_descripcion
        FROM evento e
        LEFT JOIN materias m ON CONVERT(e.materia USING utf8) = CONVERT(m.cod_categoria USING utf8)
        LEFT JOIN tipo_jornada tj ON CONVERT(e.tipo_jornada USING utf8) = CONVERT(tj.cod_jornada USING utf8)
        WHERE e.cod_evento = ?
    ");
    $stmt->execute([$cod_evento]);
    $evento = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$evento) {
        echo '<div class="alert alert-danger">Evento no encontrado</div>';
        exit;
    }
    
    // Obtener responsables actuales del evento
    $stmt = $pdo->prepare("
        SELECT 
            er.*,
            p.nom_user,
            p.tipo_persona,
            p.correo_user
        FROM evento_responsable er
        LEFT JOIN persona p ON CONVERT(er.id_responsable USING utf8) = CONVERT(p.id_user USING utf8)
        WHERE er.cod_evento = ? AND er.activo = 1
        ORDER BY 
            CASE er.tipo_responsabilidad 
                WHEN 'RESPONSABLE_PRINCIPAL' THEN 1
                WHEN 'CO_ORGANIZADOR' THEN 2
                WHEN 'APOYO_LOGISTICO' THEN 3
                WHEN 'APOYO_TECNICO' THEN 4
            END
    ");
    $stmt->execute([$cod_evento]);
    $responsables = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Obtener lista de docentes disponibles para asignar
    $stmt = $pdo->prepare("
        SELECT id_user, nom_user, correo_user, tipo_persona
        FROM persona 
        WHERE tipo_persona = 'DOC' 
        AND id_user NOT IN (
            SELECT id_responsable 
            FROM evento_responsable 
            WHERE cod_evento = ? AND activo = 1
        )
        ORDER BY nom_user
    ");
    $stmt->execute([$cod_evento]);
    $docentes_disponibles = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
} catch (Exception $e) {
    echo '<div class="alert alert-danger">Error: ' . htmlspecialchars($e->getMessage()) . '</div>';
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Responsables del Evento - Administrador</title>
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
                <i class="fas fa-users-cog me-2"></i>Responsables de Eventos
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?accion=crud_eventos">
                            <i class="fas fa-calendar me-1"></i>Eventos
                        </a>
                    </li>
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
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h2 class="mb-1">
                            <i class="fas fa-users-cog text-primary me-2"></i> 
                            Responsables del Evento
                        </h2>
                        <p class="text-muted mb-0">
                            <strong>Evento:</strong> <?php echo htmlspecialchars($evento['nom_evento']); ?>
                        </p>
                    </div>
                    <div>
                        <a href="index.php?accion=crud_eventos" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left me-1"></i> Volver a Eventos
                        </a>
                    </div>
                </div>
            </div>

            <!-- Información del Evento -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5><i class="fas fa-info-circle"></i> Información del Evento</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-sm">
                                <tr><td><strong>Evento:</strong></td><td><?php echo htmlspecialchars($evento['nom_evento']); ?></td></tr>
                                <tr><td><strong>Fecha:</strong></td><td><?php echo date('d/m/Y', strtotime($evento['fecha_inicio'])); ?></td></tr>
                                <tr><td><strong>Hora:</strong></td><td><?php echo date('H:i', strtotime($evento['hora'])); ?></td></tr>
                                <tr><td><strong>Ubicación:</strong></td><td><?php echo htmlspecialchars($evento['ubicacion']); ?></td></tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-sm">
                                <tr><td><strong>Materia:</strong></td><td><?php echo htmlspecialchars($evento['materia_descripcion'] ?? 'N/A'); ?></td></tr>
                                <tr><td><strong>Jornada:</strong></td><td><?php echo htmlspecialchars($evento['jornada_descripcion'] ?? 'N/A'); ?></td></tr>
                                <tr><td><strong>Duración:</strong></td><td><?php echo htmlspecialchars($evento['duracion'] ?? 'N/A'); ?></td></tr>
                                <tr><td><strong>Aforo:</strong></td><td><?php echo $evento['aforo_max'] ?? 'N/A'; ?> personas</td></tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Responsables Actuales -->
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5><i class="fas fa-users"></i> Responsables Asignados</h5>
                    <button class="btn btn-success btn-sm" onclick="mostrarModalAsignar()">
                        <i class="fas fa-plus"></i> Asignar Responsable
                    </button>
                </div>
                <div class="card-body">
                    <?php if (empty($responsables)): ?>
                        <div class="text-center text-muted py-4">
                            <i class="fas fa-users fa-3x mb-3"></i>
                            <p>No hay responsables asignados a este evento</p>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Responsable</th>
                                        <th>Tipo de Responsabilidad</th>
                                        <th>Fecha de Asignación</th>
                                        <th>Observaciones</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($responsables as $responsable): ?>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <i class="fas fa-user-circle text-primary me-2"></i>
                                                <div>
                                                    <strong><?php echo htmlspecialchars($responsable['nom_user']); ?></strong>
                                                    <br>
                                                    <small class="text-muted"><?php echo htmlspecialchars($responsable['correo_user']); ?></small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <?php
                                            $tipoClass = '';
                                            $tipoIcon = '';
                                            switch($responsable['tipo_responsabilidad']) {
                                                case 'RESPONSABLE_PRINCIPAL':
                                                    $tipoClass = 'danger';
                                                    $tipoIcon = 'crown';
                                                    break;
                                                case 'CO_ORGANIZADOR':
                                                    $tipoClass = 'warning';
                                                    $tipoIcon = 'user-tie';
                                                    break;
                                                case 'APOYO_LOGISTICO':
                                                    $tipoClass = 'info';
                                                    $tipoIcon = 'clipboard-list';
                                                    break;
                                                case 'APOYO_TECNICO':
                                                    $tipoClass = 'secondary';
                                                    $tipoIcon = 'tools';
                                                    break;
                                            }
                                            ?>
                                            <span class="badge bg-<?php echo $tipoClass; ?>">
                                                <i class="fas fa-<?php echo $tipoIcon; ?>"></i>
                                                <?php echo str_replace('_', ' ', $responsable['tipo_responsabilidad']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php echo date('d/m/Y H:i', strtotime($responsable['fecha_asignacion'])); ?>
                                        </td>
                                        <td>
                                            <?php if ($responsable['observaciones']): ?>
                                                <small><?php echo htmlspecialchars($responsable['observaciones']); ?></small>
                                            <?php else: ?>
                                                <span class="text-muted">-</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <button class="btn btn-outline-primary" onclick="editarResponsable(<?php echo $responsable['id']; ?>)">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <button class="btn btn-outline-danger" onclick="eliminarResponsable(<?php echo $responsable['id']; ?>, '<?php echo htmlspecialchars($responsable['nom_user']); ?>')">
                                                    <i class="fas fa-trash"></i>
                                                </button>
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

<!-- Modal para asignar responsable -->
<div class="modal fade" id="modalAsignarResponsable" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-user-plus"></i> Asignar Responsable
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="formAsignarResponsable">
                <div class="modal-body">
                    <input type="hidden" name="cod_evento" value="<?php echo htmlspecialchars($cod_evento); ?>">
                    
                    <div class="mb-3">
                        <label for="id_responsable" class="form-label">Docente *</label>
                        <select class="form-select" name="id_responsable" id="id_responsable" required>
                            <option value="">Seleccionar docente...</option>
                            <?php foreach ($docentes_disponibles as $docente): ?>
                            <option value="<?php echo $docente['id_user']; ?>">
                                <?php echo htmlspecialchars($docente['nom_user']); ?> 
                                (<?php echo htmlspecialchars($docente['correo_user']); ?>)
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="tipo_responsabilidad" class="form-label">Tipo de Responsabilidad *</label>
                        <select class="form-select" name="tipo_responsabilidad" id="tipo_responsabilidad" required>
                            <option value="">Seleccionar tipo...</option>
                            <option value="RESPONSABLE_PRINCIPAL">Responsable Principal</option>
                            <option value="CO_ORGANIZADOR">Co-organizador</option>
                            <option value="APOYO_LOGISTICO">Apoyo Logístico</option>
                            <option value="APOYO_TECNICO">Apoyo Técnico</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="observaciones" class="form-label">Observaciones</label>
                        <textarea class="form-control" name="observaciones" id="observaciones" rows="3" 
                                  placeholder="Observaciones adicionales sobre la asignación..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-save"></i> Asignar Responsable
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal para editar responsable -->
<div class="modal fade" id="modalEditarResponsable" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-user-edit"></i> Editar Responsable
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="formEditarResponsable">
                <div class="modal-body">
                    <input type="hidden" name="id" id="edit_id">
                    
                    <div class="mb-3">
                        <label for="edit_tipo_responsabilidad" class="form-label">Tipo de Responsabilidad *</label>
                        <select class="form-select" name="tipo_responsabilidad" id="edit_tipo_responsabilidad" required>
                            <option value="RESPONSABLE_PRINCIPAL">Responsable Principal</option>
                            <option value="CO_ORGANIZADOR">Co-organizador</option>
                            <option value="APOYO_LOGISTICO">Apoyo Logístico</option>
                            <option value="APOYO_TECNICO">Apoyo Técnico</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="edit_observaciones" class="form-label">Observaciones</label>
                        <textarea class="form-control" name="observaciones" id="edit_observaciones" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Guardar Cambios
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Función para mostrar modal de asignar responsable
function mostrarModalAsignar() {
    const modal = new bootstrap.Modal(document.getElementById('modalAsignarResponsable'));
    modal.show();
}

// Función para asignar responsable
document.getElementById('formAsignarResponsable').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    
    fetch('index.php?accion=asignar_responsable_evento', {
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

// Función para editar responsable
function editarResponsable(id) {
    fetch(`index.php?accion=obtener_responsable&id=${id}`)
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            document.getElementById('edit_id').value = data.responsable.id;
            document.getElementById('edit_tipo_responsabilidad').value = data.responsable.tipo_responsabilidad;
            document.getElementById('edit_observaciones').value = data.responsable.observaciones || '';
            
            const modal = new bootstrap.Modal(document.getElementById('modalEditarResponsable'));
            modal.show();
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error de conexión');
    });
}

// Función para guardar cambios del responsable
document.getElementById('formEditarResponsable').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    
    fetch('index.php?accion=actualizar_responsable_evento', {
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

// Función para eliminar responsable
function eliminarResponsable(id, nombre) {
    if (confirm(`¿Está seguro de que desea eliminar a ${nombre} como responsable de este evento?`)) {
        fetch('index.php?accion=eliminar_responsable_evento', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `id=${id}`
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
