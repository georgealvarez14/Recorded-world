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
            $where_conditions[] = "DATE(fecha_envio) = CURDATE()";
            break;
        case 'semana':
            $where_conditions[] = "fecha_envio >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)";
            break;
        case 'mes':
            $where_conditions[] = "fecha_envio >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)";
            break;
    }
}

if (!empty($buscar)) {
    $where_conditions[] = "(nombre LIKE ? OR email LIKE ? OR asunto LIKE ?)";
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
            COUNT(CASE WHEN estado = 'nuevo' THEN 1 END) as nuevos,
            COUNT(CASE WHEN estado = 'leido' THEN 1 END) as leidos,
            COUNT(CASE WHEN estado = 'respondido' THEN 1 END) as respondidos,
            COUNT(CASE WHEN estado = 'archivado' THEN 1 END) as archivados
        FROM mensajes_contacto
    ");
    $stmt->execute();
    $estadisticas = $stmt->fetch(PDO::FETCH_ASSOC);
    
    // Obtener mensajes
    $stmt = $pdo->prepare("
        SELECT * FROM mensajes_contacto 
        $where_clause
        ORDER BY fecha_envio DESC
        LIMIT 50
    ");
    $stmt->execute($params);
    $mensajes = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
} catch (Exception $e) {
    $estadisticas = [
        'total' => 0,
        'nuevos' => 0,
        'leidos' => 0,
        'respondidos' => 0,
        'archivados' => 0
    ];
    $mensajes = [];
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mensajes de Contacto - Administrador</title>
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
                <i class="fas fa-envelope me-2"></i>Mensajes de Contacto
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
                    <i class="fas fa-envelope text-primary me-2"></i> 
                    Mensajes de Contacto
                </h2>
                <p class="text-muted mb-0">Gestionar mensajes recibidos de contacto</p>
            </div>
                <div class="d-flex gap-2">
                    <button class="btn btn-success" onclick="marcarTodosComoLeidos()">
                        <i class="fas fa-check-double"></i> Marcar Todos como Leídos
                    </button>
                    <button class="btn btn-info" onclick="cargarMensajes()">
                        <i class="fas fa-sync-alt"></i> Actualizar
                    </button>
                </div>
            </div>

            <!-- Estadísticas -->
            <div class="row mb-4">
                <div class="col-md-2">
                    <div class="card bg-primary text-white">
                        <div class="card-body text-center">
                            <h3><?php echo $estadisticas['total']; ?></h3>
                            <small>Total Mensajes</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="card bg-danger text-white">
                        <div class="card-body text-center">
                            <h3><?php echo $estadisticas['nuevos']; ?></h3>
                            <small>Nuevos</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="card bg-info text-white">
                        <div class="card-body text-center">
                            <h3><?php echo $estadisticas['leidos']; ?></h3>
                            <small>Leídos</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="card bg-success text-white">
                        <div class="card-body text-center">
                            <h3><?php echo $estadisticas['respondidos']; ?></h3>
                            <small>Respondidos</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="card bg-secondary text-white">
                        <div class="card-body text-center">
                            <h3><?php echo $estadisticas['archivados']; ?></h3>
                            <small>Archivados</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="card bg-warning text-white">
                        <div class="card-body text-center">
                            <h3><?php echo round(($estadisticas['respondidos'] / max($estadisticas['total'], 1)) * 100, 1); ?>%</h3>
                            <small>Tasa Respuesta</small>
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
                        <input type="hidden" name="accion" value="mensajes_contacto">
                        
                        <div class="col-md-3">
                            <label for="estado" class="form-label">Estado</label>
                            <select class="form-select" name="estado" id="estado">
                                <option value="todos" <?php echo $filtro_estado === 'todos' ? 'selected' : ''; ?>>Todos</option>
                                <option value="nuevo" <?php echo $filtro_estado === 'nuevo' ? 'selected' : ''; ?>>Nuevos</option>
                                <option value="leido" <?php echo $filtro_estado === 'leido' ? 'selected' : ''; ?>>Leídos</option>
                                <option value="respondido" <?php echo $filtro_estado === 'respondido' ? 'selected' : ''; ?>>Respondidos</option>
                                <option value="archivado" <?php echo $filtro_estado === 'archivado' ? 'selected' : ''; ?>>Archivados</option>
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
                                   placeholder="Nombre, email o asunto...">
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

            <!-- Lista de Mensajes -->
            <div class="card">
                <div class="card-header">
                    <h5><i class="fas fa-list"></i> Mensajes de Contacto</h5>
                </div>
                <div class="card-body">
                    <?php if (empty($mensajes)): ?>
                        <div class="text-center text-muted py-5">
                            <i class="fas fa-envelope-open fa-3x mb-3"></i>
                            <p>No hay mensajes que coincidan con los filtros seleccionados</p>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-dark">
                                    <tr>
                                        <th>Estado</th>
                                        <th>Remitente</th>
                                        <th>Asunto</th>
                                        <th>Fecha</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($mensajes as $mensaje): ?>
                                    <tr class="<?php echo $mensaje['estado'] === 'nuevo' ? 'table-warning' : ''; ?>">
                                        <td>
                                            <?php
                                            $estadoClass = '';
                                            $estadoIcon = '';
                                            switch($mensaje['estado']) {
                                                case 'nuevo':
                                                    $estadoClass = 'danger';
                                                    $estadoIcon = 'exclamation-circle';
                                                    break;
                                                case 'leido':
                                                    $estadoClass = 'info';
                                                    $estadoIcon = 'eye';
                                                    break;
                                                case 'respondido':
                                                    $estadoClass = 'success';
                                                    $estadoIcon = 'check-circle';
                                                    break;
                                                case 'archivado':
                                                    $estadoClass = 'secondary';
                                                    $estadoIcon = 'archive';
                                                    break;
                                            }
                                            ?>
                                            <span class="badge bg-<?php echo $estadoClass; ?>">
                                                <i class="fas fa-<?php echo $estadoIcon; ?>"></i>
                                                <?php echo ucfirst($mensaje['estado']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <i class="fas fa-user-circle text-primary me-2"></i>
                                                <div>
                                                    <strong><?php echo htmlspecialchars($mensaje['nombre']); ?></strong>
                                                    <br>
                                                    <small class="text-muted"><?php echo htmlspecialchars($mensaje['email']); ?></small>
                                                    <?php if ($mensaje['telefono']): ?>
                                                        <br>
                                                        <small class="text-muted">
                                                            <i class="fas fa-phone"></i> <?php echo htmlspecialchars($mensaje['telefono']); ?>
                                                        </small>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <strong><?php echo htmlspecialchars($mensaje['asunto']); ?></strong>
                                            <br>
                                            <small class="text-muted">
                                                <?php echo substr(htmlspecialchars($mensaje['mensaje']), 0, 100); ?>
                                                <?php if (strlen($mensaje['mensaje']) > 100): ?>...<?php endif; ?>
                                            </small>
                                        </td>
                                        <td>
                                            <div>
                                                <strong><?php echo date('d/m/Y', strtotime($mensaje['fecha_envio'])); ?></strong>
                                                <br>
                                                <small class="text-muted"><?php echo date('H:i:s', strtotime($mensaje['fecha_envio'])); ?></small>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <button class="btn btn-outline-primary" onclick="verMensaje(<?php echo $mensaje['id']; ?>)">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                                <?php if ($mensaje['estado'] !== 'respondido'): ?>
                                                <button class="btn btn-outline-success" onclick="responderMensaje(<?php echo $mensaje['id']; ?>)">
                                                    <i class="fas fa-reply"></i>
                                                </button>
                                                <?php endif; ?>
                                                <button class="btn btn-outline-secondary" onclick="cambiarEstado(<?php echo $mensaje['id']; ?>, '<?php echo $mensaje['estado']; ?>')">
                                                    <i class="fas fa-edit"></i>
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

<!-- Modal para ver mensaje -->
<div class="modal fade" id="modalVerMensaje" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-envelope-open"></i> Ver Mensaje
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="contenidoMensaje">
                <!-- Contenido dinámico -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                <button type="button" class="btn btn-success" id="btnResponderMensaje">
                    <i class="fas fa-reply"></i> Responder
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal para responder mensaje -->
<div class="modal fade" id="modalResponderMensaje" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-reply"></i> Responder Mensaje
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="formResponderMensaje">
                <div class="modal-body">
                    <input type="hidden" name="id" id="mensaje_id">
                    
                    <div class="mb-3">
                        <label for="respuesta" class="form-label">Respuesta *</label>
                        <textarea class="form-control" name="respuesta" id="respuesta" rows="6" 
                                  placeholder="Escriba su respuesta aquí..." required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-paper-plane"></i> Enviar Respuesta
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal para cambiar estado -->
<div class="modal fade" id="modalCambiarEstado" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-edit"></i> Cambiar Estado
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="formCambiarEstado">
                <div class="modal-body">
                    <input type="hidden" name="id" id="estado_mensaje_id">
                    
                    <div class="mb-3">
                        <label for="nuevo_estado" class="form-label">Nuevo Estado *</label>
                        <select class="form-select" name="estado" id="nuevo_estado" required>
                            <option value="nuevo">Nuevo</option>
                            <option value="leido">Leído</option>
                            <option value="respondido">Respondido</option>
                            <option value="archivado">Archivado</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Guardar Cambio
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Función para cargar mensajes
function cargarMensajes() {
    location.reload();
}

// Función para ver mensaje
function verMensaje(id) {
    fetch(`index.php?accion=ver_mensaje_contacto&id=${id}`)
    .then(response => response.text())
    .then(html => {
        document.getElementById('contenidoMensaje').innerHTML = html;
        document.getElementById('btnResponderMensaje').onclick = () => responderMensaje(id);
        const modal = new bootstrap.Modal(document.getElementById('modalVerMensaje'));
        modal.show();
    })
    .catch(error => {
        console.error('Error:', error);
    });
}

// Función para responder mensaje
function responderMensaje(id) {
    document.getElementById('mensaje_id').value = id;
    const modal = new bootstrap.Modal(document.getElementById('modalResponderMensaje'));
    modal.show();
}

// Función para enviar respuesta
document.getElementById('formResponderMensaje').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    
    fetch('index.php?accion=responder_mensaje_contacto', {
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

// Función para cambiar estado
function cambiarEstado(id, estadoActual) {
    document.getElementById('estado_mensaje_id').value = id;
    document.getElementById('nuevo_estado').value = estadoActual;
    const modal = new bootstrap.Modal(document.getElementById('modalCambiarEstado'));
    modal.show();
}

// Función para guardar cambio de estado
document.getElementById('formCambiarEstado').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    
    fetch('index.php?accion=cambiar_estado_mensaje', {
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

// Función para marcar todos como leídos
function marcarTodosComoLeidos() {
    if (confirm('¿Está seguro de que desea marcar todos los mensajes como leídos?')) {
        fetch('index.php?accion=marcar_todos_leidos', {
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
