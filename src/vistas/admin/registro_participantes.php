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
    
    // Obtener participantes registrados
    $stmt = $pdo->prepare("
        SELECT 
            rp.*,
            p.nom_user,
            p.tipo_persona,
            p.correo_user,
            g.descripcion as grado_descripcion
        FROM registro_participante rp
        LEFT JOIN persona p ON CONVERT(rp.id_user USING utf8) = CONVERT(p.id_user USING utf8)
        LEFT JOIN grado g ON CONVERT(p.cod_grado USING utf8) = CONVERT(g.cod_grado USING utf8)
        WHERE rp.cod_evento = ?
        ORDER BY rp.fecha_llegada DESC
    ");
    $stmt->execute([$cod_evento]);
    $participantes = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Obtener estadísticas
    $stmt = $pdo->prepare("
        SELECT 
            COUNT(*) as total_participantes,
            COUNT(CASE WHEN hora_salida IS NULL THEN 1 END) as presentes,
            COUNT(CASE WHEN hora_salida IS NOT NULL THEN 1 END) as salieron
        FROM registro_participante 
        WHERE cod_evento = ?
    ");
    $stmt->execute([$cod_evento]);
    $estadisticas = $stmt->fetch(PDO::FETCH_ASSOC);
    
    // Obtener lista de personas disponibles para registrar
    $stmt = $pdo->prepare("
        SELECT id_user, nom_user, correo_user, tipo_persona, cod_grado
        FROM persona 
        WHERE id_user NOT IN (
            SELECT id_user 
            FROM registro_participante 
            WHERE cod_evento = ?
        )
        AND tipo_persona IN ('EST', 'DOC', 'ACU')
        ORDER BY nom_user
    ");
    $stmt->execute([$cod_evento]);
    $personas_disponibles = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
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
    <title>Registro de Participantes - Administrador</title>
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
                <i class="fas fa-users me-2"></i>Registro de Participantes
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
                            <i class="fas fa-users text-primary me-2"></i> 
                            Registro de Participantes
                        </h2>
                        <p class="text-muted mb-0">
                            <strong>Evento:</strong> <?php echo htmlspecialchars($evento['nom_evento']); ?>
                        </p>
                    </div>
                <div>
                    <button class="btn btn-success" onclick="mostrarModalRegistrar()">
                        <i class="fas fa-user-plus"></i> Registrar Participante
                    </button>
                    <a href="index.php?accion=crud_eventos" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left"></i> Volver a Eventos
                    </a>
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

            <!-- Estadísticas -->
            <div class="row mb-4">
                <div class="col-md-4">
                    <div class="card bg-primary text-white">
                        <div class="card-body text-center">
                            <h3><?php echo $estadisticas['total_participantes']; ?></h3>
                            <small>Total Participantes</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card bg-success text-white">
                        <div class="card-body text-center">
                            <h3><?php echo $estadisticas['presentes']; ?></h3>
                            <small>Presentes</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card bg-info text-white">
                        <div class="card-body text-center">
                            <h3><?php echo $estadisticas['salieron']; ?></h3>
                            <small>Ya Salieron</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Participantes Registrados -->
            <div class="card">
                <div class="card-header">
                    <h5><i class="fas fa-list"></i> Participantes Registrados</h5>
                </div>
                <div class="card-body">
                    <?php if (empty($participantes)): ?>
                        <div class="text-center text-muted py-5">
                            <i class="fas fa-users fa-3x mb-3"></i>
                            <p>No hay participantes registrados para este evento</p>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead class="table-dark">
                                    <tr>
                                        <th>Participante</th>
                                        <th>Tipo</th>
                                        <th>Grado</th>
                                        <th>Hora de Llegada</th>
                                        <th>Hora de Salida</th>
                                        <th>Estado</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($participantes as $participante): ?>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <i class="fas fa-user-circle text-primary me-2"></i>
                                                <div>
                                                    <strong><?php echo htmlspecialchars($participante['nom_user']); ?></strong>
                                                    <br>
                                                    <small class="text-muted"><?php echo htmlspecialchars($participante['correo_user']); ?></small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-info"><?php echo htmlspecialchars($participante['tipo_persona']); ?></span>
                                        </td>
                                        <td>
                                            <?php if ($participante['grado_descripcion']): ?>
                                                <span class="badge bg-secondary"><?php echo htmlspecialchars($participante['grado_descripcion']); ?></span>
                                            <?php else: ?>
                                                <span class="text-muted">-</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <strong><?php echo date('H:i:s', strtotime($participante['fecha_llegada'])); ?></strong>
                                            <br>
                                            <small class="text-muted"><?php echo date('d/m/Y', strtotime($participante['fecha_llegada'])); ?></small>
                                        </td>
                                        <td>
                                            <?php if ($participante['hora_salida']): ?>
                                                <strong><?php echo date('H:i:s', strtotime($participante['hora_salida'])); ?></strong>
                                                <br>
                                                <small class="text-muted"><?php echo date('d/m/Y', strtotime($participante['hora_salida'])); ?></small>
                                            <?php else: ?>
                                                <span class="text-muted">-</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ($participante['hora_salida']): ?>
                                                <span class="badge bg-info">
                                                    <i class="fas fa-sign-out-alt"></i> Salido
                                                </span>
                                            <?php else: ?>
                                                <span class="badge bg-success">
                                                    <i class="fas fa-check-circle"></i> Presente
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <?php if (!$participante['hora_salida']): ?>
                                                <button class="btn btn-outline-warning" onclick="registrarSalida(<?php echo $participante['id_user']; ?>, '<?php echo htmlspecialchars($participante['nom_user']); ?>')">
                                                    <i class="fas fa-sign-out-alt"></i>
                                                </button>
                                                <?php endif; ?>
                                                <button class="btn btn-outline-danger" onclick="eliminarParticipante(<?php echo $participante['id_user']; ?>, '<?php echo htmlspecialchars($participante['nom_user']); ?>')">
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

<!-- Modal para registrar participante -->
<div class="modal fade" id="modalRegistrarParticipante" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-user-plus"></i> Registrar Participante
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="formRegistrarParticipante">
                <div class="modal-body">
                    <input type="hidden" name="cod_evento" value="<?php echo htmlspecialchars($cod_evento); ?>">
                    
                    <div class="mb-3">
                        <label for="id_user" class="form-label">Persona *</label>
                        <select class="form-select" name="id_user" id="id_user" required>
                            <option value="">Seleccionar persona...</option>
                            <?php foreach ($personas_disponibles as $persona): ?>
                            <option value="<?php echo $persona['id_user']; ?>">
                                <?php echo htmlspecialchars($persona['nom_user']); ?> 
                                (<?php echo htmlspecialchars($persona['tipo_persona']); ?>)
                                - <?php echo htmlspecialchars($persona['correo_user']); ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-save"></i> Registrar Participante
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Función para mostrar modal de registrar participante
function mostrarModalRegistrar() {
    const modal = new bootstrap.Modal(document.getElementById('modalRegistrarParticipante'));
    modal.show();
}

// Función para registrar participante
document.getElementById('formRegistrarParticipante').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    
    fetch('index.php?accion=registrar_participante_evento', {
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

// Función para registrar salida
function registrarSalida(idUser, nombre) {
    if (confirm(`¿Registrar la salida de ${nombre}?`)) {
        fetch('index.php?accion=registrar_salida_participante', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `id_user=${idUser}&cod_evento=<?php echo $cod_evento; ?>`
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

// Función para eliminar participante
function eliminarParticipante(idUser, nombre) {
    if (confirm(`¿Está seguro de que desea eliminar a ${nombre} del evento?`)) {
        fetch('index.php?accion=eliminar_participante_evento', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `id_user=${idUser}&cod_evento=<?php echo $cod_evento; ?>`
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
